import React, { useEffect, useState } from 'react';
import {
    Link,
    useNavigate,
} from 'react-router-dom';
import { apiFetch } from '../api.js';

const initialForm = {
    title: '',
    movieTitle: '',
    director: '',
    releaseYear: '',
    rating: '5',
    content: '',
    posterUrl: '',
    containsSpoilers: false,
    published: true,
    genreIds: [],
};

export default function ReviewFormPage() {
    const navigate = useNavigate();

    const [form, setForm] = useState(initialForm);
    const [genres, setGenres] = useState([]);
    const [errors, setErrors] = useState({});
    const [submitting, setSubmitting] = useState(false);

    useEffect(() => {
        apiFetch('/api/genres/all')
            .then((data) => setGenres(data.genres))
            .catch(() => {
                setErrors({
                    form: ['Genres could not be loaded.'],
                });
            });
    }, []);

    function updateField(event) {
        const { name, value, checked, type } = event.target;

        setForm((current) => ({
            ...current,
            [name]: type === 'checkbox' ? checked : value,
        }));
    }

    function toggleGenre(genreId) {
        setForm((current) => {
            const selected = current.genreIds.includes(genreId);

            return {
                ...current,
                genreIds: selected
                    ? current.genreIds.filter((id) => id !== genreId)
                    : [...current.genreIds, genreId],
            };
        });
    }

    async function handleSubmit(event) {
        event.preventDefault();

        setSubmitting(true);
        setErrors({});

        try {
            const data = await apiFetch('/api/reviews', {
                method: 'POST',
                body: JSON.stringify({
                    ...form,
                    releaseYear:
                        form.releaseYear === ''
                            ? null
                            : Number(form.releaseYear),
                    rating: Number(form.rating),
                }),
            });

            navigate(`/reviews/${data.review.id}`);
        } catch (error) {
            setErrors(
                error.data?.errors || {
                    form: ['The review could not be saved.'],
                },
            );
        } finally {
            setSubmitting(false);
        }
    }

    function fieldErrors(field) {
        if (!errors[field]) {
            return null;
        }

        return (
            <ul className="form-errors">
                {errors[field].map((message) => (
                    <li key={message}>{message}</li>
                ))}
            </ul>
        );
    }

    return (
        <main className="review-form-page">
            <form
                className="movie-review-form"
                onSubmit={handleSubmit}
            >
                <header className="page-header">
                    <p className="eyebrow">Movie Blog</p>
                    <h1>Create a movie review</h1>
                </header>

                {fieldErrors('form')}

                <label className="form-group">
                    <span>Blog post title</span>

                    <input
                        name="title"
                        value={form.title}
                        onChange={updateField}
                        required
                    />

                    {fieldErrors('title')}
                </label>

                <label className="form-group">
                    <span>Movie title</span>

                    <input
                        name="movieTitle"
                        value={form.movieTitle}
                        onChange={updateField}
                        required
                    />

                    {fieldErrors('movieTitle')}
                </label>

                <div className="form-grid">
                    <label className="form-group">
                        <span>Director</span>

                        <input
                            name="director"
                            value={form.director}
                            onChange={updateField}
                        />
                    </label>

                    <label className="form-group">
                        <span>Release year</span>

                        <input
                            name="releaseYear"
                            type="number"
                            min="1888"
                            max="2100"
                            value={form.releaseYear}
                            onChange={updateField}
                        />

                        {fieldErrors('releaseYear')}
                    </label>
                </div>

                <label className="form-group">
                    <span>Rating</span>

                    <select
                        name="rating"
                        value={form.rating}
                        onChange={updateField}
                    >
                        {Array.from({ length: 10 }, (_, index) => {
                            const rating = index + 1;

                            return (
                                <option key={rating} value={rating}>
                                    {rating}/10
                                </option>
                            );
                        })}
                    </select>

                    {fieldErrors('rating')}
                </label>

                <fieldset className="form-group">
                    <legend>Genres</legend>

                    <div className="genre-checkboxes">
                        {genres.map((genre) => {
                            const selected =
                                form.genreIds.includes(genre.id);

                            return (
                                <label
                                    key={genre.id}
                                    className="genre-checkbox"
                                >
                                    <input
                                        type="checkbox"
                                        checked={selected}
                                        onChange={() => {
                                            toggleGenre(genre.id);
                                        }}
                                    />

                                    <span>{genre.name}</span>
                                </label>
                            );
                        })}
                    </div>
                </fieldset>

                <label className="form-group">
                    <span>Review</span>

                    <textarea
                        name="content"
                        rows="14"
                        value={form.content}
                        onChange={updateField}
                        required
                    />

                    {fieldErrors('content')}
                </label>

                <label className="form-group">
                    <span>Poster URL</span>

                    <input
                        name="posterUrl"
                        type="url"
                        value={form.posterUrl}
                        onChange={updateField}
                    />

                    {fieldErrors('posterUrl')}
                </label>

                <label className="checkbox-group">
                    <input
                        name="containsSpoilers"
                        type="checkbox"
                        checked={form.containsSpoilers}
                        onChange={updateField}
                    />

                    <span>This review contains spoilers</span>
                </label>

                <label className="checkbox-group">
                    <input
                        name="published"
                        type="checkbox"
                        checked={form.published}
                        onChange={updateField}
                    />

                    <span>Publish immediately</span>
                </label>

                <div className="form-actions">
                    <Link
                        to="/reviews"
                        className="button button-secondary"
                    >
                        Cancel
                    </Link>

                    <button
                        type="submit"
                        className="button button-primary"
                        disabled={submitting}
                    >
                        {submitting
                            ? 'Saving…'
                            : 'Save review'}
                    </button>
                </div>
            </form>
        </main>
    );
}
