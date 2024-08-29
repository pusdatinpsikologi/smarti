<?php

namespace App\Enums;

enum VoucherStatus: string
{
    case ACTIVE = 'Active';
    case REDEEMED = 'Reedemed';
    case NOT_REDEEMED = 'Not Reedemed';
    case EXPIRED = 'Expired';
}
