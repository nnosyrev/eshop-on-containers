<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class GracePeriodConfirmedIntegrationEvent
{
    public function __construct(public int $orderId) {}
}
