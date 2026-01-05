<?php

namespace App\Controller;

use App\Entity\Portfolio;
use App\Entity\Member;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use App\Entity\CryptoAsset;
use App\Form\PortfolioType;
use App\Repository\PortfolioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/portfolio')]
final class PortfolioController extends AbstractController
{
    #[Route('/', name: 'app_portfolio_index', methods: ['GET'])]
    public function index(PortfolioRepository $portfolioRepository): Response
    {
        
        if ($this->isGranted('ROLE_ADMIN')) {
            $portfolios = $portfolioRepository->findAll();
        }
        else {
            $member = $this->getUser();
            
            
            $publicPortfolios = $portfolioRepository->findBy(['publiee' => true]);
            
            
            $privatePortfolios = [];
            if ($member) {
                $privatePortfolios = $portfolioRepository->findBy([
                    'publiee' => false,
                    'createur' => $member
                ]);
            }
            
            
            $portfolios = array_merge($publicPortfolios, $privatePortfolios);
        }
        
        return $this->render('portfolio/index.html.twig', [
            'portfolios' => $portfolios,
        ]);
    }

    #[Route('/new/{id}', name: 'app_portfolio_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, Member $member): Response
    {
        
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $current = $this->getUser();
            if ($current && $current === $member) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot create a portfolio for another member!");
        }
        
        $portfolio = new Portfolio();
        
        $portfolio->setCreateur($member);
        
        $form = $this->createForm(PortfolioType::class, $portfolio);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($portfolio);
            $entityManager->flush();
            
            return $this->redirectToRoute(
                'app_member_show',
                ['id' => $member->getId()],
                Response::HTTP_SEE_OTHER
                );
        }
        
        return $this->render('portfolio/new.html.twig', [
            'portfolio' => $portfolio,
            'form'      => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_portfolio_show', methods: ['GET'])]
    public function show(Portfolio $portfolio): Response
    {
        $hasAccess = false;
        
        if ($this->isGranted('ROLE_ADMIN') || $portfolio->isPubliee()) {
            $hasAccess = true;
        } else {
            $member = $this->getUser();
            if ($member && $member === $portfolio->getCreateur()) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot access the requested resource!");
        }
        
        return $this->render('portfolio/show.html.twig', [
            'portfolio' => $portfolio,
        ]);
    }
    
    #[Route('/{id}/edit', name: 'app_portfolio_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Portfolio $portfolio, EntityManagerInterface $entityManager): Response
    {
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $member = $this->getUser();
            if ($member && $member === $portfolio->getCreateur()) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot edit another member's portfolio!");
        }
        
        $form = $this->createForm(PortfolioType::class, $portfolio);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute(
                'app_member_show',
                ['id' => $portfolio->getCreateur()->getId()],
                Response::HTTP_SEE_OTHER
                );
        }

        return $this->render('portfolio/edit.html.twig', [
            'portfolio' => $portfolio,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_portfolio_delete', methods: ['POST'])]
    public function delete(Request $request, Portfolio $portfolio, EntityManagerInterface $entityManager): Response
    {
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } else {
            $member = $this->getUser();
            if ($member && $member === $portfolio->getCreateur()) {
                $hasAccess = true;
            }
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot delete another member's portfolio!");
        }
        
        $memberId = $portfolio->getCreateur()->getId();
        
        if ($this->isCsrfTokenValid('delete'.$portfolio->getId(), $request->request->get('_token'))) {
            $entityManager->remove($portfolio);
            $entityManager->flush();
        }
        
        return $this->redirectToRoute(
            'app_member_show',
            ['id' => $memberId],
            Response::HTTP_SEE_OTHER
            );
    }
    
    #[Route(
        '/{portfolio_id}/asset/{cryptoasset_id}',
        name: 'app_portfolio_cryptoasset_show',
        methods: ['GET']
        )]
        public function cryptoAssetShow(
            #[MapEntity(id: 'portfolio_id')]
            Portfolio $portfolio,
            #[MapEntity(id: 'cryptoasset_id')]
            CryptoAsset $cryptoAsset
            ): Response {
                if (! $portfolio->getCryptoAssets()->contains($cryptoAsset)) {
                    throw $this->createNotFoundException("Couldn't find such a crypto asset in this portfolio!");
                }
                
                $hasAccess = false;
                if ($this->isGranted('ROLE_ADMIN') || $portfolio->isPubliee()) {
                    $hasAccess = true;
                } else {
                    $member = $this->getUser();
                    if ($member && $member === $portfolio->getCreateur()) {
                        $hasAccess = true;
                    }
                }
                
                if (! $hasAccess) {
                    throw $this->createAccessDeniedException("You cannot access the requested resource!");
                }
                
                return $this->render('portfolio/cryptoasset_show.html.twig', [
                    'portfolio'   => $portfolio,
                    'cryptoAsset' => $cryptoAsset,
                ]);
        }
        
           

}
