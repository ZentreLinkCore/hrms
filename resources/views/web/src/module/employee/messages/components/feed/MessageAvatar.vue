<template>
  <div
    class="shrink-0 rounded-full overflow-hidden flex items-center justify-center font-bold text-white select-none"
    :style="{
      width: `${size}px`,
      height: `${size}px`,
      fontSize: `${fontSize}px`,
      backgroundColor: showImage ? undefined : color,
    }"
    :title="title || name"
  >
    <img v-if="showImage" :src="src || undefined" :alt="name" class="w-full h-full object-cover" @error="failed = true" />
    <span v-else>{{ initials }}</span>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { getAvatarColorByName, getMessageInitials } from '../../utils/messages.utils';

// A person's avatar as the mobile app draws it: their picture, or white initials on a colour picked from their name.
const props = withDefaults(
  defineProps<{
    name?: string | null;
    src?: string | null;
    size?: number;
    title?: string;
  }>(),
  { name: '', src: null, size: 36, title: '' }
);

const failed = ref(false);
watch(() => props.src, () => (failed.value = false));

const showImage = computed(() => Boolean(props.src) && !failed.value);
const color = computed(() => getAvatarColorByName(props.name || ''));
const initials = computed(() => getMessageInitials(props.name || '?'));
const fontSize = computed(() => Math.max(10, Math.round(props.size * 0.38)));
</script>
