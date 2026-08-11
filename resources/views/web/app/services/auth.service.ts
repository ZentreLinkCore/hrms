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
        return http.post<AuthResponse>('api/login', payload);
    }

    /**
     * Register new account
     */
    async register(payload: RegisterPayload): Promise<AuthResponse> {
        return http.post<AuthResponse>('api/register', payload);
    }

    /**
     * Logout
     */
    async logout(): Promise<void> {
        try {
            await http.post('api/logout');
        } finally {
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
}

export const authService = new AuthService();
