<?php

namespace App\Repository;

use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class WarehouseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Warehouse::class);
    }

    public function findAllWithProductsCount(): array
    {
        return $this->createQueryBuilder('warehouse')
            ->select('warehouse', 'COUNT(product.id) AS productsCount')
            ->leftJoin('warehouse.products', 'product')
            ->groupBy('warehouse.id')
            ->orderBy('warehouse.name')
            ->getQuery()
            ->getResult();
    }
}
