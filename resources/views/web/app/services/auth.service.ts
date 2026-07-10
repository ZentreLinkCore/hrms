import { http } from '../axios/http';

export interface AuthResponse {
    status: number;
    message: string;
    email: string;
    name?: string;
    token: string;
    role: number;
    biometric_registered: boolean;
}

export interface LoginPayload {
    email: string;
    password: string;
}

export interface RegisterPayload {
    fname: string;
    lname: string;
    email: string;
    password: string;
}

class AuthService {
    /**
     * Login with email/password
     */
    async login(payload: LoginPayload): Promise<AuthResponse> {
        const response = await http.post<AuthResponse>('api/login', payload);

        if (response.token) {
            http.setToken(response.token);
        }

        return response;
    }

    /**
     * Register new account
     */
    async register(payload: RegisterPayload): Promise<AuthResponse> {
        const response = await http.post<AuthResponse>('api/register', payload);

        if (response.token) {
            http.setToken(response.token);
        }

        return response;
    }

    /**
     * Logout
     */
    async logout(): Promise<void> {
        try {
            await http.post('api/logout');
        } finally {
            http.setToken(null);
            localStorage.removeItem('session_verified');
            localStorage.removeItem('user_email');
            localStorage.removeItem('user_name');
        }
    }

    /**
     * Get current user account
     */
    async getAccount(): Promise<any> {
        return http.get('api/account');
    }

    /**
     * Check if user is authenticated
     */
    isAuthenticated(): boolean {
        return !!http.getToken();
    }

    /**
     * Set auth token (for restoring session)
     */
    setToken(token: string | null) {
        http.setToken(token);
    }

    /**
     * Get auth token
     */
    getToken(): string | null {
        return http.getToken();
    }
}

export const authService = new AuthService();
