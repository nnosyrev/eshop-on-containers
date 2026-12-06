<?php

namespace App\Tests\Unit\Domain;

use App\Domain\Aggregate\Order\Address;
use App\Domain\Aggregate\Order\Order;
use App\Domain\Aggregate\Order\OrderItem;
use App\Domain\DomainEvent\OrderStartedDomainEvent;
use App\Domain\Exception\OrderingDomainException;
use DateInterval;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class OrderAggregateTest extends TestCase
{
    public function testCreateOrderItemSuccess(): void
    {
        // Arrange
        $productId = 1;
        $productName = "FakeProductName";
        $unitPrice = 12;
        $discount = 15;
        $pictureUrl = "FakeUrl";
        $units = 5;

        // Act
        $orderItem = new OrderItem($productId, $productName, $unitPrice, $discount, $pictureUrl, $units);

        // Assert
        $this->assertNotNull($orderItem);
    }

    public function testInvalidNumberOfUnits(): void
    {
        // Arrange
        $productId = 1;
        $productName = "FakeProductName";
        $unitPrice = 12;
        $discount = 15;
        $pictureUrl = "FakeUrl";
        $units = -1;

        // Act - Assert
        $this->expectException(OrderingDomainException::class);

        new OrderItem($productId, $productName, $unitPrice, $discount, $pictureUrl, $units);
    }

    public function testInvalidTotalOfOrderItemLowerThanDiscountApplied(): void
    {
        // Arrange
        $productId = 1;
        $productName = "FakeProductName";
        $unitPrice = 12;
        $discount = 15;
        $pictureUrl = "FakeUrl";
        $units = 1;

        // Act - Assert
        $this->expectException(OrderingDomainException::class);

        new OrderItem($productId, $productName, $unitPrice, $discount, $pictureUrl, $units);
    }

    public function testInvalidDiscountSetting(): void
    {
        // Arrange
        $productId = 1;
        $productName = "FakeProductName";
        $unitPrice = 12;
        $discount = 15;
        $pictureUrl = "FakeUrl";
        $units = 5;

        // Act
        $fakeOrderItem = new OrderItem($productId, $productName, $unitPrice, $discount, $pictureUrl, $units);

        // Assert
        $this->expectException(OrderingDomainException::class);

        $fakeOrderItem->setDiscount(-1);
    }

    public function testInvalidUnitsSetting(): void
    {
        // Arrange
        $productId = 1;
        $productName = "FakeProductName";
        $unitPrice = 12;
        $discount = 15;
        $pictureUrl = "FakeUrl";
        $units = 5;

        // Act
        $fakeOrderItem = new OrderItem($productId, $productName, $unitPrice, $discount, $pictureUrl, $units);

        // Assert
        $this->expectException(OrderingDomainException::class);

        $fakeOrderItem->addUnits(-1);
    }

    public function testWhenAddTwoTimesOnTheSameItemThenTheTotalOfOrderShouldBeTheSumOfTheTwoItems(): void
    {
        // Arrange
        $order = new Order(
            'userId',
            'fakeName',
            new Address('street', 'city', 'state', 'country', 'zipCode'),
            cardTypeId: 5,
            cardNumber: '12',
            cardSecurityNumber: '123',
            cardHolderName: 'name',
            cardExpiration: new DateTimeImmutable()->add(new DateInterval('P1Y'))
        );

        // Act
        $order->addOrderItem(1, 'cup', 10, 0, '');
        $order->addOrderItem(1, 'cup', 10, 0, '');

        // Assert
        $this->assertEquals(20, $order->getTotal());
    }

    public function testAddNewOrderRaisesNewEvent(): void
    {
        // Arrange - Act
        $order = new Order(
            'userId',
            'fakeName',
            new Address('street', 'city', 'state', 'country', 'zipCode'),
            cardTypeId: 5,
            cardNumber: '12',
            cardSecurityNumber: '123',
            cardHolderName: 'name',
            cardExpiration: new DateTimeImmutable()->add(new DateInterval('P1Y'))
        );

        // Assert
        $this->assertEquals(1, \count($order->domainEvents));
    }

    public function testAddEventOrderExplicitlyRaisesNewEvent(): void
    {
        // Arrange
        $cardTypeId = 5;
        $cardNumber = '12';
        $cardSecurityNumber = '123';
        $cardHolderName = 'FakeName';
        $cardExpiration = new DateTimeImmutable()->add(new DateInterval('P1Y'));

        // Act
        $order = new Order("1", "fakeName", new Address('street', 'city', 'state', 'country', 'zipCode'), $cardTypeId, $cardNumber, $cardSecurityNumber, $cardHolderName, $cardExpiration);
        $order->addDomainEvent(new OrderStartedDomainEvent($order, 'fakeName', '1', $cardTypeId, $cardNumber, $cardSecurityNumber, $cardHolderName, $cardExpiration));

        // Assert
        $this->assertEquals(2, \count($order->domainEvents));
    }

    public function testClearDomainEvents(): void
    {
        // Arrange - Act
        $order = new Order(
            'userId',
            'fakeName',
            new Address('street', 'city', 'state', 'country', 'zipCode'),
            cardTypeId: 5,
            cardNumber: '12',
            cardSecurityNumber: '123',
            cardHolderName: 'name',
            cardExpiration: new DateTimeImmutable()->add(new DateInterval('P1Y'))
        );

        $order->clearDomainEvents();

        // Assert
        $this->assertEquals(0, \count($order->domainEvents));
    }
}
