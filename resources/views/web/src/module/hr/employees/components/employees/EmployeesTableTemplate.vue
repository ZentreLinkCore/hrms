<template>
    <div
        class="hidden md:block bg-white dark:bg-slate-800 rounded-xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Table Header with Controls -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-sm text-slate-600 dark:text-slate-400">
                    Showing <span class="font-semibold text-slate-900 dark:text-white">{{ data.employees.value.from
                        }}-{{ data.employees.value.to }}</span>
                    of <span class="font-semibold text-slate-900 dark:text-white">{{ data.employees.value.total
                        }}</span> employees
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-slate-600 dark:text-slate-400">Sort by:</label>
                    <select
                        class="px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                        v-model="filter.sort" @change="handleSearch">
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A-Z)</option>
                        <option value="DESC">Name (Z-A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto selection:bg-blue-100 dark:selection:bg-blue-900/30">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-y border-slate-200 dark:border-slate-700/50">
                        <th
                            class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Member Details</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Employee ID</th>
                        <th
                            class="px-6 py-4 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Department</th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Account Type</th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Status</th>
                        <th
                            class="px-6 py-4 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    <tr v-for="emp in data.employees.value.data" :key="emp.id"
                        class="group cursor-pointer transition-all duration-150 hover:bg-slate-50/80 dark:hover:bg-slate-700/50"
                        @click="router.push({ path: 'employees/details', query: { empid: emp.empid } })">
                        <!-- Employee Info -->
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                <div class="relative flex-shrink-0">
                                    <div v-if="emp.profile && emp.profile !== '/assets/images/profile/default.webp'"
                                        class="h-11 w-11 rounded-xl ring-2 ring-white dark:ring-slate-800 shadow-sm overflow-hidden group-hover:scale-110 transition-transform duration-300">
                                        <img class="w-full h-full object-cover" :src="emp.profile"
                                            :alt="`${emp.fullname} profile`" />
                                    </div>
                                    <div v-else
                                        :class="['h-11 w-11 rounded-xl ring-2 ring-white dark:ring-slate-800 shadow-sm flex items-center justify-center group-hover:scale-110 transition-transform duration-300 bg-gradient-to-br', getAvatarColor(emp.fullname)]">
                                        <span class="text-xs font-black text-white">{{ getInitials(emp.fullname)
                                            }}</span>
                                    </div>
                                    <span :class="[
                                        'absolute -bottom-1 -right-1 w-3.5 h-3.5 rounded-full border-2 border-white dark:border-slate-900 shadow-sm',
                                        emp.status_str === 'active' ? 'bg-green-500' : 'bg-red-500'
                                    ]"></span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <router-link :to="{ path: 'employees/details', query: { empid: emp.empid } }"
                                        class="text-sm font-black text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors truncate">
                                        {{ emp.fullname }}
                                    </router-link>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-[10px] font-bold text-slate-400 tracking-tighter">{{
                                            emp.position }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Employee ID -->
                        <td class="px-6 py-5 text-left whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 dark:bg-slate-800">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ emp.empid
                                    }}</span>
                            </div>
                        </td>

                        <!-- Unit -->
                        <td class="px-6 py-5 text-left whitespace-nowrap">
                            <div class="inline-flex items-left gap-1.5 rounded-lg bg-slate-100 dark:bg-slate-800">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300">{{ emp.unit
                                    }}</span>
                            </div>
                        </td>

                        <!-- Account Type -->
                        <td class="px-6 py-5 text-center whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-black uppercase tracking-wider bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 border border-blue-100 dark:border-blue-800/50 shadow-sm">
                                {{ emp.access_type }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-5 text-center whitespace-nowrap">
                            <span :class="[
                                'inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.1em] shadow-sm',
                                emp.status_str === 'active' ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-800/50' :
                                    emp.status_str === 'inactive' ? 'bg-rose-50 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-800/50' :
                                        'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-600'
                            ]">
                                <span :class="[
                                    'w-1.5 h-1.5 rounded-full animate-pulse',
                                    emp.status_str === 'active' ? 'bg-emerald-500' :
                                        emp.status_str === 'inactive' ? 'bg-rose-500' :
                                            'bg-slate-500'
                                ]"></span>
                                {{ emp.status_str }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-5 text-center whitespace-nowrap">
                            <!-- <router-link :to="{ path: 'employees/details', query: { empid: emp.empid } }"
                                class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-900 dark:hover:bg-white hover:text-white dark:hover:text-slate-900 hover:border-slate-900 dark:hover:border-white transition-all duration-300 shadow-sm transform hover:-translate-y-0.5"
                                title="View Record">
                                <i class="mdi mdi-eye-outline text-lg"></i>
                            </router-link> -->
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
                                    leave-active-class="transition duration-75 ease-in"
                                    leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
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
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <center-pagination
                :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }"
                :currentPage="data.employees.value.current_page || 1" :totalPages="data.employees.value.last_page || 1"
                :limit="3" @page-changed="changePage" />
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from "vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { useRoute, useRouter } from "vue-router";

const router = useRouter();
const route = useRoute();

const emit = defineEmits(['toggle-selection', 'toggle-all']);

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

const getInitials = (fullname) => {
    if (!fullname) return '';
    const names = fullname.trim().split(' ');
    if (names.length === 1) {
        return names[0].charAt(0).toUpperCase();
    }
    const firstInitial = names[0].charAt(0).toUpperCase();
    const lastInitial = names[names.length - 1].charAt(0).toUpperCase();
    return `${firstInitial}${lastInitial}`;
};

const filter = ref({
    sort: "",
});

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

async function handleSearch() {
    const urlData = {
        sort: filter.value.sort
    };

    await props.data.fetchEmployees(urlData);
}
</script>