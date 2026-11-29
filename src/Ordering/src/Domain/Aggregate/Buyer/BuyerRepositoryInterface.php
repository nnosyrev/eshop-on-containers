<?php

namespace App\Domain\Aggregate\Buyer;

interface BuyerRepositoryInterface
{
    public function add(Buyer $buyer): Buyer;

    public function update(Buyer $buyer): Buyer;

    public function find(string $identityGuid): ?Buyer;

    public function findById(int $id): ?Buyer;
}
