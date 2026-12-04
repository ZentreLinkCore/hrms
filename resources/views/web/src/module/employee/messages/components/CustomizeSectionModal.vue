<template>
  <Modal :show="show" @close="handleClose" dialog-class="max-w-lg">
    <div class="p-6">
      <!-- Header -->
      <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-700/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 shadow-xs">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              {{ isEditing ? 'Edit Section' : 'Create Section' }}
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              {{ isEditing ? 'Update section name and assigned public channels' : 'Organize your public channels into custom grouped sections' }}
            </p>
          </div>
        </div>

        <button
          type="button"
          @click="handleClose"
          class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Form Body -->
      <div class="mt-4 space-y-4">
        <!-- Section Name Input -->
        <div>
          <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
            Section Name <span class="text-red-500">*</span>
          </label>
          <input
            v-model="name"
            type="text"
            maxlength="40"
            placeholder="e.g., Marketing, High Priority, Core Team"
            class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-all"
            @keydown.enter.prevent="handleSave"
          />
          <p v-if="nameError" class="text-[11px] text-red-500 mt-1 font-medium">
            {{ nameError }}
          </p>
        </div>

        <!-- Channel Selection Section -->
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
              Select Public Channels <span class="text-red-500">*</span>
              <span class="text-[11px] font-normal lowercase text-slate-400">
                ({{ selectedIds.length }} selected)
              </span>
            </label>
            <button
              v-if="filteredChannels.length > 0"
              type="button"
              @click="toggleSelectAll"
              class="text-xs font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer"
            >
              {{ selectedIds.length === filteredChannels.length ? 'Deselect All' : 'Select All' }}
            </button>
          </div>

          <!-- Channel Search filter -->
          <div v-if="filteredChannels.length > 5" class="relative mb-2">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </span>
            <input
              v-model="channelSearch"
              type="text"
              placeholder="Search available channels..."
              class="w-full pl-8.5 pr-3 py-1.5 bg-slate-100 dark:bg-slate-700/50 rounded-lg text-xs text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/30 border border-transparent"
            />
          </div>

          <!-- Channel List Box -->
          <div class="border border-slate-200 dark:border-slate-700 rounded-xl max-h-56 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/50 scrollbar bg-white dark:bg-slate-800/40">
            <div v-if="filteredChannels.length === 0" class="py-6 text-center text-slate-400 text-xs">
              No public channels found
            </div>

            <div
              v-for="ch in filteredChannels"
              :key="ch.id"
              @click="toggleSelect(ch.id)"
              class="px-3 py-2 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700/40 cursor-pointer transition-colors"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <!-- Channel Type Icon Squircle -->
                <div class="w-7 h-7 rounded-lg flex items-center justify-center text-white shrink-0 shadow-2xs bg-linear-to-br from-blue-500 to-blue-700">
                  <span class="font-bold text-xs">#</span>
                </div>

                <div class="min-w-0">
                  <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate">
                    {{ ch.name }}
                  </p>
                  <p class="text-[10px] text-slate-400 truncate">
                    Public Channel
                  </p>
                </div>
              </div>

              <!-- Custom Checkbox -->
              <div
                class="w-5 h-5 rounded-md border flex items-center justify-center transition-all shrink-0"
                :class="selectedIds.includes(Number(ch.id))
                  ? 'bg-teal-500 border-teal-500 text-white'
                  : 'border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-700'"
              >
                <svg v-if="selectedIds.includes(Number(ch.id))" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Buttons -->
      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between">
        <div>
          <!-- Delete button if editing -->
          <button
            v-if="isEditing"
            type="button"
            @click="handleDelete"
            class="px-3 py-2 text-xs font-bold text-red-600 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-950/40 rounded-xl transition-colors flex items-center gap-1.5 cursor-pointer"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            Delete Section
          </button>
        </div>

        <div class="flex items-center gap-2">
          <button
            type="button"
            @click="handleClose"
            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            @click="handleSave"
            :disabled="!canSave || isSubmitting"
            class="px-4 py-2 text-xs font-bold text-white bg-teal-500 hover:bg-teal-600 active:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer"
          >
            <svg v-if="isSubmitting" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            {{ isEditing ? 'Save Changes' : 'Create Section' }}
          </button>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import type { MessageConversation, CustomChannelSection } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    show: boolean;
    existingGroup?: CustomChannelSection | null;
    availableChannels?: MessageConversation[];
    existingSections?: CustomChannelSection[];
    preselectedChannelId?: number | null;
  }>(),
  {
    show: false,
    existingGroup: null,
    availableChannels: () => [],
    existingSections: () => [],
    preselectedChannelId: null,
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', group: CustomChannelSection): void;
  (e: 'delete', id: string, name?: string): void;
}>();

const name = ref('');
const selectedIds = ref<number[]>([]);
const channelSearch = ref('');
const isSubmitting = ref(false);

const isEditing = computed(() => Boolean(props.existingGroup && props.existingGroup.name));

const filteredChannels = computed(() => {
  const nonPrivate = props.availableChannels.filter(c => !c.isPrivate && !c.is_private);
  if (!channelSearch.value.trim()) return nonPrivate;
  const q = channelSearch.value.trim().toLowerCase();
  return nonPrivate.filter(c => c.name.toLowerCase().includes(q));
});

watch(
  () => [props.show, props.existingGroup, props.preselectedChannelId],
  ([show]) => {
    if (show) {
      if (props.existingGroup) {
        name.value = props.existingGroup.name || '';
        selectedIds.value = (props.existingGroup.conversationIds || []).map(Number);
      } else {
        name.value = '';
        selectedIds.value = props.preselectedChannelId ? [Number(props.preselectedChannelId)] : [];
      }
      channelSearch.value = '';
      isSubmitting.value = false;
    }
  },
  { immediate: true }
);

const nameError = computed(() => {
  const trimmed = name.value.trim();
  if (!trimmed) return null;

  const reserved = ['pinned', 'favorites', 'channels', 'private channels', 'direct message', 'announcement'];
  if (reserved.includes(trimmed.toLowerCase())) {
    return `"${trimmed}" is a reserved system section name.`;
  }

  const conflict = props.existingSections.find(
    s => s.id !== props.existingGroup?.id && s.name.trim().toLowerCase() === trimmed.toLowerCase()
  );
  if (conflict) {
    return `A section named "${trimmed}" already exists.`;
  }

  return null;
});

const canSave = computed(() => {
  return name.value.trim().length > 0 && selectedIds.value.length > 0 && !nameError.value;
});

const toggleSelect = (id: number) => {
  const numId = Number(id);
  if (selectedIds.value.includes(numId)) {
    selectedIds.value = selectedIds.value.filter(i => i !== numId);
  } else {
    selectedIds.value = [...selectedIds.value, numId];
  }
};

const toggleSelectAll = () => {
  if (selectedIds.value.length === filteredChannels.value.length) {
    selectedIds.value = [];
  } else {
    selectedIds.value = filteredChannels.value.map(c => Number(c.id));
  }
};

const handleClose = () => {
  emit('close');
};

const handleSave = async () => {
  if (!canSave.value || isSubmitting.value) return;

  const trimmed = name.value.trim();
  const groupToSave: CustomChannelSection = {
    id: props.existingGroup?.id || `cg-${Date.now()}`,
    name: trimmed,
    originalName: props.existingGroup?.name,
    original_name: props.existingGroup?.name,
    conversationIds: selectedIds.value.map(Number),
    conversation_ids: selectedIds.value.map(Number),
    icon: props.existingGroup?.icon || 'folder',
    sort_order: props.existingGroup?.sort_order ?? 0,
    isPrivate: Boolean(props.existingGroup?.isPrivate),
    created_at: props.existingGroup?.created_at || Date.now(),
  };

  isSubmitting.value = true;
  try {
    emit('save', groupToSave);
    handleClose();
  } finally {
    isSubmitting.value = false;
  }
};

const handleDelete = () => {
  if (!props.existingGroup) return;
  if (confirm(`Are you sure you want to delete the section "${props.existingGroup.name}"? Channels inside will remain in your workspace.`)) {
    emit('delete', props.existingGroup.id, props.existingGroup.name);
    handleClose();
  }
};
</script>
