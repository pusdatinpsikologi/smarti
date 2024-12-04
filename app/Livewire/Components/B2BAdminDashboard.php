<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\MyTestServices;
use Livewire\Component;

class B2BAdminDashboard extends Component
{
    private $myTestServices;
    private $dateService;

    public $isB2B;
    public $isB2C;
    public $isAvailable;
    public $username;
    public $latest_test;

    public function boot()
    {
        $this->myTestServices = new MyTestServices();
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->latest_test = $this->myTestServices->getLatestTest();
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

    public function goToTestDetail($id)
    {
        $this->redirectRoute('my-test/{id}/detail', $id, navigate: true);
    }

    public function render()
    {
        return view('livewire.components.b2-b-admin-dashboard');
    }
}
