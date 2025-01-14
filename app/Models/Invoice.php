<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Invoice extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'transaction_number',
        'expired_at',
        'due_date',
        'active_date',
        'amount',
        'description',
        'created_by',
        'updated_by',
        'transaction_code',
        'batch_id',
        'payment_method',
        'status',
        'virtual_account',
        'bill_id',
    ];
    /**
     * @return HasMany<TestPayment,Invoice>
     */
    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class);
    }

    public function purchasedTestUser(): BelongsTo
    {
        return $this->belongsTo(PurchasedTestUser::class, 'purchased_test_user_id');
    }

    public function companyPurchasedTest(): BelongsTo
    {
        return $this->belongsTo(CompanyPurchasedTest::class, 'company_purchased_test_id');
    }

    public function companyTestPackage(): BelongsTo
    {
        return $this->belongsTo(CompanyTestPackage::class, 'company_test_package_id');
    }

    public function packageTestUser(): BelongsTo
    {
        return $this->belongsTo(PackageTestUser::class, 'package_test_user_id');
    }
}
