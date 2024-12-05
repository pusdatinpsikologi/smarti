<?php

namespace App\Services;

use App\Models\CompanyScheduledTest;
use App\Models\ScheduledTestUser;
use Illuminate\Support\Facades\Auth;

class FavoriteTestService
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

    public function getAllFavoriteTest($query_params = null)
    {
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2C) {
            $userId = Auth::user()->id;

            $digital_psychotest_query = ScheduledTestUser::with(['scheduledTests.tests'])
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereHas('scheduledTests.tests', function ($query) use ($query_params) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
                })
                ->where('user_id', $userId)
                ->where('is_favorite', true)
                ->orderBy('updated_at', 'desc')
                ->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())
                ->transform(
                    fn($item) => $this->getScheduledTestObject($item->app_id, $item->scheduledTests, $item->is_favorite)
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
            $companyId = Auth::user()->companies->id;

            $digital_psychotest_query = CompanyScheduledTest::with('scheduledTests.tests')
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereHas('scheduledTests.tests', function ($query) use ($query_params) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
                })
                ->where('company_id', $companyId)
                ->where('is_favorite', true)
                ->orderBy('updated_at', 'desc')
                ->paginate(20);

            $digital_psychotest = collect($digital_psychotest_query->items())
                ->transform(
                    fn($item) => $this->getScheduledTestObject($item->app_id, $item->scheduledTests, $item->is_favorite)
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
}
