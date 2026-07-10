import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authService } from '../services/auth.service';
import type { AuthResponse, LoginPayload, RegisterPayload } from '../services/auth.service';
import { useAccountStore } from './account.store';
import router from '@/app/routes';
import { decryptData, encryptData } from '@/app/security/useCrypto';
import { clearCache } from '@/app/cache';
import axiosInstance from '@/app/axios/axiosInstance';

// Swal is registered globally on window.Swal
declare const Swal: typeof import('sweetalert2').default;

export interface AuthUser {
    id?: number | string;
    name?: string;
    email?: string;
    fullname?: string;
    role?: number;
    approver?: boolean | number;
    profile?: string | null;
    portal_access?: Record<string, unknown>;
    [key: string]: unknown;
}

export interface AccessPayload {
    token: string;
    role: number;
}

export interface PortalAccess {
    roles?: number[];
    last_access_id?: number;
    [key: string]: unknown;
}

// ─── Initial state from encrypted localStorage ───────────────────────────────
const encryptedAccess = localStorage.getItem('access');
const accessData: AccessPayload | null = encryptedAccess
    ? decryptData(encryptedAccess)
    : null;

export const useAuthStore = defineStore('auth', () => {
    // ── State ──────────────────────────────────────────────────────────────
    const token = ref<string | null>(accessData?.token || null);
    const user = ref<AuthUser | null>(null);
    const email = ref<string | null>(localStorage.getItem('user_email'));
    const name = ref<string | null>(localStorage.getItem('user_name'));
    const role = ref<number | null>(accessData?.role ?? null);
    const isLoading = ref(false);
    const error = ref<string | null>(null);
    
    // Web Portal State Aliases/Properties
    const authUser = user; // Aliased to point to the exact same Ref instance
    const isLoggedin = ref<boolean>(!!token.value);
    const isRole = ref<number>(role.value ?? 0);
    const checkAccess = ref<number | PortalAccess>(0);

    console.log('[Auth Store] Initialized Web Auth Store', {
        hasToken: !!token.value,
        role: role.value,
        isLoggedin: isLoggedin.value
    });

    // ── Getters ────────────────────────────────────────────────────────────
    // Mobile Getters
    const isAuthenticated = computed(() => !!token.value);
    const userName = computed(() => name.value || user.value?.name || user.value?.fullname || '');
    const userEmail = computed(() => email.value || user.value?.email || '');

    // Web Getters
    const userGetter = computed(() => authUser.value);
    const roleGetter = computed(() => Number(isRole.value));
    const isAuth = computed(() => isLoggedin.value);
    const getAccess = computed(() => checkAccess.value);

    // ── Helper state synchronization ────────────────────────────────────────
    function syncStates() {
        isLoggedin.value = !!token.value;
        isRole.value = Number(role.value ?? 0);
    }

    // ── Actions ────────────────────────────────────────────────────────────
    // Web CSRF cookie fetch
    async function getToken(): Promise<void> {
        await axiosInstance.get('/sanctum/csrf-cookie');
    }

    // Login Action (combines both mobile & web routing behaviors)
    async function login(payload: LoginPayload) {
        isLoading.value = true;
        error.value = null;

        try {
            // Retrieve Sanctum CSRF cookie first (required for Laravel web routes)
            try {
                await axiosInstance.get('/sanctum/csrf-cookie');
            } catch (csrfError) {
                console.warn('Sanctum CSRF cookie fetch failed, proceeding anyway:', csrfError);
            }

            const response: AuthResponse = await authService.login(payload);
            
            token.value = response.token;
            email.value = response.email;
            name.value = response.name || null;
            role.value = response.role;
            syncStates();

            // Store user details in localStorage
            if (response.email) localStorage.setItem('user_email', response.email);
            if (response.name) localStorage.setItem('user_name', response.name);

            // Save encrypted web payload to support existing Axios instance token loader
            const access: AccessPayload = {
                token: response.token,
                role: response.role,
            };
            localStorage.setItem('access', encryptData(access));

            console.log('[Auth Store] Login successful, redirecting based on role...');
            
            // Dispatch login success event for grace period reset
            if (typeof window !== 'undefined') {
                window.dispatchEvent(new CustomEvent('auth:login-success'));
            }

            // Web-specific route redirection
            const roleRouteMap: Record<number, string> = {
                1: 'admin_dashboard',
                2: 'manager_dashboard',
                3: 'employee_dashboard',
                4: 'hr_dashboard',
                5: 'timekeeping_dashboard',
                6: 'payroll_dashboard',
                7: 'admin_dashboard',
            };
            const routeName = roleRouteMap[response.role] ?? 'employee_dashboard';
            router.push({ name: routeName });

            return response;
        } catch (err: any) {
            error.value = err.message || 'Login failed';
            
            // Swal popup for web login failure alert
            Swal.fire({
                icon: 'error',
                title: 'Authentication Failed',
                text: error.value || 'Invalid login credentials.',
                background: '#0F1B2E',
                color: '#fff',
                confirmButtonColor: '#00E5FF',
            });

            throw err;
        } finally {
            isLoading.value = false;
        }
    }

    // Register Action
    async function register(payload: RegisterPayload) {
        isLoading.value = true;
        error.value = null;

        try {
            // Get Sanctum cookie
            try {
                await axiosInstance.get('/sanctum/csrf-cookie');
            } catch (csrfError) {
                console.warn('CSRF fetch failed, proceeding anyway:', csrfError);
            }

            const response: AuthResponse = await authService.register(payload);
            
            token.value = response.token;
            email.value = response.email;
            name.value = response.name || null;
            role.value = response.role;
            syncStates();

            if (response.email) localStorage.setItem('user_email', response.email);
            if (response.name) localStorage.setItem('user_name', response.name);

            const access: AccessPayload = {
                token: response.token,
                role: response.role,
            };
            localStorage.setItem('access', encryptData(access));

            console.log('[Auth Store] Registration successful');
            router.push({ name: 'employee_dashboard' });

            return response;
        } catch (err: any) {
            error.value = err.message || 'Registration failed';
            
            Swal.fire({
                icon: 'error',
                title: 'Registration Failed',
                text: error.value || 'Registration failed.',
                background: '#0F1B2E',
                color: '#fff',
                confirmButtonColor: '#00E5FF',
            });

            throw err;
        } finally {
            isLoading.value = false;
        }
    }

    // Logout Action
    async function logout() {
        isLoading.value = true;
        error.value = null;

        try {
            await authService.logout();
        } catch (err: any) {
            error.value = err.message || 'Logout failed';
        } finally {
            // Clear both web and mobile states
            token.value = null;
            user.value = null;
            email.value = null;
            name.value = null;
            role.value = null;
            checkAccess.value = 0;
            syncStates();

            localStorage.removeItem('access');
            localStorage.removeItem('session_verified');
            localStorage.removeItem('user_email');
            localStorage.removeItem('user_name');
            
            clearCache();

            // Clear account store on logout
            try {
                const accountStore = useAccountStore();
                accountStore.clearAccount();
            } catch (err) {
                console.error('Failed to clear account store:', err);
            }
            
            // Dispatch logout event
            if (typeof window !== 'undefined') {
                window.dispatchEvent(new CustomEvent('auth:logout'));
            }

            // Redirect web client to login
            router.push({ name: 'login' });
            isLoading.value = false;
        }
    }

    // Fetch user profile action (fetchUser / fetchAccount)
    async function fetchAccount() {
        isLoading.value = true;
        error.value = null;

        try {
            const account = await authService.getAccount();
            user.value = account;
            return account;
        } catch (err: any) {
            error.value = err.message || 'Failed to fetch account';
            throw err;
        } finally {
            isLoading.value = false;
        }
    }

    // Alias for fetchAccount (web calls store.fetchUser())
    async function fetchUser() {
        return await fetchAccount();
    }

    // Portal access query
    async function portalAccess(): Promise<PortalAccess> {
        const res = await axiosInstance.get<{ roles: number[] } & PortalAccess>(
            'api/portalAccess'
        );
        checkAccess.value = res.data.roles as unknown as PortalAccess;
        return res.data;
    }

    function setToken(newToken: string | null) {
        token.value = newToken;
        authService.setToken(newToken);
        
        // Keep access key synced
        if (newToken) {
            const access: AccessPayload = {
                token: newToken,
                role: role.value ?? 0,
            };
            localStorage.setItem('access', encryptData(access));
        } else {
            localStorage.removeItem('access');
        }
        syncStates();
    }

    async function clearAuth() {
        token.value = null;
        user.value = null;
        email.value = null;
        name.value = null;
        role.value = null;
        error.value = null;
        checkAccess.value = 0;
        syncStates();

        localStorage.removeItem('access');
        authService.setToken(null);
        
        // Clear account store
        try {
            const accountStore = useAccountStore();
            accountStore.clearAccount();
        } catch (err) {
            console.error('Failed to clear account store:', err);
        }
        
        // Dispatch logout event
        if (typeof window !== 'undefined') {
            window.dispatchEvent(new CustomEvent('auth:logout'));
        }
    }

    function initAuth() {
        const storedToken = authService.getToken();
        if (storedToken) {
            token.value = storedToken;
            email.value = localStorage.getItem('user_email');
            name.value = localStorage.getItem('user_name');
            syncStates();
        }
    }

    // ── Listen for custom auth state events ────────────────────────────────
    if (typeof window !== 'undefined') {
        let isInitializing = true;
        let lastAuthEvent = 0;
        let lastLoginTime = 0;
        const DEBOUNCE_TIME = 2000;
        const INIT_GRACE_PERIOD = 15000;
        
        setTimeout(() => {
            isInitializing = false;
            console.log('[Auth Store] Web Initialization complete - auth events active');
        }, INIT_GRACE_PERIOD);
        
        window.addEventListener('auth:login-success', () => {
            lastLoginTime = Date.now();
        });
        
        const handleUnauthorizedState = async () => {
            const now = Date.now();
            if (isInitializing) return;

            const timeSinceLogin = now - lastLoginTime;
            if (lastLoginTime > 0 && timeSinceLogin < INIT_GRACE_PERIOD) return;
            
            if (now - lastAuthEvent < DEBOUNCE_TIME) return;
            
            lastAuthEvent = now;
            console.warn('[Auth Store] Session unauthorized / token removed, logging out...');
            await clearAuth();
            router.push({ name: 'login' });
        };

        window.addEventListener('auth:unauthorized', handleUnauthorizedState);
        window.addEventListener('auth:token-removed', handleUnauthorizedState);
    }

    return {
        // State
        token,
        user,
        email,
        name,
        role,
        isLoading,
        error,
        
        // Web State Aliases
        authUser,
        isLoggedin,
        isRole,
        checkAccess,
        
        // Getters
        isAuthenticated,
        userName,
        userEmail,
        
        // Web Getters Aliases
        userGetter,
        roleGetter,
        isAuth,
        getAccess,

        // Actions
        getToken,
        login,
        register,
        logout,
        fetchAccount,
        fetchUser,
        portalAccess,
        setToken,
        clearAuth,
        initAuth,
    };
});
