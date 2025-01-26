<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class ScheduledTest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['pricing_category', 'basic_price', 'start_date', 'end_date', 'shift', 'code', 'created_by'];

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_scheduled_test_assignments')
            ->using(ProjectScheduledTestAssignment::class)
            ->withTimestamps();
    }

    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class, 'scheduled_test_assignments')
            ->using(ScheduledTestAssignment::class)
            ->withTimestamps();
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_scheduled_tests')
            ->using(CompanyScheduledTest::class)
            ->withPivot('app_id', 'is_favorite')
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'scheduled_test_users')
            ->using(ScheduledTestUser::class)
            ->withPivot('app_id', 'is_favorite')
            ->withTimestamps();
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'scheduled_purchased_tests')
            ->using(ScheduledPurchasedTest::class)
            ->withTimestamps();
    }

    public function testPackages(): BelongsToMany
    {
        return $this->belongsToMany(TestPackage::class, 'scheduled_package_tests')
            ->using(ScheduledPackageTest::class)
            ->withTimestamps();
    }
}
