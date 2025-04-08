<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Scale extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['code', 'name', 'definition', 'created_by', 'updated_by', 'is_use_category'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(Dimension::class);
    }
}
