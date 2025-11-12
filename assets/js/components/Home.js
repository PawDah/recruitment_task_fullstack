// ./assets/js/components/Home.js

import React from 'react';
import CurrencyDashboard from './dashboard/CurrencyDashboard';

const Home = () => (
    <div className="app-shell">
        <header className="app-header">
            <div className="container">
                <h1 className="app-title">Biuro Walut</h1>
                <p className="app-subtitle">
                    Monitoruj obsługiwane waluty, ich aktualne kursy oraz ostatnią historię notowań.
                </p>
            </div>
        </header>
        <main className="container app-main">
            <CurrencyDashboard />
        </main>
    </div>
);

export default Home;
