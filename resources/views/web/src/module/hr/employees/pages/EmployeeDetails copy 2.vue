<template>
    <div class="flex-1 flex flex-col min-h-screen bg-slate-50/50 dark:bg-slate-950/50 transition-colors duration-500">
        <!-- Toast & Global Loaders -->
        <Toast />
        <LoadingState :is-visible="isSpinner" message="Initialising employee profile..." />

        <!-- Profile Hero/Header Section -->
        <div v-if="!isSpinner && data.employee" class="relative">
            <employee-details-header :data="data" />
        </div>

        <!-- Main Content Area -->
        <main v-if="!isSpinner && data.employee" class="flex-1 p-4 md:p-6 lg:p-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <div class="max-w-[1600px] mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
                    <!-- Left Column: Quick Actions & Brief Summary -->
                    <aside class="lg:col-span-3">
                        <employee-details-body :data="data" />
                    </aside>

                    <!-- Right Column: Tabs Content (Bento Grid) -->
                    <div class="lg:col-span-9 space-y-6">
                        <employee-details-tabs :data="data" :fetchEmployeeDetails="fetchEmployeeDetails" :isLoading="isLoading" />
                    </div>
                </div>
            </div>
        </main>

        <!-- Fallback Empty/Error State -->
        <div v-if="!isSpinner && !data.employee" class="flex-1 flex flex-col items-center justify-center p-8 text-center">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                <i class="mdi mdi-account-off text-3xl text-slate-400"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">Profile Not Found</h3>
            <p class="text-slate-500 max-w-xs mx-auto text-sm mt-1">
                The employee record you're looking for could not be found or is currently inaccessible.
            </p>
            <button @click="router.push('/hr/employees')" class="mt-6 px-6 py-2 bg-teal-600 text-white rounded-lg text-sm font-bold shadow-lg shadow-teal-500/20 hover:bg-teal-700 transition-all">
                Back to Directory
            </button>
        </div>
    </div>
</template>
<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useEmployeesApi } from '../api/employees.api';

// Global Components
import LoadingState from "@/src/components/LoadingState.vue";

// Employee Details Components
import EmployeeDetailsHeader from '../components/employee_details/EmployeeDetailsHeader.vue';
import EmployeeDetailsBody from '../components/employee_details/EmployeeDetailsBody.vue';
import EmployeeDetailsTabs from '../components/employee_details/EmployeeDetailsTabs.vue';

const route = useRoute();
const router = useRouter();
const apiRequest = useEmployeesApi();

const isSpinner = ref(false);
const data = ref({});
const isLoading = ref({
    'allowances': true,
    'leave': true,
    'attachment': true,
    'education': true,
    'experience': true,
});

const fetchEmployeeDetails = async (params = {}) => {
    isSpinner.value = true;
    
    isLoading.value = {
        'allowances': true,
    };
    await apiRequest.getEmployeeDetails(params).then((res) => {
        data.value = res;
        data.value.addr_flag = data.value.employee.addr_flag === 1 ? true : false;
        isSpinner.value = false;
        isLoading.value = {
            'allowances': false,
            'leave': false,
            'attachment': false,
            'education': false,
            'experience': false,
        };
    })
};

onMounted( async () => {
    await fetchEmployeeDetails({
        empid: route.query.empid || null,
    });
});
</script>