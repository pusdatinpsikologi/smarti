<?php

namespace App\Services;

use App\DTO\Guest\UpdateParticipant;
use App\Models\IntelligenceTest\IntelligenceInterpretation;
use App\Models\ParticipantPurchasedTest;
use App\Models\ParticipantTest;
use App\Notifications\TestResultForGuest;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MyTestForGuestService
{
    protected $subtestServices;
    protected $userServices;
    protected $dateService;
    protected $testServices;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userServices = new UserService();
        $this->testServices = new MyTestServices();
    }

    public function getSubtestObject($subtest, $index)
    {
        return (object) [
            'id' => $subtest['id'],
            'order' => $subtest['order'],
            'name' => $subtest['name'],
            'isComplete' => $subtest['isComplete'],
            'totalScore' => $subtest['totalScore'],
            'measuring_instrument' => $subtest['measuring_instrument'],
            'settings' => (object) [
                'number_of_questions' => $subtest['settings']['number_of_questions'],
                'is_have_time_limit' => $subtest['settings']['is_have_time_limit'],
                'is_random_questions' => $subtest['settings']['is_random_questions'],
                'is_random_answers' => $subtest['settings']['is_random_answers'],
                'is_back_to_previous_question' => $subtest['settings']['is_back_to_previous_question'],
                'duration' => $subtest['settings']['duration'],
            ],
            'questions' => array_map(
                function ($question) {
                    return (object) [
                        'id' => $question['id'],
                        'order' => $question['order'],
                        'level' => $question['level'],
                        'attachment' => $question['attachment'],
                        'description' => $question['description'],
                        'literature_title' => $question['literature_title'],
                        'literature_content' => $question['literature_content'],
                        'choices' => json_decode(json_encode($question['choices']), false),
                        'settings' => (object) [
                            'level' => $question['settings']['level'],
                            'level_description' => array_map(function ($level) {
                                return (object) [
                                    'name' => $level['name'],
                                ];
                            }, $question['settings']['level_description']),
                            'scale_on_row' => $question['settings']['scale_on_row'],
                            'scale_on_table' => $question['settings']['scale_on_table'],
                            'maximum_scale' => $question['settings']['maximum_scale'],
                            'minimum_scale' => $question['settings']['minimum_scale'],
                            'scale_description' => array_map(function ($scale) {
                                return (object) [
                                    'name' => $scale['name'],

                                ];
                            }, $question['settings']['scale_description']),
                        ],
                        'type' => $question['type'],
                    ];
                },
                $subtest['questions'],
                array_keys($subtest['questions'])
            ),
            'category' => isset($subtest['category']) ? $subtest['category'] : null,
            'interpretation' => isset($subtest['interpretation']) ? $subtest['interpretation'] : null,
        ];
    }

    public function getMyTestById(string $id)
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
        $participant_purchased_test->participant->gender = $formData->gender;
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

    public function getTestDetailById(string $id)
    {
        $participant_purchased_test = ParticipantPurchasedTest::query()->whereCuid($id)->firstOrFail();
        $purchased_test = (object) [
            'id' => $participant_purchased_test->app_id,
            'participant_id' => $participant_purchased_test->participant->app_id,
            'participant_name' => $participant_purchased_test->participant->name,
            'name' => $participant_purchased_test->purchasedTest->name,
            'thumbnail' => $participant_purchased_test->purchasedTest->thumbnail,
            'description' => $participant_purchased_test->purchasedTest->description,
            'start_time' => $participant_purchased_test->start_date,
            'end_time' => $participant_purchased_test->end_date,
            'shift' => $participant_purchased_test->purchasedTest->shift,
            'is_use_camera' => $participant_purchased_test->purchasedTest->is_use_camera,
            'duration' => $participant_purchased_test->purchasedTest->duration,
            'subtests' => array_map(function ($subtest) {
                $subtest_metadata = (object) [
                    'id' => $subtest['id'],
                    'name' => $subtest['name'],
                    'settings' => (object) [
                        'number_of_questions' => $subtest['settings']['number_of_questions'],
                        'duration' => $subtest['settings']['duration'],
                    ],
                    'instruction_title' => $subtest['questions'][0]['instruction_title'],
                    'instruction_description' => $subtest['questions'][0]['instruction_description'],
                ];

                if ($subtest['questions'][0]['sample_question_choices'] !== null) {
                    $subtest_metadata->sample_question_choices = $subtest['questions'][0]['sample_question_choices'];
                }

                if ($subtest['questions'][0]['sample_question_attachment'] !== null) {
                    $subtest_metadata->sample_question_attachment =
                        $subtest['questions'][0]['sample_question_attachment'];
                }

                if ($subtest['questions'][0]['sample_question_description'] !== null) {
                    $subtest_metadata->sample_question_description =
                        $subtest['questions'][0]['sample_question_description'];
                }

                if ($subtest['questions'][0]['sample_question_literature_content'] !== null) {
                    $subtest_metadata->sample_question_literature_content =
                        $subtest['questions'][0]['sample_question_literature_content'];
                }

                if ($subtest['questions'][0]['sample_question_literature_title'] !== null) {
                    $subtest_metadata->sample_question_literature_title =
                        $subtest['questions'][0]['sample_question_literature_title'];
                }
                return $subtest_metadata;
            }, $participant_purchased_test->subtests),
            'status' => $participant_purchased_test->status,
        ];

        return $purchased_test;
    }

    public function startActualTest(string $purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $purchased_test->actual_start_date = new DateTime('now');
        $purchased_test->save();
    }

    public function checkStartTest(string $start_time)
    {
        $test_has_not_started = new DateTime('now', new DateTimeZone('Asia/Jakarta')) < new DateTime($start_time, new DateTimeZone('Asia/Jakarta'));
        if ($test_has_not_started) {
            return true;
        }
        return false;
    }

    // get test metadata for doing tests
    public function getTestById(string $id)
    {
        $purchased_test_user = ParticipantPurchasedTest::with('testIntelligenceResult')->whereCuid($id)->firstOrFail();
        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'name' => $purchased_test_user->purchasedTest->name,
            'is_use_camera' => $purchased_test_user->purchasedTest->is_use_camera,
            'is_show_test_result' => $purchased_test_user->purchasedTest->is_show_test_result,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'subtests' => array_map(
                function ($subtest, $index) {
                    return $this->getSubtestObject($subtest, $index);
                },
                $purchased_test_user->subtests,
                array_keys($purchased_test_user->subtests)
            ),
            'status' => $purchased_test_user->status,
            'is_interruption' => $purchased_test_user->is_interruption,
            'category_name' => $purchased_test_user->purchasedTest->category_name,
            'total_score' => $purchased_test_user->testIntelligenceResult()->latest()->first()->total_score ?? '',
            'interpretation' => $purchased_test_user->testIntelligenceResult()->latest()->first()->interpretation ?? '',
        ];

        return $purchased_test;
    }

    public function getSubtestByOrder(string $purchasedTestId, int $order)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        if ($purchased_test !== null) {
            $subtest = array_find($purchased_test->subtests, function ($item) use ($order) {
                return $item['order'] === $order;
            });

            return $subtest['id'];
        }
    }

    public function getIntelligenceInterpretation(string $subtest_name)
    {
        $interpretation = IntelligenceInterpretation::query()
            ->whereLike('subtest_name', '%' . $subtest_name . '%')
            ->first();

        if ($interpretation == null) {
            return null;
        }

        return (object) [
            'low_interpretation' => $interpretation->low_score_interpretation,
            'high_interpretation' => $interpretation->high_score_interpretation,
        ];
    }

    public function getTestResultById(string $id)
    {
        $participant_purchased_test = ParticipantPurchasedTest::with([
            'testIntelligenceResult',
            'careerInterestTestResult',
            'participant'
        ])
            ->whereCuid($id)
            ->firstOrFail();

        $filtered_subtest = array_values(
            array_filter($participant_purchased_test->subtests, function ($subtest) {
                return $subtest['totalScore'] > 0;
            })
        );

        $mapped_dimension_profile = array_map(function ($item) {
            return (object) [
                'id' => $item['name'],
                'name' => $item['name'],
                'score' => $item['scores'],
                'description' => $item['description'],
            ];
        }, $participant_purchased_test->careerInterestTestResult()->latest()->first()->dimension_profile ?? []);

        $mapped_normative_profile = array_map(function ($item) {
            return (object)$item;
        }, $participant_purchased_test->careerInterestTestResult()->latest()->first()->normative_profile ?? []);

        $actual_date_object = new DateTime($participant_purchased_test->actual_start_date);
        $purchased_test = (object) [
            'id' => $participant_purchased_test->app_id,
            'category_name' => $participant_purchased_test->purchasedTest->category_name,
            'name' => $participant_purchased_test->purchasedTest->name,
            'participant_birthdate' => $participant_purchased_test->participant->birthdate->format('d/m/Y'),
            'actual_date' => $actual_date_object->format('d/m/Y'),
            'participant_age' => $this->userServices->getUserAgeByBirthdate($participant_purchased_test->participant->birthdate),
            'participant_gender' => $participant_purchased_test->participant->gender,
            'participant_education' => $participant_purchased_test->participant->education,
            'duration' => $participant_purchased_test->purchasedTest->duration,
            'participant_name' => $participant_purchased_test->participant->name,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $participant_purchased_test->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                        'total_score' => $subtest['totalScore'],
                        'low_interpretation' => $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->low_interpretation,
                        'high_interpretation' => $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->high_interpretation,
                    ];

                    if (isset($subtest['std_error'])) {
                        $subtest_metadata->std_error = $subtest['std_error'];
                    }
                    return $subtest_metadata;
                },
                $participant_purchased_test->subtests,
                array_keys($participant_purchased_test->subtests)
            ),
        ];

        if (
            str_contains($participant_purchased_test->purchasedTest->category_name, 'IQ')
            || str_contains($participant_purchased_test->purchasedTest->category_name, 'Intelligence')
            || str_contains($participant_purchased_test->purchasedTest->category_name, 'Intelegensi')
        ) {
            $purchased_test->total_valid_subtest = count($filtered_subtest);
            $purchased_test->total_score =
                $participant_purchased_test->testIntelligenceResult()->latest()->first()->total_score ?? '';
            $purchased_test->interpretation =
                $participant_purchased_test->testIntelligenceResult()->latest()->first()->interpretation ?? '';
        }

        if (
            str_contains($participant_purchased_test->purchasedTest->category_name, 'Karir')
            || str_contains($participant_purchased_test->purchasedTest->category_name, 'Minat')
            || str_contains($participant_purchased_test->purchasedTest->category_name, 'Bakat')
        ) {
            $purchased_test->dimension_profile = $mapped_dimension_profile ?? '';
            $purchased_test->ipsative_profile = $participant_purchased_test->careerInterestTestResult()->latest()->first()->ipsative_profile ?? '';
            $purchased_test->normative_profile = $mapped_normative_profile ?? '';
            $purchased_test->validity_of_answer = $participant_purchased_test->careerInterestTestResult()->latest()->first()->validity_of_answer ?? '';
            $purchased_test->answer_consistency = $participant_purchased_test->careerInterestTestResult()->latest()->first()->consistency_of_answer ?? '';
        }

        return $purchased_test;
    }

    public function getTestFeedbackById(string $id)
    {
        $purchased_test_user = ParticipantPurchasedTest::with('testIntelligenceResult')->whereCuid($id)->firstOrFail();

        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'name' => $purchased_test_user->purchasedTest->name,
            'description' => $purchased_test_user->purchasedTest->description,
            'thumbnail' => $purchased_test_user->purchasedTest->thumbnail,
            'duration' => $purchased_test_user->purchasedTest->duration,
            'start_time' => $purchased_test_user->start_date,
            'end_time' => $purchased_test_user->end_date,
            'shift' => $purchased_test_user->purchasedTest->shift,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    return (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                    ];
                },
                $purchased_test_user->subtests,
                array_keys($purchased_test_user->subtests)
            ),
            'total_score' => $purchased_test_user->testIntelligenceResult()->latest()->first()->total_score ?? '',
            'interpretation' => $purchased_test_user->testIntelligenceResult()->latest()->first()->interpretation ?? '',
        ];

        return $purchased_test;
    }


    public function getBirthDateStatus($birth_date)
    {
        $date_object = new DateTime($birth_date);
        $birth_date = $date_object->format('d/m/Y');
        $age = $this->userServices->getParticipantAge($birth_date);

        if ($age < 15) {
            return 'age is less than 15';
        } else if ($age > 20) {
            return 'age is greater than 20';
        }

        return true;
    }

    public function sendTestResultForGuest(int $participant_id, $purchased_test_id, $test_category_name, $test_name, $start_date, $end_date)
    {
        $guest_participant = ParticipantTest::where('id', $participant_id)->first();
        $guest_participant->notify(
            new TestResultForGuest($purchased_test_id, $test_category_name, $guest_participant->name, $test_name, $start_date, $end_date),
        );

        Log::info('Email sent to: ' . $guest_participant->email);
    }

    public function publishTestResult(string $id)
    {
        $purchased_test_guest = ParticipantPurchasedTest::with(['careerInterestTestResult', 'testIntelligenceResult'])
            ->whereCuid($id)
            ->first();

        if (
            str_contains($purchased_test_guest->purchasedTest->category_name, 'IQ')
            || str_contains($purchased_test_guest->purchasedTest->category_name, 'Intelligence')
            || str_contains($purchased_test_guest->purchasedTest->category_name, 'Intelegensi')
        ) {
            $intelligence_test_result = $purchased_test_guest->testIntelligenceResult()->latest()->first();
            $intelligence_test_result->status = 'published';
            $intelligence_test_result->updated_by = Auth::user()->email;
            $intelligence_test_result->save();

            $this->sendTestResultForGuest($purchased_test_guest->participant->id, $id, 'iq', $purchased_test_guest->purchasedTest->name, $purchased_test_guest->purchasedTest->start_date, $purchased_test_guest->purchasedTest->end_date);
        }

        if (
            str_contains($purchased_test_guest->purchasedTest->category_name, 'Karir')
            || str_contains($purchased_test_guest->purchasedTest->category_name, 'Minat')
            || str_contains($purchased_test_guest->purchasedTest->category_name, 'Bakat')
        ) {
            $career_interest_test_result = $purchased_test_guest->careerInterestTestResult()->latest()->first();
            $career_interest_test_result->status = 'published';
            $career_interest_test_result->updated_by = Auth::user()->email;
            $career_interest_test_result->save();

            $this->sendTestResultForGuest($purchased_test_guest->participant->id, $id, 'career-interest', $purchased_test_guest->purchasedTest->name, $purchased_test_guest->purchasedTest->start_date, $purchased_test_guest->purchasedTest->end_date);
        }
    }
}
