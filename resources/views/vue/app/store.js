import { createStore } from 'vuex'
import router from '@/app/route'

const getAccess = JSON.parse(localStorage.getItem("access"));

const store = createStore({
    state: {
        isLoggedin: getAccess && getAccess.token ? true : false,
        isRole: getAccess && getAccess.role || 0,
        authUser: null,
        checkAccess: 0,
    },
    mutations: {
        user(state, user) {
            state.authUser = user;
        },
        authenticate(state, auth) {
            state.isLoggedin = auth.token;
            state.isRole = auth.role;
        },
        checkAccess(state, role) {
            state.checkAccess = role;
        },
    },
    actions: {
        async getToken() {
            await axios.get('/sanctum/csrf-cookie');
        },
        async user(context) {
            const res = await axios.get('api/user');
            context.commit('user', res.data);
            return res.data;
        },
        
        async login(context, signin) {
            await this.dispatch("getToken");
            await axios.post("api/login", signin).then((res) => { 
                if (res.status === 200) {
                    const access = {
                        token: res.data.token,
                        role: res.data.role,
                    };
                    localStorage.setItem("access", JSON.stringify(access));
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
                    
                    router.push({ name: routeName }).then(() => {
                        window.location.reload(); 
                    });
                }
            }, function(error){
                swal.fire({
                    icon: "error",
                    title: error.original.response.data.message,
                });
            });
        },
        async register(context, signup) {
            await this.dispatch("getToken");
            await axios.post("api/register", signup).then((res) => {
                if (res.status === 200) {
                    const access = {
                        token: res.data.token,
                        role: res.data.role,
                    };

                    localStorage.setItem("access", JSON.stringify(access));
                    context.commit("authenticate", access);
                    router.push({ name: 'employee_dashboard' }).then(() => {
                        window.location.reload();
                    });
                }
            });
        },
        async logout(context) {
            await axios.post("api/logout").then((res) => {
                if (res.status === 200) {
                    localStorage.removeItem("access");
                    context.commit("authenticate", false);
                    router.push({ name: 'login' }).then(() => {
                        window.location.reload();
                    });
                }
            });
        },
        async portalAccess(context) {            
            const res = await axios.get('api/portalAccess');
            context.commit("checkAccess", res.data.roles);
            return res.data;
        },
    },
    getters: {
        user: function (state) {
            return state.authUser;
        },
        role: function (state) {
            return state.isRole;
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