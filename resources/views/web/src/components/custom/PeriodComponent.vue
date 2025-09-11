<template>
    <div class="mx-2">  
        <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2" type="button" 
            @click="getPeriod({ prev: 'prev', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })" 
            :disabled="!change_period_flag">
            <span class="fas fa-chevron-left"></span>
        </button>
        <v-date-picker
            style="width: 14rem;"
            class="me-2"
            v-model:value="data.selectedCutoffPeriod"
            type="date"
            range
            placeholder="Select date range"
            inputClass="form-control inline-bottom"
            @change="getPeriod({ period: data.selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]) })"
        ></v-date-picker>
        <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2" type="button" 
            @click="getPeriod({ next: 'next', idperiod: data.period.id, check_period_flag: data.period.check_period_flag })"
            :disabled="!change_period_flag">
            <span class="fas fa-chevron-right"></span>
        </button>
         <!-- Reload Button -->
        <button class="btn btn-falcon-default btn-sm ms-sm-1" v-if="reload" type="button" @click="change_period_flag = false; getPeriod({reload: 'reload'})">
            <span class="fas fa-redo"></span>
        </button>
    </div>
</template>

<script setup>
import { ref } from "vue";
const emit = defineEmits(["periodChanged"]);
const props = defineProps({
    data: { type: [Object, Array], default: () => ([]) },
    change_period_flag: { type: Boolean, default: false },
    reload: { type: Boolean, default: true },
});

const getPeriod = (params) => {
    
    emit("periodChanged", params);
}

</script>