<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    public function invoices(): BelongsToMany
    {
        return $this->belongsToMany(Invoice::class, 'invoice_test_payments')
            ->using(InvoiceTestPayment::class)
            ->withTimestamps();
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'payment_purchased_tests')
            ->using(PaymentPurchasedTest::class)
            ->withTimestamps();
    }
}
