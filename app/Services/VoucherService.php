<?php

namespace App\Services;

use App\Models\ParticipantPurchasedTest;
use App\Models\ParticipantTest;
use App\Models\PurchasedTest;
use App\Models\User;
use App\Notifications\TestInvitationForGuests;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VoucherService
{
    private $userService;
    private $randomizeService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->randomizeService = new RandomizeService();
    }

    public function getPurchasedTestByCompanyId($query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $purchased_test_query = PurchasedTest::with([
            'users.companies',
            'participantTests',
            'vouchers',
            'invoices',
            'testPackages',
        ])
            ->whereHas('invoices', function ($query) {
                $query->where('status', 'paid');
            })
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($purchased_test_query === null) {
            return null;
        }

        $purchased_test_metadata = $purchased_test_query
            ->map(function ($purchase_test) use ($user_id) {
                $existing_participant_at_company = $purchase_test->users()->where('user_id', '!=', $user_id);

                return (object) [
                    'id' => $purchase_test->app_id,
                    'name' => $purchase_test->name,
                    'code' => $purchase_test->code,
                    'thumbnail' => $purchase_test->thumbnail,
                    'company_name' => $purchase_test->users->first()->companies->name,
                    'description' => $purchase_test->description,
                    'start_date' => $purchase_test->start_date,
                    'end_date' => $purchase_test->end_date,
                    'total_voucher' => $purchase_test->quantity,
                    'invoice_transaction_code_single_test' => $purchase_test->invoices->pluck('transaction_code')->first(),
                    'invoice_transaction_code_test_package' => $purchase_test->invoices->pluck('transaction_code')->first(),
                    'total_reedemed_voucher' => $existing_participant_at_company->wherePivot('voucher_status', 'redeemed')->count() + $purchase_test->participantTests()->wherePivot('voucher_status', 'redeemed')->count(),
                    'total_available_voucher' => $purchase_test->quantity -
                        ($existing_participant_at_company->wherePivot('voucher_status', 'redeemed')->count() +
                            $purchase_test->participantTests()->wherePivot('voucher_status', 'redeemed')->count()),
                    'total_participants' => $existing_participant_at_company->count() + $purchase_test->participantTests()->count(),
                ];
            })->all();


        return $purchased_test_metadata;
    }

    public function getTestStatus($user)
    {
        if ($user->pivot->status == 'done') {
            return 'Selesai';
        }

        if ($user->pivot->status == 'available' || $user->pivot->status == 'available on condition') {
            return 'Aktif';
        }

        if ($user->pivot->status == 'expired') {
            return 'Kadaluarsa';
        }
    }

    public function getPurchasedTestObject($purchased_test_query, $offset, $page, $query_params = null)
    {
        $users = $purchased_test_query->users;
        $participantTests = $purchased_test_query->participantTests;

        $all_participant_collections = collect($users)
            ->merge($participantTests)
            ->when($query_params, function ($collection) use ($query_params) {
                return $collection->filter(function ($item) use ($query_params) {
                    return stripos($item['name'], $query_params) !== false;
                });
            });

        $all_participants = $all_participant_collections
            ->transform(
                fn($participant) => (object) [
                    'id' => $participant->app_id,
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'gender' => $participant->gender,
                    'birthdate' => $participant->birthdate,
                    'test_status' => $this->getTestStatus($participant),
                    'actual_start_test' => $participant->pivot->actual_start_date,
                    'actual_end_test' => $participant->pivot->actual_end_date,
                    'voucher_code' => $purchased_test_query->vouchers->pluck('code')->first(),
                    'voucher_status' => $participant->pivot->voucher_status,
                    'user_test_id' => $participant->pivot->app_id,
                ]
            )
            ->all();

        $company_id =
            $purchased_test_query->companies->first() == null
            ? null
            : $purchased_test_query->companies->first()->app_id;

        $company_name =
            $purchased_test_query->companies->first() == null ? null : $purchased_test_query->companies->first()->name;

        $company_name =
            $purchased_test_query->companies->first() == null ? null : $purchased_test_query->companies->first()->name;

        $company_code =
            $purchased_test_query->companies->first() == null ? null : $purchased_test_query->companies->first()->code;

        return (object) [
            'id' => $purchased_test_query->app_id,
            'name' => $purchased_test_query->name,
            'code' => $purchased_test_query->code,
            'company_id' => $company_id,
            'company_name' => $company_name,
            'company_code' => $company_code,
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
            'total_participants' =>
            $purchased_test_query->users->count() + $purchased_test_query->participantTests->count(),
            'voucher' => $purchased_test_query->vouchers()->pluck('voucher_status')->first(),
            'voucher_code' => $purchased_test_query->vouchers()->pluck('code')->first(),
            'total_voucher' => $purchased_test_query->vouchers()->pluck('quantity')->first(),
            'total_reedemed_voucher' =>
            $purchased_test_query->users()->wherePivot('voucher_status', 'redeemed')->count() +
                $purchased_test_query->participantTests()->wherePivot('voucher_status', 'redeemed')->count(),
            'all_participants' => $all_participants,
        ];
    }

    public function getPurchasedTestByIdForCompanies($id, $offset, $page, $query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers'])
            ->where('app_id', $id)
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->first();

        $purchased_test = $this->getPurchasedTestObject($purchased_test_query, $offset, $page, $query_params);

        return $purchased_test;
    }

    public function sendTestInvitation(string $purchased_test_parent_id, array $participants)
    {
        $company_administrator = Auth::user()->company_id;
        $company_name = Auth::user()->companies->name;

        $purchased_test_parent = PurchasedTest::with('vouchers')
            ->whereCuid($purchased_test_parent_id)
            ->whereHas('companies', function ($query) use ($company_administrator) {
                $query->where('company_id', $company_administrator);
            })
            ->first();

        $formatted_birthdate = null;

        foreach ($participants as $participant) {
            if ($participant->user_id === null) {

                if ($participant->birthdate === null) {
                    $formatted_birthdate = null;
                } else {
                    $formatted_birthdate = DateTime::createFromFormat('d/m/Y', $participant->birthdate)->format('Y-m-d');
                }

                $new_participant_test = ParticipantTest::query()->create([
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'gender' => $participant->gender,
                    'birthdate' => $formatted_birthdate,
                    'created_by' => $purchased_test_parent->created_by,
                ]);

                $new_participant_test->purchasedTests()->attach($purchased_test_parent->id, [
                    'company_id' => $company_administrator,
                    'voucher_code' => $this->randomizeService->setVoucherCode(),
                    'voucher_status' => $purchased_test_parent->vouchers->first()->pivot->voucher_status,
                    'subtests' => $purchased_test_parent->subtests,
                    'start_date' => $purchased_test_parent->start_date,
                    'end_date' => $purchased_test_parent->end_date,
                    'created_by' => $purchased_test_parent->created_by,
                ]);

                $new_participant_purchased_test = ParticipantPurchasedTest::where(
                    'participant_test_id',
                    $new_participant_test->id
                )->first();

                $new_participant_test->notify(
                    new TestInvitationForGuests(
                        $participant->email,
                        $participant->name,
                        $purchased_test_parent->name,
                        $purchased_test_parent->start_date,
                        $purchased_test_parent->end_date,
                        $purchased_test_parent->shift,
                        $company_name,
                        url(
                            'guest/register?test_id=' .
                                $new_participant_purchased_test->app_id .
                                '&test_code=' .
                                $new_participant_test->purchasedTests()->pluck('voucher_code')->first()
                        ),
                        $new_participant_test->purchasedTests()->pluck('voucher_code')->first()
                    )
                );
                Log::info('Email sent to: ' . $participant->email);
            }
        }

        if (!$new_participant_test) {
            return 'Test Invitation Failed';
        }
        return 'Test Invitation Sent!';
    }

    public function getAllStaffInCompany()
    {
        $company_id = Auth::user()->company_id;
        $list_staffs = User::whereHas('companies', function ($query) use ($company_id) {
            $query->where('company_id', $company_id);
        })
            ->where('id', '!=', Auth::user()->id)
            ->get();

        $list_staff_mapped = $list_staffs
            ->map(function ($staff) {
                return (object) [
                    'id' => $staff->app_id,
                    'name' => $staff->name,
                    'email' => $staff->email,
                    'gender' => $staff->gender,
                    'birthdate' => $staff->birthdate->format('d/m/Y'),
                ];
            })
            ->all();

        return $list_staff_mapped;
    }
}
