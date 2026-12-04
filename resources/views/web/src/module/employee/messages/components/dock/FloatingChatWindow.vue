<template>
  <div
    class="w-90 bg-white dark:bg-slate-800 rounded-t-2xl shadow-2xl border border-slate-200/80 dark:border-slate-700/80 overflow-hidden ring-1 ring-black/5 flex flex-col transition-all duration-200 select-none"
    :class="isMinimized ? 'h-11' : 'h-120 max-h-[calc(100vh-80px)]'"
  >
    <!-- Window Header -->
    <div
      @click="toggleMinimize"
      class="px-3.5 py-2.5 bg-slate-100 dark:bg-slate-800/90 border-b border-slate-200/80 dark:border-slate-700/80 flex items-center justify-between cursor-pointer shrink-0 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 transition-colors"
    >
      <!-- Mode A: Thread Header (when thread is open) -->
      <div v-if="activeThreadRoot" class="flex items-center gap-2 min-w-0">
        <button
          type="button"
          @click.stop="activeThreadRoot = null"
          title="Back to conversation"
          class="p-1 -ml-1 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <div class="w-6 h-6 rounded-lg bg-teal-50 dark:bg-teal-900/30 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
        </div>
        <div class="min-w-0">
          <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
            Thread
          </h4>
          <p v-if="!isMinimized" class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
            in {{ conversationTitle }}
          </p>
        </div>
      </div>

      <!-- Mode B: Conversation Header (normal mode) -->
      <div v-else class="flex items-center gap-2.5 min-w-0">
        <div class="relative shrink-0">
          <div
            v-if="conversation?.avatar"
            class="w-7 h-7 rounded-full overflow-hidden shadow-2xs"
          >
            <img :src="conversation.avatar" :alt="conversationTitle" class="w-full h-full object-cover" />
          </div>
          <div
            v-else
            class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs text-white shadow-2xs"
            :class="conversation?.type === 'channel' ? 'bg-indigo-600' : getAvatarBgClass(conversationId)"
          >
            <span v-if="conversation?.type === 'channel'">#</span>
            <span v-else>{{ getInitials(conversationTitle) }}</span>
          </div>
          <!-- Online status dot -->
          <span
            v-if="conversation?.online && conversation?.type !== 'channel'"
            class="absolute bottom-0 right-0 w-2 h-2 bg-emerald-500 border border-white dark:border-slate-800 rounded-full"
          ></span>
        </div>

        <div class="min-w-0">
          <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate">
            {{ conversationTitle }}
          </h4>
          <p v-if="!isMinimized" class="text-[10px] text-slate-500 dark:text-slate-400 truncate">
            {{ conversation?.type === 'channel' ? `${conversation?.members_count || 'Team'} members` : (conversation?.online ? 'Active now' : 'Offline') }}
          </p>
        </div>
      </div>

      <!-- Header Action Controls -->
      <div class="flex items-center gap-1" @click.stop>
        <!-- Unread badge if minimized -->
        <span
          v-if="isMinimized && (unreadCount ?? 0) > 0"
          class="mr-1 px-1.5 py-0.5 text-[9px] font-extrabold rounded-full bg-red-500 text-white shadow-xs"
        >
          {{ unreadCount }}
        </span>

        <!-- Minimize button -->
        <button
          type="button"
          @click="toggleMinimize"
          :title="isMinimized ? 'Expand window' : 'Minimize'"
          class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer"
        >
          <svg v-if="isMinimized" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
          </svg>
          <svg v-else class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4" />
          </svg>
        </button>

        <!-- Expand to full view button -->
        <button
          type="button"
          @click="expand"
          title="Open in Full View"
          class="p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
          </svg>
        </button>

        <!-- Close button: closes chat window -->
        <button
          type="button"
          @click="close"
          title="Close chat"
          class="p-1 text-slate-400 hover:text-red-500 hover:bg-slate-200/60 dark:hover:bg-slate-700/60 rounded-md transition-colors cursor-pointer"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Window Body & Slide-Over Threads (only when not minimized) -->
    <div v-if="!isMinimized" class="relative flex-1 min-h-0 flex flex-col bg-white dark:bg-slate-900">
      <!-- Main Feed -->
      <MessageFeed
        ref="feedRef"
        :messages="messages"
        :is-loading="isLoading"
        :is-typing="isOtherTyping"
        :typing-user="typingUserName"
        :current-user-id="currentUserId"
        :current-user-name="currentUserName"
        :seen-receipts="seenReceipts"
        @toggle-reaction="toggleReaction"
        @open-thread="openThread"
        @edit-message="editMessage"
        @delete-message="deleteMessage"
        @scroll-bottom="markAsRead"
      />

      <!-- Thread Slide-Over Overlay -->
      <div
        v-if="activeThreadRoot"
        class="absolute inset-0 z-30 transition-transform"
      >
        <ThreadPanel
          :root-message="activeThreadRoot"
          :replies="threadReplies"
          :channel-name="conversationTitle"
          :is-loading="isThreadLoading"
          :current-user-id="currentUserId"
          :current-user-name="currentUserName"
          :conversation-id="conversationId"
          :conversation-type="conversation?.type"
          :hide-header="true"
          @close="activeThreadRoot = null"
          @send-reply="sendThreadReply"
          @toggle-reaction="toggleReaction"
        />
      </div>

      <!-- Bottom Composer -->
      <MessageComposer
        v-model="composerText"
        :conversation-id="conversationId"
        :current-user-id="currentUserId"
        :current-user-name="currentUserName"
        :replying-to="replyingTo"
        :editing-message="editingMessage"
        :attachments="composerAttachments"
        @send="sendMessage"
        @cancel-reply="replyingTo = null"
        @cancel-edit="cancelEdit"
        @add-attachment="addAttachment"
        @remove-attachment="removeAttachment"
      />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { useRouter } from 'vue-router';
import MessageFeed from '../feed/MessageFeed.vue';
import MessageComposer from '../composer/MessageComposer.vue';
import ThreadPanel from '../thread/ThreadPanel.vue';
import { useFloatingChat } from '../../composables/useFloatingChat';
import { useMessagesApi } from '../../api/messages.api';
import { formatAccountName, getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import { getEcho } from '@/app/echo';
import type { MessageConversation, MessageItem, Attachment, Reactor } from '../../types/types.messages';

const props = defineProps<{
  conversationId: number;
  conversation?: MessageConversation | null;
  isMinimized: boolean;
  unreadCount?: number;
}>();

const router = useRouter();
const apiRequest = useMessagesApi();
const { toggleMinimizeChat, closeChat, expandToFullView } = useFloatingChat();

const feedRef = ref<any>(null);
const messages = ref<MessageItem[]>([]);
const isLoading = ref(false);
const composerText = ref('');
const composerAttachments = ref<Attachment[]>([]);
const replyingTo = ref<MessageItem | null>(null);
const editingMessage = ref<MessageItem | null>(null);

// Thread State
const activeThreadRoot = ref<MessageItem | null>(null);
const threadReplies = ref<MessageItem[]>([]);
const isThreadLoading = ref(false);

// Presence & Seen Receipts
const isOtherTyping = ref(false);
const typingUserName = ref('');
let typingTimeoutId: ReturnType<typeof setTimeout> | null = null;
const seenReceipts = ref<Record<string | number, any[]>>({});
let currentUserId: number | null = null;
let currentUserName = '';
let echoChannelName: string | null = null;

const conversationTitle = computed(() => {
  return props.conversation?.name || `Chat #${props.conversationId}`;
});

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

const toggleMinimize = () => {
  toggleMinimizeChat(props.conversationId);
  if (props.isMinimized) {
    markAsRead();
  }
};

const expand = () => {
  expandToFullView(props.conversationId, router);
};

const close = () => {
  closeChat(props.conversationId);
};

const loadMessages = async () => {
  isLoading.value = true;
  try {
    const res = await apiRequest.getMessages(props.conversationId);
    messages.value = res.data || [];
    seenReceipts.value = res.read_receipts || {};
    markAsRead();
  } catch (err) {
    console.error('[FloatingChatWindow] loadMessages:', err);
  } finally {
    isLoading.value = false;
  }
};

const markAsRead = () => {
  apiRequest.markConversationAsRead(props.conversationId).catch(() => {});
};

const sendMessage = async (text: string, mentions: any[] = []) => {
  const trimmed = text.trim();
  if (!trimmed && composerAttachments.value.length === 0) return;

  const atts = [...composerAttachments.value];
  const reply = replyingTo.value;

  composerText.value = '';
  composerAttachments.value = [];
  replyingTo.value = null;

  if (editingMessage.value) {
    const target = messages.value.find(m => m.id === editingMessage.value!.id);
    if (target) {
      target.text = trimmed;
      target.edited = true;
    }
    editingMessage.value = null;
    return;
  }

  // Optimistic UI push
  const tempId = Date.now();
  const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
  const tempMsg: MessageItem = {
    id: tempId,
    text: trimmed,
    isSent: true,
    sender: 'You',
    time: timeStr,
    read: false,
    replyTo: reply,
    attachments: atts,
    reactions: [],
    mentions,
  };
  messages.value.push(tempMsg);
  feedRef.value?.scrollToBottom();

  try {
    const res = await apiRequest.sendMessage(
      props.conversationId,
      trimmed,
      reply,
      atts,
      false,
      null,
      mentions
    );
    if (res.success && res.data) {
      const idx = messages.value.findIndex(m => m.id === tempId);
      if (idx !== -1) {
        messages.value[idx] = { ...res.data, isSent: true };
      }
    }
  } catch (err) {
    console.error('[FloatingChatWindow] sendMessage:', err);
    messages.value = messages.value.filter(m => m.id !== tempId);
  }
};

const openThread = async (msg: MessageItem) => {
  activeThreadRoot.value = msg;
  threadReplies.value = [];
  isThreadLoading.value = true;
  try {
    const res = await apiRequest.getThreadReplies(props.conversationId, msg.id);
    if (res.success && res.data) {
      threadReplies.value = res.data.replies || [];
    }
    apiRequest.markThreadAsRead(props.conversationId, msg.id).catch(() => {});
  } catch (err) {
    console.error('[FloatingChatWindow] openThread:', err);
  } finally {
    isThreadLoading.value = false;
  }
};

const sendThreadReply = async (text: string, isBroadcast: boolean, mentions: any[] = []) => {
  if (!activeThreadRoot.value) return;
  const parentId = activeThreadRoot.value.id;
  const trimmed = text.trim();
  if (!trimmed) return;

  const tempId = Date.now();
  const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
  const tempReply: MessageItem = {
    id: tempId,
    text: trimmed,
    parent_id: parentId,
    reply_to_id: parentId,
    is_thread_broadcast: isBroadcast,
    isSent: true,
    sender: 'You',
    time: timeStr,
    read: false,
    reactions: [],
    mentions,
  };
  threadReplies.value.push(tempReply);

  if (isBroadcast) {
    messages.value.push({ ...tempReply });
    feedRef.value?.scrollToBottom();
  }

  const rootInFeed = messages.value.find(m => m.id === parentId);
  if (rootInFeed) {
    rootInFeed.reply_count = (rootInFeed.reply_count || 0) + 1;
  }

  try {
    const res = await apiRequest.sendMessage(
      props.conversationId,
      trimmed,
      parentId,
      [],
      isBroadcast,
      null,
      mentions
    );
    if (res.success && res.data) {
      const idx = threadReplies.value.findIndex(m => m.id === tempId);
      if (idx !== -1) {
        threadReplies.value[idx] = { ...res.data, isSent: true };
      }
      if (isBroadcast) {
        const mainIdx = messages.value.findIndex(m => m.id === tempId);
        if (mainIdx !== -1) {
          messages.value[mainIdx] = { ...res.data, isSent: true };
        }
      }
    }
  } catch (err) {
    console.error('[FloatingChatWindow] sendThreadReply:', err);
    threadReplies.value = threadReplies.value.filter(m => m.id !== tempId);
    if (isBroadcast) {
      messages.value = messages.value.filter(m => m.id !== tempId);
    }
  }
};

const toggleReaction = async (msgId: number, emoji: string) => {
  const msg = messages.value.find(m => m.id === msgId) || threadReplies.value.find(m => m.id === msgId);
  if (!msg) return;

  if (!msg.reactions) msg.reactions = [];
  const rx = msg.reactions.find(r => r.emoji === emoji);
  if (rx) {
    if (rx.userReacted) {
      rx.count--;
      rx.userReacted = false;
      if (rx.count <= 0) msg.reactions = msg.reactions.filter(r => r.emoji !== emoji);
    } else {
      rx.count++;
      rx.userReacted = true;
    }
  } else {
    msg.reactions.push({ emoji, count: 1, userReacted: true, reactors: ['You'] });
  }

  try {
    const res = await apiRequest.toggleReaction(props.conversationId, msgId, emoji);
    if (res.success && res.reactions) {
      msg.reactions = res.reactions;
    }
  } catch (err) {
    console.error('[FloatingChatWindow] toggleReaction:', err);
  }
};

const editMessage = (msg: MessageItem) => {
  editingMessage.value = msg;
  composerText.value = msg.text;
};

const cancelEdit = () => {
  editingMessage.value = null;
  composerText.value = '';
};

const deleteMessage = (msgId: number) => {
  const msg = messages.value.find(m => m.id === msgId);
  if (msg) {
    msg.text = '🗑️ This message was deleted.';
    msg.isDeleted = true;
  }
};

const addAttachment = (att: Attachment) => {
  composerAttachments.value.push(att);
};

const removeAttachment = (id: number) => {
  composerAttachments.value = composerAttachments.value.filter(a => a.id !== id);
};

// WebSocket integration
const subscribeChannel = () => {
  echoChannelName = `conversation.${props.conversationId}`;
  getEcho()
    .private(echoChannelName)
    .listen('.MessageSent', (payload: { message: MessageItem }) => {
      const msg = payload.message;
      if (!msg) return;

      const parentId = msg.parent_id ?? msg.reply_to_id;
      if (parentId) {
        const rootMsg = messages.value.find(m => m.id === parentId);
        if (rootMsg) {
          rootMsg.reply_count = (rootMsg.reply_count || 0) + 1;
        }
        if (activeThreadRoot.value && activeThreadRoot.value.id === parentId) {
          threadReplies.value.push({ ...msg, isSent: false });
        }
        if (!msg.is_thread_broadcast) return;
      }

      const isOwn = currentUserId !== null && String(msg.senderId) === String(currentUserId);
      if (isOwn) return;

      const exists = messages.value.some(m => m.id === msg.id);
      if (!exists) {
        messages.value.push({ ...msg, isSent: false });
        feedRef.value?.scrollToBottom();
      }
    })
    .listen('.ReactionUpdated', (payload: { message_id: number; reactions: Reactor[] }) => {
      const msg = messages.value.find(m => m.id === payload.message_id);
      if (msg) msg.reactions = payload.reactions;
    })
    .listen('.MessagesRead', (payload: any) => {
      if (!payload?.lastReadId) return;
      const readMsgId = payload.lastReadId;
      const reader = {
        id: payload.readerId,
        name: payload.readerName,
        avatar: payload.readerAvatar,
      };
      const updated = { ...seenReceipts.value };
      Object.keys(updated).forEach(k => {
        updated[k] = (updated[k] || []).filter(r => r.id !== reader.id);
      });
      if (!updated[readMsgId]) updated[readMsgId] = [];
      updated[readMsgId].push(reader);
      seenReceipts.value = updated;
    })
    .listen('.UserTyping', (payload: { sender_id: number | string; sender_name: string }) => {
      if (currentUserId !== null && String(payload.sender_id) === String(currentUserId)) return;
      isOtherTyping.value = true;
      typingUserName.value = payload.sender_name || 'Someone';

      if (typingTimeoutId) clearTimeout(typingTimeoutId);
      typingTimeoutId = setTimeout(() => {
        isOtherTyping.value = false;
        typingUserName.value = '';
      }, 4000);
    });
};

const unsubscribeChannel = () => {
  if (echoChannelName) {
    try {
      getEcho().leave(echoChannelName);
    } catch {}
    echoChannelName = null;
  }
};

onMounted(async () => {
  try {
    if (window.http) {
      const acc = await window.http.get('api/account');
      currentUserId = acc.data?.id ?? null;
      currentUserName = formatAccountName(acc.data);
    }
  } catch {}

  loadMessages();
  subscribeChannel();
});

onBeforeUnmount(() => {
  unsubscribeChannel();
  if (typingTimeoutId) clearTimeout(typingTimeoutId);
});
</script>
