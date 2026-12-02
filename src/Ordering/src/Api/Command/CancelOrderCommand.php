<?php

namespace App\Api\Command;

final readonly class CancelOrderCommand
{
    public function __construct(public int $orderId) {}
}
