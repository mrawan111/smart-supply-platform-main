<?php
namespace App\Livewire\Employee;
use App\Models\AdvOrder as Order;
use App\Models\{Product,ProductChildern};
use App\Models\Stock;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\JobOffer;
use App\Models\User;
use Livewire\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Dashboard extends Component
{
    // Filters
    public $dateFilter = 'all';
    public $selectedBranch = '';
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

    // Charts & Lists Data
    public $ordersChartData = [];
    public $revenueChartData = [];
    public $topProducts = [];
    public $recentOrders = [];
    public $lowStockProducts = [];
    public $paymentStats = [];

    /**
     * Component Mount
     */
    public function mount()
    {
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    /**
     * Date Filter Updated
     */
    public function updatedDateFilter()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    /**
     * Branch Filter Updated
     */
    public function updatedSelectedBranch()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('charts-ready');
    }

    /**
     * Search Term Updated
     */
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

    /**
     * Generate Cache Key
     */
    private function getCacheKey($suffix = '')
    {
        $organizationId = get_user_organization()->organization_id ?? 0;
        $branch = $this->selectedBranch ?: 'all';
        return "dashboard_{$organizationId}_{$branch}_{$this->dateFilter}_{$suffix}";
    }

    /**
     * Clear Dashboard Cache
     */
    private function clearDashboardCache()
    {
        $suffixes = [
            'orders', 'revenue', 'invoices', 'products', 'stock', 
            'jobs', 'charts_orders', 'charts_revenue', 'top_products', 
            'recent_orders', 'payment'
        ];
        
        foreach ($suffixes as $suffix) {
            Cache::forget($this->getCacheKey($suffix));
        }
    }

    /**
     * Perform Product Search
     */
    private function performSearch()
    {
        try {
            $organizationId = get_user_organization()->organization_id;
            
            $cacheKey = "search_{$organizationId}_{$this->selectedBranch}_" . md5($this->searchTerm);
            
            $this->searchResults = Cache::remember($cacheKey, 300, function() use ($organizationId) {
                $query = ProductChildern::where('organization_id', $organizationId)
                    ->where('status', 'active');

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
                $this->generateSuggestions($organizationId);
            } else {
                $this->searchSuggestions = [];
            }

            $this->showSearchResults = true;
        } catch (\Exception $e) {
            Log::error('Search Error: ' . $e->getMessage());
            $this->searchResults = [];
            $this->searchSuggestions = [];
        }
    }

    /**
     * Generate Search Suggestions
     */
    private function generateSuggestions($organizationId)
    {
        try {
            $allProducts = Cache::remember("products_list_{$organizationId}", 600, function() use ($organizationId) {
                return ProductChildern::where('organization_id', $organizationId)
                    ->where('status', 'active')
                    ->select('id', 'name', 'sku')
                    ->get();
            });

            $suggestions = [];
            $searchLower = strtolower($this->searchTerm);

            foreach ($allProducts as $product) {
                $productName = is_string($product->name) 
                    ? json_decode($product->name, true) 
                    : (is_array($product->name) ? $product->name : ['en' => '', 'ar' => '']);
                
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
        } catch (\Exception $e) {
            Log::error('Suggestions Error: ' . $e->getMessage());
            $this->searchSuggestions = [];
        }
    }

    /**
     * Calculate String Similarity
     */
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

        // Bonus for partial matches
        if (strpos($str2, $str1) !== false || strpos($str1, $str2) !== false) {
            $similarity += 20;
        }

        return min(100, $similarity);
    }

    /**
     * Select Suggestion
     */
    public function selectSuggestion($productId)
    {
        try {
            $product = ProductChildern::find($productId);
            if ($product) {
                $productName = is_string($product->name) 
                    ? json_decode($product->name, true) 
                    : (is_array($product->name) ? $product->name : ['en' => '', 'ar' => '']);
                
                $this->searchTerm = $productName['en'] ?? $productName['ar'] ?? '';
                $this->performSearch();
            }
        } catch (\Exception $e) {
            Log::error('Select Suggestion Error: ' . $e->getMessage());
        }
    }

    /**
     * Clear Search
     */
    public function clearSearch()
    {
        $this->searchTerm = '';
        $this->searchResults = [];
        $this->searchSuggestions = [];
        $this->showSearchResults = false;
    }

    /**
     * Get Date Range
     */
    private function getDateRange()
    {
        $now = Carbon::now();
        
        return match($this->dateFilter) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            // 'month' => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
                        'month' => [$now->copy()->subDays(30), $now->copy()->endOfDay()],
            'year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            default => [null, null],
        };
    }

    /**
     * Apply Date Filter to Query
     */
    private function applyDateFilter($query)
    {
        [$startDate, $endDate] = $this->getDateRange();
        
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }
        
        return $query;
    }

    /**
     * Apply Branch Filter to Query
     */
    private function applyBranchFilter($query)
    {
        if ($this->selectedBranch) {
            $query->where('branch_id', $this->selectedBranch);
        }
        
        return $query;
    }

    /**
     * Load All Dashboard Data
     */
    public function loadDashboardData()
    {
        try {
            $organizationId = get_user_organization()->organization_id ?? 0;

            if (!$organizationId) {
                Log::warning('Dashboard: No organization ID found');
                return;
            }

            // Cache durations
            $shortCache = 60;    // 1 minute
            $mediumCache = 300;  // 5 minutes
            $longCache = 600;    // 10 minutes

            // Load all statistics
            $this->loadOrdersStatistics($organizationId, $shortCache);
            $this->loadInvoiceStatistics($organizationId, $mediumCache);
            $this->loadProductsStatistics($organizationId, $longCache);
            $this->loadStockStatistics($organizationId, $mediumCache);
            $this->loadJobOffersStatistics($organizationId, $longCache);
            $this->loadCustomersStatistics($longCache);

            // Load charts and lists
            $this->loadOrdersChart($organizationId);
            $this->loadRevenueChart($organizationId);
            $this->loadTopProducts($organizationId);
            $this->loadRecentOrders($organizationId);
            $this->loadPaymentStats($organizationId);

        } catch (\Exception $e) {
            Log::error('Dashboard Load Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            session()->flash('error', 'حدث خطأ في تحميل بيانات لوحة التحكم');
        }
    }

    /**
     * Load Orders Statistics
     */
    private function loadOrdersStatistics($organizationId, $cacheTime)
    {
        $ordersData = Cache::remember($this->getCacheKey('orders'), $cacheTime, function() use ($organizationId) {
            try {
                $ordersQuery = Order::where('organization_id', $organizationId);
                $ordersQuery = $this->applyDateFilter($ordersQuery);
                $ordersQuery = $this->applyBranchFilter($ordersQuery);

                return [
                    'total' => $ordersQuery->count(),
                    'pending' => (clone $ordersQuery)->where('status', 'pending')->count(),
                    'completed' => (clone $ordersQuery)->where('status', 'completed')->count(),
                    'revenue' => (clone $ordersQuery)->sum('price') ?? 0,
                ];
            } catch (\Exception $e) {
                Log::error('Orders Statistics Error: ' . $e->getMessage());
                return ['total' => 0, 'pending' => 0, 'completed' => 0, 'revenue' => 0];
            }
        });

        $this->totalOrders = $ordersData['total'];
        $this->pendingOrders = $ordersData['pending'];
        $this->completedOrders = $ordersData['completed'];
        $this->totalRevenue = $ordersData['revenue'];
    }

    /**
     * Load Invoice Statistics
     */
    private function loadInvoiceStatistics($organizationId, $cacheTime)
    {
        $invoiceData = Cache::remember($this->getCacheKey('invoices'), $cacheTime, function() use ($organizationId) {
            try {
                $invoicesQuery = Invoice::where('organization_id', $organizationId);
                $invoicesQuery = $this->applyDateFilter($invoicesQuery);
                $invoicesQuery = $this->applyBranchFilter($invoicesQuery);

                return [
                    'paid' => (clone $invoicesQuery)->where('status', 'paid')->sum('amount') ?? 0,
                    'unpaid' => (clone $invoicesQuery)->where('status', 'unpaid')->sum('amount') ?? 0,
                ];
            } catch (\Exception $e) {
                Log::error('Invoice Statistics Error: ' . $e->getMessage());
                return ['paid' => 0, 'unpaid' => 0];
            }
        });

        $this->totalPaid = $invoiceData['paid'];
        $this->totalUnpaid = $invoiceData['unpaid'];
    }

    /**
     * Load Products Statistics
     */
    private function loadProductsStatistics($organizationId, $cacheTime)
    {
        $this->totalProducts = Cache::remember($this->getCacheKey('products'), $cacheTime, function() use ($organizationId) {
            try {
                $productsQuery = ProductChildern::where('organization_id', $organizationId)
                    ->where('status', 'active');
                $productsQuery = $this->applyBranchFilter($productsQuery);

                return $productsQuery->count();
            } catch (\Exception $e) {
                Log::error('Products Statistics Error: ' . $e->getMessage());
                return 0;
            }
        });
    }

    /**
     * Load Stock Statistics
     */
    private function loadStockStatistics($organizationId, $cacheTime)
    {
        $stockData = Cache::remember($this->getCacheKey('stock'), $cacheTime, function() use ($organizationId) {
            try {
                $stockQuery = Stock::whereHas('product', function($q) use ($organizationId) {
                    $q->where('organization_id', $organizationId);
                })->whereRaw('quantity <= min_threshold');
                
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
            } catch (\Exception $e) {
                Log::error('Stock Statistics Error: ' . $e->getMessage());
                return ['count' => 0, 'products' => collect()];
            }
        });

        $this->lowStockCount = $stockData['count'];
        $this->lowStockProducts = $stockData['products'];
    }

    /**
     * Load Job Offers Statistics
     */
    private function loadJobOffersStatistics($organizationId, $cacheTime)
    {
        $this->activeJobOffers = Cache::remember($this->getCacheKey('jobs'), $cacheTime, function() use ($organizationId) {
            try {
                $jobsQuery = JobOffer::where('organization_id', $organizationId)
                    ->where('is_active', true);
                $jobsQuery = $this->applyBranchFilter($jobsQuery);

                return $jobsQuery->count();
            } catch (\Exception $e) {
                Log::error('Job Offers Statistics Error: ' . $e->getMessage());
                return 0;
            }
        });
    }

    /**
     * Load Customers Statistics
     */
    private function loadCustomersStatistics($cacheTime)
    {
        $this->totalCustomers = Cache::remember('total_customers', $cacheTime, function() {
            try {
                return User::where('role', 'customer')->count();
            } catch (\Exception $e) {
                Log::error('Customers Statistics Error: ' . $e->getMessage());
                return 0;
            }
        });
    }

    /**
     * Load Orders Chart Data
     */
    private function loadOrdersChart($organizationId)
    {
        $this->ordersChartData = Cache::remember($this->getCacheKey('charts_orders'), 300, function() use ($organizationId) {
            try {
                [$startDate, $endDate] = $this->getDateRange();
                
                $query = Order::where('organization_id', $organizationId)
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'));
                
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
            } catch (\Exception $e) {
                Log::error('Orders Chart Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Load Revenue Chart Data
     */
    private function loadRevenueChart($organizationId)
    {
        $this->revenueChartData = Cache::remember($this->getCacheKey('charts_revenue'), 300, function() use ($organizationId) {
            try {
                [$startDate, $endDate] = $this->getDateRange();
                
                $query = Order::where('organization_id', $organizationId)
                    ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(price) as revenue'));
                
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
            } catch (\Exception $e) {
                Log::error('Revenue Chart Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Load Top Products
     */
    private function loadTopProducts($organizationId)
    {
        $this->topProducts = Cache::remember($this->getCacheKey('top_products'), 300, function() use ($organizationId) {
            try {
                [$startDate, $endDate] = $this->getDateRange();
                
                $query = DB::table('adv_orders')
                    ->join('products', 'adv_orders.product_id', '=', 'products.id')
                    ->where('adv_orders.organization_id', $organizationId)
                    ->select(
                        'products.id',
                        'products.name',
                        'products.image',
                        DB::raw('SUM(adv_orders.quantity) as total_sold'),
                        DB::raw('SUM(adv_orders.price) as total_revenue')
                    );

                if ($startDate && $endDate) {
                    $query->whereBetween('adv_orders.created_at', [$startDate, $endDate]);
                }
                
                if ($this->selectedBranch) {
                    $query->where('adv_orders.branch_id', $this->selectedBranch);
                }

                $results = $query->groupBy('products.id', 'products.name', 'products.image')
                    ->orderBy('total_sold', 'desc')
                    ->limit(5)
                    ->get();

                // Convert to array for easier handling
                return $results->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'image' => $product->image,
                        'total_sold' => $product->total_sold,
                        'total_revenue' => $product->total_revenue
                    ];
                })->toArray();
            } catch (\Exception $e) {
                Log::error('Top Products Error: ' . $e->getMessage());
                return [];
            }
        });

        // dd(   $this->topProducts  );
    }

    /**
     * Load Recent Orders
     */
    private function loadRecentOrders($organizationId)
    {
        try {
            $query = Order::where('organization_id', $organizationId)
                ->with(['user', 'branch']);
            
            if ($this->selectedBranch) {
                $query->where('branch_id', $this->selectedBranch);
            }

            $this->recentOrders = $query->latest()
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            Log::error('Recent Orders Error: ' . $e->getMessage());
            $this->recentOrders = collect();
        }
    }

    /**
     * Load Payment Statistics
     */
    private function loadPaymentStats($organizationId)
    {
        $this->paymentStats = Cache::remember($this->getCacheKey('payment'), 300, function() use ($organizationId) {
            try {
                $query = Payment::whereHas('invoice', function($q) use ($organizationId) {
                    $q->where('organization_id', $organizationId);
                });

                $query = $this->applyDateFilter($query);

                $results = $query->select(
                        'payment_method', 
                        DB::raw('count(*) as count'), 
                        DB::raw('sum(amount) as total')
                    )
                    ->groupBy('payment_method')
                    ->get();

                return $results->map(function($payment) {
                    return [
                        'payment_method' => $payment->payment_method,
                        'count' => $payment->count,
                        'total' => $payment->total ?? 0
                    ];
                })->toArray();
            } catch (\Exception $e) {
                Log::error('Payment Stats Error: ' . $e->getMessage());
                return [];
            }
        });
    }

    /**
     * Refresh Dashboard Data
     */
    public function refreshDashboard()
    {
        $this->clearDashboardCache();
        $this->loadDashboardData();
        $this->dispatch('dashboard-refreshed');
        $this->dispatch('charts-ready');
        
        session()->flash('success', 'تم تحديث البيانات بنجاح');
    }

    /**
     * Render Component
     */
    public function render()
    {
        $organizationId = get_user_organization()->organization_id ?? 0;
        
        $branches = Cache::remember("branches_x_{$organizationId}", 1800, function() use ($organizationId) {
            try {
                return DB::table('organization_branches')
                    ->where('organization_id', $organizationId)
                    ->where('status', 'active')
                    ->get();
            } catch (\Exception $e) {
                Log::error('Branches Load Error: ' . $e->getMessage());
                return collect();
            }
        });
        // dd($branches);

        return view('livewire.employee.dashboard', [
            'branches' => $branches,
        ])->layout('components.layouts.employee');
    }
}