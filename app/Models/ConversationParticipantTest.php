<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class ConversationParticipantTest extends Model
{
    use HasFactory, SoftDeletes, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['message', 'created_by', 'status'];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(ParticipantTest::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(ParticipantTest::class, 'receiver_id');
    }
}
