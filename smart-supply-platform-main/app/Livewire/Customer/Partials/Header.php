<?php

namespace App\Livewire\Customer\Partials;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Header extends Component
{

          public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        
        return redirect('/');
    }
    public function render()
    {
        return view('livewire.customer.partials.header');
    }
}
