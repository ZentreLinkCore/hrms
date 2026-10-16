<template>
  <div class="h-full flex flex-col bg-white dark:bg-slate-800 overflow-hidden select-none">
    <!-- Thread Header (replaces Conversation Details header when thread is active) -->
    <div
      v-if="activeThreadRoot"
      class="h-16 px-4 border-b border-slate-200/80 dark:border-slate-700/80 bg-slate-50/50 dark:bg-slate-800/50 flex items-center justify-between gap-2 shrink-0"
    >
      <div class="flex items-center gap-2.5 min-w-0">
        <!-- Back to the conversation details -->
        <button
          type="button"
          @click="$emit('close-thread')"
          title="Close thread"
          aria-label="Close thread"
          class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center bg-slate-100 dark:bg-slate-700/60 text-slate-700 dark:text-slate-200 cursor-pointer"
        >
          <svg class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <div class="min-w-0">
          <h4 class="text-[15px] font-bold leading-tight text-slate-800 dark:text-white">Thread</h4>
          <p v-if="threadSubtitle" class="mt-0.5 text-xs font-semibold text-teal-600 dark:text-teal-400 truncate">
            {{ threadSubtitle }}
          </p>
        </div>
      </div>

      <!-- X button: closes the entire right panel completely -->
      <button
        type="button"
        @click="$emit('close')"
        title="Close panel"
        class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer shrink-0"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Conversation Details Header (shown when viewing conversation details) -->
    <div
      v-else
      class="h-16 px-4 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/80 shrink-0"
    >
      <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
        Conversation Details
      </h3>
      <button
        type="button"
        @click="$emit('close')"
        title="Hide details"
        class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors cursor-pointer"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <!-- Active Thread Stream Mode (takes over right panel when a thread is open) -->
    <div v-if="activeThreadRoot" class="flex-1 flex flex-col min-h-0">
      <ThreadPanel
        :root-message="activeThreadRoot"
        :replies="threadReplies"
        :channel-name="conversation?.name"
        :is-loading="isThreadLoading"
        :load-error="threadLoadError"
        :current-user-id="currentUserId"
        :current-user-name="currentUserName"
        :conversation-id="conversation?.id"
        :conversation-type="conversation?.type"
        :actions="threadActions"
        :read-only-reason="readOnlyReason"
        :fetch-seen-by="fetchSeenBy"
        :hide-header="true"
        @close="$emit('close-thread')"
        @send-reply="(text, broadcast, mentions) => $emit('send-thread-reply', text, broadcast, mentions)"
        @edit-reply="(id, text, mentions) => $emit('edit-reply', id, text, mentions)"
        @toggle-reaction="(msgId, emoji) => $emit('toggle-reaction', msgId, emoji)"
        @delete-message="(msgId) => $emit('delete-message', msgId)"
        @pin="(msgId) => $emit('pin', msgId)"
        @retry="$emit('retry-thread')"
      />
    </div>

    <!-- Standard Details Accordion Mode -->
    <div v-else class="flex-1 overflow-y-auto scrollbar p-4 space-y-5">
      <!-- Profile Header -->
      <div class="flex flex-col items-center text-center">
        <div class="relative mb-2.5">
          <div
            v-if="conversation?.avatar"
            class="w-18 h-18 rounded-full overflow-hidden shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
          >
            <img :src="conversation.avatar" :alt="conversation?.name" class="w-full h-full object-cover" />
          </div>
          <div
            v-else
            class="w-18 h-18 rounded-full flex items-center justify-center font-bold text-xl text-white shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
            :class="conversation?.type === 'channel' ? 'bg-indigo-600' : getAvatarBgClass(conversation?.id)"
          >
            <span v-if="conversation?.type === 'channel'">#</span>
            <span v-else>{{ getInitials(conversation?.name) }}</span>
          </div>

          <!-- Large online indicator dot -->
          <span
            v-if="conversation?.online && conversation?.type !== 'channel'"
            class="absolute bottom-0.5 right-0.5 w-4 h-4 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full shadow-xs"
          ></span>
        </div>

        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white leading-tight">
          {{ conversation?.name }}
        </h3>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
          {{ conversation?.job_title || conversation?.role || (conversation?.type === 'channel' ? 'Workplace Channel' : 'Employee') }}
        </p>
        <span
          class="mt-1 text-[10px] font-medium px-2 py-0.5 rounded-full"
          :class="conversation?.online ? 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-500'"
        >
          {{ conversation?.online ? 'Active now' : 'Offline' }}
        </span>
      </div>

      <!-- Quick Action Buttons -->
      <div class="flex items-center justify-center gap-4 py-2 border-y border-slate-100 dark:border-slate-700/60">
        <button
          type="button"
          @click="$emit('view-profile', conversation?.id)"
          class="flex flex-col items-center gap-1 group cursor-pointer"
        >
          <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-700/80 group-hover:bg-teal-50 dark:group-hover:bg-teal-900/30 text-slate-600 dark:text-slate-300 group-hover:text-teal-600 dark:group-hover:text-teal-400 flex items-center justify-center transition-colors shadow-2xs">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <span class="text-[10px] font-medium text-slate-600 dark:text-slate-400">Profile</span>
        </button>

        <button
          type="button"
          @click="isMuted = !isMuted"
          class="flex flex-col items-center gap-1 group cursor-pointer"
        >
          <div
            class="w-9 h-9 rounded-full flex items-center justify-center transition-colors shadow-2xs"
            :class="isMuted ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-600' : 'bg-slate-100 dark:bg-slate-700/80 group-hover:bg-slate-200 dark:group-hover:bg-slate-700 text-slate-600 dark:text-slate-300'"
          >
            <svg v-if="isMuted" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
            </svg>
            <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
          </div>
          <span class="text-[10px] font-medium text-slate-600 dark:text-slate-400">
            {{ isMuted ? 'Muted' : 'Mute' }}
          </span>
        </button>

        <button
          type="button"
          @click="$emit('focus-search')"
          class="flex flex-col items-center gap-1 group cursor-pointer"
        >
          <div class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-700/80 group-hover:bg-slate-200 dark:group-hover:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center transition-colors shadow-2xs">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
          <span class="text-[10px] font-medium text-slate-600 dark:text-slate-400">Search</span>
        </button>
      </div>

      <!-- Collapsible Accordions -->
      <div class="space-y-2">
        <!-- 1. Chat Info Accordion -->
        <div class="border border-slate-200/80 dark:border-slate-700/80 rounded-xl overflow-hidden bg-slate-50/50 dark:bg-slate-800/50">
          <button
            type="button"
            @click="accordions.chatInfo = !accordions.chatInfo"
            class="w-full px-3.5 py-2.5 flex items-center justify-between text-left text-xs font-bold text-slate-800 dark:text-slate-200 hover:bg-slate-100/60 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
          >
            <span>Chat Info</span>
            <svg class="w-3.5 h-3.5 transform transition-transform" :class="{ 'rotate-180': accordions.chatInfo }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div v-if="accordions.chatInfo" class="px-3.5 pb-3 pt-1 text-xs text-slate-600 dark:text-slate-400 space-y-2 border-t border-slate-100 dark:border-slate-700/40">
            <div>
              <span class="text-[10px] font-bold uppercase text-slate-400">Type</span>
              <p class="font-medium text-slate-800 dark:text-slate-200 capitalize">{{ conversation?.type || 'Direct' }}</p>
            </div>
            <div>
              <span class="text-[10px] font-bold uppercase text-slate-400">Department</span>
              <p class="font-medium text-slate-800 dark:text-slate-200">{{ conversation?.department || 'Operations' }}</p>
            </div>
          </div>
        </div>

        <!-- 2. Linked HR Tickets Accordion -->
        <div v-if="activeLinkedTicket" class="border border-slate-200/80 dark:border-slate-700/80 rounded-xl overflow-hidden bg-slate-50/50 dark:bg-slate-800/50">
          <button
            type="button"
            @click="accordions.tickets = !accordions.tickets"
            class="w-full px-3.5 py-2.5 flex items-center justify-between text-left text-xs font-bold text-slate-800 dark:text-slate-200 hover:bg-slate-100/60 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
          >
            <span class="flex items-center gap-1.5">
              <span>Linked HR Ticket</span>
              <span class="w-2 h-2 rounded-full bg-teal-500"></span>
            </span>
            <svg class="w-3.5 h-3.5 transform transition-transform" :class="{ 'rotate-180': accordions.tickets }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div v-if="accordions.tickets" class="p-3 border-t border-slate-100 dark:border-slate-700/40 space-y-2.5">
            <div class="p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200/60 dark:border-slate-700">
              <div class="flex items-center justify-between text-[10px] mb-1">
                <span class="font-bold uppercase text-teal-600 dark:text-teal-400">
                  {{ activeLinkedTicket.type?.toUpperCase() }}
                </span>
                <span class="text-slate-400 font-semibold">{{ activeLinkedTicket.id }}</span>
              </div>
              <h5 class="text-xs font-bold text-slate-800 dark:text-white leading-snug">
                {{ activeLinkedTicket.title }}
              </h5>
              <div class="mt-2 flex items-center gap-1.5 text-[10px]">
                <span class="text-slate-400">Status:</span>
                <span class="font-bold uppercase text-emerald-600 dark:text-emerald-400">
                  {{ activeLinkedTicket.status || 'Under Review' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- 3. Media & Files Accordion -->
        <div class="border border-slate-200/80 dark:border-slate-700/80 rounded-xl overflow-hidden bg-slate-50/50 dark:bg-slate-800/50">
          <button
            type="button"
            @click="accordions.media = !accordions.media"
            class="w-full px-3.5 py-2.5 flex items-center justify-between text-left text-xs font-bold text-slate-800 dark:text-slate-200 hover:bg-slate-100/60 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
          >
            <span>Media & Files</span>
            <svg class="w-3.5 h-3.5 transform transition-transform" :class="{ 'rotate-180': accordions.media }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div v-if="accordions.media" class="p-3 border-t border-slate-100 dark:border-slate-700/40 space-y-3">
            <div v-if="sharedAttachments.length === 0" class="py-4 text-center text-slate-400 text-xs">
              No media shared in this chat
            </div>
            <div v-else class="grid grid-cols-3 gap-2">
              <div
                v-for="att in sharedAttachments.slice(0, 6)"
                :key="att.id || att.name"
                class="aspect-square rounded-lg bg-slate-100 dark:bg-slate-700 overflow-hidden flex items-center justify-center border border-slate-200/60 dark:border-slate-600"
              >
                <img v-if="isImage(att)" :src="att.url || att.path" :alt="att.name" class="w-full h-full object-cover" />
                <span v-else class="text-[9px] font-bold text-slate-500 uppercase px-1 text-center truncate">
                  {{ att.name?.split('.').pop() || 'FILE' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Privacy & Settings Accordion -->
        <div class="border border-slate-200/80 dark:border-slate-700/80 rounded-xl overflow-hidden bg-slate-50/50 dark:bg-slate-800/50">
          <button
            type="button"
            @click="accordions.privacy = !accordions.privacy"
            class="w-full px-3.5 py-2.5 flex items-center justify-between text-left text-xs font-bold text-slate-800 dark:text-slate-200 hover:bg-slate-100/60 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
          >
            <span>Privacy & Support</span>
            <svg class="w-3.5 h-3.5 transform transition-transform" :class="{ 'rotate-180': accordions.privacy }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div v-if="accordions.privacy" class="p-3 border-t border-slate-100 dark:border-slate-700/40 space-y-2">
            <button
              type="button"
              class="w-full text-left px-2.5 py-1.5 text-xs text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-colors"
            >
              Notifications settings
            </button>
            <button
              type="button"
              class="w-full text-left px-2.5 py-1.5 text-xs text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-lg transition-colors"
            >
              Report conversation
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import ThreadPanel from '../thread/ThreadPanel.vue';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import type { MessageAction, MessageConversation, MessageItem, SeenByEntry } from '../../types/types.messages';

const props = withDefaults(
  defineProps<{
    conversation: MessageConversation | null;
    activeLinkedTicket?: any | null;
    messages?: MessageItem[];
    activeThreadRoot?: MessageItem | null;
    threadReplies?: MessageItem[];
    isThreadLoading?: boolean;
    threadLoadError?: boolean;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    threadActions?: MessageAction[];
    readOnlyReason?: 'archived' | 'announcement' | null;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
  }>(),
  {
    activeLinkedTicket: null,
    messages: () => [],
    activeThreadRoot: null,
    threadReplies: () => [],
    isThreadLoading: false,
    threadLoadError: false,
    currentUserId: null,
    currentUserName: '',
    threadActions: () => ['react', 'copy'] as MessageAction[],
    readOnlyReason: null,
    fetchSeenBy: null,
  }
);

// "#channel" for a channel, its name otherwise (the line under "Thread")
const threadSubtitle = computed(() => {
  const conv = props.conversation;
  if (!conv) return '';
  if (conv.type === 'channel' || conv.type === 'announcement') return `#${conv.name || 'general'}`;
  return conv.name || 'Direct message';
});

defineEmits<{
  (e: 'close'): void;
  (e: 'view-profile', id?: number): void;
  (e: 'focus-search'): void;
  (e: 'close-thread'): void;
  (e: 'send-thread-reply', text: string, isBroadcast: boolean, mentions: any[]): void;
  (e: 'edit-reply', msgId: number, text: string, mentions: any[]): void;
  (e: 'toggle-reaction', msgId: number, emoji: string): void;
  (e: 'delete-message', msgId: number): void;
  (e: 'pin', msgId: number): void;
  (e: 'retry-thread'): void;
}>();

const isMuted = ref(false);

const accordions = ref({
  chatInfo: true,
  tickets: true,
  media: true,
  privacy: false,
});

const getInitials = (name?: string) => getMessageInitials(name || '?');

const getAvatarBgClass = (id?: number | string) => {
  const color = getMessageAvatarColor(id || 0);
  const map: Record<string, string> = {
    purple: 'bg-purple-600',
    blue: 'bg-blue-600',
    green: 'bg-emerald-600',
    orange: 'bg-amber-600',
    teal: 'bg-teal-600',
    pink: 'bg-pink-600',
    indigo: 'bg-indigo-600',
  };
  return map[color] || 'bg-slate-600';
};

const sharedAttachments = computed(() => {
  const list: any[] = [];
  props.messages.forEach(m => {
    if (Array.isArray(m.attachments)) {
      list.push(...m.attachments);
    }
  });
  return list;
});

const isImage = (att: any) => {
  const t = String(att?.type || '').toLowerCase();
  return t.includes('image') || t.includes('photo') || ['jpg', 'jpeg', 'png', 'webp', 'gif'].some(ext => t.includes(ext));
};
</script>

<style scoped>
.scrollbar {
  scrollbar-width: thin;
  scrollbar-color: rgba(20, 184, 166, 0.2) transparent;
}
.scrollbar::-webkit-scrollbar {
  width: 4px;
}
.scrollbar::-webkit-scrollbar-thumb {
  background: rgba(20, 184, 166, 0.2);
  border-radius: 10px;
}
</style>
