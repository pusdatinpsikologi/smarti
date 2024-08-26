<?php

namespace App\Livewire;

use App\Services\VoucherService;
use Illuminate\Support\Collection;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Footer;
use PowerComponents\LivewirePowerGrid\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;

final class PreviewParticipant extends PowerGridComponent
{
    private $voucherService;
    public string $purchased_test_id;
    public $purchased_test;

    public string $sortField = 'user_name';

    public function __construct()
    {
        $this->voucherService = new VoucherService();
    }

    public function datasource(): ?Collection
    {
        $this->purchased_test = $this->voucherService->getVoucherDetailByPurchasedTest(
            $this->purchased_test_id
        );
        return collect($this->purchased_test->vouchers);
    }

    public function setUp(): array
    {
        return [Footer::make()->showPerPage()->showRecordCount()];
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('code')
            ->add('status')
            ->add('user_name', function ($row) {
                if ($row->user === null) {
                    return '';
                }
                return $row->user->name;
            })
            ->add('user_email', function ($row) {
                if ($row->user === null) {
                    return '';
                }
                return $row->user->email;
            });
    }

    public function columns(): array
    {
        return [
            Column::make('No', 'id')->index(),
            Column::make('Kode Voucher', 'code'),
            Column::make('Status', 'status'),
            Column::make('Email', 'user_email'),
            Column::make('Nama Peserta', 'user_name'),
        ];
    }
}
