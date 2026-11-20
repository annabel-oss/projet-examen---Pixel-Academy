<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CourseRepository;
use App\Repository\CategoryRepository;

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
    public function course(CourseRepository $courseRepository, string $slug): Response
    {
        $course = $courseRepository->findOneBy([
            'slug' => $slug,
            'isPublished' => true,
        ]);

        if (!$course) {
            throw $this->createNotFoundException('Ce cours n\'existe pas.');
        }

        return $this->render('courses/details.html.twig', [
            'course' => $course,
        ]);
    }
    #[Route('/courses/category/{slug}', name:'app_courses_category')]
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
