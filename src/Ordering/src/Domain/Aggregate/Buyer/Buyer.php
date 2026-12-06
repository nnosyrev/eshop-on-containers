<?php

namespace App\Domain\Aggregate\Buyer;

use App\Domain\Aggregate\AbstractAggregate;
use App\Domain\Aggregate\AggregateRootInterface;
use App\Domain\DomainEvent\BuyerAndPaymentMethodVerifiedDomainEvent;
use App\Domain\Exception\OrderingDomainException;
use DateTimeImmutable;

class Buyer extends AbstractAggregate implements AggregateRootInterface
{
    /**
     * @var PaymentMethod[]
     */
    public private(set) array $paymentMethods = [];

    public function __construct(public readonly string $identityGuid, public readonly string $name)
    {
        if (trim($identityGuid) === '') {
            throw new OrderingDomainException('Empty identity guid');
        }

        if (trim($name) === '') {
            throw new OrderingDomainException('Empty name.');
        }
    }

    public function verifyOrAddPaymentMethod(
        int $cardTypeId,
        string $alias,
        string $cardNumber,
        string $securityNumber,
        string $cardHolderName,
        DateTimeImmutable $expiration,
        int $orderId
    ): PaymentMethod {
        $payment = $this->findExistingPayment($cardTypeId, $cardNumber, $expiration);

        if (is_null($payment)) {
            $payment = new PaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration);

            $this->paymentMethods[] = $payment;
        }

        $this->addDomainEvent(new BuyerAndPaymentMethodVerifiedDomainEvent($this, $payment, $orderId));

        return $payment;
    }

    private function findExistingPayment(int $cardTypeId, string $cardNumber, DateTimeImmutable $expiration): ?PaymentMethod
    {
        foreach ($this->paymentMethods as $payment) {
            if ($payment->isEqualTo($cardTypeId, $cardNumber, $expiration)) {
                return $payment;
            }
        }

        return null;
    }
}
