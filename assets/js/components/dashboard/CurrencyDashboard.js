import React, { useEffect, useMemo, useState } from 'react';
import axios from 'axios';
import CurrencyTable from './CurrencyTable';
import CurrencyHistoryPanel from './CurrencyHistoryPanel';
import DashboardError from './DashboardError';
import LoadingIndicator from './LoadingIndicator';

const CurrencyDashboard = () => {
    const today = useMemo(() => new Date().toISOString().slice(0, 10), []);

    const [selectedDate, setSelectedDate] = useState(today);
    const [rates, setRates] = useState([]);
    const [selectedCurrency, setSelectedCurrency] = useState(null);
    const [history, setHistory] = useState([]);
    const [isLoadingRates, setIsLoadingRates] = useState(false);
    const [isLoadingHistory, setIsLoadingHistory] = useState(false);
    const [ratesError, setRatesError] = useState(null);
    const [historyError, setHistoryError] = useState(null);

    const loadRates = async (date) => {
        setIsLoadingRates(true);
        setRatesError(null);

        try {
            const response = await axios.get('/api/currencies', {
                params: { date },
            });
            setRates(response.data.rates);

            if (!selectedCurrency || !response.data.rates.find((item) => item.code === selectedCurrency.code)) {
                setSelectedCurrency(response.data.rates[0] ?? null);
            }
        } catch (error) {
            setRatesError(extractErrorMessage(error));
            setRates([]);
            setSelectedCurrency(null);
        } finally {
            setIsLoadingRates(false);
        }
    };

    const loadHistory = async (currencyCode, date) => {
        if (!currencyCode) {
            return;
        }

        setIsLoadingHistory(true);
        setHistoryError(null);

        try {
            const response = await axios.get(`/api/currencies/${currencyCode}/history`, {
                params: { date },
            });
            setHistory(response.data.history);
        } catch (error) {
            setHistoryError(extractErrorMessage(error));
            setHistory([]);
        } finally {
            setIsLoadingHistory(false);
        }
    };

    useEffect(() => {
        loadRates(selectedDate);
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [selectedDate]);

    useEffect(() => {
        if (selectedCurrency) {
            loadHistory(selectedCurrency.code, selectedDate);
        } else {
            setHistory([]);
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [selectedCurrency, selectedDate]);

    const handleDateChange = (event) => {
        setSelectedDate(event.target.value);
    };

    return (
        <section className="currency-dashboard">
            <div className="dashboard-controls">
                <div>
                    <label className="form-label" htmlFor="date">
                        Wyświetl kursy dla daty
                    </label>
                    <input
                        id="date"
                        type="date"
                        className="form-control"
                        max={today}
                        value={selectedDate}
                        onChange={handleDateChange}
                    />
                </div>
            </div>

            <div className="dashboard-section">
                <header className="section-header">
                    <h2 className="section-title">Obsługiwane waluty</h2>
                    {isLoadingRates && <LoadingIndicator label="Ładowanie kursów" />}
                </header>

                {ratesError ? (
                    <DashboardError message={ratesError} />
                ) : (
                    <CurrencyTable
                        rates={rates}
                        selectedCurrency={selectedCurrency}
                        onSelect={setSelectedCurrency}
                    />
                )}
            </div>

            <div className="dashboard-section">
                <header className="section-header">
                    <h2 className="section-title">Ostatnie 14 sesji</h2>
                    {isLoadingHistory && selectedCurrency && <LoadingIndicator label="Ładowanie historii" />}
                </header>

                {historyError ? (
                    <DashboardError message={historyError} />
                ) : (
                    <CurrencyHistoryPanel currency={selectedCurrency} history={history} />
                )}
            </div>
        </section>
    );
};

const extractErrorMessage = (error) => {
    if (error.response?.data?.message) {
        return error.response.data.message;
    }

    if (error.message) {
        return error.message;
    }

    return 'Coś poszło nie tak podczas pobierania danych.';
};

export default CurrencyDashboard;

