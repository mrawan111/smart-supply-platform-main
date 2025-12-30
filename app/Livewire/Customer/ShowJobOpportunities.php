<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\JobOffer;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Cache;

class ShowJobOpportunities extends Component
{
    public $jobOffers = [];
    public $jobOffer;
    public $id;

    // Cache durations in seconds
    const CACHE_JOB_DETAIL = 600;      // 10 minutes - Single job detail
    const CACHE_RELATED_JOBS = 300;    // 5 minutes - Related jobs
    const CACHE_SIMILAR_JOBS = 600;    // 10 minutes - Similar jobs by category

    public function mount($id)
    {
        $this->id = $id;
        $this->loadJobOffer();
        $this->loadOtherJobOffers();
    }

    /**
     * Generate cache key for specific job
     */
    private function getCacheKey($suffix = '')
    {
        $locale = app()->getLocale();
        return $suffix 
            ? "job_detail_{$this->id}_{$locale}_{$suffix}" 
            : "job_detail_{$this->id}_{$locale}";
    }

    /**
     * Clear cache for this specific job
     */
    public function clearJobCache()
    {
        Cache::forget($this->getCacheKey('main'));
        Cache::forget($this->getCacheKey('related'));
        Cache::forget($this->getCacheKey('similar'));
        
        // Clear related jobs for this category
        if (isset($this->jobOffer['category_id'])) {
            Cache::forget("similar_jobs_category_{$this->jobOffer['category_id']}_" . app()->getLocale());
        }
    }

    /**
     * Refresh job data
     */
    public function refreshJob()
    {
        $this->clearJobCache();
        $this->loadJobOffer();
        $this->loadOtherJobOffers();
        $this->dispatch('job-refreshed');
    }

    /**
     * Load Job Offer with caching
     */
    public function loadJobOffer()
    {
        $this->jobOffer = Cache::remember(
            $this->getCacheKey('main'),
            self::CACHE_JOB_DETAIL,
            function () {
                $job = JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('id', $this->id)
                    ->where('is_active', true)
                    ->firstOrFail();

                return $this->transformJobDetail($job);
            }
        );
    }

    /**
     * Transform job to detailed array
     */
    private function transformJobDetail($job)
    {
        $title = $this->localizeJson($job->title);
        $description = $this->localizeJson($job->description);
        $requirements = $job->requirements[app()->getLocale()] ?? null;
        $responsibilities = $this->localizeJson($job->responsibilities);
        $benefits = $this->localizeJson($job->benefits);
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
            'requirements' => $requirements,
            'responsibilities' => $responsibilities,
            'benefits' => $benefits,
            'location' => $location,
            'category' => $categoryName,
            'category_id' => $job->job_category_id,
            'type' => $job->type,
            'type_label' => $typeLabels[$job->type] ?? $job->type,
            'salary_min' => $job->salary_min,
            'salary_max' => $job->salary_max,
            'experience_years' => $job->experience_years,
            'deadline' => $job->deadline ? $job->deadline->format('Y-m-d') : null,
            'deadline_formatted' => $job->deadline ? $job->deadline->format('d M Y') : null,
            'days_remaining' => $daysRemaining,
            'is_urgent' => $daysRemaining !== null && $daysRemaining <= 7,
            'is_expired' => $daysRemaining !== null && $daysRemaining < 0,
            'organization' => $this->localizeJson($job->organization->name ?? ['ar' => 'غير محدد', 'en' => 'N/A']),
            'organization_id' => $job->organization_id,
            'branch' => $this->localizeJson($job->branch->name ?? null),
            'branch_id' => $job->branch_id,
            'created_at' => $job->created_at->diffForHumans(),
            'created_at_formatted' => $job->created_at->format('d M Y'),
            'updated_at' => $job->updated_at->diffForHumans(),
            'color' => $this->getJobColor($job->id),
        ];
    }

    /**
     * Load Other Job Offers with caching
     */
    public function loadOtherJobOffers()
    {
        $this->jobOffers = Cache::remember(
            $this->getCacheKey('related'),
            self::CACHE_RELATED_JOBS,
            function () {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('id', '!=', $this->id)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->when(isset($this->jobOffer['category_id']), function($query) {
                        $query->where('job_category_id', $this->jobOffer['category_id']);
                    })
                    ->latest()
                    ->limit(3)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobSummary($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Transform job to summary array
     */
    private function transformJobSummary($job)
    {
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
            'category_id' => $job->job_category_id,
            'type' => $job->type,
            'type_label' => $typeLabels[$job->type] ?? $job->type,
            'salary_min' => $job->salary_min,
            'salary_max' => $job->salary_max,
            'deadline' => $job->deadline ? $job->deadline->format('Y-m-d') : null,
            'days_remaining' => $daysRemaining,
            'is_urgent' => $daysRemaining !== null && $daysRemaining <= 7,
            'organization' => $this->localizeJson($job->organization->name ?? ['ar' => 'غير محدد', 'en' => 'N/A']),
            'created_at' => $job->created_at->diffForHumans(),
            'color' => $this->getJobColor($job->id),
        ];
    }

    /**
     * Get similar jobs by category with caching
     */
    public function getSimilarJobs($limit = 5)
    {
        if (!isset($this->jobOffer['category_id'])) {
            return [];
        }

        $categoryId = $this->jobOffer['category_id'];
        $cacheKey = "similar_jobs_category_{$categoryId}_" . app()->getLocale();

        return Cache::remember(
            $cacheKey,
            self::CACHE_SIMILAR_JOBS,
            function () use ($categoryId, $limit) {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('id', '!=', $this->id)
                    ->where('job_category_id', $categoryId)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobSummary($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get jobs from same organization with caching
     */
    public function getJobsFromSameOrganization($limit = 3)
    {
        if (!isset($this->jobOffer['organization_id'])) {
            return [];
        }

        $organizationId = $this->jobOffer['organization_id'];
        $cacheKey = "org_jobs_{$organizationId}_" . app()->getLocale();

        return Cache::remember(
            $cacheKey,
            self::CACHE_SIMILAR_JOBS,
            function () use ($organizationId, $limit) {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('id', '!=', $this->id)
                    ->where('organization_id', $organizationId)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobSummary($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get jobs by same type with caching
     */
    public function getJobsBySameType($limit = 5)
    {
        if (!isset($this->jobOffer['type'])) {
            return [];
        }

        $type = $this->jobOffer['type'];
        $cacheKey = "jobs_type_{$type}_" . app()->getLocale();

        return Cache::remember(
            $cacheKey,
            self::CACHE_SIMILAR_JOBS,
            function () use ($type, $limit) {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('id', '!=', $this->id)
                    ->where('type', $type)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobSummary($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Get recent jobs with caching
     */
    public function getRecentJobs($limit = 5)
    {
        return Cache::remember(
            'recent_jobs_' . app()->getLocale(),
            self::CACHE_RELATED_JOBS,
            function () use ($limit) {
                return JobOffer::with(['jobCategory', 'organization', 'branch'])
                    ->where('is_active', true)
                    ->where('id', '!=', $this->id)
                    ->where(function($query) {
                        $query->whereNull('deadline')
                              ->orWhere('deadline', '>=', now());
                    })
                    ->latest()
                    ->limit($limit)
                    ->get()
                    ->map(function ($job) {
                        return $this->transformJobSummary($job);
                    })
                    ->toArray();
            }
        );
    }

    /**
     * Track job view (with rate limiting via cache)
     */
    public function trackJobView()
    {
        $viewKey = "job_view_{$this->id}_" . request()->ip();
        
        // Only count unique views per IP per hour
        if (!Cache::has($viewKey)) {
            // Increment view count logic here
            // e.g., JobOffer::find($this->id)->increment('views_count');
            
            Cache::put($viewKey, true, 3600); // 1 hour
        }
    }

    /**
     * Apply for job
     */
    public function applyForJob()
    {
        // Check if already applied (cached check)
        $appliedKey = "job_applied_" . auth()->id() . "_{$this->id}";
        
        if (Cache::has($appliedKey)) {
            session()->flash('error', translate_inc('already_applied'));
            return;
        }

        // Add your application logic here
        // ...

        // Cache application status for 24 hours
        Cache::put($appliedKey, true, 86400);
        
        session()->flash('message', translate_inc('application_submitted'));
    }

    /**
     * Check if user has applied (cached)
     */
    public function hasApplied()
    {
        if (!auth()->check()) {
            return false;
        }

        $appliedKey = "job_applied_" . auth()->id() . "_{$this->id}";
        return Cache::has($appliedKey);
    }

    /**
     * Share job (track shares via cache)
     */
    public function shareJob($platform)
    {
        $shareKey = "job_share_{$this->id}_{$platform}";
        
        // Increment share count
        $shares = Cache::get($shareKey, 0);
        Cache::put($shareKey, $shares + 1, 86400); // Track for 24 hours
        
        // Return share URL based on platform
        $jobUrl = route('customer.job-opportunities.show', $this->id);
        
        return match($platform) {
            'twitter' => "https://twitter.com/intent/tweet?url=" . urlencode($jobUrl),
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($jobUrl),
            'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url=" . urlencode($jobUrl),
            'whatsapp' => "https://wa.me/?text=" . urlencode($jobUrl),
            default => $jobUrl,
        };
    }

    public function viewJob($jobId)
    {
        return redirect()->route('customer.job-opportunities.show', $jobId);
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
        if (!is_string($string)) return false;
        json_decode($string);
        return json_last_error() === JSON_ERROR_NONE;
    }

    private function getJobColor($jobId)
    {
        $colors = ['blue', 'indigo', 'purple', 'pink', 'emerald', 'orange', 'red'];
        return $colors[$jobId % count($colors)];
    }

    public function render()
    {
        return view('livewire.customer.show-job-opportunities')
            ->layout('components.layouts.customer');
    }
}