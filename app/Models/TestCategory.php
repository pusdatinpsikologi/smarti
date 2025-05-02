<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class TestCategory extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name', 'created_by', 'updated_by'];

    public function testComponents(): BelongsToMany
    {
        return $this->belongsToMany(TestComponent::class, 'test_category_assignments')
            ->using(TestCategoryAssignment::class)
            ->withTimestamps();
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function norms(): HasMany
    {
        return $this->hasMany(Norm::class);
    }
}
