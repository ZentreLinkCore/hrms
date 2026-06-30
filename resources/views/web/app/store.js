import { createStore } from 'vuex'
import router from '@/app/routes'
import { encryptData, decryptData } from '@/app/security/useCrypto'
import { clearCache } from '@/app/cache'

const encryptedAccess = localStorage.getItem('access');
const accessData = encryptedAccess ? decryptData(encryptedAccess) : null;

const store = createStore({
    state: {
        isLoggedin: accessData && accessData.token ? true : false,
        isRole: accessData && accessData.role || 0,
        authUser: null,
        checkAccess: 0,
    },
    mutations: {
        user(state, user) {
            state.authUser = user;
        },
        authenticate(state, auth) {
            state.isLoggedin = auth && auth.token ? true : false;
            state.isRole = auth && auth.role ? auth.role : 0;
        },
        checkAccess(state, role) {
            state.checkAccess = role;
        },
    },
    actions: {
        async getToken() {
            await http.get('/sanctum/csrf-cookie');
        },
        async user(context) {
            const res = await http.get('api/account');
            context.commit('user', res.data);
            return res.data;
        },
        
        async login(context, signin) {
            await this.dispatch("getToken");
            await http.post("api/login", signin).then((res) => { 
                if (res.status === 200) {
                    const access = {
                        token: res.data.token,
                        role: res.data.role,
                    };
                    localStorage.setItem("access", encryptData(access));
                    context.commit("authenticate", access);
                    
                    let routeName = '';
                    if (res.data.role === 2) {
                        routeName = 'manager_dashboard';
                    } else if (res.data.role === 3) {
                        routeName = 'employee_dashboard';
                    } else if (res.data.role === 4) {
                        routeName = 'hr_dashboard';
                    } else if (res.data.role === 5) {
                        routeName = 'timekeeping_dashboard';
                    } else if (res.data.role === 6) {
                        routeName = 'payroll_dashboard';
                    } else if (res.data.role === 1 || res.data.role === 7) {
                        routeName = 'admin_dashboard';
                    }

                    router.push({ name: routeName });
                }
            }, function(error){
                const message = error?.message || (error?.original?.response?.data?.message) || "Invalid login credentials.";
                Swal.fire({
                    icon: "error",
                    title: "Authentication Failed",
                    text: message,
                    background: '#0F1B2E',
                    color: '#fff',
                    confirmButtonColor: '#00E5FF'
                });
                throw error;
            });
        },
        async register(context, signup) {
            await this.dispatch("getToken");
            await http.post("api/register", signup).then((res) => {
                if (res.status === 200) {
                    const access = {
                        token: res.data.token,
                        role: res.data.role,
                    };

                    localStorage.setItem("access", encryptData(access));
                    context.commit("authenticate", access);
                    router.push({ name: 'employee_dashboard' });
                }
            }, function(error) {
                const message = error?.message || (error?.original?.response?.data?.message) || "Registration failed.";
                Swal.fire({
                    icon: "error",
                    title: "Registration Failed",
                    text: message,
                    background: '#0F1B2E',
                    color: '#fff',
                    confirmButtonColor: '#00E5FF'
                });
                throw error;
            });
        },
        async logout(context) {
            try {
                await http.post("api/logout");
            } catch (error) {
                // API call failed (session may already be expired), continue with logout
                console.warn('Logout API call failed:', error);
            }
            // Always clear local state and redirect, regardless of API result
            localStorage.removeItem("access");
            context.commit("user", null);
            context.commit("checkAccess", 0);
            context.commit("authenticate", false);
            clearCache();
            router.push({ name: 'login' });
        },
        async portalAccess(context) {            
            const res = await http.get('api/portalAccess');
            context.commit("checkAccess", res.data.roles);
            return res.data;
        },
    },
    getters: {
        user: function (state) {
            return state.authUser;
        },
        role: function (state) {
            return Number(state.isRole);
        },
        isAuth: function (state) {
            return state.isLoggedin;
        },
        getAccess: function (state) {
            return state.checkAccess;
        },
    }
});

export default store;