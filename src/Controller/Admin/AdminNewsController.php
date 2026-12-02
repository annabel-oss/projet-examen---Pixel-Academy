<?php

namespace App\Controller\Admin;

use App\Entity\News;
use App\Form\NewsType;
use App\Repository\NewsRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class AdminNewsController extends AbstractController
{
    #[Route('/admin/news', name: 'app_admin_news')]
    public function index(NewsRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $pagination = $paginator->paginate(
            $repository->findForPagination(),
            $request->query->getInt('page', 1),
            10
        );

        return $this->render('admin/admin_news/index.html.twig', [
            'pagination' => $pagination,
        ]);
    }

    #[Route('/admin/news/new', name: 'app_admin_news_new')]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): Response
    {
        $news = new News();
        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $news->setSlug($slugger->slug($news->getName())->lower()->toString());
            // createdAt est rempli par le constructeur de News

            $em->persist($news);
            $em->flush();

            $this->addFlash('success', 'L\'actualité a bien été ajoutée.');
            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/admin_news/admin_news_form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Nouvelle actualité',
            'buttonLabel' => 'Ajouter',
        ]);
    }

    #[Route('/admin/news/{id}/edit', name: 'app_admin_news_edit')]
    public function edit(News $news, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(NewsType::class, $news);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $news->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();   // pas de persist() : l'actualité existe déjà

            $this->addFlash('success', 'L\'actualité a bien été modifiée.');
            return $this->redirectToRoute('app_admin_news');
        }

        return $this->render('admin/admin_news/admin_news_form.html.twig', [
            'form' => $form,
            'pageTitle' => 'Modifier l\'actualité',
            'buttonLabel' => 'Enregistrer',
        ]);
    }

    #[Route('/admin/news/{id}/delete', name: 'app_admin_news_delete', methods: ['POST'])]
    public function delete(News $news, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $news->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($news);
            $em->flush();

            $this->addFlash('success', 'L\'actualité a bien été supprimée.');
        }
        return $this->redirectToRoute('app_admin_news');
    }
}
