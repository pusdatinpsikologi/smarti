<?php

namespace App\Services;

use App\Models\InterestAndCareerTest\InterestCareerScale;
use App\Models\PurchasedTestUser;
use DateTime;
use Illuminate\Support\Facades\Auth;

class CareerInterestTestService
{
    protected $myTestServices;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        $this->myTestServices = new MyTestServices();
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
                'artistic_score' => $artistic_score_like,
                'business_detail_score' => $business_detail_score_like,
                'basic_service_score' => $basic_service_score_like,
                'business_systems_score' => $business_systems_score_like,
                'construction_repair_score' => $construction_repair_score_like,
                'data_processing_score' => $data_processing_score_like,
                'financial_analysis_score' => $financial_analysis_score_like,
                'helping_score' => $helping_score_like,
                'influence_score' => $influence_score_like,
                'mechanical_score' => $mechanical_score_like,
                'managing_score' => $managing_score_like,
                'manual_work_score' => $manual_work_score_like,
                'nature_outdoor_score' => $nature_outdoor_score_like,
                'personal_service_score' => $personal_service_score_like,
                'quality_control_score' => $quality_control_score_like,
                'science_score' => $science_score_like,
                'social_facilitating_score' => $social_facilitating_score_like,
                'social_science_score' => $social_science_score_like,
            ];

            $ipsative_dislike = (object) [
                'artistic_score' => $artistic_score_dislike,
                'business_detail_score' => $business_detail_score_dislike,
                'basic_service_score' => $basic_service_score_dislike,
                'business_systems_score' => $business_systems_score_dislike,
                'construction_repair_score' => $construction_repair_score_dislike,
                'data_processing_score' => $data_processing_score_dislike,
                'financial_analysis_score' => $financial_analysis_score_dislike,
                'helping_score' => $helping_score_dislike,
                'influence_score' => $influence_score_dislike,
                'mechanical_score' => $mechanical_score_dislike,
                'managing_score' => $managing_score_dislike,
                'manual_work_score' => $manual_work_score_dislike,
                'nature_outdoor_score' => $nature_outdoor_score_dislike,
                'personal_service_score' => $personal_service_score_dislike,
                'quality_control_score' => $quality_control_score_dislike,
                'science_score' => $science_score_dislike,
                'social_facilitating_score' => $social_facilitating_score_dislike,
                'social_science_score' => $social_science_score_dislike,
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
                'artistic_score' => $artistic_score_activity,
                'business_detail_score' => $business_detail_score_activity,
                'basic_service_score' => $basic_service_score_activity,
                'business_systems_score' => $business_systems_score_activity,
                'construction_repair_score' => $construction_repair_score_activity,
                'data_processing_score' => $data_processing_score_activity,
                'financial_analysis_score' => $financial_analysis_score_activity,
                'helping_score' => $helping_score_activity,
                'influence_score' => $influence_score_activity,
                'mechanical_score' => $mechanical_score_activity,
                'managing_score' => $managing_score_activity,
                'manual_work_score' => $manual_work_score_activity,
                'nature_outdoor_score' => $nature_outdoor_score_activity,
                'personal_service_score' => $personal_service_score_activity,
                'quality_control_score' => $quality_control_score_activity,
                'science_score' => $science_score_activity,
                'social_facilitating_score' => $social_facilitating_score_activity,
                'social_science_score' => $social_science_score_activity,
            ];

            $perceived = (object) [
                'artistic_score' => $artistic_score_perceived,
                'business_detail_score' => $business_detail_score_perceived,
                'basic_service_score' => $basic_service_score_perceived,
                'business_systems_score' => $business_systems_score_perceived,
                'construction_repair_score' => $construction_repair_score_perceived,
                'data_processing_score' => $data_processing_score_perceived,
                'financial_analysis_score' => $financial_analysis_score_perceived,
                'helping_score' => $helping_score_perceived,
                'influence_score' => $influence_score_perceived,
                'mechanical_score' => $mechanical_score_perceived,
                'managing_score' => $managing_score_perceived,
                'manual_work_score' => $manual_work_score_perceived,
                'nature_outdoor_score' => $nature_outdoor_score_perceived,
                'personal_service_score' => $personal_service_score_perceived,
                'quality_control_score' => $quality_control_score_perceived,
                'science_score' => $science_score_perceived,
                'social_facilitating_score' => $social_facilitating_score_perceived,
                'social_science_score' => $social_science_score_perceived,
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

    public function calculateNormativeScores()
    {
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
