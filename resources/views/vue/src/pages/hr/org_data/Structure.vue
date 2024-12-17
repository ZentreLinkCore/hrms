<style scoped>
.tree-container {
    margin-top: 1rem;
}
.card-title {
    font-size: 1.2rem;
}
</style>

<template>
    <div class="page-content">
        <!-- Render Spinner while loading -->
        <Spinner :isVisible="isLoading" />

        <nav class="page-breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">HR ACCESS</a></li>
                <li class="breadcrumb-item"><a href="#">Organizational Data</a></li>
                <li class="breadcrumb-item active" aria-current="page">Structure</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Structure</h6>
                        </div>
                        <div class="tree-container">
                            <Tree 
                                v-if="!isLoading" 
                                :value="data1" 
                                :loading="isLoading" 
                                loadingIcon="pi pi-spin pi-spinner" 
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <h6 class="card-title mb-0">Structure</h6>
                        </div>
                        <div class="tree-container">
                            <Tree 
                                v-if="!isLoading" 
                                :value="data" 
                                :loading="isLoading" 
                                loadingIcon="pi pi-spin pi-spinner" 
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from "vue";

const data1 = ref([]);
const data = ref([]);
const isLoading = ref(true);

async function fetchStructure(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/structure1", { params }).then((res) => {
        data1.value = res.data;

        console.log(data1.value);

        isLoading.value = false;
    })
}

async function getStructure(params = {}) {
    isLoading.value = true;
    
    await axios.get("api/hr/structure", { params }).then((res) => {
        data.value = res.data;

        console.log(data.value);

        isLoading.value = false;
    })
}

onMounted(async () => {
    fetchStructure();
    getStructure();
});

</script>
