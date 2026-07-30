<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Job Information</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="paygrp">Paygroup</label>
                <select class="form-select inline-bottom" id="paygrp" v-model="editEmployeeDetails.idpaygrp" @change="clearError('idpaygrp')">
                    <option selected value="">Select Paygroup</option>
                    <option v-for="(paygrp, index) in options.paygrp" :key="index" :value="paygrp.id">{{ paygrp.text }}</option>
                </select>
                <span v-if="error.idpaygrp" class="text-danger">{{ error.idpaygrp }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">With Service Charge</label>
                <div class="d-flex gap-4 align-items-start">
                    <div class="form-check">
                        <input class="form-check-input" v-model="editEmployeeDetails.sc_stat" id="active" type="radio" name="service_charge" value="1" />
                        <label class="form-check-label mb-0" for="active">Active</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" v-model="editEmployeeDetails.sc_stat" id="inactive" type="radio" name="service_charge" value="0" />
                        <label class="form-check-label mb-0" for="inactive">Inactive</label>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="cba">CBA</label>
                <select class="form-select inline-bottom" id="cba" v-model="editEmployeeDetails.cba">
                    <option selected value="">Select CBA</option>
                    <option value="Non Member">Non Member</option>
                    <option value="Member">Member</option>
                    <option value="Agency Paying">Agency Paying</option>
                    <option value="Confi">Confi</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="daysmonth">Days in a Month</label>
                <InputNumber 
                    inputClass="form-control inline-bottom"
                    v-model="editEmployeeDetails.daysmonth" 
                    :maxFractionDigits="5" 
                    fluid
                />
                <span v-if="error.daysmonth" class="text-danger">{{ error.daysmonth }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="payrelease">Release Through</label>
                <select class="form-select inline-bottom" id="payrelease" v-model="editEmployeeDetails.payrelease" @change="clearError('payrelease')">
                    <option selected value="">Select Pay Release</option>
                    <option value="Bank">Bank</option>
                    <option value="Cash">Cash</option>
                </select>
                <span v-if="error.payrelease" class="text-danger">{{ error.payrelease }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="basicPay">Basic Pay Policy</label>
                <select class="form-select inline-bottom" id="basicPay" v-model="editEmployeeDetails.basicpay">
                    <option :value="0">Fixed Semi-Monthly Basic Pay (attendance shown as deductions)</option>
                    <option :value="1">Prorated Basic Pay (attendance reflected in earnings)</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="absences">Absences</label>
                <select class="form-select inline-bottom" id="absences" v-model="editEmployeeDetails.idabsences">
                    <option selected value="">Select Absences</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="lates">Lates</label>
                <select class="form-select inline-bottom" id="lates" v-model="editEmployeeDetails.idlates">
                    <option selected value="">Select Lates</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="undertime">Undertime</label>
                <select class="form-select inline-bottom" id="undertime" v-model="editEmployeeDetails.idundertime">
                    <option selected value="">Select Undertime</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Manual Compensation</h4>
        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between gap-3">
                            <div class="flex-grow-1">
                                <label class="form-label" for="internalRevenue">Internal Revenue</label>
                                <select class="form-select inline-bottom" id="internalRevenue" v-model="editEmployeeDetails.internal_revenue">
                                    <option selected value="">Select Internal Revenue</option>
                                    <option value="Table-Based">Table-Based</option>
                                    <option value="Annualized">Annualized</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Period</label>
                                <div class="d-flex gap-3 mt-3">
                                    <div class="form-check">
                                        <input type="checkbox" v-model="editEmployeeDetails.internal_revenue_type_arr" class="form-check-input" id="check1HInternalRevenue" value="1">
                                        <label class="form-check-label" for="check1HInternalRevenue">1H</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" v-model="editEmployeeDetails.internal_revenue_type_arr" class="form-check-input" id="check2HInternalRevenue" value="2">
                                        <label class="form-check-label" for="check2HInternalRevenue">2H</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <label class="form-label" for="sss">SSS</label>
                        <select class="form-select inline-bottom" id="sss" v-model="editEmployeeDetails.sss_type_id">
                            <option selected value="">Select SSS</option>
                            <option v-for="(type, index) in options.govtypes" :key="index" :value="type.id">{{ type.text }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="sss">Period</label>
                        <div class="d-flex gap-3 mt-3">
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.sss_type_arr" class="form-check-input" id="check1HSSS" value="1">
                                <label class="form-check-label" for="check1HSSS">1H</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.sss_type_arr" class="form-check-input" id="check2HSSS" value="2">
                                <label class="form-check-label" for="check2HSSS">2H</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="sssAmount">SSS Amount</label>
                <InputNumber 
                    :disabled="editEmployeeDetails.sss_type_id !== 4"
                    inputClass="form-control inline-bottom"
                    v-model="editEmployeeDetails.sss_amount" 
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" 
                    fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <label class="form-label" for="pagibig">Pag-IBIG</label>
                        <select class="form-select inline-bottom" id="pagibig" v-model="editEmployeeDetails.ibig_type_id">
                            <option selected value="">Select Pag-IBIG</option>
                            <option v-for="(type, index) in options.govtypes" :key="index" :value="type.id">{{ type.text }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="sss">Period</label>
                        <div class="d-flex gap-3 mt-3">
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.ibig_type_arr" class="form-check-input" id="check1HPagIbig" value="1">
                                <label class="form-check-label" for="check1HPagIbig">1H</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.ibig_type_arr" class="form-check-input" id="check2HPagIbig" value="2">
                                <label class="form-check-label" for="check2HPagIbig">2H</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="pagibigAmount">Pag-IBIG Amount</label>
                <InputNumber 
                    :disabled="editEmployeeDetails.ibig_type_id !== 4"
                    inputClass="form-control inline-bottom"
                    v-model="editEmployeeDetails.ibig_amount" 
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" 
                    fluid
                />
            </div>
            <div class="col-md-6 mb-3">
                <div class="d-flex justify-content-between gap-3">
                    <div class="flex-grow-1">
                        <label class="form-label" for="philhealth">Philhealth</label>
                        <select class="form-select inline-bottom" id="philhealth" v-model="editEmployeeDetails.philhealth_type_id">
                            <option selected value="">Select Philhealth</option>
                            <option v-for="(type, index) in options.govtypes" :key="index" :value="type.id">{{ type.text }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="sss">Period</label>
                        <div class="d-flex gap-3 mt-3">
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.philhealth_type_arr" class="form-check-input" id="check1HPhilhealth" value="1">
                                <label class="form-check-label" for="check1HPhilhealth">1H</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" v-model="editEmployeeDetails.philhealth_type_arr" class="form-check-input" id="check2HPhilhealth" value="2">
                                <label class="form-check-label" for="check2HPhilhealth">2H</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="philhealthAmount">Philhealth Amount</label>
                <InputNumber 
                    :disabled="editEmployeeDetails.philhealth_type_id !== 4"
                    inputClass="form-control inline-bottom"
                    v-model="editEmployeeDetails.philhealth_amount" 
                    :minFractionDigits="2" 
                    :maxFractionDigits="5" 
                    fluid
                />
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, computed, watch, reactive } from 'vue';

const emit = defineEmits(['updateDetails']);

const props = defineProps({
    options: {
        type: Object,
        default: () => ({})
    },
    employeeDetails: {
        type: Object,
        default: () => ({})
    }
});

const editEmployeeDetails = ref({ ...props.employeeDetails });
const error = ref({});

function clearError(field) {
    if(error.value[field]){
        delete error.value[field]
    }
}

function validateForm() {
    const formData = editEmployeeDetails.value;
    const newErrors = {};
    if (!formData.idpaygrp) newErrors.idpaygrp = 'Paygroup is required';
    if (!formData.daysmonth) newErrors.daysmonth = 'Days in a Month is required';
    if (!formData.payrelease) newErrors.payrelease = 'Pay Release is required';
    error.value = newErrors;
    return Object.keys(newErrors).length === 0 ? true : newErrors;
}

defineExpose({ validateForm, error });

watch(() => props.employeeDetails, (newVal) => {
    editEmployeeDetails.value = { ...newVal };
}, { immediate: true, deep: true });

watch(() => editEmployeeDetails.value, (newVal) => {
    emit('updateDetails', { ...newVal });
}, { deep: true });

</script>