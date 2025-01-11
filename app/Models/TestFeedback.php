<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class TestFeedback extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'test_instruction_rating',
        'is_have_technical_problems',
        'technical_problems',
        'addition_technical_problems',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'technical_problems' => 'array',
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
