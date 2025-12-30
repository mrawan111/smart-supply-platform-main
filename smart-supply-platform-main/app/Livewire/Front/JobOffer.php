<?php

namespace App\Livewire\Front;

use App\Models\JobOffer as JobOfferModel;
use App\Models\JobCategory;
use App\Models\City;
use Livewire\Component;
use Livewire\WithPagination;

class JobOffer extends Component
{
    use WithPagination;

    // Filter properties
    public $search = '';
    public $selectedCategories = [];
    public $budgetRange = '';
    public $location = '';
    public $status = 'all';
    public $sortBy = 'newest';
    
    // Data properties
    public $categories = [];
    public $cities = [];
    public $totalJobs = 0;

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategories' => ['except' => []],
        'budgetRange' => ['except' => ''],
        'location' => ['except' => ''],
        'status' => ['except' => 'all'],
        'sortBy' => ['except' => 'newest'],
    ];

    public function mount()
    {
        $this->loadCategories();
        $this->loadCities();
    }

    public function loadCategories()
    {
        $this->categories = JobCategory::withCount(['jobOffers' => function ($query) {
            $query->where('is_active', 1);
        }])->get();
    }

    public function loadCities()
    {
        $this->cities = City::orderBy('name->ar')->get();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategories()
    {
        $this->resetPage();
    }

    public function updatingBudgetRange()
    {
        $this->resetPage();
    }

    public function updatingLocation()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingSortBy()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'search',
            'selectedCategories',
            'budgetRange',
            'location',
            'status',
            'sortBy'
        ]);
        $this->resetPage();
    }

    public function toggleCategory($categoryId)
    {
        if (in_array($categoryId, $this->selectedCategories)) {
            $this->selectedCategories = array_diff($this->selectedCategories, [$categoryId]);
        } else {
            $this->selectedCategories[] = $categoryId;
        }
        $this->resetPage();
    }

    public function getJobOffersProperty()
    {
        $query = JobOfferModel::with(['category', 'branch.branch_city', 'applications'])
            ->where('is_active', 1);

        // Search filter
        if (!empty($this->search)) {
            $query->where(function ($q) {
                $q->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.ar')) LIKE ?", ['%' . $this->search . '%'])
                  ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(title, '$.en')) LIKE ?", ['%' . $this->search . '%'])
                  ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.ar')) LIKE ?", ['%' . $this->search . '%'])
                  ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(description, '$.en')) LIKE ?", ['%' . $this->search . '%']);
            });
        }

        // Category filter
        if (!empty($this->selectedCategories)) {
            $query->whereIn('job_category_id', $this->selectedCategories);
        }

        // Budget range filter
        if (!empty($this->budgetRange)) {
            switch ($this->budgetRange) {
                case 'under_200k':
                    $query->where('salary_max', '<', 200000);
                    break;
                case '200k_500k':
                    $query->whereBetween('salary_min', [200000, 500000]);
                    break;
                case '500k_1m':
                    $query->whereBetween('salary_min', [500000, 1000000]);
                    break;
                case 'over_1m':
                    $query->where('salary_min', '>', 1000000);
                    break;
            }
        }

        // Location filter
        if (!empty($this->location)) {
            $query->whereHas('branch.branch_city', function ($q) {
                $q->where('id', $this->location);
            });
        }

        // Status filter
        if ($this->status !== 'all') {
            switch ($this->status) {
                case 'new':
                    $query->where('created_at', '>=', now()->subDays(7));
                    break;
                case 'urgent':
                    $query->where('deadline', '<=', now()->addDays(7));
                    break;
                case 'featured':
                    // Add your featured logic here if you have a featured column
                    break;
            }
        }

        // Sorting
        switch ($this->sortBy) {
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'salary_high':
                $query->orderBy('salary_max', 'desc');
                break;
            case 'salary_low':
                $query->orderBy('salary_min', 'asc');
                break;
            case 'applications':
                $query->withCount('applications')->orderBy('applications_count', 'desc');
                break;
        }

        $this->totalJobs = $query->count();

        return $query->paginate(12);
    }

    public function render()
    {
        return view('livewire.front.job-offer', [
            'jobOffers' => $this->jobOffers,
        ]);
    }
}