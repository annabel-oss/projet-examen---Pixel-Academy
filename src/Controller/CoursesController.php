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

        // 1. Seulement pour un utilisateur connecté
        if ($user) {
            // 2. A-t-il déjà donné son avis sur CE cours ?
            $alreadyCommented = null !== $commentRepository->findOneBy([
                'user' => $user,
                'course' => $course,
            ]);

            // 3. Sinon, on prépare le formulaire
            if (!$alreadyCommented) {
                $comment = new Comment();
                $commentForm = $this->createForm(CommentType::class, $comment);
                $commentForm->handleRequest($request);

                if ($commentForm->isSubmitted() && $commentForm->isValid()) {
                    // 4. Le contrôleur remplit ce que le visiteur ne saisit pas
                    $comment->setUser($user);
                    $comment->setCourse($course);

                    $entityManager->persist($comment);
                    $entityManager->flush();

                    $this->addFlash('success', 'Merci ! Ton avis a bien été publié.');

                    return $this->redirectToRoute('app_course', [
                        'slug' => $course->getSlug(),
                        'tab' => 'comments',
                    ]);
                }

                // Formulaire envoyé avec des erreurs : on rouvre l'onglet du formulaire
                if ($commentForm->isSubmitted()) {
                    $activeTab = 'form';
                }
            }
        }

        return $this->render('courses/details.html.twig', [
            'course' => $course,
            'commentForm' => $commentForm,
            'alreadyCommented' => $alreadyCommented,
            'activeTab' => $activeTab,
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
}
