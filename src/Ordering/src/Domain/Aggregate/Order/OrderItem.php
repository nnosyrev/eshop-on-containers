<?php

namespace App\Domain\Aggregate\Order;

use App\Domain\Aggregate\AbstractAggregate;
use App\Domain\Exception\OrderingDomainException;

class OrderItem extends AbstractAggregate
{
    public function __construct(
        public readonly int $productId,
        public readonly string $productName,
        // TODO: have to be decimal
        public readonly float $unitPrice,
        public private(set) float $discount,
        public readonly string $pictureUrl,
        public private(set) int $units = 1
    ) {
        if ($units <= 0) {
            throw new OrderingDomainException('Invalid number of units');
        }

        if (($unitPrice * $units) < $discount) {
            throw new OrderingDomainException('The total of order item is lower than applied discount');
        }
    }

    public function setDiscount(float $discount): void
    {
        if ($discount < 0) {
            throw new OrderingDomainException('Discount is not valid');
        }

        $this->discount = $discount;
    }

    public function addUnits(int $units): void
    {
        if ($units < 0) {
            throw new OrderingDomainException('Invalid units');
        }

        $this->units += $units;
    }
}
