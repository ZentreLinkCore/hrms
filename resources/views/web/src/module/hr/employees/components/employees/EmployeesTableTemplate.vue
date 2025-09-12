<template>
    <div class="row flex-between-center mb-2">
        <div class="col-sm-auto mb-2 mb-sm-0">
            <h6 class="mb-0">Showing <b>{{ data.employees.value.from }}-{{ data.employees.value.to }}</b> of <b>{{ data.employees.value.total }}</b> result</h6>
        </div>
        <div class="col-sm-auto">
            <div class="row gx-2 align-items-center">
                <div class="col-auto">
                    <form class="row gx-2">
                        <div class="col-auto">
                            <small>Sort by: </small>
                        </div>
                        <div class="col-auto">
                            <select class="form-select form-select-sm" v-model="filter.sort" @change="handleSearch">
                                <option value="">Relevance</option>
                                <option value="ASC">Names (A-Z)</option>
                                <option value="DESC">Names (Z-A)</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive mb-3">
        <table class="table widget-26 mb-0 fs-10">
            <thead class="bg-body-tertiary">
                <tr>
                    <th class="text-center text-800">#</th>
                    <th class="text-800">Fullname</th>
                    <th class="text-center text-800">Account Type</th>
                    <th class="text-center text-800">Position</th>
                    <th class="text-800 sort">Gender</th>
                    <th class="text-center text-800">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="emp in data.employees.value.data" :key="emp.id">
                    <td class="text-center align-middle">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle"
                                :src="emp.profile ? `/assets/images/profile/${emp.profile}` : '/assets/images/profile/default.webp'"
                                alt="Profile" />
                        </div>
                    </td>
                    <td>
                        <div class="widget-26-job-title text-900">
                            <router-link :to="{ path: 'employees/details', query: { empid: emp.empid } }">{{ emp.empid
                                }}
                                <p class="m-0">
                                    {{ emp.fullname }}
                                </p>
                            </router-link>
                        </div>
                    </td>
                    <td class="text-center align-middle text-900">
                        {{ emp.access_type }}
                    </td>
                    <td class="text-center align-middle text-900">
                        {{ emp.position }}
                    </td>
                    <td class="align-middle text-900">
                        <i :class="`mdi ${emp.gender === 'Male' ? 'mdi-gender-male' : emp.gender === 'Female' ? 'mdi-gender-female' : 'mdi-help-circle'}`"
                            class="font-size-15 pe-2 text-primary"></i>
                        <span class="text-capitalize">{{ emp.gender || 'N/A' }}</span>
                    </td>
                    <td class="text-center align-middle text-900">
                        <i :class="['mdi', 'mdi-circle', emp.status_str + '-dot']" class="font-size-15 pe-2"></i>
                        <span class="text-capitalize">{{ emp.status_str }}</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center">
        <center-pagination :data="{ from: data.employees.value.from, to: data.employees.value.to, total: data.employees.value.total }"
            :currentPage="data.employees.value.current_page || 1" :totalPages="data.employees.value.last_page || 1" :limit="3"
            @page-changed="changePage">
        </center-pagination>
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