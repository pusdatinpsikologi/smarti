<?php

namespace App\Livewire\Components;

use Livewire\Component;

class B2BAdminDashboard extends Component
{
    public $isAvailable;
    public $username;

    public function mount()
    {
        $this->isAvailable = true;
    }
    public function render()
    {
        return view('livewire.components.b2-b-admin-dashboard');
    }
}
