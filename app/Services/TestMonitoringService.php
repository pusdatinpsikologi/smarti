<?php

namespace App\Services;

use App\Models\PurchasedTest;
use Illuminate\Support\Facades\Auth;

class TestMonitoringService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getPurchasedTestAllParticipant($participant = null)
    {
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests'])
            ->when($participant, function ($query) use ($participant) {
                $query
                    ->whereHas('companies', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    })
                    ->orWhereHas('users', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    })
                    ->orWhereHas('participantTests', function ($query) use ($participant) {
                        $query->where('name', $participant);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $purchased_test_metadata = collect($purchased_test_query->items())
            ->transform(
                fn($purchase_test) => (object) [
                    'id' => $purchase_test->app_id,
                    'name' => $purchase_test->name,
                    'code' => $purchase_test->code,
                    'thumbnail' => $purchase_test->thumbnail,
                    'company_name' => $purchase_test->companies->first()->name ?? '',
                    'description' => $purchase_test->description,
                    'start_date' => $purchase_test->start_date,
                    'end_date' => $purchase_test->end_date,
                    'total_participants' => $purchase_test->users->count() + $purchase_test->participantTests->count(),
                ]
            )
            ->all();

        return $purchased_test_metadata;
    }

    public function getPurchasedTestByCompanyId()
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with(['companies', 'users', 'participantTests'])
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->paginate(20);

        $purchased_test_metadata = collect($purchased_test_query->items())
            ->transform(
                fn($purchase_test) => (object) [
                    'id' => $purchase_test->app_id,
                    'name' => $purchase_test->name,
                    'code' => $purchase_test->code,
                    'thumbnail' => $purchase_test->thumbnail,
                    'company_name' => $purchase_test->companies->first()->name,
                    'description' => $purchase_test->description,
                    'start_date' => $purchase_test->start_date,
                    'end_date' => $purchase_test->end_date,
                    'total_participants' => $purchase_test->users->count() + $purchase_test->participantTests->count(),
                ]
            )
            ->all();

        return $purchased_test_metadata;
    }

    public function getPurchasedTestById($id)
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with('companies')
            ->whereHas('companies', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->where('app_id', $id)
            ->first();

        $purchased_test = (object) [
            'id' => $purchased_test_query->id,
            'name' => $purchased_test_query->name,
            'code' => $purchased_test_query->code,
            'company_name' => $purchased_test_query->companies->first()->name,
            'start_date' => $purchased_test_query->start_date,
            'end_date' => $purchased_test_query->end_date,
            'shift' => $purchased_test_query->shift,
        ];

        return $purchased_test;
    }
}
