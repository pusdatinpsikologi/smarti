<?php

namespace App\Enums;

enum TestStatus: string
{
    case DRAFT = 'draft';
    case ACTIVATED = 'activated';
    case DEACTIVATED = 'deactivated';
}
