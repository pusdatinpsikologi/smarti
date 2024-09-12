<?php

namespace App\Services;

class CareerInterestTestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getKeyAnswers()
    {
    }

    public function calculateNormativeScores()
    {
    }

    public function calculateIpsativeScores()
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
                (0.491 * ($business_details_score + $nature_outdoor_score)) /
                    190.44) *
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
                (0.503 *
                    ($social_facilitating_score + $data_processing_score)) /
                    188.82) *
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
                    ($financial_analysis_score +
                        $business_systems_score +
                        $social_science_score +
                        $science_score)) /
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
