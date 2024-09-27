<?php

namespace App\Models\InterestAndCareerTest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Parables\Cuid\GeneratesCuid;

class InterestCareerScale extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'code',
        'name',
        'definition',
        'interest_career_dimension_id',
    ];

    public function interestCareerDimensions(): BelongsTo
    {
        return $this->belongsTo(InterestCareerDimension::class);
    }
}
