<template>
    <div class="row">
        <div class="col-lg-4 col-xl-4 mb-3" v-for="emp in data.employees.value.data" :key="emp.id">
            <div class="bg-body-card border rounded-1 h-100 p-3">
                <div class="text-center">
                    <div class="avatar avatar-4xl text-center">
                        <img class="img-thumbnail img-fluid rounded-circle mb-3 shadow-sm"
                            :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'"
                            alt="Profile" />
                    </div>
                </div>
                <div class="text-center mt-2">
                    <h5 class="mb-1 text-800 fs-9">{{ emp.fullname }}</h5>
                    <p class="mb-0 fs-10">{{ emp.position }}</p>
                </div>
                <div class="text-center mt-1">
                    <span class="badge rounded-pill border border-primary text-primary">{{ emp.access_type }}</span>
                </div>
                <div class="mt-3 pt-1">
                    <p class="fs-10 mb-1 d-flex align-items-center"><i class="bx bx-id-card me-2"></i> <strong>{{
                            emp.empid }}</strong></p>
                    <p class="fs-10 mb-1 d-flex align-items-center"><i class="bx bx-phone me-2"></i> <strong>{{
                        emp.contact_number ?? 'N/A' }}</strong></p>
                    <p class="fs-10 mb-1 d-flex align-items-center"><i
                            :class="`me-2 bx ${emp.gender === 'Male' ? 'bx-male-sign' : emp.gender === 'Female' ? 'bx-female-sign' : 'bx-help-circle'}`"></i>
                        <strong>{{ emp.gender ?? 'N/A' }}</strong></p>
                    <p class="fs-10 mb-1 d-flex align-items-center text-capitalize"><i
                            :class="['me-2 bx bxs-circle', emp.status_str + '-dot']"></i> <strong>{{ emp.status_str
                            }}</strong></p>
                </div>
                <div class="mt-3 mt-md-4 mt-lg-3 order-md-1 order-lg-0">
                    <router-link class="btn btn-primary btn-md w-100" type="button"
                        :to="{ path: 'employees/details', query: { empid: emp.empid } }">
                        View 201 Record
                    </router-link>
                </div>
            </div>
        </div>
    </div>
    <Pagination 
        :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }" 
        :currentPage="data.employees.value.current_page || 1"
        :totalPages="data.employees.value.last_page || 1" :limit="3" :isLoading="isLoading" @page-changed="changePage" />
</template>

<script setup>
import { ref } from "vue";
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