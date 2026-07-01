<template>
    <div
        class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 flex flex-col h-full overflow-hidden">

        <!-- Search bar -->
        <div class="p-3 border-b border-slate-100 dark:border-slate-700/60 flex items-center gap-2">
            <div class="relative flex-1">
                <i
                    class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                <input :value="searchQuery" type="search" placeholder="Search chats..."
                    class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none"
                    @input="$emit('update:searchQuery', $event.target.value)" />
            </div>
            <button @click="$emit('new-conversation')"
                class="inline-flex items-center justify-center w-9 h-9 bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-all shadow-sm shadow-teal-500/20 active:scale-95 cursor-pointer shrink-0"
                title="New Conversation">
                <i class="mdi mdi-plus text-lg leading-none"></i>
            </button>
        </div>

        <!-- Filter tabs -->
        <div class="px-3 py-2.5 border-b border-slate-100 dark:border-slate-700/60">
            <div
                class="flex items-center p-0.5 bg-slate-50 dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-700/60 shadow-inner">
                <button v-for="tab in computedTabs" :key="tab.value" @click="activeTab = tab.value" :class="[
                    'flex-1 py-1.5 flex items-center justify-center gap-1 text-[11px] font-semibold rounded-md transition-all',
                    activeTab === tab.value
                        ? 'bg-white dark:bg-slate-700 text-teal-600 dark:text-white shadow-sm ring-1 ring-slate-200/50 dark:ring-transparent'
                        : 'text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200',
                ]">
                    <span>{{ tab.label }}</span>
                    <span v-if="tab.badge > 0"
                        class="inline-flex items-center justify-center min-w-4 h-4 bg-rose-500 text-white text-[8px] font-black rounded-full px-1 leading-none shrink-0">
                        {{ tab.badge > 9 ? '9+' : tab.badge }}
                    </span>
                </button>
            </div>
        </div>

        <!-- Conversations scrollable list -->
        <div class="flex-1 overflow-y-auto p-2 space-y-0.5 scrollbar">
            <template v-if="visibleConversations.length > 0">

                <!-- Announcements group -->
                <template v-if="visibleAnnouncements.length > 0">
                    <div class="px-2 pt-2 pb-1.5">
                        <span
                            class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider flex items-center gap-1.5">
                            <i class="mdi mdi-bullhorn-outline text-teal-500 text-xs"></i>
                            Announcements
                        </span>
                    </div>
                    <button v-for="conv in visibleAnnouncements" :key="conv.id" @click="$emit('select', conv)"
                        class="w-full p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 text-left"
                        :class="activeConversation?.id === conv.id
                            ? 'border-teal-400/60 bg-teal-50 dark:bg-teal-900/20 dark:border-teal-700/50'
                            : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50 hover:border-slate-200/80 dark:hover:border-slate-700/50'">
                        <div
                            class="w-9 h-9 rounded-xl bg-teal-100 dark:bg-teal-900/40 flex items-center justify-center shrink-0 shadow-sm">
                            <i class="mdi mdi-bullhorn text-teal-600 dark:text-teal-400 text-sm"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs truncate" :class="conv.unread
                                    ? 'font-bold text-teal-700 dark:text-teal-400'
                                    : 'font-semibold text-slate-800 dark:text-slate-200'">
                                    {{ conv.name }}
                                </span>
                                <span class="text-[9px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time
                                    }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                {{ conv.lastMessage }}
                            </p>
                        </div>
                        <span v-if="conv.unread" class="w-2 h-2 rounded-full bg-teal-500 shrink-0"></span>
                    </button>
                </template>

                <!-- Channels group -->
                <template v-if="visibleChannels.length > 0">
                    <div class="px-2 pb-1.5" :class="visibleAnnouncements.length > 0 ? 'pt-3' : 'pt-2'">
                        <span
                            class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider flex items-center gap-1.5">
                            <i class="mdi mdi-pound text-slate-400 text-xs"></i>
                            Channels
                        </span>
                    </div>
                    <button v-for="conv in visibleChannels" :key="conv.id" @click="$emit('select', conv)"
                        class="w-full p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 text-left"
                        :class="activeConversation?.id === conv.id
                            ? 'border-teal-400/60 bg-teal-50 dark:bg-teal-900/20 dark:border-teal-700/50'
                            : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50 hover:border-slate-200/80 dark:hover:border-slate-700/50'">
                        <div
                            class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-700 flex items-center justify-center shrink-0 text-slate-500 dark:text-slate-400 font-black text-sm shadow-sm">
                            #
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs truncate" :class="conv.unread
                                    ? 'font-bold text-teal-700 dark:text-teal-400'
                                    : 'font-semibold text-slate-800 dark:text-slate-200'">
                                    {{ conv.name }}
                                </span>
                                <span class="text-[9px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time
                                    }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                {{ conv.lastMessage }}
                            </p>
                        </div>
                        <span v-if="conv.unreadCount > 0"
                            class="flex items-center justify-center min-w-5 h-5 rounded-full bg-teal-500 text-white text-[9px] font-black px-1 shrink-0 leading-none">
                            {{ conv.unreadCount > 9 ? '9+' : conv.unreadCount }}
                        </span>
                    </button>
                </template>

                <!-- Direct Messages group -->
                <template v-if="visibleDMs.length > 0">
                    <div class="px-2 pb-1.5"
                        :class="(visibleAnnouncements.length > 0 || visibleChannels.length > 0) ? 'pt-3' : 'pt-2'">
                        <span
                            class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider flex items-center gap-1.5">
                            <i class="mdi mdi-account-multiple text-slate-400 text-xs"></i>
                            Direct Messages
                        </span>
                    </div>
                    <button v-for="conv in visibleDMs" :key="conv.id" @click="$emit('select', conv)"
                        class="w-full p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 text-left"
                        :class="activeConversation?.id === conv.id
                            ? 'border-teal-400/60 bg-teal-50 dark:bg-teal-900/20 dark:border-teal-700/50'
                            : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50 hover:border-slate-200/80 dark:hover:border-slate-700/50'">
                        <!-- Avatar with online ring -->
                        <div class="relative shrink-0">
                            <img v-if="conv.avatar" :src="conv.avatar"
                                class="w-9 h-9 rounded-xl object-cover shadow-sm border border-slate-200/50 dark:border-slate-700/80" />
                            <div v-else
                                class="w-9 h-9 rounded-xl flex items-center justify-center text-white font-bold text-[10px] shadow-sm"
                                :class="getAvatarGradient(getAvatarColor(conv.id))">
                                {{ getInitials(conv.name) }}
                            </div>
                            <span v-if="conv.online"
                                class="absolute -bottom-0.5 -right-0.5 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-[1.5px] ring-white dark:ring-slate-800 shadow-sm"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs truncate" :class="conv.unread
                                    ? 'font-bold text-teal-700 dark:text-teal-400'
                                    : 'font-semibold text-slate-800 dark:text-slate-200'">
                                    {{ conv.name }}
                                </span>
                                <span class="text-[9px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time
                                    }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate mt-0.5">
                                <span v-if="conv.lastMessageSent" class="mr-0.5">
                                    <i class="mdi mdi-check-all text-[9px] text-teal-500"></i>
                                </span>
                                {{ conv.lastMessage || 'Start messaging' }}
                            </p>
                        </div>
                        <span v-if="conv.unreadCount > 0"
                            class="flex items-center justify-center min-w-5 h-5 rounded-full bg-teal-500 text-white text-[9px] font-black px-1 shrink-0 leading-none">
                            {{ conv.unreadCount > 9 ? '9+' : conv.unreadCount }}
                        </span>
                    </button>
                </template>

            </template>

            <!-- Empty / no-search-results state -->
            <div v-else class="py-16 text-center">
                <div
                    class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center mx-auto mb-3 shadow-inner">
                    <i class="mdi mdi-magnify text-slate-400 dark:text-slate-500 text-2xl"></i>
                </div>
                <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">No matching chats</p>
                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1">Try a different search term</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    searchQuery: { type: String, default: '' },
    activeConversation: { type: Object, default: null },
    filteredConversations: { type: Array, default: () => [] },
    announcementsList: { type: Array, default: () => [] },
    channelsList: { type: Array, default: () => [] },
    dmsList: { type: Array, default: () => [] },
});
defineEmits(['update:searchQuery', 'select', 'new-conversation']);

const activeTab = ref('all');

watch(() => props.activeConversation, (newConv) => {
    if (newConv) {
        if (newConv.type === 'dm') {
            activeTab.value = 'dms';
        } else if (newConv.type === 'channel') {
            activeTab.value = 'channels';
        } else if (newConv.type === 'announcement') {
            activeTab.value = 'announcements';
        }
    }
}, { immediate: true });

const computedTabs = computed(() => [
    {
        value: 'all',
        label: 'All',
        badge: props.filteredConversations.filter(c => c.unread).length,
    },
    {
        value: 'channels',
        label: 'Channels',
        badge: props.channelsList.filter(c => c.unread).length,
    },
    {
        value: 'dms',
        label: 'DMs',
        badge: props.dmsList.filter(c => c.unread).length,
    },
    {
        value: 'announcements',
        label: 'Notifs',
        badge: props.announcementsList.filter(c => c.unread).length,
    },
]);

const visibleAnnouncements = computed(() =>
    (activeTab.value === 'all' || activeTab.value === 'announcements') ? props.announcementsList : []
);
const visibleChannels = computed(() =>
    (activeTab.value === 'all' || activeTab.value === 'channels') ? props.channelsList : []
);
const visibleDMs = computed(() =>
    (activeTab.value === 'all' || activeTab.value === 'dms') ? props.dmsList : []
);
const visibleConversations = computed(() => [
    ...visibleAnnouncements.value,
    ...visibleChannels.value,
    ...visibleDMs.value,
]);

// Utility helpers (pure, defined locally)
const getInitials = (name) =>
    (name || '?').split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
const getAvatarColor = (id) =>
    ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'][(id || 0) % 7];
const getAvatarGradient = (color) => {
    const map = {
        purple: 'bg-linear-to-tr from-purple-500 to-indigo-600',
        blue: 'bg-linear-to-tr from-blue-500 to-indigo-600',
        green: 'bg-linear-to-tr from-emerald-400 to-teal-600',
        orange: 'bg-linear-to-tr from-amber-400 to-orange-600',
        teal: 'bg-linear-to-tr from-teal-400 to-cyan-600',
        pink: 'bg-linear-to-tr from-pink-400 to-rose-600',
        indigo: 'bg-linear-to-tr from-indigo-500 to-violet-700',
    };
    return map[color] || map.indigo;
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

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(20, 184, 166, 0.2);
    border-radius: 10px;
}

.scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(20, 184, 166, 0.4);
}
</style>
