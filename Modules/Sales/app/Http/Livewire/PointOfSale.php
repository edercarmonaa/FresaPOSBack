<?php

namespace Modules\Sales\Http\Livewire;

use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Cash\Contracts\CashSessionUnavailable;
use Modules\Catalog\Contracts\CatalogAdministration;
use Modules\Catalog\Contracts\CatalogReader;
use Modules\Catalog\Contracts\CategoryQuery;
use Modules\Catalog\Contracts\ProductQuery;
use Modules\Core\Contracts\ApiCode;
use Modules\Core\Contracts\OperationRejected;
use Modules\Sales\Application\SalesRevision;
use Modules\Sales\Application\Services\CoordinateSalesWrite;
use Modules\Sales\Application\Services\SalesAvailability;
use Modules\Sales\Contracts\AddProduct;
use Modules\Sales\Contracts\CriticalSalesWrites;
use Modules\Sales\Contracts\OpenSale;
use Modules\Sales\Contracts\SaleQuery;
use Modules\Sales\Contracts\SaleSnapshot;
use Modules\Sales\Contracts\SalesOperations;
use Modules\Sales\Contracts\TableQuery;
use Modules\Sales\Domain\SalesConflict;
use Modules\Sales\Domain\SalesDependencyUnavailable;
use Modules\Sales\Domain\SaleState;
use Modules\Sales\Domain\SalesText;
use Modules\Sales\Domain\SaleType;
use Modules\Sales\Http\PosAccess;
use Modules\Sales\Http\PosIntentRegistry;
use Modules\Sales\Http\Resources\SaleResource;
use Modules\Users\Contracts\UserSnapshot;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class PointOfSale extends Component
{
    #[Locked]
    public string $actorContext = '';

    #[Locked]
    public string $mode = 'counter';

    #[Locked]
    public string $counterState = '';

    #[Locked]
    public bool $managing = false;

    #[Locked]
    public ?string $paidId = null;

    #[Locked]
    public ?string $paidNumber = null;

    #[Locked]
    public string $sort = 'created_at';

    #[Locked]
    public string $direction = 'desc';

    public string $saleType = '';

    public string $saleDate = '';

    public int $salesSize = 10;

    #[Locked]
    public ?string $saleId = null;

    #[Locked]
    public ?string $tableId = null;

    #[Locked]
    public array $currentSale = [];

    #[Locked]
    public string $revision = '';

    #[Locked]
    public ?string $productId = null;

    #[Locked]
    public ?string $itemId = null;

    #[Locked]
    public string $productName = '';

    #[Locked]
    public string $openKey = '';

    #[Locked]
    public string $addKey = '';

    #[Locked]
    public string $mutationKey = '';

    #[Locked]
    public bool $intentPending = false;

    private bool $mutatedThisRequest = false;

    #[Locked]
    public string $categoryFilter = '';

    #[Locked]
    public string $categoryName = '';

    #[Locked]
    public int $productPage = 1;

    #[Locked]
    public int $categoryPage = 1;

    #[Locked]
    public int $salesPage = 1;

    #[Locked]
    public int $tablePage = 1;

    public string $search = '';

    public string $paidFolio = '';

    public string $quantity = '1';

    public string $itemNote = '';

    public string $saleNote = '';

    public string $status = '';

    public function mount(): void
    {
        $this->actorContext = $this->actor()->id;
        $registry = app(PosIntentRegistry::class);
        $this->openKey = $registry->key($this->actorContext, 'open');
        $this->mutationKey = $registry->key($this->actorContext, 'mutation');
        $selection = $registry->selection($this->actorContext);
        $this->mode = $selection['mode'];
        $this->tableId = $selection['table_id'];
        $this->resolveIntent();
        if (is_string(request()->query('sale'))) {
            $this->selectSale(request()->query('sale'));
        }
    }

    private function actor(string $permission = 'sales.view'): UserSnapshot
    {
        $actor = app(PosAccess::class)->require($permission);
        // Un snapshot de otro empleado nunca continúa operando tras cambiar por PIN.
        abort_if($this->actorContext !== '' && $this->actorContext !== $actor->id, 403, 'Cambió el empleado activo. Vuelve a abrir Punto de venta.');

        return $actor;
    }

    private function sales(): SalesOperations
    {
        return app(SalesOperations::class);
    }

    public function updated(string $property): void
    {
        $this->actor();
        if (in_array($property, ['saleType', 'saleDate', 'paidFolio', 'salesSize'], true)) {
            $this->resetErrorBag('paidFolio');
            $this->salesPage = 1;
        }
        if ($property === 'search') {
            $this->productPage = 1;
        }
    }

    public function selectMode(string $mode): void
    {
        $this->actor();
        abort_unless(in_array($mode, ['counter', 'table'], true), 422);
        $this->clearSale();
        if ($this->intentPending) {
            return;
        }
        $this->mode = $mode;
        app(PosIntentRegistry::class)->target($this->actor()->id, $mode, null);
    }

    public function showManagement(bool $manage): void
    {
        $this->actor();
        $this->managing = $manage;
    }

    public function sortBy(string $field): void
    {
        $this->actor();
        abort_unless(in_array($field, SaleQuery::SORTS, true), 422);
        $this->direction = $this->sort === $field && $this->direction === 'asc' ? 'desc' : 'asc';
        $this->sort = $field;
        $this->salesPage = 1;
    }

    public function clearSalesFilters(): void
    {
        $this->actor();
        $this->resetErrorBag('paidFolio');
        $this->reset('saleType', 'saleDate', 'paidFolio', 'counterState', 'salesPage', 'sort', 'direction');
    }

    public function selectCounterState(string $state): void
    {
        $this->actor();
        abort_unless($state === '' || SaleState::tryFrom($state) !== null, 422);
        $this->managing = true;
        $this->counterState = $state;
        $this->salesPage = 1;
    }

    public function clearSale(): void
    {
        $actor = $this->actor();
        try {
            app(PosIntentRegistry::class)->resolved($actor->id);
        } catch (OperationRejected $exception) {
            $this->intentPending = true;
            $this->addError('operation', $exception->getMessage());

            return;
        }
        $this->intentPending = false;
        $this->reset('paidId', 'paidNumber', 'saleId', 'tableId', 'currentSale', 'revision', 'productId', 'itemId', 'productName', 'quantity', 'itemNote', 'saleNote', 'status');
        $this->openKey = app(PosIntentRegistry::class)->key($actor->id, 'open', true);
        app(PosIntentRegistry::class)->target($actor->id, $this->mode, null);
        $this->resetErrorBag();
    }

    public function selectSale(string $id): void
    {
        $actor = $this->actor();
        $this->attempt(function () use ($actor, $id): void {
            $sale = $this->sales()->sale($actor->id, SalesText::id($id));
            if ($this->managing && ! app(SalesAvailability::class)->cash($actor->id, $sale->sale->cashSessionId)) {
                throw new SalesConflict('La venta no pertenece a la sesión de caja activa.');
            }
            if ($sale->sale->state === SaleState::Closed) {
                if (($this->currentSale['state'] ?? null) === 'cancelled') {
                    $this->clearSale();
                }
                if ($this->saleId === null && ! $this->intentPending) {
                    $this->currentSale = (new SaleResource($sale))->resolve(request());
                }
            } else {
                $this->productId = $this->itemId = null;
            }
            $this->capture($sale);
        });
    }

    public function selectTable(string $id): void
    {
        $actor = $this->actor();
        $this->attempt(function () use ($actor, $id): void {
            $table = $this->sales()->table($actor->id, SalesText::id($id));
            if ($table->activeSaleId !== null) {
                $this->selectSale($table->activeSaleId);

                return;
            }
            if (! $table->isActive) {
                throw new SalesConflict('Esta mesa está inactiva.');
            }
            $this->clearSale();
            if ($this->intentPending) {
                return;
            }
            $this->tableId = $table->id;
            app(PosIntentRegistry::class)->target($actor->id, 'table', $table->id);
            $this->status = 'Mesa seleccionada: '.$table->name.'. La apertura requiere caja e idempotencia disponibles.';
        });
    }

    public function refreshSale(): void
    {
        $this->resolveIntent();
    }

    #[On('sale-checked-out')]
    #[On('sale-operation-completed')]
    public function checkoutFinished(string $saleId): void
    {
        $this->actor();
        if ($this->saleId === $saleId) {
            $this->refreshSale();
        }
    }

    public function resolveIntent(): void
    {
        $actor = $this->actor();
        $this->attempt(function () use ($actor): void {
            $registry = app(PosIntentRegistry::class);
            $last = $registry->last($actor->id);
            $this->intentPending = $last->state === 'pending';
            if ($this->intentPending) {
                $this->status = 'La intención sigue en proceso. Consulta su estado antes de crear otra.';

                return;
            }
            $selection = $registry->selection($actor->id);
            $id = $this->saleId ?? $selection['sale_id'] ?? ($last->state === 'completed' && str_starts_with($last->operation ?? '', 'sales.') ? $last->resourceId : null);
            if ($id !== null) {
                $note = $this->saleId === null ? null : $this->saleNote;
                $this->capture($this->sales()->sale($actor->id, $id));
                if ($this->saleId === null) {
                    return;
                }
                if ($note !== null) {
                    $this->saleNote = $note;
                }
                $this->status = 'Venta recuperada del servidor. La intención anterior no se ejecutó de nuevo.';
            } elseif ($last->state === 'failed') {
                $this->status = 'La intención anterior fue rechazada. Prepara una nueva intención de venta antes de cambiar sus datos.';
            }
            if (in_array($last->state, ['completed', 'failed'], true)) {
                $this->mutationKey = $registry->key($actor->id, 'mutation', true);
            }
        });
    }

    public function startSale(): void
    {
        $actor = $this->actor('sales.create');
        if ($this->mutatedThisRequest) {
            $this->status = 'La intención ya fue confirmada.';

            return;
        }
        $this->attempt(function () use ($actor): void {
            if ($this->saleId !== null) {
                throw new SalesConflict('Ya seleccionaste una venta.');
            }
            $payload = ['type' => $this->mode, 'table_id' => $this->mode === 'table' ? $this->tableId : null];
            app(PosIntentRegistry::class)->begin($actor->id, $this->openKey, 'sales.open', null);
            $sale = app(CriticalSalesWrites::class)->run($actor->id, 'sales.open', $this->openKey, $payload,
                fn () => $this->sales()->open($actor->id, new OpenSale(SaleType::from($this->mode), $payload['table_id'])));
            $this->capture($sale);
            $this->mutatedThisRequest = true;
            $this->status = 'Venta iniciada.';
        });
    }

    public function selectCategory(string $id = ''): void
    {
        $actor = $this->actor();
        $this->attempt(function () use ($actor, $id): void {
            $category = $id === '' ? null : app(CatalogAdministration::class)->category($actor->id, SalesText::id($id));
            if ($category && ! $category->isActive) {
                throw new SalesConflict('La categoría no está disponible.');
            }
            $this->categoryFilter = $category->id ?? '';
            $this->categoryName = $category->name ?? '';
            $this->productPage = 1;
        });
    }

    public function clearSearch(): void
    {
        $this->actor();
        $this->search = '';
        $this->selectCategory();
    }

    public function gotoPage(string $target, int $page): void
    {
        $this->actor();
        abort_unless(in_array($target, ['productPage', 'categoryPage', 'salesPage', 'tablePage'], true) && $page > 0 && $page <= 1000000, 422);
        $this->{$target} = $page;
    }

    public function chooseProduct(string $id): void
    {
        $actor = $this->actor('sales.open.update');
        $this->attempt(function () use ($actor, $id): void {
            $product = app(CatalogReader::class)->forSale($actor->id, SalesText::id($id));
            $this->productId = $product->productId;
            $this->productName = $product->name;
            $this->itemId = null;
            $this->quantity = '1';
            $this->itemNote = '';
            $this->addKey = app(PosIntentRegistry::class)->key($actor->id, 'add', true);
        });
    }

    public function addProduct(): void
    {
        $actor = $this->actor('sales.open.update');
        if ($this->mutatedThisRequest) {
            $this->status = 'La intención ya fue confirmada.';

            return;
        }
        $this->attempt(function () use ($actor): void {
            $this->validate(['quantity' => ['required', 'regex:/\A[1-9][0-9]{0,9}\z/', 'integer', 'min:1', 'max:'.config('sales.max_quantity')], 'itemNote' => ['string', 'max:100']], $this->messages());
            abort_if($this->productId === null || $this->saleId === null, 422);
            $payload = ['product_id' => $this->productId, 'quantity' => (int) $this->quantity, 'note' => $this->itemNote, 'revision' => '"'.$this->revision.'"'];
            app(PosIntentRegistry::class)->begin($actor->id, $this->addKey, 'sales.'.$this->saleId.'.add', $this->saleId);
            $sale = app(CriticalSalesWrites::class)->run($actor->id, 'sales.'.$this->saleId.'.add', $this->addKey, $payload,
                fn () => app(CoordinateSalesWrite::class)->run($actor->id, $this->saleId, false, '"'.$this->revision.'"',
                    fn () => $this->sales()->addProduct($actor->id, $this->saleId, new AddProduct($this->productId, (int) $this->quantity, $this->itemNote))));
            $this->capture($sale);
            $this->mutatedThisRequest = true;
            $this->productId = null;
            $this->status = 'Producto agregado.';
        });
    }

    public function editItem(string $id): void
    {
        $this->actor('sales.open.update');
        foreach ($this->currentSale['items'] ?? [] as $item) {
            if ($item['id'] === $id && $item['removed_at'] === null) {
                $this->itemId = $id;
                $this->productId = null;
                $this->productName = $item['name'];
                $this->quantity = (string) $item['quantity'];
                $this->itemNote = $item['note'] ?? '';
                $this->resetErrorBag();

                return;
            }
        }
        abort(404);
    }

    public function adjustQuantity(string $id, int $delta): void
    {
        $this->actor('sales.open.update');
        if ($this->mutatedThisRequest) {
            $this->addError('operation', 'Espera la confirmación antes de enviar otra modificación.');

            return;
        }
        abort_unless(in_array($delta, [-1, 1], true), 422);
        $this->editItem($id);
        $next = (int) $this->quantity + $delta;
        if ($next < 1) {
            $this->addError('operation', 'La retirada requiere un motivo autorizado; no se elimina una línea al llegar a cero.');

            return;
        }
        $this->quantity = (string) $next;
        $this->saveQuantity();
    }

    public function saveQuantity(): void
    {
        $this->actor('sales.open.update');
        $this->attempt(function (): void {
            $this->validate(['quantity' => ['required', 'regex:/\A[1-9][0-9]{0,9}\z/', 'integer', 'min:1', 'max:'.config('sales.max_quantity')]], $this->messages());
            abort_if($this->itemId === null, 422);
            $this->mutate('quantity.'.$this->itemId, ['quantity' => (int) $this->quantity], fn ($actor) => $this->sales()->changeQuantity($actor, $this->saleId, $this->itemId, (int) $this->quantity));
        });
    }

    public function saveItemNote(): void
    {
        $this->actor('sales.open.update');
        $this->attempt(function (): void {
            $this->validate(['itemNote' => ['string', 'max:100']], $this->messages());
            abort_if($this->itemId === null, 422);
            $this->mutate('item-note.'.$this->itemId, ['note' => $this->itemNote], fn ($actor) => $this->sales()->editItemNote($actor, $this->saleId, $this->itemId, $this->itemNote));
        });
    }

    public function saveSaleNote(): void
    {
        $this->actor('sales.open.update');
        $this->attempt(function (): void {
            $this->validate(['saleNote' => ['string', 'max:150']], $this->messages());
            $this->mutate('note', ['note' => $this->saleNote], fn ($actor) => $this->sales()->editNote($actor, $this->saleId, $this->saleNote));
            $this->saleNote = $this->currentSale['note'] ?? '';
        });
    }

    public function pauseSale(): void
    {
        $this->actor('sales.open.update');
        $this->attempt(fn () => $this->mutate('pause', [], fn ($actor) => $this->sales()->pause($actor, $this->saleId)));
    }

    public function resumeSale(): void
    {
        $this->actor('sales.open.update');
        $this->attempt(fn () => $this->mutate('resume', [], fn ($actor) => $this->sales()->resume($actor, $this->saleId)));
    }

    /** @param Closure(string): SaleSnapshot $operation */
    private function mutate(string $name, array $payload, Closure $operation): void
    {
        $actor = $this->actor('sales.open.update');
        if ($this->saleId === null && $this->paidId !== null) {
            throw new SalesConflict('Una venta cobrada es de solo lectura.');
        }
        abort_if($this->saleId === null, 422);
        if ($this->mutatedThisRequest) {
            $this->addError('operation', 'Espera la confirmación antes de enviar otra modificación.');

            return;
        }
        $scope = 'sales.'.$this->saleId.'.'.$name;
        app(PosIntentRegistry::class)->begin($actor->id, $this->mutationKey, $scope, $this->saleId);
        $sale = app(CriticalSalesWrites::class)->run($actor->id, $scope, $this->mutationKey, $payload + ['revision' => '"'.$this->revision.'"'],
            fn () => app(CoordinateSalesWrite::class)->run($actor->id, $this->saleId, false, '"'.$this->revision.'"', fn () => $operation($actor->id)));
        $this->mutatedThisRequest = true;
        $this->capture($sale, false);
        $this->mutationKey = app(PosIntentRegistry::class)->key($actor->id, 'mutation', true);
        $this->status = 'Venta actualizada.';
    }

    private function capture(SaleSnapshot $sale, bool $replaceNote = true): void
    {
        $summary = $sale->sale;
        if ($summary->state === SaleState::Closed) {
            if ($this->saleId === $summary->id || ($this->saleId === null && app(PosIntentRegistry::class)->selection($this->actorContext)['sale_id'] === $summary->id)) {
                $this->clearSale();
                if ($this->intentPending) {
                    return;
                }
                $this->dispatch('pos-cart-cleared');
            }
            $this->paidId = $summary->id;
            $this->paidNumber = $summary->folio;

            return;
        }
        $this->reset('paidId', 'paidNumber');
        $this->managing = false;
        $this->mode = $summary->type->value;
        $this->saleId = $summary->id;
        app(PosIntentRegistry::class)->sale($this->actor()->id, $sale->sale->id);
        $this->tableId = $sale->sale->tableId;
        $this->revision = SalesRevision::of($sale);
        $this->currentSale = (new SaleResource($sale))->resolve(request());
        $this->dispatch('sale-ticket-refreshed', saleId: $this->saleId)->to(SaleActionsPanel::class);
        $this->dispatch('sale-ticket-refreshed', saleId: $this->saleId)->to(DiscountPanel::class);
        $this->dispatch('sale-ticket-refreshed', saleId: $this->saleId)->to(CheckoutPanel::class);
        $this->currentSale['table_name'] = $sale->sale->tableId === null ? null : $this->sales()->table($this->actor()->id, $sale->sale->tableId)->name;
        if ($replaceNote) {
            $this->saleNote = $sale->sale->note ?? '';
        }
    }

    private function messages(): array
    {
        return ['quantity.*' => 'Usa una cantidad entera entre 1 y '.config('sales.max_quantity').'.', 'itemNote.max' => 'La nota de producto admite hasta 100 caracteres.', 'saleNote.max' => 'La nota de venta admite hasta 150 caracteres.'];
    }

    private function attempt(Closure $operation, bool $reset = true): void
    {
        if ($reset) {
            $this->resetErrorBag();
            $this->status = '';
        }
        try {
            $operation();
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $field => $messages) {
                foreach ($messages as $message) {
                    $this->addError($field, $message);
                }
            }
        } catch (OperationRejected $exception) {
            $this->intentPending = $exception->apiCode === ApiCode::OPERATION_IN_PROGRESS;
            if ($exception->apiCode === ApiCode::VALIDATION_ERROR) {
                foreach ($exception->errors as $field => $messages) {
                    $this->addError($field, $messages[0]);
                }
            } else {
                $this->addError('operation', $exception->getMessage());
            }
        } catch (CashSessionUnavailable $exception) {
            $this->addError('operation', 'No hay una sesión de caja válida. Actualiza la venta y el estado de caja.');
        } catch (SalesDependencyUnavailable $exception) {
            $this->addError('operation', 'Operación no disponible: falta integrar caja, idempotencia o motivos autorizados.');
        } catch (SalesConflict $exception) {
            $this->addError('operation', 'No se confirmó el cambio. '.$exception->getMessage().' Actualiza la venta para revisar su estado.');
        } catch (ModelNotFoundException $exception) {
            $this->addError('operation', 'La venta, mesa o línea ya no está disponible. Actualiza la vista.');
        } catch (InvalidArgumentException $exception) {
            $this->addError('operation', 'Revisa los identificadores y filtros de la solicitud.');
        } catch (Throwable $exception) {
            if ($exception instanceof AuthorizationException || $exception instanceof HttpExceptionInterface) {
                throw $exception;
            }
            report($exception);
            $this->addError('operation', 'No fue posible conectar o completar la operación. Conservamos tus datos; vuelve a consultar antes de reintentar.');
        }
        if ($reset && $this->getErrorBag()->isNotEmpty()) {
            $this->dispatch('pos-error');
        }
    }

    public function render(): View
    {
        $actor = $this->actor();
        $products = $categories = $tables = $sales = null;
        $cash = $critical = $editable = $stale = false;
        $cashSessionId = null;
        $this->attempt(function () use ($actor, &$products, &$categories, &$tables, &$sales, &$cash, &$critical, &$editable, &$stale, &$cashSessionId): void {
            if ($this->intentPending) {
                return;
            }
            if ($this->managing) {
                $cashSessionId = app(SalesAvailability::class)->activeId($actor->id);
                $cash = $cashSessionId !== null;
                $critical = $cash && app(SalesAvailability::class)->critical();
                if ($cashSessionId === null) {
                    return;
                }
                $folio = trim($this->paidFolio);
                if ($folio !== '' && ! preg_match('/\A[0-9]{1,12}\z/', $folio)) {
                    throw ValidationException::withMessages(['paidFolio' => 'Escribe hasta doce dígitos del folio.']);
                }
                abort_if($this->saleType !== '' && ! SaleType::tryFrom($this->saleType), 422);
                $sales = $this->sales()->sales($actor->id, new SaleQuery(
                    state: SaleState::tryFrom($this->counterState), type: SaleType::tryFrom($this->saleType),
                    page: $this->salesPage, perPage: $this->salesSize, date: $this->saleDate ?: null,
                    order: $this->direction, cashSessionId: $cashSessionId, sort: $this->sort,
                    folioFragment: $folio === '' ? null : $folio,
                ));

                return;
            }
            $catalog = app(CatalogAdministration::class);
            $products = $catalog->products($actor->id, new ProductQuery(name: $this->search, categoryId: $this->categoryFilter === '' ? null : $this->categoryFilter, page: $this->productPage, perPage: 10, availableForSale: true));
            $categories = $catalog->categories($actor->id, new CategoryQuery(isActive: true, page: $this->categoryPage, perPage: 10));
            if ($this->mode === 'table') {
                $tables = $this->sales()->tables($actor->id, new TableQuery(page: $this->tablePage, perPage: 10, sort: 'display_order'));
            }
            $selected = $this->saleId === null ? null : $this->sales()->sale($actor->id, $this->saleId);
            $stale = $selected !== null && ! hash_equals($this->revision, SalesRevision::of($selected));
            $cashSessionId = app(SalesAvailability::class)->activeId($actor->id, $selected?->sale->cashSessionId);
            $cash = $cashSessionId !== null;
            $critical = $cash && app(SalesAvailability::class)->critical();
            $editable = ! $stale && $cash && in_array('sales.open.update', $actor->permissions, true) && ($selected?->sale->state === SaleState::Open);
        }, false);
        $images = [];
        foreach ($products->items ?? [] as $product) {
            if ($product->image !== null && config('filesystems.disks.'.$product->image->disk.'.visibility') === 'public') {
                $url = Storage::disk($product->image->disk)->url($product->image->key);
                if (str_starts_with($url, 'https://') || str_starts_with($url, 'http://') || (str_starts_with($url, '/') && ! str_starts_with($url, '//'))) {
                    $images[$product->id] = $url;
                }
            }
        }

        return view('sales::livewire.point-of-sale', compact('actor', 'products', 'categories', 'tables', 'sales', 'cash', 'critical', 'editable', 'stale', 'images', 'cashSessionId'));
    }
}
