<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class ProjectUserAssignment extends Pivot
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $table = 'project_user_assignments';

    protected $fillable = ['project_id', 'user_id', 'role_permission', 'user_type'];

    protected $casts = [
        'role_permission' => 'array',
    ];
}
