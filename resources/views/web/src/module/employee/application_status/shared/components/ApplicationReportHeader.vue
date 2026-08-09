<template>
  <HeaderBanner
    portal="employee"
    :title="title"
    :description="description"
    :iconClass="iconClass"
    :breadcrumbs="breadcrumbs"
  >
    <template #actions>
      <button
        @click="goBack"
        type="button"
        class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold text-white backdrop-blur-md hover:bg-white/20 transition-all cursor-pointer"
      >
        <i class="mdi mdi-arrow-left text-sm"></i>
        <span>Back to Hub</span>
      </button>
    </template>
  </HeaderBanner>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRouter } from 'vue-router';
import HeaderBanner from '@/src/components/HeaderBanner.vue';

const props = defineProps<{
  title: string;
  description: string;
  iconClass: string;
}>();

const router = useRouter();

const breadcrumbs = computed(() => [
  { label: 'EMPLOYEE PORTAL', link: '/employee/dashboard' },
  { label: 'Application Status', link: '/employee/application-status' },
  { label: props.title, active: true },
]);

function goBack() {
  router.push('/employee/application-status');
}
</script>
