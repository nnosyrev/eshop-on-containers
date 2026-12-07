<?php

namespace App\Api\IntegrationEvent\Event;

use App\Domain\Aggregate\Order\OrderStatus;

final readonly class OrderStatusChangedToAwaitingValidationIntegrationEvent
{
    public function __construct(
        public int $orderId,
        public OrderStatus $orderStatus,
        public string $buyerName,
        public string $buyerIdentityGuid,
        public array $orderStockItems,
    ) {}
}

final readonly class OrderStockItem
{
    public function __construct(
        public int $productId,
        public int $units,
    ) {}
}
