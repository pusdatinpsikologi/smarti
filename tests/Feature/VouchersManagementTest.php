<?php

namespace Tests\Feature;

use App\Services\RandomizeService;
use App\Services\VoucherService;
use Tests\TestCase;

class VouchersManagementTest extends TestCase
{
    public function test_create_voucher()
    {
        $randomizeService = new RandomizeService();
        $voucherService = new VoucherService($randomizeService);
        $voucherRequest = $voucherService->initializeVoucher();

        $createdVoucher = $voucherService->create($voucherRequest);
        $this->assertNotNull($createdVoucher['id']);
    }

    public function test_get_vouchers_by_creator_id()
    {
        $randomizeService = new RandomizeService();
        $voucherService = new VoucherService($randomizeService);
        $voucherRequest = $voucherService->initializeVoucher();

        $createdVoucher = $voucherService->create($voucherRequest);
        $this->assertNotNull($createdVoucher['id']);

        $vouchers = $voucherService->getVouchersByCreatorId(
            $createdVoucher['creator_id']
        );
        $this->assertNotNull($vouchers);
    }

    public function test_get_vouchers_by_company_id()
    {
        $randomizeService = new RandomizeService();
        $voucherService = new VoucherService($randomizeService);
        $voucherRequest = $voucherService->initializeVoucher();

        $createdVoucher = $voucherService->create($voucherRequest);
        $this->assertNotNull($createdVoucher['id']);

        $vouchers = $voucherService->getVouchersByCompanyId(
            $createdVoucher['company_id']
        );
        $this->assertNotNull($vouchers);
    }
}
