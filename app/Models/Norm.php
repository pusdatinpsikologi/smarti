<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Norm extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name', 'year', 'norm_indicator', 'number_of_questions', 'minimum_age', 'maximum_age', 'type', 'created_by', 'updated_by'];

    public function normDetails(): HasMany
    {
        return $this->hasMany(NormDetail::class);
    }

    public function testCategory(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class, 'test_category_id');
    }

    public function testComponents(): BelongsTo
    {
        return $this->belongsTo(TestComponent::class, 'test_component_id');
    }

    public function subtests(): HasMany
    {
        return $this->hasMany(Subtest::class);
    }
}
