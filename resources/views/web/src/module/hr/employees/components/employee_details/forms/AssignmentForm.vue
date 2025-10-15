<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Job Information</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="classification">Classification</label>
                <select class="form-select inline-bottom" id="classification" v-model="editEmployeeDetails.unit_id" @change="handleChangeRequest(editEmployeeDetails.unit_id, 'unit_id')">
                    <option selected value="">Select Classification</option>
                    <option v-for="(classification, index) in options.classification" :key="index" :value="classification.id">{{ classification.text }}</option>
                </select>
                <span v-if="error.unit_id" class="text-danger">{{ error.unit_id }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="position">Position</label>
                <select class="form-select inline-bottom" id="position" v-model="editEmployeeDetails.pos_id" @change="clearError('unit_id')">
                    <option selected value="">Select Position</option>
                    <option v-for="(position, index) in options.position" :key="index" :value="position.id">{{ position.text }}</option>
                </select>
                <span v-if="error.pos_id" class="text-danger">{{ error.pos_id }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="head">Head</label>
                <input class="form-control inline-bottom" v-model="editEmployeeDetails.head" id="head" type="text" placeholder="Enter Head" disabled />
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="employmentType">Employment Type</label>
                <select class="form-select inline-bottom" id="employmentType" v-model="editEmployeeDetails.emptype_id" @change="clearError('emptype_id')">
                    <option selected value="">Select Employment Type</option>
                    <option v-for="(type, index) in options.empstat" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.emptype_id" class="text-danger">{{ error.emptype_id }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="jobLevel">Job Level</label>
                <select class="form-select inline-bottom" id="jobLevel" v-model="editEmployeeDetails.idlvl" @change="clearError('idlvl')">
                    <option selected value="">Select Job Level</option>
                    <option v-for="(lvl, index) in options.joblvl" :key="index" :value="lvl.id">{{ lvl.text }}</option>
                </select>
                <span v-if="error.idlvl" class="text-danger">{{ error.idlvl }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="workShift">Work Shift</label>
                <select class="form-select inline-bottom" id="workShift" v-model="editEmployeeDetails.wshift_id" @change="clearError('wshift_id')">
                    <option selected value="">Select Work Shift</option>
                    <option v-for="(shift, index) in options.wshift" :key="index" :value="shift.id">{{ shift.text }}</option>
                </select>
                <span v-if="error.wshift_id" class="text-danger">{{ error.wshift_id }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="laborType">Labor Type</label>
                <select class="form-select inline-bottom" id="laborType" v-model="editEmployeeDetails.laborid" @change="clearError('laborid')">
                    <option selected value="">Select Labor Type</option>
                    <option v-for="(type, index) in options.labortypes" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.laborid" class="text-danger">{{ error.laborid }}</span>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="shiftType">Shift Type</label>
                <select class="form-select inline-bottom" id="shiftType" v-model="editEmployeeDetails.wshifttype_id" @change="clearError('wshifttype_id')">
                    <option selected value="">Select Shift Type</option>
                    <option v-for="(type, index) in options.shifttype" :key="index" :value="type.id">{{ type.text }}</option>
                </select>
                <span v-if="error.wshifttype_id" class="text-danger">{{ error.wshifttype_id }}</span>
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
                />
            </div>
            <div class="col-md-4 mb-3" v-if="editEmployeeDetails.status == 3">
                <label class="form-label" for="birthday">Separation Date</label>
                <v-date-picker style="width: 100% !important;"
                    v-model:value="editEmployeeDetails.separation_date"
                    format="YYYY-MM-DD"
                    valueType="format"
                    placeholder="Select From"
                    :inputClass="'form-control inline-bottom'"
                />
            </div>
        </div>
        <h4 class="fs-9 fw-bold mb-2">Company Location</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="company">Company</label>
                <select class="form-select inline-bottom" id="company" v-model="editEmployeeDetails.site" @change="handleChangeRequest(editEmployeeDetails.site, 'site')">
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
import { useApiRequest } from '@/src/module/hr/employees/script/useApiRequest.js';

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

const handleChangeRequest = (id, type) => {
    clearError(type);
    const params = {
        id: id,
    }
    if(type === 'unit_id'){
        apiRequest.changeRequest(params, 'getHead').then((res) => {
            editEmployeeDetails.value.head = res.head;
        });
    }
    if(type === 'site'){
        apiRequest.changeRequest(params, 'site').then((res) => {
            editEmployeeDetails.value.site_info = res;
        });
    }
};

function clearError(field) {
    if(error.value[field]){
        delete error.value[field]
    }
}

function validateForm() {
  const formData = editEmployeeDetails.value;
  const newErrors = {};
  if (!formData.unit_id) newErrors.unit_id = 'Classification is required';
  if (!formData.pos_id) newErrors.pos_id = 'Position is required';
  if (!formData.emptype_id) newErrors.emptype_id = 'Employment Type is required';
  if (!formData.idlvl) newErrors.idlvl = 'Job Level is required';
  if (!formData.wshift_id) newErrors.wshift_id = 'Work Shift is required';
  if (!formData.laborid) newErrors.laborid = 'Labor Type is required';
  if (!formData.hire_date) newErrors.hire_date = 'Hire Date is Required';
  if (!formData.wshifttype_id) newErrors.wshifttype_id = 'Shift Type is required';
  if (!formData.site) newErrors.site = 'Company is required';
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