<?php

namespace App\Services;

use App\DTO\Tests\ViewPurchasedTest;
use App\DTO\Vouchers\CreateVoucher;
use App\DTO\Vouchers\ViewVoucher;
use App\Enums\UserStatus;
use App\Enums\VoucherStatus;
use App\Models\PurchasedTest;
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
            $this->randomizeService->setVoucherCode(),
            'Voucher Test Intelligensi',
            10,
            VoucherStatus::NOT_REDEEMED,
            now(),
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
            'expired_at' => $formData->expired_at,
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

    public function initializePurchasedTestWithVoucher()
    {
        $vouchers = collect([
            new ViewPurchasedTest(
                'gs68ga9qmmkxmzllltu32lv4',
                'Test Intelligensi',
                'KB0UK',
                30,
                $this->dateService->getFormattedDate(),
                $this->dateService->getFormattedDate(),
                $this->dateService->getFormattedTime(),
                'Shift 1',
                UserStatus::COMPANY,
                [
                    new ViewVoucher(
                        'jbhlqdfiz2ysq24ozv0ztj1j',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'mzagrlexnkpfq60bxp1ynylm',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'kzooi13056lxvxtyiwavtfr7',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'lxh84c4352buvpu2jcpimk8a',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'smt3gvb1jlcu6d7dm1kyc8j7',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'hop1y02bh8fytmfs9o2v9boz',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'f33dngfra5xl8td44xb4n7be',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'of44ue3yuo91kxafp4m0cmeo',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'm9o5uwb4nnv1nii7dijom3xu',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'vmpwis1f5qv6eveyg2p3zu7k',
                        'A5O516O1FV',
                        'Voucher Test Intelligensi',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                ],
                Auth::user()->company_id,
                'Gojek',
                []
            ),
            new ViewPurchasedTest(
                'lxf8hsmkaw6nmoea6dbjzb1k',
                'Test Minat Karir',
                'A405HY',
                30,
                $this->dateService->getFormattedDate(),
                $this->dateService->getFormattedDate(),
                $this->dateService->getFormattedTime(),
                'Shift 1',
                UserStatus::COMPANY,
                [
                    new ViewVoucher(
                        'ux79soz1ioglpypxuafvk8ei',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'o9bslr7nu7ny1000to0i20sf',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'ayx7nwwzcwt1q29sbk9sxgxj',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'wj73zxwzal7xqkfmecbbq40u',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'c20ybapucavaodv9niqlzwce',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'lmc0gk7ywm53ua0m9svy6xto',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'lydnmkl32u9viy78nrjnexof',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'asmtj09uklbl7ulp0tnigung',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'rerc6czbqmyp5023fpcln95h',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                    new ViewVoucher(
                        'wfulsgm2j4cn1myp9reki0pt',
                        'A5O516O1TY',
                        'Voucher Test Minat Karir',
                        10,
                        $this->dateService->getFormattedDateAndTime(),
                        Auth::user()->company_id,
                        VoucherStatus::NOT_REDEEMED
                    ),
                ],
                Auth::user()->company_id,
                'Gojek',
                []
            ),
        ]);

        return $vouchers;
    }

    public function getPurchasedTestWithVoucherByCompanyId(string $id)
    {
        // buat testing
        // $listOfVoucher = collect([$this->initializeVoucher()]);

        // buat FE
        $initial_tests = $this->initializePurchasedTestWithVoucher();

        $list_of_test = $initial_tests
            ->filter(function ($item) use ($id) {
                return $item->company_id === $id;
            })
            ->map(function ($item) {
                $vouchers = collect($item->vouchers);
                $transformed_vouchers = array_map(function ($voucher) {
                    return (object) [...get_object_vars($voucher), 'status' => $voucher->status->value];
                }, $item->vouchers);

                $redeemed_vouchers = collect($transformed_vouchers)
                    ->filter(function ($voucher) {
                        return $voucher->status === VoucherStatus::REDEEMED;
                    })
                    ->count();

                return (object) [
                    'id' => $item->app_id,
                    'code' => $item->code,
                    'name' => $item->name,
                    'start_date' => $item->start_date,
                    'schedule' => $item->schedule,
                    'shift' => $item->shift,
                    'vouchers' => $transformed_vouchers,
                    'company_id' => $item->company_id,
                    'company_name' => $item->company_name,
                    'total_voucher' => $vouchers->count(),
                    'redeemed_voucher' => $redeemed_vouchers,
                ];
            });

        return $list_of_test->all();
    }

    public function searchVouchers(string $query)
    {
        $list_of_purchased_test = $this->getPurchasedTestWithVoucherByCompanyId(Auth::user()->company_id);

        $filtered_purchased_test = collect($list_of_purchased_test)->filter(function ($item) use ($query) {
            $test_name = stripos($item->name, $query) !== false;

            return $test_name;
        });

        return $filtered_purchased_test->all();
    }

    public function getVoucherDetailByPurchasedTest(string $id)
    {
        $initial_tests = collect([Session::get('purchased_test')]);

        if (!Session::has('purchased_test')) {
            $initial_tests = $this->initializePurchasedTestWithVoucher();

            $list_of_test = $initial_tests
                ->filter(function ($item) use ($id) {
                    return $item->app_id === $id;
                })
                ->map(function ($item) {
                    $users = collect($item->users);
                    $vouchers = collect($item->vouchers);

                    $transformed_vouchers = array_map(
                        function ($voucher, $index) use ($users) {
                            return (object) [
                                ...get_object_vars($voucher),
                                'status' => $voucher->status->value,
                                'user' => $index < $users->count() ? $users[$index] : null,
                            ];
                        },
                        $item->vouchers,
                        array_keys($item->vouchers)
                    );

                    $redeemed_vouchers = collect($transformed_vouchers)
                        ->filter(function ($voucher) {
                            return $voucher->status === VoucherStatus::REDEEMED;
                        })
                        ->count();

                    return (object) [
                        'id' => $item->app_id,
                        'code' => $item->code,
                        'name' => $item->name,
                        'start_date' => $item->start_date,
                        'schedule' => $item->schedule,
                        'shift' => $item->shift,
                        'vouchers' => $transformed_vouchers,
                        'company_id' => $item->company_id,
                        'company_name' => $item->company_name,
                        'users' => $item->users,
                        'total_voucher' => $vouchers->count(),
                        'redeemed_voucher' => $redeemed_vouchers,
                    ];
                });

            Session::put('purchased_test', $list_of_test->first());

            return $list_of_test->first();
        } else {
        }

        return $initial_tests
            ->map(function ($item) {
                $users = collect($item->users);

                $transformed_vouchers = array_map(
                    function ($voucher, $index) use ($users) {
                        return (object) [
                            ...get_object_vars($voucher),
                            'user' => $index < $users->count() ? $users[$index] : null,
                        ];
                    },
                    $item->vouchers,
                    array_keys($item->vouchers)
                );

                return (object) [...get_object_vars($item), 'vouchers' => $transformed_vouchers];
            })
            ->first();
    }

    public function getPurchasedTestByCompanyId()
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers'])
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->paginate(20);

        $purchased_test_metadata = collect($purchased_test_query->items())
            ->transform(
                fn($purchase_test) => (object) [
                    'id' => $purchase_test->app_id,
                    'name' => $purchase_test->name,
                    'code' => $purchase_test->code,
                    'thumbnail' => $purchase_test->thumbnail,
                    'company_name' => $purchase_test->companies->first()->name,
                    'description' => $purchase_test->description,
                    'start_date' => $purchase_test->start_date,
                    'end_date' => $purchase_test->end_date,
                    'total_voucher' => $purchase_test->quantity,
                    'total_reedemed_voucher' => $purchase_test
                        ->vouchers()
                        ->wherePivot('voucher_status', 'reedemed')
                        ->count(),
                    'total_participants' => $purchase_test->users->count() + $purchase_test->participantTests->count(),
                ]
            )
            ->all();

        return $purchased_test_metadata;
    }
}
