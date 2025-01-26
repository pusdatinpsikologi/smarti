<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class PurchasedTest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'subtests' => 'array',
    ];

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'duration',
        'total_price',
        'total_score',
        'thumbnail',
        'is_use_camera',
        'is_use_automatic_assessment',
        'is_show_test_result',
        'quantity',
        'start_date',
        'end_date',
        'shift',
        'category_name',
        'scheduled_test_id',
        'subtests',
        'status',
        'created_by',
    ];

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_purchased_tests')
            ->using(CompanyPurchasedTest::class)
            ->withPivot('start_date', 'end_date', 'subtests')
            ->withTimestamps();
    }

    public function vouchers(): BelongsToMany
    {
        return $this->belongsToMany(Voucher::class, 'purchased_test_vouchers')
            ->using(PurchasedTestVoucher::class)
            ->withPivot('voucher_status')
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'purchased_test_users')
            ->using(PurchasedTestUser::class)
            ->withPivot(
                'start_date',
                'end_date',
                'subtests',
                'app_id',
                'id',
                'status',
                'actual_start_date',
                'actual_end_date',
                'voucher_code',
                'voucher_status'
            )
            ->withTimestamps();
    }

    public function participantTests(): BelongsToMany
    {
        return $this->belongsToMany(ParticipantTest::class, 'participant_purchased_tests')
            ->using(ParticipantPurchasedTest::class)
            ->withPivot(
                'start_date',
                'end_date',
                'subtests',
                'app_id',
                'id',
                'status',
                'actual_start_date',
                'actual_end_date',
                'voucher_code',
                'voucher_status'
            )
            ->withTimestamps();
    }

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'scheduled_purchased_tests')
            ->using(ScheduledPurchasedTest::class)
            ->withTimestamps();
    }

    public function testPackages(): BelongsToMany
    {
        return $this->belongsToMany(TestPackage::class, 'package_purchased_tests')
            ->using(PackagePurchasedTest::class)
            ->withPivot('app_id')
            ->withTimestamps();
    }

    public function invoices(): BelongsToMany
    {
        return $this->belongsToMany(Invoice::class, 'invoice_purchased_tests')
            ->using(InvoicePurchasedTest::class)
            ->withTimestamps();
    }

    public function testPayments(): BelongsToMany
    {
        return $this->belongsToMany(TestPayment::class, 'payment_purchased_tests')
            ->using(PaymentPurchasedTest::class)
            ->withTimestamps();
    }
}
