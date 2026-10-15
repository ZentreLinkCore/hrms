<template>
  <div
    v-if="shouldShowDock"
    class="fixed bottom-0 right-4 z-50 flex items-end gap-3 pointer-events-none transition-all duration-300"
  >
    <!-- Docked Chat Windows (Active & Minimized) -->
    <template v-for="windowItem in dockedWindows" :key="windowItem.conversationId">
      <div class="pointer-events-auto">
        <FloatingChatWindow
          :conversation-id="windowItem.conversationId"
          :conversation="windowItem.conversation"
          :is-minimized="windowItem.isMinimized"
          :unread-count="windowItem.unreadCount"
        />
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import FloatingChatWindow from './FloatingChatWindow.vue';
import { useFloatingChat } from '../../composables/useFloatingChat';

const route = useRoute();
const { dockedWindows } = useFloatingChat();

// Automatically suppress floating chat dock when on /messages page to avoid duplicate views
const shouldShowDock = computed(() => {
  if (route.path.startsWith('/messages')) {
    return false;
  }
  return dockedWindows.value.length > 0;
});
</script>
