<template>
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 shadow-sm overflow-hidden">
        <!-- Table Header Bar -->
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/80 bg-slate-50/70 dark:bg-slate-800/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    Showing <span class="font-bold text-slate-900 dark:text-white">{{ data.employees.value?.from || 0 }}-{{ data.employees.value?.to || 0 }}</span>
                    of <span class="font-bold text-slate-900 dark:text-white">{{ data.employees.value?.total || 0 }}</span> records
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Sort by:</label>
                    <select
                        v-model="sortOrder"
                        @change="handleSortChange"
                        class="px-3 py-1.5 text-xs font-semibold border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200 cursor-pointer shadow-xs"
                    >
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A-Z)</option>
                        <option value="DESC">Name (Z-A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table Container with Drag-to-Scroll -->
        <div
            ref="tableContainer"
            class="overflow-x-auto select-none transition-colors duration-150"
            :class="isDragging ? 'cursor-grabbing' : 'cursor-grab'"
            @mousedown="startDrag"
        >
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="px-6 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Member Details
                        </th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Employee ID
                        </th>
                        <th class="px-6 py-3.5 text-left text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Department / Unit
                        </th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Account Type
                        </th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Status
                        </th>
                        <th class="px-6 py-3.5 text-center text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] whitespace-nowrap">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    <!-- Data Rows -->
                    <tr
                        v-for="emp in employeeList"
                        :key="emp.id || emp.empid"
                        class="group cursor-pointer transition-colors duration-150 hover:bg-slate-50/80 dark:hover:bg-slate-700/30"
                        @click="navigateToDetails(emp.empid)"
                    >
                        <!-- Member Details -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3.5">
                                <div class="relative flex-shrink-0">
                                    <div
                                        v-if="hasCustomProfile(emp.profile)"
                                        class="h-10 w-10 rounded-xl ring-2 ring-white dark:ring-slate-800 shadow-xs overflow-hidden group-hover:scale-105 transition-transform duration-200"
                                    >
                                        <img
                                            class="w-full h-full object-cover"
                                            :src="getProfileImage(emp.profile)"
                                            :alt="`${emp.fullname} profile`"
                                        />
                                    </div>
                                    <div
                                        v-else
                                        :class="['h-10 w-10 rounded-xl ring-2 ring-white dark:ring-slate-800 shadow-xs flex items-center justify-center group-hover:scale-105 transition-transform duration-200 bg-gradient-to-br', getAvatarColor(emp.fullname)]"
                                    >
                                        <span class="text-xs font-black text-white">{{ getInitials(emp.fullname) }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors truncate">
                                        {{ emp.fullname }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-400 dark:text-slate-500 truncate">
                                        {{ emp.position || '—' }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Employee ID -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 px-2 py-1 bg-slate-100 dark:bg-slate-700/50 rounded-lg border border-slate-200/50 dark:border-slate-600/50">
                                {{ emp.empid || '—' }}
                            </span>
                        </td>

                        <!-- Department / Unit -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                {{ emp.unit || '—' }}
                            </span>
                        </td>

                        <!-- Account Type -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600 shadow-2xs">
                                {{ emp.access_type || 'Employee' }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <StatusBadge :status="emp.status_str || emp.status" />
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-center whitespace-nowrap" @click.stop>
                            <div class="relative inline-block" v-click-outside="() => closeMenu(emp.empid)">
                                <button
                                    type="button"
                                    @click.stop="toggleActionsMenu(emp.empid)"
                                    class="p-2 text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
                                    :aria-expanded="showActionsMenu === emp.empid"
                                    aria-label="Actions menu"
                                >
                                    <i class="mdi mdi-dots-vertical text-lg"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <Transition
                                    enter-active-class="transition duration-100 ease-out"
                                    enter-from-class="opacity-0 scale-95"
                                    enter-to-class="opacity-100 scale-100"
                                    leave-active-class="transition duration-75 ease-in"
                                    leave-from-class="opacity-100 scale-100"
                                    leave-to-class="opacity-0 scale-95"
                                >
                                    <div
                                        v-if="showActionsMenu === emp.empid"
                                        class="absolute right-0 top-full mt-1 w-44 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-slate-200 dark:border-slate-700 py-1.5 z-30"
                                    >
                                        <button
                                            type="button"
                                            @click="navigateToDetails(emp.empid)"
                                            class="w-full cursor-pointer flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                                        >
                                            <i class="mdi mdi-card-account-details-outline text-base text-slate-400"></i>
                                            View Profile
                                        </button>
                                        <div class="my-1 border-t border-slate-100 dark:border-slate-700" />
                                        <button
                                            type="button"
                                            @click="navigateToMessages(emp.id)"
                                            class="w-full cursor-pointer flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors"
                                        >
                                            <i class="mdi mdi-email-outline text-base text-slate-400"></i>
                                            Send Message
                                        </button>
                                    </div>
                                </Transition>
                            </div>
                        </td>
                    </tr>

                    <!-- Empty State -->
                    <tr v-if="!employeeList.length">
                        <td colspan="6" class="px-6 py-8 text-center">
                            <EmptyState
                                icon="mdi mdi-account-search-outline"
                                title="No Employees Found"
                                description="No employee records match your search or filter criteria. Try resetting filters."
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="px-6 py-3 border-t border-slate-100 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/50">
            <Pagination
                :data="data.employees.value || {}"
                :current-page="data.employees.value?.current_page || 1"
                :total-pages="data.employees.value?.last_page || 1"
                :is-loading="isLoading"
                @page-changed="changePage"
            />
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const router = useRouter();
const route = useRoute();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Boolean,
        default: false
    }
});

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const showActionsMenu = ref(null);
const sortOrder = ref("");
const tableContainer = ref(null);

const employeeList = computed(() => {
    return props.data.employees.value?.data || [];
});

const toggleActionsMenu = (id) => {
    showActionsMenu.value = showActionsMenu.value === id ? null : id;
};

const closeMenu = (id) => {
    if (showActionsMenu.value === id) {
        showActionsMenu.value = null;
    }
};

const navigateToDetails = (empid) => {
    if (!empid) return;
    router.push({ path: "/hr/employees/details", query: { empid } });
};

const navigateToMessages = (id) => {
    showActionsMenu.value = null;
    router.push({ path: "/messages", query: { recipient_id: id } });
};

const getAvatarColor = (name) => {
    const colors = [
        "from-emerald-500 to-teal-600",
        "from-teal-500 to-cyan-600",
        "from-cyan-500 to-blue-600",
        "from-indigo-500 to-violet-600",
        "from-amber-500 to-orange-600",
    ];
    const index = (name || "").charCodeAt(0) % colors.length;
    return colors[index];
};

const changePage = async (page) => {
    if (props.isLoading) return;
    await props.data.fetchEmployees({ page });
    router.replace({
        query: {
            ...route.query,
            page
        }
    });
};

const handleSortChange = async () => {
    await props.data.fetchEmployees({
        sort: sortOrder.value || undefined,
        page: 1
    });

    router.replace({
        query: {
            ...route.query,
            sort: sortOrder.value || undefined,
            page: 1
        }
    });
};

// ── Drag-to-Scroll Logic ───────────────────────────────────────────────────
const isDragging = ref(false);
let startX = 0;
let scrollLeft = 0;

const startDrag = (e) => {
    // Only trigger drag on primary mouse button and not inside buttons/inputs/links
    if (e.button !== 0 || e.target.closest("button, a, input, select")) return;
    if (!tableContainer.value) return;

    isDragging.value = true;
    startX = e.pageX - tableContainer.value.offsetLeft;
    scrollLeft = tableContainer.value.scrollLeft;

    window.addEventListener("mousemove", onDrag);
    window.addEventListener("mouseup", stopDrag);
};

const onDrag = (e) => {
    if (!isDragging.value || !tableContainer.value) return;
    e.preventDefault();
    const x = e.pageX - tableContainer.value.offsetLeft;
    const walk = (x - startX) * 1.5;
    tableContainer.value.scrollLeft = scrollLeft - walk;
};

const stopDrag = () => {
    isDragging.value = false;
    window.removeEventListener("mousemove", onDrag);
    window.removeEventListener("mouseup", stopDrag);
};

onMounted(() => {
    if (route.query.sort) {
        sortOrder.value = route.query.sort;
    }
});

onUnmounted(() => {
    stopDrag();
});
</script>