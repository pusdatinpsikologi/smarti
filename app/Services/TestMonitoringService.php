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

    public function getPurchasedTestByCompanyId()
    {
        $company_id = Auth::user()->company_id;
        $purchased_test_query = PurchasedTest::with('companies')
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
                ]
            )
            ->all();

        return $purchased_test_metadata;
    }
}
