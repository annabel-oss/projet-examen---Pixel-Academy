<?php

namespace App\Controller\Admin;

use App\Repository\CommentRepository;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Comment;
use Doctrine\ORM\EntityManagerInterface;

final class AdminCommentController extends AbstractController
{
    #[Route('/admin/admin_comment', name: 'app_admin_comment')]
    public function users(CommentRepository $repository, Request $request, PaginatorInterface $paginator): Response
    {
        $comments = $repository->findForPaginationFilter();
        $pagination = $paginator->paginate($comments, $request->query->getInt('page', 1), 10);


        return $this->render('admin/admin_comment/index.html.twig', [
            'comments' => $pagination,
        ]);
    }
    #[Route('/admin/comment/{id}/disable', name: 'app_admin_comment_disable', methods: ['POST'])]
    public function disable(Comment $comment, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('disable' . $comment->getId(), $request->getPayload()->getString('_token'))) {
            $comment->setIsActive(false);
            $comment->setIsActive(false);
            $comment->setModerationMessage($request->request->getString('message'));
            $em->flush();

            $this->addFlash('success', 'Commentaire désactivé, l\'utilisateur sera prévenu.');
        }
            return $this->redirectToRoute('app_admin_comment');

    }
    // Réactiver un commentaire (on efface le message)
    #[Route('/admin/comment/{id}/enable', name: 'app_admin_comment_enable', methods: ['POST'])]
    public function enable(Comment $comment, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('enable' . $comment->getId(), $request->getPayload()->getString('_token'))) {
            $comment->setIsActive(false);
            $comment->setIsActive(true);
            $comment->setModerationMessage(null);
            $em->flush();

            $this->addFlash('success', 'Commentaire réactivé.');
        }
            return $this->redirectToRoute('app_admin_comment');
        }

}

