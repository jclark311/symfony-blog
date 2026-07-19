<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Entity\Genre;
use App\Entity\MovieReview;
use App\Repository\GenreRepository;
use App\Repository\MovieReviewRepository;
use App\Service\MovieReviewNormalizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/reviews', name: 'api_reviews_')]
final class MovieReviewApiController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        Request $request,
        MovieReviewRepository $reviewRepository,
        MovieReviewNormalizer $normalizer
    ): JsonResponse {
        $genre = $request->query->getString('genre');

        $reviews = $reviewRepository->findPublishedByGenre(
            $genre !== '' ? $genre : null
        );

        return $this->json([
            'reviews' => array_map(
                $normalizer->normalize(...),
                $reviews
            ),
        ]);
    }

    #[Route('/{id<\d+>}', name: 'show', methods: ['GET'])]
    public function show(
        MovieReview $review,
        MovieReviewNormalizer $normalizer
    ): JsonResponse {
        if (!$review->isPublished()) {
            throw $this->createNotFoundException();
        }

        return $this->json([
            'review' => $normalizer->normalize($review),
        ]);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(
        Request $request,
        GenreRepository $genreRepository,
        ValidatorInterface $validator,
        EntityManagerInterface $entityManager,
        MovieReviewNormalizer $normalizer
    ): JsonResponse {
        $data = $request->toArray();

        $review = new MovieReview();

        $this->hydrateReview(
            $review,
            $data,
            $genreRepository
        );

        $errors = $validator->validate($review);

        if (count($errors) > 0) {
            $validationErrors = [];

            foreach ($errors as $error) {
                $validationErrors[$error->getPropertyPath()][] =
                    $error->getMessage();
            }

            return $this->json(
                ['errors' => $validationErrors],
                JsonResponse::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $entityManager->persist($review);
        $entityManager->flush();

        return $this->json(
            ['review' => $normalizer->normalize($review)],
            JsonResponse::HTTP_CREATED
        );
    }

    /**
     * @param array<string, mixed> $data
     */
    private function hydrateReview(
        MovieReview $review,
        array $data,
        GenreRepository $genreRepository
    ): void {
        $review
            ->setTitle((string) ($data['title'] ?? ''))
            ->setMovieTitle((string) ($data['movieTitle'] ?? ''))
            ->setDirector($this->nullableString($data['director'] ?? null))
            ->setReleaseYear(
                isset($data['releaseYear']) && $data['releaseYear'] !== ''
                    ? (int) $data['releaseYear']
                    : null
            )
            ->setRating((int) ($data['rating'] ?? 0))
            ->setContent((string) ($data['content'] ?? ''))
            ->setPosterUrl(
                $this->nullableString($data['posterUrl'] ?? null)
            )
            ->setContainsSpoilers(
                (bool) ($data['containsSpoilers'] ?? false)
            )
            ->setPublished((bool) ($data['published'] ?? false));

        $genreIds = $data['genreIds'] ?? [];

        if (!is_array($genreIds)) {
            return;
        }

        foreach ($genreIds as $genreId) {
            $genre = $genreRepository->find((int) $genreId);

            if ($genre instanceof Genre) {
                $review->addGenre($genre);
            }
        }
    }

    private function nullableString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = trim($value);

        return $value !== '' ? $value : null;
    }
}
