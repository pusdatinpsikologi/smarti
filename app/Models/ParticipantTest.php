<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Parables\Cuid\GeneratesCuid;

class ParticipantTest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes, Notifiable;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $casts = [
        'birthdate' => 'date:Y-m-d',
    ];

    protected $fillable = [
        'name',
        'email',
        'birthdate',
        'birthplace',
        'gender',
        'address',
        'province',
        'city',
        'education',
        'major',
        'created_by',
        'phone_number',
        'updated_by',
    ];

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'participant_purchased_tests')
            ->using(ParticipantPurchasedTest::class)
            ->withPivot('app_id', 'start_date', 'end_date', 'subtests', 'voucher_code', 'voucher_status')
            ->withTimestamps();
    }

    public function sentParticipantMessages(): MorphMany
    {
        return $this->morphMany(ConversationParticipantTest::class, 'sender');
    }

    public function receivedParticipantMessages(): MorphMany
    {
        return $this->morphMany(ConversationParticipantTest::class, 'receiver');
    }
}
