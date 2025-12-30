<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\AdvOrder;
use App\Models\OrganizationBranche as Branch;
use Illuminate\Support\Facades\Auth;

class Orders extends Component
{
    use WithPagination;

    public $searchTerm = '';
    public $statusFilter = 'all';
    public $branchFilter = 'all'; // New: Branch filter
    public $dateFrom = '';
    public $dateTo = '';
    public $selectedOrder = null;
    public $showDetails = false;
    
    // Available status options
    public $statusOptions = [
        'all'              => 'all_orders',
        'pending'          => 'pending',
        'processing'       => 'processing',
        'confirmed'        => 'confirmed',
        'on_hold'          => 'on_hold',
        'shipped'          => 'shipped',
        'in_transit'       => 'in_transit',
        'out_for_delivery' => 'out_for_delivery',
        'delivered'        => 'delivered',
        'completed'        => 'completed',
        'cancelled'        => 'cancelled',
        'failed'           => 'failed',
        'returned'         => 'returned',
        'refunded'         => 'refunded',
    ];

    protected $queryString = [
        'searchTerm' => ['except' => ''],
        'statusFilter' => ['except' => 'all'],
        'branchFilter' => ['except' => 'all'], // New
    ];

    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingBranchFilter()
    {
        $this->resetPage();
    }

    public function viewOrderDetails($orderId)
    {
        $this->selectedOrder = AdvOrder::with([
            'organization',
            'branch',
            'user',
            'product'
        ])->find($orderId);
        
        $this->showDetails = true;
    }

    public function closeDetails()
    {
        $this->showDetails = false;
        $this->selectedOrder = null;
    }

    public function updateOrderStatus($orderId, $status)
    {
        $order = AdvOrder::find($orderId);
        
        if ($order) {
            $order->status = $status;
            $order->save();
            
            session()->flash('message', translate_inc('order_status_updated'));
            
            if ($this->selectedOrder && $this->selectedOrder->id == $orderId) {
                $this->selectedOrder->status = $status;
            }
        }
    }

    public function exportOrders($format = 'csv')
    {
        try {
            $organizationId = get_user_organization()->organization_id ?? 0;
            
            // Build the same query used for display
            $query = AdvOrder::with([
                'organization',
                'branch',
                'user',
                'product'
            ])->where('organization_id', $organizationId);

            // Apply all filters
            if ($this->searchTerm) {
                $query->where(function($q) {
                    $q->where('order_number', 'like', '%' . $this->searchTerm . '%')
                      ->orWhere('name', 'like', '%' . $this->searchTerm . '%')
                      ->orWhereHas('user', function($userQuery) {
                          $userQuery->where('name', 'like', '%' . $this->searchTerm . '%');
                      })
                      ->orWhereHas('product', function($productQuery) {
                          $productQuery->where('product_name', 'like', '%' . $this->searchTerm . '%');
                      });
                });
            }

            if ($this->statusFilter !== 'all') {
                $query->where('status', $this->statusFilter);
            }

            if ($this->branchFilter !== 'all') {
                $query->where('branch_id', $this->branchFilter);
            }

            if ($this->dateFrom) {
                $query->whereDate('created_at', '>=', $this->dateFrom);
            }
            if ($this->dateTo) {
                $query->whereDate('created_at', '<=', $this->dateTo);
            }

            $orders = $query->latest()->get();

            if ($orders->isEmpty()) {
                session()->flash('error', translate_inc('no_orders_to_export'));
                return;
            }

            // Prepare data for export
            $exportData = $orders->map(function($order) {
                $total = $order->price * $order->quantity * (1 - $order->discount / 100);
                
                return [
                    'Order Number' => $order->order_number,
                    'Order Name' => $order->name,
                    'Customer Name' => $order->user?->name ?? translate_inc('guest'),
                    'Customer Email' => $order->user?->email ?? '-',
                    'Customer Phone' => $order->user?->number ?? '-',
                    'Product' => localize($order->product?->product_name) ?? translate_inc('deleted_product'),
                    'Organization' => localize($order->organization?->name) ?? '-',
                    'Organization Number' => $order->organization?->organization_number ?? '-',
                    'Branch' => localize($order->branch?->name) ?? translate_inc('no_branch'),
                    'Branch Number' => $order->branch?->branche_number ?? '-',
                    'Unit Price' => number_format($order->price, 2),
                    'Quantity' => $order->quantity,
                    'Discount (%)' => $order->discount,
                    'Total Amount' => number_format($total, 2),
                    'Status' => translate_inc($order->status),
                    'IP Address' => $order->ip ?? '-',
                    'Created At' => $order->created_at->format('Y-m-d H:i:s'),
                    'Updated At' => $order->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            // Generate filename with filters applied
            $filename = 'orders_export_' . date('Y-m-d_His');
            if ($this->branchFilter !== 'all') {
                $branch = Branch::find($this->branchFilter);
                if ($branch) {
                    $filename .= '_branch_' . $branch->branche_number;
                }
            }
            if ($this->statusFilter !== 'all') {
                $filename .= '_status_' . $this->statusFilter;
            }

            if ($format === 'excel') {
                return $this->exportToExcel($exportData, $filename);
            } else {
                return $this->exportToCSV($exportData, $filename);
            }

        } catch (\Exception $e) {
            session()->flash('error', translate_inc('export_failed') . ': ' . $e->getMessage());
        }
    }

    private function exportToCSV($data, $filename)
    {
        $filename .= '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper Excel encoding
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Add headers
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()));
            }
            
            // Add data rows
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportToExcel($data, $filename)
    {
        // Using simple Excel XML format (compatible without external libraries)
        $filename .= '.xls';
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($data) {
            echo '<?xml version="1.0" encoding="UTF-8"?>';
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" ';
            echo 'xmlns:x="urn:schemas-microsoft-com:office:excel" ';
            echo 'xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet" ';
            echo 'xmlns:html="http://www.w3.org/TR/REC-html40">';
            echo '<Worksheet ss:Name="Orders">';
            echo '<Table>';
            
            // Header row
            if ($data->isNotEmpty()) {
                echo '<Row>';
                foreach (array_keys($data->first()) as $header) {
                    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($header) . '</Data></Cell>';
                }
                echo '</Row>';
            }
            
            // Data rows
            foreach ($data as $row) {
                echo '<Row>';
                foreach ($row as $cell) {
                    // Determine if cell is numeric
                    $type = is_numeric(str_replace([',', '.'], '', $cell)) ? 'Number' : 'String';
                    $value = $type === 'Number' ? str_replace(',', '', $cell) : htmlspecialchars($cell);
                    echo '<Cell><Data ss:Type="' . $type . '">' . $value . '</Data></Cell>';
                }
                echo '</Row>';
            }
            
            echo '</Table>';
            echo '</Worksheet>';
            echo '</Workbook>';
        };

        return response()->stream($callback, 200, $headers);
    }

    public function render()
    {
        $organizationId = get_user_organization()->organization_id ?? 0;

        // Get all branches for the filter dropdown
        $branches = Branch::where('organization_id', $organizationId)->get();

        $query = AdvOrder::with([
            'organization',
            'branch',
            'user',
            'product'
        ])->where('organization_id', $organizationId);

        // Search filter
        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('order_number', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('name', 'like', '%' . $this->searchTerm . '%')
                  ->orWhereHas('user', function($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->searchTerm . '%');
                  })
                  ->orWhereHas('product', function($productQuery) {
                      $productQuery->where('product_name', 'like', '%' . $this->searchTerm . '%');
                  });
            });
        }

        // Status filter
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        // Branch filter - NEW
        if ($this->branchFilter !== 'all') {
            $query->where('branch_id', $this->branchFilter);
        }

        // Date range filter
        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        // Base query for statistics
        $statsQuery = AdvOrder::where('organization_id', $organizationId);
        
        // Apply branch filter to statistics if selected
        if ($this->branchFilter !== 'all') {
            $statsQuery->where('branch_id', $this->branchFilter);
        }

        // Get statistics with branch filtering
        $statistics = [
            'total' => (clone $statsQuery)->count(),
            'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
            'processing' => (clone $statsQuery)->where('status', 'processing')->count(),
            'completed' => (clone $statsQuery)->where('status', 'completed')->count(),
            'cancelled' => (clone $statsQuery)->where('status', 'cancelled')->count(),
            'total_revenue' => (clone $statsQuery)->where('status', 'completed')
                ->selectRaw('SUM(price * quantity * (1 - discount/100)) as total')
                ->value('total') ?? 0,
        ];

        // Get branch-wise revenue breakdown
        $branchRevenue = AdvOrder::where('organization_id', $organizationId)
            ->where('status', 'completed')
            ->with('branch')
            ->selectRaw('branch_id, SUM(price * quantity * (1 - discount/100)) as revenue, COUNT(*) as orders_count')
            ->groupBy('branch_id')
            ->get()
            ->map(function($item) {
                return [
                    'branch_id' => $item->branch_id,
                    'branch_name' => $item->branch ? localize($item->branch->name) : translate_inc('no_branch'),
                    'branch_number' => $item->branch ? $item->branch->branche_number : '-',
                    'revenue' => $item->revenue,
                    'orders_count' => $item->orders_count,
                ];
            });
            // get_user_org_number($userId, get_user_organization()->organization_id)

        $orders = $query->latest()->paginate(20);

        return view('livewire.employee.orders', [
            'orders' => $orders,
            'statistics' => $statistics,
            'branches' => $branches,
            'branchRevenue' => $branchRevenue,
        ])->layout('components.layouts.employee');
    }
}