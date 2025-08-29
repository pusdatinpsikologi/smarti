<?php

namespace App\Services;

use App\Models\IntelligenceTest\IntelligenceInterpretation;
use App\Models\IntelligenceTestResult;
use App\Models\PurchasedTest;
use App\Models\PurchasedTestUser;
use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Auth;

class MyTestServices
{
    public array $tests;
    protected $userServices;
    protected $userPermissionServices;
    protected $subtestServices;
    protected $dateService;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->userServices = new UserService();
        $this->userPermissionServices = new UserPermissionsService();
    }


    public function arrayToObject($array)
    {
        if (is_array($array)) {
            return (object) array_map(function ($item) {
                return $this->arrayToObject($item);
            }, $array);
        }
        return $array;
    }

    public function getSubtestObject($subtest)
    {
        return (object) [
            'id' => $subtest['id'],
            'order' => $subtest['order'],
            'name' => $subtest['name'],
            'isComplete' => $subtest['isComplete'],
            'totalScore' => $subtest['totalScore'],
            'measuring_instrument' => $subtest['measuring_instrument'],
            'have_many_measuring_instrument' => isset($subtest['have_many_measuring_instrument']) ? $subtest['have_many_measuring_instrument'] : null,
            'settings' => $subtest['settings'] === null ? null : (object) [
                'number_of_questions' => $subtest['settings']['number_of_questions'],
                'is_have_time_limit' => $subtest['settings']['is_have_time_limit'],
                'is_random_questions' => $subtest['settings']['is_random_questions'],
                'is_random_answers' => $subtest['settings']['is_random_answers'],
                'is_back_to_previous_question' => $subtest['settings']['is_back_to_previous_question'],
                'duration' => $subtest['settings']['duration'],
            ],
            'questions' => $subtest['questions'] === null ? null : array_map(
                function ($question) {
                    return (object) [
                        'id' => $question['id'],
                        'order' => $question['order'],
                        'level' => $question['level'],
                        'attachment' => $question['attachment'],
                        'description' => $question['description'],
                        'literature_title' => $question['literature_title'],
                        'literature_content' => $question['literature_content'],
                        'instruction_description' => $question['instruction_description'],
                        'choices' => json_decode(json_encode($question['choices']), false),
                        'settings' => $this->arrayToObject($question['settings']),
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

    public function getMyTest($testStatus = null, $query_params = null)
    {
        $user_id = Auth::user()->id;

        $test_status_array = $testStatus === 'available on condition' ? ['available', 'available on condition'] : ['done', 'expired'];

        $test = PurchasedTest::with(['users', 'testPackages', 'scheduledTests.users'])
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->whereHas('users', function ($query) use ($user_id, $test_status_array) {
                $query->where('user_id', $user_id)->whereIn('status', $test_status_array);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $my_test = $test->map(function ($purchased_test) use ($user_id) {
            $purchased_test_user = $purchased_test->users->filter(function ($user) use ($user_id) {
                return $user->id == $user_id;
            })->values()->first();

            $purchased_scheduled_test = $purchased_test->scheduledTests->filter(function ($scheduled_test) use ($purchased_test_user) {
                return $scheduled_test->pivot->purchased_test_id === $purchased_test_user->pivot->purchased_test_id;
            })->values()->first();

            $scheduled_test_user = $purchased_scheduled_test->users->filter(function ($user) use ($user_id) {
                return $user->id == $user_id;
            })->values()->first();


            return (object) [
                'id' => $purchased_test_user->pivot->app_id,
                'name' => $purchased_test->name,
                'code' => $purchased_test->code,
                'thumbnail' => $purchased_test->thumbnail,
                'description' => $purchased_test->description,
                'start_time' => $purchased_test_user->pivot->start_date,
                'end_time' => $purchased_test_user->pivot->end_date,
                'shift' => $purchased_test->shift,
                'status' => $purchased_test_user->pivot->status,
                'duration' => $purchased_test->duration,
                'feedback_status' => $purchased_test_user?->pivot->testFeedback ? 'reviewed' : 'unreviewed',
                'is_favorite' => $scheduled_test_user?->pivot->is_favorite,
            ];
        })->all();

        return $my_test;
    }

    public function getTestDetailById(string $id)
    {
        $purchased_test_user = PurchasedTestUser::query()->whereCuid($id)->firstOrFail();
        $purchased_test_status = $purchased_test_user->status;
        $filtered_subtest = array_values(
            array_filter($purchased_test_user->subtests, function ($subtest) {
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
        }, $purchased_test_user->careerInterestTestResult()->latest()->first()->dimension_profile ?? []);

        $mapped_normative_profile = array_map(function ($item) {
            return (object)$item;
        }, $purchased_test_user->careerInterestTestResult()->latest()->first()->normative_profile ?? []);

        $purchased_test_metadata = (object) [
            'id' => $purchased_test_user->app_id,
            'name' => $purchased_test_user->purchasedTest->name,
            'thumbnail' => $purchased_test_user->purchasedTest->thumbnail,
            'description' => $purchased_test_user->purchasedTest->description,
            'start_time' => $purchased_test_user->start_date,
            'end_time' => $purchased_test_user->end_date,
            'shift' => $purchased_test_user->purchasedTest->shift,
            'is_use_camera' => $purchased_test_user->purchasedTest->is_use_camera,
            'duration' => $purchased_test_user->purchasedTest->duration,
            'subtests' => array_map(function ($subtest) {
                if ($subtest['settings'] !== null && $subtest['questions'] !== null) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'name' => $subtest['name'],
                        'settings' => (object) [
                            'number_of_questions' => $subtest['settings']['number_of_questions'],
                            'duration' => $subtest['settings']['duration'],
                            'is_have_time_limit' => $subtest['settings']['is_have_time_limit'],
                        ],
                        'instruction_title' => $subtest['questions'][0]['instruction_title'],
                        'instruction_description' => $subtest['questions'][0]['instruction_description'],
                    ];

                    $sample_question = array_find($subtest['questions'], function ($question) {
                        return isset($question['sample_question_choices']) && $question['sample_question_choices'] !== null;
                    });

                    $subtest_metadata->sample_question_choices = $sample_question === null ? null : $sample_question['sample_question_choices'];

                    $subtest_metadata->sample_question_attachment =
                        $sample_question === null ? null : $sample_question['sample_question_attachment'];

                    $subtest_metadata->sample_question_description =
                        $sample_question === null ? null : $sample_question['sample_question_description'];

                    $subtest_metadata->sample_question_literature_content =
                        $sample_question === null ? null : $sample_question['sample_question_literature_content'];

                    $subtest_metadata->sample_question_literature_title =
                        $sample_question === null ? null : $sample_question['sample_question_literature_title'];

                    return $subtest_metadata;
                } else {
                    return (object)[
                        'id' => $subtest['id'],
                        'name' => $subtest['name'],
                        'measuring_instrument' => null,
                        'settings' => null,
                        'questions' => null,
                        'totalScore' => null,
                        'isComplete' => false,
                        'options' => array_map(function ($option) {
                            return (object)[
                                'subtest' => (object)[
                                    'id' => $option['subtest']['id'],
                                    'name' => $option['subtest']['name'],
                                ],
                            ];
                        }, $subtest['options']),
                        'informed_question' => $subtest['informed_question'],
                    ];
                }
            }, $purchased_test_user->subtests),
            'status' => $purchased_test_user->status,
        ];

        if ($purchased_test_user->purchasedTest->preface !== null) {
            $purchased_test_metadata->preface = array_map(function ($preface) {
                return (object) $preface;
            }, $purchased_test_user->purchasedTest->preface);
        }

        $purchased_test = null;
        $actual_date_object = new DateTime($purchased_test_user->actual_start_date);


        if ($purchased_test_status === 'done') {
            $purchased_test = (object) [
                'id' => $purchased_test_user->app_id,
                'category_name' => $purchased_test_user->purchasedTest->category_name,
                'name' => $purchased_test_user->purchasedTest->name,
                'thumbnail' => $purchased_test_user->purchasedTest->thumbnail,
                'description' => $purchased_test_user->purchasedTest->description,
                'start_time' => $purchased_test_user->start_date,
                'end_time' => $purchased_test_user->end_date,
                'shift' => $purchased_test_user->purchasedTest->shift,
                'is_use_camera' => $purchased_test_user->purchasedTest->is_use_camera,
                'duration' => $purchased_test_user->purchasedTest->duration,
                'participant_birthdate' => $purchased_test_user->user->birthdate->format('d/m/Y'),
                'actual_date' => $actual_date_object->format('d/m/Y'),
                'participant_age' => $this->userServices->getUserAgeByBirthdate($purchased_test_user->user->birthdate),
                'participant_gender' => $purchased_test_user->user->gender,
                'participant_education' => $purchased_test_user->user->education,
                'duration' => $purchased_test_user->purchasedTest->duration,
                'participant_name' => $purchased_test_user->user->name,
                'total_question' => array_sum(
                    array_map(function ($subtest) {
                        return $subtest['settings']['number_of_questions'] ?? 0;
                    }, $purchased_test_user->subtests)
                ),
                'subtests' => array_map(
                    function ($subtest) {
                        $subtest_metadata = (object) [
                            'id' => $subtest['id'],
                            'order' => $subtest['order'],
                            'name' => $subtest['name'],
                            'total_score' => $subtest['totalScore'],
                        ];

                        if (isset($subtest['std_error'])) {
                            $subtest_metadata->std_error = $subtest['std_error'];
                        }

                        if (str_contains($subtest['measuring_instrument'], 'IQ')) {
                            $subtest_metadata->low_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->low_interpretation;
                            $subtest_metadata->high_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->high_interpretation;
                        }

                        return $subtest_metadata;
                    },
                    $purchased_test_user->subtests,
                    array_keys($purchased_test_user->subtests)
                ),
                'status' => $purchased_test_user->status,
            ];
        } else {
            $purchased_test = $purchased_test_metadata;
        }

        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'IQ')
            || str_contains($purchased_test_user->purchasedTest->name, 'Intelligence')
            || str_contains($purchased_test_user->purchasedTest->name, 'Intelegensi')
        ) {
            $purchased_test->total_valid_subtest = count($filtered_subtest);
            $purchased_test->total_score =
                $purchased_test_user->testIntelligenceResult()->latest()->first()->total_score ?? '';
            $purchased_test->interpretation =
                $purchased_test_user->testIntelligenceResult()->latest()->first()->interpretation ?? '';
            $purchased_test->test_result_status = $purchased_test_user->testIntelligenceResult()->latest()->first()->status ?? '';
        }

        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'Karir')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Minat')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Bakat')
        ) {
            $purchased_test->dimension_profile = $mapped_dimension_profile ?? '';
            $purchased_test->ipsative_profile = $purchased_test_user->careerInterestTestResult()->latest()->first()->ipsative_profile ?? '';
            $purchased_test->normative_profile = $mapped_normative_profile ?? '';
            $purchased_test->validity_of_answer = $purchased_test_user->careerInterestTestResult()->latest()->first()->validity_of_answer ?? '';
            $purchased_test->answer_consistency = $purchased_test_user->careerInterestTestResult()->latest()->first()->consistency_of_answer ?? '';
            $purchased_test->test_result_status = $purchased_test_user->careerInterestTestResult()->latest()->first()->status ?? '';
        }

        $purchased_test->test_result_status = null;

        return $purchased_test;
    }

    // get test metadata for doing tests
    public function getTestById(string $id)
    {
        $purchased_test_user = PurchasedTestUser::with('testIntelligenceResult')->whereCuid($id)->firstOrFail();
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
                function ($subtest) {
                    return $this->getSubtestObject($subtest);
                },
                $purchased_test_user->subtests
            ),
            'category_name' => $purchased_test_user->purchasedTest->category_name,
            'status' => $purchased_test_user->status,
            'is_interruption' => $purchased_test_user->is_interruption,
            'total_score' => $purchased_test_user->testIntelligenceResult()->latest()->first()?->total_score ?? '',
            'interpretation' => $purchased_test_user->testIntelligenceResult()->latest()->first()?->interpretation ?? '',
        ];

        return $purchased_test;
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
        $purchased_test_user = PurchasedTestUser::with(['testIntelligenceResult', 'careerInterestTestResult', 'user'])
            ->whereCuid($id)
            ->firstOrFail();


        $filtered_subtest = array_values(
            array_filter($purchased_test_user->subtests, function ($subtest) {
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
        }, $purchased_test_user->careerInterestTestResult()->latest()->first()->dimension_profile ?? []);

        $mapped_normative_profile = array_map(function ($item) {
            return (object)$item;
        }, $purchased_test_user->careerInterestTestResult()->latest()->first()->normative_profile ?? []);

        $actual_date_object = new DateTime($purchased_test_user->actual_start_date);
        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'category_name' => $purchased_test_user->purchasedTest->category_name,
            'name' => $purchased_test_user->purchasedTest->name,
            'participant_birthdate' => $purchased_test_user->user->birthdate->format('d/m/Y'),
            'actual_date' => $actual_date_object->format('d/m/Y'),
            'participant_age' => $this->userServices->getUserAgeByBirthdate($purchased_test_user->user->birthdate),
            'participant_gender' => $purchased_test_user->user->gender,
            'participant_education' => $purchased_test_user->user->education,
            'duration' => $purchased_test_user->purchasedTest->duration,
            'participant_name' => $purchased_test_user->user->name,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                        'total_score' => $subtest['totalScore'],
                    ];

                    if (isset($subtest['std_error'])) {
                        $subtest_metadata->std_error = $subtest['std_error'];
                    }

                    if (str_contains($subtest['measuring_instrument'], 'IQ')) {
                        $subtest_metadata->low_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->low_interpretation;
                        $subtest_metadata->high_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->high_interpretation;
                    }
                    return $subtest_metadata;
                },
                $purchased_test_user->subtests,
                array_keys($purchased_test_user->subtests)
            ),
        ];


        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'IQ')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Intelligence')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Intelegensi')
        ) {
            $purchased_test->total_valid_subtest = count($filtered_subtest);
            $purchased_test->total_score =
                $purchased_test_user->testIntelligenceResult()->latest()->first()?->total_score ?? '';
            $purchased_test->interpretation =
                $purchased_test_user->testIntelligenceResult()->latest()->first()?->interpretation ?? '';
        }

        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'Karir')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Minat')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Bakat')
        ) {
            $purchased_test->dimension_profile = $mapped_dimension_profile ?? '';
            $purchased_test->ipsative_profile = $purchased_test_user->careerInterestTestResult()->latest()->first()->ipsative_profile ?? '';
            $purchased_test->normative_profile = $mapped_normative_profile ?? '';
            $purchased_test->validity_of_answer = $purchased_test_user->careerInterestTestResult()->latest()->first()->validity_of_answer ?? '';
            $purchased_test->answer_consistency = $purchased_test_user->careerInterestTestResult()->latest()->first()->consistency_of_answer ?? '';
        }

        return $purchased_test;
    }

    public function getTestResultDetailById(string $id)
    {
        $purchased_test_query = PurchasedTest::with([
            'users' => function ($query) use ($id) {
                $query->where('purchased_test_users.app_id', $id);
            },
            'participantTests' => function ($query) use ($id) {
                $query->where('participant_purchased_tests.app_id', $id);
            },
        ])
            ->whereHas('users', function ($query) use ($id) {
                $query->where('purchased_test_users.app_id', $id);
            })
            ->orWhereHas('participantTests', function ($query) use ($id) {
                $query->where('participant_purchased_tests.app_id', $id);
            })
            ->first();

        $filtered_user = $purchased_test_query->users->filter(function ($user) {
            return $user->roles->pluck('name')->first() === 'B2B User' || $user->roles->pluck('name')->first() === 'B2C';
        })->values();

        if ($filtered_user->isEmpty() && $purchased_test_query->participantTests->isEmpty()) {
            return null;
        }

        $filtered_subtest = [];
        $list_of_subtest = [];
        $purchased_test_user = null;
        $mapped_dimension_profile = [];
        $mapped_normative_profile = [];
        $is_guest = false;

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $filtered_subtest = array_values(
                array_filter($purchased_test_query->participantTests->first()->pivot->subtests, function ($subtest) {
                    if (isset($subtest['category'])) {
                        return $subtest['totalScore'] > 0 && isset($subtest['category']);
                    }
                    return $subtest['totalScore'] > 0;
                })
            );
        }

        if ($filtered_user->isNotEmpty()) {
            $filtered_subtest = array_values(
                array_filter($purchased_test_query->users->first()->pivot->subtests, function ($subtest) {
                    if (isset($subtest['category'])) {
                        return $subtest['totalScore'] > 0 && isset($subtest['category']);
                    }
                    return $subtest['totalScore'] > 0;
                })
            );
        }

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $subtest_with_category_participant = array_values(array_filter($purchased_test_query->participantTests->first()->pivot->subtests, function ($subtest) {
                return isset($subtest['category']);
            }));

            $list_of_subtest = array_map(function ($subtest) {
                return (object) [
                    'id' => $subtest['id'],
                    'name' => $subtest['name'],
                ];
            }, empty($subtest_with_category_participant) ? $purchased_test_query->participantTests->first()?->pivot->subtests : $subtest_with_category_participant);
        }

        if ($filtered_user->isNotEmpty()) {
            $subtest_with_category_user = array_values(array_filter($purchased_test_query->users->first()?->pivot->subtests, function ($subtest) {
                return isset($subtest['category']);
            }));

            $list_of_subtest = array_map(function ($subtest) {
                return (object) [
                    'id' => $subtest['id'],
                    'name' => $subtest['name'],
                ];
            }, $subtest_with_category_user);
        }

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $mapped_dimension_profile = array_map(function ($item) {
                return (object) [
                    'id' => $item['name'],
                    'name' => $item['name'],
                    'score' => $item['scores'],
                    'description' => $item['description'],
                ];
            }, $purchased_test_query->participantTests->first()->pivot->careerInterestTestResult()->latest()->first()->dimension_profile ?? []);

            $mapped_normative_profile = array_map(function ($item) {
                return (object)$item;
            }, $purchased_test_query->participantTests->first()->pivot->careerInterestTestResult()->latest()->first()->normative_profile ?? []);
        }

        if ($filtered_user->isNotEmpty()) {
            $mapped_dimension_profile = array_map(function ($item) {
                return (object) [
                    'id' => $item['name'],
                    'name' => $item['name'],
                    'score' => $item['scores'],
                    'description' => $item['description'],
                ];
            }, $purchased_test_query->users->first()->pivot->careerInterestTestResult()->latest()->first()->dimension_profile ?? []);

            $mapped_normative_profile = array_map(function ($item) {
                return (object)$item;
            }, $purchased_test_query->users->first()->pivot->careerInterestTestResult()->latest()->first()->normative_profile ?? []);
        }

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $purchased_test_user = $purchased_test_query->participantTests->first();
            $is_guest = true;
        }

        if ($filtered_user->isNotEmpty()) {
            $purchased_test_user = $purchased_test_query->users->first();
        }

        $purchased_test = (object) [
            'id' => $purchased_test_user->pivot->app_id,
            'code' => $purchased_test_query->code,
            'name' => $purchased_test_query->name,
            'user_name' => $purchased_test_user->name,
            'user_birthdate' => $purchased_test_user->birthdate->format('d/m/Y'),
            'user_age' => $this->userServices->getUserAgeByBirthdate($purchased_test_user->birthdate),
            'user_gender' => $purchased_test_user->gender,
            'user_education' => $purchased_test_user->education,
            'duration' => $purchased_test_query->duration,
            'start_date' => $purchased_test_user->pivot->start_date,
            'end_date' => $purchased_test_user->pivot->end_date,
            'category_name' => $purchased_test_query->category_name,
            'actual_start_time' => $purchased_test_user->pivot->actual_start_date,
            'actual_end_time' => $purchased_test_user->pivot->actual_end_date,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->pivot->subtests)
            ),
            'list_of_subtest' => $list_of_subtest,
            'subtests' => array_map(
                function ($subtest) use ($purchased_test_query) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                        'total_score' => $subtest['totalScore'],
                        'category' => isset($subtest['category']) ? $subtest['category'] : null,
                    ];

                    if (isset($subtest['std_error'])) {
                        $subtest_metadata->std_error = $subtest['std_error'];
                    }

                    if (str_contains($subtest['measuring_instrument'], 'IQ') || str_contains($purchased_test_query->name, 'IQ')) {
                        $subtest_metadata->low_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->low_interpretation;
                        $subtest_metadata->high_interpretation = $this->getIntelligenceInterpretation($subtest['measuring_instrument'])?->high_interpretation;
                    }

                    if (!str_contains($subtest['measuring_instrument'], 'Minat') && !str_contains($subtest['measuring_instrument'], 'IQ')) {
                        $subtest_metadata->interpretation = isset($subtest['interpretation']) ? $subtest['interpretation'] : null;
                    }

                    return $subtest_metadata;
                },
                $filtered_subtest,
                array_keys($filtered_subtest)
            ),
            'feedback_id' => $purchased_test_user->pivot->testFeedback()->latest()->first(),
            'status' => $purchased_test_user->pivot->status,
            'is_guest' => $is_guest,
        ];

        if (
            str_contains($purchased_test_query->category_name, 'IQ')
            || str_contains($purchased_test_query->name, 'Intelligence')
            || str_contains($purchased_test_query->name, 'Intelegensi')
        ) {
            $purchased_test->total_valid_subtest = count($filtered_subtest);
            $purchased_test->total_component = count($purchased_test_user->pivot->subtests);
            $purchased_test->total_score =
                $purchased_test_user->pivot->testIntelligenceResult()->latest()->first()?->total_score ?? '';
            $purchased_test->interpretation =
                $purchased_test_user->pivot->testIntelligenceResult()->latest()->first()?->interpretation ?? '';
            $purchased_test->interpretation_details = $purchased_test_user->pivot->testIntelligenceResult()->latest()->first()?->interpretation_details;
        }

        if (
            str_contains($purchased_test_query->category_name, 'Karir')
            || str_contains($purchased_test_query->category_name, 'Minat')
            || str_contains($purchased_test_query->category_name, 'Bakat')
        ) {
            $purchased_test->dimension_profile = $mapped_dimension_profile ?? '';
            $purchased_test->ipsative_profile = $purchased_test_user->pivot->careerInterestTestResult()->latest()->first()->ipsative_profile ?? '';
            $purchased_test->normative_profile = $mapped_normative_profile ?? '';
            $purchased_test->validity_of_answer = $purchased_test_user->pivot->careerInterestTestResult()->latest()->first()->validity_of_answer ?? '';
            $purchased_test->answer_consistency = $purchased_test_user->pivot->careerInterestTestResult()->latest()->first()->consistency_of_answer ?? '';
        }
        return $purchased_test;
    }

    public function updateIntelligenceTestInterpretation(string $id, string|null $interpretation)
    {
        $purchased_test_user_id = PurchasedTestUser::whereCuid($id)->firstOrFail()->id;

        $intelligence_test_result = IntelligenceTestResult::where('purchased_test_user_id', $purchased_test_user_id)
            ->latest()
            ->first();

        $intelligence_test_result->interpretation_details = $interpretation;
        $intelligence_test_result->save();

        return $intelligence_test_result;
    }

    public function getTestFeedbackById(string $id)
    {
        $purchased_test_query = PurchasedTest::with([
            'users' => function ($query) use ($id) {
                $query->where('purchased_test_users.app_id', $id);
            },
            'participantTests' => function ($query) use ($id) {
                $query->where('participant_purchased_tests.app_id', $id);
            },
        ])
            ->whereHas('users', function ($query) use ($id) {
                $query->where('purchased_test_users.app_id', $id);
            })
            ->orWhereHas('participantTests', function ($query) use ($id) {
                $query->where('participant_purchased_tests.app_id', $id);
            })
            ->first();

        $purchased_test_user = null;

        if ($purchased_test_query->participantTests->isNotEmpty()) {
            $purchased_test_user = $purchased_test_query->participantTests->first();
        }

        if ($purchased_test_query->users->isNotEmpty()) {
            $purchased_test_user = $purchased_test_query->users->first();
        }


        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'name' => $purchased_test_query->name,
            'description' => $purchased_test_query->description,
            'thumbnail' => $purchased_test_query->thumbnail,
            'duration' => $purchased_test_query->duration,
            'start_time' => $purchased_test_user->pivot->start_date,
            'end_time' => $purchased_test_user->pivot->end_date,
            'shift' => $purchased_test_query->shift,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->pivot->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    return (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                    ];
                },
                $purchased_test_user->pivot->subtests,
                array_keys($purchased_test_user->pivot->subtests)
            ),
            'total_score' => $purchased_test_user->pivot->testIntelligenceResult()->latest()?->first()?->total_score,
            'interpretation' => $purchased_test_user->pivot->testIntelligenceResult()->latest()?->first()?->interpretation,
        ];

        return $purchased_test;
    }

    public function startActualTest(string $purchasedTestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $purchased_test->actual_start_date = new DateTime('now');
        $purchased_test->save();
    }

    public function getSubtestStatusById(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtest = array_find($purchased_test->subtests, function ($item) use ($subtestId) {
            return $item['id'] === $subtestId;
        });

        return $subtest['isComplete'];
    }

    public function getSubtestIdInProgress(string $purchasedTestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $isEachSubtestComplete = array_filter($purchased_test->subtests, function ($item) {
            return $item['isComplete'] === true;
        });

        if (!empty($isEachSubtestComplete)) {
            foreach ($purchased_test->subtests as $subtest) {
                if ($subtest['isComplete'] === false) {
                    return $subtest['id'];
                }
            }
        }
        return null;
    }

    public function getSubtestByOrder(string $purchasedTestId, int $order)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtest = array_find($purchased_test->subtests, function ($item) use ($order) {
            return $item['order'] === $order;
        });

        if ($subtest === null) {
            return null;
        }
        return $subtest['id'];
    }

    public function getGenderAndBirthDateStatus()
    {
        $authenticated_user = Auth::user();
        $gender = $authenticated_user->gender;
        $birth_date = $authenticated_user->birthdate;

        $age = $this->userServices->getParticipantAge($birth_date);

        if ($gender === null) {
            return 'gender is null';
        }
        if ($birth_date === null) {
            return 'birth date is null';
        }

        if ($age < 15) {
            return 'age is less than 15';
        } else if ($age > 20) {
            return 'age is more than 20';
        }

        return true;
    }

    public function checkStartTest(string $start_time)
    {
        $test_has_not_started = new DateTime('now', new DateTimeZone('Asia/Jakarta')) < new DateTime($start_time, new DateTimeZone('Asia/Jakarta'));
        if ($test_has_not_started) {
            return true;
        }
        return false;
    }

    public function checkEndTest(string $end_time)
    {
        $test_is_ended = new DateTime('now', new DateTimeZone('Asia/Jakarta')) > new DateTime($end_time, new DateTimeZone('Asia/Jakarta'));
        if ($test_is_ended) {
            return true;
        }
        return false;
    }

    public function redeemTest(string $id)
    {
        $purchased_test_user = PurchasedTestUser::whereCuid($id)->first();

        if ($purchased_test_user->voucher_status === 'redeemed') {
            return;
        }

        $purchased_test_user->voucher_status = 'redeemed';
        $purchased_test_user->updated_by = Auth::user()->email;
        $purchased_test_user->save();
    }


    public function publishTestResult(string $id)
    {
        $purchased_test_user = PurchasedTestUser::with(['careerInterestTestResult', 'testIntelligenceResult'])
            ->whereCuid($id)
            ->first();

        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'IQ')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Intelligence')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Intelegensi')
        ) {
            $intelligence_test_result = $purchased_test_user->testIntelligenceResult()->latest()->first();
            $intelligence_test_result->status = 'published';
            $intelligence_test_result->updated_by = Auth::user()->email;
            $intelligence_test_result->save();
        }

        if (
            str_contains($purchased_test_user->purchasedTest->category_name, 'Karir')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Minat')
            || str_contains($purchased_test_user->purchasedTest->category_name, 'Bakat')
        ) {
            $career_interest_test_result = $purchased_test_user->careerInterestTestResult()->latest()->first();
            $career_interest_test_result->status = 'published';
            $career_interest_test_result->updated_by = Auth::user()->email;
            $career_interest_test_result->save();
        }
    }

    public function getDynamicTestResultById(string $id)
    {
        $purchased_test_user = PurchasedTestUser::with('user')
            ->whereCuid($id)
            ->firstOrFail();

        $actual_date_object = new DateTime($purchased_test_user->actual_start_date);
        $purchased_test = (object) [
            'id' => $purchased_test_user->app_id,
            'category_name' => $purchased_test_user->purchasedTest->category_name,
            'name' => $purchased_test_user->purchasedTest->name,
            'participant_birthdate' => $purchased_test_user->user->birthdate->format('d/m/Y'),
            'actual_date' => $actual_date_object->format('d/m/Y'),
            'participant_age' => $this->userServices->getUserAgeByBirthdate($purchased_test_user->user->birthdate),
            'participant_gender' => $purchased_test_user->user->gender,
            'participant_education' => $purchased_test_user->user->education,
            'duration' => $purchased_test_user->purchasedTest->duration,
            'participant_name' => $purchased_test_user->user->name,
            'total_question' => array_sum(
                array_map(function ($subtest) {
                    return $subtest['settings']['number_of_questions'] ?? 0;
                }, $purchased_test_user->subtests)
            ),
            'subtests' => array_map(
                function ($subtest) {
                    $subtest_metadata = (object) [
                        'id' => $subtest['id'],
                        'order' => $subtest['order'],
                        'name' => $subtest['name'],
                        'total_score' => $subtest['totalScore'],
                        'category' => $subtest['category']
                    ];

                    return $subtest_metadata;
                },
                $purchased_test_user->subtests,
                array_keys($purchased_test_user->subtests)
            ),
        ];

        return $purchased_test;
    }
}
