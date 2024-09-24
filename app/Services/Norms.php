<?php

namespace App\Services;

use App\Models\IntelligenceTest\InductionNorm;
use App\Models\IntelligenceTest\PerceptualSpeedNorm;
use App\Models\IntelligenceTest\QuantitativeNorm;
use App\Models\IntelligenceTest\VisualizationNorm;
use App\Models\ReadingComprehensionNorm;
use App\Models\WorkingMemoryNorm;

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
}
