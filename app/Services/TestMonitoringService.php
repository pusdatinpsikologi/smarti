<?php

namespace App\Services;

use App\Models\ParticipantTest;
use App\Models\PurchasedTest;
use Illuminate\Support\Facades\Auth;

class TestMonitoringService
{
    private $userService;
    private $userPermissionService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userService = new UserService();
        $this->userPermissionService = new UserPermissionsService();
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
        $user_id = Auth::user()->id;
        $company = $purchase_test->users()->where('user_id', '!=', $user_id)->first()->companies;

        if ($company === null) {
            return null;
        }
        return $company->name;
    }

    // UNTUK INTERNAL PSIKOLOGI UI
    public function getPurchasedTestAllParticipant($query_params = null, $participant = null)
    {
        $purchased_test_query = PurchasedTest::with(['users.companies', 'participantTests', 'users.roles'])
            ->whereHas('users.roles', function ($query) {
                $query->whereIn('name', [
                    'B2C',
                    'B2B User',
                    'B2B Admin',
                    'Practitioner',
                ]);
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->when($participant, function ($query) use ($participant) {
                $query
                    ->whereHas('users.companies', function ($query) use ($participant) {
                        $query->where('name', $participant)->orWhere('companies.name', $participant);
                    })
                    ->orWhereHas('participantTests', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();


        $purchased_test_metadata = $purchased_test_query->map(function ($purchase_test) {

            $filtered_user = $purchase_test->users->filter(function ($user) {
                return $user->roles->pluck('name')->first() !== 'B2B Admin' && $user->roles->pluck('name')->first() !== 'Practitioner';
            });

            $existing_participant = $filtered_user->count();
            $invitation_participant_at_company = $purchase_test->participantTests->count();


            return (object) [
                'id' => $purchase_test->app_id,
                'name' => $purchase_test->name,
                'code' => $purchase_test->code,
                'thumbnail' => $purchase_test->thumbnail,
                'company_name' => $this->getCompanyName($purchase_test),
                'description' => $purchase_test->description,
                'start_date' => $purchase_test->start_date,
                'end_date' => $purchase_test->end_date,
                'total_participants' =>  $existing_participant + $invitation_participant_at_company,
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
                $query
                    ->where('company_id', $company_id)
                    ->where('user_id', $user_id);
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
            return __('Selesai');
        }

        if ($user->pivot->status == 'available' || $user->pivot->status == 'available on condition') {
            return __('Aktif');
        }

        if ($user->pivot->status == 'expired') {
            return __('Kadaluarsa');
        }
    }

    public function getPurchasedTestByIdForCompanies($id, $offset, $page, $query_params = null)
    {
        $administrator = Auth::user();
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $purchased_test_query = PurchasedTest::with(['users.companies', 'participantTests', 'vouchers'])
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->where('app_id', $id)
            ->first();

        $existing_participant_at_company = $purchased_test_query->users()->where('user_id', '!=', $user_id);
        $participantTests = $purchased_test_query->participantTests;

        $all_participant_collections = collect($existing_participant_at_company->get())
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
                    'voucher_code' => $participant->pivot->voucher_code,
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
            'company_id' => $administrator->companies->app_id,
            'company_name' => $administrator->companies->name,
            'company_code' => $administrator->companies->code,
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
            'category_name' => $purchased_test_query->category_name,
            'all_participants' => $participants,
        ];
    }

    public function getPurchasedTestByIdForPsychologyUI($id, $offset, $page, $query_params = null)
    {
        $purchased_test_query = PurchasedTest::with(['users.companies', 'participantTests', 'vouchers', 'users.roles'])
            ->where('app_id', $id)
            ->first();

        $filtered_user = $purchased_test_query->users->filter(function ($user) {
            return $user->roles->pluck('name')->first() !== 'B2B Admin' && $user->roles->pluck('name')->first() !== 'Practitioner';
        });
        $participantTests = $purchased_test_query->participantTests;

        $all_participant_collections = collect($filtered_user)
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
            ->filter(function ($participant) {
                if (! empty($participant->roles)) {
                    return $participant->roles->pluck('name')->first() !== 'B2B Admin';
                }
                return $participant;
            })
            ->values()->map(function ($participant) {
                return (object) [
                    'id' => $participant->app_id,
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'test_status' => $this->getTestStatus($participant),
                    'actual_start_test' => $participant->pivot->actual_start_date,
                    'actual_end_test' => $participant->pivot->actual_end_date,
                    'voucher_code' => $participant->pivot->voucher_code,
                    'user_test_id' => $participant->pivot->app_id,
                ];
            })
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
            'company_id' => $purchased_test_query->users->first()->companies?->app_id,
            'company_name' => $purchased_test_query->users->first()->companies?->name,
            'company_code' => $purchased_test_query->users->first()->companies?->code,
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
            'category_name' => $purchased_test_query->category_name,
            'all_participants' => $participants,
        ];
    }

    public function getPurchasedTestById($id, $offset, $page, $query_params = null)
    {
        $isB2BUser = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);
        $isPsychologyUIUser = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin', 'Staff']);
        $isPractitioner = $this->userPermissionService->checkUserRole('Practitioner');

        if ($isB2BUser || $isPractitioner) {
            return $this->getPurchasedTestByIdForCompanies($id, $offset, $page, $query_params);
        }

        if ($isPsychologyUIUser) {
            return $this->getPurchasedTestByIdForPsychologyUI($id, $offset, $page, $query_params);
        }
    }

    function getTestStatusUser($purchased_test, $user_metadata)
    {
        $test_status = $purchased_test->users->where('id', $user_metadata->id)->first()->pivot->status;

        if ($test_status == 'done') {
            return __('Selesai');
        }

        if ($test_status == 'available' || $test_status == 'available on condition') {
            return __('Aktif');
        }

        if ($test_status == 'expired') {
            return __('Kadaluarsa');
        }
    }

    function getTestStatusParticipant($purchased_test, $guest_metadata)
    {
        $test_status = $purchased_test->participantTests->where('id', $guest_metadata->id)->first()->pivot->status;
        if ($test_status == 'done') {
            return __('Selesai');
        }

        if ($test_status == 'available' || $test_status == 'available on condition') {
            return __('Aktif');
        }

        if ($test_status == 'expired') {
            return __('Kadaluarsa');
        }
    }

    public function getPurchasedTestUsertAtCompany($staff_id, $page, $offset, $query_params = null)
    {
        $purchased_test_query = PurchasedTest::with(['users', 'participantTests'])
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->whereHas('users', function ($query) use ($staff_id) {
                $query->where('users.app_id', $staff_id);
            })
            ->orWhereHas('participantTests', function ($query) use ($staff_id) {
                $participant = ParticipantTest::whereCuid($staff_id)->first();
                $query->where('participant_test_id', $participant?->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', $page);

        $user_metadata = collect($purchased_test_query->items())->map(function ($purchased_test) use ($staff_id) {
            return $purchased_test->users->filter(function ($user) use ($staff_id) {
                return $user->app_id == $staff_id;
            })->values()->first();
        })->first();

        $guest_metadata = collect($purchased_test_query->items())->map(function ($purchased_test) use ($staff_id) {
            return $purchased_test->participantTests->filter(function ($user) use ($staff_id) {
                return $user->app_id == $staff_id;
            })->values()->first();
        })->first();

        $staff_metadata = $user_metadata ?? $guest_metadata;

        $purchased_test_staff =  (object) [
            'staff' => (object) [
                'id' => $staff_metadata->app_id,
                'name' => $staff_metadata->name,
                'gender' => $staff_metadata->gender,
                'age' => $this->userService->getParticipantAge($staff_metadata->birthdate),
            ],
            'lists' => array_map(function ($purchased_test) use ($user_metadata, $guest_metadata) {
                return (object) [
                    'id' => $purchased_test->app_id,
                    'name' => $purchased_test->name,
                    'code' => $purchased_test->code,
                    'start_date' => $purchased_test->start_date,
                    'end_date' => $purchased_test->end_date,
                    'shift' => $purchased_test->shift,
                    'status' => $user_metadata === null ? $this->getTestStatusParticipant($purchased_test, $guest_metadata) : $this->getTestStatusUser($purchased_test, $user_metadata),
                    'voucher_code' => $user_metadata === null ? $purchased_test->participantTests->where('id', $guest_metadata->id)->first()->pivot->voucher_code : $purchased_test->users->where('id', $user_metadata->id)->first()->pivot->voucher_code,
                ];
            }, $purchased_test_query->items()),
            'item_per_page' => $purchased_test_query->perPage(),
            'current_page' => $purchased_test_query->currentPage(),
            'last_page' => $purchased_test_query->lastPage(),
            'total' => $purchased_test_query->total(),
            'previous_page_url' => $purchased_test_query->previousPageUrl(),
            'next_page_url' => $purchased_test_query->nextPageUrl(),
        ];


        return $purchased_test_staff;
    }
}
