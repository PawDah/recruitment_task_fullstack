import React from 'react';
import PropTypes from 'prop-types';

const LoadingIndicator = ({ label }) => (
    <div className="loading-indicator" role="status" aria-live="polite">
        <span className="spinner-border spinner-border-sm" role="presentation" />
        <span className="loading-label">{label}</span>
    </div>
);

LoadingIndicator.propTypes = {
    label: PropTypes.string,
};

LoadingIndicator.defaultProps = {
    label: 'Wczytywanie',
};

export default LoadingIndicator;

