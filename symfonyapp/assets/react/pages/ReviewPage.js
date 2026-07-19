import React, { useEffect, useState } from 'react';
import {
    Link,
    useParams,
} from 'react-router-dom';
import { apiFetch } from '../api.js';

export default function ReviewPage() {
    const { id } = useParams();

    const [review, setReview] = useState(null);
    const [error, setError] = useState('');

    useEffect(() => {
        const controller = new AbortController();

        apiFetch(`/api/reviews/${id}`, {
            signal: controller.signal,
        })
            .then((data) => {
                setReview(data.review);
            })
            .catch((requestError) => {
                if (requestError.name !== 'AbortError') {
                    setError('The review could not be found.');
                }
            });

        return () => controller.abort();
    }, [id]);

    if (error) {
        return (
            <main className="movie-review-page">
                <div className="error-message">{error}</div>
            </main>
        );
    }

    if (!review) {
        return (
            <main className="movie-review-page">
                <p>Loading review…</p>
            </main>
        );
    }

    return (
        <main className="movie-review-page">
            <article className="movie-review">
                <header className="movie-review__header">
                    <Link
                        to="/reviews"
                        className="movie-review__back-link"
                    >
                        ← Back to reviews
                    </Link>

                    <p className="movie-review__eyebrow">
                        Movie Review
                    </p>

                    <h1 className="movie-review__title">
                        {review.title}
                    </h1>

                    <time dateTime={review.createdAt}>
                        {new Date(review.createdAt).toLocaleDateString(
                            undefined,
                            {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                            },
                        )}
                    </time>
                </header>

                <section className="movie-review__movie">
                    {review.posterUrl && (
                        <img
                            src={review.posterUrl}
                            alt={`${review.movieTitle} poster`}
                            className="movie-review__poster"
                        />
                    )}

                    <div className="movie-review__movie-details">
                        <h2>{review.movieTitle}</h2>

                        {review.director && (
                            <p>Directed by {review.director}</p>
                        )}

                        {review.releaseYear && (
                            <p>Released in {review.releaseYear}</p>
                        )}

                        <span className="movie-review__rating">
                            {review.rating}/10
                        </span>
                    </div>
                </section>

                <nav
                    className="movie-review__genres"
                    aria-label="Movie genres"
                >
                    {review.genres.map((genre) => (
                        <Link
                            key={genre.id}
                            to={`/reviews?genre=${encodeURIComponent(
                                genre.slug,
                            )}`}
                            className="genre-tag"
                        >
                            {genre.name}
                        </Link>
                    ))}
                </nav>

                {review.containsSpoilers && (
                    <aside className="movie-review__spoiler-warning">
                        <strong>Spoiler warning:</strong> This review
                        contains plot details.
                    </aside>
                )}

                <section className="movie-review__content">
                    {review.content
                        .split('\n')
                        .map((paragraph, index) => (
                            <p key={`${index}-${paragraph.slice(0, 10)}`}>
                                {paragraph}
                            </p>
                        ))}
                </section>
            </article>
        </main>
    );
}
