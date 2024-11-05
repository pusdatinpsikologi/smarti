<?php

namespace App\Livewire\Components;

use Livewire\Component;

class B2BAdminDashboard extends Component
{
    public $isB2B;
    public $isB2C;
    public $isAvailable;
    public $username;

    public function mount()
    {
        $this->isAvailable = true;
    }

    public function goToTestPage()
    {
        if ($this->isB2B) {
            $this->redirectRoute('monitoring', navigate: true);
        }

        if ($this->isB2C) {
            $this->redirectRoute('my-test', navigate: true);
        }
    }

    public function goToTransactionPage()
    {
        $this->redirectRoute('payments', navigate: true);
    }

    public function goToVoucherPage()
    {
        $this->redirectRoute('vouchers', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.b2-b-admin-dashboard');
    }
}
