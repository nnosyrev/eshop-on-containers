<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class OrderPaymentFailedIntegrationEvent
{
    public function __construct(public int $orderId) {}
}
