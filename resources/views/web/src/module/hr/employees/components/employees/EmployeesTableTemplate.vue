<template>
    <div class="overflow-hidden">
        <!-- Table Header with Controls -->
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-sm text-slate-600 dark:text-slate-400">
                    Showing <span class="font-semibold text-slate-900 dark:text-white">{{ data.employees.value.from }}-{{ data.employees.value.to }}</span> 
                    of <span class="font-semibold text-slate-900 dark:text-white">{{ data.employees.value.total }}</span> employees
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-slate-600 dark:text-slate-400">Sort by:</label>
                    <select 
                        class="px-3 py-1.5 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                        v-model="filter.sort" 
                        @change="handleSearch">
                        <option value="">Relevance</option>
                        <option value="ASC">Name (A-Z)</option>
                        <option value="DESC">Name (Z-A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-800/50 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Profile</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Employee</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Position</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Account Type</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Gender</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700 bg-white dark:bg-slate-800">
                    <tr v-for="emp in data.employees.value.data" :key="emp.id" 
                        class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-150">
                        <!-- Profile Image -->
                        <td class="px-6 py-4">
                            <div class="flex-shrink-0 h-12 w-12">
                                <!-- Profile Image or Initials -->
                                <div v-if="emp.profile && emp.profile !== '/assets/images/profile/default.webp'" class="h-12 w-12 rounded-full ring-2 ring-slate-200 dark:ring-slate-600 overflow-hidden">
                                    <img class="w-full h-full object-cover"
                                        :src="emp.profile"
                                        :alt="`${emp.fullname} profile`" />
                                </div>
                                <div v-else class="h-12 w-12 rounded-full ring-2 ring-slate-200 dark:ring-slate-600 bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-lg font-bold text-white">{{ getInitials(emp.fullname) }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Employee Info -->
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <router-link 
                                    :to="{ path: 'employees/details', query: { empid: emp.empid } }"
                                    class="text-sm font-semibold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    {{ emp.fullname }}
                                </router-link>
                                <span class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">ID: {{ emp.empid }}</span>
                            </div>
                        </td>

                        <!-- Position -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-slate-700 dark:text-slate-300">{{ emp.position }}</div>
                        </td>

                        <!-- Account Type -->
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300">
                                {{ emp.access_type }}
                            </span>
                        </td>

                        <!-- Gender -->
                        <td class="px-6 py-4">
                            <div class="flex items-center text-sm text-slate-700 dark:text-slate-300">
                                <i :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male text-blue-500' : emp.gender === 'Female' ? 'mdi-gender-female text-pink-500' : 'mdi-help-circle text-slate-400'}`"
                                    class="text-lg mr-2"></i>
                                <span>{{ emp.gender || 'N/A' }}</span>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">
                            <span :class="[
                                'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
                                emp.status_str === 'active' ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' :
                                emp.status_str === 'inactive' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' :
                                'bg-slate-100 dark:bg-slate-700 text-slate-800 dark:text-slate-300'
                            ]">
                                <span :class="[
                                    'w-1.5 h-1.5 rounded-full mr-1.5',
                                    emp.status_str === 'active' ? 'bg-green-500' :
                                    emp.status_str === 'inactive' ? 'bg-red-500' :
                                    'bg-slate-500'
                                ]"></span>
                                {{ emp.status_str }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 text-right">
                            <router-link 
                                :to="{ path: 'employees/details', query: { empid: emp.empid } }"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition-colors duration-200">
                                <i class="mdi mdi-eye text-sm mr-1"></i>
                                View
                            </router-link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
            <center-pagination 
                :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }"
                :currentPage="data.employees.value.current_page || 1" 
                :totalPages="data.employees.value.last_page || 1" 
                :limit="3"
                @page-changed="changePage" />
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import CenterPagination from "@/src/components/custom/CenterPaginationComponent.vue";
import { useRoute, useRouter } from "vue-router";

const router = useRouter();
const route = useRoute();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isLoading: {
        type: Boolean,
        required: true
    }
});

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
    }
    
    await props.data.fetchEmployees(routeParams);
    
    const cleanParams = Object.fromEntries(
        Object.entries(routeParams).filter(([_, v]) => v != null && v !== "")
    );
    
    router.push({
        path: "/hr/employees",
        query: cleanParams,
    });
};

async function handleSearch() {
    const urlData = {
        sort: filter.value.sort
    };

    await props.data.fetchEmployees(urlData);
}
</script>