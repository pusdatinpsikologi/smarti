<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Parables\Cuid\GeneratesCuid;

class MeasuringInstrumentSubtest extends Model
{
    use GeneratesCuid, SoftDeletes;

    protected $table = 'measuring_instrument_subtests';

    public static function cuidColumn(): string
    {
        return 'app_id';
    }
}
