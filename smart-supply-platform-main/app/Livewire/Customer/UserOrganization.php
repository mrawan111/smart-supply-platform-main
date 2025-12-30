<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Organization;
use App\Models\UserOrganizationNumber;
use Illuminate\Support\Facades\Auth;

class UserOrganization extends Component
{
    public $organizations;
    public $userOrganizations;
    public $selectedOrganizationId;
    public $requestedNumber;
    public $showAddModal = false;
    public $showEditModal = false;
    public $editingId;
    public $editingNumber;

    protected $rules = [
        'selectedOrganizationId' => 'required|exists:organizations,id',
        'requestedNumber' => 'required|string|max:255',
    ];

    protected $messages = [
        'selectedOrganizationId.required' => 'يرجى اختيار منظمة',
        'selectedOrganizationId.exists' => 'المنظمة المختارة غير موجودة',
        'requestedNumber.required' => 'يرجى إدخال رقم التكويد',
        'requestedNumber.max' => 'رقم التكويد يجب أن لا يتجاوز 255 حرف',
    ];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        // Load approved organizations
        $this->organizations = Organization::where('status', 'approved')
            ->get()
            ->map(function ($org) {
                return [
                    'id' => $org->id,
                    'name' => is_array($org->name) ? ($org->name[app()->getLocale()] ?? $org->name['ar']) : $org->name,
                    'type' => $org->type,
                    'organization_number' => $org->organization_number,
                ];
            });

        // Load user's organization requests
        $this->userOrganizations = UserOrganizationNumber::with('organization')
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($userOrg) {
                return [
                    'id' => $userOrg->id,
                    'organization_name' => is_array($userOrg->organization->name) 
                        ? ($userOrg->organization->name[app()->getLocale()] ?? $userOrg->organization->name['ar'])
                        : $userOrg->organization->name,
                    'organization_type' => $userOrg->organization->type,
                    'number' => $userOrg->number,
                    'status' => $userOrg->status,
                    'reason_for_rejected' => $userOrg->reason_for_rejected,
                    'created_at' => $userOrg->created_at->format('Y-m-d H:i'),
                ];
            });
    }

    public function openAddModal()
    {
        $this->reset(['selectedOrganizationId', 'requestedNumber']);
        $this->showAddModal = true;
    }

    public function closeAddModal()
    {
        $this->showAddModal = false;
        $this->resetValidation();
    }

    public function addOrganization()
    {
        $this->validate();

        // Check if already exists
        $exists = UserOrganizationNumber::where('user_id', Auth::id())
            ->where('organization_id', $this->selectedOrganizationId)
            ->exists();

        if ($exists) {
            session()->flash('error', translate_inc('already_requested_this_organization'));
            return;
        }

        UserOrganizationNumber::create([
            'user_id' => Auth::id(),
            'organization_id' => $this->selectedOrganizationId,
            'number' => $this->requestedNumber,
          
            'status' => 'pending',
        ]);

        $this->closeAddModal();
        $this->loadData();
        session()->flash('message', translate_inc('organization_request_submitted'));
    }

    public function openEditModal($id)
    {
        $userOrg = UserOrganizationNumber::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        // if (!$userOrg || $userOrg->status !== 'pending') {
        //     session()->flash('error', translate_inc('cannot_edit_this_request'));
        //     return;
        // }

        $this->editingId = $userOrg->id;
        $this->editingNumber = $userOrg->number;
        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingId', 'editingNumber']);
        $this->resetValidation();
    }

    public function updateNumber()
    {
        $this->validate([
            'editingNumber' => 'required|string|max:255',
        ]);

        $userOrg = UserOrganizationNumber::where('id', $this->editingId)
            ->where('user_id', Auth::id())
            // ->where('status', 'pending')
            ->first();

        // if (!$userOrg) {
        //     session()->flash('error', translate_inc('cannot_edit_this_request'));
        //     return;
        // }

        $userOrg->update([
            'number' => $this->editingNumber,
        ]);

        $this->closeEditModal();
        $this->loadData();
        session()->flash('message', translate_inc('number_updated_successfully'));
    }

    public function deleteRequest($id)
    {
        $userOrg = UserOrganizationNumber::where('id', $id)
            ->where('user_id', Auth::id())
            // ->where('status', 'pending')
            ->first();

        // if (!$userOrg) {
        //     session()->flash('error', translate_inc('cannot_delete_this_request'));
        //     return;
        // }

        $userOrg->delete();
        $this->loadData();
        session()->flash('message', translate_inc('request_deleted_successfully'));
    }

    public function render()
    {
        return view('livewire.customer.user-organization')
        ->layout('components.layouts.customer');
    }
}