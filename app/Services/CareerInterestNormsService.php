<?php

namespace App\Services;

class CareerInterestNormsService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getArtisticTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getBasicServiceTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getBusinessDetailTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getBusinessSystemTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getConstructionRepairTScore(
        string $gender,
        int $rawScore,
        string $raw_column,
        string $tscore_column
    ) {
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

    public function getDataProcessingTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getFinancialAnalysisTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getHelpingTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getInfluenceTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getManagingTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getManualWorkTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getMechanicalTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getNatureOutdoorTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getPersonalServiceTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getQualityControlTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getScienceTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getSocialFacilitatingTScore(
        string $gender,
        int $rawScore,
        string $raw_column,
        string $tscore_column
    ) {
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

    public function getSocialScienceTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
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

    public function getCompositeTScore(string $gender, int $rawScore, string $raw_column, string $tscore_column)
    {
        $norm = new Norms();
        $artistic_norms = $norm->getAllCompositeNorm();

        if ($gender === 'pria') {
            $gender = 'Laki-laki';
        } elseif ($gender === 'perempuan') {
            $gender = 'Perempuan';
        } else {
            $gender = 'Umum';
        }

        $tscore = $artistic_norms
            ->where('gender', $gender)
            ->where($raw_column, $rawScore)
            ->pluck($tscore_column)
            ->first();

        $score = ceil((float) $tscore);

        return $score;
    }
}
