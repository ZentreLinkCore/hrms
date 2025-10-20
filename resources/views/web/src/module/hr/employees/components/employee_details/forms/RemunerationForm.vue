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
                <label class="form-label" for="payrelease">Release Through</label>
                <select class="form-select inline-bottom" id="payrelease" v-model="editEmployeeDetails.payrelease" @change="clearError('payrelease')">
                    <option selected value="">Select Pay Release</option>
                    <option value="Non Member">Bank</option>
                    <option value="Member">Cash</option>
                </select>
                <span v-if="error.payrelease" class="text-danger">{{ error.payrelease }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="basicPay">Basic Pay</label>
                <select class="form-select inline-bottom" id="basicPay" v-model="editEmployeeDetails.idbasicpay">
                    <option selected value="">Select Basic Pay</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="absences">Absences</label>
                <select class="form-select inline-bottom" id="absences" v-model="editEmployeeDetails.idabsences">
                    <option selected value="">Select Absences</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="lates">Lates</label>
                <select class="form-select inline-bottom" id="lates" v-model="editEmployeeDetails.idlates">
                    <option selected value="">Select Lates</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="undertime">Undertime</label>
                <select class="form-select inline-bottom" id="undertime" v-model="editEmployeeDetails.idundertime">
                    <option selected value="">Select Undertime</option>
                    <option v-for="(paytype, index) in options.paytypes" :key="index" :value="paytype.id">{{ paytype.text }}</option>
                </select>
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Manual Compensation</h4>
        <div class="row mb-3">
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
            <div class="col-md-6 mb-3">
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
            <div class="col-md-6 mb-3">
                <label class="form-label">With Previous Employer</label>
                <div class="d-flex gap-4 align-items-start">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" v-model="editEmployeeDetails.prev_employer" :true-value="1" :false-value="0" @change="showPrevEmployer('prevEmployer')"/>
                        <label class="form-check-label mb-0" for="yes">Yes</label>
                    </div>
                    <a type="button" class="badge bg-success text-decoration-none" v-if="editEmployeeDetails.prev_employer === 1">
                        <span class="badge bg-success cursor-pointer" @click="showPrevEmployer('updatePrevEmployer')">{{ updatePrevEmployerText }}</span>
                    </a>
                </div>
            </div>
        </div>

        <div v-if="prevEmployer">
            <h4 class="fs-9 fw-bold mb-2">Previous Employer Info</h4>
            <div class="row mb-3">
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
                                    v-model="prev.gross"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.taxable"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.nontax"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.additional"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.month13th"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.deminimis"
                                    inputClass="form-control inline-bottom"
                                    :minFractionDigits="2" 
                                    :maxFractionDigits="5" fluid
                                />
                            </td>
                            <td class="text-center text-800 align-middle border-start border-end border-bottom">
                                <InputNumber
                                    v-model="prev.taxwithheld"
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
    </form>
</template>

<script setup>
import { ref, computed, watch, reactive } from 'vue';
import { useApiRequest } from '../../../script/useApiRequest';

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

const apiRequest = useApiRequest();

const editEmployeeDetails = ref({ ...props.employeeDetails });
const error = ref({});
const prevEmployer = ref(false);
const updatePrevEmployerText = ref('Show Previous Employer');
const prev = ref({
    gross: 0.00,
    taxable: 0.00,
    nontax: 0.00,
    additional: 0.00,
    month13th: 0.00,
    deminimis: 0.00,
    taxwithheld: 0.00,
});

function clearError(field) {
    if(error.value[field]){
        delete error.value[field]
    }
}

function validateForm() {
    const formData = editEmployeeDetails.value;
    const newErrors = {};
    if (!formData.idpaygrp) newErrors.idpaygrp = 'Paygroup is required';
    if (!formData.payrelease) newErrors.payrelease = 'Pay Release is required';
    error.value = newErrors;
    return Object.keys(newErrors).length === 0 ? true : newErrors;
}

defineExpose({ validateForm, error });

function showPrevEmployer(type) {
    prevEmployer.value = !prevEmployer.value;
    editEmployeeDetails.value.prev_employer = prevEmployer.value ? 1 : 0;
    if (type === 'prevEmployer') {
        prev.value = {
            gross: 0.00,
            taxable: 0.00,
            nontax: 0.00,
            additional: 0.00,
            month13th: 0.00,
            deminimis: 0.00,
            taxwithheld: 0.00,
        };
    }
    if (type === 'updatePrevEmployer') {
        updatePrevEmployerText.value = (prevEmployer.value ? 'Show' : 'Hide') + ' Previous Employer';

        if (!prevEmployer.value) {
            return;
        }

        apiRequest.showPrevEmployer({ idacct: editEmployeeDetails.value.id }).then((res) => {
             prev.value = {
                employer: res.prev_employername,
                tin: res.prev_tin,
                registered_address: res.prev_regaddr,
                zip_code: res.prev_code,
                gross: res.prev_gross_amount,
                taxable: res.prev_taxincome,
                nontax: res.prev_nontaxincome,
                additional: res.prev_additional_exclusion,
                month13th: res.prev_13th_month_pay,
                deminimis: res.prev_deminimis,
                taxwithheld: res.prev_wtax,
            };
        });
    }
}

watch(() => props.employeeDetails, (newVal) => {
    editEmployeeDetails.value = { ...newVal };
}, { immediate: true, deep: true });

watch(() => editEmployeeDetails.value, (newVal) => {
    emit('updateDetails', { ...newVal });
}, { deep: true });

</script>