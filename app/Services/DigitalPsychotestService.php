<?php

namespace App\Services;

use App\Models\PackageTestUser;
use App\Models\ScheduledTest;
use App\Models\ScheduledTestUser;
use DateTime;
use DateTimeZone;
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

    public function getAllDigitalPsychotest()
    {

        $userId = Auth::user()->id;

        $scheduled_test = ScheduledTest::with(['users', 'testPackages.users', 'tests'])
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('start_date', '>=', new DateTime('now', new DateTimeZone('Asia/Jakarta')))
            ->orderBy('updated_at', 'desc')
            ->get();


        if ($scheduled_test->isNotEmpty()) {
            $list_scheduled_test = [];

            foreach ($scheduled_test->all() as $item) {
                $test_package_parent = $item->testPackages;

                if ($test_package_parent->isNotEmpty() && $test_package_parent->first()->status === 'active') {
                    $test_package =  $item->testPackages->first()->users->filter(function ($user) use ($userId) {
                        return $user->id == $userId;
                    })->values()->first();

                    if (!isset($list_scheduled_test[$test_package_parent->first()->app_id])) {
                        $list_scheduled_test[$test_package_parent->first()->app_id] = (object)[
                            'id' => $test_package->pivot->app_id,
                            'name' => $test_package_parent->pluck('name')->first(),
                            'thumbnail' => $test_package_parent->pluck('thumbnail')->first(),
                            'description' => $test_package_parent->pluck('description')->first(),
                            'is_favorite' => $test_package->pivot->is_favorite,
                            'is_package' => true,
                            'price' => $test_package_parent->pluck('price')->first(),
                            'price_category' => $item->pricing_category,
                        ];
                    }
                    $list_scheduled_test[$test_package_parent->first()->app_id]->list_scheduled_test[] = (object) [
                        'id' => $item->app_id,
                        'name' => $item->tests->pluck('name')->first(),
                        'description' => $item->tests->pluck('description')->first(),
                        'start_date' => $item->start_date,
                        'end_date' => $item->end_date,
                        'duration' => $item->duration,
                    ];
                } else {
                    $user_scheduled_test = $item->users->filter(function ($user) use ($userId) {
                        return $user->id == $userId;
                    })->values()->first();


                    if ($item->tests->first()->status === 'active' || $item->tests->first()->status === 'activated') {
                        $list_scheduled_test[] = (object) [
                            'id' => $user_scheduled_test->pivot->app_id,
                            'scheduled_parent_test_id' => $item->app_id,
                            'name' => $item->tests->pluck('name')->first(),
                            'thumbnail' => $item->tests->pluck('thumbnail')->first(),
                            'description' => $item->tests->pluck('description')->first(),
                            'is_favorite' => $user_scheduled_test->pivot->is_favorite,
                            'start_time' => $item->start_date,
                            'end_time' => $item->end_date,
                            'shift' => $item->shift,
                            'price' => $item->basic_price,
                            'price_category' => $item->pricing_category,
                            'is_package' => false
                        ];
                    }
                }
            }


            $list_scheduled_test = array_values($list_scheduled_test);
            return $list_scheduled_test;
        } else {
            return [];
        }
    }

    public function reOrderSubtest($scheduled_test_query)
    {
        $subtestOrder = [];
        if (
            str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'IQ')
            || str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Intelligence')
            || str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Intelegensi')
        ) {
            $subtestOrder = [
                'Reading Comprehension',
                'Working Memory',
                'Quantitative',
                'Induction',
                'Visualization',
                'Perceptual Speed',
            ];
        }

        if (
            str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Minat')
            || str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Karir')
            || str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Bakat')
        ) {
            $subtestOrder = [
                'Ipsative-Activity preferences',
                'Ipsative-Occupation preferences',
                'Normative-Activity Preferences & Perceived Competence',
                'Normative-Occupation Preferences',
            ];
        }

        if (
            str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'Survei Kesehatan Mental BI')
            || str_contains($scheduled_test_query->tests->pluck('testCategories')->first()->name, 'SKM')
        ) {
            $subtestOrder = [
                'Kessler-10',
                'Resiliensi',
                'Kepuasan Hidup',
                'Positive Affect Negative Affect Scale (PANAS)',
                'Ranah Kepuasan Hidup (LSD)',
                'Depresi',
                'Skrining Psikotrauma Global',
                'Sikap Terhadap Bekerja di BI'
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

    public function getFavoriteTestStatus($user_id, $scheduled_test_query)
    {
        return $scheduled_test_query->users->firstWhere('id', $user_id) === null
            ? false
            : $scheduled_test_query->users->firstWhere('id', $user_id)->pivot->is_favorite;
    }

    public function getTestDetailById($id)
    {
        $user = Auth::user()->id;
        $scheduled_test_query = ScheduledTest::with(['tests.subtests', 'users'])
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
            'duration' => $scheduled_test_query->duration,
            'price_category' => $scheduled_test_query->pricing_category,
            'subtests' => $this->reOrderSubtest($scheduled_test_query),
            'is_favorite' => $this->getFavoriteTestStatus($user, $scheduled_test_query),
        ];

        return $scheduled_test;
    }

    public function getTestPackageDetailById($id)
    {
        $user_id = Auth::user()->id;

        $test_package_query = PackageTestUser::with([
            'testPackages.scheduledTests.tests.subtests',
            'testPackages.scheduledTests.tests.testCategories',
        ])
            ->whereCuid($id)
            ->where('user_id', $user_id)
            ->first();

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

    public function setFavoriteTestPackage($package_test_id)
    {
        $user_query = Auth::user();

        $package_test_user = PackageTestUser::with('testPackages.scheduledTests.users')
            ->where('user_id', $user_query->id)
            ->where('app_id', $package_test_id)
            ->first();

        $package_test_user->update(['is_favorite' => !$package_test_user->is_favorite]);

        foreach ($package_test_user->testPackages->scheduledTests as $scheduled_test) {
            $filtered_user = $scheduled_test->users->filter(function ($user) use ($user_query) {
                return $user->id == $user_query->id;
            })->values()->first();

            if ($package_test_user->is_favorite) {
                $filtered_user->pivot->is_favorite = true;
                $filtered_user->pivot->save();
            } else {
                $filtered_user->pivot->is_favorite = false;
                $filtered_user->pivot->save();
            }
        }

        if ($package_test_user->is_favorite) {
            return true;
        }
        return false;
    }
}
