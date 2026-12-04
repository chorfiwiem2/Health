<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\FitnessProgramRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/')] // Route racine du site
class PublicController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function home(
        FitnessProgramRepository $programRepository, 
        CategoryRepository $categoryRepository
    ): Response {
         $latestPrograms = $programRepository->findBy([], ['id' => 'DESC'], 3);
         $categories = $categoryRepository->findAll();

         return $this->render('public/index.html.twig', [
            'programs' => $latestPrograms,
            'categories' => $categories,
        ]);
    }

    #[Route('/programmes', name: 'app_public_programs')]
    public function programs(FitnessProgramRepository $programRepository): Response
    {
        $programs = $programRepository->findAll();
        return $this->render('public/programs.html.twig', [
            'programs' => $programs,
        ]);
    }
}