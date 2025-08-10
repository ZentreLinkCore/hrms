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
    response => response,
    err => Promise.reject(axiosApiErrors(err, router))
);

window.axios = http;
export default http;
