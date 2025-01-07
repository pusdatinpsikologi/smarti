<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class CompanyTestPackage extends Pivot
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

    protected $table = 'company_test_packages';
}
