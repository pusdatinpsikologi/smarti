<?php

namespace App\Models;

use App\Imports\Projects;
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

    protected $fillable = ['pricing_category', 'basic_price', 'start_date', 'end_date', 'shift'];

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Projects::class, 'project_scheduled_test_assignments')
            ->using(ProjectScheduledTestAssignment::class)
            ->withTimestamps();
    }

    public function tests(): BelongsTo
    {
        return $this->belongsTo(Test::class, 'test_id');
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_scheduled_tests')
            ->using(CompanyScheduledTest::class)
            ->withTimestamps();
    }

    public function testPackages(): BelongsTo
    {
        return $this->belongsTo(TestPackage::class, 'package_test_id');
    }
}
