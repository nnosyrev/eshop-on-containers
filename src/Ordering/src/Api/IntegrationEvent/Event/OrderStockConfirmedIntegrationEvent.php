<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class OrderStockConfirmedIntegrationEvent
{
    public function __construct(public int $orderId) {}
}
