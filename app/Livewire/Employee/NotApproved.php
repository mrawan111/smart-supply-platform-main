<?php

namespace App\Livewire\Employee;

use Livewire\Component;
use App\Models\Organization;
use App\Models\OrganizationUser;
class NotApproved extends Component
{
    public $organization;
    public $user;
    public $orgUser;

    public function mount()
    {
        $this->user = auth()->user();
        $this->orgUser = OrganizationUser::where('user_id', $this->user->id)->first();
        
        if ($this->orgUser) {
            $this->organization = Organization::find($this->orgUser->organization_id);
        }
    }


    public function render()
    {
        
        return view('livewire.employee.not-approved')
        ->layout('components.layouts.employee');
    }
}


