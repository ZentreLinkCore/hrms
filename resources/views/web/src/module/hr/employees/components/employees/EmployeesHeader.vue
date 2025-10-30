<template>

    <div :class="`card-header m-0 p-0 ${!isGridViewVisible ? 'bg-body-tertiary' : ''}`">
        <div class="d-flex justify-content-between align-items-center px-3 py-3 header-content">
          <!-- Start: Status + Employee Count -->
          <div class="d-flex align-items-center">
            <h5 class="mb-0">
              Employees List <span>({{ totalEmployees }})</span>
            </h5>
          </div>
          
          <div class="d-flex align-items-center">
            <button class="btn btn-falcon-default btn-sm me-2" type="button" @click.prevent="emit('update:toggle')">
                <span :class="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'" data-fa-transform="shrink-3 down-1"></span>
            </button>
            <button class="btn btn-falcon-default btn-sm me-2" type="button">
                <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Add Employee</span>
            </button>
            
            <button class="btn btn-falcon-default btn-sm"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#searchFilter"
                aria-controls="searchFilter">
                <span class="fas fa-search" data-fa-transform="shrink-3"></span>
                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Search</span>
            </button>
          </div>
        </div>
      </div>
    
    
    <!-- <div :class="`card-header ${!isGridViewVisible ? 'bg-body-tertiary' : ''}`">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="mb-0" id="followers">Employees List <span class="d-none d-sm-inline-block">({{ totalEmployees }})</span></h5>
            </div>
            <div class="col">
                <div class="d-flex align-items-center justify-content-between justify-content-lg-end">
                    <button class="btn btn-falcon-default btn-sm me-2" type="button" @click.prevent="emit('update:toggle')">
                        <span :class="isGridViewVisible ? 'mdi mdi-view-grid' : 'mdi mdi-view-list'" data-fa-transform="shrink-3 down-1"></span>
                    </button>
                    <button class="btn btn-falcon-default btn-sm me-2" type="button">
                        <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                        <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Add Employee</span>
                    </button>
                    
                    <button class="btn btn-falcon-default btn-sm"
                        type="button"
                        data-bs-toggle="modal"
                        data-bs-target="#searchFilter"
                        aria-controls="searchFilter">
                        <span class="fas fa-search" data-fa-transform="shrink-3"></span>
                        <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">Search</span>
                    </button>
                    
                </div>
            </div>
        </div>
    </div> -->
</template>

<script setup>
import { ref } from 'vue';

const emit = defineEmits(['update:toggle']);

const props = defineProps({
    totalEmployees: {
        type: Number,
        required: true
    },
    isGridViewVisible: {
        type: Boolean,
        default: true
    }
});

</script>