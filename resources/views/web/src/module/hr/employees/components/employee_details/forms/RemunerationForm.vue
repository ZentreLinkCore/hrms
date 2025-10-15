<template>
    <form>
        <h4 class="fs-9 fw-bold mb-2">Job Information</h4>
        <div class="row mb-3">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="paygrp">Paygroup</label>
                <select class="form-select inline-bottom" id="paygrp" v-model="editEmployeeDetails.idpaygrp">
                    <option selected value="">Select Paygroup</option>
                    <option v-for="(paygrp, index) in options.paygrp" :key="index" :value="paygrp.id">{{ paygrp.text }}</option>
                </select>
                <span v-if="error.idpaygrp" class="text-danger">{{ error.idpaygrp }}</span>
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

watch(() => props.employeeDetails, (newVal) => {
    editEmployeeDetails.value = { ...newVal };
}, { immediate: true, deep: true });

watch(() => editEmployeeDetails.value, (newVal) => {
    emit('updateDetails', { ...newVal });
}, { deep: true });

</script>