<?php

namespace Modules\Users\Http;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Modules\Users\Contracts\UserAdministration;
use Modules\Users\Domain\SecurityConflict;
use Modules\Users\Infrastructure\Persistence\Models\Permission;
use Modules\Users\Infrastructure\Persistence\Models\Role;
use Modules\Users\Infrastructure\Persistence\Models\User;

final class AdministrationController
{
    public function __construct(private UserAdministration $users) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => 'nullable|string|max:150', 'status' => 'nullable|boolean', 'role' => 'nullable|string|max:64', 'sort' => 'in:name,username,is_active', 'direction' => 'in:asc,desc', 'page' => 'integer|min:1|max:1000000']);
        $query = User::query()->with('roles');
        if (($filters['q'] ?? '') !== '') {
            $like = '%'.str_replace(['[', '%', '_'], ['[[]', '[%]', '[_]'], $filters['q']).'%';
            $query->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('username', 'like', $like));
        }
        if (isset($filters['status'])) {
            $query->where('is_active', $filters['status']);
        }
        if (isset($filters['role'])) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $filters['role'])->where('guard_name', 'web'));
        }
        $page = $query->orderBy($filters['sort'] ?? 'name', $filters['direction'] ?? 'asc')->orderBy('id')->paginate(20, ['id', 'name', 'username', 'is_active'])->withQueryString();

        return view('users::index', ['page' => $page, 'roles' => Role::where('guard_name', 'web')->orderBy('name')->pluck('label', 'name')]);
    }

    public function show(string $id): View
    {
        $actor = (string) auth()->id();
        $person = $this->users->find($actor, $id);
        $sources = [];
        if (Gate::allows('roles.view')) {
            $user = User::with(['roles.permissions', 'permissions'])->findOrFail($id);
            foreach ($user->permissions->pluck('name') as $name) {
                $sources[$name][] = 'Directo';
            }
            foreach ($user->roles->whereInstanceOf(Role::class) as $role) {
                foreach ($role->permissions->pluck('name') as $name) {
                    $sources[$name][] = $role->label;
                }
            }
        }

        return view('users::show', ['person' => $person, 'sources' => $sources, 'roles' => Gate::allows('roles.view') ? $this->users->roles($actor) : []]);
    }

    public function create(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string', 'username' => 'required|string', 'password' => 'required|string|confirmed']);
        $person = $this->users->create((string) auth()->id(), $data);

        return to_route('admin.user', $person->id)->with('notice', 'Usuario creado. Asigna un rol para habilitar sus funciones.');
    }

    public function change(Request $request, string $id, string $action): RedirectResponse
    {
        $actor = (string) auth()->id();
        Gate::authorize(match ($action) {
            'profile' => 'users.update',
            'status' => 'users.status',
            'password' => 'users.password.reset',
            default => 'users.roles.assign',
        });
        try {
            if ($action === 'profile') {
                $this->users->update($actor, $id, $request->validate(['name' => 'required|string', 'username' => 'required|string']));
            } elseif ($action === 'status') {
                $request->validate(['active' => 'required|boolean']);
                $this->users->setActive($actor, $id, $request->boolean('active'));
            } elseif ($action === 'password') {
                $request->validate(['password' => 'required|string|confirmed']);
                $this->users->resetPassword($actor, $id, $request->input('password'));
            } else {
                Gate::authorize('roles.view');
                abort_if(strcasecmp($actor, $id) === 0, 403);
                $role = $request->validate(['role' => 'required|string|max:64'])['role'];
                if ($action === 'assign') {
                    $this->users->assignRole($actor, $id, $role);
                } else {
                    $this->users->removeRole($actor, $id, $role);
                }
            }
        } catch (SecurityConflict $e) {
            return back()->withErrors([$e->getMessage()]);
        }

        return to_route('admin.user', $id)->with('notice', $action === 'password' ? 'Contraseña temporal guardada. Accesos revocados.' : 'Usuario actualizado.');
    }

    public function roles(Request $request): View
    {
        $roles = $this->users->roles((string) auth()->id());
        $name = $request->validate(['role' => 'sometimes|string|max:64'])['role'] ?? $roles[0]['name'];
        $selected = Role::where('guard_name', 'web')->where('name', $name)->firstOrFail();
        $groups = Permission::where('guard_name', 'web')->orderBy('name')->pluck('name')->groupBy(fn ($name) => explode('.', $name)[0]);
        $assigned = $selected->permissions()->pluck('name')->all();

        return view('users::roles', compact('roles', 'selected', 'groups', 'assigned'));
    }

    public function save(Request $request, string $role): RedirectResponse
    {
        $data = $request->validate(['reviewed' => 'accepted', 'permissions' => 'sometimes|array', 'permissions.*' => 'string|distinct']);
        try {
            $this->users->setRolePermissions((string) auth()->id(), $role, array_values($data['permissions'] ?? []));
        } catch (SecurityConflict $e) {
            return back()->withErrors([$e->getMessage()]);
        }

        return to_route('admin.roles', ['role' => $role])->with('notice', 'Permisos actualizados.');
    }
}
