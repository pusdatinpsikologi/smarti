<?php

namespace App\Services;

use App\DTO\Vouchers\CreateVoucher;
use App\Enums\VoucherStatus;

class VoucherService
{
    private $randomizeService;

    public function __construct(RandomizeService $randomizeService)
    {
        $this->randomizeService = $randomizeService;
    }

    public function initializeVoucher()
    {
        $voucher = new CreateVoucher(
            'jwanocrcs9ou8xhsr0pm99hg',
            'qvi0p83zm24o0piv6m13pr19',
            $this->randomizeService->setVoucherCode(),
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
        $listOfVoucher = collect([$this->initializeVoucher()]);

        $vouchers = $listOfVoucher->filter(function ($voucher) use ($id) {
            return $voucher->company_id === $id;
        });

        return $vouchers->all();
    }
}
