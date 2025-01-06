<?php

namespace App\Services;

use App\Models\PurchasedTest;
use Illuminate\Support\Facades\Auth;

class VoucherService
{
    public function __construct()
    {
    }

    public function getPurchasedTestByCompanyId($query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers'])
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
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
                    'test_status' => $this->getTestStatus($participant),
                    'actual_start_test' => $participant->pivot->actual_start_date,
                    'actual_end_test' => $participant->pivot->actual_end_date,
                    'voucher_code' => $purchased_test_query->vouchers->pluck('code')->first(),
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
            $purchased_test_query->companies->first() == null ? null : $purchased_test_query->companies->first()->id;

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
            'all_participants' => $participants,
        ];
    }

    public function getPurchasedTestByIdForCompanies($id, $offset, $page, $query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers'])
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->where('app_id', $id)
            ->first();

        $purchased_test = $this->getPurchasedTestObject($purchased_test_query, $offset, $page, $query_params);

        return $purchased_test;
    }
}
