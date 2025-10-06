<?php

namespace App\Controller;

use App\Entity\CryptoAsset;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CryptoAssetController extends AbstractController
{
    #[Route('/cryptoasset', name: 'cryptoasset_index')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $repo = $doctrine->getRepository(CryptoAsset::class);
        $assets = $repo->findAll();
        
        return $this->render('crypto_asset/index.html.twig', [
            'assets' => $assets,
        ]);
    }
    
    #[Route('/cryptoasset/{id}', name: 'cryptoasset_show')]
    public function show(CryptoAsset $cryptoasset): Response
    {
        return $this->render('crypto_asset/show.html.twig', [
            'cryptoasset' => $cryptoasset,
        ]);
    }
}