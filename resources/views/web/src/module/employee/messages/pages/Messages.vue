<template>
  <div class="relative flex flex-col h-full overflow-hidden bg-white dark:bg-slate-900">
    <!-- Global loading overlay -->
    <LoadingState :is-visible="isLoading" message="Loading conversations..." />

    <!-- ── 3-Column Desktop Layout (Unified Docked Panels) ──── -->
    <div class="flex-1 min-h-0 flex overflow-hidden">
      <!-- 1. Left Column: Chats Sidebar (Resizable on Desktop) -->
      <div
        ref="sidebarRef"
        class="w-full shrink-0 min-h-0 h-full flex flex-col border-r border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800"
        :class="{ 'hidden lg:flex': activeConversation, 'transition-all duration-200': !isDraggingLeft }"
        :style="isDesktop ? { width: `${sidebarWidth}px`, minWidth: '240px', maxWidth: '520px' } : {}"
      >
        <MessagesSidebar
          :search-query="searchQuery"
          :active-conversation="activeConversation"
          :filtered-conversations="filteredConversations"
          :announcements-list="announcementsList"
          :channels-list="channelsList"
          :dms-list="dmsList"
          :custom-sections="customSections"
          @update:search-query="searchQuery = $event"
          @select="selectConversation"
          @new-conversation="showNewMessageModal = true"
          @save-section="saveChannelSection"
          @delete-section="deleteChannelSection"
          @move-channel="moveChannelToSection"
        />
      </div>

      <!-- Left Draggable Splitter Handle (Resize Message List) -->
      <div
        @mousedown="startResizeLeft"
        @touchstart.passive="startResizeLeftTouch"
        @dblclick="sidebarWidth = 320"
        class="hidden lg:flex w-0 relative shrink-0 z-30 cursor-col-resize select-none"
        title="Drag to resize message list (Double-click to reset)"
      >
        <!-- Overlay hit area centered over the border line with 0px layout gap -->
        <div
          class="absolute inset-y-0 -left-1.5 w-3 flex items-center justify-center group hover:bg-teal-500/20 active:bg-teal-500/30 transition-colors"
          :class="{ 'bg-teal-500/30': isDraggingLeft }"
        >
          <div
            class="w-0.5 h-8 rounded-full transition-colors"
            :class="isDraggingLeft ? 'bg-teal-500' : 'bg-transparent group-hover:bg-teal-400 dark:group-hover:bg-teal-400'"
          ></div>
        </div>
      </div>

      <!-- 2. Center Column: Workplace Conversation Area (Flex-1) -->
      <div
        v-if="activeConversation"
        class="flex-1 min-h-0 h-full flex flex-col bg-white dark:bg-slate-900 min-w-0 overflow-hidden"
      >
        <!-- Center Chat Header -->
        <div class="h-16 px-4 border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 flex items-center justify-between shrink-0">
          <!-- Back button (mobile) & Participant Details -->
          <div class="flex items-center gap-3 min-w-0">
            <!-- Mobile back button -->
            <button
              type="button"
              @click="activeConversation = null"
              class="lg:hidden p-1.5 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg cursor-pointer"
            >
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
              </svg>
            </button>

            <!-- Avatar -->
            <div class="relative shrink-0">
              <div
                v-if="activeConversation.avatar"
                class="w-9 h-9 rounded-full overflow-hidden shadow-xs ring-1 ring-slate-200/60 dark:ring-slate-700"
              >
                <img :src="activeConversation.avatar" :alt="activeConversation.name" class="w-full h-full object-cover" />
              </div>
              <div
                v-else
                class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs text-white shadow-xs"
                :class="activeConversation.type === 'channel' ? 'bg-indigo-600' : getAvatarBgClass(activeConversation.id)"
              >
                <span v-if="activeConversation.type === 'channel'">#</span>
                <span v-else>{{ getInitials(activeConversation.name) }}</span>
              </div>
              <span
                v-if="activeConversation.online && activeConversation.type !== 'channel'"
                class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border border-white dark:border-slate-800 rounded-full"
              ></span>
            </div>

            <!-- Title & Status Subtitle -->
            <div class="min-w-0">
              <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">
                  {{ activeConversation.name }}
                </h3>
                <span
                  v-if="activeConversation.role === 'manager'"
                  class="text-[9px] font-bold uppercase px-1.5 py-0.2 rounded-md bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300"
                >
                  Manager Only
                </span>
              </div>
              <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
                {{ activeConversation.type === 'channel' ? `${activeConversation.members_count || 'Team'} members` : (activeConversation.online ? 'Active now' : 'Offline') }}
              </p>
            </div>
          </div>

          <!-- Header Right Actions: Call, Video, Info Toggle (i) -->
          <div class="flex items-center gap-1.5 shrink-0">
            <!-- Mock Phone Call -->
            <button
              type="button"
              @click="mockAction('Audio call')"
              title="Start voice call"
              class="p-2 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
              </svg>
            </button>

            <!-- Mock Video Call -->
            <button
              type="button"
              @click="mockAction('Video call')"
              title="Start video call"
              class="p-2 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
            </button>

            <div class="w-px h-4 bg-slate-200 dark:bg-slate-700 mx-1"></div>

            <!-- Info Toggle Button (i) -->
            <button
              type="button"
              @click="toggleChatInfoPanel"
              title="Conversation details"
              class="p-2 rounded-xl transition-all cursor-pointer flex items-center justify-center"
              :class="(showChatInfoPanel || activeThreadRoot)
                ? 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 ring-1 ring-teal-500/20'
                : 'text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60'"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Center Feed Body -->
        <MessageFeed
          ref="feedRef"
          :messages="chatMessages"
          :is-loading="isMessagesLoading"
          :is-typing="isTyping"
          :typing-user="typingUser"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :seen-receipts="seenReceipts"
          @toggle-reaction="toggleReaction"
          @open-thread="openThread"
          @edit-message="(msg) => { editingMessage = msg; messageInput = msg.text; }"
          @delete-message="deleteMessage"
          @scroll-bottom="markActiveAsRead"
        />

        <!-- Shown while the feed is a window around a search hit rather than the newest messages -->
        <div
          v-if="isViewingOlderWindow"
          class="mx-4 mb-2 flex items-center justify-between gap-3 rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs text-teal-800 dark:border-teal-500/30 dark:bg-teal-500/10 dark:text-teal-200"
        >
          <span>You're viewing older messages.</span>
          <button type="button" class="font-semibold underline cursor-pointer" @click="reloadLatestMessages">
            Jump to latest
          </button>
        </div>

        <!-- Center Composer Footer -->
        <MessageComposer
          v-model="messageInput"
          :conversation-id="activeConversation?.id"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :replying-to="replyingTo"
          :editing-message="editingMessage"
          :attachments="attachments"
          @send="handleSendMessage"
          @cancel-reply="replyingTo = null"
          @cancel-edit="editingMessage = null; messageInput = ''"
          @add-attachment="addMockAttachment"
          @remove-attachment="removeAttachment"
        />
      </div>

      <!-- Empty State when No Conversation is Selected (Desktop) -->
      <div
        v-else
        class="hidden lg:flex flex-1 min-h-0 h-full flex-col items-center justify-center bg-slate-50/50 dark:bg-slate-900/50 p-8 text-center text-slate-400"
      >
        <div class="w-16 h-16 rounded-3xl bg-teal-50 dark:bg-teal-950/40 text-teal-500 flex items-center justify-center mb-4 shadow-sm">
          <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 dark:text-slate-200 mb-1">
          Select a chat to begin
        </h3>
        <p class="text-xs text-slate-400 max-w-sm">
          Pick a conversation from the left sidebar or start a new thread to communicate with your team.
        </p>
      </div>

      <!-- Right Draggable Splitter Handle (Resize Details / Thread Panel) -->
      <div
        v-if="activeConversation && (showChatInfoPanel || activeThreadRoot)"
        @mousedown="startResizeRight"
        @touchstart.passive="startResizeRightTouch"
        @dblclick="rightPanelWidth = 340"
        class="hidden xl:flex w-0 relative shrink-0 z-30 cursor-col-resize select-none"
        title="Drag to resize details panel (Double-click to reset)"
      >
        <!-- Overlay hit area centered over the border line with 0px layout gap -->
        <div
          class="absolute inset-y-0 -left-1.5 w-3 flex items-center justify-center group hover:bg-teal-500/20 active:bg-teal-500/30 transition-colors"
          :class="{ 'bg-teal-500/30': isDraggingRight }"
        >
          <div
            class="w-0.5 h-8 rounded-full transition-colors"
            :class="isDraggingRight ? 'bg-teal-500' : 'bg-transparent group-hover:bg-teal-400 dark:group-hover:bg-teal-400'"
          ></div>
        </div>
      </div>

      <!-- Mobile / Tablet Backdrop for Conversation Details & Thread Panel -->
      <Transition
        enter-active-class="transition-opacity duration-200"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-200"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div
          v-if="activeConversation && (showChatInfoPanel || activeThreadRoot)"
          class="fixed top-14 md:top-16 bottom-0 inset-x-0 bg-slate-900/40 backdrop-blur-xs z-25 xl:hidden"
          @click="closeAllRightPanels"
        />
      </Transition>

      <!-- 3. Right Column: Collapsible Details & Info Accordion Panel (Resizable on Desktop) -->
      <div
        ref="rightPanelRef"
        v-if="activeConversation && (showChatInfoPanel || activeThreadRoot)"
        class="fixed top-14 md:top-16 bottom-0 right-0 z-30 w-full sm:w-96 xl:static xl:top-auto xl:bottom-auto shrink-0 min-h-0 h-[calc(100dvh-3.5rem)] md:h-[calc(100dvh-4rem)] xl:h-full flex flex-col bg-white dark:bg-slate-800 border-l border-slate-200/80 dark:border-slate-700/80 shadow-2xl xl:shadow-none overflow-hidden"
        :class="{ 'transition-all duration-200': !isDraggingRight }"
        :style="isDesktop ? { width: `${rightPanelWidth}px`, minWidth: '280px', maxWidth: '560px' } : {}"
      >
        <ChatInfoAccordion
          :conversation="activeConversation"
          :active-linked-ticket="activeLinkedTicket"
          :messages="chatMessages"
          :active-thread-root="activeThreadRoot"
          :thread-replies="threadReplies"
          :is-thread-loading="isThreadLoading"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          @close="closeAllRightPanels"
          @view-profile="(id?: number) => { if (id) viewEmployeeProfile(id); }"
          @close-thread="closeThread"
          @send-thread-reply="(text, broadcast, mentions) => sendThreadReply(text, broadcast, [], mentions)"
          @toggle-reaction="toggleReaction"
        />
      </div>
    </div>

    <!-- New Message Recipient Selection Modal -->
    <Modal :show="showNewMessageModal" @close="showNewMessageModal = false" dialog-class="max-w-md">
      <div class="p-5">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700">
          <h3 class="text-sm font-bold text-slate-900 dark:text-white">New Message</h3>
          <button @click="showNewMessageModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div class="mt-3">
          <input
            v-model="recipientSearch"
            type="text"
            placeholder="Search colleagues by name or department..."
            class="w-full px-3 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40"
          />
        </div>

        <div class="mt-3 max-h-60 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/40">
          <button
            v-for="rec in filteredRecipients"
            :key="rec.id"
            @click="startNewConversation(rec)"
            class="w-full text-left p-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/50 rounded-xl flex items-center gap-3 transition-colors cursor-pointer"
          >
            <div class="w-8 h-8 rounded-full bg-teal-500 flex items-center justify-center text-white font-bold text-xs shadow-xs">
              {{ getInitials(rec.name) }}
            </div>
            <div class="min-w-0 flex-1">
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate">{{ rec.name }}</p>
              <p class="text-[10px] text-slate-400 truncate">{{ rec.department || 'Employee' }}</p>
            </div>
          </button>
        </div>
      </div>
    </Modal>

    <!-- Employee Profile Modal -->
    <Modal :show="showProfileModal" @close="showProfileModal = false" dialog-class="max-w-md">
      <div v-if="selectedProfile" class="p-6 text-center">
        <div class="w-20 h-20 mx-auto rounded-full bg-teal-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg mb-3">
          {{ getInitials(selectedProfile.name) }}
        </div>
        <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ selectedProfile.name }}</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ selectedProfile.job_title || 'Employee' }}</p>

        <div class="mt-5 text-left bg-slate-50 dark:bg-slate-700/40 rounded-2xl p-4 space-y-2.5 text-xs">
          <div class="flex justify-between">
            <span class="text-slate-400">Department</span>
            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ selectedProfile.department || 'Operations' }}</span>
          </div>
          <div class="flex justify-between">
            <span class="text-slate-400">Email</span>
            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ selectedProfile.email || '—' }}</span>
          </div>
        </div>

        <button
          @click="showProfileModal = false"
          class="mt-6 w-full py-2 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 rounded-xl text-xs font-bold transition-colors cursor-pointer"
        >
          Close
        </button>
      </div>
    </Modal>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import MessagesSidebar from '../components/MessagesSidebar.vue';
import MessageFeed from '../components/feed/MessageFeed.vue';
import MessageComposer from '../components/composer/MessageComposer.vue';
import ChatInfoAccordion from '../components/info/ChatInfoAccordion.vue';
import { useMessages } from '../composables/useMessages';
import { useMessagesNavigation } from '../composables/useMessagesNavigation';
import { getMessageInitials, getMessageAvatarColor } from '../utils/messages.utils';

const toast = useToast();
const route = useRoute();
const router = useRouter();

const currentUserId = ref<number | null>(null);
const currentUserName = ref<string>('');
const feedRef = ref<any>(null);

// ─── Draggable Resizing for Sidebar & Right Panel ─────────────────────────────
const sidebarRef = ref<HTMLElement | null>(null);
const rightPanelRef = ref<HTMLElement | null>(null);

const sidebarWidth = ref<number>(
  parseInt(localStorage.getItem('messages_sidebar_width') || '320', 10)
);
const rightPanelWidth = ref<number>(
  parseInt(localStorage.getItem('messages_right_panel_width') || '340', 10)
);

const isDraggingLeft = ref(false);
const isDraggingRight = ref(false);
const isDesktop = ref(typeof window !== 'undefined' ? window.innerWidth >= 1024 : true);

const handleWindowResize = () => {
  isDesktop.value = window.innerWidth >= 1024;
};

// Left Sidebar Drag
const startResizeLeft = (e: MouseEvent) => {
  e.preventDefault();
  isDraggingLeft.value = true;
  document.body.style.cursor = 'col-resize';
  document.body.style.userSelect = 'none';

  const startX = e.clientX;
  const startWidth = sidebarRef.value ? sidebarRef.value.offsetWidth : sidebarWidth.value;

  const onMouseMove = (moveEvent: MouseEvent) => {
    const deltaX = moveEvent.clientX - startX;
    const newWidth = Math.max(240, Math.min(520, startWidth + deltaX));
    sidebarWidth.value = newWidth;
  };

  const onMouseUp = () => {
    isDraggingLeft.value = false;
    document.body.style.cursor = '';
    document.body.style.userSelect = '';
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
    try {
      localStorage.setItem('messages_sidebar_width', String(sidebarWidth.value));
    } catch {}
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
};

const startResizeLeftTouch = (e: TouchEvent) => {
  if (!e.touches[0]) return;
  isDraggingLeft.value = true;
  const startX = e.touches[0].clientX;
  const startWidth = sidebarRef.value ? sidebarRef.value.offsetWidth : sidebarWidth.value;

  const onTouchMove = (moveEvent: TouchEvent) => {
    if (!moveEvent.touches[0]) return;
    const deltaX = moveEvent.touches[0].clientX - startX;
    const newWidth = Math.max(240, Math.min(520, startWidth + deltaX));
    sidebarWidth.value = newWidth;
  };

  const onTouchEnd = () => {
    isDraggingLeft.value = false;
    window.removeEventListener('touchmove', onTouchMove);
    window.removeEventListener('touchend', onTouchEnd);
    try {
      localStorage.setItem('messages_sidebar_width', String(sidebarWidth.value));
    } catch {}
  };

  window.addEventListener('touchmove', onTouchMove);
  window.addEventListener('touchend', onTouchEnd);
};

// Right Panel Drag
const startResizeRight = (e: MouseEvent) => {
  e.preventDefault();
  isDraggingRight.value = true;
  document.body.style.cursor = 'col-resize';
  document.body.style.userSelect = 'none';

  const startX = e.clientX;
  const startWidth = rightPanelRef.value ? rightPanelRef.value.offsetWidth : rightPanelWidth.value;

  const onMouseMove = (moveEvent: MouseEvent) => {
    const deltaX = moveEvent.clientX - startX;
    const newWidth = Math.max(280, Math.min(560, startWidth - deltaX));
    rightPanelWidth.value = newWidth;
  };

  const onMouseUp = () => {
    isDraggingRight.value = false;
    document.body.style.cursor = '';
    document.body.style.userSelect = '';
    window.removeEventListener('mousemove', onMouseMove);
    window.removeEventListener('mouseup', onMouseUp);
    try {
      localStorage.setItem('messages_right_panel_width', String(rightPanelWidth.value));
    } catch {}
  };

  window.addEventListener('mousemove', onMouseMove);
  window.addEventListener('mouseup', onMouseUp);
};

const startResizeRightTouch = (e: TouchEvent) => {
  if (!e.touches[0]) return;
  isDraggingRight.value = true;
  const startX = e.touches[0].clientX;
  const startWidth = rightPanelRef.value ? rightPanelRef.value.offsetWidth : rightPanelWidth.value;

  const onTouchMove = (moveEvent: TouchEvent) => {
    if (!moveEvent.touches[0]) return;
    const deltaX = moveEvent.touches[0].clientX - startX;
    const newWidth = Math.max(280, Math.min(560, startWidth - deltaX));
    rightPanelWidth.value = newWidth;
  };

  const onTouchEnd = () => {
    isDraggingRight.value = false;
    window.removeEventListener('touchmove', onTouchMove);
    window.removeEventListener('touchend', onTouchEnd);
    try {
      localStorage.setItem('messages_right_panel_width', String(rightPanelWidth.value));
    } catch {}
  };

  window.addEventListener('touchmove', onTouchMove);
  window.addEventListener('touchend', onTouchEnd);
};

const {
  conversations,
  activeConversation,
  chatMessages,
  recipients,
  messageInput,
  isLoading,
  isMessagesLoading,
  isTyping,
  typingUser,
  showNewMessageModal,
  searchQuery,
  recipientSearch,
  filteredConversations,
  filteredRecipients,
  channelsList,
  dmsList,
  announcementsList,
  selectConversation,
  startNewConversation,
  handleSendMessage,
  fetchConversations,
  isViewingOlderWindow,
  reloadLatestMessages,

  attachments,
  addMockAttachment,
  removeAttachment,
  replyingTo,
  editingMessage,

  showTicketPanel,
  activeLinkedTicket,
  showChatInfoPanel,
  toggleChatInfoPanel,

  activeThreadRoot,
  threadReplies,
  isThreadLoading,
  openThread,
  closeThread,
  sendThreadReply,

  seenReceipts,

  showProfileModal,
  selectedProfile,
  viewEmployeeProfile,

  toggleReaction,
  deleteMessage,
  markActiveAsRead,

  customSections,
  saveChannelSection,
  deleteChannelSection,
  moveChannelToSection,
} = useMessages();

const { registerPage } = useMessagesNavigation();

const closeAllRightPanels = () => {
  showChatInfoPanel.value = false;
  closeThread();
};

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

const mockAction = (name: string) => {
  toast.info(`${name} is currently a preview feature.`, { timeout: 2000 });
};

// Scrolls to a message of the open conversation and flashes it. The row only exists once the feed has rendered the
// freshly loaded window, so this retries for about a second.
const scrollToTargetMessage = (messageId: string | number) => {
  const tryScroll = (attempts = 0) => {
    const el = document.getElementById(`message-${messageId}`);
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      el.classList.add('bg-teal-500/25', 'rounded-xl', 'transition-all', 'duration-500');
      setTimeout(() => {
        el.classList.remove('bg-teal-500/25');
      }, 2500);
    } else if (attempts < 5) {
      setTimeout(() => tryScroll(attempts + 1), 200);
    } else {
      // Thread replies are not rows of the main feed, so a search hit can point at a message that is not there.
      toast.info('That message is not in the main conversation view (it may be a thread reply).', { timeout: 3000 });
    }
  };
  setTimeout(() => tryScroll(0), 250);
};

// One entry point for "open this conversation, optionally on a message". The navbar search bar reaches it through
// useMessagesNavigation, and the ?conversation_id=&target_message_id= route query goes through it as well.
const openConversationAt = async (conversationId: number, messageId: number | null = null) => {
  const findConversation = () => (conversations.value || []).find((c) => Number(c.id) === Number(conversationId));

  let target = findConversation();
  if (!target) {
    // Just created or just joined: the sidebar list does not have it yet.
    await fetchConversations();
    target = findConversation();
  }
  if (!target) {
    toast.error('Conversation not found');
    return;
  }

  if (messageId === null) {
    if (activeConversation.value?.id !== target.id) await selectConversation(target);
    return;
  }

  const alreadyLoaded =
    activeConversation.value?.id === target.id &&
    chatMessages.value.some((m) => Number(m.id) === Number(messageId));
  if (!alreadyLoaded) await selectConversation(target, { aroundMessageId: messageId });
  scrollToTargetMessage(messageId);
};

const hasInitialRestored = ref(false);

// Auto-select conversation:
// 1. From route.query.conversation_id
// 2. Or restore from localStorage ('messages_last_active_conversation_id')
// 3. Fallback to first available conversation on desktop so it never stays empty
watch(
  () => [route.query.conversation_id, conversations.value],
  ([convId, convList]) => {
    if (!Array.isArray(convList) || convList.length === 0) return;

    // 1. If explicit conversation_id is present in query, prioritize it
    if (convId) {
      const target = (convList as any[]).find(
        (c: any) => c && typeof c === 'object' && String(c.id) === String(convId)
      );
      if (target) {
        const targetMessageId = route.query.target_message_id ? Number(route.query.target_message_id) : null;
        if (targetMessageId) {
          void openConversationAt(target.id, targetMessageId);
        } else if (activeConversation.value?.id !== target.id) {
          selectConversation(target);
        }
        hasInitialRestored.value = true;
        router.replace({ query: {} }).catch(() => {});
        return;
      }
    }

    // 2. Initial restore from localStorage or fallback on desktop
    if (!hasInitialRestored.value && !activeConversation.value) {
      let savedId: string | null = null;
      try {
        savedId = localStorage.getItem('messages_last_active_conversation_id');
      } catch {}

      let target: any = null;
      if (savedId) {
        target = (convList as any[]).find(
          (c: any) => c && typeof c === 'object' && String(c.id) === String(savedId)
        );
      }

      // 3. Fallback to first conversation on desktop if no saved one was found
      if (!target && isDesktop.value && convList.length > 0) {
        target = convList[0];
      }

      if (target) {
        selectConversation(target);
      }
      hasInitialRestored.value = true;
    }
  },
  { immediate: true }
);

// Persist active conversation to localStorage without exposing internal IDs in the URL bar
watch(
  () => activeConversation.value?.id,
  (newId) => {
    if (newId) {
      try {
        localStorage.setItem('messages_last_active_conversation_id', String(newId));
      } catch {}
    }
  }
);

let unregisterPage: (() => void) | null = null;

onMounted(async () => {
  window.addEventListener('resize', handleWindowResize);
  unregisterPage = registerPage({ conversations, currentUserId, openConversation: openConversationAt });
  try {
    if (window.http) {
      const res = await window.http.get('api/account');
      currentUserId.value = res.data?.id ?? null;
      currentUserName.value = res.data?.fullname || '';
    }
  } catch {}
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', handleWindowResize);
  unregisterPage?.();
});
</script>
