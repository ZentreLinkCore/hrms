<template>
    <div class="flex-1 min-w-0">
        <div v-if="currentTab === 'general'" class="animate-in fade-in zoom-in-95 duration-500">
            <general :data="data" :fetchEmployeeDetails="fetchEmployeeDetails" />
        </div>
        <div v-if="currentTab === 'remuneration'" class="animate-in fade-in zoom-in-95 duration-500">
            <remuneration :data="data" :isLoading="isLoading" :fetchEmployeeDetails="fetchEmployeeDetails" />
        </div>
        <div v-if="currentTab === 'documents'" class="animate-in fade-in zoom-in-95 duration-500">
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
});

const currentTab = ref(route.query.tab || 'general');

watch(() => route.query.tab, (newTab) => {
    currentTab.value = newTab || 'general';
});

</script>