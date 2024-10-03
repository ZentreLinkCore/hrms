<style scoped>
.avatar-md {
    height: 5rem;
    width: 5rem;
}

.img-thumbnail {
    padding: 0.25rem;
    background-color: #f1f3f7;
    border: 1px solid #eff0f2;
    border-radius: 0.75rem;
}

.avatar-title {
    align-items: center;
    background-color: #3b76e1;
    color: #fff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.active-dot {
  color: green;
}

.inactive-dot {
  color: grey;
}

.resign-dot {
  color: red;
}

</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading"/>
        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Employees</li>
            </ol>
        </nav>
        <div class="row align-items-center">
        <div class="col-md-6">
            <div class="mb-3">
                <h5 class="card-title">Employees List <span class="text-muted fw-normal ms-2">(834)</span></h5>
            </div>
        </div>
        <div class="col-md-6">
            <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                <div>
                    <button type="button" class="btn btn-primary"><i class="mdi mdi-view-grid"></i></button>
                </div>
                <div>
                    <button type="button" class="btn btn-primary"><i class="mdi mdi-plus"></i> Add New</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div v-for="emp in data" :key="emp.id" class="col-xl-3 col-sm-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-center">
                        <img src="https://bootdey.com/img/Content/avatar/avatar1.png" alt="" class="avatar-md rounded-circle img-thumbnail" />
                    </div>
                    <div class="text-center mt-2">
                        <p class="font-size-16">{{ emp.fullname }}</p>
                        <span class="badge rounded-pill border border-success text-success">{{ emp.position }}</span>
                    </div>
                    <div class="text-center mt-1">
                        <span class="badge rounded-pill border border-primary text-primary">{{ emp.access_type }}</span>
                    </div>
                    <div class="mt-3 pt-1">
                        <p class="text-muted mb-0"><i class="mdi mdi-badge-account-horizontal font-size-15 align-middle pe-2 text-primary"></i> {{ emp.empid }}</p>
                        <p class="text-muted mb-0 mt-2"><i class="mdi mdi-phone font-size-15 align-middle pe-2 text-primary"></i> {{ emp.contact_number || 'N/A' }}</p>
                        <p class="text-muted mb-0 mt-2"><i class="mdi mdi-email font-size-15 align-middle pe-2 text-primary"></i> {{ emp.email || 'N/A' }}</p>
                        <p class="text-muted mb-0 mt-2"><i :class="['mdi', 'mdi-circle',emp.status+'-dot']" class="font-size-15 align-middle pe-2"></i> {{ emp.status }}</p>
                    </div>
                    <div class="d-grid gap-2 pt-4">
                        <router-link class="btn btn-primary btn-sm" :to="{ path: 'employees/details', query: { empid: emp.empid } }">View 201 Record</router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-0 align-items-center pb-4">
        <div class="col-sm-6">
            <div><p class="mb-sm-0">Showing 1 to 10 of 57 entries</p></div>
        </div>
        <div class="col-sm-6">
            <div class="float-sm-end">
                <ul class="pagination mb-sm-0">
                    <li class="page-item disabled">
                        <a href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></a>
                    </li>
                    <li class="page-item active"><a href="#" class="page-link">1</a></li>
                    <li class="page-item"><a href="#" class="page-link">2</a></li>
                    <li class="page-item"><a href="#" class="page-link">3</a></li>
                    <li class="page-item"><a href="#" class="page-link">4</a></li>
                    <li class="page-item"><a href="#" class="page-link">5</a></li>
                    <li class="page-item">
                        <a href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";
import Spinner from "@/src/components/Spinner.vue";
import { getCache, setCache, hasCacheData } from '@/app/cache.js';

const isActive = ref('');

const data = ref([]);
const isLoading = ref(true);

onMounted(async () => {
    if (hasCacheData()) {
        data.value = getCache();
    } else {
        const res = await axios.get('api/employees');
        data.value = res.data.employees;
        console.log(res.data.employees);
        if(data.value.status === 1){
            isActive.value = 'active-dot';
        }
        if(data.value.status === 2){
            isActive.value = 'inactive-dot';
        }
        if(data.value.status === 3){
            isActive.value = 'resign-dot';
        }
        setCache(res.data.employees);
    }
    isLoading.value = false;
});
</script>