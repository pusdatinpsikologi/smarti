<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class ParticipantPurchasedTest extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'subtests' => 'array',
    ];

    protected $table = 'participant_purchased_tests';

    public function testIntelligenceResult(): HasMany
    {
        return $this->hasMany(IntelligenceTestResult::class, 'participant_purchased_tests_id');
    }

    public function purchasedTest(): BelongsTo
    {
        return $this->belongsTo(PurchasedTest::class, 'purchased_test_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(ParticipantTest::class, 'participant_test_id');
    }

    public function careerInterestTestResult(): HasMany
    {
        return $this->hasMany(CareerInterestTestResult::class, 'participant_purchased_tests_id');
    }

    public function testFeedback(): HasOne
    {
        return $this->hasOne(TestFeedback::class, 'participant_purchased_tests_id');
    }
}
