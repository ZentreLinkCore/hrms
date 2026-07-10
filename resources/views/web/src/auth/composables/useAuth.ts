import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/app/store';
import { useAuthApi } from '../api/auth.api';
import type { LoginPayload, RegisterPayload } from '../types/types.auth';

/**
 * Main authentication composable for web
 */
export function useAuth() {
  const router = useRouter();
  const authStore = useAuthStore();
  const authApi = useAuthApi();

  // Local state
  const isLoading = ref(false);
  const error = ref<string | null>(null);

  // Computed state from store
  const isAuthenticated = computed(() => authStore.isAuthenticated);
  const user = computed(() => authStore.user);
  const token = computed(() => authStore.token);

  /**
   * Login with email and password
   */
  async function login(payload: LoginPayload) {
    isLoading.value = true;
    error.value = null;

    try {
      const response = await authStore.login(payload);
      return response;
    } catch (err: any) {
      error.value = err.message || 'Login failed';
      throw err;
    } finally {
      isLoading.value = false;
    }
  }

  /**
   * Register new account
   */
  async function register(payload: RegisterPayload) {
    isLoading.value = true;
    error.value = null;

    try {
      const response = await authStore.register(payload);
      return response;
    } catch (err: any) {
      error.value = err.message || 'Registration failed';
      throw err;
    } finally {
      isLoading.value = false;
    }
  }

  /**
   * Logout current user
   */
  async function logout() {
    isLoading.value = true;
    error.value = null;

    try {
      await authStore.logout();
      router.push('/login');
    } catch (err: any) {
      error.value = err.message || 'Logout failed';
      throw err;
    } finally {
      isLoading.value = false;
    }
  }

  /**
   * Check if user session is valid
   */
  async function checkSession() {
    if (!authStore.token) {
      return false;
    }

    try {
      await authApi.me();
      return true;
    } catch {
      await authStore.clearAuth();
      return false;
    }
  }

  /**
   * Request password reset
   */
  async function forgotPassword(email: string) {
    isLoading.value = true;
    error.value = null;

    try {
      return await authApi.forgotPassword({ email });
    } catch (err: any) {
      error.value = err.message || 'Failed to send reset email';
      throw err;
    } finally {
      isLoading.value = false;
    }
  }

  return {
    // State
    isLoading,
    error,
    isAuthenticated,
    user,
    token,

    // Methods
    login,
    register,
    logout,
    checkSession,
    forgotPassword,
  };
}

/**
 * Validation composable for auth forms on web
 */
export function useAuthValidation() {
  function validateEmail(email: string): string | null {
    if (!email) {
      return 'Email is required';
    }
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      return 'Please enter a valid email address';
    }
    return null;
  }

  function validatePassword(password: string, minLength = 6): string | null {
    if (!password) {
      return 'Password is required';
    }
    if (password.length < minLength) {
      return `Password must be at least ${minLength} characters`;
    }
    return null;
  }

  function validatePasswordMatch(password: string, confirmation: string): string | null {
    if (password !== confirmation) {
      return 'Passwords do not match';
    }
    return null;
  }

  return {
    validateEmail,
    validatePassword,
    validatePasswordMatch,
  };
}
