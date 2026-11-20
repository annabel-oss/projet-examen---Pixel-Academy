<?php

namespace App\Controller;

use App\Repository\NewsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class NewsController extends AbstractController
{
   #[Route('/news', name: 'app_news')]
public function index(Request $request, NewsRepository $repository): Response
{
    $perPage = 3;                                         // actus par page
    $total = $repository->count([]);                      // nombre total d'actus
    $pages = max(1, (int) ceil($total / $perPage));       // nombre de pages
    $page = min($pages, max(1, $request->query->getInt('page', 1)));   // page demandée

    $news = $repository->findBy(
        [],
        ['createdAt' => 'DESC'],
        $perPage,                                         // limit : combien
        ($page - 1) * $perPage                            // offset : à partir d'où
    );

    return $this->render('news/index.html.twig', [
        'news' => $news,
        'page' => $page,
        'pages' => $pages,
    ]);
}
}
