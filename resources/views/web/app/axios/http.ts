import axiosInstance from './axiosInstance';

/**
 * Typed HTTP service wrapper around the shared axios instance.
 * Methods return the unwrapped response body (`.data`).
 *
 * Auth rides on the httpOnly session cookie (withCredentials) — this wrapper
 * has no notion of a token. 401/419 handling lives in the shared interceptor
 * chain (axiosInterceptors -> axiosApiErrors), which dispatches
 * `auth:unauthorized` for the auth store to act on.
 */
class HttpService {
    async get<T>(endpoint: string, params?: Record<string, any>): Promise<T> {
        const response = await axiosInstance.get<T>(endpoint, { params });
        return response.data;
    }

    async post<T>(endpoint: string, data?: any): Promise<T> {
        const response = await axiosInstance.post<T>(endpoint, data);
        return response.data;
    }

    async put<T>(endpoint: string, data?: any): Promise<T> {
        const response = await axiosInstance.put<T>(endpoint, data);
        return response.data;
    }

    async patch<T>(endpoint: string, data?: any): Promise<T> {
        const response = await axiosInstance.patch<T>(endpoint, data);
        return response.data;
    }

    async delete<T>(endpoint: string): Promise<T> {
        const response = await axiosInstance.delete<T>(endpoint);
        return response.data;
    }

    async upload<T>(
        endpoint: string,
        formData: FormData,
        onProgress?: (progress: number) => void
    ): Promise<T> {
        const response = await axiosInstance.post<T>(endpoint, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
            onUploadProgress: (progressEvent: any) => {
                if (onProgress && progressEvent.total) {
                    const progress = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    onProgress(progress);
                }
            },
        });
        return response.data;
    }
}

export const http = new HttpService();
export const httpService = http;
export { axiosInstance };
