<?php

namespace Modules\Sales\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;
use Modules\Sales\Application\Services\CoordinateSalesWrite;
use Modules\Sales\Contracts\SalesOperations;
use Modules\Sales\Contracts\TableQuery;
use Modules\Sales\Domain\SalesConflict;

final class TableAdministrationController
{
    public function __construct(private SalesOperations $sales) {}

    public function index(Request $request): View|RedirectResponse
    {
        $data = $request->validate(['q' => 'nullable|string|max:100', 'status' => 'nullable|boolean', 'occupied' => 'nullable|boolean', 'page' => 'integer|min:1|max:1000000', 'sort' => 'in:name,is_active,is_occupied,display_order', 'direction' => 'in:asc,desc', 'edit' => 'nullable|ulid']);
        $actor = (string) auth()->id();
        try {
            $query = new TableQuery($data['q'] ?? null, isset($data['status']) ? (bool) $data['status'] : null, isset($data['occupied']) ? (bool) $data['occupied'] : null, (int) ($data['page'] ?? 1), 25, $data['sort'] ?? 'display_order', $data['direction'] ?? 'asc');
        } catch (InvalidArgumentException $e) {
            return to_route('admin.tables')->withErrors([$e->getMessage()]);
        }
        $list = $this->sales->tables($actor, $query);
        $page = (new LengthAwarePaginator($list->items, $list->total, $list->perPage, $list->page, ['path' => $request->url()]))->appends($request->except('edit'));

        return view('sales::tables', ['page' => $page, 'table' => isset($data['edit']) ? $this->sales->table($actor, $data['edit']) : null]);
    }

    public function save(Request $request, CoordinateSalesWrite $writes, ?string $id = null): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:150', 'position' => 'required|integer|min:0|max:2147483647'] + ($id ? ['active' => 'required|boolean', 'revision' => 'required|string|size:64'] : []));
        $actor = (string) auth()->id();
        try {
            if ($id) {
                $writes->run($actor, $id, true, '"'.$data['revision'].'"', fn () => $this->sales->updateTable($actor, $id, $data['name'], (bool) $data['active'], (int) $data['position']));
            } else {
                $this->sales->createTable($actor, $data['name'], (int) $data['position']);
            }
        } catch (SalesConflict|InvalidArgumentException $e) {
            return back()->withErrors([str_contains($e->getMessage(), 'If-Match') ? 'La mesa cambió. Revisa su estado antes de guardar.' : $e->getMessage()]);
        }

        return to_route('admin.tables')->with('notice', $id ? 'Mesa actualizada.' : 'Mesa creada.');
    }
}
