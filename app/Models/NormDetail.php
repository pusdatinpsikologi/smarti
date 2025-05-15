<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class NormDetail extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'raw_score',
        'final_score',
        'minimum_score',
        'maximum_score',
        'category',
        'interpretation',
        'age',
        'gender',
        'created_by',
        'updated_by'
    ];

    public function norms(): BelongsTo
    {
        return $this->belongsTo(Norm::class, 'norm_id');
    }
}
