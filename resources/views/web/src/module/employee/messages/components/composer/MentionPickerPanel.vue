<template>
  <div
    class="absolute left-2 bottom-full mb-2 w-80 sm:w-96 bg-white dark:bg-slate-850 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700/80 z-50 overflow-hidden flex flex-col max-h-[360px] animate-in fade-in slide-in-from-bottom-2 duration-150 select-none"
    tabindex="-1"
    @keydown.down.prevent="navigateNext"
    @keydown.up.prevent="navigatePrev"
    @keydown.enter.prevent="selectHighlighted"
    @keydown.esc.prevent="$emit('close')"
  >
    <!-- Header: @ icon, needle title, status count, close button -->
    <div class="px-3.5 py-2.5 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-800/80 flex items-center justify-between">
      <div class="flex items-center gap-2 min-w-0">
        <div class="w-6 h-6 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
          <AtSign class="w-3.5 h-3.5" :stroke-width="2.5" />
        </div>
        <div class="text-xs truncate">
          <span v-if="needle" class="text-slate-600 dark:text-slate-300">
            Mentioning <span class="font-bold text-amber-600 dark:text-amber-400">@{{ needle }}</span>
          </span>
          <span v-else class="text-slate-500 dark:text-slate-400 font-medium">
            Mention a colleague, role, or group
          </span>
        </div>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <!-- Result count or loading spinner -->
        <div v-if="isLoading" class="w-3.5 h-3.5 border-2 border-amber-500 border-t-transparent rounded-full animate-spin"></div>
        <span v-else-if="totalResultsCount > 0" class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">
          {{ totalResultsCount }} {{ totalResultsCount === 1 ? 'result' : 'results' }}
        </span>

        <button
          type="button"
          @click="$emit('close')"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-md hover:bg-slate-200/50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer"
        >
          <X class="w-3.5 h-3.5" />
        </button>
      </div>
    </div>

    <!-- Items Container / Categorized Stream -->
    <div ref="listContainerRef" class="flex-1 overflow-y-auto p-1.5 space-y-2">
      <!-- Loading Skeleton (Initial) -->
      <div v-if="isLoading && totalResultsCount === 0" class="p-3 space-y-2.5">
        <div v-for="i in 3" :key="i" class="flex items-center gap-2.5 animate-pulse">
          <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
          <div class="flex-1 space-y-1">
            <div class="h-3 bg-slate-200 dark:bg-slate-700 rounded w-2/5"></div>
            <div class="h-2 bg-slate-100 dark:bg-slate-800 rounded w-3/5"></div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else-if="totalResultsCount === 0" class="py-8 px-4 text-center">
        <div class="w-10 h-10 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-2">
          <Search class="w-5 h-5" />
        </div>
        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">
          {{ needle ? 'No matches found' : 'Type to search mentions' }}
        </p>
        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
          {{ needle ? `No colleagues, roles, or units match "@${needle}"` : 'Search by name, job title, department, or broadcast' }}
        </p>
      </div>

      <!-- Categorized Sections (matching Mobapp MentionPickerPanel) -->
      <div v-else class="space-y-3">
        <div
          v-for="section in visibleSections"
          :key="section.key"
          class="space-y-0.5"
        >
          <!-- Sticky Section Header -->
          <div class="sticky top-0 z-10 px-2 py-1 bg-white/95 dark:bg-slate-850/95 backdrop-blur-xs flex items-center gap-1.5 text-[10.5px] font-bold text-slate-400 uppercase tracking-wider">
            <component :is="section.icon" class="w-3 h-3" :class="section.iconColor" :stroke-width="2.4" />
            <span>{{ section.title }}</span>
            <span class="text-[9.5px] font-normal text-slate-400">({{ section.items.length }})</span>
          </div>

          <!-- Section Item Rows -->
          <div
            v-for="item in section.items"
            :key="item.type + '-' + item.id"
            @click="selectItem(item)"
            @mouseenter="highlightedKey = item.type + '-' + item.id"
            class="flex items-center justify-between px-2.5 py-1.5 rounded-xl text-xs cursor-pointer transition-colors"
            :class="highlightedKey === (item.type + '-' + item.id)
              ? 'bg-amber-500/10 text-amber-950 dark:text-amber-100 ring-1 ring-amber-500/30'
              : 'hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-800 dark:text-slate-200'"
          >
            <!-- Left Info with Avatar / Category Icon -->
            <div class="flex items-center gap-2.5 min-w-0">
              <!-- Person Avatar -->
              <template v-if="item.type === 'user'">
                <div v-if="item.avatar" class="w-8 h-8 rounded-xl overflow-hidden shrink-0 ring-1 ring-slate-200/60 dark:ring-slate-700">
                  <img :src="item.avatar" :alt="item.name" class="w-full h-full object-cover" />
                </div>
                <div
                  v-else
                  class="w-8 h-8 rounded-xl shrink-0 flex items-center justify-center font-bold text-xs text-white"
                  :class="getAvatarColor(item.id)"
                >
                  {{ getInitials(item.name) }}
                </div>
              </template>

              <!-- Position Icon Container -->
              <div
                v-else-if="item.type === 'position'"
                class="w-8 h-8 rounded-xl shrink-0 bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center"
              >
                <Briefcase class="w-4 h-4" :stroke-width="2.2" />
              </div>

              <!-- Department / Unit Icon Container -->
              <div
                v-else-if="item.type === 'department'"
                class="w-8 h-8 rounded-xl shrink-0 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center"
              >
                <Building2 class="w-4 h-4" :stroke-width="2.2" />
              </div>

              <!-- Special Broadcast Icon Container -->
              <div
                v-else-if="isBroadcastType(item.type)"
                class="w-8 h-8 rounded-xl shrink-0 bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center"
              >
                <Sparkles class="w-4 h-4" :stroke-width="2.2" />
              </div>

              <!-- Custom Group Icon Container -->
              <div
                v-else
                class="w-8 h-8 rounded-xl shrink-0 bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center"
              >
                <Tag class="w-4 h-4" :stroke-width="2.2" />
              </div>

              <!-- Display Name and Subtitle with Needle Highlighting -->
              <div class="min-w-0">
                <div class="flex items-center gap-1.5 truncate">
                  <span
                    class="font-semibold text-xs text-slate-800 dark:text-slate-100 truncate"
                    v-html="renderHighlighted(item.display_name, needle)"
                  ></span>

                  <!-- Self Label Badge -->
                  <span
                    v-if="item.isSelf && !isBroadcastType(item.type)"
                    class="text-[9px] font-bold px-1.5 py-0.2 rounded-md bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300"
                  >
                    {{ item.type === 'user' ? 'You' : 'Includes you' }}
                  </span>
                </div>

                <p v-if="item.subtitle || item.description || item.position || item.department" class="text-[10px] text-slate-400 truncate">
                  {{ item.subtitle || item.description || item.position || item.department }}
                </p>
              </div>
            </div>

            <!-- Broadcast Right Badge -->
            <div v-if="isBroadcastType(item.type)" class="shrink-0 ml-2">
              <span class="text-[9px] font-bold px-1.5 py-0.5 rounded-md bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-300/60 dark:border-amber-800/60">
                Notify all
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick } from 'vue';
import {
  AtSign,
  Users,
  Briefcase,
  Building2,
  Sparkles,
  Tag,
  Search,
  X,
} from 'lucide-vue-next';
import { useMessagesApi } from '../../api/messages.api';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import { escapeHtml, type MentionItem } from '../../utils/markdown.utils';

const props = defineProps<{
  searchQuery?: string | null;
  conversationId?: number;
  currentUserId?: number | string | null;
  currentUserName?: string | null;
}>();

const emit = defineEmits<{
  (e: 'select', item: MentionItem): void;
  (e: 'close'): void;
}>();

const api = useMessagesApi();
const isLoading = ref(false);
const highlightedKey = ref<string>('');
const listContainerRef = ref<HTMLElement | null>(null);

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
  special: [],
  custom: [],
});

const needle = computed(() => {
  return (props.searchQuery || '').trim().replace(/^@/, '');
});

const isBroadcastType = (type: string) => {
  return type === 'all' || type === 'here' || type === 'channel';
};

// Section descriptors matching Mobapp
const SECTION_DEFS = [
  { key: 'people', title: 'People', icon: Users, iconColor: 'text-slate-500' },
  { key: 'positions', title: 'Positions & Roles', icon: Briefcase, iconColor: 'text-blue-500' },
  { key: 'units', title: 'Departments & Units', icon: Building2, iconColor: 'text-emerald-500' },
  { key: 'special', title: 'Special Broadcasts', icon: Sparkles, iconColor: 'text-amber-500' },
  { key: 'custom', title: 'Custom Groups', icon: Tag, iconColor: 'text-purple-500' },
];

const visibleSections = computed(() => {
  return SECTION_DEFS.map((s) => ({
    ...s,
    items: (rawResults.value as any)[s.key] || [],
  })).filter((s) => s.items.length > 0);
});

const allFlatItems = computed(() => {
  return visibleSections.value.flatMap((s) => s.items);
});

const totalResultsCount = computed(() => allFlatItems.value.length);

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

      // The server answers camelCase rows with the name as it is written in a message ("Fname Lname", spaces kept) and
      // the text to insert ("@Fname Lname"), the same rows the mobile app uses. Older snake_case rows are still read.
      const mapPerson = (p: any): MentionItem => {
        const full =
          String(p.displayName || p.name || `${p.fname || ''} ${p.lname || ''}`.trim() || p.fullname || '').trim() || 'Colleague';
        const department = p.department || p.unit;
        const position = p.jobTitle || p.position;
        return {
          id: p.targetId ?? p.id,
          type: 'user',
          name: full,
          display_name: full,
          nickname: p.nickname || undefined,
          position,
          department,
          subtitle: p.subtitle || [position, department].filter(Boolean).join(' · '),
          avatar: p.avatar || p.profile,
          isSelf: p.isSelf ?? (props.currentUserId !== null && Number(p.id) === Number(props.currentUserId)),
        };
      };

      const mapRole = (r: any): MentionItem => {
        const label = String(r.displayName || r.name || r.title || 'role').trim();
        return {
          id: r.targetId ?? r.id ?? label,
          type: 'position',
          name: label,
          display_name: label,
          subtitle: r.subtitle || 'Position / Role',
          isSelf: Boolean(r.isSelf),
        };
      };

      const mapUnit = (u: any): MentionItem => {
        const label = String(u.displayName || u.name || u.unit || 'unit').trim();
        return {
          id: u.targetId ?? u.id ?? label,
          type: 'department',
          name: label,
          display_name: label,
          subtitle: u.subtitle || 'Department / Unit',
          isSelf: Boolean(u.isSelf),
        };
      };

      const mapSpecial = (s: any): MentionItem => {
        const label = String(s.displayName || s.display_name || s.name || s.key || 'all').trim();
        return {
          id: s.targetId ?? s.id ?? s.key,
          type: s.type || 'all',
          name: s.name || s.label || label,
          display_name: label,
          subtitle: s.subtitle || s.description || (s.key === 'here' ? 'Notify online members' : 'Notify everyone in channel'),
          isSelf: true,
        };
      };

      const mapCustom = (c: any): MentionItem => {
        const label = String(c.displayName || c.name || 'group').trim();
        return {
          id: c.targetId ?? c.id ?? label,
          type: 'custom',
          name: label,
          display_name: label,
          subtitle: c.subtitle || 'Custom group',
          isSelf: Boolean(c.isSelf),
        };
      };

      const people = Array.isArray(data.people) ? data.people.map(mapPerson) : [];
      const positions = Array.isArray(data.positions) ? data.positions.map(mapRole) : [];
      const units = Array.isArray(data.units) ? data.units.map(mapUnit) : [];

      // Default special broadcasts if not from API
      let special = Array.isArray(data.special) ? data.special.map(mapSpecial) : [];
      if (special.length === 0) {
        special = [
          { id: 'all', type: 'all', name: 'all', display_name: 'all', subtitle: 'Notify everyone in this channel', isSelf: true },
          { id: 'here', type: 'here', name: 'here', display_name: 'here', subtitle: 'Notify online members in channel', isSelf: true },
          { id: 'channel', type: 'channel', name: 'channel', display_name: 'channel', subtitle: 'Notify channel members', isSelf: true },
        ];
        if (query) {
          const qLower = query.toLowerCase();
          special = special.filter((s: MentionItem) => s.display_name.includes(qLower));
        }
      }

      rawResults.value = {
        people,
        positions,
        units,
        special,
        custom: Array.isArray(data.custom) ? data.custom.map(mapCustom) : [],
      };

      if (allFlatItems.value.length > 0) {
        highlightedKey.value = allFlatItems.value[0].type + '-' + allFlatItems.value[0].id;
      }
    } catch {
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
  const items = allFlatItems.value;
  if (items.length === 0) return;
  const curIdx = items.findIndex((it) => it.type + '-' + it.id === highlightedKey.value);
  const nextIdx = (curIdx + 1) % items.length;
  highlightedKey.value = items[nextIdx].type + '-' + items[nextIdx].id;
};

const navigatePrev = () => {
  const items = allFlatItems.value;
  if (items.length === 0) return;
  const curIdx = items.findIndex((it) => it.type + '-' + it.id === highlightedKey.value);
  const prevIdx = (curIdx - 1 + items.length) % items.length;
  highlightedKey.value = items[prevIdx].type + '-' + items[prevIdx].id;
};

const selectHighlighted = () => {
  const items = allFlatItems.value;
  if (items.length === 0) return;
  const target = items.find((it) => it.type + '-' + it.id === highlightedKey.value) || items[0];
  if (target) selectItem(target);
};

const selectItem = (item: MentionItem) => {
  emit('select', item);
};

// A name comes from the server and is rendered with v-html, so every part is escaped on its own
const renderHighlighted = (text: string, q: string) => {
  if (!q) return escapeHtml(text);
  const idx = text.toLowerCase().indexOf(q.toLowerCase());
  if (idx < 0) return escapeHtml(text);
  const before = escapeHtml(text.slice(0, idx));
  const match = escapeHtml(text.slice(idx, idx + q.length));
  const after = escapeHtml(text.slice(idx + q.length));
  return `${before}<span class="text-amber-600 dark:text-amber-400 font-extrabold underline">${match}</span>${after}`;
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
