<?php

namespace App\Controller\Nutritionist;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/nutritionist', name: 'app_nutritionist_')]
#[IsGranted('ROLE_NUTRITIONIST')]
final class NutritionistDashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(): Response
    {
        return $this->render('nutritionist/nutritionist_dashboard/index.html.twig', [
            'controller_name' => 'NutritionistDashboardController',
        ]);
    }
}
