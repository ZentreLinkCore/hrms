import type { Router } from 'vue-router';
import type { AxiosError } from 'axios';

interface ValidationErrors {
    [field: string]: string;
}

export interface ApiError {
    status: number | null;
    original: AxiosError | unknown;
    validation: ValidationErrors;
    message: string;
}

// Idempotent auth-failure signalling: a burst of concurrent 401/419 responses
// (e.g. several in-flight requests when a session dies) should trigger exactly
// one logout, not one per response. We dispatch `auth:unauthorized` once and
// suppress further dispatches until the next successful login re-arms it.
let unauthorizedDispatched = false;

if (typeof window !== 'undefined') {
    // Re-arm on login so a later session expiry fires the event again.
    window.addEventListener('auth:login-success', () => {
        unauthorizedDispatched = false;
    });
}

function dispatchUnauthorizedOnce(): void {
    if (typeof window === 'undefined') return;
    if (unauthorizedDispatched) return;
    unauthorizedDispatched = true;
    window.dispatchEvent(new CustomEvent('auth:unauthorized'));
}

export default function axiosApiErrors(err: AxiosError, router: Router): ApiError {
    const errorObj: ApiError = {
        status: (err.response?.status ?? null),
        original: err,
        validation: {},
        message: (err.response?.data as any)?.message || 'An error occurred'
    };

    switch (errorObj.status) {
        case 400:
            errorObj.message = (err.response?.data as any)?.message || 'Invalid request.';
            break;

        case 401:
            // Single 401 authority: let the auth store handle logout via the
            // `auth:unauthorized` event (init/post-login grace, debounce for
            // concurrent 401s, and clearAuth cleanup before redirect).
            errorObj.message = 'Your session has expired. Please log in again.';
            dispatchUnauthorizedOnce();
            break;

        case 403:
            errorObj.message = 'You do not have permission to perform this action.';
            break;

        case 404:
            errorObj.message = 'The requested resource was not found.';
            // Opt-out for callers that treat a 404 as recoverable data rather
            // than a dead page — e.g. a chat session deleted in another tab,
            // where the fix is to start a new session, not to navigate the
            // whole app away from the page the user is on.
            if (!(err.config as any)?.skipNotFoundRedirect) {
                router.push({ name: '404' });
            }
            break;

        case 419:
            // CSRF/session expiry — same authority as 401.
            errorObj.message = 'Your session has expired due to inactivity.';
            dispatchUnauthorizedOnce();
            break;

        case 422: {
            errorObj.message = 'Please correct the highlighted errors.';
            const validationErrors = (err.response?.data as any)?.validation_errors || {};
            for (const field in validationErrors) {
                errorObj.validation[field] = validationErrors[field][0];
            }
            break;
        }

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
