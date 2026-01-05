<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Entity\Wallet;
use Doctrine\Persistence\ManagerRegistry;
use App\Repository\WalletRepository;

class WalletController extends AbstractController
{
    #[Route('/', name: 'wallet_index', methods: ['GET'])]
    public function index(WalletRepository $walletRepository): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            $wallets = $walletRepository->findAll();
        }
        else {
            $member = $this->getUser();
            $wallets = [];
            
            if ($member && $member->getWallet()) {
                $wallets = [$member->getWallet()];
            }
        }
        
        return $this->render('wallet/index.html.twig', [
            'wallets' => $wallets,
        ]);
    }
    
    #[Route('/{id}', name: 'wallet_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(ManagerRegistry $doctrine, int $id): Response
    {
        $repo = $doctrine->getRepository(Wallet::class);
        $wallet = $repo->find($id);
        
        if (! $wallet) {
            throw $this->createNotFoundException('Wallet non trouvé : id ' . $id);
        }
        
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
            throw $this->createAccessDeniedException("You cannot access another member's wallet!");
        }
        
        return $this->render('wallet/show.html.twig', [
            'wallet' => $wallet,
        ]);
    }
    
    // Fonction ajoutée uniquement pour les besoins du STEP 22 :
    // elle permet de tester le scénario de suppression d’un Wallet.
    // Ce test est déclenché via la commande de démonstration située dans
    // src/Command/TestDeleteWalletCommand.php,
    // et n’est pas utilisée dans les flux normaux de l’application.
    #[Route('/{id}', name: 'wallet_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        Wallet $wallet,
        WalletRepository $walletRepository
        ): Response {
            if ($this->isCsrfTokenValid('delete'.$wallet->getId(), $request->request->get('_token'))) {
                $walletRepository->remove($wallet, true);
            }
            
            
            return $this->redirectToRoute('wallet_index', [], Response::HTTP_SEE_OTHER);
    }
    
}