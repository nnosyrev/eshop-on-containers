<?php

namespace App\Api\Command;

use App\Domain\Aggregate\Order\OrderRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CancelOrderCommandHandler
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository
    ) {}

    public function __invoke(CancelOrderCommand $command): bool
    {
        $order = $this->orderRepository->findById($command->orderId);

        if (empty($order)) {
            return false;
        }

        $order->setCancelledStatus();

        $this->orderRepository->update($order);

        return true;
    }
}
