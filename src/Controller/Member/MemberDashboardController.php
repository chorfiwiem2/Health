<?php

namespace App\Controller\Member;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/membre', name: 'app_member_')]
#[IsGranted('ROLE_MEMBER')]
final class MemberDashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        return $this->render('member/member_dashboard/index.html.twig', [
            'controller_name' => 'MemberDashboardController',
        ]);
    }
}
