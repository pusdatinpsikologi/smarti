<?php

namespace App\Models\InterestAndCareerTest;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Parables\Cuid\GeneratesCuid;

class SocialFacilitatingNorm extends Model
{
    use HasFactory, GeneratesCuid;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = [
        'gender',
        'ap_raw',
        'ap_percentile',
        'ap_std_error',
        'ap_standard_score',
        'ap_t_score',
        'ap_category',
        'pc_raw',
        'pc_percentile',
        'pc_std_error',
        'pc_standard_score',
        'pc_t_score',
        'pc_category',
        'op_raw',
        'op_percentile',
        'op_std_error',
        'op_standard_score',
        'op_t_score',
        'op_category',
    ];
}
