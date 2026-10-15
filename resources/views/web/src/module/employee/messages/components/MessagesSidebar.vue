<template>
  <div
    class="bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 flex flex-col h-full overflow-hidden select-none"
  >
    <!-- Top Header: "Chats" + Action Icons -->
    <div class="px-4 pt-4 pb-2 flex items-center justify-between border-b border-slate-100 dark:border-slate-700/60 shrink-0">
      <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">
        Chats
      </h2>

      <div class="flex items-center gap-1.5">
        <!-- More options button -->
        <button
          type="button"
          title="More options"
          class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="2" />
            <circle cx="19" cy="12" r="2" />
            <circle cx="5" cy="12" r="2" />
          </svg>
        </button>

        <!-- New chat compose button -->
        <button
          type="button"
          @click="$emit('new-conversation')"
          title="New Message"
          class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Search input -->
    <div class="px-3.5 pt-3 pb-2 shrink-0">
      <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </span>
        <input
          :value="searchQuery"
          type="text"
          placeholder="Search Messenger..."
          class="w-full pl-9 pr-4 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 border border-transparent transition-all"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
        />
      </div>
    </div>

    <!-- Rounded Filter Pills (All, Unread, Channels, Direct Messages) -->
    <div class="px-3.5 pb-2.5 flex items-center gap-1.5 overflow-x-auto no-scrollbar shrink-0 border-b border-slate-100 dark:border-slate-700/60">
      <button
        v-for="pill in filterPills"
        :key="pill.id"
        type="button"
        @click="activeFilter = pill.id"
        class="px-3 py-1 text-xs font-semibold rounded-full transition-all shrink-0 cursor-pointer"
        :class="activeFilter === pill.id
          ? 'bg-teal-500 text-white font-bold shadow-xs'
          : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
      >
        {{ pill.label }}
        <span
          v-if="pill.badge && pill.badge > 0"
          class="ml-1 px-1.5 py-0.2 rounded-full text-[9px]"
          :class="activeFilter === pill.id ? 'bg-white/20 text-white' : 'bg-red-500 text-white'"
        >
          {{ pill.badge }}
        </span>
      </button>
    </div>

    <!-- Scrollable Conversations List -->
    <div class="flex-1 overflow-y-auto px-2 py-2 space-y-1 scrollbar">
      <div v-if="visibleConversations.length === 0" class="py-12 text-center text-slate-400 dark:text-slate-500">
        <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <p class="text-xs">No conversations found</p>
      </div>

      <button
        v-for="conv in visibleConversations"
        :key="conv.id"
        type="button"
        @click="$emit('select', conv)"
        class="w-full text-left p-2.5 rounded-xl transition-all flex items-center gap-3 cursor-pointer group"
        :class="activeConversation?.id === conv.id
          ? 'bg-teal-50/80 dark:bg-teal-900/25 border border-teal-200/80 dark:border-teal-800/60 shadow-xs'
          : 'hover:bg-slate-100/70 dark:hover:bg-slate-700/50 border border-transparent'"
      >
        <!-- Avatar -->
        <div class="relative shrink-0">
          <div
            v-if="conv.avatar"
            class="w-12 h-12 rounded-full overflow-hidden shadow-xs"
          >
            <img :src="conv.avatar" :alt="conv.name" class="w-full h-full object-cover" />
          </div>
          <div
            v-else
            class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-sm text-white shadow-xs"
            :class="conv.type === 'channel' ? 'bg-indigo-600' : getAvatarBgClass(conv.id)"
          >
            <span v-if="conv.type === 'channel'">#</span>
            <span v-else>{{ getInitials(conv.name) }}</span>
          </div>

          <!-- Green online status dot -->
          <span
            v-if="conv.online && conv.type !== 'channel'"
            class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full shadow-2xs"
          ></span>
        </div>

        <!-- Meta -->
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1 mb-1">
            <h4
              class="text-xs font-semibold truncate"
              :class="conv.unread ? 'text-slate-900 dark:text-white font-bold' : 'text-slate-800 dark:text-slate-200'"
            >
              {{ conv.name }}
            </h4>
            <span
              class="text-[10px] shrink-0 font-medium"
              :class="conv.unread ? 'text-teal-600 dark:text-teal-400 font-bold' : 'text-slate-400 dark:text-slate-500'"
            >
              {{ conv.time || '' }}
            </span>
          </div>

          <div class="flex items-center justify-between gap-2">
            <p
              class="text-[11px] truncate flex-1"
              :class="conv.unread ? 'text-slate-900 dark:text-white font-semibold' : 'text-slate-500 dark:text-slate-400'"
            >
              <span v-if="conv.lastMessageSent" class="text-slate-400 dark:text-slate-500">You: </span>
              {{ getPreview(conv) }}
            </p>

            <!-- Solid blue unread dot -->
            <span
              v-if="conv.unread || (conv.unreadCount && conv.unreadCount > 0)"
              class="w-2.5 h-2.5 bg-teal-500 rounded-full shrink-0 shadow-xs"
            ></span>
          </div>
        </div>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { formatLatestMessagePreview, getMessageInitials, getMessageAvatarColor } from '../utils/messages.utils';
import type { MessageConversation } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    searchQuery?: string;
    activeConversation?: MessageConversation | null;
    filteredConversations?: MessageConversation[];
    announcementsList?: MessageConversation[];
    channelsList?: MessageConversation[];
    dmsList?: MessageConversation[];
  }>(),
  {
    searchQuery: '',
    activeConversation: null,
    filteredConversations: () => [],
    announcementsList: () => [],
    channelsList: () => [],
    dmsList: () => [],
  }
);

defineEmits<{
  (e: 'update:searchQuery', query: string): void;
  (e: 'select', conv: MessageConversation): void;
  (e: 'new-conversation'): void;
}>();

const activeFilter = ref<'all' | 'unread' | 'channels' | 'dms'>('all');

const filterPills = computed(() => [
  { id: 'all' as const, label: 'All' },
  {
    id: 'unread' as const,
    label: 'Unread',
    badge: props.filteredConversations.filter(c => c.unread || (c.unreadCount && c.unreadCount > 0)).length,
  },
  {
    id: 'channels' as const,
    label: 'Channels',
    badge: props.channelsList.filter(c => c.unread).length,
  },
  {
    id: 'dms' as const,
    label: 'Direct Messages',
    badge: props.dmsList.filter(c => c.unread).length,
  },
]);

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

const getPreview = (conv: MessageConversation) => {
  return formatLatestMessagePreview(conv);
};

const visibleConversations = computed(() => {
  let list = props.filteredConversations;

  if (activeFilter.value === 'unread') {
    list = list.filter(c => c.unread || (c.unreadCount && c.unreadCount > 0));
  } else if (activeFilter.value === 'channels') {
    list = list.filter(c => c.type === 'channel' || c.type === 'announcement');
  } else if (activeFilter.value === 'dms') {
    list = list.filter(c => c.type === 'dm' || c.type === 'direct');
  }

  return list;
});
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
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
