<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\Organization;
use App\Models\Offer;
use App\Models\JobOffer;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Auth;
class ShowSuppliers extends Component
{
           public $id;
           public $user;
           public $organization;
      public function mount()
    {
        $this->user = auth()->user();
        $this->organization =  Organization::where('status' ,'approved')->findOrfail($this->id);
        // dd( $this->organization );
        // $organization->name
    
        
    }

    public function render()
    {
        // dd($this->id);
        return view('livewire.customer.show-suppliers')
                     ->layout('components.layouts.customer');

    }
}
