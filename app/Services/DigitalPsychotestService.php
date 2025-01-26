<?php

namespace App\Services;

use App\Models\CompanyScheduledTest;
use App\Models\CompanyTestPackage;
use App\Models\PackageTestUser;
use App\Models\ScheduledTest;
use App\Models\ScheduledTestUser;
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
        $scheduled_test_mapped = (object) [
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
            'is_favorite' => $is_favorite,
            'is_package' => false,
        ];

        return $scheduled_test_mapped;
    }

    public function getAllDigitalPsychotest($query_params = null)
    {
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2C) {
            $userId = Auth::user()->id;

            $test = ScheduledTest::with('users')
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereLike('name', '%' . $query_params . '%');
                })
                ->whereHas('users', function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->orderBy('updated_at', 'desc')
                ->get();

            dd($test);

            $scheduled_test_non_package = ScheduledTestUser::with('scheduledTests.tests')
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereHas('scheduledTests.tests', function ($query) use ($query_params) {
                        $query->whereLike('name', '%' . $query_params . '%');
                    });
                })
                ->where('user_id', $userId)
                ->whereHas('scheduledTests', function ($item) {
                    $item->where('package_test_id', null);
                })
                ->orderBy('updated_at', 'desc')
                ->get();

            $scheduled_test_package = PackageTestUser::with('testPackages.scheduledTests.tests')
                ->where('user_id', $userId)
                ->orderBy('updated_at', 'desc')
                ->get();

            $scheduled_test_package_mapped = $scheduled_test_package
                ->map(function ($item) {
                    return (object) [
                        'id' => $item->app_id,
                        'scheduled_parent_test_id' => $item->app_id,
                        'name' => $item->testPackages->name,
                        'thumbnail' => $item->testPackages->thumbnail,
                        'description' => $item->testPackages->description,
                        'is_favorite' => $item->is_favorite,
                        'list_scheduled_test' => $item->testPackages->scheduledTests
                            ->map(function ($item) {
                                return (object) [
                                    'id' => $item->app_id,
                                    'name' => $item->tests->pluck('name')->first(),
                                    'description' => $item->tests->pluck('description')->first(),
                                    'start_date' => $item->start_date,
                                    'end_date' => $item->end_date,
                                    'duration' => $item->duration,
                                ];
                            })
                            ->all(),
                        'total_duration' => $item->testPackages->scheduledTests->sum('duration'),
                        'is_package' => true,
                        'total_scheduled_test' => $item->testPackages->scheduledTests->count(),
                        'price' => $item->testPackages->price,
                        'price_category' => $item->testPackages->scheduledTests->pluck('pricing_category')->first(),
                    ];
                })
                ->all();

            $scheduled_test_non_package_mapped = $scheduled_test_non_package
                ->transform(
                    fn($item) => $this->getScheduledTestObject($item->app_id, $item->scheduledTests, $item->is_favorite)
                )
                ->all();

            $list_of_digital_psychotest = [];

            if (!empty($scheduled_test_package_mapped)) {
                $list_of_digital_psychotest = array_merge(
                    $scheduled_test_non_package_mapped,
                    $scheduled_test_package_mapped
                );
            } else {
                $list_of_digital_psychotest = $scheduled_test_non_package_mapped;
            }

            return $list_of_digital_psychotest;
        } else {
            $companyId = Auth::user()->companies->id;

            $test = ScheduledTest::with(['companies', 'users', 'testPackages.companies', 'tests'])
                ->when($query_params, function ($query) use ($query_params) {
                    $query->whereLike('name', '%' . $query_params . '%');
                })
                ->whereHas('companies', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                ->orWhereHas('testPackages.companies', function ($query) use ($companyId) {
                    $query->where('company_id', $companyId);
                })
                ->orderBy('updated_at', 'desc')
                ->get();


            if ($test->isNotEmpty()) {
                $list_scheduled_test = [];

                foreach ($test->all() as $item) {
                    $test_package_parent = $item->testPackages;

                    if ($test_package_parent->isNotEmpty()) {
                        $test_package_pivot =  $item->testPackages->first()->companies->pluck('pivot')->first();

                        if (!isset($list_scheduled_test[$test_package_parent->first()->id])) {
                            $list_scheduled_test[$test_package_parent->first()->id] = (object)[
                                'id' => $test_package_pivot->app_id,
                                'name' => $test_package_parent->pluck('name')->first(),
                                'thumbnail' => $test_package_parent->pluck('thumbnail')->first(),
                                'description' => $test_package_parent->pluck('description')->first(),
                                'is_favorite' => $test_package_pivot->is_favorite,
                                'is_package' => true,
                                'price' => $test_package_parent->pluck('price')->first(),
                                'price_category' => $item->pricing_category,
                            ];
                        }
                        $list_scheduled_test[$test_package_parent->first()->id]->list_scheduled_test[] = (object) [
                            'id' => $item->app_id,
                            'name' => $item->tests->pluck('name')->first(),
                            'description' => $item->tests->pluck('description')->first(),
                            'start_date' => $item->start_date,
                            'end_date' => $item->end_date,
                            'duration' => $item->duration,
                        ];
                    } else {
                        $company_scheduled_test_pivot = $item->companies->pluck('pivot')->first();
                        $list_scheduled_test[] = (object) [
                            'id' => $company_scheduled_test_pivot->app_id,
                            'scheduled_parent_test_id' => $item->app_id,
                            'name' => $item->tests->pluck('name')->first(),
                            'thumbnail' => $item->tests->pluck('thumbnail')->first(),
                            'description' => $item->tests->pluck('description')->first(),
                            'is_favorite' => $company_scheduled_test_pivot->is_favorite,
                            'start_time' => $item->start_date,
                            'end_time' => $item->end_date,
                            'shift' => $item->shift,
                            'price' => $item->basic_price,
                            'price_category' => $item->pricing_category,
                            'is_package' => false
                        ];
                    }
                }

                $list_scheduled_test = array_values($list_scheduled_test);
                return $list_scheduled_test;
            } else {
                return [];
            }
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

    public function getTestPackageDetailById($id)
    {
        $company_id = Auth::user()->company_id;
        $user_id = Auth::user()->id;

        $roleNameIsB2B = $this->userService->checkUserRole('B2B Admin');
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        $test_package_query = [];

        if ($roleNameIsB2B) {
            $test_package_query = CompanyTestPackage::with([
                'testPackages.scheduledTests.tests.subtests',
                'testPackages.scheduledTests.tests.testCategories',
            ])
                ->whereCuid($id)
                ->where('company_id', $company_id)
                ->first();
        }

        if ($roleNameIsB2C) {
            $test_package_query = PackageTestUser::with([
                'testPackages.scheduledTests.tests.subtests',
                'testPackages.scheduledTests.tests.testCategories',
            ])
                ->whereCuid($id)
                ->where('user_id', $user_id)
                ->first();
        }

        $test_package = (object) [
            'parent_test_package_id' => $test_package_query->testPackages->app_id,
            'test_package_id' => $test_package_query->app_id,
            'thumbnail' => $test_package_query->testPackages->thumbnail,
            'name' => $test_package_query->testPackages->name,
            'description' => $test_package_query->testPackages->description,
            'price' => $test_package_query->testPackages->price,
            'list_scheduled_test' => $test_package_query->testPackages->scheduledTests
                ->map(function ($scheduled_test) {
                    return (object) [
                        'id' => $scheduled_test->app_id,
                        'code' => $scheduled_test->code,
                        'name' => $scheduled_test->tests->pluck('name')->first(),
                        'thumbnail' => $scheduled_test->tests->pluck('thumbnail')->first(),
                        'description' => $scheduled_test->tests->pluck('description')->first(),
                        'start_time' => $scheduled_test->start_date,
                        'end_time' => $scheduled_test->end_date,
                        'shift' => $scheduled_test->shift,
                        'price' => $scheduled_test->basic_price,
                        'duration' => $scheduled_test->duration,
                        'price_category' => $scheduled_test->pricing_category,
                        'subtests' => $this->reOrderSubtest($scheduled_test),
                    ];
                })
                ->all(),
            'total_duration' => $test_package_query->testPackages->scheduledTests->sum('duration'),
        ];

        return $test_package;
    }

    public function setFavoriteTest($scheduled_test_id)
    {
        $user_query = Auth::user();

        $roleNameIsB2B = $this->userService->checkUserRole('B2B Admin');
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2B) {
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

        if ($roleNameIsB2C) {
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

    public function setFavoriteTestPackage($package_test_id)
    {
        $user_query = Auth::user();

        $roleNameIsB2B = $this->userService->checkUserRole('B2B Admin');
        $roleNameIsB2C = $this->userService->checkUserRole('B2C');

        if ($roleNameIsB2B) {
            $company_test_test = CompanyTestPackage::query()
                ->where('company_id', $user_query->companies->id)
                ->where('app_id', $package_test_id)
                ->first();

            $company_test_test->update(['is_favorite' => !$company_test_test->is_favorite]);
            if ($company_test_test->is_favorite) {
                return true;
            }
            return false;
        }

        if ($roleNameIsB2C) {
            $package_test_user = PackageTestUser::query()
                ->where('user_id', $user_query->id)
                ->where('app_id', $package_test_id)
                ->first();

            $package_test_user->update(['is_favorite' => !$package_test_user->is_favorite]);
            if ($package_test_user->is_favorite) {
                return true;
            }
            return false;
        }
    }
}
