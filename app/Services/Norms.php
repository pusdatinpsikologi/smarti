<?php

namespace App\Services;

use App\Models\IntelligenceTest\InductionNorm;
use App\Models\IntelligenceTest\PerceptualSpeedNorm;
use App\Models\IntelligenceTest\QuantitativeNorm;
use App\Models\IntelligenceTest\VisualizationNorm;
use App\Models\IntelligenceTest\ReadingComprehensionNorm;
use App\Models\IntelligenceTest\WorkingMemoryNorm;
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

class Norms
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getAllReadingComprehensionNorms()
    {
        return ReadingComprehensionNorm::query()->get();
    }

    public function getAllWorkngMemoryNorms()
    {
        return WorkingMemoryNorm::query()->get();
    }

    public function getAllInductionNorms()
    {
        return InductionNorm::query()->get();
    }

    public function getAllQuantitativeNorms()
    {
        return QuantitativeNorm::query()->get();
    }

    public function getAllPerceptualSpeedNorms()
    {
        return PerceptualSpeedNorm::query()->get();
    }

    public function getAllVisualizationNorms()
    {
        return VisualizationNorm::query()->get();
    }

    public function getAllArtisticNorms()
    {
        return ArtisticNorm::query()->get();
    }

    public function getBasicServiceNorms()
    {
        return BasicServiceNorm::query()->get();
    }

    public function getBusinessDetailNorms()
    {
        return BusinessDetailNorm::query()->get();
    }

    public function getAllBusinessSystemNorm()
    {
        return BusinessSystemNorm::query()->get();
    }

    public function getAllConstructionRepairNorm()
    {
        return ConstructionRepairNorm::query()->get();
    }

    public function getAllDataProcessingNorm()
    {
        return DataProcessingNorm::query()->get();
    }

    public function getAllFinancialAnalysisNorm()
    {
        return FinancialAnalysisNorm::query()->get();
    }

    public function getAllHelpingNorm()
    {
        return HelpingNorm::query()->get();
    }

    public function getAllInfluenceNorm()
    {
        return InfluenceNorm::query()->get();
    }

    public function getAllManagingNorm()
    {
        return ManagingNorm::query()->get();
    }

    public function getAllManualWorkNorm()
    {
        return ManualWorkNorm::query()->get();
    }

    public function getAllMechanicalNorm()
    {
        return MechanicalNorm::query()->get();
    }

    public function getAllNatureOutdoorNorm()
    {
        return NatureOutdoorNorm::query()->get();
    }

    public function getAllPersonalServiceNorm()
    {
        return PersonalServiceNorm::query()->get();
    }

    public function getAllQualityControlNorm()
    {
        return QualityControlNorm::query()->get();
    }

    public function getAllScienceNorm()
    {
        return ScienceNorm::query()->get();
    }

    public function getAllSocialFacilitatingNorm()
    {
        return SocialFacilitatingNorm::query()->get();
    }

    public function getAllSocialScienceNorm()
    {
        return SocialScienceNorm::query()->get();
    }

    public function getAllCompositeNorm()
    {
        return CompositeScore::query()->get();
    }
}
