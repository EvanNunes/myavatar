<?php

namespace App\Repository;

use App\Entity\VerifiedAccount;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<VerifiedAccount>
 */
class VerifiedAccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, VerifiedAccount::class);
    }

    //    /**
    //     * @return VerifiedAccount[] Returns an array of VerifiedAccount objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('v.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

        public function getAccountParUserEtSite($user,$site): ?VerifiedAccount
        {
            return $this->createQueryBuilder('v')
                ->andWhere('v.user = :user')
                ->andWhere('v.site = :site')
                ->setParameter('user', $user)
                ->setParameter('site', $site)
                ->getQuery()
                ->getOneOrNullResult()
            ;
        }
}
