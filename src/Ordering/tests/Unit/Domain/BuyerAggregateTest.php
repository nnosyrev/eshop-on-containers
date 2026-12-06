<?php

namespace App\Tests\Unit\Domain;

use App\Domain\Aggregate\Buyer\Buyer;
use App\Domain\Aggregate\Buyer\PaymentMethod;
use App\Domain\Exception\OrderingDomainException;
use DateInterval;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class BuyerAggregateTest extends TestCase
{
    public function testCreateBuyerSuccess(): void
    {
        // Arrange
        $identity = 'uuid';
        $name = 'fakeUser';

        // Act
        $buyer = new Buyer($identity, $name);

        // Assert
        $this->assertNotNull($buyer);
    }

    public function testCreateBuyerFail(): void
    {
        // Arrange
        $identity = '';
        $name = 'fakeUser';

        // Act - Assert
        $this->expectException(OrderingDomainException::class);

        new Buyer($identity, $name);
    }

    public function testAddPaymentSuccess(): void
    {
        // Arrange
        $cardTypeId = 1;
        $alias = 'fakeAlias';
        $cardNumber = '124';
        $securityNumber = '1234';
        $cardHolderName = 'FakeHolderNAme';
        $expiration = new DateTimeImmutable()->add(new DateInterval('P1Y'));
        $orderId = 1;
        $name = 'fakeUser';
        $identity = 'guid';

        // Act
        $buyer = new Buyer($identity, $name);
        $paymentMethod = $buyer->verifyOrAddPaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration, $orderId);

        // Assert
        $this->assertNotNull($paymentMethod);
    }

    public function testCreatePaymentMethodSuccess(): void
    {
        // Arrange
        $cardTypeId = 1;
        $alias = 'fakeAlias';
        $cardNumber = '124';
        $securityNumber = '1234';
        $cardHolderName = 'FakeHolderName';
        $expiration = new DateTimeImmutable()->add(new DateInterval('P1Y'));

        // Act
        $paymentMethod = new PaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration);

        // Assert
        $this->assertNotNull($paymentMethod);
    }

    public function testCreatePaymentMethodExpirationFail(): void
    {
        // Arrange
        $cardTypeId = 1;
        $alias = 'fakeAlias';
        $cardNumber = '124';
        $securityNumber = '1234';
        $cardHolderName = 'FakeHolderName';
        $expiration = new DateTimeImmutable()->sub(new DateInterval('P1Y'));

        // Act - Assert
        $this->expectException(OrderingDomainException::class);

        new PaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration);
    }

    public function testPaymentMethodIsEqualTo(): void
    {
        // Arrange
        $cardTypeId = 1;
        $alias = 'fakeAlias';
        $cardNumber = '124';
        $securityNumber = '1234';
        $cardHolderName = 'FakeHolderName';
        $expiration = new DateTimeImmutable()->add(new DateInterval('P1Y'));

        // Act
        $paymentMethod = new PaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration);
        $result = $paymentMethod->isEqualTo($cardTypeId, $cardNumber, $expiration);

        // Assert
        $this->assertTrue($result);
    }

    public function testAddNewPaymentMethodRaisesNewEvent(): void
    {
        // Arrange
        $cardTypeId = 1;
        $alias = 'fakeAlias';
        $cardNumber = '124';
        $securityNumber = '1234';
        $cardHolderName = 'FakeHolderNAme';
        $expiration = new DateTimeImmutable()->add(new DateInterval('P1Y'));
        $orderId = 1;
        $name = 'fakeUser';
        $identity = 'guid';

        // Act
        $buyer = new Buyer($identity, $name);
        $buyer->verifyOrAddPaymentMethod($cardTypeId, $alias, $cardNumber, $securityNumber, $cardHolderName, $expiration, $orderId);

        // Assert
        $this->assertEquals(1, \count($buyer->domainEvents));
    }
}
