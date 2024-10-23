<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Question extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['description', 'level', 'attachment', 'choices', 'code'];

    protected function level(): Attribute
    {
        return Attribute::make(get: fn($value) => ucfirst($value));
    }

    // accessor
    protected function type(): Attribute
    {
        return Attribute::make(get: fn(string $value) => ucfirst($value));
    }

    // accessor
    protected function description(): Attribute
    {
        return Attribute::make(get: fn(string $value) => $value === '' ? '-' : $value);
    }

    public function questionCategories(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function literatures(): BelongsTo
    {
        return $this->belongsTo(Literature::class, 'literature_id');
    }

    public function measuringInstruments(): BelongsToMany
    {
        return $this->belongsToMany(MeasuringInstrument::class, 'measuring_instrument_questions')
            ->using(MeasuringInstrumentQuestion::class)
            ->withTimestamps();
    }
}
