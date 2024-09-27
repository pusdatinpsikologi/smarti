<?php

namespace App\Models\InterestAndCareerTest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Parables\Cuid\GeneratesCuid;

class InterestCareerDimension extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name'];

    public function interestCareerScales(): HasMany
    {
        return $this->hasMany(InterestCareerScale::class);
    }
}
