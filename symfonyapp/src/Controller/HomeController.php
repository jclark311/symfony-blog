<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\MovieReviewRepository;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(
        MovieReviewRepository $movieReviewRepository,
        GenreRepository $genreRepository
    ): Response {
        $featuredReview = $movieReviewRepository->findOneBy(
            ['published' => true],
            ['createdAt' => 'DESC']
        );

        $latestReviews = $movieReviewRepository->findBy(
            ['published' => true],
            ['createdAt' => 'DESC'],
            6
        );

        return $this->render('home/index.html.twig', [
            'featuredReview' => $featuredReview,
            'latestReviews' => $latestReviews,
            'genres' => $genreRepository->findAll(),
        ]);
    }
}
