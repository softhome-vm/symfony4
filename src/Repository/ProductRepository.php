<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findAllWithWarehouse(): array
    {
        return $this->createQueryBuilder('product')
            ->addSelect('warehouse')
            ->innerJoin('product.warehouse', 'warehouse')
            ->orderBy('product.name')
            ->getQuery()
            ->getResult();
    }
}
