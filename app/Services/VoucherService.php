<?php

namespace App\Services;

use App\DTO\Tests\UpdateParticipantTest;
use App\Models\ParticipantTest;
use App\Models\PurchasedTest;
use App\Models\User;
use App\Notifications\TestInvitationForGuests;
use App\Notifications\TestInvitationForRegisteredParticipants;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class VoucherService
{
    private $randomizeService;
    private $userPermissionService;

    public function __construct()
    {
        $this->randomizeService = new RandomizeService();
        $this->userPermissionService = new UserPermissionsService();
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
                $query->whereIn('status', ['conditional payment', 'paid']);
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
                    'total_redeemed_voucher' => $existing_participant_at_company->wherePivot('voucher_status', 'redeemed')->count() + $purchase_test->participantTests()->wherePivot('voucher_status', 'redeemed')->count(),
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
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $purchased_test_query = PurchasedTest::with(['users.companies', 'participantTests', 'vouchers'])
            ->where('app_id', $id)
            ->whereHas('users.companies', function ($query) use ($company_id, $user_id) {
                $query->where('company_id', $company_id)->where('user_id', $user_id);
            })
            ->first();

        $existing_participant_at_company = $purchased_test_query->users()
            ->where('user_id', '!=', $user_id)
            ->whereHas('purchasedTests', function ($query) use ($purchased_test_query) {
                $query->where('purchased_test_id', $purchased_test_query->id)
                    ->whereNull('purchased_test_users.deleted_at');
            });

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

        $all_participants = collect(
            $paginated_all_participants->items()
        )->transform(
            fn($participant) =>
            (object) [
                'id' => $participant->app_id,
                'name' => $participant->name,
                'email' => $participant->email,
                'gender' => $participant->gender,
                'birthdate' => $participant->birthdate,
                'test_status' => $this->getTestStatus($participant),
                'actual_start_test' => $participant->pivot->actual_start_date,
                'actual_end_test' => $participant->pivot->actual_end_date,
                'voucher_code' => $participant->pivot->voucher_code,
                'voucher_status' => $participant->pivot->voucher_status,
                'user_test_id' => $participant->pivot->app_id,
                'invitation_link' => $participant->pivot->invitation_link,
            ]
        )->all();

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
            'company_id' => $purchased_test_query->users->first()->companies->app_id,
            'company_name' => $purchased_test_query->users->first()->companies->name,
            'company_code' => $purchased_test_query->users->first()->companies->code,
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
            'total_participants' => $existing_participant_at_company->count() + $purchased_test_query->participantTests->count(),
            'voucher' => $purchased_test_query->vouchers()->pluck('voucher_status')->first(),
            'voucher_code' => $purchased_test_query->vouchers()->pluck('code')->first(),
            'total_voucher' => $purchased_test_query->vouchers()->pluck('quantity')->first(),
            'total_redeemed_voucher' => $existing_participant_at_company->wherePivot('voucher_status', 'redeemed')->count() +
                $purchased_test_query->participantTests()->wherePivot('voucher_status', 'redeemed')->count(),
            'all_participants' => $participants,
        ];
    }

    public function deleteParticipant(array $participant_ids)
    {
        foreach ($participant_ids as $participant_id) {
            $existing_participant = User::whereCuid($participant_id)->first();
            $participant_guest = ParticipantTest::whereCuid($participant_id)->first();

            if ($existing_participant !== null) {
                $existing_participant->purchasedTests()->detach();
            }

            if ($participant_guest !== null) {
                $participant_guest->update([
                    'email' => 'deleted_email' . '_' . Str::uuid(),
                    'updated_by' => Auth::user()->email,
                ]);
                $participant_guest->purchasedTests()->detach();
                $participant_guest->delete();
            }
        }

        return 'Delete Success!';
    }

    public function sendTestInvitation(string $purchased_test_parent_id, array $participants)
    {
        $company_administrator = Auth::user()->company_id;
        $company_name = Auth::user()->companies->name;

        $purchased_test_parent = PurchasedTest::with('vouchers')
            ->whereCuid($purchased_test_parent_id)
            ->whereHas('users.companies', function ($query) use ($company_administrator) {
                $query->where('company_id', $company_administrator);
            })
            ->first();

        foreach ($participants as $participant) {
            $existing_participant = User::whereCuid($participant->id)->first();
            $guest_participant = ParticipantTest::whereCuid($participant->id)->first();

            if ($existing_participant !== null) {
                $existing_participant->purchasedTests()->updateExistingPivot($purchased_test_parent->id, [
                    'voucher_status' => 'sent',
                    'invitation_link' => url('/my-test'),
                    'updated_by' => Auth::user()->email,
                ]);
                $existing_participant->notify(
                    new TestInvitationForRegisteredParticipants(
                        $participant->email,
                        $participant->name,
                        $purchased_test_parent->name,
                        $purchased_test_parent->start_date,
                        $purchased_test_parent->end_date,
                        $purchased_test_parent->shift,
                        $company_name,
                        url('/my-test'),
                        $participant->voucher_code
                    )
                );
                Log::info('Email sent to: ' . $participant->email);
            }

            if ($guest_participant !== null) {
                $guest_participant->purchasedTests()->updateExistingPivot($purchased_test_parent->id, [
                    'voucher_status' => 'sent',
                    'invitation_link' => url(
                        'guest/register?test_id=' .
                            $participant->user_test_id .
                            '&test_code=' .
                            $participant->voucher_code
                    ),
                    'updated_by' => Auth::user()->email,
                ]);
                $guest_participant->notify(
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
                                $participant->user_test_id .
                                '&test_code=' .
                                $participant->voucher_code
                        ),
                        $participant->voucher_code
                    )
                );

                Log::info('Email sent to: ' . $participant->email);
            }
        }

        return 'Test Invitation Sent!';
    }

    public function addGuestParticipant(string $purchased_test_parent_id, array $participants)
    {
        $company_administrator = Auth::user()->company_id;

        $purchased_test_parent = PurchasedTest::with('vouchers')
            ->whereCuid($purchased_test_parent_id)
            ->whereHas('users.companies', function ($query) use ($company_administrator) {
                $query->where('company_id', $company_administrator);
            })
            ->first();

        $formatted_birthdate = null;
        $new_participant_test = null;
        $all_participants = [];

        foreach ($participants as $participant) {
            if ($participant->birthdate === null) {
                $formatted_birthdate = null;
            } else {
                $formatted_birthdate = DateTime::createFromFormat('d/m/Y', $participant->birthdate)->format('Y-m-d');
            }

            $existing_participant_based_on_user = ParticipantTest::where('email', $participant->email)->first();
            $existing_participant_based_on_purchased_test = ParticipantTest::where('email', $participant->email)->whereHas('purchasedTests', function ($query) use ($purchased_test_parent) {
                $query->where('purchased_tests.id', $purchased_test_parent->id);
            })->first();


            if ($existing_participant_based_on_purchased_test !== null) {
                return 'Partisipan sudah terdaftar, silahkan tambah peserta baru.';
            }

            if ($existing_participant_based_on_purchased_test === null) {
                if ($existing_participant_based_on_user !== null) {
                    $new_participant_test = $existing_participant_based_on_user;
                }

                if ($existing_participant_based_on_user === null) {
                    $new_participant_test = ParticipantTest::query()->create([
                        'name' => $participant->name,
                        'email' => $participant->email,
                        'gender' => $this->userPermissionService->setGender($participant),
                        'birthdate' => $formatted_birthdate,
                        'created_by' => $purchased_test_parent->created_by,
                    ]);
                }
            }

            $new_participant_test->purchasedTests()->attach($purchased_test_parent->id, [
                'company_id' => $company_administrator,
                'voucher_code' => $this->randomizeService->setVoucherCode(),
                'voucher_status' => 'active',
                'subtests' => $purchased_test_parent->subtests,
                'start_date' => $purchased_test_parent->start_date,
                'end_date' => $purchased_test_parent->end_date,
                'created_by' => $purchased_test_parent->created_by,
            ]);


            $purchased_test_user = $new_participant_test->purchasedTests->filter(function ($purchased_test) use ($purchased_test_parent_id) {
                return $purchased_test->app_id === $purchased_test_parent_id;
            });

            $all_participants[] = (object)[
                'id' => $new_participant_test->app_id,
                'name' => $new_participant_test->name,
                'email' => $new_participant_test->email,
                'gender' => $new_participant_test->gender,
                'birthdate' => $new_participant_test->birthdate,
                'voucher_code' => $purchased_test_user->first()->pivot->voucher_code,
                'voucher_status' => $purchased_test_user->first()->pivot->voucher_status,
                'user_test_id' => $purchased_test_user->first()->pivot->app_id,
            ];
        }

        return $all_participants;
    }

    public function addExistingParticipant(string $purchased_test_parent_id, array $participants)
    {
        $company_administrator = Auth::user()->company_id;

        $purchased_test_parent = PurchasedTest::with('vouchers')
            ->whereCuid($purchased_test_parent_id)
            ->whereHas('users.companies', function ($query) use ($company_administrator) {
                $query->where('company_id', $company_administrator);
            })
            ->first();

        $all_participants = [];

        foreach ($participants as $participant) {
            $existing_participant = User::where('email', $participant->email)->first();
            $existing_participant_based_on_purchased_test = User::where('email', $participant->email)->whereHas('purchasedTests', function ($query) use ($purchased_test_parent) {
                $query->where('purchased_tests.id', $purchased_test_parent->id)
                    ->whereNull('purchased_test_users.deleted_at');
            })->first();

            if ($existing_participant_based_on_purchased_test !== null) {
                return 'Partisipan sudah terdaftar, silahkan tambah peserta baru.';
            }

            $purchased_test_parent->subtests = array_map(function ($subtest) {
                if (!isset($subtest['informed_question'])) {
                    if ($subtest['settings']['is_random_questions'] === true) {
                        shuffle($subtest['questions']);
                        foreach ($subtest['questions'] as $index => &$question) {
                            if ($subtest['settings']['is_random_answers'] === true) {
                                shuffle($question['choices']['items']);
                            }
                            $question['order'] = $index + 1;
                        }
                        unset($question);
                    }
                }
                return $subtest;
            }, $purchased_test_parent->subtests);

            $existing_participant->purchasedTests()->attach($purchased_test_parent->id, [
                'user_id' => $existing_participant->id,
                'voucher_code' => $this->randomizeService->setVoucherCode(),
                'voucher_status' => 'active',
                'subtests' => $purchased_test_parent->subtests,
                'start_date' => $purchased_test_parent->start_date,
                'end_date' => $purchased_test_parent->end_date,
                'created_by' => $purchased_test_parent->created_by,
            ]);

            $purchased_test_user = $existing_participant->purchasedTests->filter(function ($purchased_test) use ($purchased_test_parent_id) {
                return $purchased_test->app_id === $purchased_test_parent_id;
            });

            $all_participants[] = (object)[
                'id' => $existing_participant->app_id,
                'name' => $existing_participant->name,
                'email' => $existing_participant->email,
                'gender' => $existing_participant->gender,
                'birthdate' => $existing_participant->birthdate,
                'voucher_code' => $purchased_test_user->first()->pivot->voucher_code,
                'voucher_status' => $purchased_test_user->first()->pivot->voucher_status,
                'user_test_id' => $purchased_test_user->first()->pivot->app_id,
            ];
        }

        return $all_participants;
    }

    public function updateParticipant(string $id, UpdateParticipantTest $form)
    {
        $administrator = Auth::user()->name;

        $participant_guest = ParticipantTest::whereCuid($id)->first();
        $existing_participant = User::whereCuid($id)->first();

        if ($existing_participant !== null) {
            try {
                $existing_participant->name = $form->name;
                $existing_participant->email = $form->email;
                $existing_participant->birthdate = $form->birthdate;
                $existing_participant->gender = $this->userPermissionService->setGender($form);
                if ($existing_participant->isDirty('email')) {
                    $existing_participant->email_verified_at = null;
                }
                $existing_participant->updated_by = $administrator;
                $existing_participant->save();
            } catch (\Throwable $th) {
                $error_message = $th->getMessage();
                return $error_message;
            }
        }

        if ($participant_guest !== null) {
            try {
                $participant_guest->name = $form->name;
                $participant_guest->email = $form->email;
                $participant_guest->birthdate = $form->birthdate;
                $participant_guest->gender = $form->gender;
                $participant_guest->updated_by = $administrator;
                $participant_guest->save();
            } catch (\Throwable $th) {
                $error_message = $th->getMessage();
                return $error_message;
            }
        }

        return 'Updated Successfully';
    }

    public function getAllStaffInCompany()
    {
        $company_id = Auth::user()->company_id;
        $list_staffs = User::whereHas('companies', function ($query) use ($company_id) {
            $query->where('company_id', $company_id);
        })
            ->where('id', '!=', Auth::user()->id)
            ->get();

        if ($list_staffs->isEmpty()) {
            return null;
        }

        $list_staff_mapped = $list_staffs
            ->map(function ($staff) {
                return (object) [
                    'id' => $staff->app_id,
                    'name' => $staff->name,
                    'email' => $staff->email,
                    'gender' => $staff->gender,
                    'birthdate' => $staff->birthdate?->format('d/m/Y'),
                ];
            })
            ->all();

        return $list_staff_mapped;
    }
}
