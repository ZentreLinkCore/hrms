/**
 * Authentication Module Types
 * TypeScript interfaces, types, and enums for authentication on web
 */

export enum AuthProvider {
  EMAIL = 'email',
  GOOGLE = 'google',
}

export interface UserDTO {
  id: number;
  email: string;
  name: string;
  employee_id?: string;
  avatar?: string;
  role?: string;
  department?: string;
}

export interface AuthResponseDTO {
  token: string;
  user: UserDTO;
  status?: number;
  message?: string;
}

export interface LoginPayload {
  email: string;
  password: string;
  remember_me?: boolean;
}

export interface RegisterPayload {
  fname: string;
  lname: string;
  email: string;
  password: string;
  confirm_password?: string;
}

export interface ForgotPasswordPayload {
  email: string;
}

export interface ResetPasswordPayload {
  token: string;
  email: string;
  password: string;
  password_confirmation: string;
}

export interface AuthState {
  token: string | null;
  user: UserDTO | null;
  email: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  error: string | null;
}

export interface LoginFormProps {
  initialEmail?: string;
  redirectTo?: string;
}

export interface ValidationErrors {
  email?: string;
  password?: string;
  fname?: string;
  lname?: string;
  confirm_password?: string;
  [key: string]: string | undefined;
}

export interface AuthConfig {
  tokenKey: string;
  sessionKey: string;
  rememberMeDuration: number; // in days
}
