<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Genre;
use App\Entity\MovieReview;

final class MovieReviewNormalizer
{
    /**
     * @return array<string, mixed>
     */
    public function normalize(MovieReview $review): array
    {
        return [
            'id' => $review->getId(),
            'title' => $review->getTitle(),
            'movieTitle' => $review->getMovieTitle(),
            'director' => $review->getDirector(),
            'releaseYear' => $review->getReleaseYear(),
            'rating' => $review->getRating(),
            'content' => $review->getContent(),
            'posterUrl' => $review->getPosterUrl(),
            'containsSpoilers' => $review->containsSpoilers(),
            'published' => $review->isPublished(),
            'createdAt' => $review->getCreatedAt()->format(DATE_ATOM),
            'updatedAt' => $review->getUpdatedAt()->format(DATE_ATOM),
            'genres' => array_map(
                static fn (Genre $genre): array => [
                    'id' => $genre->getId(),
                    'name' => $genre->getName(),
                    'slug' => $genre->getSlug(),
                ],
                $review->getGenres()->toArray()
            ),
        ];
    }
}
