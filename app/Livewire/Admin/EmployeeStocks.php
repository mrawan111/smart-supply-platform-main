<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Stock;
use App\Models\Product;
use App\Models\ProductChildern;
use App\Models\Warehouses;
use App\Models\Organization;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StocksExport;

class EmployeeStocks extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $filter_warehouse = '';
    public $filter_product = '';
    public $filter_organization = '';
    public $filter_low_stock = false;
    public $filter_out_of_stock = false;
    public $filter_negotiable = false;

    // Modal states
    public $showStockModal = false;
    public $showMovementModal = false;
    public $showTransferModal = false;
    public $showBulkMovementModal = false;
    public $showBulkTransferModal = false;
    public $isEdit = false;

    // Stock form fields
    public $stock_id;
    public $product_id;
    public $product_childern_id;
    public $warehouse_id;
    public $organization_id;
    public $quantity = 0;
    public $min_threshold = 1;
    public $negotiation = false;

    // Movement form fields
    public $movement_type = 'in';
    public $movement_quantity;
    public $movement_reference;
    public $movement_notes;

    // Transfer form fields
    public $transfer_stock_id;
    public $transfer_from_warehouse_id;
    public $transfer_to_warehouse_id;
    public $transfer_quantity;
    public $transfer_reference;
    public $transfer_notes;

    // Bulk operations
    public $selectedStocks = [];
    public $selectAll = false;
    public $bulkMovementType = 'in';
    public $bulkMovementQuantity;
    public $bulkTransferWarehouseId;
    public $bulkTransferQuantity;

    protected $listeners = ['refreshStocks' => '$refresh'];

    public function mount()
    {
        // Admin can see all data - no organization filtering
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedStocks = Stock::with(['product', 'warehouse', 'organization'])
                ->when($this->search, function($query) {
                    $query->whereHas('product', function($q) {
                        $q->where('product_name', 'like', '%' . $this->search . '%')
                          ->orWhere('parent_sku', 'like', '%' . $this->search . '%');
                    })->orWhereHas('productChildern', function($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                          ->orWhere('sku', 'like', '%' . $this->search . '%');
                    });
                })
                ->when($this->filter_warehouse, fn($query) => $query->where('warehouse_id', $this->filter_warehouse))
                ->when($this->filter_product, fn($query) => $query->where('product_id', $this->filter_product))
                ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
                ->when($this->filter_low_stock, fn($query) => $query->lowStock()->where('quantity', '>', 0))
                ->when($this->filter_out_of_stock, fn($query) => $query->where('quantity', 0))
                ->when($this->filter_negotiable, fn($query) => $query->where('negotiation', 1))
                ->pluck('id')
                ->toArray();
        } else {
            $this->selectedStocks = [];
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterWarehouse()
    {
        $this->resetPage();
    }

    public function updatedFilterProduct()
    {
        $this->resetPage();
    }

    public function updatedFilterOrganization()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filter_warehouse = '';
        $this->filter_product = '';
        $this->filter_organization = '';
        $this->filter_low_stock = false;
        $this->filter_out_of_stock = false;
        $this->filter_negotiable = false;
        $this->selectedStocks = [];
        $this->selectAll = false;
        $this->resetPage();
    }

    public function openStockModal()
    {
        $this->reset([
            'stock_id', 'product_id', 'product_childern_id', 
            'warehouse_id', 'organization_id', 'quantity', 
            'min_threshold', 'negotiation', 'isEdit'
        ]);
        $this->quantity = 0;
        $this->min_threshold = 1;
        $this->showStockModal = true;
    }

    public function closeStockModal()
    {
        $this->showStockModal = false;
        $this->reset([
            'stock_id', 'product_id', 'product_childern_id', 
            'warehouse_id', 'organization_id', 'quantity', 
            'min_threshold', 'negotiation', 'isEdit'
        ]);
    }

    public function storeStock()
    {
        $this->validate([
            'product_childern_id' => 'required|exists:product_childerns,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'organization_id' => 'required|exists:organizations,id',
            'quantity' => 'required|integer|min:0',
            'min_threshold' => 'required|integer|min:0',
        ]);

        // Get product_id from product_childern
        $productChild = ProductChildern::findOrFail($this->product_childern_id);
        $this->product_id = $productChild->product_id;

        // Check if stock already exists
        $existingStock = Stock::where([
            'product_id' => $this->product_id,
            'product_childern_id' => $this->product_childern_id,
            'warehouse_id' => $this->warehouse_id,
            'organization_id' => $this->organization_id,
        ])->first();

        if ($existingStock) {
            session()->flash('error', translate_inc('stock_already_exists'));
            return;
        }

        Stock::create([
            'product_id' => $this->product_id,
            'product_childern_id' => $this->product_childern_id,
            'warehouse_id' => $this->warehouse_id,
            'organization_id' => $this->organization_id,
            'quantity' => $this->quantity,
            'min_threshold' => $this->min_threshold,
            'negotiation' => $this->negotiation ? 1 : 0,
        ]);

        session()->flash('message', translate_inc('stock_created_successfully'));
        $this->closeStockModal();
        $this->dispatch('refreshStocks');
    }

    public function editStock($stockId)
    {
        $stock = Stock::findOrFail($stockId);
        
        $this->stock_id = $stock->id;
        $this->product_id = $stock->product_id;
        $this->product_childern_id = $stock->product_childern_id;
        $this->warehouse_id = $stock->warehouse_id;
        $this->organization_id = $stock->organization_id;
        $this->quantity = $stock->quantity;
        $this->min_threshold = $stock->min_threshold;
        $this->negotiation = $stock->negotiation == 1;
        $this->isEdit = true;
        $this->showStockModal = true;
    }

    public function updateStock()
    {
        $this->validate([
            'quantity' => 'required|integer|min:0',
            'min_threshold' => 'required|integer|min:0',
        ]);

        $stock = Stock::findOrFail($this->stock_id);
        $stock->update([
            'quantity' => $this->quantity,
            'min_threshold' => $this->min_threshold,
            'negotiation' => $this->negotiation ? 1 : 0,
        ]);

        session()->flash('message', translate_inc('stock_updated_successfully'));
        $this->closeStockModal();
        $this->dispatch('refreshStocks');
    }

    public function deleteStock($stockId)
    {
        Stock::findOrFail($stockId)->delete();
        session()->flash('message', translate_inc('stock_deleted_successfully'));
    }

    public function toggleNegotiation($stockId)
    {
        $stock = Stock::findOrFail($stockId);
        $stock->update(['negotiation' => !$stock->negotiation]);
        session()->flash('message', translate_inc('negotiation_updated_successfully'));
    }

    public function toggleNegotiationForSelected($status)
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', translate_inc('no_items_selected'));
            return;
        }

        Stock::whereIn('id', $this->selectedStocks)->update(['negotiation' => $status]);
        session()->flash('message', translate_inc('bulk_negotiation_updated'));
        $this->selectedStocks = [];
        $this->selectAll = false;
    }

    // Movement methods
    public function openMovementModal($stockId)
    {
        $this->stock_id = $stockId;
        $this->reset(['movement_type', 'movement_quantity', 'movement_reference', 'movement_notes']);
        $this->movement_type = 'in';
        $this->showMovementModal = true;
    }

    public function closeMovementModal()
    {
        $this->showMovementModal = false;
        $this->reset(['stock_id', 'movement_type', 'movement_quantity', 'movement_reference', 'movement_notes']);
    }

    public function storeMovement()
    {
        $this->validate([
            'movement_type' => 'required|in:in,out,adjustment',
            'movement_quantity' => 'required|integer|min:1',
        ]);

        $stock = Stock::findOrFail($this->stock_id);

        DB::beginTransaction();
        try {
            // Create movement record
            StockMovement::create([
                'stock_id' => $stock->id,
                'type' => $this->movement_type,
                'quantity' => $this->movement_quantity,
                'reference' => $this->movement_reference,
                'notes' => $this->movement_notes,
                'user_id' => auth()->id(),
            ]);

            // Update stock quantity
            if ($this->movement_type === 'in') {
                $stock->increment('quantity', $this->movement_quantity);
            } elseif ($this->movement_type === 'out') {
                if ($stock->quantity < $this->movement_quantity) {
                    throw new \Exception(translate_inc('insufficient_stock'));
                }
                $stock->decrement('quantity', $this->movement_quantity);
            } elseif ($this->movement_type === 'adjustment') {
                $stock->update(['quantity' => $this->movement_quantity]);
            }

            DB::commit();
            session()->flash('message', translate_inc('movement_recorded_successfully'));
            $this->closeMovementModal();
            $this->dispatch('refreshStocks');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }

    // Transfer methods
    public function openTransferModal($stockId)
    {
        $stock = Stock::findOrFail($stockId);
        $this->transfer_stock_id = $stockId;
        $this->transfer_from_warehouse_id = $stock->warehouse_id;
        $this->reset(['transfer_to_warehouse_id', 'transfer_quantity', 'transfer_reference', 'transfer_notes']);
        $this->showTransferModal = true;
    }

    public function closeTransferModal()
    {
        $this->showTransferModal = false;
        $this->reset(['transfer_stock_id', 'transfer_from_warehouse_id', 'transfer_to_warehouse_id', 
                     'transfer_quantity', 'transfer_reference', 'transfer_notes']);
    }

    public function storeTransfer()
    {
        $this->validate([
            'transfer_to_warehouse_id' => 'required|exists:warehouses,id|different:transfer_from_warehouse_id',
            'transfer_quantity' => 'required|integer|min:1',
        ]);

        $sourceStock = Stock::findOrFail($this->transfer_stock_id);

        if ($sourceStock->quantity < $this->transfer_quantity) {
            session()->flash('error', translate_inc('insufficient_stock'));
            return;
        }

        DB::beginTransaction();
        try {
            // Decrease from source
            $sourceStock->decrement('quantity', $this->transfer_quantity);

            StockMovement::create([
                'stock_id' => $sourceStock->id,
                'type' => 'out',
                'quantity' => $this->transfer_quantity,
                'reference' => $this->transfer_reference,
                'notes' => 'Transfer to warehouse: ' . $this->transfer_to_warehouse_id . '. ' . $this->transfer_notes,
                'user_id' => auth()->id(),
            ]);

            // Increase in destination or create new stock
            $destinationStock = Stock::firstOrCreate(
                [
                    'product_id' => $sourceStock->product_id,
                    'product_childern_id' => $sourceStock->product_childern_id,
                    'warehouse_id' => $this->transfer_to_warehouse_id,
                    'organization_id' => $sourceStock->organization_id,
                ],
                [
                    'quantity' => 0,
                    'min_threshold' => $sourceStock->min_threshold,
                    'negotiation' => $sourceStock->negotiation,
                ]
            );

            $destinationStock->increment('quantity', $this->transfer_quantity);

            StockMovement::create([
                'stock_id' => $destinationStock->id,
                'type' => 'in',
                'quantity' => $this->transfer_quantity,
                'reference' => $this->transfer_reference,
                'notes' => 'Transfer from warehouse: ' . $this->transfer_from_warehouse_id . '. ' . $this->transfer_notes,
                'user_id' => auth()->id(),
            ]);

            DB::commit();
            session()->flash('message', translate_inc('transfer_completed_successfully'));
            $this->closeTransferModal();
            $this->dispatch('refreshStocks');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }

    // Bulk operations
    public function openBulkMovementModal()
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', translate_inc('no_items_selected'));
            return;
        }
        $this->reset(['bulkMovementType', 'bulkMovementQuantity']);
        $this->bulkMovementType = 'in';
        $this->showBulkMovementModal = true;
    }

    public function closeBulkMovementModal()
    {
        $this->showBulkMovementModal = false;
        $this->reset(['bulkMovementType', 'bulkMovementQuantity']);
    }

    public function processBulkMovement()
    {
        $this->validate([
            'bulkMovementType' => 'required|in:in,out,adjustment',
            'bulkMovementQuantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $stocks = Stock::whereIn('id', $this->selectedStocks)->get();

            foreach ($stocks as $stock) {
                StockMovement::create([
                    'stock_id' => $stock->id,
                    'type' => $this->bulkMovementType,
                    'quantity' => $this->bulkMovementQuantity,
                    'reference' => 'Bulk Movement',
                    'notes' => 'Bulk operation',
                    'user_id' => auth()->id(),
                ]);

                if ($this->bulkMovementType === 'in') {
                    $stock->increment('quantity', $this->bulkMovementQuantity);
                } elseif ($this->bulkMovementType === 'out') {
                    if ($stock->quantity >= $this->bulkMovementQuantity) {
                        $stock->decrement('quantity', $this->bulkMovementQuantity);
                    }
                } elseif ($this->bulkMovementType === 'adjustment') {
                    $stock->update(['quantity' => $this->bulkMovementQuantity]);
                }
            }

            DB::commit();
            session()->flash('message', translate_inc('bulk_movement_completed'));
            $this->closeBulkMovementModal();
            $this->selectedStocks = [];
            $this->selectAll = false;
            $this->dispatch('refreshStocks');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }

    public function openBulkTransferModal()
    {
        if (empty($this->selectedStocks)) {
            session()->flash('error', translate_inc('no_items_selected'));
            return;
        }
        $this->reset(['bulkTransferWarehouseId', 'bulkTransferQuantity']);
        $this->showBulkTransferModal = true;
    }

    public function closeBulkTransferModal()
    {
        $this->showBulkTransferModal = false;
        $this->reset(['bulkTransferWarehouseId', 'bulkTransferQuantity']);
    }

    public function processBulkTransfer()
    {
        $this->validate([
            'bulkTransferWarehouseId' => 'required|exists:warehouses,id',
            'bulkTransferQuantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $stocks = Stock::whereIn('id', $this->selectedStocks)->get();

            foreach ($stocks as $sourceStock) {
                if ($sourceStock->warehouse_id == $this->bulkTransferWarehouseId) {
                    continue; // Skip same warehouse
                }

                if ($sourceStock->quantity < $this->bulkTransferQuantity) {
                    continue; // Skip insufficient stock
                }

                // Decrease from source
                $sourceStock->decrement('quantity', $this->bulkTransferQuantity);

                StockMovement::create([
                    'stock_id' => $sourceStock->id,
                    'type' => 'out',
                    'quantity' => $this->bulkTransferQuantity,
                    'reference' => 'Bulk Transfer',
                    'notes' => 'Bulk transfer operation',
                    'user_id' => auth()->id(),
                ]);

                // Increase in destination
                $destinationStock = Stock::firstOrCreate(
                    [
                        'product_id' => $sourceStock->product_id,
                        'product_childern_id' => $sourceStock->product_childern_id,
                        'warehouse_id' => $this->bulkTransferWarehouseId,
                        'organization_id' => $sourceStock->organization_id,
                    ],
                    [
                        'quantity' => 0,
                        'min_threshold' => $sourceStock->min_threshold,
                        'negotiation' => $sourceStock->negotiation,
                    ]
                );

                $destinationStock->increment('quantity', $this->bulkTransferQuantity);

                StockMovement::create([
                    'stock_id' => $destinationStock->id,
                    'type' => 'in',
                    'quantity' => $this->bulkTransferQuantity,
                    'reference' => 'Bulk Transfer',
                    'notes' => 'Bulk transfer operation',
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();
            session()->flash('message', translate_inc('bulk_transfer_completed'));
            $this->closeBulkTransferModal();
            $this->selectedStocks = [];
            $this->selectAll = false;
            $this->dispatch('refreshStocks');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', $e->getMessage());
        }
    }

    public function exportStocks()
    {
        try {
            return Excel::download(new StocksExport(
                $this->search,
                $this->filter_warehouse,
                $this->filter_product,
                $this->filter_organization,
                $this->filter_low_stock,
                $this->filter_out_of_stock,
                $this->filter_negotiable
            ), 'stocks_export_' . date('Y-m-d_His') . '.xlsx');
        } catch (\Exception $e) {
            session()->flash('error', 'Export failed: ' . $e->getMessage());
        }
    }

    public function render()
    {
        // Get statistics for all organizations
        $statistics = [
            'total_products' => Stock::distinct('product_id')->count('product_id'),
            'low_stock_count' => Stock::lowStock()->where('quantity', '>', 0)->count(),
            'out_of_stock_count' => Stock::where('quantity', 0)->count(),
            'total_value' => Stock::join('product_childerns', 'stocks.product_childern_id', '=', 'product_childerns.id')
                ->select(DB::raw('SUM(stocks.quantity * product_childerns.price) as total'))
                ->value('total') ?? 0,
        ];

        // Get all stocks with filters
        $stocks = Stock::with(['product', 'productChildern', 'warehouse', 'organization'])
            ->when($this->search, function($query) {
                $query->whereHas('product', function($q) {
                    $q->where('product_name', 'like', '%' . $this->search . '%')
                      ->orWhere('parent_sku', 'like', '%' . $this->search . '%');
                })->orWhereHas('productChildern', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('sku', 'like', '%' . $this->search . '%');
                })->orWhereHas('warehouse', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                })->orWhereHas('organization', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter_warehouse, fn($query) => $query->where('warehouse_id', $this->filter_warehouse))
            ->when($this->filter_product, fn($query) => $query->where('product_id', $this->filter_product))
            ->when($this->filter_organization, fn($query) => $query->where('organization_id', $this->filter_organization))
            ->when($this->filter_low_stock, fn($query) => $query->lowStock()->where('quantity', '>', 0))
            ->when($this->filter_out_of_stock, fn($query) => $query->where('quantity', 0))
            ->when($this->filter_negotiable, fn($query) => $query->where('negotiation', 1))
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Get all organizations for filter
        $organizations = Organization::orderBy('name')->get();

        // Get all warehouses
        $warehouses = Warehouses::orderBy('name')->get();

        // Get all product variants
        $products = ProductChildern::with('product')->orderBy('name')->get();

        return view('livewire.admin.employee-stocks', [
            'stocks' => $stocks,
            'warehouses' => $warehouses,
            'products' => $products,
            'organizations' => $organizations,
            'statistics' => $statistics,
        ])->layout('components.layouts.admin');
    }
}