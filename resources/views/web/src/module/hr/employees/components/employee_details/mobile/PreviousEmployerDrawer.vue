<template>
  <drawer v-model:show="showPrevEmployerModalDrawer" :dialogClass="'modal-dialog-centered'">
    <template #header>
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <h5 class="text-white mb-0 me-2">
                    <span class="fas fa-building me-2 fs-9"></span>Previous Employer
                </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75 pb-3">Enter details about the employee's previous employer.</p>
        </div>
    </template>
    <template #body>
      <div class="form-group p-3">
        <div class="row">
            <h4 class="fs-9 fw-bold mb-2">Employer Information</h4>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Employer Name</label>
                <input class="form-control inline-bottom" v-model="prev.employer" id="employerName" type="text" placeholder="Enter Employer Name" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="tinId">TIN ID</label>
                <InputMask class="form-control inline-bottom" v-model="prev.tin" id="tinId"  mask="999-999-999" placeholder="123-456-789" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="registeredAddress">Registered Address</label>
                <input class="form-control inline-bottom" v-model="prev.registered_address" id="registeredAddress" type="text" placeholder="Enter Registered Address" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="zipCode">Zip Code</label>
                <input class="form-control inline-bottom" v-model="prev.zip_code" id="zipCode" type="text" placeholder="Enter Zip Code" />
            </div>
            <h4 class="fs-9 fw-bold mb-2">Payment/Tax Withheld</h4>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Gross Income</label>
                <InputNumber
                    v-model="prev.gross"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Taxable Income</label>
                <InputNumber
                    v-model="prev.taxable"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Non-Taxable Income</label>
                <InputNumber
                    v-model="prev.nontax"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Additional Exclusion</label>
                <InputNumber
                    v-model="prev.additional"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">13th Month Pay</label>
                <InputNumber
                    v-model="prev.month13th"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">De Minimis Benefits</label>
                <InputNumber
                    v-model="prev.deminimis"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
            <div class="col-md-6">
                <label class="form-label" for="employerName">Tax Withheld</label>
                <InputNumber
                    v-model="prev.taxwithheld"
                    inputClass="form-control inline-bottom"
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" fluid
                />
            </div>
        </div>
      </div>
    </template>
    <template #footer>
        <div class="d-grid p-3">
            <button class="btn btn-primary" type="button" @click.prevent="handleSubmitPreviousEmployer(prev)">{{ buttonText }}</button>
        </div>
    </template>
  </drawer>
</template>
  
<script setup>
import { ref, computed } from 'vue';
import { useEmployeesApi } from '../../../api/employees.api';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from "vue-toastification";

import Drawer from '@/src/components/Drawer.vue'

const emit = defineEmits(['update:show', 'details-updated']);

const props = defineProps({
    showPrevEmployer: {
        type: Boolean,
        default: false
    },
    prev: {
        type: Object,
        default: () => ({})
    },
    buttonText: {
        type: String,
        default: 'Submit'
    }
});

const apiRequest = useEmployeesApi();
const route = useRoute();
const router = useRouter();
const toast = useToast();
  
const showPrevEmployerModalDrawer = computed({
  get: () => props.prev.showPrevEmployer,
  set: (value) => emit('update:show', value)
});

const handleSubmitPreviousEmployer = (prev) => {
    apiRequest.updateEmployeeDetails(prev).then((res) => {
        showPrevEmployerModalDrawer.value = false;
        toast.success(res.message, { timeout: 3000 });
    }).catch((error) => {
        Swal.fire({
            icon: 'error',
            title: error.original.response.data.error || 'Error',
            text: error.message,
            confirmButtonText: error.original.response.data.button || 'OK',
        }).then((result) => {
            if (result.isConfirmed) {
                if (error.original.response.data.button_action === 'upload_bir_2316') {
                    router.push({
                        name: 'hr_employee_details',
                        query: {
                            ...route.query,
                            tab: 'documents'
                        }
                    });
                }
            }
        });
    });
};

</script>
