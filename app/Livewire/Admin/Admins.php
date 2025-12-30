<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Admins extends Component
{
    use WithPagination;

    // Filters
    public $search = '';
    public $statusFilter = '';
    public $perPage = 10;

    // Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // Delete Modal
    public $showDeleteModal = false;
    public $userIdToDelete;

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openDeleteModal($id)
    {
        $this->userIdToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deleteAdmin()
    {
        $user = User::where('role', 'admin')->findOrFail($this->userIdToDelete);
        
        // Prevent deleting the last admin
        $adminCount = User::where('role', 'admin')->count();
        if ($adminCount <= 1) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => __('Cannot delete the last admin user')
            ]);
            return;
        }

        $user->delete();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Admin deleted successfully')
        ]);

        $this->showDeleteModal = false;
        $this->userIdToDelete = null;
    }

    public function toggleStatus($id)
    {
        $user = User::where('role', 'admin')->findOrFail($id);
        
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('Admin status updated successfully')
        ]);
    }

    public function render()
    {
        $admins = User::query()
            ->where('role', 'admin')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name->ar', 'like', '%' . $this->search . '%')
                      ->orWhere('name->en', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        // Statistics
        $totalAdmins = User::where('role', 'admin')->count();
        $activeAdmins = User::where('role', 'admin')->where('status', 'active')->count();
        $inactiveAdmins = User::where('role', 'admin')->where('status', 'inactive')->count();
        $suspendedAdmins = User::where('role', 'admin')->where('status', 'suspended')->count();

        return view('livewire.admin.admins', [
            'admins' => $admins,
            'totalAdmins' => $totalAdmins,
            'activeAdmins' => $activeAdmins,
            'inactiveAdmins' => $inactiveAdmins,
            'suspendedAdmins' => $suspendedAdmins,
        ])->layout('components.layouts.admin');
    }
}