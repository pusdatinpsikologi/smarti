<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Project extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['name', 'thumbnail', 'is_collective', 'code', 'created_by', 'target_type'];

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_project_assignments')
            ->using(CompanyProjectAssignment::class)
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_user_assignments')
            ->using(ProjectUserAssignment::class)
            ->withPivot('role_permission')
            ->withTimestamps();
    }

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'project_scheduled_test_assignments')
            ->using(ProjectScheduledTestAssignment::class)
            ->withTimestamps();
    }
}
