<template>
  <div
    class="absolute left-2 bottom-full mb-2 w-80 sm:w-96 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700/80 z-50 overflow-hidden flex flex-col max-h-[340px] animate-in fade-in slide-in-from-bottom-2 duration-150"
    tabindex="-1"
    @keydown.down.prevent="navigateNext"
    @keydown.up.prevent="navigatePrev"
    @keydown.enter.prevent="selectHighlighted"
    @keydown.esc.prevent="$emit('close')"
  >
    <!-- Header with query and tabs -->
    <div class="px-3 pt-2.5 pb-2 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/70 dark:bg-slate-850">
      <div class="flex items-center justify-between mb-2">
        <div class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-200">
          <span class="w-5 h-5 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center text-xs">@</span>
          <span>Mention</span>
          <span v-if="searchQuery" class="text-slate-400 font-normal truncate max-w-[140px]">"{{ searchQuery }}"</span>
        </div>
        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded-md hover:bg-slate-200/50 transition-colors"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Filter Pills -->
      <div class="flex items-center gap-1 overflow-x-auto scrollbar-none py-0.5">
        <button
          v-for="tab in TABS"
          :key="tab.key"
          type="button"
          @click="activeTab = tab.key"
          class="px-2.5 py-1 rounded-full text-[11px] font-medium whitespace-nowrap transition-all cursor-pointer"
          :class="activeTab === tab.key
            ? 'bg-teal-500 text-white shadow-xs font-semibold'
            : 'bg-white dark:bg-slate-700/80 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-600/80'"
        >
          {{ tab.label }}
          <span v-if="counts[tab.key]" class="ml-1 opacity-70 text-[10px]">
            ({{ counts[tab.key] }})
          </span>
        </button>
      </div>
    </div>

    <!-- Items Stream -->
    <div ref="listContainerRef" class="flex-1 overflow-y-auto p-1.5 space-y-0.5 divide-y divide-slate-100/60 dark:divide-slate-700/40">
      <!-- Loading Skeleton -->
      <div v-if="isLoading" class="p-3 space-y-2">
        <div v-for="i in 3" :key="i" class="flex items-center gap-2.5 animate-pulse">
          <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
          <div class="flex-1 space-y-1">
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-2/5"></div>
            <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded w-3/5"></div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="filteredItems.length === 0" class="py-6 px-4 text-center">
        <p class="text-xs text-slate-500 dark:text-slate-400">
          No matches found for "{{ searchQuery }}".
        </p>
      </div>

      <!-- Items List -->
      <template v-else>
        <div
          v-for="(item, idx) in filteredItems"
          :key="item.type + '-' + item.id"
          @click="selectItem(item)"
          @mouseenter="highlightedIndex = idx"
          class="flex items-center justify-between px-2.5 py-2 rounded-xl text-xs cursor-pointer transition-colors"
          :class="highlightedIndex === idx
            ? 'bg-teal-50/80 dark:bg-teal-950/40 text-teal-950 dark:text-teal-100'
            : 'hover:bg-slate-100/70 dark:hover:bg-slate-750 text-slate-800 dark:text-slate-200'"
        >
          <!-- Left info with icon/avatar -->
          <div class="flex items-center gap-2.5 min-w-0">
            <!-- Person Avatar -->
            <template v-if="item.type === 'user'">
              <div v-if="item.avatar" class="w-7 h-7 rounded-lg overflow-hidden shrink-0 ring-1 ring-slate-200/60 dark:ring-slate-700">
                <img :src="item.avatar" :alt="item.name" class="w-full h-full object-cover" />
              </div>
              <div
                v-else
                class="w-7 h-7 rounded-lg shrink-0 flex items-center justify-center font-bold text-[10px] text-white"
                :class="getAvatarColor(item.id)"
              >
                {{ getInitials(item.name) }}
              </div>
            </template>

            <!-- Position Icon -->
            <div
              v-else-if="item.type === 'position'"
              class="w-7 h-7 rounded-lg shrink-0 bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>

            <!-- Department Icon -->
            <div
              v-else-if="item.type === 'department'"
              class="w-7 h-7 rounded-lg shrink-0 bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>

            <!-- Broadcast / Special Icon -->
            <div
              v-else
              class="w-7 h-7 rounded-lg shrink-0 bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center font-bold"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
              </svg>
            </div>

            <div class="min-w-0">
              <div class="flex items-center gap-1.5">
                <span class="font-semibold truncate">{{ item.name }}</span>
                <span
                  v-if="item.type !== 'user'"
                  class="text-[9px] uppercase font-bold px-1 py-0.2 rounded bg-slate-100 dark:bg-slate-700 text-slate-500"
                >
                  {{ item.type }}
                </span>
              </div>
              <p v-if="item.description || item.position || item.department" class="text-[10px] text-slate-400 truncate">
                {{ item.description || [item.position, item.department].filter(Boolean).join(' • ') }}
              </p>
            </div>
          </div>

          <!-- Mention Pill Preview -->
          <span class="shrink-0 text-[10px] font-mono font-medium px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300">
            @{{ item.display_name }}
          </span>
        </div>
      </template>
    </div>

    <!-- Footer hint -->
    <div class="px-3 py-1.5 bg-slate-50 dark:bg-slate-900 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between text-[10px] text-slate-400">
      <span>Use <kbd class="px-1 py-0.5 bg-white dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700">↑</kbd> <kbd class="px-1 py-0.5 bg-white dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700">↓</kbd> to navigate</span>
      <span><kbd class="px-1 py-0.5 bg-white dark:bg-slate-800 rounded border border-slate-200 dark:border-slate-700">↵</kbd> select</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue';
import { useMessagesApi } from '../../api/messages.api';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import type { MentionItem } from '../../utils/markdown.utils';

const props = withDefaults(
  defineProps<{
    searchQuery?: string;
    conversationId?: number;
    currentUserId?: number | string | null;
  }>(),
  {
    searchQuery: '',
    conversationId: undefined,
    currentUserId: null,
  }
);

const emit = defineEmits<{
  (e: 'select', item: MentionItem): void;
  (e: 'close'): void;
}>();

const api = useMessagesApi();
const isLoading = ref(false);
const activeTab = ref<'all' | 'people' | 'positions' | 'units' | 'special'>('all');
const highlightedIndex = ref(0);
const listContainerRef = ref<HTMLElement | null>(null);

const TABS = [
  { key: 'all', label: 'All' },
  { key: 'people', label: 'People' },
  { key: 'positions', label: 'Roles' },
  { key: 'units', label: 'Units' },
  { key: 'special', label: 'Special' },
] as const;

const rawResults = ref<{
  people: MentionItem[];
  positions: MentionItem[];
  units: MentionItem[];
  special: MentionItem[];
  custom: MentionItem[];
}>({
  people: [],
  positions: [],
  units: [],
  special: [
    { id: 'all', type: 'all', name: 'all', display_name: 'all', description: 'Notify everyone in this channel' },
    { id: 'here', type: 'here', name: 'here', display_name: 'here', description: 'Notify active members online' },
    { id: 'channel', type: 'channel', name: 'channel', display_name: 'channel', description: 'Notify all channel members' },
  ],
  custom: [],
});

const counts = computed(() => {
  return {
    all: rawResults.value.people.length + rawResults.value.positions.length + rawResults.value.units.length + rawResults.value.special.length,
    people: rawResults.value.people.length,
    positions: rawResults.value.positions.length,
    units: rawResults.value.units.length,
    special: rawResults.value.special.length,
  };
});

const filteredItems = computed<MentionItem[]>(() => {
  let list: MentionItem[] = [];
  if (activeTab.value === 'all') {
    list = [
      ...rawResults.value.special,
      ...rawResults.value.people,
      ...rawResults.value.positions,
      ...rawResults.value.units,
    ];
  } else if (activeTab.value === 'people') {
    list = rawResults.value.people;
  } else if (activeTab.value === 'positions') {
    list = rawResults.value.positions;
  } else if (activeTab.value === 'units') {
    list = rawResults.value.units;
  } else if (activeTab.value === 'special') {
    list = rawResults.value.special;
  }

  const q = (props.searchQuery || '').toLowerCase().trim();
  if (!q) return list;

  return list.filter((item) => {
    return (
      item.name.toLowerCase().includes(q) ||
      item.display_name.toLowerCase().includes(q) ||
      (item.position && item.position.toLowerCase().includes(q)) ||
      (item.department && item.department.toLowerCase().includes(q))
    );
  });
});

let searchTimeout: any = null;

const fetchMentions = async (query: string) => {
  if (searchTimeout) clearTimeout(searchTimeout);
  isLoading.value = true;

  searchTimeout = setTimeout(async () => {
    try {
      const data = await api.searchMentions({
        conversation_id: props.conversationId,
        q: query,
        limit: 30,
      });

      const mapPerson = (p: any): MentionItem => ({
        id: p.id,
        type: 'user',
        name: p.fullname || `${p.fname || ''} ${p.lname || ''}`.trim() || 'Colleague',
        display_name: (p.nickname || p.fname || p.fullname || 'colleague').replace(/\s+/g, '_'),
        position: p.position,
        department: p.unit || p.department,
        avatar: p.profile || p.avatar,
      });

      const mapRole = (r: any): MentionItem => ({
        id: r.id || r.name,
        type: 'position',
        name: r.name || r.title,
        display_name: (r.name || r.title || 'role').replace(/\s+/g, '_'),
        description: 'Position / Role',
      });

      const mapUnit = (u: any): MentionItem => ({
        id: u.id || u.name,
        type: 'department',
        name: u.name || u.unit,
        display_name: (u.name || u.unit || 'unit').replace(/\s+/g, '_'),
        description: 'Department / Unit',
      });

      rawResults.value.people = Array.isArray(data.people) ? data.people.map(mapPerson) : [];
      rawResults.value.positions = Array.isArray(data.positions) ? data.positions.map(mapRole) : [];
      rawResults.value.units = Array.isArray(data.units) ? data.units.map(mapUnit) : [];

      highlightedIndex.value = 0;
    } catch (e) {
      // fallback
    } finally {
      isLoading.value = false;
    }
  }, 200);
};

watch(
  () => props.searchQuery,
  (newQ) => {
    fetchMentions(newQ || '');
  },
  { immediate: true }
);

const navigateNext = () => {
  if (filteredItems.value.length === 0) return;
  highlightedIndex.value = (highlightedIndex.value + 1) % filteredItems.value.length;
};

const navigatePrev = () => {
  if (filteredItems.value.length === 0) return;
  highlightedIndex.value =
    (highlightedIndex.value - 1 + filteredItems.value.length) % filteredItems.value.length;
};

const selectHighlighted = () => {
  if (filteredItems.value.length === 0) return;
  const item = filteredItems.value[highlightedIndex.value];
  if (item) selectItem(item);
};

const selectItem = (item: MentionItem) => {
  emit('select', item);
};

const getInitials = (name: string) => getMessageInitials(name);
const getAvatarColor = (id: any) => {
  const color = getMessageAvatarColor(id);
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

defineExpose({
  navigateNext,
  navigatePrev,
  selectHighlighted,
});
</script>
