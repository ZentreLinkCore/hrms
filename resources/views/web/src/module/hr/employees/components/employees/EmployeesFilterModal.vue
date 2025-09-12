<template>
    <div class="modal fade" id="searchFilter" tabindex="-1" aria-labelledby="searchFilterLabel">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Search : Employees</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <CSelect :options="data.filter.value.employees" v-model="search.employee"
                                    :placeholder="'Select Employees'" />
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <CSelect :options="data.filter.value.positions" v-model="search.position"
                                    :placeholder="'Select Position'" />
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <CSelect :options="data.filter.value.units" v-model="search.unit"
                                    :placeholder="'Select Classification'" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-icon-text" @click.prevent="handleReset">
                        <i class="icon-lg mdi mdi-cached"></i>
                        Reset
                    </button>
                    <button type="button" class="btn btn-success btn-icon-text" @click.prevent="handleSearch">
                        <i class="icon-lg mdi mdi-magnify"></i>
                        Search
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

const route = useRoute();
const router = useRouter();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    isModal: {
        type: Object,
        required: true
    }
});

const search = ref({});

async function handleSearch() {
    const urlData = {
        empid: search.value.employee,
        position: search.value.position,
        unit: search.value.unit,
    };
    
    await props.data.fetchEmployees(urlData);
    
    router.push({
        path: "/hr/employees",
        query: urlData,
    });
}

async function handleReset() {
    await props.data.fetchEmployees();
    
    router.push({
        path: "/hr/employees"
    });
}

</script>