<?php

namespace App\Services;

use App\Models\ParticipantPurchasedTest;
use App\Models\ParticipantTest;
use App\Models\PurchasedTest;
use App\Notifications\TestInvitationForGuests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class VoucherService
{
    public function __construct()
    {
    }

    public function getPurchasedTestByCompanyId($query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with([
            'companies',
            'users',
            'participantTests',
            'vouchers',
            'companyPurchasedInvoice',
            'testPackages',
        ])
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->whereHas('companyPurchasedInvoice', function ($query) use ($company_id) {
                $query->whereHas('companyPurchasedTest', function ($subQuery) use ($company_id) {
                    $subQuery->where('company_id', $company_id);
                });
                $query->where('status', 'paid');
            })
            ->orWhereHas('testPackages', function ($query) use ($company_id) {
                $query->whereHas('invoices', function ($subQuery) {
                    $subQuery->where('status', 'paid');
                });
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->get();

        $purchased_test_metadata = $purchased_test_query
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
                    'total_reedemed_voucher' =>
                        $purchase_test->users()->wherePivot('voucher_status', 'redeemed')->count() +
                        $purchase_test->participantTests()->wherePivot('voucher_status', 'redeemed')->count(),
                    'total_available_voucher' =>
                        $purchase_test->quantity -
                        ($purchase_test->users()->wherePivot('voucher_status', 'redeemed')->count() +
                            $purchase_test->participantTests()->wherePivot('voucher_status', 'redeemed')->count()),
                    'total_participants' => $purchase_test->users->count() + $purchase_test->participantTests->count(),
                ]
            )
            ->all();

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

        $paginated_all_participants = $all_participant_collections->customPaginate(
            $all_participant_collections,
            $offset,
            $page
        );

        $all_participants = collect($paginated_all_participants->items())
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

        $participants = (object) [
            'participants' => $all_participants,
            'item_per_page' => $paginated_all_participants->perPage(),
            'current_page' => $paginated_all_participants->currentPage(),
            'last_page' => $paginated_all_participants->lastPage(),
            'total' => $paginated_all_participants->total(),
            'previous_page_url' => $paginated_all_participants->previousPageUrl(),
            'next_page_url' => $paginated_all_participants->nextPageUrl(),
        ];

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
            'all_participants' => $participants,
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

        foreach ($participants as $participant) {
            if ($participant->user_id === null) {
                $new_participant_test = ParticipantTest::query()->create([
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'gender' => $participant->gender,
                    'birthdate' => $participant->birthdate,
                    'created_by' => $purchased_test_parent->created_by,
                ]);

                $new_participant_test->purchasedTests()->attach($purchased_test_parent->id, [
                    'company_id' => $company_administrator,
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
                                $purchased_test_parent->vouchers->pluck('code')->first()
                        ),
                        $purchased_test_parent->vouchers->pluck('code')->first()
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
}
