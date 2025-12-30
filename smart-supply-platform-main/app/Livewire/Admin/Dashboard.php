<?php

namespace App\Livewire\Admin;

use App\Models\AdvOrder as Order;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\JobOffer;
use App\Models\User;
use App\Models\Visitor;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class Dashboard extends Component
{
    public $dateFilter = 'all';
    public $selectedBranch = '';
    public $selectedOrganization = '';
    public $searchTerm = '';
    public $searchResults = [];
    public $searchSuggestions = [];
    public $showSearchResults = false;

    // Statistics
    public $totalOrders = 0;
    public $pendingOrders = 0;
    public $completedOrders = 0;
    public $totalRevenue = 0;
    public $totalPaid = 0;
    public $totalUnpaid = 0;
    public $totalProducts = 0;
    public $lowStockCount = 0;
    public $activeJobOffers = 0;
    public $totalCustomers = 0;
    public $totalOrganizations = 0;
    
    // Visitor Statistics
    public $totalVisitors = 0;
    public $todayVisitors = 0;
    public $uniqueVisitors = 0;
    public $botVisitors = 0;
    public $topCountries = [];
    public $topPages = [];
    public $deviceStats = [];
    public $browserStats = [];

    // Charts Data
    public $ordersChartData = [];
    public $revenueChartData = [];
    public $visitorsChartData = [];
    public $topProducts = [];
    public $recentOrders = [];
    public $lowStockProducts = [];
    public $paymentStats = [];

    public function mount()
    {
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    public function updatedDateFilter()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    public function updatedSelectedBranch()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    public function updatedSelectedOrganization()
    {
        $this->clearDashboardCache();
        $this->selectedBranch = ''; // Reset branch when organization changes
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    public function updatedSearchTerm()
    {
        if (strlen($this->searchTerm) >= 2) {
            $this->performSearch();
        } else {
            $this->searchResults = [];
            $this->searchSuggestions = [];
            $this->showSearchResults = false;
        }
    }

    private function getCacheKey($suffix = '')
    {
        $org = $this->selectedOrganization ?: 'all';
        $branch = $this->selectedBranch ?: 'all';
        return "dashboard_admin_global_{$org}_{$branch}_{$this->dateFilter}_{$suffix}";
    }

    private function clearDashboardCache()
    {
        $suffixes = ['orders', 'revenue', 'invoices', 'products', 'stock', 'jobs', 
                     'charts', 'top_products', 'recent_orders', 'payments', 'visitors',
                     'visitor_stats', 'organizations'];
        
        foreach ($suffixes as $suffix) {
            Cache::forget($this->getCacheKey($suffix));
        }
    }

    private function performSearch()
    {
        $cacheKey = "search_admin_global_{$this->selectedOrganization}_{$this->selectedBranch}_" . md5($this->searchTerm);
        
        $this->searchResults = Cache::remember($cacheKey, 300, function() {
            $query = Product::where('status', 'active');

            if ($this->selectedOrganization) {
                $query->where('organization_id', $this->selectedOrganization);
            }

            if ($this->selectedBranch) {
                $query->where('branch_id', $this->selectedBranch);
            }

            return $query->where(function($q) {
                    $q->where('name', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('sku', 'LIKE', '%' . $this->searchTerm . '%')
                      ->orWhere('description', 'LIKE', '%' . $this->searchTerm . '%');
                })
                ->limit(10)
                ->get();
        });

        if ($this->searchResults->count() < 5) {
            $this->generateSuggestions();
        } else {
            $this->searchSuggestions = [];
        }

        $this->showSearchResults = true;
    }

    private function generateSuggestions()
    {
        $allProducts = Cache::remember("products_list_admin_global", 600, function() {
            return Product::where('status', 'active')
                ->select('id', 'name', 'sku')
                ->get();
        });

        $suggestions = [];
        $searchLower = strtolower($this->searchTerm);

        foreach ($allProducts as $product) {
            $productName = is_string($product->name) 
                ? json_decode($product->name, true) 
                : $product->name;
            
            $nameEn = strtolower($productName['en'] ?? '');
            $nameAr = strtolower($productName['ar'] ?? '');
            $sku = strtolower($product->sku ?? '');

            $similarityEn = $this->calculateSimilarity($searchLower, $nameEn);
            $similarityAr = $this->calculateSimilarity($searchLower, $nameAr);
            $similaritySku = $this->calculateSimilarity($searchLower, $sku);

            $maxSimilarity = max($similarityEn, $similarityAr, $similaritySku);

            if ($maxSimilarity >= 60) {
                $suggestions[] = [
                    'id' => $product->id,
                    'name' => $productName,
                    'sku' => $product->sku,
                    'similarity' => $maxSimilarity
                ];
            }
        }

        usort($suggestions, function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });

        $this->searchSuggestions = array_slice($suggestions, 0, 5);
    }

    private function calculateSimilarity($str1, $str2)
    {
        if (empty($str1) || empty($str2)) {
            return 0;
        }

        $maxLen = max(strlen($str1), strlen($str2));
        if ($maxLen == 0) {
            return 100;
        }

        $distance = levenshtein($str1, $str2);
        $similarity = (1 - ($distance / $maxLen)) * 100;

        if (strpos($str2, $str1) !== false || strpos($str1, $str2) !== false) {
            $similarity += 20;
        }

        return min(100, $similarity);
    }

    public function selectSuggestion($productId)
    {
        $product = Product::find($productId);
        if ($product) {
            $productName = is_string($product->name) 
                ? json_decode($product->name, true) 
                : $product->name;
            
            $this->searchTerm = $productName['en'] ?? $productName['ar'] ?? '';
            $this->performSearch();
        }
    }

    public function clearSearch()
    {
        $this->searchTerm = '';
        $this->searchResults = [];
        $this->searchSuggestions = [];
        $this->showSearchResults = false;
    }

    private function getDateRange()
    {
        $now = Carbon::now();
        
        return match($this->dateFilter) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
           'month' => [$now->copy()->subDays(30), $now->copy()->endOfDay()],
            // 'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            default => [null, null],
        };
    }

    private function applyDateFilter($query)
    {
        [$startDate, $endDate] = $this->getDateRange();
        
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        return $query;
    }

    private function applyBranchFilter($query)
    {
        if ($this->selectedBranch) {
            $query->where('branch_id', $this->selectedBranch);
        }
        
        return $query;
    }

    private function applyOrganizationFilter($query)
    {
        if ($this->selectedOrganization) {
            $query->where('organization_id', $this->selectedOrganization);
        }
        
        return $query;
    }

    public function loadDashboardData()
    {
        $shortCache = 60;
        $mediumCache = 300;
        $longCache = 600;

        // Total Organizations
        $this->totalOrganizations = Cache::remember($this->getCacheKey('organizations'), $longCache, function() {
            return DB::table('organizations')->where('status', 'approved')->count();
        });

        // Orders Statistics
        $ordersData = Cache::remember($this->getCacheKey('orders'), $shortCache, function() {
            $ordersQuery = Order::query();
            $ordersQuery = $this->applyOrganizationFilter($ordersQuery);
            $ordersQuery = $this->applyDateFilter($ordersQuery);
            $ordersQuery = $this->applyBranchFilter($ordersQuery);

            return [
                'total' => $ordersQuery->count(),
                'pending' => (clone $ordersQuery)->where('status', 'pending')->count(),
                'completed' => (clone $ordersQuery)->where('status', 'completed')->count(),
                'revenue' => (clone $ordersQuery)->sum('price'),
            ];
        });

        // dd( $ordersData );

        $this->totalOrders = $ordersData['total'];
        $this->pendingOrders = $ordersData['pending'];
        $this->completedOrders = $ordersData['completed'];
        $this->totalRevenue = $ordersData['revenue'];

        // Invoice Statistics
        $invoiceData = Cache::remember($this->getCacheKey('invoices'), $mediumCache, function() {
            $invoicesQuery = Invoice::query();
            $invoicesQuery = $this->applyOrganizationFilter($invoicesQuery);
            $invoicesQuery = $this->applyDateFilter($invoicesQuery);
            $invoicesQuery = $this->applyBranchFilter($invoicesQuery);

            return [
                'paid' => (clone $invoicesQuery)->where('status', 'paid')->sum('amount'),
                'unpaid' => (clone $invoicesQuery)->where('status', 'unpaid')->sum('amount'),
            ];
        });

        $this->totalPaid = $invoiceData['paid'];
        $this->totalUnpaid = $invoiceData['unpaid'];

        // Products Statistics
        $productData = Cache::remember($this->getCacheKey('products'), $longCache, function() {
            $productsQuery = Product::where('status', 'active');
            $productsQuery = $this->applyOrganizationFilter($productsQuery);
            $productsQuery = $this->applyBranchFilter($productsQuery);

            return $productsQuery->count();
        });

        $this->totalProducts = $productData;

        // Low Stock Products
        $stockData = Cache::remember($this->getCacheKey('stock'), $mediumCache, function() {
            $stockQuery = Stock::whereRaw('quantity <= min_threshold');
            
            if ($this->selectedOrganization) {
                $stockQuery->whereHas('product', function($q) {
                    $q->where('organization_id', $this->selectedOrganization);
                });
            }
            
            if ($this->selectedBranch) {
                $stockQuery->whereHas('warehouse', function($q) {
                    $q->where('branch_id', $this->selectedBranch);
                });
            }

            return [
                'count' => $stockQuery->count(),
                'products' => $stockQuery->with(['product', 'warehouse'])
                    ->limit(5)
                    ->get()
            ];
        });

        $this->lowStockCount = $stockData['count'];
        $this->lowStockProducts = $stockData['products'];

        // Job Offers
        $this->activeJobOffers = Cache::remember($this->getCacheKey('jobs'), $longCache, function() {
            $jobsQuery = JobOffer::where('is_active', true);
            $jobsQuery = $this->applyOrganizationFilter($jobsQuery);
            $jobsQuery = $this->applyBranchFilter($jobsQuery);

            return $jobsQuery->count();
        });

        // Customers
        $this->totalCustomers = Cache::remember('total_customers_admin_global', $longCache, function() {
            return User::where('role', 'customer')->count();
        });

        // Visitor Statistics
        $this->loadVisitorStats();

        // Charts Data
        $this->loadOrdersChart();
        $this->loadRevenueChart();
        $this->loadVisitorsChart();
        $this->loadTopProducts();
        $this->loadRecentOrders();
        $this->loadPaymentStats();
    }

    private function loadVisitorStats()
    {
        $visitorData = Cache::remember($this->getCacheKey('visitors'), 300, function() {
            [$startDate, $endDate] = $this->getDateRange();
            
            $query = Visitor::query();
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            $todayQuery = Visitor::whereDate('created_at', Carbon::today());

            return [
                'total' => $query->count(),
                'today' => $todayQuery->count(),
                'unique' => $query->distinct('ip_address')->count('ip_address'),
                'bots' => $query->where('is_bot', 1)->count(),
                'top_countries' => (clone $query)->select('country', DB::raw('count(*) as count'))
                    ->whereNotNull('country')
                    ->groupBy('country')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
                'top_pages' => (clone $query)->select('page', DB::raw('count(*) as count'))
                    ->groupBy('page')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
                'devices' => (clone $query)->select('device', DB::raw('count(*) as count'))
                    ->whereNotNull('device')
                    ->groupBy('device')
                    ->get(),
                'browsers' => (clone $query)->select('browser', DB::raw('count(*) as count'))
                    ->whereNotNull('browser')
                    ->groupBy('browser')
                    ->orderBy('count', 'desc')
                    ->limit(5)
                    ->get(),
            ];
        });

        $this->totalVisitors = $visitorData['total'];
        $this->todayVisitors = $visitorData['today'];
        $this->uniqueVisitors = $visitorData['unique'];
        $this->botVisitors = $visitorData['bots'];
        $this->topCountries = $visitorData['top_countries'];
        $this->topPages = $visitorData['top_pages'];
        $this->deviceStats = $visitorData['devices'];
        $this->browserStats = $visitorData['browsers'];
    }

    private function loadOrdersChart()
    {
        $this->ordersChartData = Cache::remember($this->getCacheKey('charts_orders'), 300, function() {
            [$startDate, $endDate] = $this->getDateRange();
            
            $query = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'));
            
            $query = $this->applyOrganizationFilter($query);
            
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            
            if ($this->selectedBranch) {
                $query->where('branch_id', $this->selectedBranch);
            }

            return $query->groupBy('date')
                ->orderBy('date')
                ->limit(30)
                ->get()
                ->toArray();
        });
    }

    private function loadRevenueChart()
    {
        $this->revenueChartData = Cache::remember($this->getCacheKey('charts_revenue'), 300, function() {
            [$startDate, $endDate] = $this->getDateRange();
            
            $query = Order::select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(price) as revenue'));
            
            $query = $this->applyOrganizationFilter($query);
            
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
            
            if ($this->selectedBranch) {
                $query->where('branch_id', $this->selectedBranch);
            }

            return $query->groupBy('date')
                ->orderBy('date')
                ->limit(30)
                ->get()
                ->toArray();
        });
    }

    private function loadVisitorsChart()
    {
        $this->visitorsChartData = Cache::remember($this->getCacheKey('charts_visitors'), 300, function() {
            [$startDate, $endDate] = $this->getDateRange();
            
            $query = Visitor::select(
                DB::raw('DATE(created_at) as date'), 
                DB::raw('count(*) as count'),
                DB::raw('count(DISTINCT ip_address) as unique_count')
            );
            
            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            return $query->groupBy('date')
                ->orderBy('date')
                ->limit(30)
                ->get()
                ->toArray();
        });
    }

    private function loadTopProducts()
    {

        $this->topProducts = Cache::remember($this->getCacheKey('top_product'), 300, function() {
            [$startDate, $endDate] = $this->getDateRange();
          $query = DB::table('adv_orders')
                // ->join('orders', 'adv_orders.order_id', '=', 'adv_orders.id')
                ->join('products', 'adv_orders.product_id', '=', 'products.id')
                // ->where('adv_orders.organization_id', $this->selectedOrganization)
                ->select(
                    'products.id',
                    'products.name',
                    'products.image',
                    DB::raw('SUM(adv_orders.quantity) as total_sold'),
                    DB::raw('SUM(adv_orders.price) as total_revenue')
                );

            if ($this->selectedOrganization) {
                $query->where('adv_orders.organization_id', $this->selectedOrganization);
            }

            if ($startDate && $endDate) {
                $query->whereBetween('adv_orders.created_at', [$startDate, $endDate]);
            }
            
            if ($this->selectedBranch) {
                $query->where('adv_orders.branch_id', $this->selectedBranch);
            }

            return $query->groupBy('products.id', 'products.name', 'products.image')
                ->orderBy('total_sold', 'desc')
                ->limit(5)
                ->get()
                ->toArray();
        });
    }

    private function loadRecentOrders()
    {
        $query = Order::with(['client', 'branch']);
        
        if ($this->selectedOrganization) {
            $query->where('organization_id', $this->selectedOrganization);
        }
        
        if ($this->selectedBranch) {
            $query->where('branch_id', $this->selectedBranch);
        }

        $this->recentOrders = $query->latest()
            ->limit(5)
            ->get();
    }

    private function loadPaymentStats()
    {
        $this->paymentStats = Cache::remember($this->getCacheKey('payments'), 300, function() {
            $query = Payment::query();

            if ($this->selectedOrganization) {
                $query->whereHas('invoice', function($q) {
                    $q->where('organization_id', $this->selectedOrganization);
                });
            }

            $query = $this->applyDateFilter($query);

            return $query->select('payment_method', DB::raw('count(*) as count'), DB::raw('sum(amount) as total'))
                ->groupBy('payment_method')
                ->get()
                ->toArray();
        });
    }

    public function refreshDashboard()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('dashboard-refreshed');
        $this->dispatch('charts-ready');
    }

    public function render()
    {
        $branches = Cache::remember("branches_admin_global_{$this->selectedOrganization}", 1800, function() {
            $query = DB::table('organization_branches')
                ->where('status', 'active');
            
            if ($this->selectedOrganization) {
                $query->where('organization_id', $this->selectedOrganization);
            }
            
            return $query->get();
        });

        $organizations = Cache::remember("organizations_li", 1800, function() {
            return DB::table('organizations')
                ->where('status', 'approved')
                // ->select('id', 'name')
                ->get();
        });
// dd($this->visitorsChartData);
// ordersChartData
// revenueChartData
// visitorsChartData
        return view('livewire.admin.dashboard', [
            'branches' => $branches,
            'organizations' => $organizations,
        ])
        ->layout('components.layouts.admin');
    }
}