import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { authService } from '../services/auth.service';
import type { AuthResponse, LoginPayload, RegisterPayload } from '../services/auth.service';
import { useAccountStore } from './account.store';
import router from '@/app/routes';
import { clearCache } from '@/app/cache';
import axiosInstance from '@/app/axios/axiosInstance';
import { takePendingMessageLinkPath } from '@/src/module/employee/messages/utils/messageLink.utils';

// Swal is registered globally on window.Swal
declare const Swal: typeof import('sweetalert2').default;

export interface LoginOptions {
    /** Show the SweetAlert failure popup (default). Pass false when the page renders its own inline error. */
    showErrorAlert?: boolean;
}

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

// Non-secret hint used only to drive synchronous UI/route-guard decisions.
// It carries no credential — actual authorization is enforced server-side on
// every request via the httpOnly session cookie. A stale/forged hint just
// means the next real API call 401s and the existing unauthorized handler
// clears it and redirects.
export interface AuthHint {
    role: number;
    loggedIn: boolean;
}

export interface PortalAccess {
    roles?: number[];
    last_access_id?: number;
    [key: string]: unknown;
}

// ─── Initial state from the non-secret auth hint ─────────────────────────────
function readAuthHint(): AuthHint | null {
    const stored = localStorage.getItem('auth_hint');
    if (!stored) return null;
    try {
        return JSON.parse(stored) as AuthHint;
    } catch {
        return null;
    }
}

function writeAuthHint(hint: AuthHint | null) {
    if (hint) {
        localStorage.setItem('auth_hint', JSON.stringify(hint));
    } else {
        localStorage.removeItem('auth_hint');
    }
}

const hintData = readAuthHint();

export const useAuthStore = defineStore('auth', () => {
    // ── State ──────────────────────────────────────────────────────────────
    const user = ref<AuthUser | null>(null);
    const email = ref<string | null>(localStorage.getItem('user_email'));
    const name = ref<string | null>(localStorage.getItem('user_name'));
    const role = ref<number | null>(hintData?.role ?? null);
    const isLoading = ref(false);
    const error = ref<string | null>(null);

    // Web Portal State Aliases/Properties
    const authUser = user; // Aliased to point to the exact same Ref instance
    const isLoggedin = ref<boolean>(!!hintData?.loggedIn);
    const isRole = ref<number>(role.value ?? 0);
    const checkAccess = ref<number | PortalAccess>(0);

    console.log('[Auth Store] Initialized Web Auth Store', {
        role: role.value,
        isLoggedin: isLoggedin.value
    });

    // ── Getters ────────────────────────────────────────────────────────────
    // Mobile Getters
    const isAuthenticated = computed(() => isLoggedin.value);
    const userName = computed(() => name.value || user.value?.name || user.value?.fullname || '');
    const userEmail = computed(() => email.value || user.value?.email || '');

    // Web Getters
    const userGetter = computed(() => authUser.value);
    const roleGetter = computed(() => Number(isRole.value));
    const isAuth = computed(() => isLoggedin.value);
    const getAccess = computed(() => checkAccess.value);

    // ── Helper state synchronization ────────────────────────────────────────
    function syncStates() {
        isRole.value = Number(role.value ?? 0);
        writeAuthHint(isLoggedin.value ? { role: isRole.value, loggedIn: true } : null);
    }

    // ── Actions ────────────────────────────────────────────────────────────
    // Web CSRF cookie fetch
    async function getToken(): Promise<void> {
        await axiosInstance.get('/sanctum/csrf-cookie');
    }

    // Login Action (combines both mobile & web routing behaviors)
    async function login(payload: LoginPayload, options: LoginOptions = {}) {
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

            isLoggedin.value = true;
            email.value = response.email;
            name.value = response.name || null;
            role.value = response.role;
            syncStates();

            // Store user details in localStorage
            if (response.email) localStorage.setItem('user_email', response.email);
            if (response.name) localStorage.setItem('user_name', response.name);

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
            // A message link opened while signed out (remembered by the route guard) opens instead of the dashboard
            const pendingMessageLink = takePendingMessageLinkPath();
            router.push(pendingMessageLink ?? { name: routeName });

            return response;
        } catch (err: any) {
            error.value = err.message || 'Login failed';
            
            // Swal popup for web login failure alert (pages with their own inline error UI opt out)
            if (options.showErrorAlert !== false) Swal.fire({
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

            isLoggedin.value = true;
            email.value = response.email;
            name.value = response.name || null;
            role.value = response.role;
            syncStates();

            if (response.email) localStorage.setItem('user_email', response.email);
            if (response.name) localStorage.setItem('user_name', response.name);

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
            isLoggedin.value = false;
            user.value = null;
            email.value = null;
            name.value = null;
            role.value = null;
            checkAccess.value = 0;
            syncStates();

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

    // Correct the role hint if it drifts from the server's record (e.g. role
    // changed by an admin mid-session) without a full re-login.
    function setRole(newRole: number) {
        role.value = newRole;
        syncStates();
    }

    async function clearAuth() {
        isLoggedin.value = false;
        user.value = null;
        email.value = null;
        name.value = null;
        role.value = null;
        error.value = null;
        checkAccess.value = 0;
        syncStates();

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
        const hint = readAuthHint();
        if (hint?.loggedIn) {
            isLoggedin.value = true;
            role.value = hint.role;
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
            // A signed-out user on a guest page (login variants, forgot/reset password) is already
            // where they belong — redirecting would pull them off e.g. /login-v2 on a wrong password.
            if (!router.currentRoute.value.meta.isGuest) router.push({ name: 'login' });
        };

        window.addEventListener('auth:unauthorized', handleUnauthorizedState);
        window.addEventListener('auth:token-removed', handleUnauthorizedState);
    }

    return {
        // State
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
        setRole,
        clearAuth,
        initAuth,
    };
});
