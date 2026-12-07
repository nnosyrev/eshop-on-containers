<?php

namespace App\Api\IntegrationEvent\Event;

use App\Domain\Aggregate\Order\OrderStatus;

final readonly class OrderStatusChangedToCancelledIntegrationEvent
{
    public function __construct(
        public int $orderId,
        public OrderStatus $orderStatus,
        public string $buyerName,
        public string $buyerIdentityGuid,
    ) {}
}
