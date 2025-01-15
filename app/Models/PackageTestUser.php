<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class PackageTestUser extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    public function testPackages(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'package_test_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'package_test_user_id');
    }

    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class, 'package_test_user_id');
    }

    protected $table = 'package_test_users';
}
