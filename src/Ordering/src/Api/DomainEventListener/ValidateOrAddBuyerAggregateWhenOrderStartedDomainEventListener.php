<?php

namespace App\Api\DomainEventListener;

use App\Api\IntegrationEvent\Event\OrderStatusChangedToSubmittedIntegrationEvent;
use App\Domain\Aggregate\Buyer\Buyer;
use App\Domain\Aggregate\Buyer\BuyerRepositoryInterface;
use App\Domain\DomainEvent\OrderStartedDomainEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsEventListener]
final readonly class ValidateOrAddBuyerAggregateWhenOrderStartedDomainEventListener
{
    public function __construct(
        private BuyerRepositoryInterface $buyerRepository,
        private MessageBusInterface $eventBus,
    ) {}

    public function __invoke(OrderStartedDomainEvent $domainEvent): void
    {
        $buyer = $this->buyerRepository->find($domainEvent->userId);
        $buyerExisted = !is_null($buyer);

        if (!$buyerExisted) {
            $buyer = new Buyer($domainEvent->userId, $domainEvent->userName);
        }

        $cardTypeId = $domainEvent->cardTypeId !== 0 ? $domainEvent->cardTypeId : 1;

        $buyer->verifyOrAddPaymentMethod(
            $cardTypeId,
            'Payment Method on ' . (new \DateTimeImmutable()->getTimestamp()),
            $domainEvent->cardNumber,
            $domainEvent->cardSecurityNumber,
            $domainEvent->cardHolderName,
            $domainEvent->cardExpiration,
            $domainEvent->order->id,
        );

        if (!$buyerExisted) {
            $this->buyerRepository->add($buyer);
        }

        $order = $domainEvent->order;
        $integrationEvent = new OrderStatusChangedToSubmittedIntegrationEvent($order->id, $order->orderStatus, $buyer->name, $buyer->identityGuid);
        $this->eventBus->dispatch($integrationEvent);
    }
}
