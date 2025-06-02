<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\Dashboard;
use Livewire\Component;
use App\Services\TestPaymentService;
use App\Services\MyTestServices;

class B2BAdminDashboard extends Component
{
    private $dashboardService;
    private $dateService;
    private $testPaymentService;
    private $myTestService;

    public $isB2B;
    public $isB2BUser;
    public $isB2C;
    public $isPractitioner;
    public $isAvailable;
    public $username;
    public $latest_test;
    public $latest_payment_transaction;
    public $latest_voucher;
    public $amount = 0;
    public $amount_with_tax = 0;

    public function boot()
    {
        $this->dashboardService = new Dashboard();
        $this->dateService = new DateService();
        $this->testPaymentService = new TestPaymentService();
        $this->myTestService = new MyTestServices();
    }

    public function mount()
    {
        $this->getLatestTest();
        $this->getLatestPaymentTransaction();
        $this->getLatestVoucher();
    }

    public function getLatestPaymentTransaction()
    {
        if ($this->isB2B || $this->isB2BUser ||  $this->isPractitioner) {
            $this->latest_payment_transaction = $this->testPaymentService->getLatestCompanyPurchasedTest();
            if (isset($this->latest_payment_transaction->payment_detail)) {
                $this->amount = $this->latest_payment_transaction->basic_price;
                $this->amount_with_tax = $this->amount / 10;
            }
        }
    }

    public function getLatestVoucher()
    {
        if ($this->isB2B || $this->isPractitioner) {
            $this->latest_voucher = $this->dashboardService->getLatestVoucher();
        }
    }

    public function getLatestTest()
    {
        if ($this->isB2B || $this->isPractitioner) {
            $this->latest_test = $this->dashboardService->getLatestDigitalPsychotest();
        }

        if ($this->isB2C || $this->isB2BUser) {
            $this->latest_test = $this->dashboardService->getLatestTest();
        }
    }

    public function goToTestPage()
    {
        if ($this->isB2B || $this->isPractitioner) {
            $this->redirectRoute('monitoring', navigate: true);
        }

        if ($this->isB2C || $this->isB2BUser) {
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
            $this->redirectRoute('monitoring/{id}/detail', $id, navigate: true);
        }

        if ($this->isB2C || $this->isB2BUser) {
            $test_has_not_started =  $this->myTestService->checkStartTest($this->latest_test->start_time);

            if ($test_has_not_started) {
                $this->dispatch('show-toast-error', title: __('Tes'), description: __('Belum dapat mengakses tes'));
                return;
            }

            $this->redirectRoute('my-test/{id}/detail', $id, navigate: true);
        }
    }

    public function goToVoucherPageDetail($id)
    {
        $this->redirectRoute('vouchers/{id}/detail', $id, navigate: true);
    }

    public function render()
    {
        return view('livewire.components.b2-b-admin-dashboard');
    }
}
