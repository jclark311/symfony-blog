<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\MovieReview;
use App\Form\MovieReviewType;
use App\Repository\MovieReviewRepository;
use App\Repository\GenreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/reviews', name: 'app_movie_review_')]
class MovieReviewController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        Request $request,
        MovieReviewRepository $movieReviewRepository,
        GenreRepository $genreRepository
    ): Response {
        $genreSlug = $request->query->getString('genre');

        $activeGenre = null;

        if ($genreSlug !== '') {
            $activeGenre = $genreRepository->findOneBy([
                'slug' => $genreSlug,
            ]);

            if ($activeGenre === null) {
                throw $this->createNotFoundException(
                    sprintf('Genre "%s" was not found.', $genreSlug)
                );
            }
        }

        return $this->render('movie_review/index.html.twig', [
            'reviews' => $movieReviewRepository->findPublishedByGenre(
                $activeGenre?->getSlug()
            ),
            'genres' => $genreRepository->findUsedByPublishedReviews(),
            'activeGenre' => $activeGenre,
        ]);
        // $reviews = $movieReviewRepository->findBy(
        //     ['published' => true],
        //     ['createdAt' => 'DESC']
        // );

        // return $this->render('movie_review/index.html.twig', [
        //     'reviews' => $reviews,
        // ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $review = new MovieReview();

        $form = $this->createForm(MovieReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($review);
            $entityManager->flush();

            $this->addFlash(
                'success',
                $review->isPublished()
                    ? 'The movie review was published.'
                    : 'The movie review was saved as a draft.'
            );

            return $this->redirectToRoute('app_movie_review_show', [
                'id' => $review->getId(),
            ]);
        }

        return $this->render('movie_review/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(MovieReview $review): Response
    {
        if (!$review->isPublished()) {
            throw $this->createNotFoundException(
                'This movie review is not published.'
            );
        }
        return $this->render('movie_review/show.html.twig', [
            'review' => $review,
        ]);
    }
}
