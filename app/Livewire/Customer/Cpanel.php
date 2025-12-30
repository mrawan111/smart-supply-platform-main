<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\AdvOrder;
use App\Models\CartWishlist;
use App\Models\Product;
use App\Models\{Organization,Activity};
use App\Models\Offer;
use App\Models\JobOffer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Cpanel extends Component
{
    public $user;
    public $stats = [];
    public $recentOrders = [];
    public $specialOffers = [];
    public $featuredVendors = [];
    public $activityFeed = [];
    public $jobOffers = [];
    public $activeOffersTab = 'product_offers';

    // Cache durations in seconds
    const CACHE_SHORT = 60;
    const CACHE_MEDIUM = 300;
    const CACHE_LONG = 1800;
    const CACHE_VERY_LONG = 3600;

    public function mount()
    {
        $this->user = Auth::user();
        $this->loadStats();
        $this->loadRecentOrders();
        $this->loadSpecialOffers();
        $this->loadFeaturedVendors();
        $this->loadActivityFeed();
        $this->loadJobOffers();
    }

    private function getCacheKey($suffix)
    {
        return "customer_cpanel_{$this->user->id}_{$suffix}";
    }

    public function refreshDashboard()
    {
        $this->clearAllCache();
        $this->mount();
        $this->dispatch('dashboard-refreshed');
    }

    private function clearAllCache()
    {
        $cacheKeys = [
            'stats', 'recent_orders', 'special_offers', 'job_offers',
            'featured_vendors', 'activity_feed'
        ];

        foreach ($cacheKeys as $key) {
            Cache::forget($this->getCacheKey($key));
        }
    }

    public function loadStats()
    {
        $this->stats = Cache::remember(
            $this->getCacheKey('stats'),
            self::CACHE_SHORT,
            function () {
                $userId = $this->user->id;

                return [
                    // الطلبات النشطة (pending + processing)
                    'active_orders' => AdvOrder::where('user_id', $userId)
                        ->whereIn('status', ['pending', 'processing'])
                        ->count(),
                    
                    // الطلبات المكتملة هذا الشهر
                    'completed_orders' => AdvOrder::where('user_id', $userId)
                        ->where('status', 'completed')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count(),
                    
                    // المنتجات المفضلة (في قائمة الأمنيات)
                    'favorites' => CartWishlist::where('user_id', $userId)
                        ->where('type', 'wishlist')
                        ->count(),
                    
                    // الإنفاق الشهري (مجموع الطلبات المكتملة)
                    'monthly_spending' => AdvOrder::where('user_id', $userId)
                        ->where('status', 'completed')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->sum(DB::raw('(price - discount) * quantity')),
                ];
            }
        );
    }

    public function loadRecentOrders()
    {
        $this->recentOrders = AdvOrder::with(['organization', 'product', 'branch'])
            ->where('user_id', $this->user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                $productName = $this->localizeJson($order->name);
                $orgName = $this->localizeJson($order->organization->name ?? ['ar' => 'غير محدد', 'en' => 'N/A']);
                
                // حساب المبلغ الإجمالي
                $totalAmount = ($order->price - $order->discount) * $order->quantity;

                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number ?? '#' . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                    'date' => $order->created_at->format('d M Y'),
                    'supplier' => $orgName,
                    'supplier_type' => $productName,
                    'amount' => $totalAmount,
                    'status' => $order->status,
                    'status_ar' => $this->getStatusInArabic($order->status),
                    'quantity' => $order->quantity,
                    'price' => $order->price,
                    'discount' => $order->discount,
                ];
            })
            ->toArray();
    }

    // public function loadSpecialOffers()
    // {
    //     $this->specialOffers = Cache::remember(
    //         $this->getCacheKey('special_offers'),
    //         self::CACHE_MEDIUM,
    //         function () {
    //             $dbOffers = Offer::with(['organization', 'branch', 'products.product'])
    //                 ->where('status', 'active')
    //                 ->where('start_date', '<=', now())
    //                 ->where(function($query) {
    //                     $query->whereNull('end_date')
    //                           ->orWhere('end_date', '>=', now());
    //                 })
    //                 ->latest()
    //                 ->take(6)
    //                 ->get()
    //                 ->map(function ($offer) {
    //                     $title = $this->localizeJson($offer->title);
    //                     $description = $this->localizeJson($offer->description);
                        
    //                     $daysRemaining = null;
    //                     $deadline = null;
    //                     if ($offer->end_date) {
    //                         $daysRemaining = now()->diffInDays($offer->end_date, false);
    //                         if ($daysRemaining > 0) {
    //                             $deadline = translate_inc('expires_in') . ' ' . round($daysRemaining, 1) . ' ' . translate_inc('days');
    //                         }
    //                     }

    //                     $badge = '';
    //                     if ($offer->discount_percentage) {
    //                         $badge = translate_inc('discount') . ' ' . $offer->discount_percentage . '%';
    //                     } elseif ($offer->discount_amount) {
    //                         $badge = translate_inc('discount') . ' ' . number_format($offer->discount_amount, 0) . ' ' . translate_inc('sar');
    //                     } elseif ($offer->min_order_amount) {
    //                         $badge = translate_inc('free_shipping');
    //                     }

    //                     return [
    //                         'id' => $offer->id,
    //                         'title' => $title,
    //                         'description' => $description,
    //                         'discount' => $offer->discount_percentage ? $offer->discount_percentage . '%' : null,
    //                         'discount_amount' => $offer->discount_amount,
    //                         'min_order_amount' => $offer->min_order_amount,
    //                         'original_price' => null,
    //                         'final_price' => null,
    //                         'deadline' => $deadline,
    //                         'badge' => $badge,
    //                         'color' => $this->getOfferColor($offer->id),
    //                         'image' => $offer->image,
    //                         'products_count' => $offer->products->count(),
    //                     ];
    //                 });

    //             if ($dbOffers->isEmpty()) {
    //                 return [
    //                     [
    //                         'title' => translate_inc('electronics_offer'),
    //                         'description' => translate_inc('electronics_desc'),
    //                         'discount' => '25%',
    //                         'original_price' => 2000,
    //                         'final_price' => 1500,
    //                         'deadline' => translate_inc('expires_3_days'),
    //                         'badge' => translate_inc('discount') . ' 25%',
    //                         'color' => 'red',
    //                     ],
    //                 ];
    //             }

    //             return $dbOffers->toArray();
    //         }
    //     );
    // }

    public function loadSpecialOffers()
{
    //  'products.product'
    $dbOffers = Offer::with(['organization', 'branch'])
        ->where('status', 'active')
        // ->where('start_date', '<=', now())
        ->where(function($query) {
            $query->whereNull('end_date')
                  ->orWhere('end_date', '>=', now());
        })
        ->latest()
        ->take(6)
        ->get();
        // ->map(function ($offer) {
        //     $title = $this->localizeJson($offer->title);
        //     $description = $this->localizeJson($offer->description);

        //     $daysRemaining = null;
        //     $deadline = null;

        //     if ($offer->end_date) {
        //         $daysRemaining = now()->diffInDays($offer->end_date, false);
        //         if ($daysRemaining > 0) {
        //             $deadline = translate_inc('expires_in') . ' ' . round($daysRemaining, 1) . ' ' . translate_inc('days');
        //         }
        //     }

        //     // Badge logic
        //     if ($offer->discount_percentage) {
        //         $badge = translate_inc('discount') . ' ' . $offer->discount_percentage . '%';
        //     } elseif ($offer->discount_amount) {
        //         $badge = translate_inc('discount') . ' ' . number_format($offer->discount_amount, 0) . ' ' . translate_inc('sar');
        //     } elseif ($offer->min_order_amount) {
        //         $badge = translate_inc('free_shipping');
        //     } else {
        //         $badge = '';
        //     }

         
        // });

    // Fallback if no offers
    // if ($dbOffers->isEmpty()) {
    //     return [
    //         [
    //             'title' => translate_inc('electronics_offer'),
    //             'description' => translate_inc('electronics_desc'),
    //             'discount' => '25%',
    //             'original_price' => 2000,
    //             'final_price' => 1500,
    //             'deadline' => translate_inc('expires_3_days'),
    //             'badge' => translate_inc('discount') . ' 25%',
    //             'color' => 'red',
    //         ],
    //     ];
    // }

    return $dbOffers;
}

    public function loadJobOffers()
    {
        $this->jobOffers = Cache::remember(
            $this->getCacheKey('job_offers'),
            self::CACHE_LONG,
            function () {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->take(3)
                    ->get()
                    ->map(function ($job) {
                        $title = $this->localizeJson($job->title);
                        $description = $this->localizeJson($job->description);
                        $location = $this->localizeJson($job->location);
                        $categoryName = $this->localizeJson($job->jobCategory->name ?? ['ar' => 'عام', 'en' => 'General']);
                        
                        $daysRemaining = null;
                        if ($job->deadline) {
                            $daysRemaining = now()->diffInDays($job->deadline, false);
                        }

                        $typeLabels = [
                            'full_time' => translate_inc('full_time'),
                            'part_time' => translate_inc('part_time'),
                            'remote' => translate_inc('remote'),
                            'contract' => translate_inc('contract'),
                        ];

                        return [
                            'id' => $job->id,
                            'title' => $title,
                            'description' => $description,
                            'location' => $location,
                            'category' => $categoryName,
                            'type' => $job->type,
                            'type_label' => $typeLabels[$job->type] ?? $job->type,
                            'salary_min' => $job->salary_min,
                            'salary_max' => $job->salary_max,
                            'deadline' => $job->deadline ? $job->deadline->format('Y-m-d') : null,
                            'days_remaining' => $daysRemaining,
                            'organization' => $this->localizeJson($job->organization->name ?? ['ar' => 'غير محدد', 'en' => 'N/A']),
                            'color' => $this->getJobColor($job->id),
                        ];
                    })
                    ->toArray();
            }
        );
    }

    public function loadFeaturedVendors()
    {
        $this->featuredVendors = Cache::remember(
            $this->getCacheKey('featured_vendors'),
            self::CACHE_LONG,
            function () {
                return Organization::where('status', 'approved')
                    ->withCount('products')
                    ->take(4)
                    ->get()
                    ->map(function ($org) {
                        $displayName = $this->localizeJson($org->name);
                        $displayDescription = $this->localizeJson($org->description);

                        return [
                            'id' => $org->id,
                            'name' => $displayName,
                            'description' => $displayDescription,
                            'rating' => $this->calculateVendorRating($org->id),
                            'review_count' => $this->getVendorReviewCount($org->id),
                            'tags' => $this->getVendorTags($org),
                            'initials' => $this->getInitials($displayName),
                            'color' => $this->getVendorColor($org->id),
                            'products_count' => $org->products_count ?? 0,
                        ];
                    })
                    ->toArray();
            }
        );
    }

public function loadActivityFeed()
{
    $this->activityFeed = Cache::remember(
        $this->getCacheKey('activity_feed1'),
        self::CACHE_MEDIUM,
        function () {

            // Only return activities related to orders
            $query = Activity::where('user_id', $this->user->id)
                ->whereNull('deleted_at')
                ->whereIn('action', ['order_created', 'order_updated', 'order_status']) // 👈 only order actions
                ->latest('created_at')
                ->take(10)
                ->get();

            return $query->map(function ($activity) {

                // Decode data safely
                $data = is_string($activity->data)
                    ? json_decode($activity->data, true)
                    : ($activity->data ?? []);

                $status = $data['status'] ?? 'pending';

                // UI color logic
                $color = match($status) {
                    'completed' => 'green',
                    'processing' => 'blue',
                    'cancelled', 'failed' => 'red',
                    default => 'yellow',
                };

                // Icon selection
                $icon = match($status) {
                    'completed' => 'check-circle',
                    'processing' => 'clock',
                    'cancelled', 'failed' => 'x-circle',
                    default => 'package',
                };

                // Extract order number from data
                $orderNumber = null;

                if (!empty($data['order_number'])) {
                    $orderNumber = $data['order_number'];
                } elseif (!empty($data['order_id'])) {
                    $orderNumber = 'ORD-' . $data['order_id'];
                } else {
                    // If description contains it
                    preg_match('/ORD-[0-9]+/i', $activity->description, $matches);
                    $orderNumber = $matches[0] ?? translate_inc('unknown_order');
                }

                // Generate message
                $message = match($status) {
                    'completed' => translate_inc('order_completed') . ' #' . $orderNumber,
                    'processing' => translate_inc('order_processing') . ' #' . $orderNumber,
                    'cancelled' => translate_inc('order_cancelled') . ' #' . $orderNumber,
                    'failed' => translate_inc('order_failed') . ' #' . $orderNumber,
                    default => translate_inc('order_pending') . ' #' . $orderNumber,
                };

                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'message' => $message,
                    'order_number' => $orderNumber,
                    'description' => $activity->description,
                    'time' => $activity->created_at->diffForHumans(),
                    'color' => $color,
                    'icon' => $icon,
                    'data' => $data,
                    'status' => $status,
                ];
            })->toArray();
        }
    );
}


    // Helper Methods
    private function calculateVendorRating($organizationId)
    {
        return Cache::remember(
            "vendor_rating_{$organizationId}",
            self::CACHE_LONG,
            function () use ($organizationId) {
                $avgRating = AdvOrder::where('organization_id', $organizationId)
                    ->where('status', 'completed')
                    ->whereNotNull('rating')
                    ->avg('rating');
                
                return $avgRating ? round($avgRating, 1) : 4.5;
            }
        );
    }

    private function getVendorReviewCount($organizationId)
    {
        return Cache::remember(
            "vendor_reviews_{$organizationId}",
            self::CACHE_LONG,
            function () use ($organizationId) {
                return AdvOrder::where('organization_id', $organizationId)
                    ->where('status', 'completed')
                    ->whereNotNull('rating')
                    ->count();
            }
        );
    }

    private function getVendorTags($organization)
    {
        return Cache::remember(
            "vendor_tags_{$organization->id}",
            self::CACHE_VERY_LONG,
            function () use ($organization) {
                $tags = [];
                
                if ($organization->status === 'approved') {
                    $tags[] = translate_inc('trusted');
                }
                
                if (isset($organization->products_count) && $organization->products_count > 50) {
                    $tags[] = translate_inc('variety');
                }
                
                $rating = $this->calculateVendorRating($organization->id);
                if ($rating >= 4.8) {
                    $tags[] = translate_inc('top_rated');
                }
                
                return array_slice($tags, 0, 2);
            }
        );
    }

    private function localizeJson($json)
    {
        if (is_array($json)) {
            return $json[app()->getLocale()] ?? $json['ar'] ?? $json['en'] ?? '';
        }
        
        if (is_string($json) && $this->isJson($json)) {
            $decoded = json_decode($json, true);
            return $decoded[app()->getLocale()] ?? $decoded['ar'] ?? $decoded['en'] ?? '';
        }
        
        return $json ?? '';
    }

    private function getOfferColor($offerId)
    {
        $colors = ['red', 'blue', 'green', 'purple', 'pink', 'indigo', 'orange'];
        return $colors[$offerId % count($colors)];
    }

    private function getJobColor($jobId)
    {
        $colors = ['blue', 'indigo', 'purple', 'pink', 'emerald', 'orange', 'red'];
        return $colors[$jobId % count($colors)];
    }

    private function getVendorColor($organizationId)
    {
        $colors = ['blue', 'green', 'orange', 'pink', 'purple', 'red', 'indigo', 'emerald'];
        return $colors[$organizationId % count($colors)];
    }

    private function isJson($string)
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function getStatusInArabic($status)
    {
        $statuses = [
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد التحضير',
            'completed' => 'تم التسليم',
            'cancelled' => 'ملغي',
            'failed' => 'فشل',
        ];

        return $statuses[$status] ?? $status;
    }

    private function getInitials($name)
    {
        if (empty($name)) {
            return 'شت';
        }
        
        $words = explode(' ', $name);
        if (count($words) >= 2) {
            return mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1);
        }
        
        return mb_substr($name, 0, 2);
    }

    public function viewOffer($offerId)
    {
        return redirect()->route('customer.offers.show', $offerId);
    }

    public function viewJobOffer($jobId)
    {
        return redirect()->route('customer.job-opportunities.show', $jobId);
    }

    public function render()
    {
       $specialOffers = $this->loadSpecialOffers();
        // dd($specialOffers);
        
        // dd($this->loadSpecialOffers());
        return view('livewire.customer.cpanel', [
            's_offers' => $specialOffers,
            'user' => $this->user,
            'stats' => $this->stats,
            'recentOrders' => $this->recentOrders,
            'featuredVendors' => $this->featuredVendors,
            'activityFeed' => $this->activityFeed,
            'jobOffers' => $this->jobOffers,
            'activeOffersTab' => $this->activeOffersTab,
        ])->layout('components.layouts.customer');
    }
}