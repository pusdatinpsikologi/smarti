<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class ParticipantTest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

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
        'phone_number',
    ];

    public function purchasedTests(): BelongsToMany
    {
        return $this->belongsToMany(PurchasedTest::class, 'participant_purchased_tests')
            ->using(ParticipantPurchasedTest::class)
            ->withPivot('start_date', 'end_date', 'subtests')
            ->withTimestamps();
    }
}
