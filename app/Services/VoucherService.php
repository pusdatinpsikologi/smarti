<?php

namespace App\Services;

use App\DTO\Tests\ViewPurchasedTest;
use App\DTO\Users\ViewParticipant;
use App\DTO\Vouchers\CreateVoucher;
use App\DTO\Vouchers\ViewVoucher;
use App\Enums\UserStatus;
use App\Enums\VoucherStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class VoucherService
{
    private $randomizeService;
    private $dateService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
        $this->dateService = new DateService();
    }

    public function initializeVoucher()
    {
        $voucher = new CreateVoucher(
            'jwanocrcs9ou8xhsr0pm99hg',
            'qvi0p83zm24o0piv6m13pr19',
            $this->randomizeService->setUniqueCode(),
            'Voucher Test Intelligensi',
            10,
            VoucherStatus::NOT_REDEEMED,
            'skomz0skw9lgts2zinkokx1f'
        );

        return $voucher;
    }

    public function create(CreateVoucher $formData)
    {
        $voucher = collect([
            'id' => $formData->id,
            'creator_id' => $formData->creator_id,
            'code' => $formData->code,
            'description' => $formData->description,
            'quantity' => $formData->quantity,
            'status' => $formData->status,
            'company_id' => $formData->company_id,
        ]);

        return $voucher->all();
    }

    public function getVouchersByCreatorId(string $id)
    {
        $listOfVoucher = collect([$this->initializeVoucher()]);
        $vouchers = $listOfVoucher->filter(function ($item) use ($id) {
            return $item->creator_id === $id;
        });

        return $vouchers->all();
    }

    public function getVouchersByCompanyId(string $id)
    {
        // buat testing
        // $listOfVoucher = collect([$this->initializeVoucher()]);

        // buat FE
        $listOfVoucher = collect([
            new ViewVoucher(
                'zutyd705mgj3jvma1szcs1r5',
                'A5O516O1FV',
                'Voucher Test Intelligensi',
                10,
                VoucherStatus::NOT_REDEEMED,
                Auth::user()->company_id,
                new ViewPurchasedTest(
                    'gs68ga9qmmkxmzllltu32lv4',
                    'Test Intelligensi',
                    'KB0UK',
                    30,
                    $this->dateService->getFormattedDate(),
                    $this->dateService->getFormattedDate(),
                    $this->dateService->getFormattedTime(),
                    'Shift 1',
                    UserStatus::COMPANY
                )
            ),
            new ViewVoucher(
                'l6mvj44jgmr4zee0jmowdc2s',
                'B6O516O1FV',
                'Voucher Test Intelligensi',
                10,
                VoucherStatus::NOT_REDEEMED,
                Auth::user()->company_id,
                new ViewPurchasedTest(
                    'gs68ga9qmmkxmzllltu32lv4',
                    'Test Minat karir',
                    '0WB96',
                    30,
                    $this->dateService->getFormattedDate(),
                    $this->dateService->getFormattedDate(),
                    $this->dateService->getFormattedTime(),
                    'Shift 1',
                    UserStatus::COMPANY
                )
            ),
        ]);

        $vouchers = $listOfVoucher
            ->filter(function ($voucher) use ($id) {
                return $voucher->company_id === $id;
            })
            ->map(function ($voucher) {
                return (object) [
                    'id' => $voucher->app_id,
                    'code' => $voucher->code,
                    'description' => $voucher->description,
                    'quantity' => $voucher->quantity,
                    'status' => $voucher->status->value,
                    'purchased_test' => (object) [
                        ...get_object_vars($voucher->purchased_test),
                        'user_type' =>
                            $voucher->purchased_test->user_type->name,
                    ],
                    'company_id' => $voucher->company_id,
                ];
            });

        return $vouchers;
    }

    public function searchVouchers(string $search)
    {
        $list_of_voucher = $this->getVouchersByCompanyId(
            Auth::user()->company_id
        );

        $vouchers = collect($list_of_voucher)->filter(function ($voucher) use (
            $search
        ) {
            $test_name =
                stripos($voucher->purchased_test->name, $search) !== false;
            $test_code =
                stripos($voucher->purchased_test->code, $search) !== false;

            return $test_name || $test_code;
        });

        return $vouchers->all();
    }

    public function getVoucherById(string $id)
    {
        $list_of_voucher = $this->getVouchersByCompanyId(
            Auth::user()->company_id
        );
        $voucher = collect($list_of_voucher)->first(function ($voucher) use (
            $id
        ) {
            return $voucher->id === $id;
        });

        return $voucher;
    }
}
