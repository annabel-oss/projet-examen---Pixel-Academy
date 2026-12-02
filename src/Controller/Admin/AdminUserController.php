<?php

namespace App\Controller\Admin;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Knp\Component\Pager\PaginatorInterface;
use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AdminUserController extends AbstractController
{
    #[Route('/admin/user', name: 'app_admin_user')]
    public function users(UserRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $users = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($users, $request->query->getInt('page', 1), 10);


        return $this->render('admin/admin_user.html.twig', [
            'users' => $pagination,
        ]);
    }

    #[Route('/admin/user/new', name: 'app_admin_user_new')]
    public function new(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword($hasher->hashPassword($user, $form->get('plainPassword')->getData()));
            $user->setRoles(['ROLE_USER']);
            $user->setIsDisabled(false);
            $user->setCreatedAt(new \DateTimeImmutable());
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Utilisateur ajouté.');
            return $this->redirectToRoute('app_admin_user');
        }

        return $this->render('admin/admin_user_new.html.twig', ['form' => $form]);
    }

    #[Route('/admin/user/{id}/toggle', name: 'app_admin_user_toggle', methods: ['POST'])]
    public function toggle(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle' . $user->getId(), $request->getPayload()->getString('_token'))) {
            $user->setIsDisabled(!$user->isDisabled());
            $em->flush();

            $this->addFlash('success', 'Statut modifié.');
        }

        return $this->redirectToRoute('app_admin_user');
    }

    #[Route('/admin/user/{id}/promote', name: 'app_admin_user_promote', methods: ['POST'])]
    public function promote(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('promote' . $user->getId(), $request->getPayload()->getString('_token'))) {
            $user->setRoles(['ROLE_ADMIN']);
            $em->flush();

            $this->addFlash('success', 'Utilisateur promu administrateur.');
        }

        return $this->redirectToRoute('app_admin_user');
    }

    #[Route('/admin/user/{id}/demote', name: 'app_admin_user_demote', methods: ['POST'])]
    public function demote(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('demote' . $user->getId(), $request->getPayload()->getString('_token'))) {
            $user->setRoles(['ROLE_USER']);
            $em->flush();

            $this->addFlash('success', 'Utilisateur rétrogradé.');
        }

        return $this->redirectToRoute('app_admin_user');
    }
}
