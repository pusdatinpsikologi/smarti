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

    protected $casts = [
        'purchased_test_id_list' => 'array',
    ];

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
        'user_type',
        'purchased_test_id_list',
    ];
    /**
     * @return HasMany<TestPayment,Invoice>
     */
    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class);
    }

    public function purchasedTest(): BelongsTo
    {
        return $this->belongsTo(PurchasedTest::class, 'purchased_test_id');
    }

    public function testPackage(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'test_package_id');
    }
}
