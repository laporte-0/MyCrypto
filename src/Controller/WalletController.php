<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Wallet;
use Doctrine\Persistence\ManagerRegistry;

class WalletController extends AbstractController
{
    #[Route('/wallet', name: 'wallet_index', methods: ['GET'])]
    public function index(ManagerRegistry $doctrine): Response
    {
        // Récupérer tous les wallets
        $repo = $doctrine->getRepository(Wallet::class);
        $wallets = $repo->findAll();
        return $this->render('wallet/index.html.twig', [
            'wallets' => $wallets,
        ]);
    }
    #[Route('/wallet/{id}', name: 'wallet_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(ManagerRegistry $doctrine, int $id): Response
    {
        $repo = $doctrine->getRepository(Wallet::class);
        $wallet = $repo->find($id);
        
        if (!$wallet) {
            throw $this->createNotFoundException('Wallet non trouvé : id ' . $id);
        }
        
        return $this->render('wallet/show.html.twig', [
            'wallet' => $wallet,
        ]);
    }
    
}