<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\JobOffer;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Cache;

class JobOpportunities extends Component
{
    public $jobOffers = [];
    public $JobCategory = [];
    
    // Filter and Search properties
    public $search = '';
    public $selectedCategory = '';
    public $selectedType = '';
    public $salaryMin = '';
    public $salaryMax = '';

    // Cache durations in seconds
    const CACHE_SEARCH = 120;       // 2 minutes - Search results
    const CACHE_FILTERED = 300;     // 5 minutes - Filtered results
    const CACHE_ALL_JOBS = 600;     // 10 minutes - All jobs
    const CACHE_CATEGORIES = 1800;  // 30 minutes - Job categories
    const CACHE_STATS = 900;        // 15 minutes - Statistics

    public function mount()
    {
        $this->loadJobCategory();
        $this->loadJobOffers();
    }

    /**
     * Generate cache key based on current filters
     */
    private function getCacheKey($suffix = '')
    {
        $filterHash = md5(serialize([
            'search' => $this->search,
            'category' => $this->selectedCategory,
            'type' => $this->selectedType,
            'salary' => [$this->salaryMin, $this->salaryMax],
            'locale' => app()->getLocale(),
        ]));
        
        return $suffix ? "job_offers_{$filterHash}_{$suffix}" : "job_offers_{$filterHash}";
    }

    /**
     * Clear all job-related caches
     */
    public function clearAllCaches()
    {
        // Clear job offers caches
        Cache::tags(['jobs', 'filters'])->flush();
        
        // Clear specific caches
        Cache::forget('job_categories_list');
        Cache::forget('job_stats');
        Cache::forget('active_job_types');
    }

    /**
     * Refresh jobs - public method for manual refresh
     */
    public function refreshJobs()
    {
        $this->clearAllCaches();
        $this->loadJobCategory();
        $this->loadJobOffers();
        $this->dispatch('jobs-refreshed');
    }

    /**
     * Load Job Categories with caching
     */
    public function loadJobCategory()
    {
        $this->JobCategory = Cache::remember(
            'job_categories_list_' . app()->getLocale(),
            self::CACHE_CATEGORIES,
            function () {
                return JobCategory::select('id', 'name')
                    ->orderBy('name')
                    ->get()
                    ->map(function ($category) {
                        return [
                            'id' => $category->id,
                            'name' => $this->localizeJson($category->name),
                        ];
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Update methods that trigger filter changes
     */
    public function updatedSearch()
    {
        $this->loadJobOffers();
    }

    public function updatedSelectedCategory()
    {
        $this->loadJobOffers();
    }

    public function updatedSelectedType()
    {
        $this->loadJobOffers();
    }

    public function updatedSalaryMin()
    {
        $this->loadJobOffers();
    }

    public function updatedSalaryMax()
    {
        $this->loadJobOffers();
    }

    /**
     * Reset all filters
     */
    public function resetFilters()
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->selectedType = '';
        $this->salaryMin = '';
        $this->salaryMax = '';
        $this->loadJobOffers();
    }

    /**
     * Load Job Offers with smart caching
     */
    public function loadJobOffers()
    {
        $cacheKey = $this->getCacheKey('results');
        
        // Determine cache duration based on filters
        $cacheDuration = $this->determineCacheDuration();

        $this->jobOffers = Cache::remember(
            $cacheKey,
            $cacheDuration,
            function () {
                $query = JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    });

                // Apply filters
                $query = $this->applyFilters($query);

                return $query->latest()
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobOffer($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Determine cache duration based on active filters
     */
    private function determineCacheDuration()
    {
        // Search results have shorter cache (2 min)
        if (!empty($this->search)) {
            return self::CACHE_SEARCH;
        }
        
        // Filtered results have medium cache (5 min)
        if ($this->hasActiveFilters()) {
            return self::CACHE_FILTERED;
        }
        
        // All jobs have longer cache (10 min)
        return self::CACHE_ALL_JOBS;
    }

    /**
     * Check if any filters are active
     */
    private function hasActiveFilters()
    {
        return !empty($this->selectedCategory) 
            || !empty($this->selectedType) 
            || !empty($this->salaryMin) 
            || !empty($this->salaryMax);
    }

    /**
     * Apply filters to query
     */
    private function applyFilters($query)
    {
        // Search filter
        if (!empty($this->search)) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('title->ar', 'like', $searchTerm)
                  ->orWhere('title->en', 'like', $searchTerm)
                  ->orWhere('description->ar', 'like', $searchTerm)
                  ->orWhere('description->en', 'like', $searchTerm)
                  ->orWhereHas('organization', function($orgQuery) use ($searchTerm) {
                      $orgQuery->where('name->ar', 'like', $searchTerm)
                               ->orWhere('name->en', 'like', $searchTerm);
                  });
            });
        }

        // Category filter
        if (!empty($this->selectedCategory)) {
            $query->where('job_category_id', $this->selectedCategory);
        }

        // Type filter
        if (!empty($this->selectedType)) {
            $query->where('type', $this->selectedType);
        }

        // Salary filter
        if (!empty($this->salaryMin)) {
            $query->where(function($q) {
                $q->where('salary_max', '>=', $this->salaryMin)
                  ->orWhere('salary_min', '>=', $this->salaryMin);
            });
        }

        if (!empty($this->salaryMax)) {
            $query->where(function($q) {
                $q->where('salary_min', '<=', $this->salaryMax)
                  ->orWhere('salary_max', '<=', $this->salaryMax);
            });
        }

        return $query;
    }

    /**
     * Transform job offer to array with localized data
     */
    private function transformJobOffer($job)
    {
        $title = $this->localizeJson($job->title);
        $description = $this->localizeJson($job->description);
        $location = $this->localizeJson($job->location);
        $categoryName = $this->localizeJson($job->jobCategory->name ?? ['ar' => 'عام', 'en' => 'General']);
        
        // Calculate days remaining for deadline
        $daysRemaining = null;
        if ($job->deadline) {
            $daysRemaining = now()->diffInDays($job->deadline, false);
        }

        // Get job type label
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
            'category_id' => $job->job_category_id,
            'type' => $job->type,
            'type_label' => $typeLabels[$job->type] ?? $job->type,
            'salary_min' => $job->salary_min,
            'salary_max' => $job->salary_max,
            'deadline' => $job->deadline ? $job->deadline->format('Y-m-d') : null,
            'days_remaining' => $daysRemaining,
            'is_urgent' => $daysRemaining !== null && $daysRemaining <= 7,
            'organization' => $this->localizeJson($job->organization->name ?? ['ar' => 'غير محدد', 'en' => 'N/A']),
            'organization_id' => $job->organization_id,
            'color' => $this->getJobColor($job->id),
            'created_at' => $job->created_at->format('Y-m-d'),
        ];
    }

    /**
     * Get job statistics with caching
     */
    public function getJobStats()
    {
        return Cache::remember(
            'job_stats_' . app()->getLocale(),
            self::CACHE_STATS,
            function () {
                $baseQuery = JobOffer::where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    });

                $urgentQuery = (clone $baseQuery)
                    ->whereNotNull('deadline')
                    ->whereRaw('DATEDIFF(deadline, NOW()) <= 7');

                $byType = (clone $baseQuery)
                    ->selectRaw('type, COUNT(*) as count')
                    ->groupBy('type')
                    ->pluck('count', 'type')
                    ->toArray();

                $byCategory = (clone $baseQuery)
                    ->selectRaw('job_category_id, COUNT(*) as count')
                    ->groupBy('job_category_id')
                    ->pluck('count', 'job_category_id')
                    ->toArray();

                return [
                    'total' => $baseQuery->count(),
                    'urgent' => $urgentQuery->count(),
                    'by_type' => $byType,
                    'by_category' => $byCategory,
                    'new_this_week' => (clone $baseQuery)
                        ->where('created_at', '>=', now()->subWeek())
                        ->count(),
                ];
            }
        );
    }

    /**
     * Get featured jobs with caching
     */
    public function getFeaturedJobs($limit = 3)
    {
        return Cache::remember(
            "featured_jobs_{$limit}_" . app()->getLocale(),
            self::CACHE_ALL_JOBS,
            function () use ($limit) {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('is_featured', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobOffer($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get urgent jobs (deadline within 7 days) with caching
     */
    public function getUrgentJobs()
    {
        return Cache::remember(
            'urgent_jobs_' . app()->getLocale(),
            self::CACHE_SEARCH, // Short cache for urgency
            function () {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->whereNotNull('deadline')
                    ->whereRaw('DATEDIFF(deadline, NOW()) <= 7')
                    ->where('deadline', '>=', now())
                    ->latest()
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobOffer($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get active job types with caching
     */
    public function getActiveJobTypes()
    {
        return Cache::remember(
            'active_job_types',
            self::CACHE_CATEGORIES,
            function () {
                return JobOffer::where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    })
                    ->selectRaw('type, COUNT(*) as count')
                    ->groupBy('type')
                    ->get()
                    ->map(function ($item) {
                        $typeLabels = [
                            'full_time' => translate_inc('full_time'),
                            'part_time' => translate_inc('part_time'),
                            'remote' => translate_inc('remote'),
                            'contract' => translate_inc('contract'),
                        ];
                        
                        return [
                            'type' => $item->type,
                            'label' => $typeLabels[$item->type] ?? $item->type,
                            'count' => $item->count,
                        ];
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Search jobs by keyword with caching
     */
    public function searchJobs($keyword)
    {
        if (empty($keyword)) {
            return [];
        }

        $cacheKey = 'job_search_' . md5($keyword) . '_' . app()->getLocale();
        
        return Cache::remember(
            $cacheKey,
            self::CACHE_SEARCH,
            function () use ($keyword) {
                $searchTerm = '%' . $keyword . '%';
                
                return JobOffer::with(['jobCategory', 'organization'])
                    ->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    })
                    ->where(function($q) use ($searchTerm) {
                        $q->where('title->ar', 'like', $searchTerm)
                          ->orWhere('title->en', 'like', $searchTerm)
                          ->orWhere('description->ar', 'like', $searchTerm)
                          ->orWhere('description->en', 'like', $searchTerm);
                    })
                    ->latest()
                    ->limit(10)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobOffer($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get jobs by salary range with caching
     */
    public function getJobsBySalaryRange($min, $max)
    {
        $cacheKey = "jobs_salary_{$min}_{$max}";
        
        return Cache::remember(
            $cacheKey,
            self::CACHE_FILTERED,
            function () use ($min, $max) {
                return JobOffer::with(['jobCategory', 'organization'])
                    ->where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('deadline')
                          ->orWhere('deadline', '>=', now());
                    })
                    ->where(function($q) use ($min, $max) {
                        $q->whereBetween('salary_min', [$min, $max])
                          ->orWhereBetween('salary_max', [$min, $max]);
                    })
                    ->latest()
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobOffer($job);
                    })
                    ->toArray();
            }
        );
    }

    // Helper Methods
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

    private function isJson($string)
    {
        if (!is_string($string)) {
            return false;
        }
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function getJobColor($jobId)
    {
        $colors = ['blue', 'indigo', 'purple', 'pink', 'emerald', 'orange', 'red'];
        return $colors[$jobId % count($colors)];
    }

    public function viewJobOffer($jobId)
    {
        return redirect()->route('customer.job-offer.show', $jobId);
    }

    public function render()
    {
        return view('livewire.customer.job-opportunities')
            ->layout('components.layouts.customer');
    }
}