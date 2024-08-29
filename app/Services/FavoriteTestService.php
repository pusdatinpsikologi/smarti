<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class FavoriteTestService
{
    public function setFavoriteTest(string $id)
    {
        if (!Session::has('available-test') || !Session::has('my-test')) {
            return;
        }

        // Ambil data dari sesi jika ada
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

            $updatedAvailableTests = $availableTests->map(function ($test) use (
                $testInAvailable
            ) {
                return $test->id === $testInAvailable->id
                    ? $testInAvailable
                    : $test;
            });
            $updatedMyTests = $myTests->map(function ($test) use (
                $testInMyTest
            ) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });

            Session::put('my-test', $updatedMyTests->toArray());
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInAvailable) {
            $testInAvailable->is_favorite = !$testInAvailable->is_favorite;
            $updatedAvailableTests = $availableTests->map(function ($test) use (
                $testInAvailable
            ) {
                return $test->id === $testInAvailable->id
                    ? $testInAvailable
                    : $test;
            });
            Session::put('available-test', $updatedAvailableTests->toArray());
        } elseif ($testInMyTest) {
            $testInMyTest->is_favorite = !$testInMyTest->is_favorite;
            $updatedMyTests = $myTests->map(function ($test) use (
                $testInMyTest
            ) {
                return $test->id === $testInMyTest->id ? $testInMyTest : $test;
            });
            Session::put('my-test', $updatedMyTests->toArray());
        }
    }

    public function getFavoriteTest()
    {
        if (!Session::has('available-test') || !Session::has('my-test')) {
            return;
        }

        $allFavouritesData = array_merge(
            Session::get('my-test'),
            Session::get('available-test')
        );

        $testCollection = collect($allFavouritesData);

        // Filter untuk mengelompokkan berdasarkan ID dan menghapus duplikat
        $filteredTests = $testCollection->groupBy('id')->map(function ($tests) {
            // Prioritaskan yang tidak memiliki properti 'price'
            return $tests->first(function ($test) {
                return !isset($test->price);
            }) ?? $tests->first(); // Jika semua punya 'price', ambil yang pertama
        });

        $favoriteTest = $filteredTests->filter(function ($test) {
            return $test->is_favorite;
        });
        Session::put('favorite-test', $favoriteTest->all());

        return $favoriteTest->all();
    }
}
