<style scoped>
    .clickable {
        cursor: pointer;
    }
</style>

<template>
    <nav class="navbar">
        <div class="navbar-content">

            <div class="logo-mini-wrapper">
                <img src="/public/assets/images/logo-mini-light.png" class="logo-mini logo-mini-light" alt="logo">
                <img src="/public/assets/images/logo-mini-dark.png" class="logo-mini logo-mini-dark" alt="logo">
            </div>

            <ul class="navbar-nav">
                <li class="theme-switcher-wrapper nav-item">
                    <ThemeSwitcher />
                </li>
                <li class="nav-item dropdown" v-if="portalAccessCount !== 1">
                    <a class="nav-link dropdown-toggle" href="#" id="appsDropdown" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i data-feather="grid"></i>
                    </a>
                    <div class="dropdown-menu p-0" aria-labelledby="appsDropdown">
                        <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                            <p class="mb-0 fw-bold">Portal Access</p>
                        </div>
                        <div class="row g-0 p-1">
                            <div class="row g-0 p-1">
                                <div class="col-3 text-center" v-if="props.user.portal_access?.employees_portal_access === 1">                                
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('employee')">
                                        <i class="icon-lg mb-1 mdi mdi-account-tie"></i>
                                        <p class="fs-12px">Employee</p>
                                    </div>
                                </div>
                                <div class="col-3 text-center" v-if="props.user.portal_access?.manager_portal_access === 1">
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('manager')">
                                        <i class="icon-lg mb-1 mdi mdi-account-multiple"></i>
                                        <p class="fs-12px">Manager</p>
                                    </div>
                                </div>
                                <div class="col-3 text-center" v-if="props.user.portal_access?.hr_portal_access === 1">
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('hr')">
                                        <i class="icon-lg mb-1 mdi mdi-file-account"></i>
                                        <p class="fs-12px">HR</p>
                                    </div>
                                </div>
                                <div class="col-3 text-center" v-if="props.user.portal_access?.tk_portal_access === 1">
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('timekeeping')">
                                        <i class="icon-lg mb-1 mdi mdi-clipboard-text-clock-outline"></i>
                                        <p class="fs-12px">Timekeeping</p>
                                    </div>
                                </div>
                                <div class="col-3 text-center" v-if="props.user.portal_access?.payroll_portal_access === 1">
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('payroll')">
                                        <i class="icon-lg mb-1 mdi mdi-account-cash"></i>
                                        <p class="fs-12px">Payroll</p>
                                    </div>
                                </div>
                                <div class="col-3 text-center" v-if="props.user.portal_access?.adm_portal_access === 1">
                                    <div class="dropdown-item d-flex flex-column align-items-center justify-content-center h-70px clickable" @click="goToDashboard('admin')">
                                        <i class="icon-lg mb-1 mdi mdi-security"></i>
                                        <p class="fs-12px">Admin</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="messageDropdown" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i data-feather="mail"></i>
                    </a>
                    <div class="dropdown-menu p-0" aria-labelledby="messageDropdown">
                        <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                            <p>9 New Messages</p>
                            <a href="javascript:;" class="text-secondary">Clear all</a>
                        </div>
                        <div class="p-1">
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="d-flex justify-content-between flex-grow-1">
                                    <div class="me-4">
                                        <p>Leonardo Payne</p>
                                        <p class="fs-12px text-secondary">Project status</p>
                                    </div>
                                    <p class="fs-12px text-secondary">2 min ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="d-flex justify-content-between flex-grow-1">
                                    <div class="me-4">
                                        <p>Carl Henson</p>
                                        <p class="fs-12px text-secondary">Client meeting</p>
                                    </div>
                                    <p class="fs-12px text-secondary">30 min ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="d-flex justify-content-between flex-grow-1">
                                    <div class="me-4">
                                        <p>Jensen Combs</p>
                                        <p class="fs-12px text-secondary">Project updates</p>
                                    </div>
                                    <p class="fs-12px text-secondary">1 hrs ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="d-flex justify-content-between flex-grow-1">
                                    <div class="me-4">
                                        <p>Amiah Burton</p>
                                        <p class="fs-12px text-secondary">Project deatline</p>
                                    </div>
                                    <p class="fs-12px text-secondary">2 hrs ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="d-flex justify-content-between flex-grow-1">
                                    <div class="me-4">
                                        <p>Yaretzi Mayo</p>
                                        <p class="fs-12px text-secondary">New record</p>
                                    </div>
                                    <p class="fs-12px text-secondary">5 hrs ago</p>
                                </div>
                            </a>
                        </div>
                        <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                            <a href="javascript:;">View all</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i data-feather="bell"></i>
                        <div class="indicator">
                            <div class="circle"></div>
                        </div>
                    </a>
                    <div class="dropdown-menu p-0" aria-labelledby="notificationDropdown">
                        <div class="px-3 py-2 d-flex align-items-center justify-content-between border-bottom">
                            <p>6 New Notifications</p>
                            <a href="javascript:;" class="text-secondary">Clear all</a>
                        </div>
                        <div class="p-1">
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div
                                    class="w-30px h-30px d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="gift"></i>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>New Order Recieved</p>
                                    <p class="fs-12px text-secondary">30 min ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div
                                    class="w-30px h-30px d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="alert-circle"></i>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>Server Limit Reached!</p>
                                    <p class="fs-12px text-secondary">1 hrs ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div
                                    class="w-30px h-30px d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <img class="w-30px h-30px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                                        alt="userr">
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>New customer registered</p>
                                    <p class="fs-12px text-secondary">2 sec ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div
                                    class="w-30px h-30px d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="layers"></i>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>Apps are ready for update</p>
                                    <p class="fs-12px text-secondary">5 hrs ago</p>
                                </div>
                            </a>
                            <a href="javascript:;" class="dropdown-item d-flex align-items-center py-2">
                                <div
                                    class="w-30px h-30px d-flex align-items-center justify-content-center bg-primary rounded-circle me-3">
                                    <i class="icon-sm text-white" data-feather="download"></i>
                                </div>
                                <div class="flex-grow-1 me-2">
                                    <p>Download completed</p>
                                    <p class="fs-12px text-secondary">6 hrs ago</p>
                                </div>
                            </a>
                        </div>
                        <div class="px-3 py-2 d-flex align-items-center justify-content-center border-top">
                            <a href="javascript:;">View all</a>
                        </div>
                    </div>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="w-30px h-30px ms-1 rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg"
                            alt="profile">
                    </a>
                    <div class="dropdown-menu p-0" aria-labelledby="profileDropdown">
                        <div class="d-flex flex-column align-items-center border-bottom px-5 py-3">
                            <div class="mb-3">
                                <img class="w-80px h-80px rounded-circle" src="https://cdn.vuetifyjs.com/images/lists/1.jpg" alt="">
                            </div>
                            <div class="text-center">
                                <p class="fs-16px fw-bolder">{{ user.fname }} {{ user.lname }}</p>
                                <p class="fs-12px text-secondary">{{ user.email }}</p>
                            </div>
                        </div>
                        <ul class="list-unstyled p-1">
                            <li class="dropdown-item py-2">
                                <a href="pages/general/profile.html" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="user"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li class="dropdown-item py-2">
                                <a href="javascript:;" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="edit"></i>
                                    <span>Edit Profile</span>
                                </a>
                            </li>
                            <li class="dropdown-item py-2">
                                <a href="javascript:;" class="text-body ms-0">
                                    <i class="me-2 icon-md" data-feather="repeat"></i>
                                    <span>Switch User</span>
                                </a>
                            </li>
                            <li class="dropdown-item py-2">
                                <a href="javascript:;" class="text-body ms-0" @click="$emit('logout')">
                                    <i class="me-2 icon-md" data-feather="log-out"></i>
                                    <span>Log Out</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>

            <a href="#" class="sidebar-toggler">
                <i data-feather="menu"></i>
            </a>

        </div>
    </nav>
</template>

<script setup>
import { computed } from 'vue';
import ThemeSwitcher from '@/src/components/ThemeSwitcher.vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const props = defineProps({
    user: Object
});

const portalAccessCount = computed(() => {
    return Object.keys(props.user?.portal_access || {}).length;
});

const goToDashboard = (role) => {
    let dashboardPath = '';

    switch(role) {
        case 'employee':
            dashboardPath = '/employee/dashboard';
            break;
        case 'manager':
            dashboardPath = '/manager/dashboard';
            break;
        case 'hr':
            dashboardPath = '/hr/dashboard';
            break;
        case 'timekeeping':
            dashboardPath = '/timekeeping/dashboard';
            break;
        case 'payroll':
            dashboardPath = '/payroll/dashboard';
            break;
        case 'admin':
            dashboardPath = '/admin/dashboard';
            break;
    }

    if (dashboardPath) {
        router.push(dashboardPath).then(() => {
            window.location.reload();
        });
    }
}
</script>