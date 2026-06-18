<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\ParticipantPurchasedTest;
use App\Models\Project;
use App\Models\PurchasedTest;
use App\Models\PurchasedTestUser;
use App\Models\ScheduledTest;
use App\Models\Test;
use App\Models\TestFeedback;
use App\Models\TestPayment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Dashboard
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAmountOfUsers()
    {
        $B2B_user = User::query()->whereNot('company_id', null)->count();
        $B2C_user = User::query()->where('company_id', null)->count();

        if ($B2B_user > 0 && $B2C_user > 0) {
            return (object) ['B2B' => $B2B_user, 'B2C' => $B2C_user];
        } else {
            return (object) ['B2B' => null, 'B2C' => null];
        }
    }

    public function getTotalProjects()
    {
        $total_projects = Project::query()->count();
        if ($total_projects > 0) {
            return $total_projects;
        }
        return 0;
    }

    public function getTotalTests()
    {
        $total_tests = Test::query()->count();

        if ($total_tests > 0) {
            return $total_tests;
        }

        return 0;
    }

    public function getLatestProject()
    {
        $latest_project = Project::query()->latest()->first();

        if ($latest_project != null) {
            return (object) [
                'id' => $latest_project->app_id,
                'thumbnail' => $latest_project->thumbnail,
                'name' => $latest_project->name,
                'code' => $latest_project->code,
                'company' => $latest_project->companies
                    ->transform(
                        fn($company) => (object) [
                            'id' => $company->app_id,
                            'name' => $company->name,
                        ]
                    )
                    ->all(),
                'target_type' => $latest_project->target_type,
            ];
        }

        return null;
    }

    public function getPaymentTransaction()
    {
        $paid_bills = TestPayment::whereHas('invoices', function ($query) {
            $query->where('status', 'paid');
        })->sum('amount');


        $unpaid_bills = Invoice::query()->where('status', 'provisioned')->sum('amount');

        return (object) [
            'paid_bills' => $paid_bills,
            'unpaid_bills' => $unpaid_bills,
            'total_bills' => $paid_bills + $unpaid_bills,
        ];
    }

    public function getLatestVoucher()
    {
        $companyId = Auth::user()?->companies?->id;
        $user_id = Auth::user()?->id;

        $purchased_test_in_company = PurchasedTest::with('users.companies')
            ->whereHas('users.companies', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })->latest('id')->first();

        $purchased_test = PurchasedTest::with(['vouchers', 'users.companies', 'participantTests'])
            ->whereHas('users.companies', function ($query) use ($companyId, $user_id) {
                $query->where('company_id', $companyId)->where('user_id', $user_id);
            })->latest('id')->first();


        if ($purchased_test === null || $purchased_test_in_company === null) {
            return null;
        }

        $existing_participant_at_company = $purchased_test_in_company->users->where('id', '!=', $user_id)->count();
        $invitation_participant_at_company = $purchased_test_in_company->participantTests->count();

        return (object) [
            'purchased_test_id' => $purchased_test->app_id,
            'total_voucher' => $purchased_test->vouchers->pluck('quantity')->first(),
            'total_participant' => $existing_participant_at_company + $invitation_participant_at_company,
            'test_name' => $purchased_test->name,
            'test_code' => $purchased_test->code,
            'company_name' => $purchased_test->users()->first()->companies->name,
        ];
    }

    public function getLatestTest()
    {
        $participant = Auth::user();

        $latest_test = PurchasedTestUser::with('purchasedTest')
            ->whereNot('status', 'done')
            ->where('user_id', $participant->id)
            ->whereNull('deleted_at')
            ->whereHas('purchasedTest')
            ->latest()
            ->first();

        if ($latest_test != null) {
            return (object) [
                'id' => $latest_test->app_id,
                'thumbnail' => $latest_test->purchasedTest->thumbnail,
                'name' => $latest_test->purchasedTest->name,
                'description' => $latest_test->purchasedTest->description,
                'start_time' => $latest_test->purchasedTest->start_date,
                'end_time' => $latest_test->purchasedTest->end_date,
            ];
        }

        return null;
    }

    public function getLatestDigitalPsychotest()
    {
        $companyId = Auth::user()?->companies?->id;
        $user_id = Auth::user()?->id;

        $digital_psychotest_query = PurchasedTest::with('users.companies')->whereHas('users.companies', function ($query) use ($companyId, $user_id) {
            $query->where('company_id', $companyId)->where('user_id', $user_id);
        })->latest('id')->first();

        if ($digital_psychotest_query === null) {
            return null;
        }

        return (object) [
            'id' => $digital_psychotest_query->app_id,
            'thumbnail' => $digital_psychotest_query->thumbnail,
            'name' => $digital_psychotest_query->name,
            'description' => $digital_psychotest_query->description,
            'start_time' => $digital_psychotest_query->start_date,
            'end_time' => $digital_psychotest_query->end_date,
        ];
    }

    public function getTotalClient()
    {
        $all_client = User::query()->count();
        if ($all_client > 0) {
            return $all_client;
        }
        return 0;
    }

    public function getFavoriteTest()
    {
        $favorite_test_query = ScheduledTest::with(['users', 'tests'])
            ->whereHas('users', function ($query) {
                $query->where('is_favorite', true);
            })
            ->get()
            ->all();

        if ($favorite_test_query !== null) {
            $favorite_test = array_map(function ($favorite_test) {
                return (object) [
                    'id' => $favorite_test->app_id,
                    'thumbnail' => $favorite_test->tests->first()->thumbnail,
                    'name' => $favorite_test->tests->first()->name,
                    'description' => $favorite_test->tests->first()->description,
                ];
            }, $favorite_test_query);

            return $favorite_test;
        }
    }

    public function getTotalRespondents()
    {
        $all_respondents = TestFeedback::query()->count();
        if ($all_respondents > 0) {
            return $all_respondents;
        }
        return 0;
    }

    public function getTotalParticipants()
    {
        $purchased_test_user_query = PurchasedTestUser::query()->count();
        $participant_purchased_test_query = ParticipantPurchasedTest::query()->count();

        $total_participants = $purchased_test_user_query + $participant_purchased_test_query;

        if ($total_participants > 0) {
            return $total_participants;
        }

        return 0;
    }

    public function countFeedbackName($feedback_list, $feedback_name)
    {
        $count = array_reduce(
            $feedback_list,
            function ($carry, $array) use ($feedback_name) {
                return $carry + count(array_filter($array, fn($value) => $value === $feedback_name));
            },
            0
        );

        if ($count > 0) {
            return $count;
        }

        return 0;
    }

    public function getFeedbackPercentage()
    {
        $feedback_list = TestFeedback::query()->pluck('technical_problems')->all();
        return [
            $this->countFeedbackName($feedback_list, 'Aplikasi Crash atau keluar tiba-tiba'),
            $this->countFeedbackName($feedback_list, 'Layar tidak responsif (tidak bisa di-klik atau scroll)'),
            $this->countFeedbackName($feedback_list, 'Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik'),
            $this->countFeedbackName($feedback_list, 'Soal atau gambar tidak muncul dengan sempurna'),
            $this->countFeedbackName($feedback_list, 'Kesulitan mengirim jawaban atau menyelesaikan tes'),
            $this->countFeedbackName($feedback_list, 'Koneksi terputus atau tidak stabil'),
            $this->countFeedbackName($feedback_list, 'Aplikasi lambat saat membuka soal'),
            $this->countFeedbackName($feedback_list, 'Tombol atau navigasi tidak berfungsi'),
        ];
    }
}
