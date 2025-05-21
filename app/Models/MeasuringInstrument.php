<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class MeasuringInstrument extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['code', 'name', 'created_by', 'updated_by'];

    public function questionCategories(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'measuring_instrument_questions')
            ->using(MeasuringInstrumentQuestion::class)
            ->orderByPivot('id')
            ->withTimestamps();
    }

    public function subtests(): BelongsToMany
    {
        return $this->belongsToMany(Subtest::class, 'measuring_instrument_subtests')
            ->using(MeasuringInstrumentSubtest::class)
            ->orderByPivot('id')
            ->withTimestamps();
    }
}
