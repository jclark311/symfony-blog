<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Genre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Genre>
 */
final class GenreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Genre::class);
    }

    /**
     * Returns genres currently assigned to published reviews.
     *
     * @return Genre[]
     */
    public function findUsedByPublishedReviews(): array
    {
        return $this->createQueryBuilder('genre')
            ->innerJoin('genre.movieReviews', 'review')
            ->andWhere('review.published = :published')
            ->setParameter('published', true)
            ->groupBy('genre.id')
            ->orderBy('genre.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
