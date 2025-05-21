<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Subtest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'title',
        'number_of_questions',
        'duration',
        'score_maximum',
        'is_have_time_limit',
        'is_back_to_previous_question',
        'is_random_questions',
        'is_random_answers',
        'number_of_easy_questions',
        'number_of_medium_questions',
        'number_of_hard_questions',
        'number_of_points',
    ];

    public function testComponents(): BelongsTo
    {
        return $this->belongsTo(TestComponent::class, 'test_component_id');
    }

    public function measuringInstruments(): BelongsToMany
    {
        return $this->belongsToMany(MeasuringInstrument::class, 'measuring_instrument_subtests')
            ->using(MeasuringInstrumentSubtest::class)
            ->orderByPivot('id')
            ->withTimestamps();
    }

    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'subtest_tests')
            ->wherePivot('deleted_at')
            ->using(SubtestTests::class)
            ->withTimestamps();
    }

    public function norm(): BelongsTo
    {
        return $this->belongsTo(Norm::class, 'norm_id');
    }
}
