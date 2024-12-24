<?php

namespace App\Services;

use App\Models\CompanyScheduledTest;
use App\Models\ScheduledTest;
use App\Models\ScheduledTestUser;
use COM;
use Illuminate\Support\Facades\Auth;

class DigitalPsychotestService
{
    private $userService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userService = new UserPermissionsService();
    }

    public function getScheduledTestObject($scheduled_test_id, $scheduled_test, $is_favorite)
    {
        return (object) [
            'id' => $scheduled_test_id,
            'scheduled_parent_test_id' => $scheduled_test->app_id,
            'name' => $scheduled_test->tests->pluck('name')->first(),
            'thumbnail' => $scheduled_test->tests->pluck('thumbnail')->first(),
            'description' => $scheduled_test->tests->pluck('description')->first(),
            'start_time' => $scheduled_test->start_date,
            'end_time' => $scheduled_test->end_date,
            'shift' => $scheduled_test->shift,
            'price' => $scheduled_test->basic_price,
            'price_category' => $scheduled_test->pricing_category,
            'package_test_id' => $scheduled_test->package_test_id,
            'is_favorite' => $is_favorite,
        ];
    }

    public function getAllDigitalPsychotest($query_params = null)
    {
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2C) {
            $userId = Auth::user()->id;

            $digital_psychotest_query = ScheduledTestUser::with('scheduledTests.tests')
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereHas('scheduledTests.tests', function ($query) use ($query_params) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
                })
                ->where('user_id', $userId)
                ->orderBy('updated_at', 'desc')
                ->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())->transform(
                fn($item) => $this->getScheduledTestObject($item->app_id, $item->scheduledTests, $item->is_favorite)
            );

            $list_of_digital_psychotest = (object) [
                'tests' => $digital_psychotest,
                'item_per_page' => $digital_psychotest_query->perPage(),
                'current_page' => $digital_psychotest_query->currentPage(),
                'last_page' => $digital_psychotest_query->lastPage(),
                'total_tests' => $digital_psychotest_query->total(),
                'previous_page_url' => $digital_psychotest_query->previousPageUrl(),
                'next_page_url' => $digital_psychotest_query->nextPageUrl(),
            ];

            return $list_of_digital_psychotest;
        } else {
            $companyId = Auth::user()->companies->id;

            $digital_psychotest_query = CompanyScheduledTest::with('scheduledTests.tests')
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereHas('scheduledTests.tests', function ($query) use ($query_params) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
                })
                ->where('company_id', $companyId)
                ->orderBy('updated_at', 'desc')
                ->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())->transform(
                fn($item) => $this->getScheduledTestObject($item->app_id, $item->scheduledTests, $item->is_favorite)
            );

            $list_of_digital_psychotest = (object) [
                'tests' => $digital_psychotest,
                'item_per_page' => $digital_psychotest_query->perPage(),
                'current_page' => $digital_psychotest_query->currentPage(),
                'last_page' => $digital_psychotest_query->lastPage(),
                'total_tests' => $digital_psychotest_query->total(),
                'previous_page_url' => $digital_psychotest_query->previousPageUrl(),
                'next_page_url' => $digital_psychotest_query->nextPageUrl(),
            ];

            return $list_of_digital_psychotest;
        }
    }

    public function reOrderSubtest($scheduled_test_query)
    {
        $subtestOrder = [];
        if (str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Intelligence (IQ)')) {
            $subtestOrder = [
                'Reading Comprehension',
                'Working Memory',
                'Quantitative',
                'Induction',
                'Visualization',
                'Perceptual Speed',
            ];
        }

        if (str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Minat')) {
            $subtestOrder = [
                'Ipsative-Activity preferences',
                'Ipsative-Occupation preferences',
                'Normative-Activity Preferences & Perceived Competence',
                'Normative-Occupation Preferences',
            ];
        }

        $orderMap = array_flip($subtestOrder);

        return $scheduled_test_query->tests
            ->flatMap(function ($test) {
                return $test->subtests;
            })
            ->transform(
                fn($subtest) => (object) [
                    'id' => $subtest->app_id,
                    'name' => $subtest->title,
                ]
            )
            ->sortBy(function ($subtest) use ($orderMap) {
                return $orderMap[$subtest->name] ?? PHP_INT_MAX;
            })
            ->values()
            ->all();
    }

    public function getFavoriteTestStatus($user_id, $company_id, $scheduled_test_query)
    {
        if ($company_id === null) {
            return $scheduled_test_query->users->firstWhere('id', $user_id) === null
                ? false
                : $scheduled_test_query->users->firstWhere('id', $user_id)->pivot->is_favorite;
        }

        if ($company_id !== null) {
            return $scheduled_test_query->companies->firstWhere('id', $company_id) === null
                ? false
                : $scheduled_test_query->companies->firstWhere('id', $company_id)->pivot->is_favorite;
        }
    }

    public function getTestDetailById($id)
    {
        $user = Auth::user()->id;
        $company_id = Auth::user()->company_id;

        $scheduled_test_query = ScheduledTest::with(['tests.subtests', 'users', 'companies'])
            ->where('app_id', $id)
            ->first();

        $scheduled_test = (object) [
            'id' => $scheduled_test_query->app_id,
            'code' => $scheduled_test_query->code,
            'name' => $scheduled_test_query->tests->pluck('name')->first(),
            'thumbnail' => $scheduled_test_query->tests->pluck('thumbnail')->first(),
            'description' => $scheduled_test_query->tests->pluck('description')->first(),
            'start_time' => $scheduled_test_query->start_date,
            'end_time' => $scheduled_test_query->end_date,
            'shift' => $scheduled_test_query->shift,
            'price' => $scheduled_test_query->basic_price,
            'duration' => $scheduled_test_query->tests->pluck('duration')->first(),
            'price_category' => $scheduled_test_query->pricing_category,
            'subtests' => $this->reOrderSubtest($scheduled_test_query),
            'is_favorite' => $this->getFavoriteTestStatus($user, $company_id, $scheduled_test_query),
        ];

        return $scheduled_test;
    }

    public function setFavoriteTest($scheduled_test_id)
    {
        $user_query = Auth::user();

        if ($user_query->companies !== null) {
            $company_scheduled_test = CompanyScheduledTest::query()
                ->where('company_id', $user_query->companies->id)
                ->where('app_id', $scheduled_test_id)
                ->first();

            $company_scheduled_test->update(['is_favorite' => !$company_scheduled_test->is_favorite]);
            if ($company_scheduled_test->is_favorite) {
                return true;
            }
            return false;
        }

        if ($user_query->companies === null) {
            $scheduled_test_user = ScheduledTestUser::query()
                ->where('user_id', $user_query->id)
                ->where('app_id', $scheduled_test_id)
                ->first();

            $scheduled_test_user->update(['is_favorite' => !$scheduled_test_user->is_favorite]);
            if ($scheduled_test_user->is_favorite) {
                return true;
            }
            return false;
        }
    }
}
