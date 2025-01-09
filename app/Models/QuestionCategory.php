<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mews\Purifier\Casts\CleanHtml;
use Parables\Cuid\GeneratesCuid;

class QuestionCategory extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'instruction_title',
        'instruction_description',
        'instruction_attachment',
        'sample_question_description',
        'sample_question_attachment',
        'sample_question_choices',
        'sample_question_literature_title',
        'sample_question_literature_content',
        'type',
        'created_by',
    ];

    protected $casts = [
        'instruction_description' => CleanHtml::class,
        'sample_question_description' => CleanHtml::class,
        'type' => QuestionType::class,
        'sample_question_choices' => 'array',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function measuringInstruments(): HasOne
    {
        return $this->hasOne(MeasuringInstrument::class, 'id');
    }
}
