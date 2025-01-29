<?php

namespace App\Services;

use App\Models\PurchasedTest;
use Illuminate\Support\Facades\Auth;

class TestMonitoringService
{
    private $userService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userService = new UserPermissionsService();
    }

    public function getCompanyId($purchase_test)
    {
        $company = $purchase_test->companies->pluck('id')->first();

        if ($company !== null) {
            return $purchase_test->companies->pluck('id')->first();
        } else {
            return $purchase_test->users->pluck('companies')->first()?->id;
        }
    }

    public function getCompanyCode($purchase_test)
    {
        $company = $purchase_test->companies->pluck('code')->first();

        if ($company !== null) {
            return $purchase_test->companies->pluck('code')->first();
        } else {
            return $purchase_test->users->pluck('companies')->first()?->code;
        }
    }

    public function getCompanyName($purchase_test)
    {
        $company = $purchase_test->companies->pluck('name')->first();

        if ($company !== null) {
            return $purchase_test->companies->pluck('name')->first();
        } else {
            return $purchase_test->users->pluck('companies')->first()?->name;
        }
    }

    // UNTUK INTERNAL PSIKOLOGI UI
    public function getPurchasedTestAllParticipant($query_params = null, $participant = null)
    {
        $purchased_test_query = PurchasedTest::with(['companies', 'users.companies', 'participantTests'])
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->when($participant, function ($query) use ($participant) {
                $query
                    ->whereHas('companies', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    })
                    ->orWhereHas('users.companies', function ($query) use ($participant) {
                        $query->where('name', $participant)->orWhere('companies.name', $participant);
                    })
                    ->orWhereHas('participantTests', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);



        $purchased_test_metadata = collect($purchased_test_query->items())->map(function ($purchase_test) {

            return (object) [
                'id' => $purchase_test->app_id,
                'name' => $purchase_test->name,
                'code' => $purchase_test->code,
                'thumbnail' => $purchase_test->thumbnail,
                'company_name' => $this->getCompanyName($purchase_test),
                'description' => $purchase_test->description,
                'start_date' => $purchase_test->start_date,
                'end_date' => $purchase_test->end_date,
                'total_participants' =>
                $purchase_test->users()->count('user_id') +
                    $purchase_test->participantTests()->count('participant_test_id'),
            ];
        })->all();

        return $purchased_test_metadata;
    }

    public function getPurchasedTestByCompanyId($query_params = null)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $purchased_test_query = PurchasedTest::with(['users.companies', 'participantTests'])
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

        $purchased_test_metadata = $purchased_test_query->map(function ($purchase_test) use ($user_id) {
            $existing_participant_at_company = $purchase_test->users->where('id', '!=', $user_id)->count();
            $invitation_participant_at_company = $purchase_test->participantTests->count();

            return (object) [
                'id' => $purchase_test->app_id,
                'name' => $purchase_test->name,
                'code' => $purchase_test->code,
                'thumbnail' => $purchase_test->thumbnail,
                'company_name' => $purchase_test->users->first()->companies->name,
                'description' => $purchase_test->description,
                'start_date' => $purchase_test->start_date,
                'end_date' => $purchase_test->end_date,
                'total_participants' => $existing_participant_at_company + $invitation_participant_at_company,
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


        return (object) [
            'id' => $purchased_test_query->app_id,
            'name' => $purchased_test_query->name,
            'code' => $purchased_test_query->code,
            'company_id' => $this->getCompanyId($purchased_test_query),
            'company_name' => $this->getCompanyName($purchased_test_query),
            'company_code' => $this->getCompanyCode($purchased_test_query),
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
            'total_participants' =>
            $purchased_test_query->users->count() + $purchased_test_query->participantTests->count(),
            'voucher' => $purchased_test_query->vouchers()->pluck('voucher_status')->first(),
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

    public function getPurchasedTestByIdForPsychologyUI($id, $offset, $page, $query_params = null)
    {
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests', 'vouchers'])
            ->where('app_id', $id)
            ->first();

        $purchased_test = $this->getPurchasedTestObject($purchased_test_query, $offset, $page, $query_params);

        return $purchased_test;
    }

    public function getPurchasedTestById($id, $offset, $page, $query_params = null)
    {
        $isB2BUser = $this->userService->checkUserRole(['B2B Admin', 'B2B User']);
        $isPsychologyUIUser = $this->userService->checkUserRole(['Super Admin', 'Admin', 'Staff']);

        if ($isB2BUser) {
            return $this->getPurchasedTestByIdForCompanies($id, $offset, $page, $query_params);
        }

        if ($isPsychologyUIUser) {
            return $this->getPurchasedTestByIdForPsychologyUI($id, $offset, $page, $query_params);
        }
    }
}
