<?php

namespace App\Interfaces;

interface NotificationChannelInterface
{
    public function send($user, string $message);
}