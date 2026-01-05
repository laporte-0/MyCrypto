<?php

namespace App\Controller;

use App\Entity\CryptoAsset;
use App\Entity\Wallet;
use App\Form\CryptoAssetType;
use App\Repository\CryptoAssetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/crypto_asset')]
class CryptoAssetController extends AbstractController
{
    #[Route('/', name: 'app_crypto_asset_index', methods: ['GET'])]
    public function index(CryptoAssetRepository $cryptoAssetRepository): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            $assets = $cryptoAssetRepository->findAll();
        } else {
            $member = $this->getUser();
            $assets = $cryptoAssetRepository->findMemberAssets($member);
        }
        
        return $this->render('crypto_asset/index.html.twig', [
            'crypto_assets' => $assets,
        ]);
    }
    
    #[Route('/new/{id}', name: 'app_crypto_asset_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, Wallet $wallet): Response
    {
       
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $user = $this->getUser();
            $owner = $wallet->getMember();
            if ($user && $owner && $owner === $user) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot add a crypto asset to another member's wallet!");
        }
        
        $cryptoAsset = new CryptoAsset();
        $cryptoAsset->setWallet($wallet);
        
        $form = $this->createForm(CryptoAssetType::class, $cryptoAsset);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imageFile */
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile instanceof UploadedFile) {
                $uploadDir = $this->getParameter('kernel.project_dir').'/public/uploads/crypto_assets';
                $newFilename = uniqid('asset_', true).'.'.$imageFile->guessExtension();
                $imageFile->move($uploadDir, $newFilename);
                $cryptoAsset->setImageFilename($newFilename);
            }
            
            $entityManager->persist($cryptoAsset);
            $entityManager->flush();
            
            return $this->redirectToRoute(
                'wallet_show',
                ['id' => $wallet->getId()],
                Response::HTTP_SEE_OTHER
                );
        }
        
        return $this->render('crypto_asset/new.html.twig', [
            'crypto_asset' => $cryptoAsset,
            'form'         => $form,
        ]);
    }
    
    #[Route('/{id}', name: 'app_crypto_asset_show', methods: ['GET'])]
    public function show(CryptoAsset $cryptoAsset): Response
    {
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $user  = $this->getUser();
            $owner = $cryptoAsset->getWallet() ? $cryptoAsset->getWallet()->getMember() : null;
            if ($user && $owner && $owner === $user) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot access another member's asset!");
        }
        
        return $this->render('crypto_asset/show.html.twig', [
            'crypto_asset' => $cryptoAsset,
        ]);
    }
    
    #[Route('/{id}/edit', name: 'app_crypto_asset_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, CryptoAsset $cryptoAsset, EntityManagerInterface $entityManager): Response
    {
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $user  = $this->getUser();
            $owner = $cryptoAsset->getWallet() ? $cryptoAsset->getWallet()->getMember() : null;
            if ($user && $owner && $owner === $user) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot edit another member's asset!");
        }
        
        $form = $this->createForm(CryptoAssetType::class, $cryptoAsset);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imageFile */
            $imageFile = $form->get('imageFile')->getData();
            
            if ($imageFile instanceof UploadedFile) {
                $uploadDir = $this->getParameter('kernel.project_dir').'/public/uploads/crypto_assets';
                $newFilename = uniqid('asset_', true).'.'.$imageFile->guessExtension();
                $imageFile->move($uploadDir, $newFilename);
                $cryptoAsset->setImageFilename($newFilename);
            }
            
            $entityManager->flush();
            
            return $this->redirectToRoute(
                'app_crypto_asset_show',
                ['id' => $cryptoAsset->getId()],
                Response::HTTP_SEE_OTHER
                );
        }
        
        return $this->render('crypto_asset/edit.html.twig', [
            'crypto_asset' => $cryptoAsset,
            'form'         => $form,
        ]);
    }
    
    #[Route('/{id}', name: 'app_crypto_asset_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        CryptoAsset $cryptoAsset,
        CryptoAssetRepository $cryptoAssetRepository
        ): Response {
            $hasAccess = false;
            if ($this->isGranted('ROLE_ADMIN')) {
                $hasAccess = true;
            } else {
                $user  = $this->getUser();
                $owner = $cryptoAsset->getWallet() ? $cryptoAsset->getWallet()->getMember() : null;
                if ($user && $owner && $owner === $user) {
                    $hasAccess = true;
                }
            }
            
            if (! $hasAccess) {
                throw $this->createAccessDeniedException("You cannot delete another member's asset!");
            }
            
            $walletId = $cryptoAsset->getWallet()->getId();
            
            if ($this->isCsrfTokenValid('delete'.$cryptoAsset->getId(), $request->request->get('_token'))) {
                $cryptoAssetRepository->remove($cryptoAsset, true);
            }
            
            return $this->redirectToRoute(
                'wallet_show',
                ['id' => $walletId],
                Response::HTTP_SEE_OTHER
                );
    }
    
}
