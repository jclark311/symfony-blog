// import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
// import './styles/app.css';

// console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
// import React from 'react';
// import { createRoot } from 'react-dom/client';
// import { BrowserRouter } from 'react-router-dom';

// import App from './react/App';

// import './styles/app.css';

// const root = createRoot(document.getElementById('root'));

// root.render(
//     <BrowserRouter>
//         <App />
//     </BrowserRouter>
// );

import React, { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';

import App from './react/App.js';

import './styles/app.css';

const rootElement = document.getElementById('root');

if (!rootElement) {
    throw new Error('Could not find the React root element.');
}

createRoot(rootElement).render(
    <StrictMode>
        <BrowserRouter>
            <App />
        </BrowserRouter>
    </StrictMode>,
);
