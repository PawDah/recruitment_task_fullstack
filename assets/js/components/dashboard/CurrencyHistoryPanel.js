import React from 'react';
import PropTypes from 'prop-types';
const CurrencyHistoryPanel = ({ currency, history }) => {
    if (!currency) {
        return <p className="text-muted">Wybierz walutę, aby zobaczyć historię notowań.</p>;
    }

    if (!history.length) {
        return <p className="text-muted">Brak danych historycznych dla {currency.code}.</p>;
    }

    return (
        <div className="history-panel">
            <div className="history-summary">
                <h3 className="history-title">
                    {currency.name} ({currency.code})
                </h3>
                <p className="history-subtitle">
                    Poniżej znajduje się zestawienie z ostatnich {history.length} sesji NBP dla tej waluty.
                </p>
            </div>

            <div className="history-table">
                <div className="table-responsive">
                    <table className="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th scope="col">Data</th>
                                <th scope="col">Średni</th>
                                <th scope="col">Kupno</th>
                                <th scope="col">Sprzedaż</th>
                            </tr>
                        </thead>
                        <tbody>
                            {history.map((item) => (
                                <tr key={item.date}>
                                    <td>{item.date}</td>
                                    <td>{item.averageRate.toFixed(4)}</td>
                                    <td>{item.buyRate !== null ? item.buyRate.toFixed(4) : <span className="text-muted">brak</span>}</td>
                                    <td>{item.sellRate.toFixed(4)}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
};

CurrencyHistoryPanel.propTypes = {
    currency: PropTypes.shape({
        code: PropTypes.string.isRequired,
        name: PropTypes.string.isRequired,
        buyRate: PropTypes.number,
    }),
    history: PropTypes.arrayOf(
        PropTypes.shape({
            date: PropTypes.string.isRequired,
            averageRate: PropTypes.number.isRequired,
            buyRate: PropTypes.number,
            sellRate: PropTypes.number.isRequired,
        })
    ).isRequired,
};

CurrencyHistoryPanel.defaultProps = {
    currency: null,
};

export default CurrencyHistoryPanel;

