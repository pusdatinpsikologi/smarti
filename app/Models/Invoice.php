<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
        'type',
        'virtual_account',
        'bill_id',
        'buyer_name',
        'admin_fee',
    ];

    protected $casts = [
        'proof_of_payment' => 'array',
    ];

    public function testPayments(): BelongsToMany
    {
        return $this->belongsToMany(TestPayment::class, 'invoice_test_payments')
            ->using(InvoiceTestPayment::class)
            ->withTimestamps();
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'invoice_purchased_tests')
            ->using(InvoicePurchasedTest::class)
            ->withTimestamps();
    }
}
