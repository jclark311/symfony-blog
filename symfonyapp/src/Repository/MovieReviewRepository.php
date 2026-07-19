<?php

namespace App\Repository;

use App\Entity\MovieReview;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<MovieReview>
 */
class MovieReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MovieReview::class);
    }

    /**
     * @return MovieReview[]
     */
    public function findPublishedByGenre(?string $genreSlug = null): array
    {
        $queryBuilder = $this->createQueryBuilder('review')
            ->leftJoin('review.genres', 'genre')
            ->addSelect('genre')
            ->andWhere('review.published = :published')
            ->setParameter('published', true)
            ->orderBy('review.createdAt', 'DESC');

        if ($genreSlug !== null && $genreSlug !== '') {
            $queryBuilder
                ->andWhere('genre.slug = :genreSlug')
                ->setParameter('genreSlug', $genreSlug);
        }

        return $queryBuilder
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return MovieReview[] Returns an array of MovieReview objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?MovieReview
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
