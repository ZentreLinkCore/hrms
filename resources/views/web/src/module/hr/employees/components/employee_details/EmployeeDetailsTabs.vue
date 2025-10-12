<template>
    <div class="col-xl-9">
        <div class="form-group" v-if="currentTab === 'general'">
            <general :data="data" :fetchEmployeeDetails="fetchEmployeeDetails" />
        </div>
        <div class="form-group" v-if="currentTab === 'remuneration'">
            <remuneration :data="data" :isLoading="isLoading" :options="options" />
        </div>
        <div class="form-group" v-if="currentTab === 'documents'">
            <documents :data="data" :isLoading="isLoading" />
        </div>
    </div>
</template>

<script setup>  
import { ref, computed, watch } from 'vue';
import { useRoute } from 'vue-router';

// Employee Details Tabs Components
import General from './tabs/General.vue';
import Remuneration from './tabs/Remuneration.vue';
import Documents from './tabs/Documents.vue';

const route = useRoute();

const props = defineProps({
    data: {
        type: Object,
        required: true
    },
    fetchEmployeeDetails: {
        type: Function,
        required: true
    },
    isLoading: {
        type: Object,
        required: true
    },
    options: {
        type: Object,
        required: true
    }
});

const currentTab = ref(route.query.tab || 'general');

watch(() => route.query.tab, (newTab) => {
    currentTab.value = newTab || 'general';
});

</script>