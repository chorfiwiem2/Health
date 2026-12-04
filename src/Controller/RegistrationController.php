<?php

namespace App\Controller;

use App\Entity\Member;
use App\Entity\Nutritionist;
use App\Entity\Trainer;
use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Security\SecurityControllerAuthenticator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, 
        UserPasswordHasherInterface $userPasswordHasher, 
        EntityManagerInterface $entityManager,
        UserAuthenticatorInterface $userAuthenticator,
        SecurityControllerAuthenticator $authenticator
    ): Response {
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $accountType = $form->get('accountType')->getData();

            if ($accountType === 'trainer') {
                $finalUser = new Trainer();
                $finalUser->setRoles(['ROLE_TRAINER']);
            } elseif ($accountType === 'nutritionist') {
                $finalUser = new Nutritionist();
                $finalUser->setRoles(['ROLE_NUTRITIONIST']);
            } else {
                $finalUser = new Member();
                $finalUser->setRoles(['ROLE_MEMBER']);
            }
            
            // Donner le rôle MEMBER à l'inscription
            $finalUser->setEmail($user->getEmail());
            $finalUser->setFirstName($user->getFirstName());
            $finalUser->setLastName($user->getLastName());
            $finalUser->setPassword(
                $userPasswordHasher->hashPassword($finalUser, $form->get('plainPassword')->getData())
            );

            $finalUser->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($finalUser);
            $entityManager->flush();

            return $userAuthenticator->authenticateUser(
                $finalUser,
                $authenticator,
                $request
            );
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }
}}