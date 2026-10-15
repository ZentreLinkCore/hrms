<template>
  <!-- mousedown.prevent keeps the caret in the composer while a button is clicked (mobapp web toolbar) -->
  <div
    class="px-2 pt-1 pb-1.5 flex items-center gap-1 border-b border-slate-200/70 dark:border-slate-700/60 overflow-x-auto text-slate-500 dark:text-slate-400 select-none scrollbar-none"
    @mousedown.prevent
  >
    <!-- Bold -->
    <button
      type="button"
      @click="handleFormat('bold')"
      title="Bold (Ctrl+B / **)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.bold }"
    >
      <Bold class="w-4 h-4" :stroke-width="2.4" />
    </button>

    <!-- Italic -->
    <button
      type="button"
      @click="handleFormat('italic')"
      title="Italic (Ctrl+I / _)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.italic }"
    >
      <Italic class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Underline -->
    <button
      type="button"
      @click="handleFormat('underline')"
      title="Underline (Ctrl+U / <u>)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.underline }"
    >
      <Underline class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Strikethrough -->
    <button
      type="button"
      @click="handleFormat('strike')"
      title="Strikethrough (~~)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.strike }"
    >
      <Strikethrough class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Divider -->
    <div class="w-px h-4 bg-slate-200 dark:bg-slate-700 mx-1"></div>

    <!-- Link -->
    <button
      type="button"
      @click="handleFormat('link')"
      title="Insert link ([text](url))"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.link }"
    >
      <Link class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Numbered List -->
    <button
      type="button"
      @click="handleFormat('orderedList')"
      title="Numbered list"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.orderedList }"
    >
      <ListOrdered class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Bullet List -->
    <button
      type="button"
      @click="handleFormat('bulletList')"
      title="Bullet list"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.bulletList }"
    >
      <List class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Divider -->
    <div class="w-px h-4 bg-slate-200 dark:bg-slate-700 mx-1"></div>

    <!-- Quote -->
    <button
      type="button"
      @click="handleFormat('quote')"
      title="Quote (>)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.quote }"
    >
      <Quote class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Inline Code </> -->
    <button
      type="button"
      @click="handleFormat('code')"
      title="Inline code (`code`)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.code }"
    >
      <Code class="w-4 h-4" :stroke-width="2.2" />
    </button>

    <!-- Code Block [</>] -->
    <button
      type="button"
      @click="handleFormat('codeBlock')"
      title="Code block (```)"
      class="p-1.5 hover:text-slate-800 dark:hover:text-slate-100 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer flex items-center justify-center"
      :class="{ 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300': activeFormats?.codeBlock }"
    >
      <SquareCode class="w-4 h-4" :stroke-width="2.2" />
    </button>
  </div>
</template>

<script setup lang="ts">
import {
  Bold,
  Italic,
  Underline,
  Strikethrough,
  Link,
  ListOrdered,
  List,
  Quote,
  Code,
  SquareCode,
} from 'lucide-vue-next';

export type FormatActionType =
  | 'bold'
  | 'italic'
  | 'underline'
  | 'strike'
  | 'link'
  | 'orderedList'
  | 'bulletList'
  | 'quote'
  | 'code'
  | 'codeBlock';

defineProps<{
  activeFormats?: Partial<Record<FormatActionType, boolean>>;
}>();

const emit = defineEmits<{
  (e: 'format', type: FormatActionType): void;
}>();

const handleFormat = (type: FormatActionType) => {
  emit('format', type);
};
</script>
