<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\{Organization, ProductView, OrganizationBranche};
use Illuminate\Support\Facades\DB;

class PurchaseRequestSupplier extends Component
{
    use WithPagination;

    public $searchTerm = '';
    public $sortBy = 'name';
    
    // Stats
    public $totalSuppliers = 0;
    public $totalBranches = 0;
    public $totalProducts = 0;
    public $inStockProducts = 0;

    public function mount()
    {
        $this->loadStats();
    }

    public function updatedSearchTerm()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function loadStats()
    {
        // Total suppliers with products in ProductView
        $this->totalSuppliers = ProductView::distinct('organization_id')->count('organization_id');
        
        // Total branches with products
        $this->totalBranches = OrganizationBranche::count();
        
        // Total products
        $this->totalProducts = ProductView::count();
        
        // In stock products
        $this->inStockProducts = ProductView::where('stock_quantity', '>', 0)->count();
    }

    public function viewSupplierProducts($supplierId)
    {
        // Redirect to products page with supplier filter
        return redirect()->route('customer.purchase-request.products', ['supplier' => $supplierId]);
    }

    public function getSuppliersProperty()
    {
        // Get organizations with product stats from ProductView ->query()
        $query = Organization::where(['status'=>'approved'])
            ->select('organizations.*')
            ->selectSub(
                ProductView::selectRaw('COUNT(*)')
                    ->whereColumn('organization_id', 'organizations.id'),
                'products_count'
            )
            ->selectSub(
                ProductView::selectRaw('COUNT(*)')
                    ->whereColumn('organization_id', 'organizations.id')
                    ->where('stock_quantity', '>', 0),
                'in_stock_count'
            )
            ->selectSub(
                ProductView::selectRaw('COUNT(*)')
                    ->whereColumn('organization_id', 'organizations.id')
                    ->where('discount', '>', 0),
                'discounted_count'
            )
            ->selectSub(
                OrganizationBranche::selectRaw('COUNT(*)')
                    ->whereColumn('organization_id', 'organizations.id'),
                'branches_count'
            )
            ->selectSub(
                ProductView::selectRaw('COALESCE(AVG(product_price), 0)')
                    ->whereColumn('organization_id', 'organizations.id'),
                'avg_price'
            )
            ->with(['branches' => function($q) {
                $q->limit(10);
            }])
            ->havingRaw('products_count > 0');

        // Search filter
        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('organization_number', 'like', '%' . $this->searchTerm . '%')
                   ->orWhere('description', 'like', '%' . $this->searchTerm . '%');
            });
        }

        // Sorting
        switch ($this->sortBy) {
            case 'products_count':
                $query->orderByDesc('products_count');
                break;
            case 'branches_count':
                $query->orderByDesc('branches_count');
                break;
            case 'name':
            default:
                $query->orderBy('name', 'asc');
                break;
        }

        // Get suppliers with pagination
        $suppliers = $query->paginate(10);

        // Load top products for each supplier
        foreach ($suppliers as $supplier) {
            $supplier->topProducts = ProductView::where('organization_id', $supplier->id)
                ->where('stock_quantity', '>', 0)
                ->orderBy('stock_quantity', 'desc')
                ->take(5)
                ->get();
        }

        return $suppliers;
    }

    public function render()
    {
        return view('livewire.customer.purchase-request-supplier', [
            'suppliers' => $this->suppliers
        ])->layout('components.layouts.customer');
    }
}