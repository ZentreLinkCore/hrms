<style>
@media (max-width: 767px) {
    .header-list {
        display: none !important;
    }
}
</style>

<template>
    <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
        <theme-switcher class="header-list"></theme-switcher>
        <li class="nav-item dropdown header-list">
            <a class="nav-link" role="button" href="#settings-offcanvas" data-bs-toggle="offcanvas">
                <span class="icon-lg fa-solid fa-gear"></span>
            </a>
        </li>
        <li class="nav-item dropdown header-list" style="padding:0.4rem;">
            <a class="nav-link notification-indicator notification-indicator-primary px-0 fa-icon-wait"
                id="navbarDropdownNotification" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false" data-hide-on-body-scroll="data-hide-on-body-scroll">
                <span class="icon-lg fas fa-bell" data-fa-transform="shrink-6"></span>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end dropdown-menu-card dropdown-menu-notification dropdown-caret-bg"
                aria-labelledby="navbarDropdownNotification">
                <div class="card card-notification shadow-none">
                    <div class="card-header">
                        <div class="row justify-content-between align-items-center">
                            <div class="col-auto">
                                <h6 class="card-header-title mb-0">Notifications</h6>
                            </div>
                            <div class="col-auto ps-0 ps-sm-3"><a class="card-link fw-normal" href="#">Mark all as
                                    read</a>
                            </div>
                        </div>
                    </div>
                    <simplebar class="scrollbar-overlay" style="max-height:19rem">
                        <div class="list-group list-group-flush fw-normal fs-10">
                            <div class="list-group-title border-bottom">NEW</div>
                            <div class="list-group-item">
                                <a class="notification notification-flush notification-unread" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <img class="rounded-circle" src="/public/assets/images/team/1-thumb.png" alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>Emma Watson</strong> replied to your
                                            comment : "Hello world 😍"</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">💬</span>Just
                                            now</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="notification notification-flush notification-unread" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <div class="avatar-name rounded-circle"><span>AB</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>Albert Brooks</strong> reacted to
                                            <strong>Mia Khalifa's</strong>
                                            status
                                        </p>
                                        <span class="notification-time"><span
                                                class="me-2 fab fa-gratipay text-danger"></span>9hr</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-title border-bottom">EARLIER</div>
                            <div class="list-group-item">
                                <a class="notification notification-flush" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <img class="rounded-circle" src="/public/assets/images/icons/weather-sm.jpg"
                                                alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1">The forecast today shows a low of 20&#8451; in
                                            California. See today's
                                            weather.</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">🌤️</span>1d</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="border-bottom-0 notification-unread  notification notification-flush"
                                    href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-xl me-3">
                                            <img class="rounded-circle" src="/public/assets/images/logos/oxford.png" alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>University of Oxford</strong> created an
                                            event : "Causal Inference
                                            Hilary 2019"</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">✌️</span>1w</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="border-bottom-0 notification notification-flush" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-xl me-3">
                                            <img class="rounded-circle" src="/public/assets/images/team/10.jpg" alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>James Cameron</strong> invited to join
                                            the group: United Nations
                                            International Children's Fund</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">🙋‍</span>2d</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </simplebar>
                    <div class="card-footer text-center border-top"><a class="card-link d-block"
                            href="social/notifications.html">View all</a></div>
                </div>
            </div>
        </li>
        <li class="nav-item dropdown px-1" v-if="Array.isArray(user.portal_access) && Number(user.portal_access.length) > 1">
            <a class="nav-link fa-icon-wait nine-dots p-1" id="navbarDropdownMenu" role="button"
                data-hide-on-body-scroll="data-hide-on-body-scroll" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false">
                <span class="icon-lg fas fa-house-user"></span>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end dropdown-menu-card dropdown-caret-bg"
                aria-labelledby="navbarDropdownMenu">
                <div class="card shadow-none">
                    <div class="card-header py-2 border-bottom">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-auto">
                          <h6 class="card-header-title mb-0">Portal Access</h6>
                        </div>
                      </div>
                    </div>
                    <simplebar class="scrollbar-overlay nine-dots-dropdown">
                        <div class="card-body px-3 bg-body-tertiary">
                            <div class="row text-center gx-0 gy-0">
                                <div class="col-md-12" :class="{ 'mb-2': index !== Number(user.portal_access.length) - 1 }" v-for="(portal, index) in user.portal_access" :key="index" @click="goToDashboard(portal.dashboardPath)">
                                    <div class="hover-bg-100 py-3 text-center rounded-3 border position-relative cursor-pointer bg-body-card">
                                        <div :class="`icon-item icon-item-xl shadow-none mx-auto bg-${portal.color}-subtle`">
                                            <span :class="`icon-xxl text-${portal.color} ${portal.icon}`"></span>
                                        </div>
                                        <h5 :class="`mt-3 text-900 hover-${portal.color} stretched-link`">{{ portal.text }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </simplebar>
                </div>
            </div>
        </li>
        <li class="nav-item dropdown"><a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-xl">
                    <img class="rounded-circle" :src="user.profile ? `/assets/images/profile/${user.profile}` : '/assets/images/default.webp'" alt="" />
                </div>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end py-0"
                aria-labelledby="navbarDropdownUser">
                <div class="bg-white dark__bg-1000 rounded-2 py-2">
                    <a class="dropdown-item" href="#!">Set status</a>
                    <router-link class="dropdown-item" to="/employee/employee-details">
                        Profile &amp; account
                    </router-link>
                    <a class="dropdown-item" href="#!">Feedback</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item"
                        href="https://prium.github.io/falcon/v3.23.0/pages/user/settings.html">Settings</a>
                    <a class="dropdown-item" @click="logout()" type="button">Logout</a>
                </div>
            </div>
        </li>
    </ul>
</template>

<script setup>
import { ref } from 'vue';
import ThemeSwitcher from '@/src/components/ThemeSwitcher.vue';
import simplebar from 'simplebar-vue';
import store from '@/app/store'

const props = defineProps({
    user: Object
});

function logout() {
    store.dispatch("logout");
}

function goToDashboard(path) {
  window.location.href = path;
}
</script>