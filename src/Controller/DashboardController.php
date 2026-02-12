<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ArticleRepository;
use App\Repository\UserRepository;
use App\Repository\CommentRepository;

final class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        ArticleRepository $articleRepository,
        UserRepository $userRepository,
        CommentRepository $commentRepository
    ): Response
    {
        $count_articles = $articleRepository->count([]);
        $count_publishedArticle = $articleRepository->count(['isPublished'=>true]);
        $count_comments = $commentRepository->count([]);
        $count_users = $userRepository->count([]);
        $article_by_month = $articleRepository->countPublishedByMonth();

        return $this->render('dashboard/index.html.twig', [
            'nb_article'=>$count_articles,
            'nb_article_publie'=>$count_publishedArticle,
            'nb_comment'=>$count_comments,
            'nb_user'=>$count_users,
            'article_par_mois'=>$article_by_month
        ]);
    }
}
