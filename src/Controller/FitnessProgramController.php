<?php

namespace App\Controller;

use App\Entity\FitnessProgram;
use App\Form\FitnessProgramType;
use App\Repository\FitnessProgramRepository;
use App\Service\Uploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/fitness/program')]
final class FitnessProgramController extends AbstractController
{
    #[Route(name: 'app_fitness_program_index', methods: ['GET'])]
    public function index(FitnessProgramRepository $fitnessProgramRepository): Response
    {
        return $this->render('fitness_program/index.html.twig', [
            'fitness_programs' => $fitnessProgramRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_fitness_program_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, Uploader $uploader): Response
    {
        $fitnessProgram = new FitnessProgram();
        $form = $this->createForm(FitnessProgramType::class, $fitnessProgram);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // ⚠️ On récupère le fichier du champ 'imageFile'
            $imageFile = $form->get('imageFile')->getData();

            if ($imageFile) {
                try {
                    // On upload et on récupère le nom du fichier généré
                    $fitnessProgram->setImageName($uploader->upload($imageFile));
                } catch (FileException $e) {
                    $this->addFlash('error', 'Impossible de télécharger l\'image.');
                    return $this->redirectToRoute('app_fitness_program_new');
                }
            }

            $entityManager->persist($fitnessProgram);
            $entityManager->flush();

            return $this->redirectToRoute('app_fitness_program_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('fitness_program/new.html.twig', [
            'fitness_program' => $fitnessProgram,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_fitness_program_show', methods: ['GET'])]
    public function show(FitnessProgram $fitnessProgram): Response
    {
        return $this->render('fitness_program/show.html.twig', [
            'fitness_program' => $fitnessProgram,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_fitness_program_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FitnessProgram $fitnessProgram, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FitnessProgramType::class, $fitnessProgram);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_fitness_program_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('fitness_program/edit.html.twig', [
            'fitness_program' => $fitnessProgram,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_fitness_program_delete', methods: ['POST'])]
    public function delete(Request $request, FitnessProgram $fitnessProgram, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$fitnessProgram->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($fitnessProgram);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_fitness_program_index', [], Response::HTTP_SEE_OTHER);
    }
}
