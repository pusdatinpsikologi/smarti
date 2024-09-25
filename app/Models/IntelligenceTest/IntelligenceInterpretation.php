<?php

namespace App\Models\IntelligenceTest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Parables\Cuid\GeneratesCuid;

class IntelligenceInterpretation extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'subtest_name',
        'description',
        'low_score_interpretation',
        'high_score_interpretation',
    ];
}
