import React from 'react';
import PropTypes from 'prop-types';

const CurrencyTable = ({ rates, selectedCurrency, onSelect }) => {
    if (!rates.length) {
        return <p className="text-muted">Brak danych kursowych dla wybranej daty.</p>;
    }

    const handleRowClick = (currency) => {
        onSelect(currency);
    };

    return (
        <div className="table-responsive">
            <table className="table table-hover table-sm currency-table">
                <thead>
                    <tr>
                        <th scope="col">Kod</th>
                        <th scope="col">Nazwa</th>
                        <th scope="col">Średni</th>
                        <th scope="col">Kupno</th>
                        <th scope="col">Sprzedaż</th>
                        <th scope="col">Data NBP</th>
                    </tr>
                </thead>
                <tbody>
                    {rates.map((currency) => {
                        const isSelected = selectedCurrency && selectedCurrency.code === currency.code;

                        return (
                            <tr
                                key={currency.code}
                                className={isSelected ? 'table-primary' : ''}
                                onClick={() => handleRowClick(currency)}
                            >
                                <td>{currency.code}</td>
                                <td>{currency.name}</td>
                                <td>{formatValue(currency.averageRate)}</td>
                                <td>{currency.buyRate !== null ? formatValue(currency.buyRate) : <span className="text-muted">brak</span>}</td>
                                <td>{formatValue(currency.sellRate)}</td>
                                <td>{currency.rateDate}</td>
                            </tr>
                        );
                    })}
                </tbody>
            </table>
        </div>
    );
};

const formatValue = (value) => value.toFixed(4);

CurrencyTable.propTypes = {
    rates: PropTypes.arrayOf(
        PropTypes.shape({
            code: PropTypes.string.isRequired,
            name: PropTypes.string.isRequired,
            averageRate: PropTypes.number.isRequired,
            buyRate: PropTypes.number,
            sellRate: PropTypes.number.isRequired,
            rateDate: PropTypes.string.isRequired,
        })
    ).isRequired,
    selectedCurrency: PropTypes.shape({
        code: PropTypes.string.isRequired,
    }),
    onSelect: PropTypes.func.isRequired,
};

CurrencyTable.defaultProps = {
    selectedCurrency: null,
};

export default CurrencyTable;

