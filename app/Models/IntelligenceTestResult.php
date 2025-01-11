<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mews\Purifier\Casts\CleanHtml;
use Parables\Cuid\GeneratesCuid;

class IntelligenceTestResult extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['total_score', 'created_by', 'interpretation'];

    protected function casts(): array
    {
        return [
            'interpretation_details' => CleanHtml::class,
        ];
    }

    public function purchasedTestUser(): BelongsTo
    {
        return $this->belongsTo(PurchasedTestUser::class, 'purchased_test_user_id');
    }

    public function participantPurchasedTest(): BelongsTo
    {
        return $this->belongsTo(ParticipantPurchasedTest::class, 'participant_purchased_tests_id');
    }
}
