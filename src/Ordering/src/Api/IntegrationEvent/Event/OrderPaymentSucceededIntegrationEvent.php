<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class OrderPaymentSucceededIntegrationEvent
{
    public function __construct(public int $orderId) {}
}
