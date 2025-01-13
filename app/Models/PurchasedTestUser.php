<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class PurchasedTestUser extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'subtests' => 'array',
    ];

    protected $table = 'purchased_test_users';
    /**
     * @return HasMany<IntelligenceTestResult,PurchasedTestUser>
     */
    public function testIntelligenceResult(): HasMany
    {
        return $this->hasMany(IntelligenceTestResult::class, 'purchased_test_user_id');
    }
    /**
     * @return BelongsTo<PurchasedTest,PurchasedTestUser>
     */
    public function purchasedTest(): BelongsTo
    {
        return $this->belongsTo(PurchasedTest::class, 'purchased_test_id');
    }
    /**
     * @return BelongsTo<User,PurchasedTestUser>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    /**
     * @return HasMany<CareerInterestTestResult,PurchasedTestUser>
     */
    public function careerInterestTestResult(): HasMany
    {
        return $this->hasMany(CareerInterestTestResult::class, 'purchased_test_user_id');
    }

    public function testFeedback(): HasOne
    {
        return $this->hasOne(TestFeedback::class, 'purchased_test_user_id');
    }

    /**
     * @return HasMany<TestPayment,PurchasedTestUser>
     */
    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class, 'purchased_test_user_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'purchased_test_user_id');
    }
}
