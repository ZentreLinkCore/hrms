<style lang="scss">
@use '/public/assets/scss/hr/emp_details.scss';
</style>

<template>
    <Spinner :isVisible="isSpinner" />
    <div class="page-content">
        <Toast />
        <employee-details-header />
        <div class="view-account fs-10">
            <div class="row">
                <employee-details-body :data="data" />
                <employee-details-tabs :data="data" :fetchEmployeeDetails="fetchEmployeeDetails" :isLoading="isLoading" :options="options" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
// import { useEmployeesDetails } from "../script/useEmployeesDetails";
import { useApiRequest } from "../script/useApiRequest";

// Employee Details Components
import EmployeeDetailsHeader from '../components/employee_details/EmployeeDetailsHeader.vue';
import EmployeeDetailsBody from '../components/employee_details/EmployeeDetailsBody.vue';
import EmployeeDetailsTabs from '../components/employee_details/EmployeeDetailsTabs.vue';

const route = useRoute();
const router = useRouter();
// const employeesDetailsStore = useEmployeesDetails();
const apiRequest = useApiRequest();

const isSpinner = ref(false);
const data = ref({});
const options = ref({});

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
        options.value = res.options;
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