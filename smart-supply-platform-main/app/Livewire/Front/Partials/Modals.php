<?php

namespace App\Livewire\Front\Partials;

use Livewire\Component;
use Livewire\Attributes\On;

class Modals extends Component
{
    public $showLoginModal = false;
    public $showRegisterModal = false;

    #[On('open-login-modal')]
    public function openLoginModal()
    {
        $this->showLoginModal = true;
        $this->showRegisterModal = false;
    }

    #[On('open-register-modal')]
    public function openRegisterModal()
    {
        $this->showRegisterModal = true;
        $this->showLoginModal = false;
    }

    public function closeModals()
    {
        $this->showLoginModal = false;
        $this->showRegisterModal = false;
    }

    public function render()
    {
        return view('livewire.front.partials.modals');
    }
}