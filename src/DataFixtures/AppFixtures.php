<?php

namespace App\DataFixtures;

use App\Entity\Member;
use App\Entity\CryptoAsset;
use App\Entity\Portfolio;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture implements DependentFixtureInterface
{
    /**
     * Doit rester cohérent avec MemberFixtures::membersGenerator()
     */
    private function membersGenerator(): \Generator
    {
        yield ['alice@localhost',  '123456', 'Alice'];
        yield ['bob@localhost',    '123456', 'Bob'];
        yield ['charlie@localhost','123456', 'Charlie'];
    }
    
    /**
     * On dépend des membres (et wallets) créés dans MemberFixtures.
     */
    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
        ];
    }
    
    public function load(ObjectManager $manager): void
    {
        foreach ($this->membersGenerator() as [$email, $_plainPassword, $name]) {
            /** @var Member|null $member */
            $member = $manager->getRepository(Member::class)
            ->findOneBy(['email' => $email]);
            
            if (!$member) {
                continue;
            }
            
            $wallet = $member->getWallet();
            if (!$wallet) {
                
                continue;
            }
            
            
            $cryptoAssets = [];
            
            for ($i = 1; $i <= 5; $i++) {
                $asset = new CryptoAsset();
                $asset->setName(sprintf('Asset %d de %s', $i, $name));
                $asset->setSymbol(sprintf('SYM%d_%s', $i, strtoupper(substr($name, 0, 1))));
                $asset->setQuantity(mt_rand(1, 100) / 10.0); // ex: 3.2, 7.8, ...
                
                $asset->setWallet($wallet);
                
                $manager->persist($asset);
                $cryptoAssets[] = $asset;
            }
            
            
            for ($p = 1; $p <= 2; $p++) {
                $portfolio = new Portfolio();
                $portfolio->setDescription(sprintf('Portfolio %d de %s', $p, $name));
                $portfolio->setCreateur($member);
                $portfolio->setPubliee(true);
                
               
                foreach (array_slice($cryptoAssets, 0, 3) as $asset) {
                    $portfolio->addCryptoAsset($asset);
                }
                
                $manager->persist($portfolio);
            }
        }
        
        $manager->flush();
    }
}
