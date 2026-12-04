<template>
  <div
    :draggable="isDraggable"
    @dragstart="onDragStart"
    @dragend="onDragEnd"
    @click="onClick"
    class="w-full text-left p-2.5 rounded-2xl flex items-center gap-3 group relative select-none transition-colors"
    :class="[
      isDraggable ? 'cursor-grab active:cursor-grabbing' : 'cursor-pointer',
      isSelected
        ? 'bg-teal-50/90 dark:bg-teal-900/30 border border-teal-200/80 dark:border-teal-700/60 shadow-xs'
        : 'hover:bg-slate-100/80 dark:hover:bg-slate-700/50 border border-transparent',
      isBeingDragged
        ? 'opacity-40 border-dashed border-teal-400! dark:border-teal-500! shadow-sm bg-teal-50/40 dark:bg-teal-900/20'
        : '',
    ]"
    style="-webkit-user-drag: element; user-select: none; -webkit-user-select: none;"
  >
    <!-- Left Avatar -->
    <div class="relative shrink-0 w-11 h-11 pointer-events-none">
      <div
        v-if="conv.avatar"
        class="w-11 h-11 overflow-hidden shadow-xs"
        :class="conv.type === 'channel' || conv.type === 'announcement' ? 'rounded-xl' : 'rounded-full'"
      >
        <img :src="conv.avatar" :alt="conv.name" class="w-full h-full object-cover" draggable="false" />
      </div>

      <div
        v-else-if="conv.type === 'announcement'"
        class="w-11 h-11 rounded-xl bg-linear-to-br from-amber-500 to-amber-600 flex items-center justify-center text-white shadow-xs"
      >
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
        </svg>
      </div>

      <div
        v-else-if="isPrivate"
        class="w-11 h-11 rounded-xl bg-linear-to-br from-indigo-500 to-indigo-700 flex items-center justify-center text-white shadow-xs"
      >
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
        </svg>
      </div>

      <div
        v-else-if="conv.type === 'channel' || conv.type === 'group'"
        class="w-11 h-11 rounded-xl bg-linear-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white shadow-xs font-bold text-lg"
      >
        #
      </div>

      <div
        v-else
        class="w-11 h-11 rounded-full flex items-center justify-center font-bold text-sm text-white shadow-xs"
        :style="{ backgroundColor: getAvatarColorByName(conv.name) }"
      >
        {{ getInitials(conv.name) }}
      </div>

      <!-- Online status dot -->
      <span
        v-if="conv.online && conv.type !== 'channel' && conv.type !== 'group' && conv.type !== 'announcement'"
        class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full shadow-2xs"
      />
    </div>

    <!-- Content (pointer-events-none so text clicks directly bubble to root draggable card) -->
    <div class="flex-1 min-w-0 pointer-events-none">
      <!-- Top Row: Name + Badges + Time (Time placed at the far right edge) -->
      <div class="flex items-center justify-between gap-2 mb-1">
        <div class="flex items-center gap-1.5 min-w-0 flex-1">
          <h4
            class="text-[13.5px] truncate leading-snug"
            :class="[
              isUnread
                ? 'text-slate-900 dark:text-white font-bold'
                : isSelected
                ? 'text-teal-950 dark:text-teal-100 font-bold'
                : 'text-slate-800 dark:text-slate-100 font-semibold'
            ]"
          >
            {{ conv.name }}
          </h4>

          <!-- Pin indicator -->
          <span v-if="isPinned" title="Pinned" class="text-teal-600 dark:text-teal-400 shrink-0">
            <svg class="w-3.5 h-3.5 fill-teal-500 text-teal-500" viewBox="0 0 24 24">
              <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z" />
            </svg>
          </span>

          <!-- Favorite indicator -->
          <span v-if="isFavorite" title="Favorite" class="text-amber-500 shrink-0">
            <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24">
              <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
            </svg>
          </span>

          <!-- Channel tags -->
          <span
            v-if="isPrivate"
            class="text-[9.5px] font-semibold px-1.5 py-0.5 rounded bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400 shrink-0"
          >
            🔒 Private
          </span>
          <span
            v-else-if="conv.type === 'channel'"
            class="text-[9.5px] font-semibold px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-300 shrink-0"
          >
            Channel
          </span>
          <span
            v-else-if="conv.type === 'announcement'"
            class="text-[9.5px] font-semibold px-1.5 py-0.5 rounded bg-amber-50 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300 shrink-0"
          >
            Official
          </span>
        </div>

        <!-- Timestamp (at the far right / pinaka last) -->
        <span
          v-if="conv.time"
          class="text-[11px] shrink-0 font-medium text-right ml-auto"
          :class="isUnread ? 'text-teal-600 dark:text-teal-400 font-bold' : isSelected ? 'text-teal-700 dark:text-teal-300' : 'text-slate-400 dark:text-slate-400'"
        >
          {{ conv.time }}
        </span>
      </div>

      <!-- Bottom Row: Status Checks + Thread Indicator + Preview Text + Unread Badge -->
      <div class="flex items-center justify-between gap-1.5">
        <div class="flex items-center min-w-0 flex-1 text-[12.5px]">
          <!-- Sent checks -->
          <span v-if="conv.lastMessageSent" class="mr-1 shrink-0 flex items-center">
            <svg
              v-if="conv.lastMessageRead"
              class="w-3.5 h-3.5 text-indigo-500 dark:text-indigo-400"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l4 4 9.5-9.5M8.5 12.75l4 4 7.5-7.5" />
            </svg>
            <svg
              v-else
              class="w-3.5 h-3.5 text-slate-400 dark:text-slate-500"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
          </span>

          <!-- Thread badge -->
          <span
            v-if="isThread"
            class="mr-1.5 px-1.5 py-0.5 rounded bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 text-[9.5px] font-semibold shrink-0 flex items-center gap-0.5"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a5 5 0 015 5v2m0 0l-3-3m3 3l3-3" />
            </svg>
            Thread
          </span>

          <!-- Preview Snippet -->
          <p
            class="truncate leading-snug"
            :class="[
              isUnread
                ? 'text-slate-900 dark:text-slate-100 font-semibold'
                : isSelected
                ? 'text-slate-700 dark:text-slate-200'
                : 'text-slate-500 dark:text-slate-400'
            ]"
          >
            <span v-if="conv.lastMessageSent" class="text-slate-400 dark:text-slate-500 font-normal">You: </span>
            {{ getPreview(conv) }}
          </p>
        </div>

        <!-- Unread Badge on the right -->
        <span
          v-if="isUnread"
          class="min-w-4.5 h-4.5 px-1 bg-teal-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow-xs shrink-0 pointer-events-none ml-2"
        >
          {{ conv.unreadCount && conv.unreadCount > 1 ? String(conv.unreadCount) : '' }}
        </span>
      </div>
    </div>

    <!-- Hover Floating Quick Actions (Pin, Favorite, Move Section) -->
    <div
      class="absolute right-2 top-1/2 -translate-y-1/2 opacity-0 group-hover:opacity-100 pointer-events-none group-hover:pointer-events-auto flex items-center gap-0.5 bg-white/95 dark:bg-slate-800/95 shadow-md backdrop-blur-xs rounded-lg p-0.5 border border-slate-200/80 dark:border-slate-700/80 transition-all z-10"
      @click.stop
    >
      <!-- Pin button -->
      <button
        type="button"
        :title="isPinned ? 'Unpin' : 'Pin'"
        @click.stop="$emit('toggle-pin', conv.id)"
        class="p-1 rounded-md text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      >
        <svg
          class="w-3.5 h-3.5"
          :class="isPinned ? 'fill-teal-500 text-teal-500' : 'fill-none'"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z" />
        </svg>
      </button>

      <!-- Favorite button -->
      <button
        type="button"
        :title="isFavorite ? 'Remove favorite' : 'Add to favorites'"
        @click.stop="$emit('toggle-favorite', conv.id)"
        class="p-1 rounded-md text-slate-400 hover:text-amber-500 dark:hover:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      >
        <svg
          class="w-3.5 h-3.5"
          :class="isFavorite ? 'fill-amber-400 text-amber-400' : 'fill-none'"
          viewBox="0 0 24 24"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
        </svg>
      </button>

      <!-- Move to Section button (public channels only) -->
      <button
        v-if="!isPrivate && (conv.type === 'channel' || conv.type === 'group' || conv.type === 'announcement')"
        type="button"
        title="Move to section"
        @click.stop="$emit('move-section', conv)"
        class="p-1 rounded-md text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors cursor-pointer"
      >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import {
  formatLatestMessagePreview,
  getMessageInitials,
  getAvatarColorByName,
} from '../utils/messages.utils';
import type { MessageConversation } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    conv: MessageConversation;
    isSelected?: boolean;
    isPinned?: boolean;
    isFavorite?: boolean;
    isDraggable?: boolean;
    isBeingDragged?: boolean;
  }>(),
  {
    isSelected: false,
    isPinned: false,
    isFavorite: false,
    isDraggable: false,
    isBeingDragged: false,
  }
);

const emit = defineEmits<{
  (e: 'select', conv: MessageConversation): void;
  (e: 'toggle-pin', id: number): void;
  (e: 'toggle-favorite', id: number): void;
  (e: 'move-section', conv: MessageConversation): void;
  (e: 'dragstart', event: DragEvent, conv: MessageConversation): void;
  (e: 'dragend', event: DragEvent): void;
}>();

const isPrivate = computed(() => {
  return (
    (props.conv.type === 'channel' || props.conv.type === 'group') &&
    Boolean(props.conv.isPrivate || props.conv.is_private)
  );
});

const isThread = computed(() => {
  return Boolean(
    props.conv.isThreadReply ||
      props.conv.lastMessageIsThread ||
      props.conv.last_message_is_thread
  );
});

const isUnread = computed(() => {
  return Boolean(props.conv.unread || (props.conv.unreadCount && props.conv.unreadCount > 0));
});

const getInitials = (name?: string) => getMessageInitials(name || '?');
const getPreview = (conv: MessageConversation) => formatLatestMessagePreview(conv);

const onDragStart = (e: DragEvent) => {
  if (!props.isDraggable) {
    e.preventDefault();
    return;
  }
  emit('dragstart', e, props.conv);
};

const onDragEnd = (e: DragEvent) => {
  emit('dragend', e);
};

const onClick = () => {
  if (props.isBeingDragged) return;
  emit('select', props.conv);
};
</script>
