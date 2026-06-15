<template>
    <div>
        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
            <div v-for="emp in data.employees.value.data" :key="emp.id" :class="[
                'group relative bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-5 cursor-pointer transition-all duration-200 hover:shadow-lg hover:border-slate-300 dark:hover:border-slate-600 hover:-translate-y-0.5',
                selectedEmployees.includes(emp.id) ? 'ring-2 ring-teal-500 border-teal-200 dark:border-teal-600' : ''
            ]" @click="router.push({ path: 'employees/details', query: { empid: emp.empid } })">

                <div class="flex items-center justify-between mb-4">
                    <!-- Status Badge -->
                    <span :class="[
                        'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-tight shadow-sm',
                        emp.status_str === 'active' ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'
                    ]">
                        <span
                            :class="['w-1.5 h-1.5 rounded-full', emp.status_str === 'active' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400']" />
                        {{ emp.status_str }}
                    </span>

                    <!-- Actions Menu -->
                    <div class="relative inline-block">
                        <button @click.stop="toggleActionsMenu(emp.empid)"
                            class="p-2 cursor-pointer text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100"
                            :aria-expanded="showActionsMenu === emp.empid" aria-label="Actions menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                            </svg>
                        </button>

                        <!-- Actions Dropdown -->
                        <Transition enter-active-class="transition duration-100 ease-out"
                            enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100"
                            leave-active-class="transition duration-75 ease-in" leave-from-class="opacity-100 scale-100"
                            leave-to-class="opacity-0 scale-95">
                            <div v-if="showActionsMenu === emp.empid"
                                class="absolute right-0 top-full mt-1 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1 z-20">
                                <button
                                    class="w-full cursor-pointer flex items-center gap-2 px-4 py-2 text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                                    <svg class="w-4 h-4 text-slate-400 dark:text-slate-500" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    Send Message
                                </button>
                                <div class="my-1 border-t border-slate-100 dark:border-slate-700" />
                                <button
                                    class="w-full cursor-pointer flex items-center gap-2 px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                    </svg>
                                    Deactivate
                                </button>
                            </div>
                        </Transition>
                    </div>
                </div>

                <div class="text-center mb-6">
                    <div v-if="hasCustomProfile(emp.profile)"
                        class="w-16 h-16 mx-auto rounded-2xl ring-4 ring-white dark:ring-slate-900 shadow-md overflow-hidden transform group-hover:scale-105 transition-transform duration-500">
                        <img class="w-full h-full object-cover" :src="getProfileImage(emp.profile)" :alt="`${emp.fullname} profile`" />
                    </div>
                    <div v-else
                        :class="['w-16 h-16 mx-auto rounded-2xl ring-4 ring-white dark:ring-slate-900 shadow-md flex items-center justify-center transform group-hover:scale-105 transition-transform duration-500 bg-gradient-to-br', getAvatarColor(emp.fullname)]">
                        <span class="text-xl font-black text-white tracking-tighter">{{ getInitials(emp.fullname)
                            }}</span>
                    </div>

                    <h3
                        class="mt-4 text-base font-black text-slate-900 dark:text-white group-hover:text-teal-600 transition-colors tracking-tight">
                        {{ emp.fullname }}
                    </h3>
                    <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-0.5">{{ emp.position }}</p>
                    <span
                        class="inline-flex  px-2.5 py-1 mt-2 rounded-lg text-[11px] font-black uppercase tracking-wider bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-100 dark:border-blue-800/50 shadow-sm">
                        {{ emp.access_type }}
                    </span>
                </div>

                <div class="space-y-2 text-xs font-bold">
                    <div
                        class="flex items-center justify-between py-2.5 border-t border-slate-100 dark:border-slate-700/50">
                        <span class="text-slate-400 uppercase tracking-tighter">Employee ID</span>
                        <span class="text-slate-700 dark:text-slate-300">{{ emp.empid }}</span>
                    </div>
                    <div
                        class="flex items-center justify-between py-2.5 border-t border-slate-100 dark:border-slate-700/50">
                        <span class="text-slate-400 uppercase tracking-tighter">Department</span>
                        <span class="text-slate-700 dark:text-slate-300">{{ emp.unit }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div
            class="flex justify-center bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 p-4">
            <center-pagination
                :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }"
                :currentPage="data.employees.value.current_page || 1" :totalPages="data.employees.value.last_page || 1"
                :limit="3" @page-changed="changePage" />
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useInitialProfile } from "@/src/composables/useInitialProfile";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";

const router = useRouter();
const route = useRoute();

const emit = defineEmits(['toggle-selection']);

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Boolean,
        required: true
    },
    selectedEmployees: {
        type: Array,
        default: () => []
    }
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const showActionsMenu = ref(null);

const toggleActionsMenu = (id) => {
    showActionsMenu.value = showActionsMenu.value === id ? null : id
}

const getAvatarColor = (name) => {
    const colors = [
        'from-teal-400 to-teal-600',
        'from-emerald-400 to-emerald-600',
        'from-cyan-400 to-cyan-600',
        'from-blue-400 to-blue-600',
        'from-violet-400 to-violet-600',
    ];
    const index = (name || '').charCodeAt(0) % colors.length;
    return colors[index];
};

const changePage = async (page) => {
    if (props.isLoading) return;

    const routeParams = {
        page,
        empid: route.query.empid || null,
        position: route.query.position || null,
        unit: route.query.unit || null,
    };

    await props.data.fetchEmployees(routeParams);

    // Update URL silently without triggering Vue Router navigation (no remount)
    const cleanParams = Object.fromEntries(
        Object.entries(routeParams).filter(([_, v]) => v != null && v !== "")
    );
    const query = new URLSearchParams(cleanParams).toString();
    history.replaceState(history.state, "", `/hr/employees${query ? "?" + query : ""}`);
};
</script>