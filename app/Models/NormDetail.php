<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Parables\Cuid\GeneratesCuid;

class NormDetail extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'minimum_score',
        'maximum_score',
        'category',
        'interpretation',
        'age',
        'gender'
    ];

    public function norms(): BelongsTo
    {
        return $this->belongsTo(Norm::class, 'norm_id');
    }
}
