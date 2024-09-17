<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Parables\Cuid\GeneratesCuid;

class QuestionCategory extends Model
{
    use HasFactory, GeneratesCuid;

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
        'type',
    ];
}
