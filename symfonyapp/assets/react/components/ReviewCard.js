import React from 'react';
import { Link } from 'react-router-dom';

export default function ReviewCard({ review }) {
    const excerpt =
        review.content.length > 160
            ? `${review.content.slice(0, 160)}…`
            : review.content;

    return (
        <article className="movie-review-card">
            <Link
                to={`/reviews/${review.id}`}
                className="movie-review-card__poster-link"
            >
                {review.posterUrl ? (
                    <img
                        src={review.posterUrl}
                        alt={`${review.movieTitle} poster`}
                        className="movie-review-card__poster"
                        loading="lazy"
                    />
                ) : (
                    <div className="movie-review-card__placeholder">
                        {review.movieTitle.charAt(0).toUpperCase()}
                    </div>
                )}
            </Link>

            <div className="movie-review-card__body">
                <div className="movie-review-card__topline">
                    <span className="movie-review-card__rating">
                        {review.rating}/10
                    </span>

                    {review.containsSpoilers && (
                        <span className="movie-review-card__spoiler">
                            Spoilers
                        </span>
                    )}
                </div>

                <p className="movie-review-card__movie-title">
                    {review.movieTitle}

                    {review.releaseYear && (
                        <> ({review.releaseYear})</>
                    )}
                </p>

                <h2 className="movie-review-card__title">
                    <Link to={`/reviews/${review.id}`}>
                        {review.title}
                    </Link>
                </h2>

                {review.genres.length > 0 && (
                    <div className="movie-review-card__genres">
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
                    </div>
                )}

                <p className="movie-review-card__excerpt">
                    {excerpt}
                </p>

                <Link
                    to={`/reviews/${review.id}`}
                    className="movie-review-card__read-link"
                >
                    Read review →
                </Link>
            </div>
        </article>
    );
}
