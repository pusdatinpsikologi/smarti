<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Invoice extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'transaction_number',
        'expired_at',
        'due_date',
        'active_date',
        'amount',
        'description',
        'created_by',
        'updated_by',
        'transaction_code',
    ];
    /**
     * @return HasMany<TestPayment,Invoice>
     */
    public function testPayments(): HasMany
    {
        return $this->hasMany(TestPayment::class);
    }
}
