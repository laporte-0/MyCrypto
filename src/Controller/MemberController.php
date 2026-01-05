<?php

namespace App\Controller;

use App\Entity\Member;
use App\Repository\PortfolioRepository;
use App\Repository\MemberRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/member')]
class MemberController extends AbstractController
{
    #[Route('/', name: 'app_member_index', methods: ['GET'])]
    public function index(MemberRepository $memberRepository): Response
    {
        
        if (! $this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Only admins can list all members.');
        }
        
        return $this->render('member/index.html.twig', [
            'members' => $memberRepository->findAll(),
        ]);
    }
    
    #[Route('/me', name: 'app_member_me', methods: ['GET'])]
    public function me(PortfolioRepository $portfolioRepository): Response
    {
        $user = $this->getUser();
        
        if (! $user instanceof Member) {
            throw $this->createAccessDeniedException('Vous devez être connecté.');
        }
        
        $portfolios = $portfolioRepository->findBy(['createur' => $user]);
        
        return $this->render('member/show.html.twig', [
            'member'     => $user,
            'portfolios' => $portfolios,
        ]);
    }
    
    #[Route('/{id}', name: 'app_member_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Member $member, PortfolioRepository $portfolioRepository): Response
    {
        $current = $this->getUser();
        
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN')) {
            $hasAccess = true;
        } elseif ($current && $current === $member) {
            $hasAccess = true;
        }
        
        if (! $hasAccess) {
            throw $this->createAccessDeniedException("You cannot access another member's profile!");
        }
        
        $portfolios = $portfolioRepository->findBy(['createur' => $member]);
        
        return $this->render('member/show.html.twig', [
            'member'     => $member,
            'portfolios' => $portfolios,
        ]);
    }
}
