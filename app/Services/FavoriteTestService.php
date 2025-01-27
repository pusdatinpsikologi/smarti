<?php

namespace App\Services;

use App\Models\ScheduledTest;
use Illuminate\Support\Facades\Auth;

class FavoriteTestService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function getAllFavoriteTest()
    {
        $userId = Auth::user()->id;

        $scheduled_test = ScheduledTest::with(['users', 'testPackages.users', 'tests'])
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('is_favorite', true);
            })
            ->orWhereHas('testPackages.users', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('is_favorite', true);
            })
            ->orderBy('updated_at', 'desc')
            ->get();


        if ($scheduled_test->isNotEmpty()) {
            $list_scheduled_test = [];

            foreach ($scheduled_test->all() as $item) {
                $test_package_parent = $item->testPackages;
                if ($test_package_parent->isNotEmpty()) {
                    $test_package =  $item->testPackages->first()->users->filter(function ($user) use ($userId) {
                        return $user->id == $userId;
                    })->values()->first();


                    if (!isset($list_scheduled_test[$test_package_parent->first()->id])) {
                        $list_scheduled_test[$test_package_parent->first()->id] = (object)[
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
                    $list_scheduled_test[$test_package_parent->first()->id]->list_scheduled_test[] = (object) [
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

                    $list_scheduled_test[] = (object) [
                        'id' => $user_scheduled_test->pivot->app_id,
                        'scheduled_test_parent_id' => $item->app_id,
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

            $list_scheduled_test = array_values($list_scheduled_test);
            return $list_scheduled_test;
        } else {
            return [];
        }
    }
}
