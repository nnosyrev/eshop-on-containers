<?php

namespace App\Api\IntegrationEvent\Event;

final readonly class OrderStockRejectedIntegrationEvent
{
    public function __construct(public int $orderId, public array $confirmedOrderStockItems) {}
}

final readonly class ConfirmedOrderStockItem
{
    public function __construct(public int $productId, public bool $hasStock) {}
}
