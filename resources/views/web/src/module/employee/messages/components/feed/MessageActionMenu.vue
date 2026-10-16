<template>
  <Teleport to="body">
    <div
      ref="menuRef"
      role="menu"
      aria-label="Message actions"
      class="fixed z-[70] w-[300px] max-w-[92vw] rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-2xl overflow-hidden text-slate-800 dark:text-slate-100"
      :class="positioned ? 'opacity-100' : 'opacity-0'"
      :style="{ left: `${left}px`, top: `${top}px` }"
      @mousedown.stop
      @contextmenu.prevent
    >
      <!-- Delete confirmation (the mobile app asks with a native alert) -->
      <div v-if="confirmingDelete" class="p-4">
        <h4 class="text-sm font-bold">{{ deleteCopy.title }}</h4>
        <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300">{{ deleteCopy.body }}</p>
        <div class="mt-4 flex items-center justify-end gap-2">
          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer"
            @click="confirmingDelete = false"
          >
            Cancel
          </button>
          <button
            type="button"
            class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-[#EF4444] hover:bg-[#DC2626] cursor-pointer"
            @click="confirmDelete"
          >
            Delete
          </button>
        </div>
      </div>

      <template v-else>
        <!-- Reaction capsule -->
        <div
          v-if="canReact"
          class="flex items-center justify-between gap-0.5 px-2 py-2 border-b border-slate-200 dark:border-slate-700"
        >
          <button
            v-for="emoji in REACTION_EMOJIS"
            :key="emoji"
            type="button"
            role="menuitem"
            :title="`React ${emoji}`"
            class="w-10 h-10 rounded-full text-[22px] leading-none flex items-center justify-center transition-transform hover:scale-110 cursor-pointer"
            :class="reactedWith(emoji) ? 'bg-teal-50 dark:bg-teal-900/40 ring-[1.5px] ring-teal-500' : 'hover:bg-slate-100 dark:hover:bg-slate-700'"
            @click="choose('react', emoji)"
          >
            {{ emoji }}
          </button>
        </div>

        <template v-if="mode === 'full'">
          <!-- Quick tiles -->
          <div v-if="tiles.length > 0" class="grid gap-1 px-2 py-2 border-b border-slate-200 dark:border-slate-700" :style="{ gridTemplateColumns: `repeat(${tiles.length}, minmax(0, 1fr))` }">
            <button
              v-for="tile in tiles"
              :key="tile.key"
              type="button"
              role="menuitem"
              class="flex flex-col items-center gap-1 py-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700/70 cursor-pointer"
              @click="choose(tile.key)"
            >
              <span class="w-10 h-10 rounded-full flex items-center justify-center" :class="TINTS[tile.tint]">
                <svg class="w-[18px] h-[18px]" :class="tile.key === 'pin' && pinned ? 'fill-current' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="ICONS[tile.icon]" />
                </svg>
              </span>
              <span class="text-[11px] font-semibold">{{ tile.label }}</span>
            </button>
          </div>

          <!-- Rows -->
          <div v-if="rows.length > 0" class="py-1">
            <button
              v-for="row in rows"
              :key="row.key"
              type="button"
              role="menuitem"
              class="w-full flex items-center gap-3 px-3 py-2 text-left hover:bg-slate-100 dark:hover:bg-slate-700/70 cursor-pointer"
              @click="choose(row.key)"
            >
              <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0" :class="TINTS[row.tint]">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="ICONS[row.icon]" />
                </svg>
              </span>
              <span class="min-w-0">
                <span class="block text-[13.5px] font-semibold" :class="row.danger ? 'text-[#EF4444]' : ''">{{ row.label }}</span>
                <span class="block text-[11px] text-slate-500 dark:text-slate-400">{{ row.sub }}</span>
              </span>
            </button>
          </div>

          <!-- Seen by -->
          <div v-if="showSeenBy" class="px-3 py-2.5 border-t border-slate-200 dark:border-slate-700">
            <div class="flex items-center gap-1.5 text-[11px] font-bold text-slate-500 dark:text-slate-400">
              <svg class="w-3.5 h-3.5 text-[#7C3AED] dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M2 13l4 4L16 7M10 17l1 1L22 7" />
              </svg>
              <span>Seen by</span>
              <span
                v-if="seenBy && seenBy.length > 0"
                class="px-1.5 py-px rounded-full bg-[#7C3AED]/12 dark:bg-violet-400/20 text-[#7C3AED] dark:text-violet-300"
              >
                {{ seenBy.length }}
              </span>
            </div>

            <p v-if="seenLoading" class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">Loading...</p>
            <p v-else-if="seenError" class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">Could not load who has seen this.</p>
            <p v-else-if="!seenBy || seenBy.length === 0" class="mt-1.5 text-[11px] text-slate-500 dark:text-slate-400">
              Delivered • Not seen yet
            </p>
            <ul v-else class="mt-1.5 max-h-28 overflow-y-auto space-y-1.5">
              <li v-for="reader in seenBy" :key="reader.id" class="flex items-center gap-2">
                <MessageAvatar :name="reader.name" :src="reader.avatar" :size="24" />
                <span class="min-w-0 flex-1">
                  <span class="block text-xs font-semibold truncate">{{ reader.name }}</span>
                  <span v-if="readerSubtitle(reader)" class="block text-[10px] text-slate-500 dark:text-slate-400 truncate">
                    {{ readerSubtitle(reader) }}
                  </span>
                </span>
                <span class="text-[10px] text-slate-500 dark:text-slate-400 shrink-0">{{ reader.seen_time || 'Just now' }}</span>
              </li>
            </ul>
          </div>
        </template>
      </template>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import MessageAvatar from './MessageAvatar.vue';
import { isMessagePinned, isOptimisticId } from '../../utils/conversation.utils';
import type { MessageAction, MessageItem, SeenByEntry } from '../../types/types.messages';

// The message actions as a popover (the desktop form of the mobile app's long-press sheet): a reaction capsule, quick
// tiles for Reply / Thread / Copy / Pin / Forward, rows for Edit / Copy link / Delete, and "Seen by". The host passes
// the actions it can really perform, so a place that cannot pin or forward simply does not offer it.
const REACTION_EMOJIS = ['❤️', '😂', '😮', '😢', '😡', '👍'];

const props = withDefaults(
  defineProps<{
    message: MessageItem;
    anchor: { x: number; y: number };
    actions: MessageAction[];
    /** `reactions` shows only the capsule (the "add reaction" button). */
    mode?: 'full' | 'reactions';
    isOwn?: boolean;
    inThread?: boolean;
    /** The message is a thread root with replies: deleting it deletes the thread. */
    isThreadRoot?: boolean;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
  }>(),
  { mode: 'full', isOwn: false, inThread: false, isThreadRoot: false, fetchSeenBy: null }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'react', emoji: string): void;
  (e: 'reply'): void;
  (e: 'thread'): void;
  (e: 'copy'): void;
  (e: 'pin'): void;
  (e: 'forward'): void;
  (e: 'edit'): void;
  (e: 'copy_link'): void;
  (e: 'delete'): void;
}>();

type Tint = 'primary' | 'indigo' | 'green' | 'amber' | 'purple' | 'blue' | 'red';

const TINTS: Record<Tint, string> = {
  primary: 'bg-teal-50 text-teal-600 dark:bg-teal-900/30 dark:text-teal-300',
  indigo: 'bg-indigo-50 text-[#4F46E5] dark:bg-indigo-400/15 dark:text-indigo-300',
  green: 'bg-emerald-50 text-[#059669] dark:bg-emerald-400/15 dark:text-emerald-300',
  amber: 'bg-amber-50 text-[#F59E0B] dark:bg-amber-400/15 dark:text-amber-300',
  purple: 'bg-violet-50 text-[#7C3AED] dark:bg-violet-400/15 dark:text-violet-300',
  blue: 'bg-sky-50 text-sky-600 dark:bg-sky-400/15 dark:text-sky-300',
  red: 'bg-red-50 text-[#EF4444] dark:bg-red-400/15 dark:text-red-300',
};

const ICONS: Record<string, string> = {
  reply: 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6',
  thread: 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
  copy: 'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z',
  pin: 'M12 17v5M9 3h6l-1 6 3 3v2H7v-2l3-3-1-6z',
  forward: 'M14 5l7 7m0 0l-7 7m7-7H3',
  edit: 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z',
  link: 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1',
  trash: 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
};

const menuRef = ref<HTMLElement | null>(null);
const left = ref(props.anchor.x);
const top = ref(props.anchor.y);
const positioned = ref(false);
const confirmingDelete = ref(false);

const unsent = computed(() => isOptimisticId(props.message.id));
const has = (action: MessageAction) => props.actions.includes(action) && !(unsent.value && action !== 'copy' && action !== 'delete');
const hasText = computed(() => Boolean((props.message.text || '').trim()) && !props.message.isDeleted);
const pinned = computed(() => isMessagePinned(props.message));
const canReact = computed(() => has('react'));

const reactedWith = (emoji: string) =>
  Array.isArray(props.message.reactions) && props.message.reactions.some((r) => r.emoji === emoji && r.userReacted);

interface MenuEntry {
  key: 'reply' | 'thread' | 'copy' | 'pin' | 'forward' | 'edit' | 'copy_link' | 'delete';
  label: string;
  sub?: string;
  icon: string;
  tint: Tint;
  danger?: boolean;
}

const tiles = computed<MenuEntry[]>(() => {
  const list: MenuEntry[] = [];
  if (has('reply')) list.push({ key: 'reply', label: 'Reply', icon: 'reply', tint: 'primary' });
  if (has('thread') && !props.inThread) list.push({ key: 'thread', label: 'Thread', icon: 'thread', tint: 'indigo' });
  if (has('copy') && hasText.value) list.push({ key: 'copy', label: 'Copy', icon: 'copy', tint: 'green' });
  if (has('pin')) list.push({ key: 'pin', label: pinned.value ? 'Unpin' : 'Pin', icon: 'pin', tint: 'amber' });
  if (has('forward') && hasText.value) list.push({ key: 'forward', label: 'Forward', icon: 'forward', tint: 'purple' });
  return list;
});

const rows = computed<MenuEntry[]>(() => {
  const list: MenuEntry[] = [];
  if (has('edit') && props.isOwn && hasText.value) {
    list.push({ key: 'edit', label: 'Edit Message', sub: 'Modify text content', icon: 'edit', tint: 'primary' });
  }
  if (has('copy_link')) {
    list.push({ key: 'copy_link', label: 'Copy Message Link', sub: 'Link to this message', icon: 'link', tint: 'blue' });
  }
  if (has('delete') && props.isOwn) {
    list.push({
      key: 'delete',
      label: 'Delete Message',
      sub: unsent.value ? 'Discard this unsent message' : 'Remove this message for everyone',
      icon: 'trash',
      tint: 'red',
      danger: true,
    });
  }
  return list;
});

// The wording of the mobile app's delete alerts
const deleteCopy = computed(() => {
  if (props.isThreadRoot) {
    return {
      title: 'Delete Thread',
      body: 'Are you sure you want to permanently delete this message and its entire thread? This action cannot be undone.',
    };
  }
  if (props.inThread) {
    return {
      title: 'Delete Reply',
      body: 'Are you sure you want to permanently delete this reply? This action cannot be undone.',
    };
  }
  return {
    title: 'Delete Message',
    body: 'Are you sure you want to permanently delete this message? This action cannot be undone.',
  };
});

// Every entry but Delete and a reaction just reports its key; Delete asks first.
const choose = (key: MenuEntry['key'] | 'react', emoji?: string) => {
  if (key === 'react') {
    emit('react', emoji ?? '');
    emit('close');
    return;
  }
  if (key === 'delete') {
    confirmingDelete.value = true;
    return;
  }
  // `key` is one of the argument-less events; TypeScript cannot pick a single emit overload for a union
  (emit as (event: string) => void)(key);
  emit('close');
};

const confirmDelete = () => {
  emit('delete');
  emit('close');
};

// ── Seen by ───────────────────────────────────────────────────────────────────────────────────────────────────────
const seenBy = ref<SeenByEntry[] | null>(null);
const seenLoading = ref(false);
const seenError = ref(false);
const showSeenBy = computed(
  () => props.mode === 'full' && has('seen_by') && typeof props.fetchSeenBy === 'function' && !unsent.value
);

const readerSubtitle = (reader: SeenByEntry) => reader.jobTitle || reader.position || reader.department || '';

const loadSeenBy = async () => {
  if (!showSeenBy.value || !props.fetchSeenBy) return;
  seenLoading.value = true;
  try {
    seenBy.value = await props.fetchSeenBy(props.message);
  } catch {
    seenError.value = true;
  } finally {
    seenLoading.value = false;
  }
};

// ── Position, Esc and outside click ───────────────────────────────────────────────────────────────────────────────
const place = async () => {
  await nextTick();
  const el = menuRef.value;
  const margin = 8;
  if (el) {
    const { width, height } = el.getBoundingClientRect();
    left.value = Math.max(margin, Math.min(props.anchor.x, window.innerWidth - width - margin));
    top.value =
      props.anchor.y + height > window.innerHeight - margin
        ? Math.max(margin, props.anchor.y - height)
        : props.anchor.y;
  }
  positioned.value = true;
};

const onKeydown = (event: KeyboardEvent) => {
  if (event.key !== 'Escape') return;
  event.stopPropagation();
  if (confirmingDelete.value) confirmingDelete.value = false;
  else emit('close');
};
const onOutsidePress = () => emit('close');

onMounted(() => {
  place();
  loadSeenBy();
  window.addEventListener('keydown', onKeydown, true);
  document.addEventListener('mousedown', onOutsidePress);
  window.addEventListener('resize', onOutsidePress);
});

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown, true);
  document.removeEventListener('mousedown', onOutsidePress);
  window.removeEventListener('resize', onOutsidePress);
});
</script>
