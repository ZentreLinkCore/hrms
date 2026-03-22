<template>
    <div>
        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
            <div v-for="emp in data.employees.value.data" :key="emp.id" 
                class="group bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden hover:shadow-xl hover:border-blue-300 dark:hover:border-blue-600 transition-all duration-300">
                <!-- Card Header with Avatar-->
                <div class="relative h-28 bg-teal-600">
                    <div class="absolute -bottom-12 left-1/2 transform -translate-x-1/2">
                        <div class="relative">
                            <!-- Profile Image or Initials -->
                            <div v-if="emp.profile && emp.profile !== '/assets/images/profile/default.webp'" class="w-24 h-24 rounded-full border-4 border-white dark:border-slate-800 shadow-lg overflow-hidden">
                                <img class="w-full h-full object-cover"
                                    :src="emp.profile"
                                    :alt="`${emp.fullname} profile`" />
                            </div>
                            <div v-else class="w-24 h-24 rounded-full border-4 border-white dark:border-slate-800 shadow-lg bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center">
                                <span class="text-3xl font-bold text-white">{{ getInitials(emp.fullname) }}</span>
                            </div>
                            
                            <!-- Status Indicator -->
                            <span :class="[
                                'absolute bottom-2 right-2 w-4 h-4 rounded-full border-2 border-white dark:border-slate-800',
                                emp.status_str === 'active' ? 'bg-green-500' : 'bg-red-500'
                            ]"></span>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="pt-14 px-5 pb-5 text-center">
                    <!-- Name & Position -->
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-1 line-clamp-1">
                        {{ emp.fullname }}
                    </h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-3 line-clamp-1">
                        {{ emp.position }}
                    </p>

                    <!-- Badge -->
                    <div class="mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300">
                            {{ emp.access_type }}
                        </span>
                    </div>

                    <!-- Details -->
                    <div class="space-y-2 mb-4 text-left">
                        <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                            <i class="mdi mdi-badge-account text-slate-400 dark:text-slate-500 mr-2"></i>
                            <span class="font-medium">{{ emp.empid }}</span>
                        </div>
                        <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                            <i class="mdi mdi-phone text-slate-400 dark:text-slate-500 mr-2"></i>
                            <span>{{ emp.contact_number || 'N/A' }}</span>
                        </div>
                        <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                            <i :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male text-blue-500' : emp.gender === 'Female' ? 'mdi-gender-female text-pink-500' : 'mdi-help-circle text-slate-400'}`"
                                class="mr-2"></i>
                            <span>{{ emp.gender || 'N/A' }}</span>
                        </div>
                        <div class="flex items-center text-sm">
                            <i class="mdi mdi-circle text-slate-400 dark:text-slate-500 mr-2"></i>
                            <span :class="[
                                'font-medium capitalize',
                                emp.status_str === 'active' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'
                            ]">
                                {{ emp.status_str }}
                            </span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <router-link 
                        :to="{ path: 'employees/details', query: { empid: emp.empid } }"
                        class="block w-full px-4 py-2.5 text-sm font-medium text-center rounded-lg bg-teal-600 hover:bg-teal-700 text-white transition-all duration-200">
                        <i class="mdi mdi-file-document-outline mr-1.5"></i>
                        View 201 Record
                    </router-link>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center pt-4">
            <Pagination 
                :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }" 
                :currentPage="data.employees.value.current_page || 1"
                :totalPages="data.employees.value.last_page || 1" 
                :limit="3" 
                :isLoading="isLoading" 
                @page-changed="changePage" />
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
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
        required: true
    }
});

const { getInitials } = useInitialProfile();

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
</script>