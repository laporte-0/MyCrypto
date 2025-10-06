<?php

namespace App\DataFixtures;

use App\Entity\Wallet;
use App\Entity\CryptoAsset;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $wallet = new Wallet();
        $wallet->setName('Main Wallet');
        $wallet->setDescription('This is my primary crypto wallet');
        $manager->persist($wallet);
        
        $btc = new CryptoAsset();
        $btc->setName('Bitcoin');
        $btc->setSymbol('BTC');
        $btc->setQuantity(1.25);
        $btc->setWallet($wallet);
        $manager->persist($btc);
        
        $eth = new CryptoAsset();
        $eth->setName('Ethereum');
        $eth->setSymbol('ETH');
        $eth->setQuantity(10.5);
        $eth->setWallet($wallet);
        $manager->persist($eth);
        
        $manager->flush();
    }
}
