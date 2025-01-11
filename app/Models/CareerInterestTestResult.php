<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class CareerInterestTestResult extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'name',
        'age',
        'gender',
        'education',
        'normative_profile',
        'ipsative_profile',
        'dimension_profile',
        'validity_of_answer',
        'consistency_of_answer',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'normative_profile' => 'array',
        'ipsative_profile' => 'array',
        'dimension_profile' => 'array',
    ];

    public function purchasedTestUser(): BelongsTo
    {
        return $this->belongsTo(PurchasedTestUser::class, 'purchased_test_user_id');
    }

    public function participantPurchasedTest(): BelongsTo
    {
        return $this->belongsTo(ParticipantPurchasedTest::class, 'participant_purchased_tests_id');
    }
}
