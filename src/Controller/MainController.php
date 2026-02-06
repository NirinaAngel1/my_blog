<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ArticleRepository;

final class MainController extends AbstractController
{
    #[Route('/main', name: 'app_main')]
    public function index(ArticleRepository $articleRepository): Response
    {
        $articles = $articleRepository->findByRecentPublished();
        return $this->render('main/index.html.twig', [
            'controller_name' => 'Page d\'accueil',
            'articles' => $articles
        ]);
    }
}
