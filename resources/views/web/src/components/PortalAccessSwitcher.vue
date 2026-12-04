<!--
  Portal Access Switcher Component
  
  A modern dropdown component for switching between different portals/dashboards in a SaaS HRMS application.
  
  Features:
  - Color-coded portal icons (Employee: golden chestnut, Manager: red, HR: emerald, Timekeeping: blue, Payroll: cyan, Admin: see below)
  - Active portal highlighting with badge and left border indicator
  - Smooth dropdown animations with backdrop
  - Dark mode support
  - Responsive design (mobile & desktop)
  - Click outside to close
  - Vue Router integration for SPA navigation
  - Accessible with ARIA labels
  - Custom scrollbar styling

  Usage:
    Import and use in any component:
    <PortalAccessSwitcher />

  Customization:
    - Modify the `portals` array to add/remove/edit portal options
    - Adjust colors by changing bgColor, iconColor, and activeRing classes
    - Update routes in the route property to match your routing structure
    - Customize icons by replacing SVG path data
    
  Note: Requires Vue Router (useRouter, useRoute) to be configured in the application.
-->

<template>
    <!-- Multiple Portals: Switch Portal Dropdown -->
    <div v-if="filteredPortals.length > 1" class="relative" ref="dropdownRef">
        <!-- Portal Access Button -->
        <button
            @click="toggleDropdown"
            class="flex items-center cursor-pointer transition-all duration-200 group"
            :class="tone === 'surface'
                ? 'w-8 h-8 justify-center rounded-full text-slate-500 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-teal-600 dark:hover:text-teal-400'
                : 'gap-2 px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg border border-transparent hover:border-slate-700/80'"
            :aria-expanded="isOpen"
            aria-label="Switch Portal"
            title="Switch Portal"
        >
            <!-- Grid Icon -->
            <svg
                class="transition-colors"
                :class="tone === 'surface' ? 'w-4 h-4' : 'w-5 h-5 text-slate-400 group-hover:text-white'"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
            </svg>
        </button>

        <!-- Dim the page behind it on a phone, where the panel covers most of the width -->
        <Transition
            enter-active-class="transition-opacity duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="isOpen" class="sm:hidden fixed inset-0 bg-slate-900/40 z-40" aria-hidden="true" @click="closeDropdown"></div>
        </Transition>

        <!-- Dropdown Menu -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-[-10px]"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-[-10px]"
        >
            <div
                v-if="isOpen"
                class="fixed left-3 right-3 top-[4.25rem] w-auto sm:absolute sm:left-auto sm:right-0 sm:top-auto sm:mt-2 sm:w-80 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden z-50"
            >
                <!-- Header -->
                <div
                    class="px-4 py-3 border-b border-slate-100 dark:border-slate-700 bg-gradient-to-r from-slate-50 to-slate-100/50 dark:from-slate-800/50 dark:to-slate-900/50"
                >
                    <div class="flex items-center gap-2">
                        <svg
                            class="w-5 h-5 text-teal-600 dark:text-teal-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                        <h3
                            class="text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            Switch Portal
                        </h3>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Select a portal to access
                    </p>
                </div>

                <!-- Portal List -->
                <div class="py-2 max-h-[60vh] sm:max-h-96 overflow-y-auto">
                    <button
                        v-for="portal in filteredPortals"
                        :key="portal.id"
                        @click="selectPortal(portal)"
                        :class="[
                            'group cursor-pointer flex items-start gap-3 px-4 py-3 transition-all duration-200 w-full text-left',
                            isActivePortal(portal)
                                ? 'bg-gradient-to-r from-teal-50 to-blue-50 dark:from-teal-900/20 dark:to-blue-900/20 border-l-4 border-teal-500 dark:border-teal-400'
                                : 'hover:bg-slate-50 dark:hover:bg-slate-700/50 border-l-4 border-transparent',
                        ]"
                    >
                        <!-- Icon Container -->
                        <div
                            :class="[
                                'flex-shrink-0 w-10 h-10 rounded-lg flex items-center justify-center transition-all duration-200',
                                isActivePortal(portal)
                                    ? `${portal.bgColor} ${portal.activeRing}`
                                    : `${portal.bgColor} opacity-80 group-hover:opacity-100 group-hover:scale-105`,
                            ]"
                        >
                            <i v-if="portal.icon.startsWith('bx')" :class="[portal.icon, portal.iconColor, 'text-lg']"></i>
                            <svg
                                v-else
                                class="w-5 h-5"
                                :class="portal.iconColor"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                v-html="portal.icon"
                            ></svg>
                        </div>

                        <!-- Portal Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <h4
                                    :class="[
                                        'text-sm font-semibold transition-colors',
                                        isActivePortal(portal)
                                            ? 'text-slate-900 dark:text-white'
                                            : 'text-slate-700 dark:text-slate-200 group-hover:text-slate-900 dark:group-hover:text-white',
                                    ]"
                                >
                                    {{ portal.name }}
                                </h4>
                                <!-- Active Badge -->
                                <span
                                    v-if="isActivePortal(portal)"
                                    class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider bg-teal-100 dark:bg-teal-900/50 text-teal-700 dark:text-teal-300 rounded-full"
                                >
                                    Active
                                </span>
                            </div>
                            <p
                                :class="[
                                    'text-xs mt-0.5 transition-colors',
                                    isActivePortal(portal)
                                        ? 'text-slate-600 dark:text-slate-300'
                                        : 'text-slate-500 dark:text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-300',
                                ]"
                            >
                                {{ portal.description }}
                            </p>
                        </div>

                        <!-- Arrow Indicator -->
                        <svg
                            class="flex-shrink-0 w-5 h-5 self-center text-slate-300 dark:text-slate-600 group-hover:text-slate-500 dark:group-hover:text-slate-400 group-hover:translate-x-1 transition-all duration-200"
                            :class="{
                                'text-teal-500 dark:text-teal-400':
                                    isActivePortal(portal),
                            }"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>
                </div>

                <!-- Footer (Optional) -->
                <div
                    class="px-4 py-3 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-700"
                >
                    <p
                        class="text-xs text-center text-slate-500 dark:text-slate-400"
                    >
                        <span class="inline-flex items-center gap-1">
                            <svg
                                class="w-3.5 h-3.5"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="16" x2="12" y2="12" />
                                <line x1="12" y1="8" x2="12.01" y2="8" />
                            </svg>
                            You have access to {{ filteredPortals.length }} portal{{
                                filteredPortals.length !== 1 ? "s" : ""
                            }}
                        </span>
                    </p>
                </div>
            </div>
        </Transition>
    </div>

    <!-- Single Portal / Employee-Only Home Button -->
    <button
        v-else
        @click="goToHomePortal"
        class="flex items-center cursor-pointer gap-2 px-3 py-2 text-sm font-medium text-slate-300 hover:text-white hover:bg-slate-700/60 rounded-lg transition-all duration-200 group border border-transparent hover:border-slate-700/80"
        aria-label="Back to Employee Portal"
        title="Back to Employee Portal"
    >
        <!-- Home Icon -->
        <svg
            class="w-5 h-5 text-slate-400 group-hover:text-white transition-colors"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
            <polyline points="9 22 9 12 15 12 15 22" />
        </svg>
    </button>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from "vue";
import { useRouter, useRoute } from "vue-router";

const props = defineProps({
    /**
     * 'navbar' (default) styles the trigger for the dark app navbar.
     * 'surface' makes it an icon button for a light panel, matching the buttons beside it.
     */
    tone: {
        type: String,
        default: 'navbar',
    },
    portalList: {
        type: Array,
        default: () => [],
    },
});

const router = useRouter();
const route = useRoute();

const isOpen = ref(false);
const dropdownRef = ref(null);
const currentPortal = ref("employee");


// Portal definitions with icons and colors
const portals = ref([
    {
        id: "employee",
        name: "Employee Portal",
        description: "View personal dashboard and records",
        route: "/employee/dashboard",
        icon: 'bx bx-user',
        bgColor: "bg-[#FBF0E3] dark:bg-[#CB793A]/20",
        iconColor: "text-[#9C5A22] dark:text-[#E2A35A]",
        activeRing:
            "ring-2 ring-[#9C5A22] ring-offset-2 dark:ring-offset-slate-800",
    },
    {
        id: "manager",
        name: "Manager Portal",
        description: "Manage team and approvals",
        route: "/manager/dashboard",
        icon: 'bx bx-briefcase',
        bgColor: "bg-red-100 dark:bg-red-900/30",
        iconColor: "text-red-600 dark:text-red-400",
        activeRing:
            "ring-2 ring-red-500 ring-offset-2 dark:ring-offset-slate-800",
    },
    {
        id: "hr",
        name: "HR Portal",
        description: "Access HR management tools",
        route: "/hr/dashboard",
        icon: 'bx bx-group',
        bgColor: "bg-emerald-100 dark:bg-emerald-900/30",
        iconColor: "text-emerald-600 dark:text-emerald-400",
        activeRing:
            "ring-2 ring-emerald-500 ring-offset-2 dark:ring-offset-slate-800",
    },
    {
        id: "timekeeping",
        name: "Timekeeping Portal",
        description: "Track attendance and schedules",
        route: "/timekeeping/dashboard",
        icon: 'bx bx-time-five',
        bgColor: "bg-blue-100 dark:bg-blue-900/30",
        iconColor: "text-blue-600 dark:text-blue-400",
        activeRing:
            "ring-2 ring-blue-500 ring-offset-2 dark:ring-offset-slate-800",
    },
    {
        id: "payroll",
        name: "Payroll Portal",
        description: "Manage payroll and compensation",
        route: "/payroll/dashboard",
        icon: 'bx bx-money',
        bgColor: "bg-cyan-100 dark:bg-cyan-900/30",
        iconColor: "text-cyan-600 dark:text-cyan-400",
        activeRing:
            "ring-2 ring-cyan-500 ring-offset-2 dark:ring-offset-slate-800",
    },
    {
        id: "admin",
        name: "Admin Portal",
        description: "System administration and settings",
        route: "/admin/dashboard",
        icon: 'bx bx-cog',
        bgColor: "bg-slate-100 dark:bg-slate-900/60",
        iconColor: "text-indigo-600 dark:text-indigo-400",
        activeRing:
            "ring-2 ring-indigo-600 ring-offset-2 dark:ring-offset-slate-800",
    },
]);

const filteredPortals = computed(() => {
    if (!props.portalList || props.portalList.length === 0) {
        return [];
    }
    const allowedNames = props.portalList.map(p => p.text ? p.text.toLowerCase() : '');
    return portals.value.filter(p => allowedNames.includes(p.id));
});

const homeRoute = computed(() => {
    if (filteredPortals.value.length === 1) {
        return filteredPortals.value[0].route;
    }
    return "/employee/dashboard";
});

const goToHomePortal = () => {
    if (route.path !== homeRoute.value) {
        router.push(homeRoute.value);
    }
};

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};

const closeDropdown = () => {
    isOpen.value = false;
};

const selectPortal = (portal) => {
    currentPortal.value = portal.id;
    closeDropdown();
    // Navigate using Vue Router for SPA experience
    router.push(portal.route);
};

const isActivePortal = (portal) => {
    // Check if current route matches the portal route
    return (
        route.path.startsWith(portal.route) ||
        route.path.includes(`/${portal.id}/`) ||
        currentPortal.value === portal.id
    );
};

// Click outside to close dropdown
const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        closeDropdown();
    }
};

// Detect current portal from route
const detectCurrentPortal = () => {
    const path = route.path;
    const portalMatch = portals.value.find(
        (p) => path.startsWith(p.route) || path.includes(`/${p.id}/`)
    );
    if (portalMatch) {
        currentPortal.value = portalMatch.id;
    }
};

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
    detectCurrentPortal();
});

onUnmounted(() => {
    document.removeEventListener("click", handleClickOutside);
});

// Watch for route changes
import { watch } from "vue";
watch(
    () => route.path,
    () => {
        detectCurrentPortal();
    }
);
</script>

<style scoped>
/* Custom scrollbar for dropdown */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background-color: rgb(241 245 249);
    border-radius: 3px;
}

.dark .overflow-y-auto::-webkit-scrollbar-track {
    background-color: rgb(30 41 59);
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: rgb(203 213 225);
    border-radius: 3px;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb {
    background-color: rgb(71 85 105);
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background-color: rgb(148 163 184);
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background-color: rgb(100 116 139);
}
</style>
