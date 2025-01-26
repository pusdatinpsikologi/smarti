<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class TestPackage extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name', 'description', 'thumbnail', 'price', 'created_by', 'updated_by'];

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'scheduled_package_tests')
            ->using(ScheduledPackageTest::class)
            ->withTimestamps();
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_test_packages', 'package_test_id')
            ->using(CompanyTestPackage::class)
            ->withPivot('app_id', 'is_favorite')
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'package_test_users', 'package_test_id')
            ->using(PackageTestUser::class)
            ->withPivot('app_id', 'is_favorite')
            ->withTimestamps();
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'package_purchased_tests')
            ->using(PackagePurchasedTest::class)
            ->withTimestamps();
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'test_package_id');
    }

    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class, 'test_package_id');
    }
}
