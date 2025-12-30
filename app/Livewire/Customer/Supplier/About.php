<?php

namespace App\Livewire\Customer\Supplier;

use Livewire\Component;

class About extends Component
{
    public $organization_id;
    public function render()
    {
        // dd($this->organization_id);
        return view('livewire.customer.supplier.about');
    }
}
