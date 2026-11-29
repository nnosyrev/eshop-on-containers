<?php

namespace App\Infrastructure\Repository;

use App\Domain\Aggregate\Buyer\Buyer;
use App\Domain\Aggregate\Buyer\BuyerRepositoryInterface;
use App\Infrastructure\Mapper\BuyerMapper;
use App\Infrastructure\ORM\Entity\BuyerEntity;
use Doctrine\ORM\EntityManagerInterface;

final readonly class BuyerRepository implements BuyerRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private BuyerMapper $buyerMapper,
    ) {}

    public function add(Buyer $buyer): Buyer
    {
        $buyerEntity = $this->buyerMapper->createEntityFromAggregate($buyer);

        $this->save($buyerEntity);

        return $buyer;
    }

    public function update(Buyer $buyer): Buyer
    {
        /** @var BuyerEntity */
        $buyerEntity = $this->em->getUnitOfWork()->tryGetById($buyer->id, BuyerEntity::class);

        if ($buyerEntity === false) {
            throw new \Exception('There is no entity with this ID in the Doctrine.');
        }

        $this->buyerMapper->updateEntityFromAggregate($buyerEntity, $buyer);

        $this->save($buyerEntity);

        return $buyer;
    }

    public function find(string $identityGuid): ?Buyer
    {
        /** @var BuyerEntity */
        $buyerEntity = $this->em->getRepository(BuyerEntity::class)->findOneByIdentityGuid($identityGuid);

        if (empty($buyerEntity)) {
            return null;
        }

        return $this->buyerMapper->createAggregateFromEntity($buyerEntity);
    }

    public function findById(int $id): ?Buyer
    {
        /** @var BuyerEntity */
        $buyerEntity = $this->em->getRepository(BuyerEntity::class)->findOneById($id);

        if (empty($buyerEntity)) {
            return null;
        }

        return $this->buyerMapper->createAggregateFromEntity($buyerEntity);
    }

    private function save(BuyerEntity $buyerEntity): void
    {
        foreach ($buyerEntity->getPaymentMethods() as $paymentMethodEntity) {
            $this->em->persist($paymentMethodEntity);
        }

        $this->em->persist($buyerEntity);
        $this->em->flush();
    }
}
