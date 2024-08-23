<?php

namespace App\Enums;

enum VoucherStatus: string
{
    case REDEEMED = 'Reedemed';
    case NOT_REDEEMED = 'Not Reedemed';
}
