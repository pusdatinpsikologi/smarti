<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\Dashboard;
use Livewire\Component;

class B2BAdminDashboard extends Component
{
    private $dashboardService;
    private $dateService;

    public $isB2B;
    public $isB2C;
    public $isPractitioner;
    public $isAvailable;
    public $username;
    public $latest_test;

    public function boot()
    {
        $this->dashboardService = new Dashboard();
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->getLatestTest();
    }

    public function getLatestTest()
    {
        if ($this->isB2B || $this->isPractitioner) {
            $this->latest_test = $this->dashboardService->getLatestDigitalPsychotest();
        }

        if ($this->isB2C) {
            $this->latest_test = $this->dashboardService->getLatestTest();
        }
    }

    public function goToTestPage()
    {
        if ($this->isB2B || $this->isPractitioner) {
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
        if ($this->isB2B || $this->isPractitioner) {
            $this->redirectRoute('digital-psychotest', navigate: true);
        }

        if ($this->isB2C) {
            $this->redirectRoute('my-test/{id}/detail', $id, navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.components.b2-b-admin-dashboard');
    }
}
