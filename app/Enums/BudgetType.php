<?php

namespace App\Enums;

enum BudgetType: string
{
    case FIXED = 'fixed';
    case HOURLY = 'hourly';
}