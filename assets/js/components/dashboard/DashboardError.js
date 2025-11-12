import React from 'react';
import PropTypes from 'prop-types';

const DashboardError = ({ message }) => (
    <div className="alert alert-danger" role="alert">
        {message}
    </div>
);

DashboardError.propTypes = {
    message: PropTypes.string.isRequired,
};

export default DashboardError;

