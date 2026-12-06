<?php

namespace App\Domain\Aggregate\Buyer;

use App\Domain\Aggregate\AbstractAggregate;
use App\Domain\Exception\OrderingDomainException;
use DateTimeImmutable;

class PaymentMethod extends AbstractAggregate
{
    public function __construct(
        public private(set) int $cardTypeId,
        public private(set) string $alias,
        public private(set) string $cardNumber,
        public private(set) string $securityNumber,
        public private(set) string $cardHolderName,
        public private(set) DateTimeImmutable $expiration,
    ) {
        if ($expiration->getTimestamp() < new DateTimeImmutable()->getTimestamp()) {
            throw new OrderingDomainException('The expiration date must be later than the current date.');
        }
    }

    public function isEqualTo(int $cardTypeId, string $cardNumber, DateTimeImmutable $expiration): bool
    {
        return $this->cardTypeId === $cardTypeId
            && $this->cardNumber === $cardNumber
            && $this->expiration === $expiration;
    }
}
