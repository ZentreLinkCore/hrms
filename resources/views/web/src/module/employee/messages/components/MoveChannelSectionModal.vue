<template>
  <Modal :show="show" @close="$emit('close')" dialog-class="max-w-md">
    <div class="p-5">
      <!-- Header -->
      <div class="flex items-start justify-between pb-3 border-b border-slate-100 dark:border-slate-700/80">
        <div>
          <h3 class="text-sm font-bold text-slate-900 dark:text-white">
            Move Channel to Section
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" v-if="channel">
            Choose where to place <span class="font-semibold text-slate-700 dark:text-slate-200">#{{ channel.name }}</span>
          </p>
        </div>

        <button
          type="button"
          @click="$emit('close')"
          class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Private Channel Notice if channel is private -->
      <div v-if="isPrivate" class="mt-4 p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-center">
        <div class="w-8 h-8 rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 flex items-center justify-center mx-auto mb-2">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <p class="text-xs font-bold text-amber-800 dark:text-amber-300">
          Cannot Move Private Channel
        </p>
        <p class="text-[11px] text-amber-600 dark:text-amber-400 mt-1">
          Private channels cannot be added to custom sections. They stay exclusively in the Private Channels section for privacy and access control.
        </p>
      </div>

      <!-- Section Options List (Public channels only) -->
      <div v-else class="mt-4 space-y-1.5">
        <!-- 1. Default "Channels" section option -->
        <button
          type="button"
          @click="selectSection('default')"
          class="w-full text-left p-3 rounded-xl border flex items-center justify-between transition-all cursor-pointer"
          :class="currentSectionId === 'default'
            ? 'border-teal-500 bg-teal-50/50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-300'
            : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/40 text-slate-700 dark:text-slate-200'"
        >
          <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-blue-500 text-white flex items-center justify-center font-bold text-xs shadow-2xs">
              #
            </div>
            <div>
              <p class="text-xs font-bold">Channels</p>
              <p class="text-[10px] text-slate-400">Default section</p>
            </div>
          </div>
          <svg v-if="currentSectionId === 'default'" class="w-4 h-4 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
          </svg>
        </button>

        <!-- 2. Custom User Sections -->
        <button
          v-for="sec in customSections"
          :key="sec.id"
          type="button"
          @click="selectSection(sec.id)"
          class="w-full text-left p-3 rounded-xl border flex items-center justify-between transition-all cursor-pointer"
          :class="currentSectionId === sec.id
            ? 'border-teal-500 bg-teal-50/50 dark:bg-teal-900/20 text-teal-700 dark:text-teal-300'
            : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/40 text-slate-700 dark:text-slate-200'"
        >
          <div class="flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-teal-500/20 text-teal-600 dark:text-teal-400 flex items-center justify-center shadow-2xs">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
            </div>
            <div>
              <p class="text-xs font-bold">{{ sec.name }}</p>
              <p class="text-[10px] text-slate-400">{{ (sec.conversationIds || []).length }} channels</p>
            </div>
          </div>
          <svg v-if="currentSectionId === sec.id" class="w-4 h-4 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
          </svg>
        </button>
      </div>

      <!-- Create New Section with this channel button -->
      <div v-if="!isPrivate" class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/80">
        <button
          type="button"
          @click="$emit('create-new-section', channel)"
          class="w-full py-2.5 px-3 rounded-xl border border-dashed border-teal-500/50 text-teal-600 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/30 text-xs font-bold flex items-center justify-center gap-2 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Create New Section
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { MessageConversation, CustomChannelSection } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    show: boolean;
    channel?: MessageConversation | null;
    customSections?: CustomChannelSection[];
  }>(),
  {
    show: false,
    channel: null,
    customSections: () => [],
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'move', channelId: number, sectionId: string | 'default'): void;
  (e: 'create-new-section', channel: MessageConversation | null): void;
}>();

const isPrivate = computed(() => Boolean(props.channel?.isPrivate || props.channel?.is_private));

const currentSectionId = computed(() => {
  if (!props.channel || isPrivate.value) return 'default';
  const found = props.customSections.find(sec =>
    (sec.conversationIds || []).map(Number).includes(Number(props.channel?.id))
  );
  return found ? found.id : 'default';
});

const selectSection = (targetId: string | 'default') => {
  if (!props.channel || isPrivate.value) return;
  if (targetId === currentSectionId.value) {
    emit('close');
    return;
  }
  emit('move', props.channel.id, targetId);
  emit('close');
};
</script>
