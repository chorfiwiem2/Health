<?php

namespace App\Controller;

use App\Entity\ProgramExercise;
use App\Form\ProgramExerciseType;
use App\Repository\ProgramExerciseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/program/exercise')]
final class ProgramExerciseController extends AbstractController
{
    #[Route(name: 'app_program_exercise_index', methods: ['GET'])]
    public function index(ProgramExerciseRepository $programExerciseRepository): Response
    {
        return $this->render('program_exercise/index.html.twig', [
            'program_exercises' => $programExerciseRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_program_exercise_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $programExercise = new ProgramExercise();
        $form = $this->createForm(ProgramExerciseType::class, $programExercise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($programExercise);
            $entityManager->flush();

            return $this->redirectToRoute('app_program_exercise_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('program_exercise/new.html.twig', [
            'program_exercise' => $programExercise,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_program_exercise_show', methods: ['GET'])]
    public function show(ProgramExercise $programExercise): Response
    {
        return $this->render('program_exercise/show.html.twig', [
            'program_exercise' => $programExercise,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_program_exercise_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, ProgramExercise $programExercise, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProgramExerciseType::class, $programExercise);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_program_exercise_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('program_exercise/edit.html.twig', [
            'program_exercise' => $programExercise,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_program_exercise_delete', methods: ['POST'])]
    public function delete(Request $request, ProgramExercise $programExercise, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$programExercise->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($programExercise);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_program_exercise_index', [], Response::HTTP_SEE_OTHER);
    }
}
