<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\UserProfileType;
use App\Form\ChangePasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Repository\CommentRepository;

final class ProfilUserController extends AbstractController
{
    #[Route('/profil/user', name: 'app_profil_user')]
    public function index(CommentRepository $commentRepository): Response
    {
        // Tous les commentaires de l'utilisateur connecté, du plus récent au plus ancien
        $comments = $commentRepository->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC']
        );

        return $this->render('profil_user/index.html.twig', [
            'comments' => $comments,
        ]);
    }

    #[Route('/profil/edit', name: 'app_profil_edit')]
    public function edit(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $form = $this->createForm(UserProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            $this->addFlash('success', 'Ton profil a bien été modifié.');

            return $this->redirectToRoute('app_profil_user');
        }

        return $this->render('profil_user/edit.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/profil/password', name: 'app_profil_password')]
    public function password(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $form = $this->createForm(ChangePasswordType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = $form->get('newPassword')->getData();

            $user->setPassword($passwordHasher->hashPassword($user, $newPassword));
            $user->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->flush();

            $this->addFlash('success', 'Ton mot de passe a bien été modifié.');

            return $this->redirectToRoute('app_profil_user');
        }

        return $this->render('profil_user/password.html.twig', [
            'form' => $form,
        ]);
    }
}
