<?php

namespace App\DataFixtures;

use App\Entity\Member;
use App\Entity\Wallet;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MemberFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
        ) {
    }
    
    /**
     * Génère les comptes membres de test (ROLE_USER).
     */
    private function membersGenerator(): \Generator
    {
        yield ['alice@localhost',  '123456', 'Alice'];
        yield ['bob@localhost',    '123456', 'Bob'];
        yield ['charlie@localhost','123456', 'Charlie'];
    }
    
    public function load(ObjectManager $manager): void
    {
        // --- COMPTE ADMIN POUR LES TESTS ---
        $admin = new Member();
        $admin->setEmail('admin@localhost');
        $admin->setNom('Administrateur');
        $admin->setRoles(['ROLE_ADMIN']);
        
        $hashedAdmin = $this->hasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedAdmin);
        
        // Wallet de l’admin (obligatoire car la colonne wallet_id est NOT NULL)
        $adminWallet = new Wallet();
        $adminWallet->setName('Wallet de l’administrateur');
        $adminWallet->setDescription('Portefeuille principal de l’administrateur');
        $adminWallet->setMember($admin);
        
        $manager->persist($admin);
        $manager->persist($adminWallet);
        
        // --- COMPTES UTILISATEURS CLASSIQUES ---
        foreach ($this->membersGenerator() as [$email, $plainPassword, $name]) {
            $member = new Member();
            $member->setEmail($email);
            $member->setNom($name);
            $member->setRoles(['ROLE_USER']);
            
            $hashed = $this->hasher->hashPassword($member, $plainPassword);
            $member->setPassword($hashed);
            
            $wallet = new Wallet();
            $wallet->setName(sprintf('Wallet de %s', $name));
            $wallet->setDescription(sprintf('Portefeuille principal de %s', $name));
            $wallet->setMember($member);
            
            $manager->persist($member);
            $manager->persist($wallet);
        }
        
        $manager->flush();
    }
}
