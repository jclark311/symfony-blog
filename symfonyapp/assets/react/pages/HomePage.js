import React, { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { apiFetch } from '../api.js';
import ReviewCard from '../components/ReviewCard.js';

export default function HomePage() {
    const [reviews, setReviews] = useState([]);
    const [genres, setGenres] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        Promise.all([
            apiFetch('/api/reviews'),
            apiFetch('/api/genres'),
        ])
            .then(([reviewData, genreData]) => {
                setReviews(reviewData.reviews.slice(0, 6));
                setGenres(genreData.genres);
            })
            .finally(() => setLoading(false));
    }, []);

    return (
        <main className="homepage">
            <section className="homepage-hero">
                <div className="homepage-hero__content">
                    <p className="homepage-hero__eyebrow">
                        Independent Movie Reviews
                    </p>

                    <h1>
                        Honest reviews for people who love movies
                    </h1>

                    <p className="homepage-hero__description">
                        Discover new releases, revisit classic films,
                        and find your next movie-night pick.
                    </p>

                    <div className="homepage-hero__actions">
                        <Link
                            to="/reviews"
                            className="button button-primary"
                        >
                            Browse all reviews
                        </Link>

                        <Link
                            to="/reviews/new"
                            className="button button-secondary"
                        >
                            Write a review
                        </Link>
                    </div>
                </div>
            </section>

            {genres.length > 0 && (
                <nav
                    className="homepage-genre-nav"
                    aria-label="Browse by genre"
                >
                    <span className="homepage-genre-nav__label">
                        Browse by genre
                    </span>

                    <div className="homepage-genre-nav__links">
                        {genres.map((genre) => (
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
                    </div>
                </nav>
            )}

            <section className="homepage-section">
                <div className="homepage-section__heading">
                    <h2>Latest movie reviews</h2>

                    <Link to="/reviews">
                        View all reviews →
                    </Link>
                </div>

                {loading ? (
                    <p>Loading reviews…</p>
                ) : (
                    <div className="homepage-review-grid">
                        {reviews.map((review) => (
                            <ReviewCard
                                key={review.id}
                                review={review}
                            />
                        ))}
                    </div>
                )}
            </section>
        </main>
    );
}
