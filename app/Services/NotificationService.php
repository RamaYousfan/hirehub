<?php

namespace App\Services;

use App\Interfaces\NotificationChannelInterface;

class NotificationService
{
    protected array $channels;

    public function __construct(array $channels)
    {
        $this->channels = $channels;
    }

    public function notify($user, string $message)
    {
        foreach ($this->channels as $channel) {
            $channel->send($user, $message);
        }
    }
}