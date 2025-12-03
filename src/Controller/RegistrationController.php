<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\User;
use App\Form\RegistrationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Récupération des champs spécifiques client
            $nom = $form->get('nom')->getData();
            $telephone = $form->get('telephone')->getData();
            $gener = $form->get('gener')->getData();

            // Utiliser le nom client comme username de connexion
            $user->setUsername($nom);

            // Hash le mot de passe
            $user->setPassword(
                $passwordHasher->hashPassword($user, $user->getPassword())
            );

            // Crée aussi l'entité Client pour le tableau admin (email, nom, téléphone, genre)
            $client = new Client();
            $client->setEmail($user->getEmail());
            $client->setNom($nom);
            $client->setTelephone($telephone);
            $client->setGener($gener);

            $entityManager->persist($user);
            $entityManager->persist($client);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription réussie! Vous pouvez maintenant vous connecter.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'form' => $form,
        ]);
    }
}
