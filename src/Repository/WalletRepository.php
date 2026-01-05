<?php

namespace App\Repository;

use App\Entity\Wallet;
use App\Entity\CryptoAsset;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Wallet>
 */
class WalletRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Wallet::class);
    }
    
    public function save(Wallet $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
    
    /**
     * Suppression d'un wallet + de tous ses CryptoAssets
     */
    public function remove(Wallet $entity, bool $flush = false): void
    {
        $em = $this->getEntityManager();
        
        /** @var CryptoAsset[] $assets */
        $assets = $entity->getCryptoAssets()->toArray();
        
        $cryptoAssetRepo = $em->getRepository(CryptoAsset::class);
        
        
        foreach ($assets as $asset) {
            
            $cryptoAssetRepo->remove($asset, false);
        }
        
        
        $em->remove($entity);
        
        if ($flush) {
            $em->flush();
        }
    }
}
