<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class IntelligenceTestService
{
    protected $myTestServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
    }

    public function calculateAllSubtestScore()
    {
        $subtestScoreRaw = Session::get('subtestScore');
        $subtestScoreCollection = collect($subtestScoreRaw)->map(function ($subtest) {
            return (object) [
                'score' => $subtest->score,
            ];
        });

        $sumSubtestScore = $subtestScoreCollection->sum('score');
        $result = $sumSubtestScore / 6;

        return $result;
    }
}
