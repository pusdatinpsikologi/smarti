<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class CompanyPurchasedTest extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'subtests' => 'array',
    ];

    protected $table = 'company_purchased_tests';

    /**
     * @return BelongsTo<PurchasedTest,PurchasedTestUser>
     */
    public function purchasedTest(): BelongsTo
    {
        return $this->belongsTo(PurchasedTest::class, 'purchased_test_id');
    }

    /**
     * @return HasMany<TestPayment,CompanyPurchasedTest>
     */
    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class, 'company_purchased_test_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'company_purchased_test_id');
    }
}
