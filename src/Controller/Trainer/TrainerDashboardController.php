<?php

namespace App\Controller\Trainer;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/trainer', name: 'app_trainer_')]
#[IsGranted('ROLE_TRAINER')]
final class TrainerDashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        return $this->render('trainer/trainer_dashboard/index.html.twig', [
            'controller_name' => 'TrainerDashboardController',
        ]);
    }
}
