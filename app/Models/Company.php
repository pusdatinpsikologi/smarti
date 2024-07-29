<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Parables\Cuid\GeneratesCuid;

class Company extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'pic_name',
        'email',
        'password',
        'name',
        'sector',
        'occupation',
    ];

    public function users(): HasMany {
        return $this->hasMany(User::class);
    }
}
