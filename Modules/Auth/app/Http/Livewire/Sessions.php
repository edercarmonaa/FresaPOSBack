<?php

namespace Modules\Auth\Http\Livewire;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Modules\Auth\Application\SessionRegistry;
use Modules\Core\Contracts\TableOrder;
use Modules\Users\Contracts\IdentityAccess;

class Sessions extends Component
{
    public string $userId = '';

    public string $status = '';

    public string $sort = 'default';

    public string $direction = 'asc';

    #[Locked]
    public string $selectedUserId = '';

    public function mount(mixed $employee = null): void
    {
        if ($employee !== null) {
            abort_unless(is_string($employee) && Str::isUlid($employee), 404);
            $this->userId = $employee;
            $this->consult(app(SessionRegistry::class));
        }
    }

    public function consult(SessionRegistry $sessions): void
    {
        $this->validate(['userId' => ['nullable', 'ulid']]);
        $target = $this->userId === '' ? $this->actor() : $this->userId;
        $sessions->listAuthorized($this->actor(), $target, $this->sort, $this->direction);
        $this->selectedUserId = $target;
        $this->status = '';
    }

    public function revoke(string $id, SessionRegistry $sessions): void
    {
        validator(['id' => $id], ['id' => ['required', 'ulid']])->validate();
        $sessions->revokeAuthorized($this->actor(), $id);
        $this->status = 'Acceso revocado.';
    }

    public function revokeAll(SessionRegistry $sessions): void
    {
        $sessions->revokeUser($this->actor(), $this->target());
        $this->status = 'Accesos revocados. Es necesario autenticarse nuevamente.';
    }

    public function revokeOthers(SessionRegistry $sessions): void
    {
        $sessions->revokeUser($this->actor(), $this->actor(), $sessions->web(request(), false)->id);
        $this->status = 'Los demás accesos fueron revocados.';
    }

    private function actor(): string
    {
        return (string) Auth::guard('web')->id();
    }

    private function target(): string
    {
        return $this->selectedUserId === '' ? $this->actor() : $this->selectedUserId;
    }

    public function sortBy(string $field): void
    {
        app(SessionRegistry::class)->listAuthorized($this->actor(), $this->target());
        [$this->sort, $this->direction] = TableOrder::next($field, $this->sort, $this->direction, ['channel', 'created_at', 'last_activity_at', 'expires_at', 'state']);
    }

    public function render(): View
    {
        $target = $this->target();
        $sessions = app(SessionRegistry::class)->listAuthorized($this->actor(), $target, $this->sort, $this->direction);

        return view('auth::livewire-sessions', [
            'sessions' => $sessions,
            'identity' => app(IdentityAccess::class)->inspect($target),
        ]);
    }
}
