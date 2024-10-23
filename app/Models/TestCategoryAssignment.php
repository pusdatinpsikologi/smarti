<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class TestCategoryAssignment extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    protected $fillable = ['created_by', 'updated_by'];

    public static function cuidColumn(): string
    {
        return 'app_id';
    }
}
