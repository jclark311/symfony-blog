import React, { useEffect, useState } from 'react';
import { Link, NavLink } from 'react-router-dom';
import { apiFetch } from '../api.js';

export default function Header() {
    const [genres, setGenres] = useState([]);

    useEffect(() => {
        const controller = new AbortController();

        apiFetch('/api/genres', {
            signal: controller.signal,
        })
            .then((data) => {
                setGenres(data.genres);
            })
            .catch((error) => {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            });

        return () => controller.abort();
    }, []);

    return (
        <header className="site-header">
            <div className="site-header__container">
                <Link to="/" className="site-header__brand">
                    Movie Blog
                </Link>

                <nav
                    className="site-header__navigation"
                    aria-label="Main navigation"
                >
                    <NavLink to="/">Home</NavLink>
                    <NavLink to="/reviews">Reviews</NavLink>
                    <NavLink to="/reviews/new">
                        Write a review
                    </NavLink>
                </nav>
            </div>

            {genres.length > 0 && (
                <nav
                    className="site-header__genres"
                    aria-label="Movie genres"
                >
                    <div className="site-header__genres-inner">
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
        </header>
    );
}
