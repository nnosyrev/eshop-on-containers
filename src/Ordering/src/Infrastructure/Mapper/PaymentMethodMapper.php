<?php

namespace App\Infrastructure\Mapper;

use App\Domain\Aggregate\Buyer\PaymentMethod;
use App\Infrastructure\ORM\Entity\BuyerEntity;
use App\Infrastructure\ORM\Entity\CardTypeEntity;
use App\Infrastructure\ORM\Entity\PaymentMethodEntity;
use Doctrine\ORM\EntityManagerInterface;
use ReflectionClass;

final readonly class PaymentMethodMapper
{
    public function __construct(
        private EntityManagerInterface $em,
    ) {}

    public function createEntityFromAggregate(PaymentMethod $paymentMethod, BuyerEntity $buyerEntity): PaymentMethodEntity
    {
        $paymentMethodEntity = new PaymentMethodEntity()
            ->setId($paymentMethod->id)
            ->setBuyer($buyerEntity)
        ;

        $this->updateEntityFromAggregate($paymentMethodEntity, $paymentMethod);

        return $paymentMethodEntity;
    }

    public function updateEntityFromAggregate(PaymentMethodEntity $paymentMethodEntity, PaymentMethod $paymentMethod): void
    {
        $paymentMethodEntity
            ->setAlias($paymentMethod->alias)
            ->setCardHolderName($paymentMethod->cardHolderName)
            ->setCardNumber($paymentMethod->cardNumber)
            ->setExpiration($paymentMethod->expiration)
            ->setCardType($paymentMethod->cardTypeId ? $this->em->getReference(CardTypeEntity::class, $paymentMethod->cardTypeId) : null)
        ;
    }

    public function createAggregateFromEntity(PaymentMethodEntity $paymentMethodEntity): PaymentMethod
    {
        $reflection = new ReflectionClass(PaymentMethod::class);

        $paymentMethod = $reflection->newInstanceWithoutConstructor();

        $reflection->getProperty('id')->setValue($paymentMethod, $paymentMethodEntity->getId());
        $reflection->getProperty('alias')->setValue($paymentMethod, $paymentMethodEntity->getAlias());
        $reflection->getProperty('cardHolderName')->setValue($paymentMethod, $paymentMethodEntity->getCardHolderName());
        $reflection->getProperty('cardNumber')->setValue($paymentMethod, $paymentMethodEntity->getCardNumber());
        $reflection->getProperty('expiration')->setValue($paymentMethod, $paymentMethodEntity->getExpiration());
        $reflection->getProperty('cardTypeId')->setValue($paymentMethod, $paymentMethodEntity?->getCardType()?->getId());

        return $paymentMethod;
    }
}
