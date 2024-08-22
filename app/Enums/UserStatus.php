<?php

namespace App\Enums;

enum UserStatus: string
{
    case INDIVIDUAL = 'individual';
    case COMPANY = 'company';
    case PRACTITIONER = 'practitioner';
}
