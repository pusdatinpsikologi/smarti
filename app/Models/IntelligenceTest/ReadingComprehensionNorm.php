<?php

namespace App\Models\IntelligenceTest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Parables\Cuid\GeneratesCuid;

class ReadingComprehensionNorm extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'age',
        'raw',
        'measure',
        'std_error',
        'percentile',
        'standard_scores',
        'scores',
    ];
}
