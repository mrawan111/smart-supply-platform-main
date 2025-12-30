<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;

class OurBranches extends Component
{
        public $organization_id;

    public function render()
    {
        return view('livewire.customer.supplier.our-branches');
    }
}

