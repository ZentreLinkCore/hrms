<template>
    <div>
        <!-- Employee Cards Grid -->
        <div v-if="employeeList.length" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
            <div
                v-for="emp in employeeList"
                :key="emp.id || emp.empid"
                class="group relative bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-5 cursor-pointer transition-all duration-200 hover:shadow-md hover:border-emerald-500/30 dark:hover:border-emerald-500/30 hover:-translate-y-0.5 flex flex-col justify-between"
                @click="navigateToDetails(emp.empid)"
            >
                <!-- Card Header -->
                <div class="flex items-center justify-between mb-4">
                    <StatusBadge :status="emp.status_str || emp.status" />

                    <!-- Actions Menu -->
                    <div class="relative inline-block" @click.stop v-click-outside="() => closeMenu(emp.empid)">
                        <button
                            type="button"
                            @click.stop="toggleActionsMenu(emp.empid)"
                            class="p-1.5 text-slate-400 dark:text-slate-500 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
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
                </div>

                <!-- Card Body (Avatar + Details) -->
                <div class="text-center mb-5">
                    <div
                        v-if="hasCustomProfile(emp.profile)"
                        class="w-16 h-16 mx-auto rounded-2xl ring-4 ring-white dark:ring-slate-900 shadow-sm overflow-hidden group-hover:scale-105 transition-transform duration-300"
                    >
                        <img
                            class="w-full h-full object-cover"
                            :src="getProfileImage(emp.profile)"
                            :alt="`${emp.fullname} profile`"
                        />
                    </div>
                    <div
                        v-else
                        :class="['w-16 h-16 mx-auto rounded-2xl ring-4 ring-white dark:ring-slate-900 shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform duration-300 bg-gradient-to-br', getAvatarColor(emp.fullname)]"
                    >
                        <span class="text-lg font-black text-white tracking-tight">{{ getInitials(emp.fullname) }}</span>
                    </div>

                    <h3 class="mt-3.5 text-sm font-bold text-slate-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors tracking-tight truncate">
                        {{ emp.fullname }}
                    </h3>
                    <p class="text-xs font-medium text-slate-400 dark:text-slate-500 mt-0.5 truncate">
                        {{ emp.position || '—' }}
                    </p>

                    <div class="mt-2.5">
                        <span class="inline-flex px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">
                            {{ emp.access_type || 'Employee' }}
                        </span>
                    </div>
                </div>

                <!-- Card Bottom Metadata -->
                <div class="space-y-2 text-xs pt-3 border-t border-slate-100 dark:border-slate-700/60 font-semibold">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">Employee ID</span>
                        <span class="font-mono text-slate-700 dark:text-slate-300 text-xs">{{ emp.empid || '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 dark:text-slate-500 uppercase tracking-wider text-[10px]">Department</span>
                        <span class="text-slate-700 dark:text-slate-300 text-xs truncate max-w-[150px] text-right">{{ emp.unit || '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Empty State in Grid View -->
        <div v-else class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 p-8 mb-6 shadow-sm">
            <EmptyState
                icon="mdi mdi-account-search-outline"
                title="No Employees Found"
                description="No employee records match your search or filter criteria. Try resetting filters."
            />
        </div>

        <!-- Pagination Bar -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700 px-6 py-3 shadow-sm">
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
import { ref, computed } from "vue";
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
</script>