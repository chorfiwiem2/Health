<?php

namespace App\Controller;

use App\Entity\NutritionPlan;
use App\Form\NutritionPlanType;
use App\Repository\NutritionPlanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/nutrition/plan')]
final class NutritionPlanController extends AbstractController
{
    #[Route(name: 'app_nutrition_plan_index', methods: ['GET'])]
    public function index(NutritionPlanRepository $nutritionPlanRepository): Response
    {
        return $this->render('nutrition_plan/index.html.twig', [
            'nutrition_plans' => $nutritionPlanRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_nutrition_plan_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $nutritionPlan = new NutritionPlan();
        $form = $this->createForm(NutritionPlanType::class, $nutritionPlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($nutritionPlan);
            $entityManager->flush();

            return $this->redirectToRoute('app_nutrition_plan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('nutrition_plan/new.html.twig', [
            'nutrition_plan' => $nutritionPlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_nutrition_plan_show', methods: ['GET'])]
    public function show(NutritionPlan $nutritionPlan): Response
    {
        return $this->render('nutrition_plan/show.html.twig', [
            'nutrition_plan' => $nutritionPlan,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_nutrition_plan_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, NutritionPlan $nutritionPlan, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(NutritionPlanType::class, $nutritionPlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_nutrition_plan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('nutrition_plan/edit.html.twig', [
            'nutrition_plan' => $nutritionPlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_nutrition_plan_delete', methods: ['POST'])]
    public function delete(Request $request, NutritionPlan $nutritionPlan, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$nutritionPlan->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($nutritionPlan);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_nutrition_plan_index', [], Response::HTTP_SEE_OTHER);
    }
}
