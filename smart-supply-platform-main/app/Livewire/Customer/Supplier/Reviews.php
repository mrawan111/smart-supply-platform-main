<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Organization;
use App\Models\OrganizationReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Reviews extends Component
{
    use WithPagination;

    public $organization;
    public $filterRating = '';
    public $sortBy = 'recent';
    
    protected $queryString = [
        'filterRating' => ['except' => ''],
        'sortBy' => ['except' => 'recent'],
    ];

    public function mount(Organization $organization)
    {
        $this->organization = $organization;
    }

    public function updatedFilterRating()
    {
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->resetPage();
    }

    public function toggleHelpful($reviewId)
    {
        if (!Auth::check()) {
            $this->dispatch('show-login-modal');
            return;
        }

        $review = OrganizationReview::find($reviewId);
        if (!$review) {
            return;
        }

        // Check if user already voted
        $userVotes = session()->get('review_votes', []);
        
        if (in_array($reviewId, $userVotes)) {
            // Already voted - remove vote
            $helpfulVotes = is_array($review->helpful_votes) ? $review->helpful_votes : json_decode($review->helpful_votes, true);
            $helpfulVotes['up'] = max(0, ($helpfulVotes['up'] ?? 0) - 1);
            $review->helpful_votes = $helpfulVotes;
            $review->save();
            
            $userVotes = array_diff($userVotes, [$reviewId]);
        } else {
            // Add vote
            $helpfulVotes = is_array($review->helpful_votes) ? $review->helpful_votes : json_decode($review->helpful_votes, true);
            $helpfulVotes['up'] = ($helpfulVotes['up'] ?? 0) + 1;
            $review->helpful_votes = $helpfulVotes;
            $review->save();
            
            $userVotes[] = $reviewId;
        }
        
        session()->put('review_votes', $userVotes);
        $this->dispatch('vote-updated');
    }

    public function getRatingSummary()
    {
        $reviews = OrganizationReview::where('organization_id', $this->organization->id)
            ->where('status', 'approved')
            ->where('is_public', 1)
            ->select('rating', DB::raw('count(*) as count'))
            ->groupBy('rating')
            ->get()
            ->keyBy('rating');

        $totalReviews = $reviews->sum('count');
        $totalScore = $reviews->sum(function ($item) {
            return $item->rating * $item->count;
        });

        $averageRating = $totalReviews > 0 ? round($totalScore / $totalReviews, 1) : 0;

        $ratingBreakdown = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = $reviews->get($i)->count ?? 0;
            $percentage = $totalReviews > 0 ? round(($count / $totalReviews) * 100) : 0;
            
            $ratingBreakdown[$i] = [
                'count' => $count,
                'percentage' => $percentage,
            ];
        }

        return [
            'average' => $averageRating,
            'total' => $totalReviews,
            'breakdown' => $ratingBreakdown,
        ];
    }

    public function getReviewsProperty()
    {
        $query = OrganizationReview::with(['user', 'product'])
            ->where('organization_id', $this->organization->id)
            ->where('status', 'approved')
            ->where('is_public', 1);

        // Filter by rating
        if ($this->filterRating) {
            $query->where('rating', $this->filterRating);
        }

        // Sorting
        switch ($this->sortBy) {
            case 'helpful':
                $query->orderByRaw("JSON_EXTRACT(helpful_votes, '$.up') DESC");
                break;
            case 'highest_rating':
                $query->orderBy('rating', 'desc')
                      ->orderBy('created_at', 'desc');
                break;
            case 'lowest_rating':
                $query->orderBy('rating', 'asc')
                      ->orderBy('created_at', 'desc');
                break;
            case 'recent':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        return $query->paginate(10);
    }

    public function getStarsHtml($rating)
    {
        $fullStars = floor($rating);
        $html = str_repeat('★', $fullStars);
        
        if ($rating - $fullStars >= 0.5) {
            $html .= '★';
            $fullStars++;
        }
        
        $emptyStars = 5 - $fullStars;
        $html .= str_repeat('☆', $emptyStars);
        
        return $html;
    }

    public function getTimeAgo($date)
    {
        $now = now();
        $reviewDate = \Carbon\Carbon::parse($date);
        
        $diffInDays = $reviewDate->diffInDays($now);
        $diffInWeeks = $reviewDate->diffInWeeks($now);
        $diffInMonths = $reviewDate->diffInMonths($now);
        
        if ($diffInDays < 1) {
            return translate_inc('today');
        } elseif ($diffInDays == 1) {
            return translate_inc('yesterday');
        } elseif ($diffInDays < 7) {
            return translate_inc('days_ago', ['count' => $diffInDays]);
        } elseif ($diffInWeeks == 1) {
            return translate_inc('week_ago');
        } elseif ($diffInWeeks < 4) {
            return translate_inc('weeks_ago', ['count' => $diffInWeeks]);
        } elseif ($diffInMonths == 1) {
            return translate_inc('month_ago');
        } else {
            return translate_inc('months_ago', ['count' => $diffInMonths]);
        }
    }

    public function render()
    {
        $ratingSummary = $this->getRatingSummary();
        
        return view('livewire.customer.supplier.reviews', [
            'reviews' => $this->reviews,
            'ratingSummary' => $ratingSummary,
        ]);
    }
}