import type { AxiosInstance, InternalAxiosRequestConfig, AxiosResponse, AxiosError } from 'axios';
import router from '@/app/routes';
import { decryptData } from '@/app/security/useCrypto';
import http from './axiosInstance';
import axiosApiErrors from './axiosApiErrors';

// Augment the global Window interface so window.http is typed everywhere
declare global {
    interface Window {
        http: AxiosInstance;
    }
}

// Request interceptor — attach Bearer token; strip Content-Type for FormData
http.interceptors.request.use(
    (config: InternalAxiosRequestConfig) => {
        const encryptedAccess = localStorage.getItem('access');
        const accessData = encryptedAccess ? decryptData(encryptedAccess) : null;

        if (accessData?.token) {
            config.headers.Authorization = `Bearer ${accessData.token}`;
        }

        // Let the browser set Content-Type for FormData (includes the boundary)
        if (config.data instanceof FormData) {
            delete config.headers['Content-Type'];
        }

        return config;
    },
    (error: AxiosError) => Promise.reject(error)
);

// Response interceptor — reject unexpected HTML (WAF blocks, login redirects)
http.interceptors.response.use(
    (response: AxiosResponse) => {
        // Guard: when we expect JSON but the server returns HTML (e.g. a login
        // page, WAF block, or error page), reject instead of letting callers
        // treat markup as trusted data — a common injection foothold.
        const expectsJson =
            !response.config?.responseType ||
            response.config.responseType === 'json';
        const contentType = String(response.headers?.['content-type'] ?? '');

        if (expectsJson && contentType.includes('text/html')) {
            return Promise.reject(
                axiosApiErrors(
                    {
                        response: { status: response.status, data: {} },
                        message: 'Unexpected HTML response'
                    } as AxiosError,
                    router
                )
            );
        }

        return response;
    },
    (err: AxiosError) => Promise.reject(axiosApiErrors(err, router))
);

window.http = http;
export default http;
