<?php

namespace App\Repository;

use App\Entity\WeightUnit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method WeightUnit|null find($id, $lockMode = null, $lockVersion = null)
 * @method WeightUnit|null findOneBy(array $criteria, array $orderBy = null)
 * @method WeightUnit[]    findAll()
 * @method WeightUnit[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class WeightUnitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WeightUnit::class);
    }
}
