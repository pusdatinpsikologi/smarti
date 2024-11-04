<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Voucher extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['code', 'status', 'quantity', 'expired_at', 'created_by'];

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'purchased_test_vouchers')
            ->using(PurchasedTestVoucher::class)
            ->withTimestamps();
    }
}
