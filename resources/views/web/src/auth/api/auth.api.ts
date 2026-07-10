/**
 * Authentication API Composable
 * Handles all authentication-related API calls for web
 */

import { http } from '@/app/axios/http';
import type {
  LoginPayload,
  RegisterPayload,
  AuthResponseDTO,
  ForgotPasswordPayload,
  ResetPasswordPayload,
} from '../types/types.auth';

/**
 * Authentication API composable
 * Returns methods for all auth-related API endpoints on the web
 */
export function useAuthApi() {
  return {
    /**
     * Login with email and password
     */
    login: async (payload: LoginPayload): Promise<any> => {
      return http.post<any>('api/login', payload);
    },

    /**
     * Register new account
     */
    register: async (payload: RegisterPayload): Promise<any> => {
      return http.post<any>('api/register', payload);
    },

    /**
     * Logout current user
     */
    logout: async (): Promise<void> => {
      return http.post<void>('api/logout');
    },

    /**
     * Get current authenticated user profile
     */
    me: async (): Promise<any> => {
      return http.get<any>('api/account');
    },

    /**
     * Request password reset email
     */
    forgotPassword: async (payload: ForgotPasswordPayload): Promise<{ message: string }> => {
      return http.post<{ message: string }>('api/forgot-password', payload);
    },

    /**
     * Reset password with token
     */
    resetPassword: async (payload: ResetPasswordPayload): Promise<{ message: string }> => {
      return http.post<{ message: string }>('api/reset-password', payload);
    },
  };
}
