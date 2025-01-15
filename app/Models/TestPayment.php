<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class TestPayment extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'transaction_date',
        'transaction_id',
        'payment_method',
        'virtual_account_number',
        'amount',
        'payment_date',
        'ref_number',
        'created_by',
        'updated_by',
    ];

    /**
     * @return BelongsTo<Invoice,TestPayment>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsTo<PurchasedTestUser,TestPayment>
     */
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
