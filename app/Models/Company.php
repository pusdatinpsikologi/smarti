<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Company extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'code',
        'pic_name',
        'email',
        'password',
        'name',
        'sector',
        'occupation',
        'thumbnail',
        'created_by',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'company_project_assignments')
            ->using(CompanyProjectAssignment::class)
            ->withTimestamps();
    }

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'company_scheduled_tests')
            ->using(CompanyScheduledTest::class)
            ->withTimestamps();
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'company_purchased_tests')
            ->using(CompanyPurchasedTest::class)
            ->withPivot('start_date', 'end_date', 'subtests')
            ->withTimestamps();
    }

    public function testPackages(): BelongsToMany
    {
        return $this->belongsToMany(TestPackage::class, 'company_test_packages')
            ->using(CompanyTestPackage::class)
            ->withTimestamps();
    }
}
