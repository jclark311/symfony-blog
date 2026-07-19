import React from 'react';
import {
    Navigate,
    Route,
    Routes,
} from 'react-router-dom';

import Header from './components/Header.js';
import HomePage from './pages/HomePage.js';
import ReviewFormPage from './pages/ReviewFormPage.js';
import ReviewListPage from './pages/ReviewListPage.js';
import ReviewPage from './pages/ReviewPage.js';

// export default function App() {
//     return <h1>Movie Review Blog</h1>;
// }

export default function App() {
    return (
        <>
            <Header />

            <Routes>
                <Route path="/" element={<HomePage />} />
                <Route path="/reviews" element={<ReviewListPage />} />
                <Route path="/reviews/new" element={<ReviewFormPage />} />
                <Route path="/reviews/:id" element={<ReviewPage />} />
                <Route path="*" element={<Navigate to="/" replace />} />
            </Routes>
        </>
    );
}
