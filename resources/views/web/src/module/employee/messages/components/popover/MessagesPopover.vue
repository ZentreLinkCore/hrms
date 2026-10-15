<template>
  <div
    class="w-80 sm:w-96 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-700/80 overflow-hidden ring-1 ring-black/5 flex flex-col z-50 text-slate-900 dark:text-slate-100 transition-all select-none"
  >
    <!-- Header -->
    <div class="px-4 pt-3.5 pb-2.5 flex items-center justify-between border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-800/50">
      <div class="flex items-center gap-2">
        <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">
          Messages
        </h3>
        <span
          v-if="unreadCount > 0"
          class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-red-500 text-white shadow-xs"
        >
          {{ unreadCount }}
        </span>
      </div>

      <div class="flex items-center gap-1">
        <button
          type="button"
          @click="goToFullView"
          title="See all in Full View"
          class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
          </svg>
        </button>
        <button
          type="button"
          @click="$emit('close')"
          title="Close"
          class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-lg transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Search Input -->
    <div class="px-3 pt-2.5 pb-1.5">
      <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </span>
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search Messenger..."
          class="w-full pl-9 pr-8 py-1.5 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 border border-transparent transition-all"
        />
        <button
          v-if="searchQuery"
          type="button"
          @click="searchQuery = ''"
          class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Active Colleagues Presence Rail -->
    <div v-if="onlineColleagues.length > 0 && !searchQuery" class="px-3 py-2 border-b border-slate-100 dark:border-slate-700/40">
      <div class="flex items-center gap-3 overflow-x-auto no-scrollbar py-0.5">
        <button
          v-for="colleague in onlineColleagues"
          :key="colleague.id"
          type="button"
          @click="openColleagueChat(colleague)"
          class="flex flex-col items-center gap-1 group cursor-pointer shrink-0"
        >
          <div class="relative">
            <div
              v-if="colleague.avatar"
              class="w-10 h-10 rounded-full overflow-hidden ring-2 ring-transparent group-hover:ring-teal-400 transition-all"
            >
              <img :src="colleague.avatar" :alt="colleague.name" class="w-full h-full object-cover" />
            </div>
            <div
              v-else
              class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs text-white shadow-xs group-hover:scale-105 transition-transform"
              :class="getAvatarBgClass(colleague.id)"
            >
              {{ getInitials(colleague.name) }}
            </div>
            <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full"></span>
          </div>
          <span class="text-[10px] font-medium text-slate-600 dark:text-slate-400 max-w-[50px] truncate text-center">
            {{ colleague.name?.split(' ')[0] || colleague.name }}
          </span>
        </button>
      </div>
    </div>

    <!-- Filter Pills -->
    <div class="px-3 py-1.5 flex items-center gap-1.5 border-b border-slate-100 dark:border-slate-700/40 overflow-x-auto no-scrollbar">
      <button
        v-for="tab in filterTabs"
        :key="tab.id"
        type="button"
        @click="activeFilter = tab.id"
        class="px-2.5 py-1 text-[11px] font-semibold rounded-full transition-all shrink-0 cursor-pointer"
        :class="activeFilter === tab.id
          ? 'bg-teal-500 text-white shadow-xs font-bold'
          : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
      >
        {{ tab.label }}
        <span
          v-if="tab.id === 'unread' && unreadCount > 0"
          class="ml-1 px-1.5 py-0.2 rounded-full text-[9px] bg-red-500 text-white"
        >
          {{ unreadCount }}
        </span>
      </button>
    </div>

    <!-- Conversations List -->
    <div class="max-h-72 sm:max-h-80 overflow-y-auto divide-y divide-slate-100/60 dark:divide-slate-700/40">
      <div v-if="filteredList.length === 0" class="py-10 text-center text-slate-400 dark:text-slate-500">
        <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <p class="text-xs">No conversations found</p>
      </div>

      <button
        v-for="conv in filteredList"
        :key="conv.id"
        type="button"
        @click="selectConversation(conv)"
        class="w-full text-left px-3.5 py-2.5 flex items-center gap-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors group cursor-pointer"
      >
        <!-- Avatar -->
        <div class="relative shrink-0">
          <div
            v-if="conv.avatar"
            class="w-11 h-11 rounded-full overflow-hidden shadow-xs"
          >
            <img :src="conv.avatar" :alt="conv.name" class="w-full h-full object-cover" />
          </div>
          <div
            v-else
            class="w-11 h-11 rounded-full flex items-center justify-center font-bold text-sm text-white shadow-xs"
            :class="conv.type === 'channel' ? 'bg-indigo-600' : getAvatarBgClass(conv.id)"
          >
            <span v-if="conv.type === 'channel'">#</span>
            <span v-else>{{ getInitials(conv.name) }}</span>
          </div>
          <!-- Online status dot -->
          <span
            v-if="conv.online && conv.type !== 'channel'"
            class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full"
          ></span>
        </div>

        <!-- Content -->
        <div class="flex-1 min-w-0">
          <div class="flex items-center justify-between gap-1 mb-0.5">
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
              {{ conv.time || 'Active' }}
            </span>
          </div>

          <div class="flex items-center justify-between gap-2">
            <p
              class="text-[11px] truncate flex-1"
              :class="conv.unread ? 'text-slate-900 dark:text-white font-semibold' : 'text-slate-500 dark:text-slate-400'"
            >
              <span v-if="conv.lastMessageSent" class="text-slate-400 dark:text-slate-500">You: </span>
              {{ getPreviewText(conv) }}
            </p>

            <!-- Unread Blue Dot -->
            <span
              v-if="conv.unread || (conv.unreadCount && conv.unreadCount > 0)"
              class="w-2.5 h-2.5 bg-teal-500 rounded-full shrink-0 shadow-xs"
            ></span>
          </div>
        </div>
      </button>
    </div>

    <!-- Footer -->
    <div class="px-4 py-2.5 bg-slate-50 dark:bg-slate-800/80 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-center">
      <button
        type="button"
        @click="goToFullView"
        class="text-xs font-bold text-teal-600 dark:text-teal-400 hover:text-teal-700 dark:hover:text-teal-300 hover:underline transition-all cursor-pointer flex items-center gap-1.5"
      >
        <span>See all in Full View</span>
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useFloatingChat } from '../../composables/useFloatingChat';
import { formatLatestMessagePreview, getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import type { MessageConversation } from '../../types/types.messages';

const props = withDefaults(
  defineProps<{
    conversations: MessageConversation[];
    unreadCount?: number;
  }>(),
  {
    conversations: () => [],
    unreadCount: 0,
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'select', conv: MessageConversation): void;
}>();

const router = useRouter();
const { openFloatingChat } = useFloatingChat();

const searchQuery = ref('');
const activeFilter = ref<'all' | 'unread' | 'channels' | 'dms'>('all');

const filterTabs = [
  { id: 'all' as const, label: 'All' },
  { id: 'unread' as const, label: 'Unread' },
  { id: 'channels' as const, label: 'Channels' },
  { id: 'dms' as const, label: 'Direct Messages' },
];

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

const getPreviewText = (conv: MessageConversation) => {
  return formatLatestMessagePreview(conv);
};

// Filtered presence reel for colleagues online
const onlineColleagues = computed(() => {
  return props.conversations
    .filter(c => c.type !== 'channel' && c.online)
    .slice(0, 10);
});

// Filtered conversation list based on active pill and search query
const filteredList = computed(() => {
  let list = props.conversations;

  if (activeFilter.value === 'unread') {
    list = list.filter(c => c.unread || (c.unreadCount && c.unreadCount > 0));
  } else if (activeFilter.value === 'channels') {
    list = list.filter(c => c.type === 'channel' || c.type === 'announcement');
  } else if (activeFilter.value === 'dms') {
    list = list.filter(c => c.type === 'dm' || c.type === 'direct');
  }

  if (searchQuery.value.trim()) {
    const q = searchQuery.value.toLowerCase().trim();
    list = list.filter(c =>
      c.name.toLowerCase().includes(q) ||
      (c.lastMessage && c.lastMessage.toLowerCase().includes(q))
    );
  }

  return list;
});

const selectConversation = (conv: MessageConversation) => {
  emit('select', conv);
  emit('close');
  openFloatingChat(conv.id, conv);
};

const openColleagueChat = (colleague: MessageConversation) => {
  selectConversation(colleague);
};

const goToFullView = () => {
  emit('close');
  router.push('/messages');
};
</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
