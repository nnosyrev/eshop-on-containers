<?php

namespace App\Infrastructure\Mapper;

use App\Domain\Aggregate\Buyer\Buyer;
use App\Infrastructure\ORM\Entity\BuyerEntity;
use Doctrine\ORM\EntityManagerInterface;
use ReflectionClass;

final readonly class BuyerMapper
{
    public function __construct(
        private EntityManagerInterface $em,
        private PaymentMethodMapper $paymentMethodMapper,
    ) {}

    public function createEntityFromAggregate(Buyer $buyer): BuyerEntity
    {
        $buyerEntity = new BuyerEntity()
            ->setId($buyer->id);

        $this->doUpdateEntityFromAggregate($buyerEntity, $buyer);

        foreach ($buyer->paymentMethods as $paymentMethod) {
            $paymentMethodEntity = $this->paymentMethodMapper->createEntityFromAggregate($paymentMethod, $buyerEntity);

            $buyerEntity->addPaymentMethod($paymentMethodEntity);
        }

        return $buyerEntity;
    }

    public function updateEntityFromAggregate(BuyerEntity $buyerEntity, Buyer $buyer): void
    {
        $this->doUpdateEntityFromAggregate($buyerEntity, $buyer);

        foreach ($buyer->paymentMethods as $paymentMethod) {
            if (!empty($paymentMethod->id)) {
                foreach ($buyerEntity->getPaymentMethods() as $paymentMethodEntity) {
                    if ($paymentMethod->id === $paymentMethodEntity->getId()) {
                        $this->paymentMethodMapper->updateEntityFromAggregate($paymentMethodEntity, $paymentMethod);
                    }
                }
            } else {
                $paymentMethodEntity = $this->paymentMethodMapper->createEntityFromAggregate($paymentMethod, $buyerEntity);

                $buyerEntity->addPaymentMethod($paymentMethodEntity);
            }
        }
    }

    private function doUpdateEntityFromAggregate(BuyerEntity $buyerEntity, Buyer $buyer): void
    {
        $buyerEntity
            ->setIdentityGuid($buyer->identityGuid)
            ->setName($buyer->name)
        ;
    }

    public function createAggregateFromEntity(BuyerEntity $buyerEntity): Buyer
    {
        $reflection = new ReflectionClass(Buyer::class);

        $buyer = $reflection->newInstanceWithoutConstructor();

        $reflection->getProperty('id')->setValue($buyer, $buyerEntity->getId());
        $reflection->getProperty('identityGuid')->setValue($buyer, $buyerEntity->getIdentityGuid());
        $reflection->getProperty('name')->setValue($buyer, $buyerEntity->getName());

        // Payment methods
        $paymentMethods = [];
        foreach ($buyerEntity->getPaymentMethods() as $paymentMethodEntity) {
            $paymentMethods[] = $this->paymentMethodMapper->createAggregateFromEntity($paymentMethodEntity);
        }

        $reflection->getProperty('paymentMethods')->setValue($buyer, $paymentMethods);

        return $buyer;
    }
}
