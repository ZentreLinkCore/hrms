import axios, { type AxiosInstance } from 'axios';

const http: AxiosInstance = axios.create({
    baseURL: (import.meta as any).env.VITE_API_URL as string,
    withCredentials: true,
    withXSRFToken: true,
    timeout: 30000, // fail fast instead of hanging on stalled/attacker-held connections
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'Cache-Control': 'no-store'
    }
});

export default http;
