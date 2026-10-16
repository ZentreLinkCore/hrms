<template>
  <Modal :show="Boolean(message)" dialog-class="max-w-md" @close="$emit('close')">
    <div class="flex flex-col max-h-[80vh]">
      <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-slate-700">
        <h3 class="text-sm font-bold text-slate-800 dark:text-white">Forward Message</h3>
        <button
          type="button"
          aria-label="Close"
          class="p-1 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer"
          @click="$emit('close')"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- What is being forwarded -->
      <div class="mx-5 mt-3 px-3 py-2 rounded-xl border border-teal-500/20 bg-teal-500/[0.08] dark:bg-teal-400/[0.12]">
        <p class="text-[11px] font-semibold italic text-teal-600 dark:text-teal-400">Forwarded from {{ senderLabel }}</p>
        <p class="mt-0.5 text-xs text-slate-800 dark:text-slate-100 line-clamp-3 break-words">{{ previewText }}</p>
      </div>

      <div class="px-5 pt-3">
        <input
          v-model="search"
          type="text"
          placeholder="Search colleagues or channels..."
          class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-400 focus:outline-hidden focus:border-teal-500"
        />
      </div>

      <ul class="flex-1 overflow-y-auto px-3 py-2">
        <li v-if="targets.length === 0" class="px-3 py-6 text-center text-xs text-slate-500 dark:text-slate-400">
          No conversations found
        </li>
        <li v-for="target in targets" :key="target.id" class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/60">
          <MessageAvatar v-if="isDirect(target)" :name="target.name" :src="target.avatar" :size="34" />
          <span
            v-else
            class="w-[34px] h-[34px] shrink-0 rounded-[10px] flex items-center justify-center text-white font-bold text-sm bg-linear-to-br from-[#3B82F6] to-[#1D4ED8]"
          >#</span>
          <span class="min-w-0 flex-1">
            <span class="block text-[13px] font-semibold text-slate-800 dark:text-white truncate">{{ target.name }}</span>
            <span class="block text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ isDirect(target) ? 'Direct message' : 'Channel' }}</span>
          </span>
          <button
            type="button"
            :disabled="statusOf(target.id) !== 'idle'"
            class="shrink-0 min-w-[64px] px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer disabled:cursor-default"
            :class="
              statusOf(target.id) === 'sent'
                ? 'bg-emerald-50 text-[#047857] dark:bg-emerald-900/30 dark:text-emerald-300'
                : 'bg-teal-600 hover:bg-teal-700 text-white disabled:opacity-60'
            "
            @click="forwardTo(target)"
          >
            {{ statusOf(target.id) === 'sent' ? 'Sent' : statusOf(target.id) === 'sending' ? 'Sending...' : 'Send' }}
          </button>
        </li>
      </ul>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import Modal from '@/src/components/Modal.vue';
import MessageAvatar from './feed/MessageAvatar.vue';
import { isDirectType } from '../utils/search.utils';
import { stripForwardedPrefix } from '../utils/messages.utils';
import type { MessageConversation, MessageItem } from '../types/types.messages';

// "Forward Message" (mobile ForwardMessageModal): pick any conversation and send. The row for each target tells
// whether it is sent yet, so one message can go to several conversations.
const props = defineProps<{
  message: MessageItem | null;
  conversations: MessageConversation[];
  /** Sends the message to one conversation; true when it went out. */
  send: (conversationId: number) => Promise<boolean>;
}>();

defineEmits<{ (e: 'close'): void }>();

const search = ref('');
const status = ref<Partial<Record<number, 'sending' | 'sent'>>>({});

// A new message to forward starts clean
watch(
  () => props.message?.id,
  () => {
    search.value = '';
    status.value = {};
  }
);

const isDirect = (c: MessageConversation) => isDirectType(c.type);
const statusOf = (id: number) => status.value[id] ?? 'idle';

const senderLabel = computed(() => {
  const m = props.message;
  if (!m) return '';
  if (m.isSent) return 'You';
  const sender = m.sender as unknown;
  return (typeof sender === 'string' ? sender : (sender as { name?: string } | null)?.name) || 'Colleague';
});

const previewText = computed(() => stripForwardedPrefix(props.message?.text || '').trim());

// Archived conversations and announcement channels take no forwards
const targets = computed(() => {
  const needle = search.value.trim().toLowerCase();
  return props.conversations
    .filter((c) => !c.is_archived && !c.isArchived && c.type !== 'announcement')
    .filter((c) => !needle || String(c.name || '').toLowerCase().includes(needle));
});

const forwardTo = async (target: MessageConversation) => {
  if (statusOf(target.id) !== 'idle') return;
  status.value = { ...status.value, [target.id]: 'sending' };
  const ok = await props.send(target.id);
  const next = { ...status.value };
  if (ok) next[target.id] = 'sent';
  else delete next[target.id];
  status.value = next;
};
</script>
