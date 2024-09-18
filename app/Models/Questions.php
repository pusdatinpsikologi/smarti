<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Parables\Cuid\GeneratesCuid;

class Questions extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'description',
        'level',
        'attachment',
        'choices',
        'literature_id',
        'question_category_id',
    ];

    public function questionCategories(): BelongsTo
    {
        return $this->belongsTo(
            QuestionCategory::class,
            'question_category_id'
        );
    }

    public function literatures(): BelongsTo
    {
        return $this->belongsTo(Literature::class, 'literature_id');
    }
}
