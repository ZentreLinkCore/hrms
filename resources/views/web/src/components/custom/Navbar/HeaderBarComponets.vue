<template>
    <!-- Right Section: Actions -->
    <div class="flex items-center gap-2 lg:gap-3">
        <!-- Messages System Mode: Realigned Portal Switcher + Theme Switcher -->
        <template v-if="isMessages">
            <!-- Portal Access Switcher -->
            <PortalAccessSwitcher :portalList="user.portal_access" />

            <!-- Dark Mode Toggle -->
            <button @click="emit('toggle-dark')"
                class="p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
                :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                title="Toggle Dark/Light Mode">
                <span v-if="isDark" class="w-5 h-5 block" v-html="icons.sun"></span>
                <span v-else class="w-5 h-5 block" v-html="icons.moon"></span>
            </button>
        </template>

        <!-- Standard Dashboard Mode -->
        <template v-else>
            <!-- Dark Mode Toggle -->
            <button @click="emit('toggle-dark')"
                class="p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
                :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'">
                <span v-if="isDark" class="w-5 h-5 block" v-html="icons.sun"></span>
                <span v-else class="w-5 h-5 block" v-html="icons.moon"></span>
            </button>

            <!-- Messages Quick Access -->
            <div class="relative" ref="messagesPopoverRef">
                <button id="messages-quick-access-btn" @click="toggleMessagesPopover"
                    class="relative p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
                    :aria-expanded="showMessagesPopover"
                    aria-label="Messages">
                    <span class="w-5 h-5 block" v-html="icons.message"></span>
                    <span v-if="messageUnreadCount > 0"
                        class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white ring-2 ring-slate-800">
                        {{ messageUnreadCount }}
                    </span>
                </button>

                <!-- Messages Popover Dropdown -->
                <Transition enter-active-class="transition duration-200 ease-out"
                    enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100"
                    leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
                    <div v-if="showMessagesPopover" class="absolute right-0 mt-2 z-50">
                        <MessagesPopover
                            :conversations="popoverConversations"
                            :unread-count="messageUnreadCount"
                            @close="showMessagesPopover = false"
                            @select="showMessagesPopover = false"
                        />
                    </div>
                </Transition>
            </div>

            <!-- Notifications -->
            <div class="relative" ref="notificationsRef">
                <button @click="showNotifications = !showNotifications"
                    class="relative p-2 text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
                    :aria-expanded="showNotifications" aria-label="Notifications">
                    <span class="w-5 h-5 block" v-html="icons.bell"></span>
                    <span v-if="unreadCount > 0"
                        class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-slate-800" />
                </button>

                <!-- Notifications Dropdown -->
                <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 scale-95"
                    enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-150 ease-in"
                    leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
                    <div v-if="showNotifications"
                        class="absolute right-0 mt-2 w-80 sm:w-96 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden z-50">
                        <div
                            class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">Notifications</h3>
                                <button
                                    @click="markAllNotificationsAsRead"
                                    class="text-xs text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 font-medium transition-colors">
                                    Mark all read
                                </button>
                            </div>
                        </div>
                        <div class="max-h-80 overflow-y-auto">
                            <a v-for="notification in notifications" :key="notification.id" href="#"
                                @click.prevent="markNotificationAsRead(notification)"
                                class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors border-b border-slate-100 dark:border-slate-700 last:border-0">
                                <div class="flex gap-3">
                                    <div
                                        :class="['w-2 h-2 mt-2 rounded-full shrink-0', notification.read ? 'bg-slate-200 dark:bg-slate-700' : 'bg-teal-500']" />
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ notification.title
                                            }}</p>
                                        <p class="text-sm text-slate-600 dark:text-slate-400 truncate">{{
                                            notification.message }}</p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ notification.time }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div
                            class="px-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-700">
                            <a href="#"
                                class="block text-center text-sm text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 font-medium transition-colors">
                                View all notifications
                            </a>
                        </div>
                    </div>
                </Transition>
            </div>

            <!-- Portal Access Switcher -->
            <PortalAccessSwitcher :portalList="user.portal_access" />
        </template>

        <!-- Divider (hidden on mobile) -->
        <div class="hidden sm:block w-px h-6 bg-slate-700" />

        <!-- User Profile -->
        <div class="relative" ref="userMenuRef">
            <button @click="showUserMenu = !showUserMenu"
                class="flex items-center gap-2 p-1 sm:p-1.5 hover:bg-slate-700/60 rounded-lg transition-colors group cursor-pointer"
                :aria-expanded="showUserMenu" aria-label="User menu">
                <div class="relative">
                    <div v-if="hasCustomProfile(user.profile)"
                        class="w-8 h-8 rounded-full cursor-pointer border-white dark:border-slate-800 shadow-lg overflow-hidden">
                        <img class="w-full h-full object-cover" :src="getProfileImage(user.profile)" :alt="`${user.fullname} profile`" />
                    </div>
                    <div v-else
                        class="w-8 h-8 rounded-full bg-linear-to-br cursor-pointer from-teal-400 to-blue-500 flex items-center justify-center text-white font-semibold text-sm shadow-sm ring-2 ring-transparent group-hover:ring-teal-100 dark:group-hover:ring-teal-900/30 transition-all">
                        {{ getInitials(user.fullname) }}
                    </div>
                    <span
                        class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-400 border-2 border-white dark:border-slate-900 rounded-full"></span>
                </div>
            </button>

            <!-- User Menu Dropdown -->
            <Transition enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 scale-95 translate-y-1" enter-to-class="opacity-100 scale-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 scale-100 translate-y-0"
                leave-to-class="opacity-0 scale-95 translate-y-1">
                <div v-if="showUserMenu"
                    class="absolute right-0 mt-2 w-64 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden ring-1 ring-black/5">
                    <!-- Profile Header -->
                    <div
                        class="px-4 py-4 bg-slate-50/50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-700">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white font-bold text-base shadow-inner">
                                {{ getInitials(user.fullname) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ user.fullname }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ user.email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Menu Items -->
                    <div class="p-1.5">
                        <a href="#"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-lg transition-colors group">
                            <span
                                class="w-4 h-4 text-slate-400 dark:text-slate-500 group-hover:text-teal-500 transition-colors"
                                v-html="icons.profile"></span>
                            My Profile
                        </a>
                        <a href="#"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-lg transition-colors group">
                            <span
                                class="w-4 h-4 text-slate-400 dark:text-slate-500 group-hover:text-teal-500 transition-colors"
                                v-html="icons.settings"></span>
                            Account Settings
                        </a>
                        <a href="#"
                            class="flex items-center gap-3 px-3 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-lg transition-colors group">
                            <span
                                class="w-4 h-4 text-slate-400 dark:text-slate-500 group-hover:text-teal-500 transition-colors"
                                v-html="icons.help"></span>
                            Help & Support
                        </a>
                    </div>

                    <!-- Footer/Logout -->
                    <div class="p-1.5 border-t border-slate-100 dark:border-slate-700">
                        <button @click="logout()"
                            class="w-full flex items-center cursor-pointer gap-3 px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors group">
                            <span class="w-4 h-4 text-red-400 group-hover:text-red-600 transition-colors"
                                v-html="icons.logout"></span>
                            Log Out
                        </button>
                    </div>
                </div>
            </Transition>
        </div>
    </div>
</template>

<script setup>
import { ref, inject, onMounted, onUnmounted, watch, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/app/store'
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import PortalAccessSwitcher from '@/src/components/PortalAccessSwitcher.vue'
import { getEcho } from '@/app/echo'
import { debounce } from '@/src/utils/debounce'
import MessagesPopover from '@/src/module/employee/messages/components/popover/MessagesPopover.vue'

const router = useRouter()
const route = useRoute()

const props = defineProps({
    isDark: {
        type: Boolean,
        default: false
    },
    isMessagesMode: {
        type: Boolean,
        default: false
    }
})

const isMessages = computed(() => {
    return props.isMessagesMode || route.name === 'messages' || (route.path && route.path.startsWith('/messages'));
});

const showMessagesPopover = ref(false);
const messagesPopoverRef = ref(null);
const popoverConversations = ref([]);
const isPopoverLoading = ref(false);

const toggleMessagesPopover = async () => {
    showMessagesPopover.value = !showMessagesPopover.value;
    if (showMessagesPopover.value) {
        showNotifications.value = false;
        showUserMenu.value = false;
        fetchPopoverConversations();
    }
};

const fetchPopoverConversations = async () => {
    isPopoverLoading.value = true;
    try {
        if (window.http) {
            const res = await window.http.get('api/employee/messages/conversations');
            popoverConversations.value = res.data?.data || res.data || [];
        }
    } catch (err) {
        console.error('Error fetching popover conversations:', err);
    } finally {
        isPopoverLoading.value = false;
    }
};

const goToMessages = () => {
    showMessagesPopover.value = false;
    router.push('/messages');
};

const emit = defineEmits(['toggle-dark'])

const store = useAuthStore();
const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();
const user = inject('user', ref({}));

const showNotifications = ref(false);
const showUserMenu = ref(false);

const notificationsRef = ref(null);
const userMenuRef = ref(null);

const messageUnreadCount = ref(0);

const fetchUnreadMessageCount = async () => {
    try {
        if (window.http) {
            const res = await window.http.get('api/employee/messages/unread-count');
            if (res.data && res.data.success) {
                messageUnreadCount.value = res.data.unread_count || 0;
            }
        }
    } catch (err) {
        console.error('Error fetching unread count:', err);
    }
};

const debouncedFetchUnreadMessageCount = debounce(fetchUnreadMessageCount, 300);

// WebSocket listener for real-time unread badge updates.
// Subscribes to private-user.{id} — the same channel that UnreadCountUpdated fires on.
let unreadEchoChannel = null;

const subscribeUnreadBadge = (userId) => {
    if (!userId || unreadEchoChannel) return; // already subscribed
    try {
        const echo = getEcho();
        if (!echo) return;
        unreadEchoChannel = `user.${userId}`;
        echo.private(unreadEchoChannel)
            .listen('.UnreadCountUpdated', (payload) => {
                // payload.unread_count is the per-conversation count;
                // re-fetch total to stay accurate (one lightweight API call, not polling)
                debouncedFetchUnreadMessageCount();
            });
    } catch (err) {
        console.error('Error subscribing to unread badge channel:', err);
    }
};

const unsubscribeUnreadBadge = () => {
    if (unreadEchoChannel) {
        try {
            getEcho().leave(unreadEchoChannel);
        } catch {}
        unreadEchoChannel = null;
    }
};

const handleClickOutside = (event) => {
    if (messagesPopoverRef.value && !messagesPopoverRef.value.contains(event.target)) {
        showMessagesPopover.value = false;
    }
    if (notificationsRef.value && !notificationsRef.value.contains(event.target)) {
        showNotifications.value = false;
    }
    if (userMenuRef.value && !userMenuRef.value.contains(event.target)) {
        showUserMenu.value = false;
    }
}

onMounted(() => {
    document.addEventListener('click', handleClickOutside);
})

watch(
    () => user.value?.id || store.authUser?.id,
    async (userId) => {
        if (userId) {
            await fetchUnreadMessageCount();
            subscribeUnreadBadge(userId);
        } else {
            messageUnreadCount.value = 0;
            unsubscribeUnreadBadge();
        }
    },
    { immediate: true }
);

onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    unsubscribeUnreadBadge();
})

const logout = () => {
    store.logout();
    showUserMenu.value = false;
}

// Sample notifications data
const notifications = ref([
    { id: 1, title: 'Leave Request', message: 'John Smith requested 3 days off', time: '5 min ago', read: false },
    { id: 2, title: 'New Employee', message: 'Emily Chen has been added to Engineering', time: '1 hour ago', read: false },
    { id: 3, title: 'Payroll Processed', message: 'February payroll has been completed', time: '3 hours ago', read: true },
])

const unreadCount = computed(() => notifications.value.filter(n => !n.read).length)

const markAllNotificationsAsRead = () => {
    notifications.value.forEach(n => {
        n.read = true
    })
}

const markNotificationAsRead = (notification) => {
    notification.read = true
}

/* ── Icon SVGs ──────────────────────────────────────────────────── */
const icons = {
    dashboard: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>`,
    employees: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    attendance: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="M8 14l2 2 4-4"/></svg>`,
    payroll: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><circle cx="12" cy="15" r="2"/></svg>`,
    reports: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14,2 14,8 20,8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>`,
    settings: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>`,
    search: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>`,
    bell: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>`,
    sun: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`,
    moon: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`,
    chevron: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>`,
    menu: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>`,
    users2: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    check: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>`,
    clock: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
    trending: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>`,
    dollar: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>`,
    arrow_up: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>`,
    arrow_down: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>`,
    user_plus: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>`,
    logout: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>`,
    profile: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`,
    sparkle: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 17l-6.2 4.3 2.4-7.4L2 9.4h7.6z"/></svg>`,
    chart_bar: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>`,
    plus: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>`,
    help: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>`,
    message: `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`,
};
</script>