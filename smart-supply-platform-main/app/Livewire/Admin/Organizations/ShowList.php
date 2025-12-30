<?php

namespace App\Livewire\Admin\Organizations;

use App\Models\Organization;
use Livewire\Component;

class ShowList extends Component
{
    public $organization;
    public $organization_id;

    // Statistics
    public $totalBranches;
    public $activeBranches;
    public $inactiveBranches;
    public $totalUsers;
    public $activeUsers;
    public $pendingUsers;
    public $totalProducts;
    public $totalReviews;
    public $averageRating;
    public $totalPolicies;
    public $socialMediaCount;

    // Active Tab
    public $activeTab = 'overview';

    public function mount($id)
    {
        $this->organization_id = $id;
        $this->organization = Organization::with([
            'owner',
            'branches',
            'organizationUsers.user',
          'organizationUsers.branch',
            'reviews',
            'policies',
            'socialMedia',
            'products',
            'jobOffers'
        ])->findOrFail($id);

        $this->calculateStatistics();
    }

    public function calculateStatistics()
    {
        // Branches Statistics
        $this->totalBranches = $this->organization->branches()->count();
        $this->activeBranches = $this->organization->branches()->where('status', 'active')->count();
        $this->inactiveBranches = $this->organization->branches()->where('status', 'inactive')->count();

        // Users Statistics
        $this->totalUsers = $this->organization->organizationUsers()->count();
        $this->activeUsers = $this->organization->organizationUsers()->where('status', 'active')->count();
        $this->pendingUsers = $this->organization->organizationUsers()->where('status', 'pending')->count();

        // Products Statistics
        $this->totalProducts = $this->organization->products()->count();

        // Reviews Statistics
        $this->totalReviews = $this->organization->reviews()->count();
        $this->averageRating = $this->organization->reviews()->avg('rating') ?? 0;

        // Other Statistics
        $this->totalPolicies = $this->organization->policies()->count();
        $this->socialMediaCount = $this->organization->socialMedia()->count();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.admin.organizations.show-list')
            ->layout('components.layouts.admin');
    }
}