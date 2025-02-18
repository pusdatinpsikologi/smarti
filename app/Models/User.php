<?php

namespace App\Models;

use App\Notifications\EmailVerification;
use App\Notifications\ResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Parables\Cuid\GeneratesCuid;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, GeneratesCuid, HasRoles, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'birthdate' => 'date:Y-m-d',
    ];

    protected function gender(): Attribute
    {
        if (isset($this->attributes['gender']) === true) {
            return Attribute::make(get: fn(string $value) => ucfirst($value));
        } else {
            return Attribute::make(get: fn() => null);
        }
    }

    protected function occupation(): Attribute
    {
        if (isset($this->attributes['occupation']) === true) {
            return Attribute::make(get: fn(string $value) => ucfirst($value));
        } else {
            return Attribute::make(get: fn() => '-');
        }
    }


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'email',
        'password',
        'type',
        'verification_code',
        'email_verified_at',
        'birthdate',
        'birthplace',
        'gender',
        'address',
        'province',
        'city',
        'education',
        'major',
        'phone_number',
        'occupation',
        'created_by',
        'is_onboard',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function companies(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_user_assignments')
            ->using(ProjectUserAssignment::class)
            ->withTimestamps();
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new EmailVerification());
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPassword($token));
    }

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'purchased_test_users')
            ->using(PurchasedTestUser::class)
            ->withPivot('app_id', 'start_date', 'end_date', 'subtests', 'voucher_code', 'voucher_status')
            ->withTimestamps();
    }

    public function scheduledTests(): BelongsToMany
    {
        return $this->belongsToMany(ScheduledTest::class, 'scheduled_test_users')
            ->using(ScheduledTestUser::class)
            ->withTimestamps();
    }

    public function testPackages(): BelongsToMany
    {
        return $this->belongsToMany(TestPackage::class, 'package_test_users')
            ->using(PackageTestUser::class)
            ->withTimestamps();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Conversation::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Conversation::class, 'receiver_id');
    }

    public function sentParticipantMessages(): MorphMany
    {
        return $this->morphMany(ConversationParticipantTest::class, 'sender');
    }

    public function receivedParticipantMessages(): MorphMany
    {
        return $this->morphMany(ConversationParticipantTest::class, 'receiver');
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploader_id');
    }

    public function sharedDocuments(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'document_users')
            ->using(DocumentUser::class)
            ->withTimestamps();
    }
}
