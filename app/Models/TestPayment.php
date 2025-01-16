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

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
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
