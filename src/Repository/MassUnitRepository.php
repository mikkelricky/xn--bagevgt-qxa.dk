<?php

namespace App\Repository;

use App\Entity\MassUnit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method MassUnit|null find($id, $lockMode = null, $lockVersion = null)
 * @method MassUnit|null findOneBy(array $criteria, array $orderBy = null)
 * @method MassUnit[]    findAll()
 * @method MassUnit[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class MassUnitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MassUnit::class);
    }
}
