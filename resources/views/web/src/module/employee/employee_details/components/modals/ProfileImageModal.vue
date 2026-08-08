<template>
  <Modal :show="show" dialog-class="max-w-md" @update:show="$emit('update:show', $event)">
    <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between">
      <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
        <i class="mdi mdi-camera-outline text-amber-500"></i>
        Profile Image Options
      </h3>
      <button @click="$emit('update:show', false)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800">
        <i class="mdi mdi-close text-xl"></i>
      </button>
    </div>

    <div class="p-6 text-center">
      <div class="relative w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden ring-4 ring-amber-500/20 shadow-md bg-slate-100 dark:bg-slate-700 cursor-pointer" @click="triggerFileInput">
        <img :src="profileImageSrc" alt="Profile Preview" class="w-full h-full object-cover" />
        <div class="absolute inset-0 bg-black/40 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center text-white">
          <i class="mdi mdi-camera text-2xl"></i>
        </div>
      </div>

      <input
        type="file"
        ref="fileInputRef"
        accept="image/png,image/jpeg,image/jpg,image/webp"
        class="hidden"
        @change="$emit('file-selected', $event)"
      />

      <p class="text-xs text-slate-500 dark:text-slate-400">
        Click the avatar image above to choose a new profile picture.
      </p>
      <p class="text-[11px] text-slate-400 mt-1">
        Allowed formats: PNG, JPG, JPEG, WEBP (Max 5MB)
      </p>

      <div v-if="imageError" class="mt-3 p-2 text-xs text-rose-600 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/60 rounded-xl">
        {{ imageError }}
      </div>
    </div>

    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50 dark:bg-slate-800/50">
      <button
        type="button"
        @click="$emit('remove-image')"
        :disabled="isSubmitting"
        class="px-3 py-2 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-xl transition-colors border border-rose-200 dark:border-rose-800/60 flex items-center gap-1.5"
      >
        <i class="mdi mdi-trash-can-outline text-sm"></i>
        <span>Remove</span>
      </button>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="$emit('update:show', false)"
          class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors"
        >
          Cancel
        </button>

        <button
          type="button"
          @click="$emit('save-image')"
          :disabled="!hasSelectedFile || isSubmitting"
          class="px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 disabled:opacity-50 rounded-xl transition-all shadow-xs flex items-center gap-1.5"
        >
          <i v-if="isSubmitting" class="mdi mdi-loading mdi-spin"></i>
          <span>Save Changes</span>
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import Modal from '@/src/components/Modal.vue';

defineProps<{
  show: boolean;
  profileImageSrc: string;
  imageError?: string;
  hasSelectedFile: boolean;
  isSubmitting?: boolean;
}>();

const emit = defineEmits<{
  (e: 'update:show', value: boolean): void;
  (e: 'file-selected', event: Event): void;
  (e: 'save-image'): void;
  (e: 'remove-image'): void;
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);

function triggerFileInput() {
  fileInputRef.value?.click();
}
</script>
