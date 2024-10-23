<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class FavoriteTestService
{
    public function setFavoriteTest(string $id)
    {
        $availableTests = collect(Session::get('available-test'));
        $myTests = collect(Session::get('my-test'));

        $testInAvailable = $availableTests->first(function ($test) use ($id) {
            return $test->id === $id;
        });

        $testInMyTest = $myTests->first(function ($test) use ($id) {
            return $test->id === $id;
        });

        if ($testInAvailable && $testInMyTest) {
            $testInAvailable->is_favorite = !$testInAvailable->is_favorite;
            $testInMyTest->is_favorite = !$testInMyTest->is_favorite;

            $updatedAvailableTests = $availableTests->map(function ($test) use ($testInAvailable) {
                return $test->id === $testInAvailable->id ? $testInAvailable : $test;
            });
            $updatedMyTests = $myTests->map(function ($test) use ($testInMyTest) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });

            Session::put('my-test', $updatedMyTests->toArray());
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInAvailable) {
            $testInAvailable->is_favorite = !$testInAvailable->is_favorite;
            $updatedAvailableTests = $availableTests->map(function ($test) use ($testInAvailable) {
                return $test->id === $testInAvailable->id ? $testInAvailable : $test;
            });
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInMyTest) {
            $testInMyTest->is_favorite = !$testInMyTest->is_favorite;
            $updatedMyTests = $myTests->map(function ($test) use ($testInMyTest) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });
            Session::put('my-test', $updatedMyTests->toArray());
        }
    }

    public function getFavoriteTest()
    {
        $availableTests = collect(Session::get('available-test'));
        $myTests = collect(Session::get('my-test'));

        $allFavouritesData = array_merge($availableTests->all(), $myTests->all());

        $testCollection = collect($allFavouritesData);

        $filteredTests = $testCollection->groupBy('id')->map(function ($tests) {
            return $tests->first(function ($test) {
                return !isset($test->price);
            }) ?? $tests->first();
        });

        $favoriteTest = $filteredTests->filter(function ($test) {
            return $test->is_favorite;
        });
        Session::put('favorite-test', $favoriteTest->all());

        return $favoriteTest->all();
    }
}
