<?php

namespace App\Services;

use App\DTO\Tests\CreateFeedback;
use App\Models\PurchasedTestUser;
use App\Models\TestFeedback as ModelsTestFeedback;
use Illuminate\Support\Facades\Auth;

class TestFeedbackService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function create(string $purchased_test_id, CreateFeedback $feedback)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchased_test_id)->first();

        $feedback = ModelsTestFeedback::query()->create([
            'test_instruction_rating' => $feedback->test_instruction_rating,
            'is_have_technical_problems' => $feedback->is_have_technical_problems,
            'technical_problems' => $feedback->technical_problems,
            'addition_technical_problems' => $feedback->addition_technical_problems,
            'created_by' => Auth::user()->name,
        ]);

        $feedback->purchasedTestUser()->associate($purchased_test->id);
        $feedback->save();

        return $feedback;
    }

    public function get(string $purchased_test_id)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchased_test_id)->first();

        $feedback = ModelsTestFeedback::query()
            ->where('purchased_test_user_id', $purchased_test->id)
            ->first();

        return (object) [
            'id' => $feedback->app_id,
            'test_instruction_rating' => $feedback->test_instruction_rating,
            'is_have_technical_problems' => $feedback->is_have_technical_problems,
            'technical_problems' => $feedback->technical_problems,
            'addition_technical_problems' => $feedback->addition_technical_problems,
        ];
    }
}
