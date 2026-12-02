<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CourseRepository;
use App\Repository\CategoryRepository;
use App\Entity\Comment;
use App\Form\CommentType;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class CoursesController extends AbstractController
{
    #[Route('/courses', name: 'app_courses')]
    public function index(CourseRepository $courseRepository, CategoryRepository $categoryRepository): Response
    {
        $courses = $courseRepository->findBy(
            ['isPublished' => true],
            ['createdAt' => 'DESC'],
        );

        $categories = $categoryRepository->findAll();

        return $this->render('courses/courses.html.twig', [
            'courses' => $courses,
            'categories' => $categories,
            'activeCategory' => null,
        ]);
    }
    #[Route('/courses/category/{slug}', name: 'app_courses_category')]
    public function coursesByCategory(CourseRepository $courseRepository, CategoryRepository $categoryRepository, string $slug): Response
    {
        $category = $categoryRepository->findOneBy(['slug' => $slug]);

        if (!$category) {
            throw $this->createNotFoundException('Cette catégorie n\'existe pas.');
        }

        $courses = $courseRepository->findBy([
            'category' => $category,
            'isPublished' => true,
        ], ['createdAt' => 'DESC']);

        return $this->render('courses/courses.html.twig', [
            'courses' => $courses,
            'categories' => $categoryRepository->findAll(),
            'activeCategory' => $category,
        ]);
    }

    #[Route('/courses/{slug}', name: 'app_course')]
    public function course(
        string $slug,
        Request $request,
        CourseRepository $courseRepository,
        CommentRepository $commentRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $course = $courseRepository->findOneBy(['slug' => $slug, 'isPublished' => true]);

        if (!$course) {
            throw $this->createNotFoundException('Ce cours n\'existe pas.');
        }

        $user = $this->getUser();
        $activeTab = $request->query->get('tab') === 'comments' ? 'comments' : 'profile';
        $alreadyCommented = false;
        $commentForm = null;
        $moderationMessage = null;

        // 1. Seulement pour un utilisateur connecté
        if ($user) {
            // 2. Son avis sur CE cours (qu'il soit actif ou désactivé)
            $existing = $commentRepository->findOneBy([
                'user' => $user,
                'course' => $course,
            ]);

            // "Déjà donné son avis" seulement si l'avis est ACTIF
            $alreadyCommented = $existing !== null && $existing->isActive();

            // 3. Sinon, on prépare le formulaire
            if (!$alreadyCommented) {
                // Avis désactivé : on le réutilise pour qu'il le reformule. Sinon, un nouveau.
                $comment = $existing ?? new Comment();
                $moderationMessage = $existing?->getModerationMessage();

                $commentForm = $this->createForm(CommentType::class, $comment);
                $commentForm->handleRequest($request);

                if ($commentForm->isSubmitted() && $commentForm->isValid()) {
                    if ($existing === null) {
                        // Premier avis
                        $comment->setUser($user);
                        $comment->setCourse($course);
                        $entityManager->persist($comment);
                        $message = 'Merci ! Ton avis a bien été publié.';
                    } else {
                        // Avis reformulé : on le republie et on efface le message
                        $comment->setIsActive(true);
                        $comment->setModerationMessage(null);
                        $message = 'Ton avis a été reformulé et republié.';
                    }

                    $entityManager->flush();
                    $this->addFlash('success', $message);

                    return $this->redirectToRoute('app_course', [
                        'slug' => $course->getSlug(),
                        'tab' => 'comments',
                    ]);
                }

                // Formulaire en erreur, ou avis désactivé à reformuler : on ouvre l'onglet du formulaire
                if ($commentForm->isSubmitted() || $moderationMessage) {
                    $activeTab = 'form';
                }
            }
        }

        return $this->render('courses/details.html.twig', [
            'course' => $course,
            'commentForm' => $commentForm,
            'alreadyCommented' => $alreadyCommented,
            'activeTab' => $activeTab,
            'moderationMessage' => $moderationMessage,
        ]);
    }

}
