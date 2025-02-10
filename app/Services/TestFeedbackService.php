<?php

namespace App\Services;

use App\DTO\Tests\CreateFeedback;
use App\Models\ParticipantPurchasedTest;
use App\Models\PurchasedTest;
use App\Models\PurchasedTestUser;
use App\Models\TestFeedback;
use Illuminate\Support\Facades\Auth;

class TestFeedbackService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function create(string $purchased_test_id, CreateFeedback $feedback)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchased_test_id)->first();

        $feedback = TestFeedback::query()->create([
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

        $purchased_test_query = PurchasedTest::with([
            'users' => function ($query) use ($purchased_test_id) {
                $query->where('purchased_test_users.app_id', $purchased_test_id);
            },
            'participantTests' => function ($query) use ($purchased_test_id) {
                $query->where('participant_purchased_tests.app_id', $purchased_test_id);
            },
        ])
            ->whereHas('users', function ($query) use ($purchased_test_id) {
                $query->where('purchased_test_users.app_id', $purchased_test_id);
            })
            ->orWhereHas('participantTests', function ($query) use ($purchased_test_id) {
                $query->where('participant_purchased_tests.app_id', $purchased_test_id);
            })
            ->first();

        $purchased_test = null;

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $purchased_test = $purchased_test_query->participantTests->first();
        }

        if ($purchased_test_query->users->isNotEmpty()) {
            $purchased_test = $purchased_test_query->users->first();
        }


        if ($purchased_test !== null) {
            return (object) [
                'id' => $purchased_test->pivot->testFeedback?->app_id,
                'test_instruction_rating' => $purchased_test->pivot->testFeedback?->test_instruction_rating,
                'is_have_technical_problems' => $purchased_test->pivot->testFeedback?->is_have_technical_problems,
                'technical_problems' => $purchased_test->pivot->testFeedback?->technical_problems,
                'addition_technical_problems' => $purchased_test->pivot->testFeedback?->addition_technical_problems,
            ];
        }

        return null;
    }

    public function createAsGuest(string $purchased_test_id, CreateFeedback $feedback)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchased_test_id)->first();

        $feedback = TestFeedback::query()->create([
            'test_instruction_rating' => $feedback->test_instruction_rating,
            'is_have_technical_problems' => $feedback->is_have_technical_problems,
            'technical_problems' => $feedback->technical_problems,
            'addition_technical_problems' => $feedback->addition_technical_problems,
            'created_by' => $purchased_test->participant->name,
        ]);

        $feedback->participantPurchasedTest()->associate($purchased_test->id);
        $feedback->save();

        return $feedback;
    }

    public function getAsGuest(string $purchased_test_id)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchased_test_id)->first();

        $feedback = TestFeedback::query()
            ->where('participant_purchased_tests_id', $purchased_test->id)
            ->first();

        if ($feedback !== null) {
            return (object) [
                'id' => $feedback->app_id,
                'test_instruction_rating' => $feedback->test_instruction_rating,
                'is_have_technical_problems' => $feedback->is_have_technical_problems,
                'technical_problems' => $feedback->technical_problems,
                'addition_technical_problems' => $feedback->addition_technical_problems,
            ];
        }

        return null;
    }
}
