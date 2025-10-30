<style>
.mx-datepicker .form-control.inline-bottom {
  width: 100%;
  white-space: nowrap;
  text-overflow: ellipsis;
  height: 32px;
  line-height: 32px;
  padding-right: 1.5rem !important;
}
@media (max-width: 767px) {
  .mx-datepicker.mx-datepicker-range {
    width: 100% !important;
  }
}

</style>

<template>
    <div class="d-flex align-items-center">
        <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2" type="button" 
            @click="getPeriod({ prev: 'prev', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })" 
            :disabled="!change_period_flag">
            <span class="fas fa-chevron-left"></span>
        </button>

        <v-date-picker
            style="width: 14rem"
            class="me-2"
            v-model:value="data.selectedCutoffPeriod"
            type="date"
            range
            placeholder="Select date range"
            inputClass="form-control inline-bottom"
            :clearable="false"
            @change="getPeriod({ period: data.selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]) })"
        ></v-date-picker>

        <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button" 
            @click="getPeriod({ next: 'next', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
            :disabled="!change_period_flag">
            <span class="fas fa-chevron-right"></span>
        </button>

        <button class="btn btn-falcon-default btn-sm ms-2" v-if="reload" type="button" @click="emit('update:change_period_flag', false); getPeriod({reload: 'reload'})">
            <span class="fas fa-redo"></span>
        </button>
    </div>
</template>

<script setup>
const emit = defineEmits(["periodChanged", "update:change_period_flag"]);
const props = defineProps({
    data: { type: [Object, Array], default: () => ([]) },
    change_period_flag: { type: Boolean, default: false },
    reload: { type: Boolean, default: true },
});

const getPeriod = (params) => {
    
    emit("periodChanged", params);
}

</script>