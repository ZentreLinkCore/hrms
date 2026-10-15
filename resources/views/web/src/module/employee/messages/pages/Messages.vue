<template>
  <div class="relative flex flex-col p-3 md:p-5 lg:p-6 gap-4 h-full overflow-hidden bg-slate-50 dark:bg-slate-900/50">
    <!-- Global loading overlay -->
    <LoadingState :is-visible="isLoading" message="Loading conversations..." />

    <!-- ── 3-Column Desktop Layout ──────────────────────────── -->
    <div class="flex-1 min-h-0 flex gap-4 overflow-hidden">
      <!-- 1. Left Column: Chats Sidebar (320px–360px) -->
      <div
        class="w-full lg:w-80 xl:w-88 shrink-0 min-h-0 h-full flex flex-col transition-all duration-200"
        :class="{ 'hidden lg:flex': activeConversation }"
      >
        <MessagesSidebar
          :search-query="searchQuery"
          :active-conversation="activeConversation"
          :filtered-conversations="filteredConversations"
          :announcements-list="announcementsList"
          :channels-list="channelsList"
          :dms-list="dmsList"
          @update:search-query="searchQuery = $event"
          @select="selectConversation"
          @new-conversation="showNewMessageModal = true"
        />
      </div>

      <!-- 2. Center Column: Workplace Slack-Style Conversation Area (Flex-1) -->
      <div
        v-if="activeConversation"
        class="flex-1 min-h-0 h-full flex flex-col bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden"
      >
        <!-- Center Chat Header -->
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-800/95 flex items-center justify-between shrink-0">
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
              :class="showChatInfoPanel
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
        <SlackMessageFeed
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

        <!-- Center Composer Footer -->
        <SlackMessageComposer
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
        class="hidden lg:flex flex-1 min-h-0 h-full flex-col items-center justify-center bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm p-8 text-center text-slate-400"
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

      <!-- 3. Right Column: Collapsible Details & Info Accordion Panel (320px–360px) -->
      <div
        v-if="activeConversation && showChatInfoPanel"
        class="hidden xl:flex w-80 2xl:w-88 shrink-0 min-h-0 h-full flex-col bg-white dark:bg-slate-800/95 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 overflow-hidden transition-all duration-200"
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
          @close="showChatInfoPanel = false"
          @view-profile="viewEmployeeProfile"
          @close-thread="closeThread"
          @send-thread-reply="sendThreadReply"
          @toggle-reaction="toggleReaction"
        />
      </div>
    </div>

    <!-- New Message Recipient Selection Modal -->
    <Modal :show="showNewMessageModal" @close="showNewMessageModal = false" max-width="md">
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
    <Modal :show="showProfileModal" @close="showProfileModal = false" max-width="md">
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
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import MessagesSidebar from '../components/MessagesSidebar.vue';
import SlackMessageFeed from '../components/feed/SlackMessageFeed.vue';
import SlackMessageComposer from '../components/composer/SlackMessageComposer.vue';
import ChatInfoAccordion from '../components/info/ChatInfoAccordion.vue';
import { useMessages } from '../composables/useMessages';
import { getMessageInitials, getMessageAvatarColor } from '../utils/messages.utils';

const toast = useToast();
const route = useRoute();

const currentUserId = ref<number | null>(null);
const currentUserName = ref<string>('');
const feedRef = ref<any>(null);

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
} = useMessages();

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

// Auto-select conversation if query param conversation_id is passed (e.g. from expand button)
watch(
  () => [route.query.conversation_id, conversations.value],
  ([convId, convList]) => {
    if (convId && Array.isArray(convList) && convList.length > 0) {
      const target = convList.find((c: any) => String(c.id) === String(convId));
      if (target && activeConversation.value?.id !== target.id) {
        selectConversation(target);
      }
    }
  },
  { immediate: true }
);

onMounted(async () => {
  try {
    if (window.http) {
      const res = await window.http.get('api/account');
      currentUserId.value = res.data?.id ?? null;
      currentUserName.value = res.data?.fullname || '';
    }
  } catch {}
});
</script>
