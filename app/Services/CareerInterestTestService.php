<?php

namespace App\Services;

use App\Models\InterestAndCareerTest\InterestCareerScale;
use App\Models\PurchasedTestUser;
use DateTime;
use Illuminate\Support\Facades\Auth;

class CareerInterestTestService
{
    protected $myTestServices;
    protected $userServices;

    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
        $this->userServices = new UserService();
    }

    public function answerIpsativeQuestion(
        string $purchasedTestId,
        string $subtestId,
        string $questionId,
        string $likeAnswer,
        string $dislikeAnswer
    ) {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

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
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateLikeAndDislikeIpsative(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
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

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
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
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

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
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateActivityAndPerceivedNormative(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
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

        $purchased_test->subtests = $subtests;
        $purchased_test->updated_at = new DateTime('now');
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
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
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();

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
        $purchased_test->updated_by = Auth::user()->name;
        $purchased_test->save();

        $purchased_test = array_map(
            function ($subtest, $index) {
                return $this->myTestServices->getSubtestObject($subtest, $index);
            },
            $purchased_test->subtests,
            array_keys($purchased_test->subtests)
        );

        return $purchased_test;
    }

    public function calculateOccupationNormative(string $purchasedTestId, string $subtestId)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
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
        }

        return (object) [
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
    }

    public function calculateAllCareerInterestScore(string $purchasedTestId, string $subtestId)
    {
        $name = $this->userServices->getFullName();
        $age = $this->userServices->getUserAge();
        $gender = $this->userServices->getGender();
        $education = $this->userServices->getEducation();

        $activity_scores = $this->getNormativeActivityAnswers($purchasedTestId, $gender);
        $perceived_scores = $this->getNormativePerceivedAnswers($purchasedTestId, $gender);
        $occupation_scores = $this->getNormativeOccupationAnswers($purchasedTestId, $gender);

        dd($occupation_scores);
    }

    public function getArtisticScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllArtisticNorms();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getBasicServiceScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getBasicServiceNorms();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getBusinessDetailScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getBusinessDetailNorms();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getBusinessSystemScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllBusinessSystemNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getConstructionRepairScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllConstructionRepairNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getDataProcessingScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllDataProcessingNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getFinancialAnalysisScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllFinancialAnalysisNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getHelpingScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllHelpingNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getInfluenceScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllInfluenceNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getManagingScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllManagingNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getManualWorkScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllManualWorkNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getMechanicalScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllMechanicalNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getNatureOutdoorScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllNatureOutdoorNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getPersonalServiceScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllPersonalServiceNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getQualityControlScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllQualityControlNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getScienceScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllScienceNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getSocialFacilitatingScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllSocialFacilitatingNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getSocialScienceScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllSocialScienceNorm();

        $gender = strtolower($gender) === 'pria' ? 'Laki-laki' : 'Perempuan';

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }

    public function getNormativeActivityAnswers(string $purchasedTestId, string $gender)
    {
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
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
                    $AR_score = $this->getArtisticScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'BD':
                    $BD_score = $this->getBusinessDetailScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'BV':
                    $BV_score = $this->getBasicServiceScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'BY':
                    $BY_score = $this->getBusinessSystemScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'CR':
                    $CR_score = $this->getConstructionRepairScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'DP':
                    $DP_score = $this->getDataProcessingScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'FA':
                    $FA_score = $this->getFinancialAnalysisScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'HL':
                    $HL_score = $this->getHelpingScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'IF':
                    $IF_score = $this->getInfluenceScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'MC':
                    $MC_score = $this->getMechanicalScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'MN':
                    $MN_score = $this->getManagingScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'MW':
                    $MW_score = $this->getManualWorkScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'NO':
                    $NO_score = $this->getNatureOutdoorScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'PS':
                    $PS_score = $this->getPersonalServiceScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'QC':
                    $QC_score = $this->getQualityControlScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'SC':
                    $SC_score = $this->getScienceScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'SF':
                    $SF_score = $this->getSocialFacilitatingScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
                case 'SS':
                    $SS_score = $this->getSocialScienceScore($gender, $value, 'ap_raw', 'ap_t_score');
                    break;
            }
        }

        return (object) [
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
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $third_subtest = $subtests[2];
        $activity_scores = $third_subtest['perceived'];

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
                    $AR_score = $this->getArtisticScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'BD':
                    $BD_score = $this->getBusinessDetailScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'BV':
                    $BV_score = $this->getBasicServiceScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'BY':
                    $BY_score = $this->getBusinessSystemScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'CR':
                    $CR_score = $this->getConstructionRepairScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'DP':
                    $DP_score = $this->getDataProcessingScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'FA':
                    $FA_score = $this->getFinancialAnalysisScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'HL':
                    $HL_score = $this->getHelpingScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'IF':
                    $IF_score = $this->getInfluenceScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'MC':
                    $MC_score = $this->getMechanicalScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'MN':
                    $MN_score = $this->getManagingScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'MW':
                    $MW_score = $this->getManualWorkScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'NO':
                    $NO_score = $this->getNatureOutdoorScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'PS':
                    $PS_score = $this->getPersonalServiceScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'QC':
                    $QC_score = $this->getQualityControlScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'SC':
                    $SC_score = $this->getScienceScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'SF':
                    $SF_score = $this->getSocialFacilitatingScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
                case 'SS':
                    $SS_score = $this->getSocialScienceScore($gender, $value, 'pc_raw', 'pc_t_score');
                    break;
            }
        }

        return (object) [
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
        $purchased_test = PurchasedTestUser::with('purchasedTest')->where('app_id', $purchasedTestId)->first();
        $subtests = $purchased_test->subtests;
        $fourth_subtest = $subtests[3];

        $occupation_scores = $this->calculateOccupationNormative($purchasedTestId, $fourth_subtest['id']);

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
                    $AR_score = $this->getArtisticScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'BD':
                    $BD_score = $this->getBusinessDetailScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'BV':
                    $BV_score = $this->getBasicServiceScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'BY':
                    $BY_score = $this->getBusinessSystemScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'CR':
                    $CR_score = $this->getConstructionRepairScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'DP':
                    $DP_score = $this->getDataProcessingScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'FA':
                    $FA_score = $this->getFinancialAnalysisScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'HL':
                    $HL_score = $this->getHelpingScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'IF':
                    $IF_score = $this->getInfluenceScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'MC':
                    $MC_score = $this->getMechanicalScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'MN':
                    $MN_score = $this->getManagingScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'MW':
                    $MW_score = $this->getManualWorkScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'NO':
                    $NO_score = $this->getNatureOutdoorScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'PS':
                    $PS_score = $this->getPersonalServiceScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'QC':
                    $QC_score = $this->getQualityControlScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'SC':
                    $SC_score = $this->getScienceScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'SF':
                    $SF_score = $this->getSocialFacilitatingScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
                case 'SS':
                    $SS_score = $this->getSocialScienceScore($gender, $value, 'op_raw', 'op_t_score');
                    break;
            }
        }

        return (object) [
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

    public function getPeopleDimensionScores()
    {
        $helping_score = 0;
        $social_facilitating_score = 0;
        $managing_score = 0;
        $artistic_score = 0;

        $people_dimension_formula =
            (0.55 * ($helping_score + $social_facilitating_score) +
                (0.541 * ($managing_score + $artistic_score)) / 196.38) *
            100;

        return $people_dimension_formula;
    }

    public function getThingsDimensionScores()
    {
        $data_processing_score = 0;
        $mechanical_score = 0;
        $business_details_score = 0;
        $nature_outdoor_score = 0;

        $things_dimension_formula =
            (0.567 * ($data_processing_score + $mechanical_score) +
                (0.491 * ($business_details_score + $nature_outdoor_score)) / 190.44) *
            100;

        return $things_dimension_formula;
    }

    public function getIdeasDimensionScores()
    {
        $artistic_score = 0;
        $nature_outdoor_score = 0;
        $mechanical_score = 0;
        $helping_score = 0;

        $ideas_dimension_formula =
            (0.553 * ($artistic_score + $nature_outdoor_score) +
                (0.558 * ($mechanical_score + $helping_score)) / 199.98) *
            100;

        return $ideas_dimension_formula;
    }

    public function getDataDimensionScores()
    {
        $managing_score = 0;
        $business_detail_score = 0;
        $social_facilitating_score = 0;
        $data_processing_score = 0;

        $ideas_dimension_formula =
            (0.546 * ($managing_score + $business_detail_score) +
                (0.503 * ($social_facilitating_score + $data_processing_score)) / 188.82) *
            100;

        return $ideas_dimension_formula;
    }

    public function getHighPrestigeDimensionScores()
    {
        $influence_score = 0;
        $financial_analysis_score = 0;
        $business_systems_score = 0;
        $social_science_score = 0;
        $science_score = 0;

        $high_prestige_dimension_formula =
            (0.28 * $influence_score +
                (0.801 *
                    ($financial_analysis_score + $business_systems_score + $social_science_score + $science_score)) /
                    313.56) *
            100;

        return $high_prestige_dimension_formula;
    }

    public function getLowPrestigeDimensionScores()
    {
        $manual_work_score = 0;
        $quality_control_score = 0;
        $construction_repair_score = 0;
        $personal_service_score = 0;
        $basic_service_score = 0;

        $high_prestige_dimension_formula =
            (0.24 * $manual_work_score +
                (0.806 *
                    ($quality_control_score +
                        $construction_repair_score +
                        $personal_service_score +
                        $basic_service_score)) /
                    311.76) *
            100;

        return $high_prestige_dimension_formula;
    }

    public function getValidityOfAnswers()
    {
        $first_item = [];
        $second_item = [];
        $answer = 0;

        if ($answer === 0) {
            return 'Peserta tidak secara sungguh-sungguh mengerjakan tes. ';
        }

        if ($answer === 1) {
            return 'Peserta cukup sungguh-sungguh mengerjakan tes. Masih terdapat kekeliruan dalam memahami instruksi pengerjaan.';
        }

        if ($answer === 2) {
            return 'Peserta mengerjakan tes dengan sungguh-sungguh dan memahami instruksi dengan tepat';
        }
    }

    public function getConsistenceyOfAnswer()
    {
        $first_items = [];
        $second_items = [];
        $same_item = 0;

        if ($same_item === 0) {
            return 'Sangat Rendah';
        } elseif ($same_item > 0 && $same_item <= 2) {
            return 'Rendah';
        } elseif ($same_item > 2 && $same_item <= 4) {
            return 'Sedang';
        } else {
            return 'Tinggi';
        }
    }
}
