<?php

namespace App\Services;

use App\Models\CompanyPurchasedTest;
use App\Models\CompanyScheduledTest;
use App\Models\Invoice;
use App\Models\ParticipantPurchasedTest;
use App\Models\Project;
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
    public function __construct()
    {
    }

    public function getAmountOfUsers()
    {
        $B2B_user = User::query()->whereNot('company_id', null)->count();
        $B2C_user = User::query()->where('company_id', null)->count();

        if ($B2B_user > 0 && $B2C_user > 0) {
            return (object) ['B2B' => $B2B_user, 'B2C' => $B2C_user];
        }

        return null;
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
                'test_package_id' => $latest_project->scheduledTests->pluck('test_package_id')->first(),
            ];
        }

        return null;
    }

    public function getPaymentTransaction()
    {
        $paid_bills = TestPayment::whereHas('invoice', function ($query) {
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
        $companyId = Auth::user()->companies->id;
        $voucher_query = CompanyPurchasedTest::with(['purchasedTest.vouchers', 'purchasedTest.users'])
            ->where('company_id', $companyId)
            ->latest()
            ->first();

        if ($voucher_query !== null) {
            return (object) [
                'total_voucher' => $voucher_query->purchasedTest->vouchers->pluck('quantity')->first(),
                'total_participant' =>
                    $voucher_query->purchasedTest->users->count() +
                    $voucher_query->purchasedTest->participantTests->count(),
                'test_name' => $voucher_query->purchasedTest->name,
                'test_code' => $voucher_query->purchasedTest->code,
                'company_name' => $voucher_query->purchasedTest->companies->pluck('name')->first(),
            ];
        }

        return null;
    }

    public function getLatestTest()
    {
        $participant = Auth::user();

        $latest_test = PurchasedTestUser::with('purchasedTest')
            ->whereNot('status', 'done')
            ->where('user_id', $participant->id)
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
        $companyId = Auth::user()->companies->id;
        $digital_psychotest_query = CompanyScheduledTest::with('scheduledTests.tests')
            ->where('company_id', $companyId)
            ->latest()
            ->first();

        if ($digital_psychotest_query != null) {
            return (object) [
                'id' => $digital_psychotest_query->app_id,
                'thumbnail' => $digital_psychotest_query->scheduledTests->tests->pluck('thumbnail')->first(),
                'name' => $digital_psychotest_query->scheduledTests->tests->pluck('name')->first(),
                'description' => $digital_psychotest_query->scheduledTests->tests->pluck('description')->first(),
                'start_time' => $digital_psychotest_query->scheduledTests->start_date,
                'end_time' => $digital_psychotest_query->scheduledTests->end_date,
            ];
        }

        return null;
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
        $favorite_test_query = ScheduledTest::with(['users', 'companies', 'tests'])
            ->whereHas('users', function ($query) {
                $query->where('is_favorite', true);
            })
            ->orWhereHas('companies', function ($query) {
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
