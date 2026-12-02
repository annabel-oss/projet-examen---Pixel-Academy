<?php

namespace App\Controller\Admin;

use App\Entity\Course;
use App\Form\CourseType;
use App\Repository\CourseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class AdminCourseController extends AbstractController
{
    // 1. La liste de tous les cours (publiés ou non)
    #[Route('/admin/course', name: 'app_admin_course')]
    public function courses(CourseRepository $repository): Response
    {
        $courses = $repository->findBy([], ['createdAt' => 'DESC']);

        return $this->render('admin/admin_course/index.html.twig', [
            'courses' => $courses,
        ]);
    }

    // 2. Ajouter
    #[Route('/admin/course/new', name: 'app_admin_course_new')]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $course = new Course();
        $course->setIsPublished(true);   // la case "Afficher" est cochée par défaut

        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $course->setSlug($slugger->slug($course->getTitle())->lower()->toString());
            $course->setCreatedAt(new \DateTimeImmutable());

            $em->persist($course);
            $em->flush();

            $this->addFlash('success', 'La formation a bien été ajoutée.');
            return $this->redirectToRoute('app_admin_course');
        }

        return $this->render('admin/admin_course/admin_course_form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Nouvelle formation',
            'buttonLabel' => 'Ajouter',
        ]);
    }

    // 3. Éditer
    #[Route('/admin/course/{id}/edit', name: 'app_admin_course_edit')]
    public function edit(Course $course, Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $course->setUpdatedAt(new \DateTimeImmutable());

            $em->flush();   // pas de persist(): le cours existe déjà

            $this->addFlash('success', 'La formation a bien été modifiée.');
            return $this->redirectToRoute('app_admin_course');
        }

        return $this->render('admin/admin_course/admin_course_form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Modifier la formation',
            'buttonLabel' => 'Enregistrer',
        ]);
    }

    // 4. Afficher / Masquer
    #[Route('/admin/course/{id}/toggle', name: 'app_admin_course_toggle', methods: ['POST'])]
    public function toggle(Course $course, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('toggle' . $course->getId(), $request->getPayload()->getString('_token'))) {
            $course->setIsPublished(!$course->isPublished());
            $em->flush();

            $this->addFlash('success', $course->isPublished() ? 'Formation affichée.' : 'Formation masquée.');
        }

        return $this->redirectToRoute('app_admin_course');
    }

    // 5. Supprimer (POST seulement : un simple lien ne peut pas supprimer par accident)
    #[Route('/admin/course/{id}/delete', name: 'app_admin_course_delete', methods: ['POST'])]
    public function delete(Course $course, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $course->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($course);
            $em->flush();

            $this->addFlash('success', 'La formation a bien été supprimée.');
        }

        return $this->redirectToRoute('app_admin_course');
    }

}
