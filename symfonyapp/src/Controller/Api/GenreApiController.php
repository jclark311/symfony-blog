<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\Genre;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/genres', name: 'api_genres_')]
final class GenreApiController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        GenreRepository $genreRepository
    ): JsonResponse {
        $genres = $genreRepository->findUsedByPublishedReviews();

        return $this->json([
            'genres' => array_map(
                static fn (Genre $genre): array => [
                    'id' => $genre->getId(),
                    'name' => $genre->getName(),
                    'slug' => $genre->getSlug(),
                ],
                $genres
            ),
        ]);
    }

    #[Route('/all', name: 'all', methods: ['GET'])]
    public function all(
        GenreRepository $genreRepository
    ): JsonResponse {
        $genres = $genreRepository->findBy([], ['name' => 'ASC']);

        return $this->json([
            'genres' => array_map(
                static fn (Genre $genre): array => [
                    'id' => $genre->getId(),
                    'name' => $genre->getName(),
                    'slug' => $genre->getSlug(),
                ],
                $genres
            ),
        ]);
    }
}
