<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mews\Purifier\Casts\CleanHtml;
use Parables\Cuid\GeneratesCuid;

class Literature extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['title', 'content', 'code'];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    protected $casts = [
        'content' => CleanHtml::class,
    ];
}
