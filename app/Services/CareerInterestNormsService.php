<?php

namespace App\Services;

use App\Models\InterestAndCareerTest\ArtisticNorm;
use App\Models\InterestAndCareerTest\BasicServiceNorm;
use App\Models\InterestAndCareerTest\BusinessDetailNorm;
use App\Models\InterestAndCareerTest\BusinessSystemNorm;
use App\Models\InterestAndCareerTest\CompositeScore;
use App\Models\InterestAndCareerTest\ConstructionRepairNorm;
use App\Models\InterestAndCareerTest\DataProcessingNorm;
use App\Models\InterestAndCareerTest\FinancialAnalysisNorm;
use App\Models\InterestAndCareerTest\HelpingNorm;
use App\Models\InterestAndCareerTest\InfluenceNorm;
use App\Models\InterestAndCareerTest\ManagingNorm;
use App\Models\InterestAndCareerTest\ManualWorkNorm;
use App\Models\InterestAndCareerTest\MechanicalNorm;
use App\Models\InterestAndCareerTest\NatureOutdoorNorm;
use App\Models\InterestAndCareerTest\PersonalServiceNorm;
use App\Models\InterestAndCareerTest\QualityControlNorm;
use App\Models\InterestAndCareerTest\ScienceNorm;
use App\Models\InterestAndCareerTest\SocialFacilitatingNorm;
use App\Models\InterestAndCareerTest\SocialScienceNorm;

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
        $artistic_norms = ArtisticNorm::query();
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
        $artistic_norms = BasicServiceNorm::query();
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
        $artistic_norms = BusinessDetailNorm::query();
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
        $artistic_norms = BusinessSystemNorm::query();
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
        $artistic_norms = ConstructionRepairNorm::query();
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
        $artistic_norms = DataProcessingNorm::query();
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
        $artistic_norms = FinancialAnalysisNorm::query();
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
        $artistic_norms = HelpingNorm::query();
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
        $artistic_norms = InfluenceNorm::query();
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
        $artistic_norms = ManagingNorm::query();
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
        $artistic_norms = ManualWorkNorm::query();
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
        $artistic_norms = MechanicalNorm::query();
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
        $artistic_norms = NatureOutdoorNorm::query();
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
        $artistic_norms = PersonalServiceNorm::query();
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
        $artistic_norms = QualityControlNorm::query();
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
        $artistic_norms = ScienceNorm::query();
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
        $artistic_norms = SocialFacilitatingNorm::query();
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
        $artistic_norms = SocialScienceNorm::query();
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
        $artistic_norms = CompositeScore::query();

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
