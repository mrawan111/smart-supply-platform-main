<?php

namespace App\Livewire\Front;

use Livewire\Component;

class Home extends Component
{
    //  public $showLoginModal = false;
    // public $showRegisterModal = false;
    public $billingCycle = 'monthly';
    public $accountType = 'client';
    public $openFaq = null;
    public $activeTab = 'home';

   

    public function toggleFaq($index)
    {
        $this->openFaq = $this->openFaq === $index ? null : $index;
    }

    public function setBillingCycle($cycle)
    {
        $this->billingCycle = $cycle;
    }

    public function setAccountType($type)
    {
        $this->accountType = $type;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.front.home');
    }
}
