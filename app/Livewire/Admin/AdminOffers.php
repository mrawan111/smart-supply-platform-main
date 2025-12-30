<?php

namespace App\Livewire\Admin;

use App\Models\Offer;
use App\Models\Organization;
use App\Models\OrganizationBranche;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class AdminOffers extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_status = '';
    public $filter_branch = '';
    public $filter_organization = '';
    public $showViewModal = false;
    public $selectedOffer = null;

    protected $paginationTheme = 'tailwind';

    public function viewOffer($id)
    {
        try {
            $this->selectedOffer = Offer::with([
                'organization', 
                'branch', 
                'productChildren.product'
            ])->findOrFail($id);
            
            $this->showViewModal = true;
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_loading_offer') . ': ' . $e->getMessage());
        }
    }

    public function closeViewModal()
    {
        $this->showViewModal = false;
        $this->selectedOffer = null;
    }

    public function delete($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            
            $offer->delete();
            session()->flash('message', translate_inc('offer_deleted_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deleting_offer') . ': ' . $e->getMessage());
        }
    }

    public function activate($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            $offer->update(['status' => 'active']);
            session()->flash('message', translate_inc('offer_activated_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_activating_offer') . ': ' . $e->getMessage());
        }
    }

    public function deactivate($id)
    {
        try {
            $offer = Offer::findOrFail($id);
            $offer->update(['status' => 'inactive']);
            session()->flash('message', translate_inc('offer_deactivated_successfully'));
            
        } catch (\Exception $e) {
            session()->flash('error', translate_inc('error_deactivating_offer') . ': ' . $e->getMessage());
        }
    }

    public function render()
    {
        $offers = Offer::query()
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filter_status, function($query) {
                $query->where('status', $this->filter_status);
            })
            ->when($this->filter_branch, function($query) {
                $query->where('branch_id', $this->filter_branch);
            })
            ->when($this->filter_organization, function($query) {
                $query->where('organization_id', $this->filter_organization);
            })
            ->with(['organization', 'branch', 'productChildren.product'])
            ->latest()
            ->paginate(10);

        $organizations = Organization::where('status', 'active')->get();
        $branches = OrganizationBranche::where('status', 'active')->get();
        
        return view('livewire.admin.admin-offers', [
            'offers' => $offers,
            'organizations' => $organizations,
            'branches' => $branches,
        ])->layout('components.layouts.admin');
    }
}