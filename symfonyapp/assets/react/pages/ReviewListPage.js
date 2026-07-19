import React, { useEffect, useState } from 'react';
import {
    Link,
    useSearchParams,
} from 'react-router-dom';
import { apiFetch } from '../api.js';
import ReviewCard from '../components/ReviewCard.js';

export default function ReviewListPage() {
    const [searchParams] = useSearchParams();
    const genreSlug = searchParams.get('genre') || '';

    const [reviews, setReviews] = useState([]);
    const [genres, setGenres] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    useEffect(() => {
        const controller = new AbortController();

        setLoading(true);
        setError('');

        const reviewUrl = genreSlug
            ? `/api/reviews?genre=${encodeURIComponent(genreSlug)}`
            : '/api/reviews';

        Promise.all([
            apiFetch(reviewUrl, {
                signal: controller.signal,
            }),
            apiFetch('/api/genres', {
                signal: controller.signal,
            }),
        ])
            .then(([reviewData, genreData]) => {
                setReviews(reviewData.reviews);
                setGenres(genreData.genres);
            })
            .catch((requestError) => {
                if (requestError.name !== 'AbortError') {
                    setError('The reviews could not be loaded.');
                }
            })
            .finally(() => {
                if (!controller.signal.aborted) {
                    setLoading(false);
                }
            });

        return () => controller.abort();
    }, [genreSlug]);

    const activeGenre = genres.find(
        (genre) => genre.slug === genreSlug,
    );

    return (
        <main className="movie-review-index">
            <div className="movie-review-index__container">
                <header className="movie-review-index__header">
                    <div>
                        <p className="movie-review-index__eyebrow">
                            Movie Blog
                        </p>

                        <h1>
                            {activeGenre
                                ? `${activeGenre.name} Movie Reviews`
                                : 'Movie Reviews'}
                        </h1>
                    </div>

                    <Link
                        to="/reviews/new"
                        className="button button-primary"
                    >
                        Write a review
                    </Link>
                </header>

                <nav
                    className="genre-filter"
                    aria-label="Filter reviews by genre"
                >
                    <Link
                        to="/reviews"
                        className={
                            genreSlug === ''
                                ? 'genre-filter__tag genre-filter__tag--active'
                                : 'genre-filter__tag'
                        }
                    >
                        All genres
                    </Link>

                    {genres.map((genre) => (
                        <Link
                            key={genre.id}
                            to={`/reviews?genre=${encodeURIComponent(
                                genre.slug,
                            )}`}
                            className={
                                genre.slug === genreSlug
                                    ? 'genre-filter__tag genre-filter__tag--active'
                                    : 'genre-filter__tag'
                            }
                        >
                            {genre.name}
                        </Link>
                    ))}
                </nav>

                {loading && <p>Loading reviews…</p>}

                {error && (
                    <div className="error-message">
                        {error}
                    </div>
                )}

                {!loading && !error && reviews.length === 0 && (
                    <section className="movie-review-index__empty">
                        <h2>No reviews found</h2>

                        <p>
                            There are no published reviews in this genre.
                        </p>
                    </section>
                )}

                {!loading && !error && reviews.length > 0 && (
                    <section className="movie-review-grid">
                        {reviews.map((review) => (
                            <ReviewCard
                                key={review.id}
                                review={review}
                            />
                        ))}
                    </section>
                )}
            </div>
        </main>
    );
}
