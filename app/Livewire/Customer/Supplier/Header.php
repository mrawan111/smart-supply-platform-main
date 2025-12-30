<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;
use App\Models\Order;
use App\Models\Product;
use App\Models\Organization;
use App\Models\Offer;
use App\Models\JobOffer;
use App\Models\JobCategory;
use Illuminate\Support\Facades\Auth;
class Header extends Component
{
             public $user;
           public $organization;
           public $id;

              public function mount()
    {
        $this->user = auth()->user();
        $this->organization =  Organization::where('status' ,'approved')->findOrfail($this->id);
        // dd( $this->organization );
        // $organization->name
    
        
    }
    public function render()
    {
        return view('livewire.customer.supplier.header');
    }
}
