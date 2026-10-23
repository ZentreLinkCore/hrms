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
        <!-- Center Chat Header (mobapp ChatHeader) -->
        <ConversationHeader
          :conversation="activeConversation"
          :info-active="showChatInfoPanel || !!activeThreadRoot"
          @back="activeConversation = null"
          @toggle-info="toggleChatInfoPanel"
          @call="(kind) => mockAction(kind === 'video' ? 'Video call' : 'Audio call')"
        />

        <!-- Center Feed Body -->
        <MessageFeed
          ref="feedRef"
          :messages="chatMessages"
          :is-loading="isMessagesLoading"
          :load-error="messagesLoadError"
          :is-typing="isTyping"
          :typing-user="typingUser"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :read-receipts="readReceipts"
          :unread-divider-id="unreadDividerId"
          :has-older="hasOlderMessages"
          :is-loading-older="isLoadingOlder"
          :actions="feedActions"
          :conversation-id="activeConversation.id"
          :conversation-type="activeConversation.type"
          :conversation-name="activeConversation.name"
          :fetch-seen-by="fetchSeenBy"
          @toggle-reaction="toggleReaction"
          @open-thread="openThread"
          @edit-message="startEditing"
          @delete-message="deleteMessage"
          @reply="startReply"
          @pin="togglePin"
          @forward="openForward"
          @jump-to-message="jumpToMessage"
          @view-thread="viewOriginalThread"
          @scroll-bottom="markActiveAsRead"
          @load-older="loadOlderMessages"
          @retry="retryLoadMessages"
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

        <!-- Center Composer Footer, or the reason the viewer cannot post -->
        <ConversationReadOnlyBar
          v-if="readOnlyReason"
          :reason="readOnlyReason"
          :conversation-name="activeConversation.name"
        />
        <MessageComposer
          v-else
          v-model="messageInput"
          :conversation-id="activeConversation?.id"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :replying-to="replyingTo"
          :editing-message="editingMessage"
          :attachments="attachments"
          :linked-ticket="composerLinkedTicket"
          :pending-tickets="pendingTickets"
          :is-loading-tickets="isLoadingTickets"
          @send="handleSendMessage"
          @cancel-reply="replyingTo = null"
          @cancel-edit="editingMessage = null; messageInput = ''"
          @add-attachment="addMockAttachment"
          @remove-attachment="removeAttachment"
          @link-ticket="linkComposerTicket"
          @cancel-linked-ticket="composerLinkedTicket = null"
          @request-tickets="loadPendingTickets"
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
          class="fixed top-0 lg:top-16 bottom-0 inset-x-0 bg-slate-900/40 backdrop-blur-xs z-25 xl:hidden"
          @click="closeAllRightPanels"
        />
      </Transition>

      <!-- 3. Right Column: Collapsible Details & Info Accordion Panel (Resizable on Desktop) -->
      <div
        ref="rightPanelRef"
        v-if="activeConversation && (showChatInfoPanel || activeThreadRoot)"
        class="fixed top-0 lg:top-16 bottom-0 right-0 z-30 w-full sm:w-96 xl:static xl:top-auto xl:bottom-auto shrink-0 min-h-0 h-dvh lg:h-[calc(100dvh-4rem)] xl:h-full flex flex-col bg-white dark:bg-slate-800 border-l border-slate-200/80 dark:border-slate-700/80 shadow-2xl xl:shadow-none overflow-hidden"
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
          :thread-load-error="threadLoadError"
          :thread-focus-id="threadFocusId"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :thread-actions="threadActions"
          :read-only-reason="readOnlyReason"
          :fetch-seen-by="fetchSeenBy"
          :custom-sections="customSections"
          @close="closeAllRightPanels"
          @view-profile="(id?: number) => { if (id) viewEmployeeProfile(id); }"
          @close-thread="closeThread"
          @send-thread-reply="(text, broadcast, mentions) => sendThreadReply(text, broadcast, [], mentions)"
          @edit-reply="saveEditedMessage"
          @toggle-reaction="toggleReaction"
          @delete-message="deleteMessage"
          @pin="togglePin"
          @retry-thread="retryThread"
          @jump-to-message="jumpToMessage"
          @create-channel-with-user="handleCreateChannelWithUser"
          @manage-channel="handleManageChannel"
          @leave-channel="handleLeaveChannel"
          @message-member="handleMessageMember"
          @add-members="handleAddMembers"
          @move-channel="moveChannelToSection"
          @archive-channel="handleArchiveChannel"
          @delete-channel="handleDeleteChannel"
        />
      </div>
    </div>

    <!-- Forward a message to other conversations -->
    <ForwardMessageModal
      :message="forwardingMessage"
      :conversations="conversations"
      :send="forwardMessageTo"
      @close="closeForward"
    />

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
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import MessagesSidebar from '../components/MessagesSidebar.vue';
import MessageFeed from '../components/feed/MessageFeed.vue';
import ConversationHeader from '../components/ConversationHeader.vue';
import ConversationReadOnlyBar from '../components/ConversationReadOnlyBar.vue';
import ForwardMessageModal from '../components/ForwardMessageModal.vue';
import MessageComposer from '../components/composer/MessageComposer.vue';
import ChatInfoAccordion from '../components/info/ChatInfoAccordion.vue';
import { useMessages } from '../composables/useMessages';
import { useMessagesNavigation } from '../composables/useMessagesNavigation';
import { flashMessageRow, formatAccountName, getMessageInitials, getMessageAvatarColor } from '../utils/messages.utils';
import { useMessagesApi } from '../api/messages.api';
import http from '@/app/axios/axiosInstance';
import type { MessageAction, MessageItem, SeenByEntry } from '../types/types.messages';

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
  hasOlderMessages,
  isLoadingOlder,
  loadOlderMessages,
  messagesLoadError,
  retryLoadMessages,
  unreadDividerId,
  readOnlyReason,
  togglePin,
  saveEditedMessage,
  forwardingMessage,
  openForward,
  closeForward,
  forwardMessageTo,

  attachments,
  addMockAttachment,
  removeAttachment,
  replyingTo,
  editingMessage,

  showTicketPanel,
  activeLinkedTicket,
  showChatInfoPanel,
  composerLinkedTicket,
  toggleChatInfoPanel,

  activeThreadRoot,
  threadReplies,
  isThreadLoading,
  threadLoadError,
  threadFocusId,
  openThread,
  retryThread,
  closeThread,
  sendThreadReply,

  readReceipts,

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

const messagesApi = useMessagesApi();

// What the viewer can do with a message here. Without a composer (archived, or an announcement channel they cannot
// post to) there is nothing to quote into or edit with.
const feedActions = computed<MessageAction[]>(() => {
  const all: MessageAction[] = ['react', 'reply', 'thread', 'copy', 'pin', 'forward', 'edit', 'copy_link', 'delete', 'seen_by'];
  return readOnlyReason.value ? all.filter((a) => a !== 'reply' && a !== 'edit') : all;
});

const threadActions = computed<MessageAction[]>(() => {
  const all: MessageAction[] = ['react', 'copy', 'pin', 'edit', 'delete', 'seen_by'];
  return readOnlyReason.value ? all.filter((a) => a !== 'edit') : all;
});

// Who has seen one message ("Seen by" in the actions menu). A reply is looked up inside its thread.
const fetchSeenBy = async (message: MessageItem): Promise<SeenByEntry[]> => {
  const conv = activeConversation.value;
  if (!conv) return [];
  const inThread = threadReplies.value.some((reply) => Number(reply.id) === Number(message.id));
  const rootId = inThread && activeThreadRoot.value ? Number(activeThreadRoot.value.id) : null;
  const res = await messagesApi.getMessageSeenReceipts(conv.id, Number(message.id), rootId);
  return Array.isArray(res?.seen_by) ? res.seen_by : [];
};

const startEditing = (message: MessageItem) => {
  replyingTo.value = null;
  editingMessage.value = message;
  messageInput.value = message.text;
};

// "Reply" quotes the message in the composer; sending it posts a broadcast reply that shows the quote in the feed
const startReply = (message: MessageItem) => {
  editingMessage.value = null;
  replyingTo.value = message;
};

const jumpToMessage = (messageId: number) => {
  if (activeConversation.value) openConversationAt(activeConversation.value.id, Number(messageId));
};

// "View thread" on a broadcast reply opens the thread it belongs to
const viewOriginalThread = async (message: MessageItem) => {
  const conv = activeConversation.value;
  const rootId = Number(message.threadRootId ?? message.reply_to_id ?? 0);
  if (!conv || !rootId) return;
  const findRoot = () => chatMessages.value.find((m) => Number(m.id) === rootId);
  if (!findRoot()) await openConversationAt(conv.id, rootId);
  const root = findRoot();
  // The thread opens on the reply the viewer came from, not on the root
  if (root) openThread(root, Number(message.id));
  else toast.info('The original message could not be found.', { timeout: 2500 });
};

const closeAllRightPanels = () => {
  showChatInfoPanel.value = false;
  closeThread();
};

// The viewer's own pending applications, for the composer's "Link a request" list. The dashboard
// query already shapes them (recent_applications); only pending ones can still be discussed.
const pendingTickets = ref<any[]>([]);
const isLoadingTickets = ref(false);
let hasLoadedTickets = false;

const loadPendingTickets = async () => {
  if (hasLoadedTickets || isLoadingTickets.value) return;
  isLoadingTickets.value = true;
  try {
    const res = await http.get('api/employee/dashboard');
    const rows = res.data?.data?.recent_applications ?? res.data?.recent_applications ?? [];
    pendingTickets.value = (Array.isArray(rows) ? rows : []).filter((t: any) => {
      const status = String(t?.status ?? '').toLowerCase().trim();
      return status === '0' || status === 'pending';
    });
    hasLoadedTickets = true;
  } catch (err) {
    console.error('Failed to load pending requests:', err);
  } finally {
    isLoadingTickets.value = false;
  }
};

// SendMessageHandler stores id / type / title / status off the linked_ticket payload, so a row
// from recent_applications is mapped onto those keys before it is attached.
const linkComposerTicket = (ticket: any) => {
  if (!ticket) return;
  composerLinkedTicket.value = {
    ...ticket,
    id: ticket.id,
    type: ticket.type,
    title: ticket.str_type || ticket.title || ticket.docnumber || `Request #${ticket.id}`,
    status: 'Pending',
  };
};

const handleCreateChannelWithUser = (userConv: any) => {
  showNewMessageModal.value = true;
  if (userConv?.name) {
    recipientSearch.value = userConv.name;
  }
};

const handleMessageMember = (member: any) => {
  if (!member) return;
  startNewConversation(member);
};

// ManageChannelModal has already saved the channel; this only folds the server's answer
// back into the open conversation and the sidebar list.
const handleManageChannel = async (updated: any) => {
  if (!updated?.id) return;
  if (activeConversation.value && String(activeConversation.value.id) === String(updated.id)) {
    Object.assign(activeConversation.value, updated);
  }
  const row = (conversations.value || []).find((c: any) => String(c.id) === String(updated.id));
  if (row) Object.assign(row, updated);
  await fetchConversations();
};

const handleLeaveChannel = async (channelId: number | string) => {
  try {
    if (currentUserId.value) {
      await http.delete(`api/employee/messages/conversations/${channelId}/members/${currentUserId.value}`);
    }
    toast.success('You left the channel');
    conversations.value = (conversations.value || []).filter((c: any) => String(c.id) !== String(channelId));
    if (String(activeConversation.value?.id) === String(channelId)) {
      activeConversation.value = null;
      closeAllRightPanels();
    }
  } catch (err: any) {
    console.error('Leave channel error:', err);
    toast.error('Failed to leave channel');
  }
};

const handleAddMembers = async ({ conversationId, memberIds }: { conversationId: number | string; memberIds: number[] }) => {
  try {
    await http.post(`api/employee/messages/conversations/${conversationId}/members`, {
      member_ids: memberIds,
    });
    toast.success('Members added successfully');
    await fetchConversations();
  } catch (err: any) {
    console.error('Add members error:', err);
    toast.error('Failed to add members');
  }
};

const handleArchiveChannel = async (channelId: number | string) => {
  try {
    const res = await http.post(`api/employee/messages/conversations/${channelId}/archive`);
    const isArchived = Boolean(res.data?.is_archived);
    toast.success(isArchived ? 'Channel archived' : 'Channel unarchived');
    if (activeConversation.value && String(activeConversation.value.id) === String(channelId)) {
      activeConversation.value.is_archived = isArchived;
      (activeConversation.value as any).isArchived = isArchived;
    }
    await fetchConversations();
  } catch (err: any) {
    const msg = err?.response?.data?.message || err?.message || 'Failed to archive channel';
    toast.error(msg);
  }
};

const handleDeleteChannel = async (channelId: number | string) => {
  try {
    await http.delete(`api/employee/messages/conversations/${channelId}`);
    toast.success('Channel deleted');
    conversations.value = (conversations.value || []).filter((c: any) => String(c.id) !== String(channelId));
    if (String(activeConversation.value?.id) === String(channelId)) {
      activeConversation.value = null;
      closeAllRightPanels();
    }
    await fetchConversations();
  } catch (err: any) {
    const msg = err?.response?.data?.message || err?.message || 'Failed to delete channel';
    toast.error(msg);
  }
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
      flashMessageRow(el);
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

// A reply that is not in the main feed (it lives only in its thread): the conversation opens on the thread's root
// and the thread opens on that reply.
const openThreadAt = async (conversationId: number, rootId: number, replyId: number) => {
  await openConversationAt(conversationId, rootId);
  if (Number(activeConversation.value?.id) !== Number(conversationId)) return;
  const root = chatMessages.value.find((m) => Number(m.id) === Number(rootId));
  if (root) openThread(root, Number(replyId));
};

const hasInitialRestored = ref(false);

/** Which chat the viewer had open, so a reload returns to it (and to the list when there was none). */
const LAST_CONVERSATION_KEY = 'messages_last_active_conversation_id';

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
        // Set by a shared message link to a reply that lives only in its thread
        const threadRootId = route.query.thread_root_id ? Number(route.query.thread_root_id) : null;
        if (targetMessageId && threadRootId) {
          void openThreadAt(target.id, threadRootId, targetMessageId);
        } else if (targetMessageId) {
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
        savedId = localStorage.getItem(LAST_CONVERSATION_KEY);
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

// Persist where the user is, so a reload comes back to it. On a phone the list and the open chat are
// two separate screens, so closing the chat has to clear the key as well — otherwise a reload from
// the list jumps straight back into the chat the user just backed out of.
watch(
  () => activeConversation.value?.id,
  (newId) => {
    try {
      if (newId) localStorage.setItem(LAST_CONVERSATION_KEY, String(newId));
      else localStorage.removeItem(LAST_CONVERSATION_KEY);
    } catch {}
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
      currentUserName.value = formatAccountName(res.data);
    }
  } catch {}
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', handleWindowResize);
  unregisterPage?.();
});
</script>
