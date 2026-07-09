import router from "@/app/routes";
import { decryptData } from '@/app/security/useCrypto';
import http from './axiosInstance';
import axiosApiErrors from './axiosApiErrors';

// Request interceptor
http.interceptors.request.use(config => {
    const encryptedAccess = localStorage.getItem('access');
    const accessData = encryptedAccess ? decryptData(encryptedAccess) : null;

    if (accessData?.token) {
        config.headers.Authorization = `Bearer ${accessData.token}`;
    }

    // Let browser set Content-Type for FormData
    if (config.data instanceof FormData) {
        delete config.headers['Content-Type'];
    }

    return config;
}, error => Promise.reject(error));

// Response interceptor
http.interceptors.response.use(
    response => {
        // Guard: when we expect JSON but the server returns HTML (e.g. a login
        // page, WAF block, or error page), reject instead of letting callers
        // treat markup as trusted data — a common injection foothold.
        const expectsJson = !response.config?.responseType ||
            response.config.responseType === 'json';
        const contentType = response.headers?.['content-type'] || '';
        if (expectsJson && contentType.includes('text/html')) {
            return Promise.reject(axiosApiErrors({
                response: { status: response.status, data: {} },
                message: 'Unexpected HTML response'
            }, router));
        }
        return response;
    },
    err => Promise.reject(axiosApiErrors(err, router))
);

window.http = http;
export default http;
