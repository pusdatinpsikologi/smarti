<?php

namespace App\Services;

use App\DTO\Guest\UpdateParticipant;
use App\Models\ParticipantPurchasedTest;

class MyTestForGuestService
{
    protected $subtestServices;
    protected $dateService;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getTestById(string $id)
    {
        $participant_purchased_test = ParticipantPurchasedTest::with(['purchasedTest', 'participant'])
            ->whereCuid($id)
            ->first();

        $my_test = (object) [
            'id' => $participant_purchased_test->purchasedTest->id,
            'name' => $participant_purchased_test->purchasedTest->name,
            'thumbnail' => $participant_purchased_test->purchasedTest->thumbnail,
            'description' => $participant_purchased_test->purchasedTest->description,
            'start_date' => $participant_purchased_test->purchasedTest->start_date,
            'end_date' => $participant_purchased_test->purchasedTest->end_date,
            'shift' => $participant_purchased_test->purchasedTest->shift,
            'participant_name' => $participant_purchased_test->participant->name,
            'participant_email' => $participant_purchased_test->participant->email,
            'participant_gender' => $participant_purchased_test->participant->gender,
            'participant_birthdate' => $participant_purchased_test->participant->birthdate,
        ];

        return $my_test;
    }

    public function updateParticipant(string $testId, UpdateParticipant $formData)
    {
        $participant_purchased_test = ParticipantPurchasedTest::with(['purchasedTest', 'participant'])
            ->whereCuid($testId)
            ->first();

        $participant_purchased_test->participant->birthdate = $formData->birthdate;
        $participant_purchased_test->participant->birthplace = $formData->birthplace;
        $participant_purchased_test->participant->education = $formData->education;
        $participant_purchased_test->participant->major = $formData->major;
        $participant_purchased_test->participant->updated_by = $participant_purchased_test->participant->name;
        $participant_purchased_test->voucher_status = 'redeemed';
        $participant_purchased_test->updated_by = $participant_purchased_test->participant->name;

        $participant_purchased_test->participant->save();
        $participant_purchased_test->save();

        return $participant_purchased_test;
    }

    public function getAllSubtestbyTestId(string $testId)
    {
    }

    public function getSubtestByOrder(string $testId, int $order)
    {
    }

    public function getSubtestById(string $testId, string $subtestId)
    {
    }
}
