<?php

namespace App\Repository;

use App\Entity\CryptoAsset;
use App\Entity\Member;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CryptoAsset>
 */
class CryptoAssetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CryptoAsset::class);
    }
    
    public function save(CryptoAsset $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    
    /**
     * Suppression d'un CryptoAsset en nettoyant les relations ManyToMany avec Portfolio
     */
    public function remove(CryptoAsset $entity, bool $flush = false): void
    {
        $em = $this->getEntityManager();
        
        
        $portfolios = $entity->getPortfolios()->toArray();
        
        foreach ($portfolios as $portfolio) {
            $portfolio->removeCryptoAsset($entity);
            $em->persist($portfolio);
        }
        
        
        $em->remove($entity);
        
        if ($flush) {
            $em->flush();
        }
    }
    
    /**
     * @return CryptoAsset[] Returns the crypto assets of the member
     */
    public function findMemberAssets(Member $member): array
    {
        return $this->createQueryBuilder('a')
        ->innerJoin('a.wallet', 'w')
        ->innerJoin('w.member', 'm')
        ->andWhere('m = :member')
        ->setParameter('member', $member)
        ->getQuery()
        ->getResult();
    }
}
