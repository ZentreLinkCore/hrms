<style scoped>
</style>

<template>
  <modal v-model:show="showPrevEmployerModal" :dialogClass="'modal-lg modal-dialog-centered modal-dialog-scrollable'">
    <div class="modal-header">
        <div class="z-1 py-1">
            <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="text-white mb-0 me-2">
                <span class="fas fa-building me-2 fs-9"></span>Previous Employer
            </h5>
            </div>
            <p class="mb-0 fs-10 text-white opacity-75">Enter details about the employee's previous employer.</p>
        </div>
        <button type="button" class="btn-close" @click="showPrevEmployerModal = false"></button>
    </div>
    <div class="modal-body">
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employerName">Employer Name</label>
                <input class="form-control inline-bottom" v-model="props.data.employer" id="employerName" type="text" placeholder="Enter Employer Name" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="tinId">TIN ID</label>
                <InputMask class="form-control inline-bottom" v-model="props.data.tin" id="tinId"  mask="999-999-999" placeholder="123-456-789" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="registeredAddress">Registered Address</label>
                <input class="form-control inline-bottom" v-model="props.data.registered_address" id="registeredAddress" type="text" placeholder="Enter Registered Address" />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="zipCode">Zip Code</label>
                <input class="form-control inline-bottom" v-model="props.data.zip_code" id="zipCode" type="text" placeholder="Enter Zip Code" />
            </div>
        </div>
        <div class="table-responsive mt-3">
            <table class="table table-compressed">
                <thead class="table-bg-200">
                    <tr>
                        <th class="text-center align-middle text-800 border"> Gross<br>Income </th>
                        <th class="text-center align-middle text-800 border"> Taxable<br>Income </th>
                        <th class="text-center align-middle text-800 border"> Non-Taxable<br>Income </th>
                        <th class="text-center align-middle text-800 border"> Additional<br>Exclusion </th>
                        <th class="text-center align-middle text-800 border"> 13th Month<br>Pay </th>
                        <th class="text-center align-middle text-800 border"> De Minimis<br>Benefits </th>
                        <th class="text-center align-middle text-800 border"> Tax<br>Withheld </th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    <tr>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.gross"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.taxable"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.nontax"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.additional"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.month13th"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.deminimis"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                        <td class="text-center text-800 align-middle border-start border-end border-bottom">
                            <InputNumber
                                v-model="props.data.taxwithheld"
                                inputClass="form-control inline-bottom"
                                :minFractionDigits="2" 
                                :maxFractionDigits="5" fluid
                            />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-icon-text">
            {{ buttonText }}
        </button>
    </div>
  </modal>
</template>

<script setup>
import { ref, computed } from 'vue';

// components
import Modal from '@/src/components/Modal.vue';

const emit = defineEmits(['update:show', 'submit']);
const props = defineProps({
    showPrevEmployer: {
        type: Boolean,
        default: false
    },
    data: {
        type: Object,
        default: () => ({})
    },
    buttonText: {
        type: String,
        default: 'Submit'
    }
});

const error = ref({});

const showPrevEmployerModal = computed({
  get: () => props.data.showPrevEmployer,
  set: (value) => emit('update:show', value)
});

</script>