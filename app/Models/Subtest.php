<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class Subtest extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    public function testComponents(): BelongsTo
    {
        return $this->belongsTo(TestComponent::class, 'test_component_id');
    }

    public function measuringInstruments(): BelongsToMany
    {
        return $this->belongsToMany(MeasuringInstrument::class, 'measuring_instrument_subtests')
            ->using(MeasuringInstrumentSubtest::class)
            ->withTimestamps();
    }
}
