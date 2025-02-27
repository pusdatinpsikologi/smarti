<?php

namespace App\Services;

use App\Models\CareerInterestTestResult;
use App\Models\InterestAndCareerTest\InterestCareerScale;
use App\Models\ParticipantPurchasedTest;
use DateTime;

class CareerInterestTestGuestService
{
    protected $myTestForGuestServices;
    protected $userServices;
    protected $careerInterstnormsService;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestForGuestServices = new MyTestForGuestService();
        $this->userServices = new UserService();
        $this->careerInterstnormsService = new CareerInterestNormsService();
    }

    public function answerIpsativeQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        string|null $likeAnswer,
        string|null $dislikeAnswer
    ) {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
                $userAnswer = (object) [
                    'most_like' => $likeAnswer,
                    'least_like' => $dislikeAnswer,
                ];
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateLikeAndDislikeIpsative(string $purchasedTestId, string $subtestId, bool $is_interruption = false)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $interest_career_code = InterestCareerScale::all()->pluck('code')->all();

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $artistic_score_like = 0;
        $business_detail_score_like = 0;
        $basic_service_score_like = 0;
        $business_systems_score_like = 0;
        $construction_repair_score_like = 0;
        $data_processing_score_like = 0;
        $financial_analysis_score_like = 0;
        $helping_score_like = 0;
        $influence_score_like = 0;
        $mechanical_score_like = 0;
        $managing_score_like = 0;
        $manual_work_score_like = 0;
        $nature_outdoor_score_like = 0;
        $personal_service_score_like = 0;
        $quality_control_score_like = 0;
        $science_score_like = 0;
        $social_facilitating_score_like = 0;
        $social_science_score_like = 0;

        $artistic_score_dislike = 0;
        $business_detail_score_dislike = 0;
        $basic_service_score_dislike = 0;
        $business_systems_score_dislike = 0;
        $construction_repair_score_dislike = 0;
        $data_processing_score_dislike = 0;
        $financial_analysis_score_dislike = 0;
        $helping_score_dislike = 0;
        $influence_score_dislike = 0;
        $mechanical_score_dislike = 0;
        $managing_score_dislike = 0;
        $manual_work_score_dislike = 0;
        $nature_outdoor_score_dislike = 0;
        $personal_service_score_dislike = 0;
        $quality_control_score_dislike = 0;
        $science_score_dislike = 0;
        $social_facilitating_score_dislike = 0;
        $social_science_score_dislike = 0;

        $ipsative_like = null;
        $ipsative_dislike = null;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer']['most_like'])) {
                    foreach ($interest_career_code as $code) {
                        if (strpos($question['choices']['userAnswer']['most_like'], $code) !== false) {
                            switch ($code) {
                                case 'AR':
                                    $artistic_score_like++;
                                    break;
                                case 'BD':
                                    $business_detail_score_like++;
                                    break;
                                case 'BV':
                                    $basic_service_score_like++;
                                    break;
                                case 'BY':
                                    $business_systems_score_like++;
                                    break;
                                case 'CR':
                                    $construction_repair_score_like++;
                                    break;
                                case 'DP':
                                    $data_processing_score_like++;
                                    break;
                                case 'FA':
                                    $financial_analysis_score_like++;
                                    break;
                                case 'HL':
                                    $helping_score_like++;
                                    break;
                                case 'IF':
                                    $influence_score_like++;
                                    break;
                                case 'MC':
                                    $mechanical_score_like++;
                                    break;
                                case 'MN':
                                    $managing_score_like++;
                                    break;
                                case 'MW':
                                    $manual_work_score_like++;
                                    break;
                                case 'NO':
                                    $nature_outdoor_score_like++;
                                    break;
                                case 'PS':
                                    $personal_service_score_like++;
                                    break;
                                case 'QC':
                                    $quality_control_score_like++;
                                    break;
                                case 'SC':
                                    $science_score_like++;
                                    break;
                                case 'SF':
                                    $social_facilitating_score_like++;
                                    break;
                                case 'SS':
                                    $social_science_score_like++;
                                    break;
                            }
                        }

                        if (strpos($question['choices']['userAnswer']['least_like'], $code) !== false) {
                            switch ($code) {
                                case 'AR':
                                    $artistic_score_dislike++;
                                    break;
                                case 'BD':
                                    $business_detail_score_dislike++;
                                    break;
                                case 'BV':
                                    $basic_service_score_dislike++;
                                    break;
                                case 'BY':
                                    $business_systems_score_dislike++;
                                    break;
                                case 'CR':
                                    $construction_repair_score_dislike++;
                                    break;
                                case 'DP':
                                    $data_processing_score_dislike++;
                                    break;
                                case 'FA':
                                    $financial_analysis_score_dislike++;
                                    break;
                                case 'HL':
                                    $helping_score_dislike++;
                                    break;
                                case 'IF':
                                    $influence_score_dislike++;
                                    break;
                                case 'MC':
                                    $mechanical_score_dislike++;
                                    break;
                                case 'MN':
                                    $managing_score_dislike++;
                                    break;
                                case 'MW':
                                    $manual_work_score_dislike++;
                                    break;
                                case 'NO':
                                    $nature_outdoor_score_dislike++;
                                    break;
                                case 'PS':
                                    $personal_service_score_dislike++;
                                    break;
                                case 'QC':
                                    $quality_control_score_dislike++;
                                    break;
                                case 'SC':
                                    $science_score_dislike++;
                                    break;
                                case 'SF':
                                    $social_facilitating_score_dislike++;
                                    break;
                                case 'SS':
                                    $social_science_score_dislike++;
                                    break;
                            }
                        }
                    }
                }
            }

            $ipsative_like = (object) [
                'AR' => $artistic_score_like,
                'BD' => $business_detail_score_like,
                'BV' => $basic_service_score_like,
                'BY' => $business_systems_score_like,
                'CR' => $construction_repair_score_like,
                'DP' => $data_processing_score_like,
                'FA' => $financial_analysis_score_like,
                'HL' => $helping_score_like,
                'IF' => $influence_score_like,
                'MC' => $mechanical_score_like,
                'MN' => $managing_score_like,
                'MW' => $manual_work_score_like,
                'NO' => $nature_outdoor_score_like,
                'PS' => $personal_service_score_like,
                'QC' => $quality_control_score_like,
                'SC' => $science_score_like,
                'SF' => $social_facilitating_score_like,
                'SS' => $social_science_score_like,
            ];

            $ipsative_dislike = (object) [
                'AR' => $artistic_score_dislike,
                'BD' => $business_detail_score_dislike,
                'BV' => $basic_service_score_dislike,
                'BY' => $business_systems_score_dislike,
                'CR' => $construction_repair_score_dislike,
                'DP' => $data_processing_score_dislike,
                'FA' => $financial_analysis_score_dislike,
                'HL' => $helping_score_dislike,
                'IF' => $influence_score_dislike,
                'MC' => $mechanical_score_dislike,
                'MN' => $managing_score_dislike,
                'MW' => $manual_work_score_dislike,
                'NO' => $nature_outdoor_score_dislike,
                'PS' => $personal_service_score_dislike,
                'QC' => $quality_control_score_dislike,
                'SC' => $science_score_dislike,
                'SF' => $social_facilitating_score_dislike,
                'SS' => $social_science_score_dislike,
            ];

            if (str_contains($subtests[$subtestKey]['measuring_instrument'], 'Activity')) {
                $subtests[$subtestKey]['act_most_like'] = $ipsative_like;
                $subtests[$subtestKey]['act_least_like'] = $ipsative_dislike;
            }

            if (str_contains($subtests[$subtestKey]['measuring_instrument'], 'Occupation')) {
                $subtests[$subtestKey]['occ_most_like'] = $ipsative_like;
                $subtests[$subtestKey]['occ_least_like'] = $ipsative_dislike;
            }
        }

        $subtests[$subtestKey]['isComplete'] = true;
        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;

        if ($is_interruption) {
            $purchased_test->is_interruption = true;
            $purchased_test->status = 'done';
            $purchased_test->actual_end_date = new DateTime('now');
        }

        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function answerNormativeActivityPerceivedQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array $likeAnswer,
        array $confidentAnswer
    ) {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
                $userAnswer = [
                    'activity' => $likeAnswer,
                    'perceived' => $confidentAnswer,
                ];

                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $userAnswer;

                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateActivityAndPerceivedNormative(string $purchasedTestId, string $subtestId, bool $is_interruption = false)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $interest_career_code = InterestCareerScale::all()->pluck('code')->all();

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $artistic_score_activity = 0;
        $business_detail_score_activity = 0;
        $basic_service_score_activity = 0;
        $business_systems_score_activity = 0;
        $construction_repair_score_activity = 0;
        $data_processing_score_activity = 0;
        $financial_analysis_score_activity = 0;
        $helping_score_activity = 0;
        $influence_score_activity = 0;
        $mechanical_score_activity = 0;
        $managing_score_activity = 0;
        $manual_work_score_activity = 0;
        $nature_outdoor_score_activity = 0;
        $personal_service_score_activity = 0;
        $quality_control_score_activity = 0;
        $science_score_activity = 0;
        $social_facilitating_score_activity = 0;
        $social_science_score_activity = 0;

        $artistic_score_perceived = 0;
        $business_detail_score_perceived = 0;
        $basic_service_score_perceived = 0;
        $business_systems_score_perceived = 0;
        $construction_repair_score_perceived = 0;
        $data_processing_score_perceived = 0;
        $financial_analysis_score_perceived = 0;
        $helping_score_perceived = 0;
        $influence_score_perceived = 0;
        $mechanical_score_perceived = 0;
        $managing_score_perceived = 0;
        $manual_work_score_perceived = 0;
        $nature_outdoor_score_perceived = 0;
        $personal_service_score_perceived = 0;
        $quality_control_score_perceived = 0;
        $science_score_perceived = 0;
        $social_facilitating_score_perceived = 0;
        $social_science_score_perceived = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer']['activity'])) {
                    foreach ($interest_career_code as $code) {
                        foreach ($question['choices']['userAnswer']['activity'] as $key => $value) {
                            if (strpos($key, $code) !== false) {
                                switch ($code) {
                                    case 'AR':
                                        $artistic_score_activity += $value;
                                        break;
                                    case 'BD':
                                        $business_detail_score_activity += $value;
                                        break;
                                    case 'BV':
                                        $basic_service_score_activity += $value;
                                        break;
                                    case 'BY':
                                        $business_systems_score_activity += $value;
                                        break;
                                    case 'CR':
                                        $construction_repair_score_activity += $value;
                                        break;
                                    case 'DP':
                                        $data_processing_score_activity += $value;
                                        break;
                                    case 'FA':
                                        $financial_analysis_score_activity += $value;
                                        break;
                                    case 'HL':
                                        $helping_score_activity += $value;
                                        break;
                                    case 'IF':
                                        $influence_score_activity += $value;
                                        break;
                                    case 'MC':
                                        $mechanical_score_activity += $value;
                                        break;
                                    case 'MN':
                                        $managing_score_activity += $value;
                                        break;
                                    case 'MW':
                                        $manual_work_score_activity += $value;
                                        break;
                                    case 'NO':
                                        $nature_outdoor_score_activity += $value;
                                        break;
                                    case 'PS':
                                        $personal_service_score_activity += $value;
                                        break;
                                    case 'QC':
                                        $quality_control_score_activity += $value;
                                        break;
                                    case 'SC':
                                        $science_score_activity += $value;
                                        break;
                                    case 'SF':
                                        $social_facilitating_score_activity += $value;
                                        break;
                                    case 'SS':
                                        $social_science_score_activity += $value;
                                        break;
                                }
                            }
                        }
                    }
                }

                if (isset($question['choices']['userAnswer']['perceived'])) {
                    foreach ($interest_career_code as $code) {
                        foreach ($question['choices']['userAnswer']['perceived'] as $key => $value) {
                            if (strpos($key, $code) !== false) {
                                switch ($code) {
                                    case 'AR':
                                        $artistic_score_perceived += $value;
                                        break;
                                    case 'BD':
                                        $business_detail_score_perceived += $value;
                                        break;
                                    case 'BV':
                                        $basic_service_score_perceived += $value;
                                        break;
                                    case 'BY':
                                        $business_systems_score_perceived += $value;
                                        break;
                                    case 'CR':
                                        $construction_repair_score_perceived += $value;
                                        break;
                                    case 'DP':
                                        $data_processing_score_perceived += $value;
                                        break;
                                    case 'FA':
                                        $financial_analysis_score_perceived += $value;
                                        break;
                                    case 'HL':
                                        $helping_score_perceived += $value;
                                        break;
                                    case 'IF':
                                        $influence_score_perceived += $value;
                                        break;
                                    case 'MC':
                                        $mechanical_score_perceived += $value;
                                        break;
                                    case 'MN':
                                        $managing_score_perceived += $value;
                                        break;
                                    case 'MW':
                                        $manual_work_score_perceived += $value;
                                        break;
                                    case 'NO':
                                        $nature_outdoor_score_perceived += $value;
                                        break;
                                    case 'PS':
                                        $personal_service_score_perceived += $value;
                                        break;
                                    case 'QC':
                                        $quality_control_score_perceived += $value;
                                        break;
                                    case 'SC':
                                        $science_score_perceived += $value;
                                        break;
                                    case 'SF':
                                        $social_facilitating_score_perceived += $value;
                                        break;
                                    case 'SS':
                                        $social_science_score_perceived += $value;
                                        break;
                                }
                            }
                        }
                    }
                }
            }

            $activity = (object) [
                'AR' => $artistic_score_activity,
                'BD' => $business_detail_score_activity,
                'BV' => $basic_service_score_activity,
                'BY' => $business_systems_score_activity,
                'CR' => $construction_repair_score_activity,
                'DP' => $data_processing_score_activity,
                'FA' => $financial_analysis_score_activity,
                'HL' => $helping_score_activity,
                'IF' => $influence_score_activity,
                'MC' => $mechanical_score_activity,
                'MN' => $managing_score_activity,
                'MW' => $manual_work_score_activity,
                'NO' => $nature_outdoor_score_activity,
                'PS' => $personal_service_score_activity,
                'QC' => $quality_control_score_activity,
                'SC' => $science_score_activity,
                'SF' => $social_facilitating_score_activity,
                'SS' => $social_science_score_activity,
            ];

            $perceived = (object) [
                'AR' => $artistic_score_perceived,
                'BD' => $business_detail_score_perceived,
                'BV' => $basic_service_score_perceived,
                'BY' => $business_systems_score_perceived,
                'CR' => $construction_repair_score_perceived,
                'DP' => $data_processing_score_perceived,
                'FA' => $financial_analysis_score_perceived,
                'HL' => $helping_score_perceived,
                'IF' => $influence_score_perceived,
                'MC' => $mechanical_score_perceived,
                'MN' => $managing_score_perceived,
                'MW' => $manual_work_score_perceived,
                'NO' => $nature_outdoor_score_perceived,
                'PS' => $personal_service_score_perceived,
                'QC' => $quality_control_score_perceived,
                'SC' => $science_score_perceived,
                'SF' => $social_facilitating_score_perceived,
                'SS' => $social_science_score_perceived,
            ];

            $subtests[$subtestKey]['activity'] = $activity;
            $subtests[$subtestKey]['perceived'] = $perceived;
        }

        $subtests[$subtestKey]['isComplete'] = true;
        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;

        if ($is_interruption) {
            $purchased_test->is_interruption = true;
            $purchased_test->status = 'done';
            $purchased_test->actual_end_date = new DateTime('now');
        }

        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function answerNormativeOccupationQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        array $likeAnswer
    ) {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $subtests = $purchased_test->subtests;

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));
        if ($subtestKey !== false) {
            $questionKey = array_search($questionId, array_column($subtests[$subtestKey]['questions'], 'id'));
            if ($questionKey !== false) {
                $subtests[$subtestKey]['questions'][$questionKey]['choices']['userAnswer'] = $likeAnswer;

                $subtests[$subtestKey]['questions'][$questionKey]['choices']['answered_at'] = new DateTime('now');
            }
        }

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateOccupationNormative(string $purchasedTestId, string $subtestId, bool $is_interruption = false)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $interest_career_code = InterestCareerScale::all()->pluck('code')->all();

        $subtestKey = array_search($subtestId, array_column($subtests, 'id'));

        $artistic_score_occupation = 0;
        $business_detail_score_occupation = 0;
        $basic_service_score_occupation = 0;
        $business_systems_score_occupation = 0;
        $construction_repair_score_occupation = 0;
        $data_processing_score_occupation = 0;
        $financial_analysis_score_occupation = 0;
        $helping_score_occupation = 0;
        $influence_score_occupation = 0;
        $mechanical_score_occupation = 0;
        $managing_score_occupation = 0;
        $manual_work_score_occupation = 0;
        $nature_outdoor_score_occupation = 0;
        $personal_service_score_occupation = 0;
        $quality_control_score_occupation = 0;
        $science_score_occupation = 0;
        $social_facilitating_score_occupation = 0;
        $social_science_score_occupation = 0;

        if ($subtestKey !== false) {
            foreach ($subtests[$subtestKey]['questions'] as $question) {
                if (isset($question['choices']['userAnswer'])) {
                    foreach ($interest_career_code as $code) {
                        foreach ($question['choices']['userAnswer'] as $key => $value) {
                            if (strpos($key, $code) !== false) {
                                switch ($code) {
                                    case 'AR':
                                        $artistic_score_occupation += $value;
                                        break;
                                    case 'BD':
                                        $business_detail_score_occupation += $value;
                                        break;
                                    case 'BV':
                                        $basic_service_score_occupation += $value;
                                        break;
                                    case 'BY':
                                        $business_systems_score_occupation += $value;
                                        break;
                                    case 'CR':
                                        $construction_repair_score_occupation += $value;
                                        break;
                                    case 'DP':
                                        $data_processing_score_occupation += $value;
                                        break;
                                    case 'FA':
                                        $financial_analysis_score_occupation += $value;
                                        break;
                                    case 'HL':
                                        $helping_score_occupation += $value;
                                        break;
                                    case 'IF':
                                        $influence_score_occupation += $value;
                                        break;
                                    case 'MC':
                                        $mechanical_score_occupation += $value;
                                        break;
                                    case 'MN':
                                        $managing_score_occupation += $value;
                                        break;
                                    case 'MW':
                                        $manual_work_score_occupation += $value;
                                        break;
                                    case 'NO':
                                        $nature_outdoor_score_occupation += $value;
                                        break;
                                    case 'PS':
                                        $personal_service_score_occupation += $value;
                                        break;
                                    case 'QC':
                                        $quality_control_score_occupation += $value;
                                        break;
                                    case 'SC':
                                        $science_score_occupation += $value;
                                        break;
                                    case 'SF':
                                        $social_facilitating_score_occupation += $value;
                                        break;
                                    case 'SS':
                                        $social_science_score_occupation += $value;
                                        break;
                                }
                            }
                        }
                    }
                }
            }

            $occupation = (object) [
                'AR' => $artistic_score_occupation,
                'BD' => $business_detail_score_occupation,
                'BV' => $basic_service_score_occupation,
                'BY' => $business_systems_score_occupation,
                'CR' => $construction_repair_score_occupation,
                'DP' => $data_processing_score_occupation,
                'FA' => $financial_analysis_score_occupation,
                'HL' => $helping_score_occupation,
                'IF' => $influence_score_occupation,
                'MC' => $mechanical_score_occupation,
                'MN' => $managing_score_occupation,
                'MW' => $manual_work_score_occupation,
                'NO' => $nature_outdoor_score_occupation,
                'PS' => $personal_service_score_occupation,
                'QC' => $quality_control_score_occupation,
                'SC' => $science_score_occupation,
                'SF' => $social_facilitating_score_occupation,
                'SS' => $social_science_score_occupation,
            ];

            $subtests[$subtestKey]['occupation'] = $occupation;
        }

        $subtests[$subtestKey]['isComplete'] = true;
        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = $purchased_test->participant->name;

        if ($is_interruption) {
            $purchased_test->is_interruption = true;
            $purchased_test->status = 'done';
            $purchased_test->actual_end_date = new DateTime('now');
        }
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestForGuestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateAllCareerInterestScore(string $purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

        $name = $purchased_test->participant->name;
        $age = $this->userServices->getParticipantAge($purchased_test->participant->birthdate);
        $gender = $purchased_test->participant->gender;
        $education = $purchased_test->participant->education;

        $activity_tscores = $this->getNormativeActivityAnswers($purchasedTestId, $gender);
        $perceived_tscores = $this->getNormativePerceivedAnswers($purchasedTestId, $gender);
        $occupation_tscores = $this->getNormativeOccupationAnswers($purchasedTestId, $gender);
        $deviation_scores = $this->getDeviationScore($activity_tscores, $perceived_tscores);
        $general_norms_scores = $this->getGeneralNormScores($purchasedTestId);
        $gender_norms_scores = $this->getGenderNormScores($purchasedTestId, $gender);

        $ipsative_scores = $this->getIpsaptivScore($purchasedTestId);
        $dimension_scores = $this->getDimensionScores($purchasedTestId, $gender);
        $validity_of_answers = $this->getValidityOfAnswers($purchasedTestId);
        $consistency_of_answers = $this->getConsistenceyOfAnswer($purchasedTestId);

        $interest_career_scale = InterestCareerScale::all();

        $normative_profile = $interest_career_scale
            ->map(function ($item) use (
                $activity_tscores,
                $perceived_tscores,
                $occupation_tscores,
                $deviation_scores,
                $general_norms_scores,
                $gender_norms_scores
            ) {
                return (object) [
                    'id' => $item->app_id,
                    'code' => $item->code,
                    'name' => $item->name,
                    'activity_score' => $activity_tscores[$item->code],
                    'perceived_score' => $perceived_tscores[$item->code],
                    'occupation_score' => $occupation_tscores[$item->code],
                    'deviation_score' => $deviation_scores[$item->code],
                    'general_norms_score' => $general_norms_scores[$item->code],
                    'gender_norms_score' => $gender_norms_scores[$item->code],
                ];
            })
            ->all();

        $new_career_interest_test_result = CareerInterestTestResult::query()->create([
            'name' => $name,
            'age' => $age,
            'gender' => $gender,
            'education' => $education,
            'normative_profile' => $normative_profile,
            'ipsative_profile' => $ipsative_scores,
            'dimension_profile' => $dimension_scores,
            'validity_of_answer' => $validity_of_answers,
            'consistency_of_answer' => $consistency_of_answers,
            'created_by' => $name,
        ]);

        $purchased_test->status = 'done';
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->actual_end_date = new DateTime('now');
        $purchased_test->save();

        $new_career_interest_test_result->participantPurchasedTest()->associate($purchased_test->id);
        $new_career_interest_test_result->save();

        return $new_career_interest_test_result;
    }

    public function getDeviationScore($activity_tscores, $perceived_tscores)
    {
        $deviation_score = [
            'AR' => $activity_tscores['AR'] - $perceived_tscores['AR'],
            'BD' => $activity_tscores['BD'] - $perceived_tscores['BD'],
            'BV' => $activity_tscores['BV'] - $perceived_tscores['BV'],
            'BY' => $activity_tscores['BY'] - $perceived_tscores['BY'],
            'CR' => $activity_tscores['CR'] - $perceived_tscores['CR'],
            'DP' => $activity_tscores['DP'] - $perceived_tscores['DP'],
            'FA' => $activity_tscores['FA'] - $perceived_tscores['FA'],
            'HL' => $activity_tscores['HL'] - $perceived_tscores['HL'],
            'IF' => $activity_tscores['IF'] - $perceived_tscores['IF'],
            'MC' => $activity_tscores['MC'] - $perceived_tscores['MC'],
            'MN' => $activity_tscores['MN'] - $perceived_tscores['MN'],
            'MW' => $activity_tscores['MW'] - $perceived_tscores['MW'],
            'NO' => $activity_tscores['NO'] - $perceived_tscores['NO'],
            'PS' => $activity_tscores['PS'] - $perceived_tscores['PS'],
            'QC' => $activity_tscores['QC'] - $perceived_tscores['QC'],
            'SC' => $activity_tscores['SC'] - $perceived_tscores['SC'],
            'SF' => $activity_tscores['SF'] - $perceived_tscores['SF'],
            'SS' => $activity_tscores['SS'] - $perceived_tscores['SS'],
        ];

        return $deviation_score;
    }

    public function getNormativeActivityAnswers(string $purchasedTestId, string $gender)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $third_subtest = $subtests[2];
        $activity_scores = $third_subtest['activity'];

        $AR_score = 0;
        $BD_score = 0;
        $BV_score = 0;
        $BY_score = 0;
        $CR_score = 0;
        $DP_score = 0;
        $FA_score = 0;
        $HL_score = 0;
        $IF_score = 0;
        $MC_score = 0;
        $MN_score = 0;
        $MW_score = 0;
        $NO_score = 0;
        $PS_score = 0;
        $QC_score = 0;
        $SC_score = 0;
        $SF_score = 0;
        $SS_score = 0;

        foreach ($activity_scores as $key => $value) {
            switch ($key) {
                case 'AR':
                    $AR_score = $this->careerInterstnormsService->getArtisticTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'BD':
                    $BD_score = $this->careerInterstnormsService->getBusinessDetailTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'BV':
                    $BV_score = $this->careerInterstnormsService->getBasicServiceTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'BY':
                    $BY_score = $this->careerInterstnormsService->getBusinessSystemTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'CR':
                    $CR_score = $this->careerInterstnormsService->getConstructionRepairTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'DP':
                    $DP_score = $this->careerInterstnormsService->getDataProcessingTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'FA':
                    $FA_score = $this->careerInterstnormsService->getFinancialAnalysisTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'HL':
                    $HL_score = $this->careerInterstnormsService->getHelpingTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'IF':
                    $IF_score = $this->careerInterstnormsService->getInfluenceTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'MC':
                    $MC_score = $this->careerInterstnormsService->getMechanicalTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'MN':
                    $MN_score = $this->careerInterstnormsService->getManagingTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'MW':
                    $MW_score = $this->careerInterstnormsService->getManualWorkTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'NO':
                    $NO_score = $this->careerInterstnormsService->getNatureOutdoorTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'PS':
                    $PS_score = $this->careerInterstnormsService->getPersonalServiceTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'QC':
                    $QC_score = $this->careerInterstnormsService->getQualityControlTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'SC':
                    $SC_score = $this->careerInterstnormsService->getScienceTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'SF':
                    $SF_score = $this->careerInterstnormsService->getSocialFacilitatingTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
                case 'SS':
                    $SS_score = $this->careerInterstnormsService->getSocialScienceTScore(
                        $gender,
                        $value,
                        'ap_raw',
                        'ap_t_score'
                    );
                    break;
            }
        }

        return [
            'AR' => $AR_score,
            'BD' => $BD_score,
            'BV' => $BV_score,
            'BY' => $BY_score,
            'CR' => $CR_score,
            'DP' => $DP_score,
            'FA' => $FA_score,
            'HL' => $HL_score,
            'IF' => $IF_score,
            'MC' => $MC_score,
            'MN' => $MN_score,
            'MW' => $MW_score,
            'NO' => $NO_score,
            'PS' => $PS_score,
            'QC' => $QC_score,
            'SC' => $SC_score,
            'SF' => $SF_score,
            'SS' => $SS_score,
        ];
    }

    public function getNormativePerceivedAnswers(string $purchasedTestId, string $gender)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $third_subtest = $subtests[2];
        $perceived_scores = $third_subtest['perceived'];

        $AR_score = 0;
        $BD_score = 0;
        $BV_score = 0;
        $BY_score = 0;
        $CR_score = 0;
        $DP_score = 0;
        $FA_score = 0;
        $HL_score = 0;
        $IF_score = 0;
        $MC_score = 0;
        $MN_score = 0;
        $MW_score = 0;
        $NO_score = 0;
        $PS_score = 0;
        $QC_score = 0;
        $SC_score = 0;
        $SF_score = 0;
        $SS_score = 0;

        foreach ($perceived_scores as $key => $value) {
            switch ($key) {
                case 'AR':
                    $AR_score = $this->careerInterstnormsService->getArtisticTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'BD':
                    $BD_score = $this->careerInterstnormsService->getBusinessDetailTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'BV':
                    $BV_score = $this->careerInterstnormsService->getBasicServiceTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'BY':
                    $BY_score = $this->careerInterstnormsService->getBusinessSystemTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'CR':
                    $CR_score = $this->careerInterstnormsService->getConstructionRepairTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'DP':
                    $DP_score = $this->careerInterstnormsService->getDataProcessingTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'FA':
                    $FA_score = $this->careerInterstnormsService->getFinancialAnalysisTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'HL':
                    $HL_score = $this->careerInterstnormsService->getHelpingTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'IF':
                    $IF_score = $this->careerInterstnormsService->getInfluenceTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'MC':
                    $MC_score = $this->careerInterstnormsService->getMechanicalTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'MN':
                    $MN_score = $this->careerInterstnormsService->getManagingTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'MW':
                    $MW_score = $this->careerInterstnormsService->getManualWorkTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'NO':
                    $NO_score = $this->careerInterstnormsService->getNatureOutdoorTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'PS':
                    $PS_score = $this->careerInterstnormsService->getPersonalServiceTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'QC':
                    $QC_score = $this->careerInterstnormsService->getQualityControlTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'SC':
                    $SC_score = $this->careerInterstnormsService->getScienceTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'SF':
                    $SF_score = $this->careerInterstnormsService->getSocialFacilitatingTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
                case 'SS':
                    $SS_score = $this->careerInterstnormsService->getSocialScienceTScore(
                        $gender,
                        $value,
                        'pc_raw',
                        'pc_t_score'
                    );
                    break;
            }
        }

        return [
            'AR' => $AR_score,
            'BD' => $BD_score,
            'BV' => $BV_score,
            'BY' => $BY_score,
            'CR' => $CR_score,
            'DP' => $DP_score,
            'FA' => $FA_score,
            'HL' => $HL_score,
            'IF' => $IF_score,
            'MC' => $MC_score,
            'MN' => $MN_score,
            'MW' => $MW_score,
            'NO' => $NO_score,
            'PS' => $PS_score,
            'QC' => $QC_score,
            'SC' => $SC_score,
            'SF' => $SF_score,
            'SS' => $SS_score,
        ];
    }

    public function getNormativeOccupationAnswers(string $purchasedTestId, string $gender)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $fourth_subtest = $subtests[3];

        $occupation_scores = $fourth_subtest['occupation'];

        $AR_score = 0;
        $BD_score = 0;
        $BV_score = 0;
        $BY_score = 0;
        $CR_score = 0;
        $DP_score = 0;
        $FA_score = 0;
        $HL_score = 0;
        $IF_score = 0;
        $MC_score = 0;
        $MN_score = 0;
        $MW_score = 0;
        $NO_score = 0;
        $PS_score = 0;
        $QC_score = 0;
        $SC_score = 0;
        $SF_score = 0;
        $SS_score = 0;

        foreach ($occupation_scores as $key => $value) {
            switch ($key) {
                case 'AR':
                    $AR_score = $this->careerInterstnormsService->getArtisticTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'BD':
                    $BD_score = $this->careerInterstnormsService->getBusinessDetailTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'BV':
                    $BV_score = $this->careerInterstnormsService->getBasicServiceTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'BY':
                    $BY_score = $this->careerInterstnormsService->getBusinessSystemTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'CR':
                    $CR_score = $this->careerInterstnormsService->getConstructionRepairTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'DP':
                    $DP_score = $this->careerInterstnormsService->getDataProcessingTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'FA':
                    $FA_score = $this->careerInterstnormsService->getFinancialAnalysisTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'HL':
                    $HL_score = $this->careerInterstnormsService->getHelpingTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'IF':
                    $IF_score = $this->careerInterstnormsService->getInfluenceTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'MC':
                    $MC_score = $this->careerInterstnormsService->getMechanicalTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'MN':
                    $MN_score = $this->careerInterstnormsService->getManagingTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'MW':
                    $MW_score = $this->careerInterstnormsService->getManualWorkTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'NO':
                    $NO_score = $this->careerInterstnormsService->getNatureOutdoorTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'PS':
                    $PS_score = $this->careerInterstnormsService->getPersonalServiceTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'QC':
                    $QC_score = $this->careerInterstnormsService->getQualityControlTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'SC':
                    $SC_score = $this->careerInterstnormsService->getScienceTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'SF':
                    $SF_score = $this->careerInterstnormsService->getSocialFacilitatingTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
                case 'SS':
                    $SS_score = $this->careerInterstnormsService->getSocialScienceTScore(
                        $gender,
                        $value,
                        'op_raw',
                        'op_t_score'
                    );
                    break;
            }
        }

        return [
            'AR' => $AR_score,
            'BD' => $BD_score,
            'BV' => $BV_score,
            'BY' => $BY_score,
            'CR' => $CR_score,
            'DP' => $DP_score,
            'FA' => $FA_score,
            'HL' => $HL_score,
            'IF' => $IF_score,
            'MC' => $MC_score,
            'MN' => $MN_score,
            'MW' => $MW_score,
            'NO' => $NO_score,
            'PS' => $PS_score,
            'QC' => $QC_score,
            'SC' => $SC_score,
            'SF' => $SF_score,
            'SS' => $SS_score,
        ];
    }

    public function getSumActivityPerceivedOccupationNormative(string $purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $third_subtest = $subtests[2];
        $activity_scores = $third_subtest['activity'];
        $perceived_scores = $third_subtest['perceived'];

        $fourth_subtest = $subtests[3];
        $occupation_scores = $fourth_subtest['occupation'];

        $sum_all_scores = [
            'AR' => $activity_scores['AR'] + $perceived_scores['AR'] + $occupation_scores['AR'],
            'BD' => $activity_scores['BD'] + $perceived_scores['BD'] + $occupation_scores['BD'],
            'BV' => $activity_scores['BV'] + $perceived_scores['BV'] + $occupation_scores['BV'],
            'BY' => $activity_scores['BY'] + $perceived_scores['BY'] + $occupation_scores['BY'],
            'CR' => $activity_scores['CR'] + $perceived_scores['CR'] + $occupation_scores['CR'],
            'DP' => $activity_scores['DP'] + $perceived_scores['DP'] + $occupation_scores['DP'],
            'FA' => $activity_scores['FA'] + $perceived_scores['FA'] + $occupation_scores['FA'],
            'HL' => $activity_scores['HL'] + $perceived_scores['HL'] + $occupation_scores['HL'],
            'IF' => $activity_scores['IF'] + $perceived_scores['IF'] + $occupation_scores['IF'],
            'MC' => $activity_scores['MC'] + $perceived_scores['MC'] + $occupation_scores['MC'],
            'MN' => $activity_scores['MN'] + $perceived_scores['MN'] + $occupation_scores['MN'],
            'MW' => $activity_scores['MW'] + $perceived_scores['MW'] + $occupation_scores['MW'],
            'NO' => $activity_scores['NO'] + $perceived_scores['NO'] + $occupation_scores['NO'],
            'PS' => $activity_scores['PS'] + $perceived_scores['PS'] + $occupation_scores['PS'],
            'QC' => $activity_scores['QC'] + $perceived_scores['QC'] + $occupation_scores['QC'],
            'SC' => $activity_scores['SC'] + $perceived_scores['SC'] + $occupation_scores['SC'],
            'SF' => $activity_scores['SF'] + $perceived_scores['SF'] + $occupation_scores['SF'],
            'SS' => $activity_scores['SS'] + $perceived_scores['SS'] + $occupation_scores['SS'],
        ];

        return $sum_all_scores;
    }

    public function getGeneralNormScores($purchasedTestId)
    {
        $sum_all_scores = $this->getSumActivityPerceivedOccupationNormative($purchasedTestId);

        $AR_score = 0;
        $BD_score = 0;
        $BV_score = 0;
        $BY_score = 0;
        $CR_score = 0;
        $DP_score = 0;
        $FA_score = 0;
        $HL_score = 0;
        $IF_score = 0;
        $MC_score = 0;
        $MN_score = 0;
        $MW_score = 0;
        $NO_score = 0;
        $PS_score = 0;
        $QC_score = 0;
        $SC_score = 0;
        $SF_score = 0;
        $SS_score = 0;

        foreach ($sum_all_scores as $key => $value) {
            switch ($key) {
                case 'AR':
                    $AR_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'ar_raw',
                        'ar_t_score'
                    );
                    break;
                case 'BD':
                    $BD_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'bd_raw',
                        'bd_t_score'
                    );
                    break;
                case 'BV':
                    $BV_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'bv_raw',
                        'bv_t_score'
                    );
                    break;
                case 'BY':
                    $BY_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'by_raw',
                        'by_t_score'
                    );
                    break;
                case 'CR':
                    $CR_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'cr_raw',
                        'cr_t_score'
                    );
                    break;
                case 'DP':
                    $DP_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'dp_raw',
                        'dp_t_score'
                    );
                    break;
                case 'FA':
                    $FA_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'fa_raw',
                        'fa_t_score'
                    );
                    break;
                case 'HL':
                    $HL_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'hl_raw',
                        'hl_t_score'
                    );
                    break;
                case 'IF':
                    $IF_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'if_raw',
                        'if_t_score'
                    );
                    break;
                case 'MC':
                    $MC_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'mc_raw',
                        'mc_t_score'
                    );
                    break;
                case 'MN':
                    $MN_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'mn_raw',
                        'mn_t_score'
                    );
                    break;
                case 'MW':
                    $MW_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'mw_raw',
                        'mw_t_score'
                    );
                    break;
                case 'NO':
                    $NO_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'no_raw',
                        'no_t_score'
                    );
                    break;
                case 'PS':
                    $PS_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'ps_raw',
                        'ps_t_score'
                    );
                    break;
                case 'QC':
                    $QC_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'qc_raw',
                        'qc_t_score'
                    );
                    break;
                case 'SC':
                    $SC_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'sc_raw',
                        'sc_t_score'
                    );
                    break;
                case 'SF':
                    $SF_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'sf_raw',
                        'sf_t_score'
                    );
                    break;
                case 'SS':
                    $SS_score = $this->careerInterstnormsService->getCompositeTScore(
                        'Umum',
                        $value,
                        'ss_raw',
                        'ss_t_score'
                    );
                    break;
            }
        }

        return [
            'AR' => $AR_score,
            'BD' => $BD_score,
            'BV' => $BV_score,
            'BY' => $BY_score,
            'CR' => $CR_score,
            'DP' => $DP_score,
            'FA' => $FA_score,
            'HL' => $HL_score,
            'IF' => $IF_score,
            'MC' => $MC_score,
            'MN' => $MN_score,
            'MW' => $MW_score,
            'NO' => $NO_score,
            'PS' => $PS_score,
            'QC' => $QC_score,
            'SC' => $SC_score,
            'SF' => $SF_score,
            'SS' => $SS_score,
        ];
    }

    public function getGenderNormScores($purchasedTestId, $gender)
    {
        $sum_all_scores = $this->getSumActivityPerceivedOccupationNormative($purchasedTestId);

        $AR_score = 0;
        $BD_score = 0;
        $BV_score = 0;
        $BY_score = 0;
        $CR_score = 0;
        $DP_score = 0;
        $FA_score = 0;
        $HL_score = 0;
        $IF_score = 0;
        $MC_score = 0;
        $MN_score = 0;
        $MW_score = 0;
        $NO_score = 0;
        $PS_score = 0;
        $QC_score = 0;
        $SC_score = 0;
        $SF_score = 0;
        $SS_score = 0;

        foreach ($sum_all_scores as $key => $value) {
            switch ($key) {
                case 'AR':
                    $AR_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'ar_raw',
                        'ar_t_score'
                    );
                    break;
                case 'BD':
                    $BD_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'bd_raw',
                        'bd_t_score'
                    );
                    break;
                case 'BV':
                    $BV_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'bv_raw',
                        'bv_t_score'
                    );
                    break;
                case 'BY':
                    $BY_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'by_raw',
                        'by_t_score'
                    );
                    break;
                case 'CR':
                    $CR_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'cr_raw',
                        'cr_t_score'
                    );
                    break;
                case 'DP':
                    $DP_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'dp_raw',
                        'dp_t_score'
                    );
                    break;
                case 'FA':
                    $FA_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'fa_raw',
                        'fa_t_score'
                    );
                    break;
                case 'HL':
                    $HL_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'hl_raw',
                        'hl_t_score'
                    );
                    break;
                case 'IF':
                    $IF_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'if_raw',
                        'if_t_score'
                    );
                    break;
                case 'MC':
                    $MC_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'mc_raw',
                        'mc_t_score'
                    );
                    break;
                case 'MN':
                    $MN_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'mn_raw',
                        'mn_t_score'
                    );
                    break;
                case 'MW':
                    $MW_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'mw_raw',
                        'mw_t_score'
                    );
                    break;
                case 'NO':
                    $NO_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'no_raw',
                        'no_t_score'
                    );
                    break;
                case 'PS':
                    $PS_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'ps_raw',
                        'ps_t_score'
                    );
                    break;
                case 'QC':
                    $QC_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'qc_raw',
                        'qc_t_score'
                    );
                    break;
                case 'SC':
                    $SC_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'sc_raw',
                        'sc_t_score'
                    );
                    break;
                case 'SF':
                    $SF_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'sf_raw',
                        'sf_t_score'
                    );
                    break;
                case 'SS':
                    $SS_score = $this->careerInterstnormsService->getCompositeTScore(
                        $gender,
                        $value,
                        'ss_raw',
                        'ss_t_score'
                    );
                    break;
            }
        }

        return [
            'AR' => $AR_score,
            'BD' => $BD_score,
            'BV' => $BV_score,
            'BY' => $BY_score,
            'CR' => $CR_score,
            'DP' => $DP_score,
            'FA' => $FA_score,
            'HL' => $HL_score,
            'IF' => $IF_score,
            'MC' => $MC_score,
            'MN' => $MN_score,
            'MW' => $MW_score,
            'NO' => $NO_score,
            'PS' => $PS_score,
            'QC' => $QC_score,
            'SC' => $SC_score,
            'SF' => $SF_score,
            'SS' => $SS_score,
        ];
    }

    public function getIpsaptivScore($purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $first_subtest = $subtests[0];
        $second_subtest = $subtests[1];

        $acc_most_like = $first_subtest['act_most_like'];
        $acc_least_like = $first_subtest['act_least_like'];

        $occ_most_like = $second_subtest['occ_most_like'];
        $occ_least_like = $second_subtest['occ_least_like'];

        $interest_most_like = [
            'AR' => $acc_most_like['AR'] + $occ_most_like['AR'],
            'BD' => $acc_most_like['BD'] + $occ_most_like['BD'],
            'BV' => $acc_most_like['BV'] + $occ_most_like['BV'],
            'BY' => $acc_most_like['BY'] + $occ_most_like['BY'],
            'CR' => $acc_most_like['CR'] + $occ_most_like['CR'],
            'DP' => $acc_most_like['DP'] + $occ_most_like['DP'],
            'FA' => $acc_most_like['FA'] + $occ_most_like['FA'],
            'HL' => $acc_most_like['HL'] + $occ_most_like['HL'],
            'IF' => $acc_most_like['IF'] + $occ_most_like['IF'],
            'MC' => $acc_most_like['MC'] + $occ_most_like['MC'],
            'MN' => $acc_most_like['MN'] + $occ_most_like['MN'],
            'MW' => $acc_most_like['MW'] + $occ_most_like['MW'],
            'NO' => $acc_most_like['NO'] + $occ_most_like['NO'],
            'PS' => $acc_most_like['PS'] + $occ_most_like['PS'],
            'QC' => $acc_most_like['QC'] + $occ_most_like['QC'],
            'SC' => $acc_most_like['SC'] + $occ_most_like['SC'],
            'SF' => $acc_most_like['SF'] + $occ_most_like['SF'],
            'SS' => $acc_most_like['SS'] + $occ_most_like['SS'],
        ];

        $interest_least_like = [
            'AR' => $acc_least_like['AR'] + $occ_least_like['AR'],
            'BD' => $acc_least_like['BD'] + $occ_least_like['BD'],
            'BV' => $acc_least_like['BV'] + $occ_least_like['BV'],
            'BY' => $acc_least_like['BY'] + $occ_least_like['BY'],
            'CR' => $acc_least_like['CR'] + $occ_least_like['CR'],
            'DP' => $acc_least_like['DP'] + $occ_least_like['DP'],
            'FA' => $acc_least_like['FA'] + $occ_least_like['FA'],
            'HL' => $acc_least_like['HL'] + $occ_least_like['HL'],
            'IF' => $acc_least_like['IF'] + $occ_least_like['IF'],
            'MC' => $acc_least_like['MC'] + $occ_least_like['MC'],
            'MN' => $acc_least_like['MN'] + $occ_least_like['MN'],
            'MW' => $acc_least_like['MW'] + $occ_least_like['MW'],
            'NO' => $acc_least_like['NO'] + $occ_least_like['NO'],
            'PS' => $acc_least_like['PS'] + $occ_least_like['PS'],
            'QC' => $acc_least_like['QC'] + $occ_least_like['QC'],
            'SC' => $acc_least_like['SC'] + $occ_least_like['SC'],
            'SF' => $acc_least_like['SF'] + $occ_least_like['SF'],
            'SS' => $acc_least_like['SS'] + $occ_least_like['SS'],
        ];

        $ipsative_score = [
            'AR' => $interest_most_like['AR'] - $interest_least_like['AR'],
            'BD' => $interest_most_like['BD'] - $interest_least_like['BD'],
            'BV' => $interest_most_like['BV'] - $interest_least_like['BV'],
            'BY' => $interest_most_like['BY'] - $interest_least_like['BY'],
            'CR' => $interest_most_like['CR'] - $interest_least_like['CR'],
            'DP' => $interest_most_like['DP'] - $interest_least_like['DP'],
            'FA' => $interest_most_like['FA'] - $interest_least_like['FA'],
            'HL' => $interest_most_like['HL'] - $interest_least_like['HL'],
            'IF' => $interest_most_like['IF'] - $interest_least_like['IF'],
            'MC' => $interest_most_like['MC'] - $interest_least_like['MC'],
            'MN' => $interest_most_like['MN'] - $interest_least_like['MN'],
            'MW' => $interest_most_like['MW'] - $interest_least_like['MW'],
            'NO' => $interest_most_like['NO'] - $interest_least_like['NO'],
            'PS' => $interest_most_like['PS'] - $interest_least_like['PS'],
            'QC' => $interest_most_like['QC'] - $interest_least_like['QC'],
            'SC' => $interest_most_like['SC'] - $interest_least_like['SC'],
            'SF' => $interest_most_like['SF'] - $interest_least_like['SF'],
            'SS' => $interest_most_like['SS'] - $interest_least_like['SS'],
        ];

        return $ipsative_score;
    }

    public function getDimensionScores($purchasedTestId, $gender)
    {
        $composite_raw_scores = $this->getSumActivityPerceivedOccupationNormative($purchasedTestId);

        $people_scores = $this->getPeopleDimensionScores(
            $composite_raw_scores['HL'],
            $composite_raw_scores['SF'],
            $composite_raw_scores['MN'],
            $composite_raw_scores['AR']
        );

        $things_scores = $this->getThingsDimensionScores(
            $composite_raw_scores['DP'],
            $composite_raw_scores['MC'],
            $composite_raw_scores['BD'],
            $composite_raw_scores['NO']
        );

        $ideas_scores = $this->getIdeasDimensionScores(
            $composite_raw_scores['AR'],
            $composite_raw_scores['NO'],
            $composite_raw_scores['MC'],
            $composite_raw_scores['HL']
        );

        $data_scores = $this->getDataDimensionScores(
            $composite_raw_scores['MN'],
            $composite_raw_scores['BD'],
            $composite_raw_scores['SF'],
            $composite_raw_scores['DP']
        );

        $high_prestige_scores = $this->getHighPrestigeDimensionScores(
            $composite_raw_scores['IF'],
            $composite_raw_scores['FA'],
            $composite_raw_scores['BY'],
            $composite_raw_scores['SS'],
            $composite_raw_scores['SC']
        );

        $low_prestige_scores = $this->getLowPrestigeDimensionScores(
            $composite_raw_scores['MW'],
            $composite_raw_scores['QC'],
            $composite_raw_scores['CR'],
            $composite_raw_scores['PS'],
            $composite_raw_scores['BV']
        );

        return [
            (object) [
                'name' => 'People',
                'description' => 'Ketertarikan pada pekerjaan yang berkaitan dengan Orang, yaitu melibatkan interaksi
langsung dengan orang lain (membantu, melayani, memotivasi, menghibur orang lain).',
                'scores' => $people_scores,
            ],
            (object) [
                'name' => 'Things',
                'description' => 'Ketertarikan pada pekerjaan yang berkaitan dengan Benda, yaitu melibatkan mesin,
material, alat, maupun proses fisik dan biologis (menciptakan, memperbaiki suatu benda).',
                'scores' => $things_scores,
            ],
            (object) [
                'name' => 'Ideas',
                'description' => 'Ketertarikan pada pekerjaan yang berkaitan dengan Ide/gagasan, yaitu bekerja dengan
ide/gagasan, mendalami teori, pengetahuan, dan mengeksplorasi berbagai cara baru
untuk mengekspresikan diri melalui kata-kata, musik, dan lain-lain.',
                'scores' => $ideas_scores,
            ],
            (object) [
                'name' => 'Data',
                'description' => 'Ketertarikan pada pekerjaan yang berkaitan dengan Data, yaitu melibatkan data,
angka, dan fakta (mencatat, memverifikasi, menganalisis, merapikan data).',
                'scores' => $data_scores,
            ],
            (object) [
                'name' => 'High Prestige',
                'description' => 'Keterarikan pada pekerjaan yang dianggap Bergengsi tinggi karena berdampak besar
bagi masyarakat dan membutuhkan tingkat pendidikan yang tinggi.',
                'scores' => $high_prestige_scores,
            ],
            (object) [
                'name' => 'Low Prestige',
                'description' => 'Ketertarikan untuk bekerja pada bidang yang dipersepsi memiliki tanggung jawab dan
tingkat kesulitan yang rendah serta hanya membutuhkan pelatihan dan pendidikan yang minimal.',
                'scores' => $low_prestige_scores,
            ],
        ];
    }

    public function getPeopleDimensionScores(
        $helping_score,
        $social_facilitating_score,
        $managing_score,
        $artistic_score
    ) {
        $first_scale = 0.55 * ($helping_score + $social_facilitating_score);
        $second_scale = 0.541 * ($managing_score + $artistic_score);

        $people_dimension_formula = round((($first_scale + $second_scale) / 196.38) * 100);

        return $people_dimension_formula;
    }

    public function getThingsDimensionScores(
        $data_processing_score,
        $mechanical_score,
        $business_details_score,
        $nature_outdoor_score
    ) {
        $first_scale = 0.567 * ($data_processing_score + $mechanical_score);
        $second_scale = 0.491 * ($business_details_score + $nature_outdoor_score);

        $things_dimension_formula = round((($first_scale + $second_scale) / 190.44) * 100);

        return $things_dimension_formula;
    }

    public function getIdeasDimensionScores($artistic_score, $nature_outdoor_score, $mechanical_score, $helping_score)
    {
        $first_scale = 0.553 * ($artistic_score + $nature_outdoor_score);
        $second_scale = 0.558 * ($mechanical_score + $helping_score);

        $ideas_dimension_formula = round((($first_scale + $second_scale) / 199.98) * 100);

        return $ideas_dimension_formula;
    }

    public function getDataDimensionScores(
        $managing_score,
        $business_detail_score,
        $social_facilitating_score,
        $data_processing_score
    ) {
        $first_scale = 0.546 * ($managing_score + $business_detail_score);
        $second_scale = 0.503 * ($social_facilitating_score + $data_processing_score);

        $ideas_dimension_formula = round((($first_scale + $second_scale) / 188.82) * 100);

        return $ideas_dimension_formula;
    }

    public function getHighPrestigeDimensionScores(
        $influence_score,
        $financial_analysis_score,
        $business_systems_score,
        $social_science_score,
        $science_score
    ) {
        $first_scale = 0.28 * $influence_score;
        $second_scale =
            0.801 * ($financial_analysis_score + $business_systems_score + $social_science_score + $science_score);

        $high_prestige_dimension_formula = round((($first_scale + $second_scale) / 313.56) * 100);

        return $high_prestige_dimension_formula;
    }

    public function getLowPrestigeDimensionScores(
        $manual_work_score,
        $quality_control_score,
        $construction_repair_score,
        $personal_service_score,
        $basic_service_score
    ) {
        $first_scale = 0.24 * $manual_work_score;
        $second_scale =
            0.806 *
            ($quality_control_score + $construction_repair_score + $personal_service_score + $basic_service_score);

        $high_prestige_dimension_formula = round((($first_scale + $second_scale) / 311.76) * 100);

        return $high_prestige_dimension_formula;
    }

    public function getValidityOfAnswers($purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $third_subtest = $subtests[2];
        $forth_subtest = $subtests[3];

        $first_validity = null;
        foreach ($third_subtest['questions'] as $question) {
            if (isset($question['choices']['userAnswer'])) {
                foreach ($question['choices']['userAnswer'] as $value) {
                    if (isset($question['choices']['userAnswer']['activity'])) {
                        foreach ($question['choices']['userAnswer']['activity'] as $key => $value) {
                            if (str_contains($key, 'validasi')) {
                                $first_validity = $value;
                            }
                        }
                    }
                }
            }
        }

        $second_validity = null;
        foreach ($forth_subtest['questions'] as $question) {
            if (isset($question['choices']['userAnswer'])) {
                foreach ($question['choices']['userAnswer'] as $key => $value) {
                    if (str_contains($key, 'validasi')) {
                        $second_validity = $value;
                    }
                }
            }
        }

        if ($first_validity === '4' && $second_validity === '2') {
            return "Item pertama yang dipilih: $first_validity, Item kedua yang dipilih: $second_validity. Hasil: Peserta mengerjakan tes dengan sungguh-sungguh dan memahami instruksi dengan tepat.";
        }

        if ($first_validity === '4' || $first_validity === '2') {
            return "Item pertama yang dipilih: $first_validity, Item kedua yang dipilih: $second_validity. Hasil: Peserta cukup sungguh-sungguh mengerjakan tes. Masih terdapat kekeliruan dalam memahami instruksi pengerjaan.";
        }

        if ($first_validity !== '4' && $second_validity !== '2') {
            return "Item pertama yang dipilih: $first_validity, Item kedua yang dipilih: $second_validity. Hasil: Peserta tidak secara sungguh-sungguh mengerjakan tes.";
        }
    }

    public function getConsistenceyOfAnswer($purchasedTestId)
    {
        $purchased_test = ParticipantPurchasedTest::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;

        $forth_subtest = $subtests[3];

        $consistency_of_answers = [];
        foreach ($forth_subtest['questions'] as $question) {
            if (isset($question['choices']['userAnswer'])) {
                foreach ($question['choices']['userAnswer'] as $key => $answer) {
                    if (str_contains($key, 'PL02')) {
                        $consistency_of_answers[] = ['item_code' => $key, 'answer' => $answer];
                    }
                }
            }
        }

        $counts = [];
        foreach ($consistency_of_answers as $item) {
            $id = $item['item_code'];
            $value = $item['answer'];
            $counts[$id][$value] = ($counts[$id][$value] ?? 0) + 1;
        }

        $results = [];
        foreach ($counts as $id => $values) {
            $results[$id] = array_reduce($values, fn($carry, $count) => $carry || $count > 1, false) ? 1 : 0;
        }

        $same_item = array_sum($results);

        if ($same_item === 0) {
            return "Jumlah Item yang sama: $same_item, Hasil: Sangat Rendah";
        } elseif ($same_item > 0 && $same_item <= 2) {
            return "Jumlah Item yang sama: $same_item, Hasil: Rendah";
        } elseif ($same_item > 2 && $same_item <= 4) {
            return "Jumlah Item yang sama: $same_item, Hasil: Sedang";
        } else {
            return "Jumlah Item yang sama: $same_item, Hasil: Tinggi";
        }
    }
}
