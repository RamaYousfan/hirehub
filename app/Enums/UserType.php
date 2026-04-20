<?php

namespace App\Enums;

enum UserType: string
{
    case CLIENT = 'client';
    case FREELANCER = 'freelancer';
}