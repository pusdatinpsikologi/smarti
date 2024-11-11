<?php

namespace App\Services;

use App\Models\Company;
use App\Models\ScheduledTest;
use App\Models\User;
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

    public function getScheduledTestObject($scheduled_test)
    {
        return (object) [
            'id' => $scheduled_test->app_id,
            'name' => $scheduled_test->tests->pluck('name')->first(),
            'thumbnail' => $scheduled_test->tests->pluck('thumbnail')->first(),
            'description' => $scheduled_test->tests->pluck('description')->first(),
            'start_time' => $scheduled_test->start_date,
            'end_time' => $scheduled_test->end_date,
            'shift' => $scheduled_test->shift,
            'price' => $scheduled_test->basic_price,
            'price_category' => $scheduled_test->pricing_category,
            'package_test_id' => $scheduled_test->package_test_id,
        ];
    }

    public function getAllDigitalPsychotest()
    {
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2C) {
            $userId = Auth::user()->app_id;

            $digital_psychotest_query = User::with('scheduledTests.tests')->where('app_id', $userId)->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())
                ->flatMap(
                    fn($company) => $company->scheduledTests
                        ->map(function ($scheduled_test) {
                            return $this->getScheduledTestObject($scheduled_test);
                        })
                        ->all()
                )
                ->all();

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
            $companyId = Auth::user()->companies->app_id;

            $digital_psychotest_query = Company::with('scheduledTests.tests')
                ->where('app_id', $companyId)
                ->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())
                ->flatMap(
                    fn($company) => $company->scheduledTests
                        ->map(function ($scheduled_test) {
                            return $this->getScheduledTestObject($scheduled_test);
                        })
                        ->all()
                )
                ->all();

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

    public function getTestDetailById($id)
    {
        $scheduled_test_query = ScheduledTest::with('tests.subtests')->where('app_id', $id)->first();
        $scheduled_test = (object) [
            'id' => $scheduled_test_query->app_id,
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
        ];

        return $scheduled_test;
    }
}
