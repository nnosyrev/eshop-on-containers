<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class OrderStartedIntegrationEvent
{
    public function __construct(public int $userId) {}
}
