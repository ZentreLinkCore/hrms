<style lang="scss">
@use "/public/assets/scss/hr/employee.scss";
</style>

<template>
    <Spinner :isVisible="employeesStore.isLoading.value" />
    <div class="page-content">
        <div class="card">
            <employees-header :totalEmployees="totalEmployees" :isGridViewVisible="isGridViewVisible" @update:toggle="toggleGridView" />
            <div class="card-body bg-body-tertiary" v-if="isGridViewVisible">
                <employees-grid-template :data="employeesStore" :isLoading="employeesStore.isLoading.value" />
            </div>
            <div v-else class="card-body">
                <employees-table-template :data="employeesStore" :isLoading="employeesStore.isLoading.value" />
            </div>
        </div>
        <employees-filter-modal :data="employeesStore" :isModal="employeesStore.isModalOpen.value" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useEmployees } from "../script/useEmployees";

// Employees Components
import EmployeesHeader from "../components/employees/EmployeesHeader.vue";
import EmployeesGridTemplate from "../components/employees/EmployeesGridTemplate.vue";
import EmployeesTableTemplate from "../components/employees/EmployeesTableTemplate.vue";
import EmployeesFilterModal from "../components/employees/EmployeesFilterModal.vue";

const employeesStore = useEmployees();

const totalEmployees = computed(() => employeesStore.totalEmployees.value);

const isGridViewVisible = ref(true);
const toggleGridView = () => {
    isGridViewVisible.value = !isGridViewVisible.value;
    localStorage.setItem('isGridView', isGridViewVisible.value);
};

onMounted(() => {
    const isGridView = localStorage.getItem('isGridView');
    if (isGridView) {
        isGridViewVisible.value = isGridView === 'true';
    }
});
</script>