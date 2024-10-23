<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class MeasuringInstrument extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['code', 'name'];

    public function questionCategory(): HasOne
    {
        return $this->hasOne(QuestionCategory::class, 'question_category_id');
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'measuring_instrument_questions')
            ->using(MeasuringInstrumentQuestion::class)
            ->withTimestamps();
    }
}
