<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Test extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    protected $casts = [
        'informed_consent' => 'array',
        'preface' => 'array',
    ];

    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'type',
        'duration',
        'total_score',
        'thumbnail',
        'is_use_camera',
        'is_use_automatic_assessment',
        'is_show_test_result',
        'calculation_type',
        'location',
        'informed_consent',
        'preface'
    ];

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    public function testCategories(): BelongsTo
    {
        return $this->belongsTo(TestCategory::class, 'test_category_id');
    }

    public function subtests(): BelongsToMany
    {
        return $this->belongsToMany(Subtest::class, 'subtest_tests')
            ->using(SubtestTests::class)
            ->wherePivot('deleted_at')
            ->withTimestamps();
    }

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'scheduled_test_assignments')
            ->using(ScheduledTestAssignment::class)
            ->withTimestamps();
    }
}
