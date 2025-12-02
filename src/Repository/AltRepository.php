<?php

namespace App\Repository;

use App\Entity\Alt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Alt>
 *
 * @method Alt|null find($id, $lockMode = null, $lockVersion = null)
 * @method Alt|null findOneBy(array $criteria, array $orderBy = null)
 * @method Alt[]    findAll()
 * @method Alt[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AltRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Alt::class);
    }

//    /**
//     * @return Alt[] Returns an array of Alt objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Alt
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
