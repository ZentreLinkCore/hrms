<style scoped></style>

<template>  
  <modal v-model:show="showFilterModal" :dialogClass="'modal-dialog-centered'">
    <div class="modal-content">
        <div class="modal-header">
          <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h5 class="text-white mb-0 me-2">
                <span class="fas fa-user-tag me-2 fs-9"></span>Timesheet Filters
              </h5>
              <button class="btn btn-primary btn-sm rounded-pill mt-0 mb-0" data-theme-control="reset"
                style="font-size:12px">
                <span class="fas fa-redo-alt me-1" data-fa-transform="shrink-3"></span>Reset
              </button>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Use filters to narrow down timesheet results.</p>
          </div>
          <button type="button" class="btn-close" @click="showFilterModal = false"></button>
        </div>
        <div class="modal-body">
          <div>
            <h6 class="fw-bold mb-2">Filters</h6>
            <!-- Filter 1: Department -->
            <div class="mb-3">
              <label for="department" class="form-label">Department</label>
              <select id="department" class="form-select">
                <option value="">All</option>
                <option value="hr">HR</option>
                <option value="finance">Finance</option>
                <option value="it">IT</option>
              </select>
            </div>

            <!-- Filter 2: Status -->
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select id="status" class="form-select">
                <option value="">All</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="terminated">Terminated</option>
              </select>
            </div>

            <!-- Filter 3: Employee Type -->
            <div>
              <label for="employeeType" class="form-label">Employee Type</label>
              <select id="employeeType" class="form-select">
                <option value="">All</option>
                <option value="fulltime">Full-time</option>
                <option value="parttime">Part-time</option>
                <option value="contract">Contract</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <!-- Apply Button -->
          <button class="btn btn-primary w-100">Apply Filters</button>
        </div>
      </div>
  </modal>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from "vue-router";
import Modal from '@/src/components/Modal.vue';

const emit = defineEmits(['update:show']);

const props = defineProps({
  showFilter: {
      type: Boolean,
      default: false
  },
  options: {
      type: Object,
      default: () => ({})
  },
  data: {
      type: Object,
      default: () => ({})
  },
});

const router = useRouter();
const route = useRoute();

const showFilterModal = computed({
  get: () => props.showFilter,
  set: (value) => emit('update:show', value)
});
</script>