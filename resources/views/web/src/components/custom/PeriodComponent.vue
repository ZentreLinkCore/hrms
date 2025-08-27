<template>
    <div class="mx-2">  
        <button class="btn btn-falcon-default btn-sm ms-sm-1 me-2" type="button" 
            @click="getPeriod({ prev: 'prev', idperiod: data.period.id, period: data.selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]) })" 
            :disabled="change_period_flg">
            <span class="fas fa-chevron-left"></span>
        </button>
        <v-date-picker
            style="width: 15rem;"
            class="me-2"
            v-model:value="data.selectedCutoffPeriod"
            type="date"
            range
            placeholder="Select date range"
            inputClass="form-control inline-bottom"
            @change="getPeriod({ period: data.selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]) })"
        ></v-date-picker>
        <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button" 
            @click="getPeriod({ next: 'next', idperiod: data.period.id, period: data.selectedCutoffPeriod.map(date => date.toISOString().split('T')[0]) })"
            :disabled="change_period_flg">
            <span class="fas fa-chevron-right"></span>
        </button>
    </div>
    
    <!-- Reload Button -->
    <button class="btn btn-falcon-default btn-sm ms-sm-1" type="button" @click="change_period_flg = false; getPeriod(paramd = {})">
        <span class="fas fa-redo"></span>
    </button>
</template>

<script setup>
import { ref } from "vue";
const emit = defineEmits(["periodChanged"]);
const props = defineProps({
    data: { type: [Object, Array], default: () => ([]) },
});

const change_period_flg = ref(false);

const getPeriod = (params) => {
    
    console.log("getPeriod called with params:", params);
    
    if (params.period) {
        change_period_flg.value = true;
    }
    
    emit("periodChanged", params);
}

</script>