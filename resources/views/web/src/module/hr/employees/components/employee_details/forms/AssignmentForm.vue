<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Job Information</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="classification">Classification</label>
                <select class="form-select inline-bottom" id="classification" v-model="editEmployeeDetails.unit" @change="clearError('classification')">
                    <option selected value="">Select Classification</option>
                    <option v-for="(classification, index) in options.classification" :key="index" :value="classification.id">{{ classification.text }}</option>
                </select>
                <span v-if="error.classification" class="text-danger">{{ error.classification }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="position">Position</label>
                <select class="form-select inline-bottom" id="position" v-model="editEmployeeDetails.position" @change="clearError('position')">
                    <option selected value="">Select Position</option>
                    <option v-for="(position, index) in options.position" :key="index" :value="position.id">{{ position.text }}</option>
                </select>
                <span v-if="error.position" class="text-danger">{{ error.position }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="head">Head</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.head" @input="clearError('head')" id="head" type="text" placeholder="Enter Head" disabled />
                <span v-if="error.head" class="text-danger">{{ error.head }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employmentType">Employment Type</label>
                <select class="form-select inline-bottom" id="employmentType" v-model="editEmployeeDetails.emptype_id" @change="clearError('employmentType')">
                    <option selected value="">Select Employment Type</option>
                    <option v-for="(type, index) in options.empstat" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.employmentType" class="text-danger">{{ error.employmentType }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="jobLevel">Job Level</label>
                <select class="form-select inline-bottom" id="jobLevel" v-model="editEmployeeDetails.idlvl" @change="clearError('jobLevel')">
                    <option selected value="">Select Job Level</option>
                    <option v-for="(lvl, index) in options.joblvl" :key="index" :value="lvl.id">{{ lvl.text }}</option>
                </select>
                <span v-if="error.jobLevel" class="text-danger">{{ error.jobLevel }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="workShift">Work Shift</label>
                <select class="form-select inline-bottom" id="workShift" v-model="editEmployeeDetails.wshift_id" @change="clearError('workShift')">
                    <option selected value="">Select Work Shift</option>
                    <option v-for="(shift, index) in options.wshift" :key="index" :value="shift.id">{{ shift.text }}</option>
                </select>
                <span v-if="error.workShift" class="text-danger">{{ error.workShift }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="laborType">Labor Type</label>
                <select class="form-select inline-bottom" id="laborType" v-model="editEmployeeDetails.laborid" @change="clearError('laborType')">
                    <option selected value="">Select Labor Type</option>
                    <option v-for="(type, index) in options.labortypes" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.laborType" class="text-danger">{{ error.laborType }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="shiftType">Shift Type</label>
                <select class="form-select inline-bottom" id="shiftType" v-model="editEmployeeDetails.wshifttype_id" @change="clearError('shiftType')">
                    <option selected value="">Select Shift Type</option>
                    <option v-for="(type, index) in options.shifttype" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.shiftType" class="text-danger">{{ error.shiftType }}</span>
            </div>
            <div class="mb-3" :class="editEmployeeDetails.status == 3 ? 'col-md-4' : 'col-md-6'">
                <label class="form-label" for="birthday">Hire Date</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="editEmployeeDetails.hire_date"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="'form-control inline-bottom'"
                    @change="clearError('hire_date')"
                />
                <span v-if="error.hire_date" class="text-danger">{{ error.hire_date }}</span>
            </div>
            <div class="mb-3" :class="editEmployeeDetails.status == 3 ? 'col-md-4' : 'col-md-6'">
                <label class="form-label" for="birthday">Regularization Date</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="editEmployeeDetails.regular_date"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="'form-control inline-bottom'"
                    @change="clearError('regular_date')"
                />
                <span v-if="error.regular_date" class="text-danger">{{ error.regular_date }}</span>
            </div>
            <div class="col-md-4 mb-3" v-if="editEmployeeDetails.status == 3">
                <label class="form-label" for="birthday">Separation Date</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="editEmployeeDetails.separation_date"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="'form-control inline-bottom'"
                    @change="clearError('separation_date')"
                />
                <span v-if="error.separation_date" class="text-danger">{{ error.separation_date }}</span>
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Company Location</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="company">Company</label>
                <select class="form-select inline-bottom" id="company" v-model="editEmployeeDetails.site" @change="clearError('site')">
                    <option selected value="">Select Company</option>
                    <option v-for="(company, index) in options.site" :key="index" :value="company.id">{{ company.text }}</option>
                </select>
                <span v-if="error.site" class="text-danger">{{ error.site }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="head">Region</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.site_info.regDesc" id="region" type="text" placeholder="Region" disabled />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="province">Province</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.site_info.provDesc" id="province" type="text" placeholder="Province" disabled />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="city">City/Municipality</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.site_info.citymunDesc" id="city" type="text" placeholder="City/Municipality" disabled />
            </div>
        </div>
    </form>
</template>

<script setup>
import { ref, watch, onMounted } from 'vue';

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

watch(() => props.employeeDetails, (newVal) => {
    editEmployeeDetails.value = { ...newVal };
}, { immediate: true, deep: true });

watch(() => editEmployeeDetails.value, (newVal) => {
    emit('updateDetails', { ...newVal });
}, { deep: true });


</script>