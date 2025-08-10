export default function axiosApiErrors(err, router) {
    const errorObj = {
        status: err.response?.status || null,
        original: err,
        validation: {},
        message: err.response?.data?.message || 'An error occurred'
    };

    switch (errorObj.status) {
        case 400:
            errorObj.message = err.response?.data?.message || 'Invalid request.';
            break;

        case 401:
            errorObj.message = 'Your session has expired. Please log in again.';
            localStorage.removeItem('access');
            router.push({ name: 'login' });
            break;

        case 403:
            errorObj.message = 'You do not have permission to perform this action.';
            break;

        case 404:
            errorObj.message = 'The requested resource was not found.';
            router.push({ name: 'not-found' });
            break;

        case 419:
            errorObj.message = 'Your session has expired due to inactivity.';
            localStorage.removeItem('access');
            router.push({ name: 'login' });
            break;

        case 422:
            errorObj.message = 'Please correct the highlighted errors.';
            const validationErrors = err.response?.data?.validation_errors || {};
            for (let field in validationErrors) {
                errorObj.validation[field] = validationErrors[field][0];
            }
            break;

        case 429:
            errorObj.message = 'Too many requests. Please slow down.';
            break;

        case 500:
            errorObj.message = 'Something went wrong on the server. Please try again later.';
            break;

        case 503:
            errorObj.message = 'The service is temporarily unavailable. Please try again later.';
            break;

        default:
            errorObj.message = 'An unexpected error occurred. Please try again.';
            break;
    }

    return errorObj;
}
