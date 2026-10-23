/**
 * useMessages.ts — HRMS Chat Composable (WebSocket-first, zero polling)
 *
 * Architecture:
 *  - API calls: ONE-TIME only (page mount, conversation open)
 *  - Real-time: Laravel Reverb via Echo private channels
 *  - No setInterval, no repeated axios calls
 *
 * Channel subscriptions:
 *  - private-conversation.{id} → new messages, typing indicators
 *  - private-user.{userId}     → unread badge, sidebar preview updates
 */

import { ref, computed, onMounted, watch, onBeforeUnmount } from 'vue';
import { useMessagesApi } from '../api/messages.api';
import { useToast } from 'vue-toastification';
import { getEcho } from '@/app/echo';
import {
  findFirstUnreadId,
  isMessagePinned,
  isOptimisticId,
  mergeReadReceipts,
  receiptFromReadEvent,
  type ReadReceiptMap,
} from '../utils/conversation.utils';
import type {
  MessageConversation,
  MessageItem,
  MessageRecipient,
  EmployeeProfile,
  Attachment,
  Reactor,
  CustomChannelSection,
} from '../types/types.messages'; // adjust path to your actual location

export function useMessages() {
  const apiRequest = useMessagesApi();
  const toast      = useToast();

  // ─── Core State ────────────────────────────────────────────────────────────
  const conversations      = ref<MessageConversation[]>([]);
  const activeConversation = ref<MessageConversation | null>(null);
  const chatMessages       = ref<MessageItem[]>([]);
  const recipients         = ref<MessageRecipient[]>([]);
  const messageInput       = ref('');
  const activeRole         = ref<'employee' | 'manager' | 'admin' | 'hr'>('employee');

  // ─── UI State ──────────────────────────────────────────────────────────────
  const isLoading           = ref(false);
  const isMessagesLoading   = ref(false);
  const isTyping            = ref(false);
  const typingUser          = ref('');
  const showNewMessageModal = ref(false);
  const searchQuery         = ref('');
  const recipientSearch     = ref('');

  // ─── Composer State ────────────────────────────────────────────────────────
  const attachments         = ref<Attachment[]>([]);
  const replyingTo          = ref<MessageItem | null>(null);
  const editingMessage      = ref<MessageItem | null>(null);
  const showEmojiPicker     = ref(false);
  const showTemplatePicker  = ref(false);
  const showMentionDropdown = ref(false);
  const mentionQuery        = ref('');

  // ─── Panel State ───────────────────────────────────────────────────────────
  const showTicketPanel    = ref(false);
  // An HR request picked in the composer's (+) menu, sent with the next message and then cleared.
  const composerLinkedTicket = ref<any | null>(null);
  const showProfileModal   = ref(false);
  const selectedProfile    = ref<EmployeeProfile | null>(null);
  const activeThreadRoot   = ref<MessageItem | null>(null);
  const threadReplies      = ref<MessageItem[]>([]);
  const isThreadLoading    = ref(false);
  // From xl up the info panel is a docked third column, so it starts open. Below that it is a
  // full-screen overlay over the chat (`fixed` until `xl:static`), so it must start closed —
  // otherwise every reload on a phone lands on Channel Info instead of the conversation.
  const showChatInfoPanel  = ref(typeof window !== 'undefined' ? window.innerWidth >= 1280 : true);
  // Where each other member has read up to, keyed by their account id (see conversation.utils placeSeenReaders).
  const readReceipts       = ref<ReadReceiptMap>({});
  // The viewer's account access type (role_access); announcement channels only take posts from 1, 2, 4 and 7.
  const accessType         = ref<number | null>(null);
  const hasOlderMessages   = ref(false);
  const isLoadingOlder     = ref(false);
  const messagesLoadError  = ref(false);
  // The first unread message of someone else when the conversation was opened; the feed draws "NEW MESSAGES" above it.
  // Where the viewer had read up to when the conversation was opened (0 = unknown: no divider). It does not move while
  // the conversation stays open, so the "NEW MESSAGES" divider sits above the first message of someone else after it:
  // the ones that were unread on opening AND the ones that arrive while it is open, like the mobile app.
  const initialLastReadId  = ref(0);
  const unreadDividerId    = computed<number | null>(() =>
    isViewingOlderWindow.value ? null : findFirstUnreadId(chatMessages.value, initialLastReadId.value, currentUserId.value)
  );
  // The message the forward dialog is about.
  const forwardingMessage  = ref<MessageItem | null>(null);
  // The open thread's replies could not be loaded ("Could not load this thread." / retry).
  const threadLoadError    = ref(false);
  // The message the open thread should scroll to and flash ("View thread" on a broadcast reply); null = start at the root.
  const threadFocusId      = ref<number | null>(null);
  // True while `chatMessages` is a window around a search hit rather than the newest page.
  const isViewingOlderWindow = ref(false);
  const customSections     = ref<CustomChannelSection[]>([]);
  const isCustomSectionsLoading = ref(false);

  // ─── WebSocket Channel Tracking ─────────────────────────────────────────────
  // Track which channel names we are subscribed to for clean teardown
  let activeConversationChannel: string | null = null; // e.g. 'conversation.5'
  let typingTimeoutId: ReturnType<typeof setTimeout> | null = null;
  const currentUserId      = ref<number | null>(null); // resolved from API on mount

  // ─── Computed ──────────────────────────────────────────────────────────────
  const filteredConversations = computed(() => {
    let list = conversations.value.filter(conv => {
      if (conv.role === 'manager') {
        return activeRole.value === 'manager' || activeRole.value === 'admin';
      }
      return true;
    });

    if (!searchQuery.value) return list;
    const q = searchQuery.value.toLowerCase();
    return list.filter(c =>
      c.name.toLowerCase().includes(q) ||
      (c.lastMessage && c.lastMessage.toLowerCase().includes(q))
    );
  });

  const channelsList      = computed(() => filteredConversations.value.filter(c => c.type === 'channel'));
  const dmsList           = computed(() => filteredConversations.value.filter(c => c.type === 'dm'));
  const announcementsList = computed(() => filteredConversations.value.filter(c => c.type === 'announcement'));

  const filteredRecipients = computed(() => {
    if (!recipientSearch.value) return recipients.value;
    const q = recipientSearch.value.toLowerCase();
    return recipients.value.filter(r =>
      r.name.toLowerCase().includes(q) ||
      (r.department && r.department.toLowerCase().includes(q))
    );
  });

  // Same rule as the server (SendMessageHandler) and the mobile app: an archived conversation takes no posts, and
  // an announcement channel only takes them from access types 1, 2, 4 and 7.
  const ANNOUNCEMENT_POSTER_ACCESS = [1, 2, 4, 7];
  const readOnlyReason = computed<'archived' | 'announcement' | null>(() => {
    const conv = activeConversation.value;
    if (!conv) return null;
    if (conv.is_archived || conv.isArchived) return 'archived';
    if (conv.type === 'announcement') {
      const canPost = accessType.value !== null && ANNOUNCEMENT_POSTER_ACCESS.includes(accessType.value);
      return canPost ? null : 'announcement';
    }
    return null;
  });
  const isReadOnlyConversation = computed(() => readOnlyReason.value !== null);

  const activeLinkedTicket = computed(() => {
    const m = chatMessages.value.find(msg => msg.linkedTicket);
    return m ? m.linkedTicket : null;
  });

  // ─── Utility ───────────────────────────────────────────────────────────────
  const getInitials    = (name?: string) => (name || '?').split(' ').map((n) => n[0]).join('').substring(0, 2).toUpperCase();
  const getAvatarColor = (id?: number)  => ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'][(id || 0) % 7];

  const scrollToBottom = () => {
    const el = document.querySelector('.chat-messages-container');
    if (el) setTimeout(() => { el.scrollTop = el.scrollHeight; }, 80);
  };

  const updateSidebarPreview = (convId: number, latestMsg: Partial<MessageItem>) => {
    const conv = conversations.value.find(c => c.id === convId);
    if (!conv) return;
    conv.lastMessage     = latestMsg.text || (latestMsg.attachments?.length ? '📎 Attachment' : '');
    conv.lastMessageSent = latestMsg.isSent;
    conv.time            = latestMsg.time;
    // Bubble conversation to top
    conversations.value = [conv, ...conversations.value.filter(c => c.id !== convId)];
  };

  // The same message can sit in several lists at once (the feed, the open thread's replies, the thread root).
  const findMessageCopies = (messageId: number | string): MessageItem[] => {
    const wanted = Number(messageId);
    const copies: MessageItem[] = [];
    const add = (m?: MessageItem | null) => {
      if (m && Number(m.id) === wanted && !copies.includes(m)) copies.push(m);
    };
    chatMessages.value.forEach(add);
    threadReplies.value.forEach(add);
    add(activeThreadRoot.value);
    return copies;
  };

  // A reply arrived (or was sent): update the thread card the way the server would have formatted it.
  const bumpThreadStats = (root: MessageItem, reply: Partial<MessageItem>) => {
    const count = (Number(root.threadCount ?? root.reply_count ?? 0) || 0) + 1;
    root.threadCount = count;
    root.reply_count = count;
    root.thread_reply_count = count;
    root.threadLastReplyAt = reply.created_at || new Date().toISOString();
    root.threadLastReplyUser = typeof reply.sender === 'string' ? reply.sender : (root.threadLastReplyUser ?? null);
    root.threadLastReplyAvatar = reply.senderAvatar ?? root.threadLastReplyAvatar ?? null;

    const participants = Array.isArray(root.threadParticipants) ? [...root.threadParticipants] : [];
    const senderId = reply.senderId;
    if (senderId !== undefined && senderId !== null && !participants.some((p) => Number(p.id) === Number(senderId))) {
      participants.push({
        id: Number(senderId),
        name: typeof reply.sender === 'string' ? reply.sender : '',
        avatar: reply.senderAvatar ?? null,
      });
    }
    root.threadParticipants = participants;
  };

  const dropThreadReplyStat = (root: MessageItem) => {
    const count = Math.max(0, (Number(root.threadCount ?? root.reply_count ?? 0) || 0) - 1);
    root.threadCount = count;
    root.reply_count = count;
    root.thread_reply_count = count;
  };

  // ─── API: Initial load only ────────────────────────────────────────────────
  const fetchConversations = async () => {
    isLoading.value = true;
    try {
      const res = await apiRequest.getConversations();
      conversations.value = res.data || [];
    } catch (err) {
      console.error('[useMessages] fetchConversations:', err);
      toast.error('Failed to load conversations');
    } finally {
      isLoading.value = false;
    }
  };

  const fetchRecipients = async () => {
    try {
      const res = await apiRequest.getRecipients();
      recipients.value = res.data || [];
    } catch (err) {
      console.error('[useMessages] fetchRecipients:', err);
    }
  };

  const fetchChannelSections = async () => {
    isCustomSectionsLoading.value = true;
    try {
      const res = await apiRequest.getChannelSections();
      if (res?.data) {
        customSections.value = res.data.map((sec: any) => ({
          id: String(sec.id),
          name: sec.name,
          originalName: sec.name,
          original_name: sec.name,
          icon: sec.icon || 'folder',
          sort_order: sec.sort_order ?? 0,
          isPrivate: Boolean(sec.is_private),
          conversationIds: (sec.conversation_ids || sec.conversationIds || []).map(Number),
          conversation_ids: (sec.conversation_ids || sec.conversationIds || []).map(Number),
          created_at: sec.created_at || Date.now(),
        }));
      }
    } catch (err) {
      console.warn('[useMessages] getChannelSections error:', err);
    } finally {
      isCustomSectionsLoading.value = false;
    }
  };

  const saveChannelSection = async (group: CustomChannelSection) => {
    const previous = [...customSections.value];
    const groupConvIds = new Set((group.conversationIds || []).map(Number));

    // Single-section rule (matching mobapp): remove channels from other custom sections
    let next = customSections.value.map(cg => {
      if (cg.id === group.id) return cg;
      return {
        ...cg,
        conversationIds: (cg.conversationIds || []).filter(id => !groupConvIds.has(Number(id))),
        conversation_ids: (cg.conversationIds || []).filter(id => !groupConvIds.has(Number(id))),
      };
    });

    const idx = next.findIndex(g => g.id === group.id);
    if (idx !== -1) {
      next[idx] = { ...group };
    } else {
      next.push({ ...group });
    }
    customSections.value = next;

    try {
      const isClientGenId = !group.id || String(group.id).startsWith('cg-');
      const res = await apiRequest.saveChannelSection({
        id: isClientGenId ? undefined : group.id,
        name: group.name,
        original_name: group.originalName || group.name,
        icon: group.icon || 'folder',
        conversation_ids: Array.from(groupConvIds),
      });
      if (res?.data?.id && isClientGenId) {
        const realId = String(res.data.id);
        customSections.value = customSections.value.map(cg =>
          cg.id === group.id ? { ...cg, id: realId } : cg
        );
      }
      toast.success(`Section "${group.name}" saved.`);
    } catch (err: any) {
      console.error('saveChannelSection error:', err);
      customSections.value = previous;
      toast.error(err?.response?.data?.message || err?.message || 'Could not save section');
      throw err;
    }
  };

  const deleteChannelSection = async (groupId: string, groupName?: string) => {
    const previous = [...customSections.value];
    const target = customSections.value.find(g => g.id === groupId);
    const name = groupName || target?.name;

    customSections.value = customSections.value.filter(
      g => g.id !== groupId && (name ? g.name.trim().toLowerCase() !== name.trim().toLowerCase() : true)
    );

    try {
      await apiRequest.deleteChannelSection(groupId, name);
      toast.success(`Section "${name || 'Section'}" deleted.`);
    } catch (err: any) {
      console.error('deleteChannelSection error:', err);
      customSections.value = previous;
      toast.error(err?.response?.data?.message || err?.message || 'Could not delete section');
      throw err;
    }
  };

  const moveChannelToSection = async (conversationId: number, targetSectionId: string | null) => {
    const convId = Number(conversationId);
    const previous = [...customSections.value];

    let next = customSections.value.map(sec => ({
      ...sec,
      conversationIds: (sec.conversationIds || []).filter(id => Number(id) !== convId),
      conversation_ids: (sec.conversationIds || []).filter(id => Number(id) !== convId),
    }));

    if (targetSectionId && targetSectionId !== 'default') {
      const target = next.find(s => s.id === targetSectionId);
      if (target) {
        target.conversationIds = [...(target.conversationIds || []), convId];
        target.conversation_ids = [...(target.conversation_ids || []), convId];
      }
    }

    customSections.value = next;

    try {
      await apiRequest.moveChannelToSection(convId, targetSectionId);
      toast.success('Channel moved to section.');
    } catch (err: any) {
      console.error('moveChannelToSection error:', err);
      customSections.value = previous;
      toast.error(err?.response?.data?.message || err?.message || 'Could not move channel');
      throw err;
    }
  };

  // ─── WebSocket: Conversation Channel ──────────────────────────────────────
  /**
   * Subscribe to private-conversation.{convId}
   * Listens for:
   *   .MessageSent  → push new message to chatMessages (if not ours, since we send with optimistic UI)
   *   .UserTyping   → show typing indicator with 3-second auto-clear
   *
   * Call leaveConversationChannel() before re-subscribing to prevent duplicate listeners.
   */
  const subscribeToConversationChannel = (convId: number) => {
    leaveConversationChannel(); // Always leave previous before subscribing

    activeConversationChannel = `conversation.${convId}`;

    getEcho()
      .private(activeConversationChannel)
      .listen('.MessageSent', (payload: { message: MessageItem }) => {
        const msg = payload.message;
        if (!msg) return;

        // Skip if this is a message we sent ourselves (optimistic UI already added it)
        const isOwnMessage = currentUserId.value !== null && (int(msg.senderId) === int(currentUserId.value));

        // Check thread parent relationship
        const parentId = msg.parent_id ?? msg.reply_to_id;
        if (parentId) {
          const rootMsg = chatMessages.value.find(m => int(m.id) === int(parentId));
          if (rootMsg) bumpThreadStats(rootMsg, msg);
          if (activeThreadRoot.value && int(activeThreadRoot.value.id) === int(parentId)) {
            const threadIds = new Set(threadReplies.value.map(m => m.id));
            if (!threadIds.has(msg.id)) {
              threadReplies.value.push({ ...msg, isSent: isOwnMessage });
            }
          }
          // If not broadcast, do not add to main chatMessages
          if (!msg.is_thread_broadcast) {
            return;
          }
        }

        if (isOwnMessage) {
          // Just replace the temp message with the real server ID
          const tempIdx = chatMessages.value.findIndex(
            m => m.isSent && m.id > 1_000_000_000 // temp IDs are Date.now()
          );
          if (tempIdx !== -1) {
            chatMessages.value[tempIdx] = { ...msg, isSent: true };
          }
          return;
        }

        // Message from another user — push to list
        const existingIds = new Set(chatMessages.value.map(m => m.id));
        if (!existingIds.has(msg.id)) {
          // While an older window is open (jumped to a search hit) a new message would land after a gap, so it is
          // left out of the list; "Jump to latest" reloads the newest page, which includes it.
          if (!isViewingOlderWindow.value) {
            // Mark as not sent (received)
            chatMessages.value.push({ ...msg, isSent: false });
            scrollToBottom();
          }
          updateSidebarPreview(convId, { ...msg, isSent: false });

          // Mark active conversation as unread locally.
          if (activeConversation.value && activeConversation.value.id === convId) {
            activeConversation.value.unread = true;
            activeConversation.value.unreadCount = (activeConversation.value.unreadCount || 0) + 1;
          }

          // Clear typing state immediately
          isTyping.value   = false;
          typingUser.value = '';
          if (typingTimeoutId) clearTimeout(typingTimeoutId);
        }
      })
      .listen('.ReactionUpdated', (payload: { message_id: number; reactions: Reactor[] }) => {
        // Find the message and replace its reactions array with the server-authoritative data
        const msg = chatMessages.value.find(m => int(m.id) === int(payload.message_id));
        if (msg) {
          msg.reactions = payload.reactions || [];
        }
      })
      .listen('.MessagePinUpdated', (payload: { message_id: number; is_pinned: boolean; pinned_at?: string | null }) => {
        findMessageCopies(payload.message_id).forEach((m) => {
          m.isPinned = payload.is_pinned;
          m.is_pinned = payload.is_pinned;
          m.pinnedAt = payload.pinned_at ?? null;
        });
      })
      .listen('.MessagesRead', (payload: any) => {
        // The server sends snake_case. A thread read has its own seen list; it is not a conversation read position.
        if (!payload || payload.thread_root_id) return;
        const receipt = receiptFromReadEvent(payload);
        if (!receipt) return;
        if (currentUserId.value !== null && int(receipt.id) === int(currentUserId.value)) return;
        readReceipts.value = mergeReadReceipts(readReceipts.value, [receipt]);
      })
      .listen('.UserTyping', (payload: { sender_id: number | string; sender_name: string }) => {
        // Ignore typing events from self
        if (currentUserId.value !== null && int(payload.sender_id) === int(currentUserId.value)) return;

        isTyping.value    = true;
        typingUser.value  = payload.sender_name || 'Someone';

        // Auto-clear typing indicator after 4 seconds of no new events
        if (typingTimeoutId) clearTimeout(typingTimeoutId);
        typingTimeoutId = setTimeout(() => {
          isTyping.value   = false;
          typingUser.value = '';
        }, 4000);
      });
  };

  const leaveConversationChannel = () => {
    if (activeConversationChannel) {
      getEcho().leave(activeConversationChannel);
      activeConversationChannel = null;
    }
    // Clear any pending typing timeout
    if (typingTimeoutId) clearTimeout(typingTimeoutId);
    isTyping.value   = false;
    typingUser.value = '';
  };

  // ─── WebSocket: Per-User Channel ───────────────────────────────────────────
  /**
   * Subscribe to private-user.{userId}
   * Listens for:
   *   .UnreadCountUpdated → updates sidebar unread badge for non-active conversations
   *
   * This channel is subscribed ONCE on mount and only left on unmount.
   * It is NOT re-subscribed on conversation switch.
   */
  const subscribeToUserChannel = (userId: number) => {
    getEcho()
      .private(`user.${userId}`)
      .listen('.UnreadCountUpdated', (payload: any) => {
        const { conversation_id, unread_count, last_message, last_message_time, read_echo, last_message_sent } = payload;

        // Only update unread badge for conversations we're NOT currently viewing
        const isActive = activeConversation.value?.id === conversation_id;

        const conv = conversations.value.find(c => c.id === conversation_id);
        if (conv) {
          if (!isActive) {
            conv.unread      = unread_count > 0;
            conv.unreadCount = unread_count;
          }

          // When user clicks a conversation, markConversationAsRead sends a read_echo.
          // Do NOT bubble to top on a read echo; only bubble when a real message is sent or received.
          if (read_echo) {
            return;
          }

          if (last_message !== undefined) {
            conv.lastMessage     = last_message;
            conv.lastMessageSent = Boolean(last_message_sent);
          }
          if (last_message_time) {
            conv.time = last_message_time;
          }

          // Bubble to top ONLY when a message is sent or received
          conversations.value = [conv, ...conversations.value.filter(c => c.id !== conversation_id)];
        }
      });
  };

  const leaveUserChannel = (userId: number) => {
    if (userId) {
      getEcho().leave(`user.${userId}`);
    }
  };

  // ─── Conversation Selection ─────────────────────────────────────────────────
  // `aroundMessageId` opens the conversation on a window of messages around that message (a search hit) instead
  // of the newest page; the caller scrolls to it once the list has rendered.
  const selectConversation = async (conv: MessageConversation, options: { aroundMessageId?: number | null } = {}) => {
    const aroundId = options?.aroundMessageId ?? null;
    try {
      localStorage.setItem('messages_last_active_conversation_id', String(conv.id));
    } catch {}

    // Where the viewer had read up to BEFORE this open marks everything read: the "NEW MESSAGES" divider needs it.
    const lastReadBefore = Number(conv.last_read_message_id ?? 0);
    const hadUnread = Boolean(conv.unread) || (conv.unreadCount || 0) > 0;

    // Switch channel subscription
    activeConversation.value = conv;
    chatMessages.value       = [];
    isViewingOlderWindow.value = false;
    hasOlderMessages.value   = false;
    initialLastReadId.value  = 0;
    messagesLoadError.value  = false;
    readReceipts.value       = {};
    replyingTo.value         = null;
    editingMessage.value     = null;
    attachments.value        = [];

    // Clear unread badge immediately
    conv.unread      = false;
    conv.unreadCount = 0;
    activeThreadRoot.value = null;
    threadReplies.value = [];

    // Mark as read immediately on the server
    apiRequest.markConversationAsRead(conv.id).catch(console.error);

    // Fetch messages once via API
    isMessagesLoading.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id, null, aroundId);
      chatMessages.value = res.data || [];
      readReceipts.value = mergeReadReceipts({}, res.read_receipts);
      hasOlderMessages.value = Boolean(res.has_more);
      showTicketPanel.value = !!activeLinkedTicket.value;

      if (aroundId === null) {
        const newest = [...chatMessages.value].reverse().find((m) => !isOptimisticId(m.id));
        // With unread messages the divider goes above the first of them; with none, everything loaded counts as read
        // and the divider appears above the first message that arrives from someone else.
        initialLastReadId.value = hadUnread ? lastReadBefore : Number(newest?.id ?? 0);
        // Reading moved the position: reopening must not draw the divider again.
        if (newest) conv.last_read_message_id = newest.id;
      }

      // The server does not say whether the window ends at the newest message, so ask for anything newer.
      if (aroundId !== null && chatMessages.value.length > 0) {
        const lastLoadedId = chatMessages.value[chatMessages.value.length - 1].id;
        const newer = await apiRequest.getMessages(conv.id, lastLoadedId);
        isViewingOlderWindow.value = Array.isArray(newer?.data) && newer.data.length > 0;
      }
    } catch (err) {
      console.error('[useMessages] selectConversation:', err);
      messagesLoadError.value = true;
    } finally {
      isMessagesLoading.value = false;
    }

    // Subscribe to this conversation's WebSocket channel (leaves previous automatically)
    subscribeToConversationChannel(conv.id);

    // A jump to a message scrolls to that message, and an unread divider scrolls to the divider (see MessageFeed).
    if (aroundId === null && unreadDividerId.value === null) scrollToBottom();
  };

  // "Could not load messages" -> Retry
  const retryLoadMessages = async () => {
    if (activeConversation.value) await selectConversation(activeConversation.value);
  };

  // Leaves the older window and shows the newest messages again, without touching the composer.
  const reloadLatestMessages = async () => {
    const conv = activeConversation.value;
    if (!conv) return;

    isMessagesLoading.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id);
      chatMessages.value = res.data || [];
      readReceipts.value = mergeReadReceipts({}, res.read_receipts);
      hasOlderMessages.value = Boolean(res.has_more);
      isViewingOlderWindow.value = false;
      // Back on the newest messages: they all count as read, so only what arrives from now on gets the divider
      const newestLoaded = [...chatMessages.value].reverse().find((m) => !isOptimisticId(m.id));
      initialLastReadId.value = Number(newestLoaded?.id ?? 0);
    } catch (err) {
      console.error('[useMessages] reloadLatestMessages:', err);
      toast.error('Failed to load messages');
    } finally {
      isMessagesLoading.value = false;
    }
    scrollToBottom();
  };

  // Scrolling up: the page of messages older than the oldest one loaded, put in front of the list.
  const loadOlderMessages = async (): Promise<boolean> => {
    const conv = activeConversation.value;
    if (!conv || isLoadingOlder.value || !hasOlderMessages.value) return false;
    const oldest = chatMessages.value.find((m) => !isOptimisticId(m.id));
    if (!oldest) return false;

    isLoadingOlder.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id, null, null, Number(oldest.id));
      if (activeConversation.value?.id !== conv.id) return false; // the user opened another conversation meanwhile
      const page: MessageItem[] = res.data || [];
      const known = new Set(chatMessages.value.map((m) => int(m.id)));
      chatMessages.value = [...page.filter((m) => !known.has(int(m.id))), ...chatMessages.value];
      hasOlderMessages.value = Boolean(res.has_more);
      readReceipts.value = mergeReadReceipts(readReceipts.value, res.read_receipts);
      return page.length > 0;
    } catch (err) {
      console.error('[useMessages] loadOlderMessages:', err);
      toast.error('Could not load earlier messages');
      return false;
    } finally {
      isLoadingOlder.value = false;
    }
  };

  // ─── Thread and Info Panel Methods ───────────────────────────────────────────
  const toggleChatInfoPanel = () => {
    if (showChatInfoPanel.value || activeThreadRoot.value) {
      showChatInfoPanel.value = false;
      activeThreadRoot.value = null;
      threadReplies.value = [];
      threadFocusId.value = null;
    } else {
      showChatInfoPanel.value = true;
    }
  };

  let threadRequestToken = 0;

  const openThread = async (rootMessage: MessageItem, focusMessageId: number | null = null) => {
    const token = ++threadRequestToken;
    threadFocusId.value = focusMessageId === null ? null : Number(focusMessageId);
    // A reply (a quote reply also sent to the channel, or a reply inside a thread) belongs to the thread of its
    // original root, which the server finds when asked for it.
    const isReply = Boolean(rootMessage.reply_to_id) || (Boolean(rootMessage.threadRootId) && Number(rootMessage.threadRootId) !== Number(rootMessage.id));

    activeThreadRoot.value = rootMessage;
    showChatInfoPanel.value = true;
    threadReplies.value = [];
    threadLoadError.value = false;
    const conv = activeConversation.value;
    if (!conv) return;
    // A message that has not reached the server has no thread to load yet
    if (isOptimisticId(rootMessage.id)) {
      isThreadLoading.value = false;
      return;
    }

    isThreadLoading.value = true;
    try {
      const res = await apiRequest.getThreadReplies(conv.id, Number(rootMessage.id), isReply);
      if (token !== threadRequestToken) return; // another thread was opened meanwhile
      if (res.success && res.data) {
        threadReplies.value = res.data.replies || [];
        const serverRoot = res.data.root;
        if (isReply && serverRoot && Number(serverRoot.id) !== Number(rootMessage.id)) {
          // The feed's own copy of the real root when it is loaded (reactions and pins stay shared), else the server's
          activeThreadRoot.value = chatMessages.value.find((m) => Number(m.id) === Number(serverRoot.id)) ?? serverRoot;
        }
      }
      const openedRoot = activeThreadRoot.value ?? rootMessage;
      apiRequest.markThreadAsRead(conv.id, Number(openedRoot.id)).catch(() => {});
    } catch (err) {
      if (token !== threadRequestToken) return;
      console.error('[useMessages] openThread error:', err);
      threadLoadError.value = true;
    } finally {
      if (token === threadRequestToken) isThreadLoading.value = false;
    }
  };

  const retryThread = async () => {
    if (activeThreadRoot.value) await openThread(activeThreadRoot.value, threadFocusId.value);
  };

  const closeThread = () => {
    activeThreadRoot.value = null;
    threadReplies.value = [];
    threadLoadError.value = false;
    threadFocusId.value = null;
  };

  const sendThreadReply = async (text: string, isBroadcast: boolean = false, atts: Attachment[] = [], customMentions: any[] = []) => {
    if (!activeConversation.value || !activeThreadRoot.value) return;
    const parentId = activeThreadRoot.value.id;
    const trimmed = text.trim();
    if (!trimmed && atts.length === 0) return;

    const tempId = Date.now();
    const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    const tempReply: MessageItem = {
      id: tempId,
      text: trimmed,
      parent_id: parentId,
      reply_to_id: parentId,
      is_thread_broadcast: isBroadcast,
      isThreadBroadcast: isBroadcast,
      threadRootId: parentId,
      senderId: currentUserId.value ?? undefined,
      created_at: new Date().toISOString(),
      isSent: true,
      sender: 'You',
      time: timeStr,
      read: false,
      attachments: [...atts],
      reactions: [],
      mentions: customMentions,
    };
    threadReplies.value.push(tempReply);

    if (isBroadcast) {
      chatMessages.value.push({ ...tempReply });
      scrollToBottom();
    }

    const rootInFeed = chatMessages.value.find(m => m.id === parentId);
    if (rootInFeed) bumpThreadStats(rootInFeed, tempReply);

    try {
      const res = await apiRequest.sendMessage(
        activeConversation.value.id,
        trimmed,
        parentId,
        atts,
        isBroadcast,
        null,
        customMentions
      );
      if (res.success && res.data) {
        const idx = threadReplies.value.findIndex(m => m.id === tempId);
        if (idx !== -1) {
          threadReplies.value[idx] = { ...res.data, isSent: true };
        }
        if (isBroadcast) {
          const mainIdx = chatMessages.value.findIndex(m => m.id === tempId);
          if (mainIdx !== -1) {
            chatMessages.value[mainIdx] = { ...res.data, isSent: true };
          }
        }
      }
    } catch (err) {
      console.error('[useMessages] sendThreadReply error:', err);
      toast.error('Failed to send thread reply');
      if (rootInFeed) dropThreadReplyStat(rootInFeed);
      threadReplies.value = threadReplies.value.filter(m => m.id !== tempId);
      if (isBroadcast) {
        chatMessages.value = chatMessages.value.filter(m => m.id !== tempId);
      }
    }
  };

  // ─── Send Message ──────────────────────────────────────────────────────────
  const handleSendMessage = async (customText?: string, customMentions: any[] = []) => {
    const text = (customText !== undefined ? customText : messageInput.value).trim();
    if ((!text && attachments.value.length === 0) || !activeConversation.value) return;

    // The new message must follow the newest page, not a window around an old search hit. An edit keeps the
    // window: the message being edited may not be on the newest page.
    if (isViewingOlderWindow.value && !editingMessage.value) await reloadLatestMessages();

    const currentReplyTo       = replyingTo.value;
    const currentAttachments   = [...attachments.value];
    const currentLinkedTicket  = composerLinkedTicket.value;

    messageInput.value = '';
    replyingTo.value   = null;
    attachments.value  = [];
    composerLinkedTicket.value = null;

    // Edit mode
    if (editingMessage.value) {
      const target = editingMessage.value;
      editingMessage.value = null;
      await saveEditedMessage(target.id, text, customMentions);
      return;
    }

    // Optimistic UI — add temp message immediately
    const tempId  = Date.now();
    const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    // A quote reply from the main composer is sent as a broadcast (mobile app: isThreadBroadcast = Boolean(replyTo)):
    // the server keeps replies out of the main feed unless they are broadcast, and this one must show with its quote.
    const quotedParent = currentReplyTo ? chatMessages.value.find((m) => int(m.id) === int(currentReplyTo.id)) : undefined;
    const tempMsg: MessageItem = {
      id: tempId, text, isSent: true, sender: 'You',
      senderId: currentUserId.value ?? undefined,
      time: timeStr, read: false,
      created_at: new Date().toISOString(),
      replyTo: currentReplyTo,
      reply_to_id: currentReplyTo ? Number(currentReplyTo.id) : null,
      isThreadBroadcast: Boolean(currentReplyTo),
      attachments: currentAttachments,
      reactions: [],
      mentions: customMentions,
      linkedTicket: currentLinkedTicket,
    };
    chatMessages.value.push(tempMsg);
    if (quotedParent) bumpThreadStats(quotedParent, tempMsg);
    updateSidebarPreview(activeConversation.value.id, tempMsg);
    scrollToBottom();

    // Persist via API (backend fires WebSocket event to others via broadcast())
    try {
      const res = await apiRequest.sendMessage(
        activeConversation.value.id,
        text,
        currentReplyTo,
        currentAttachments,
        Boolean(currentReplyTo),
        currentLinkedTicket,
        customMentions
      );
      if (res.success && res.data) {
        // Replace temp message with server-confirmed data
        const idx = chatMessages.value.findIndex(m => m.id === tempId);
        if (idx !== -1) {
          chatMessages.value[idx] = { ...res.data, isSent: true };
        }
      }
    } catch (err) {
      console.error('[useMessages] handleSendMessage:', err);
      toast.error('Failed to send message');
      if (quotedParent) dropThreadReplyStat(quotedParent);
      // Rollback optimistic message
      chatMessages.value = chatMessages.value.filter(m => m.id !== tempId);
    }
  };

  // ─── New Conversation ──────────────────────────────────────────────────────
  const startNewConversation = async (recipient: MessageRecipient) => {
    showNewMessageModal.value = false;
    recipientSearch.value     = '';

    const existing = conversations.value.find(c => c.id === recipient.id);
    if (existing) { selectConversation(existing); return; }

    isLoading.value = true;
    try {
      const res = await apiRequest.createConversation(recipient.id);
      if (res.success) {
        conversations.value.unshift(res.data);
        selectConversation(res.data);
      }
    } catch (err) {
      console.error('[useMessages] startNewConversation:', err);
      toast.error('Failed to start conversation');
    } finally {
      isLoading.value = false;
    }
  };

  // ─── Composer Helpers ──────────────────────────────────────────────────────
  type MockAttachmentType = 'pdf' | 'image' | 'excel';
  const MOCK_FILES: Record<MockAttachmentType, Omit<Attachment, 'id'>> = {
    pdf:   { name: 'Leave_Request_Attachment.pdf', size: '1.2 MB', type: 'pdf' },
    image: { name: 'Medical_Certificate_Receipt.jpg', size: '920 KB', type: 'image' },
    excel: { name: 'Timesheet_Logs_June.xlsx', size: '310 KB', type: 'excel' },
  };

  const addMockAttachment = (type: MockAttachmentType) => {
    const file = MOCK_FILES[type] || MOCK_FILES.pdf;
    attachments.value.push({ ...file, id: Date.now() });
    toast.success(`${file.name} attached.`);
  };
  const removeAttachment = (id: number) => { attachments.value = attachments.value.filter(a => a.id !== id); };
  const clearAttachments = () => { attachments.value = []; };

  type TemplateKey = 'leave' | 'overtime' | 'payroll' | 'attendance';
  const TEMPLATES: Record<TemplateKey, string> = {
    leave:      'Dear HR, I would like to check the status of my filed Sick Leave request. Thank you.',
    overtime:   'Hi Team, requesting clarification regarding the overtime hours approved on my logs for June 15 shift.',
    payroll:    'Hi Payroll department, my latest payslip does not reflect the holiday pay for June 12. Kindly review.',
    attendance: 'Dear Timekeeping, I missed logging out yesterday due to system downtime. Can we file an adjustment?',
  };

  const injectTemplate = (name: TemplateKey) => {
    messageInput.value       = TEMPLATES[name] || '';
    showTemplatePicker.value = false;
    toast.success('Template loaded into composer.');
  };

  const injectEmoji = (emoji: string) => {
    messageInput.value += emoji;
    showEmojiPicker.value = false;
  };

  // ─── Profile Modal ─────────────────────────────────────────────────────────
  const viewEmployeeProfile = async (userId: number) => {
    try {
      const res = await apiRequest.getEmployeeProfile(userId);
      selectedProfile.value  = res.data;
      showProfileModal.value = true;
    } catch (err) {
      console.error('[useMessages] viewEmployeeProfile:', err);
      toast.error('Failed to load employee profile');
    }
  };

  // ─── Message Actions ───────────────────────────────────────────────────────
  // ─── Reactions ─────────────────────────────────────────────────────────────
  /**
   * Toggle a reaction on a message:
   *  1. Optimistic UI update for instant feedback
   *  2. API call to persist toggle in DB and broadcast to conversation channel
   *  3. On success: replace with server-authoritative reactions (includes reactor names)
   *  4. On error: rollback optimistic update + toast
   */
  const toggleReaction = async (msgId: number, emoji: string) => {
    const msg = chatMessages.value.find(m => m.id === msgId);
    if (!msg || !activeConversation.value) return;
    if (!msg.reactions) msg.reactions = [];

    // ── 1. Optimistic UI ─────────────────────────────────────────────────────
    const prevReactions: Reactor[] = JSON.parse(JSON.stringify(msg.reactions)); // deep copy for rollback
    const rx = msg.reactions.find((r) => r.emoji === emoji);
    if (rx) {
      if (rx.userReacted) {
        rx.count--;
        rx.userReacted = false;
        rx.reactors = (rx.reactors || []).filter((n) => n !== 'You');
        if (rx.count <= 0) msg.reactions = msg.reactions.filter((r) => r.emoji !== emoji);
      } else {
        rx.count++;
        rx.userReacted = true;
        rx.reactors = ['You', ...(rx.reactors || []).filter((n) => n !== 'You')];
      }
    } else {
      msg.reactions.push({ emoji, count: 1, userReacted: true, reactors: ['You'] });
    }

    // ── 2. Persist via API ───────────────────────────────────────────────────
    try {
      const res = await apiRequest.toggleReaction(
        activeConversation.value.id,
        msgId,
        emoji
      );
      // ── 3. Replace with server-authoritative data (correct counts + names) ─
      if (res.success && res.reactions) {
        msg.reactions = res.reactions;
      }
    } catch (err) {
      console.error('[useMessages] toggleReaction:', err);
      // ── 4. Rollback on failure ───────────────────────────────────────────
      msg.reactions = prevReactions;
      toast.error('Failed to update reaction.');
    }
  };

  // Edit one of the viewer's own messages (in the feed or in a thread): optimistic, rolled back if the server refuses.
  const saveEditedMessage = async (messageId: number, text: string, mentions: any[] = []) => {
    const conv = activeConversation.value;
    const trimmed = text.trim();
    const copies = findMessageCopies(messageId);
    if (!conv || !trimmed || copies.length === 0 || trimmed === copies[0].text) return;

    const previous = copies.map((m) => ({ m, text: m.text, edited: m.edited }));
    copies.forEach((m) => {
      m.text = trimmed;
      m.edited = true;
    });
    try {
      await apiRequest.editMessage(conv.id, Number(messageId), trimmed, mentions);
    } catch (err: any) {
      console.error('[useMessages] saveEditedMessage:', err);
      previous.forEach(({ m, text: oldText, edited }) => {
        m.text = oldText;
        m.edited = edited;
      });
      toast.error(err?.response?.data?.message || 'Failed to edit message');
    }
  };

  // Hard delete of one of the viewer's own messages. A thread root takes its replies with it. The row leaves the
  // list at once and comes back if the server refuses.
  const deleteMessage = async (messageId: number) => {
    const conv = activeConversation.value;
    if (!conv) return;
    const id = int(messageId);
    const victim = findMessageCopies(id)[0];
    if (!victim) return;

    const wasInFeed = chatMessages.value.some((m) => int(m.id) === id);
    const wasInThread = threadReplies.value.some((m) => int(m.id) === id);
    const openRoot = activeThreadRoot.value && int(activeThreadRoot.value.id) === id ? activeThreadRoot.value : null;
    const parentId = victim.threadRootId ?? victim.reply_to_id ?? null;
    const parentRoot = parentId ? chatMessages.value.find((m) => int(m.id) === int(parentId)) : undefined;

    chatMessages.value = chatMessages.value.filter((m) => int(m.id) !== id);
    threadReplies.value = threadReplies.value.filter((m) => int(m.id) !== id);
    if (openRoot) closeThread();
    if (parentRoot && !openRoot) dropThreadReplyStat(parentRoot);

    try {
      const res = await apiRequest.deleteMessage(conv.id, id);
      const gone = new Set<number>((res?.data?.deletedMessageIds ?? [id]).map(Number));
      chatMessages.value = chatMessages.value.filter((m) => !gone.has(int(m.id)));
      threadReplies.value = threadReplies.value.filter((m) => !gone.has(int(m.id)));

      const latest = res?.data?.newLatestMessage;
      conv.lastMessage = latest?.text ?? '';
      if (latest?.time) conv.time = latest.time;
      conv.lastMessageSent = Boolean(latest?.isSent);
    } catch (err: any) {
      console.error('[useMessages] deleteMessage:', err);
      const byId = (a: MessageItem, b: MessageItem) => Number(a.id) - Number(b.id);
      if (wasInFeed) chatMessages.value = [...chatMessages.value, victim].sort(byId);
      if (wasInThread) threadReplies.value = [...threadReplies.value, victim].sort(byId);
      if (parentRoot && !openRoot) {
        parentRoot.threadCount = (Number(parentRoot.threadCount ?? 0) || 0) + 1;
        parentRoot.reply_count = parentRoot.threadCount;
        parentRoot.thread_reply_count = parentRoot.threadCount;
      }
      if (openRoot) await openThread(openRoot);
      toast.error(err?.response?.data?.message || 'Failed to delete message');
    }
  };

  // Pin or unpin (shared by everyone in the conversation). Optimistic; the server and `.MessagePinUpdated` confirm.
  const togglePin = async (messageId: number) => {
    const conv = activeConversation.value;
    const copies = findMessageCopies(messageId);
    if (!conv || copies.length === 0) return;

    const nextPinned = !isMessagePinned(copies[0]);
    const apply = (value: boolean) =>
      copies.forEach((m) => {
        m.isPinned = value;
        m.is_pinned = value;
      });

    apply(nextPinned);
    try {
      const res = await apiRequest.togglePin(conv.id, Number(messageId));
      const confirmed = res?.data?.isPinned ?? res?.data?.is_pinned;
      if (typeof confirmed === 'boolean') apply(confirmed);
    } catch (err: any) {
      console.error('[useMessages] togglePin:', err);
      apply(!nextPinned);
      toast.error(err?.response?.data?.message || 'Failed to update pin');
    }
  };

  // Forward: the dialog picks the target conversation; the text goes out with the mobile app's "[Forwarded from X]:" prefix.
  const openForward = (message: MessageItem) => {
    forwardingMessage.value = message;
  };

  const closeForward = () => {
    forwardingMessage.value = null;
  };

  const forwardMessageTo = async (targetConversationId: number): Promise<boolean> => {
    const message = forwardingMessage.value;
    const body = (message?.text || '').trim();
    if (!message || !body) return false;

    const sender = message.sender as unknown;
    const senderName = message.isSent
      ? 'You'
      : (typeof sender === 'string' ? sender : (sender as { name?: string } | null)?.name) || 'Colleague';
    const text = `[Forwarded from ${senderName}]:\n${body}`;

    try {
      const res = await apiRequest.sendMessage(targetConversationId, text, null, [], false, null, []);
      if (!res?.success) throw new Error(res?.message || 'The message could not be forwarded');
      if (res.data && activeConversation.value && Number(activeConversation.value.id) === Number(targetConversationId)) {
        chatMessages.value.push({ ...res.data, isSent: true });
        scrollToBottom();
      }
      updateSidebarPreview(targetConversationId, { text, isSent: true, time: res.data?.time });
      return true;
    } catch (err: any) {
      console.error('[useMessages] forwardMessageTo:', err);
      toast.error(err?.response?.data?.message || 'Failed to forward message');
      return false;
    }
  };

  // ─── Typing indicator — send via API (throttled, Reverb broadcasts it) ─────
  let lastTypingSentTime = 0;
  watch(messageInput, (newVal) => {
    if (!newVal?.trim() || !activeConversation.value) return;
    const now = Date.now();
    if (now - lastTypingSentTime > 3000) {
      lastTypingSentTime = now;
      apiRequest.sendTypingEvent(activeConversation.value.id).catch(console.error);
    }
  });

  // ─── Role switch ───────────────────────────────────────────────────────────
  watch(activeRole, (newRole) => {
    toast.info(`Switched view to ${newRole.toUpperCase()} permissions.`);
    if (activeConversation.value?.role === 'manager' && newRole !== 'manager' && newRole !== 'admin') {
      activeConversation.value = null;
      leaveConversationChannel();
    }
  });

  // ─── Lifecycle ─────────────────────────────────────────────────────────────
  onMounted(async () => {
    // 1. Fetch initial data (API, once)
    await Promise.all([
      fetchConversations(),
      fetchChannelSections(),
    ]);
    fetchRecipients();

    // 2. Resolve current user ID for self-message filtering
    try {
      const res = await window.http.get('api/account');
      currentUserId.value = res.data?.id ?? null;
      accessType.value = Number(res.data?.access_type_id) || null;
    } catch { /* non-fatal */ }

    // 3. Subscribe to per-user channel (once, persistent for badge updates)
    if (currentUserId.value) {
      subscribeToUserChannel(currentUserId.value);
    }
  });

  onBeforeUnmount(() => {
    // Clean up ALL WebSocket subscriptions — prevents duplicate listeners on re-mount
    leaveConversationChannel();
    if (currentUserId.value) leaveUserChannel(currentUserId.value);
  });

  const markActiveAsRead = () => {
    if (activeConversation.value && (activeConversation.value.unread || (activeConversation.value.unreadCount || 0) > 0)) {
      const convId = activeConversation.value.id;
      apiRequest.markConversationAsRead(convId).catch(console.error);
      activeConversation.value.unread = false;
      activeConversation.value.unreadCount = 0;
      // The read position moved to what is on screen; reopening this conversation measures its divider from here.
      const newest = [...chatMessages.value].reverse().find((m) => !isOptimisticId(m.id));
      if (newest) activeConversation.value.last_read_message_id = newest.id;
    }
  };

  // ─── Helper: safe integer cast ─────────────────────────────────────────────
  const int = (v: string | number | null | undefined) => parseInt(String(v), 10);

  // ─── Public API ────────────────────────────────────────────────────────────
  return {
    conversations,
    activeConversation,
    markActiveAsRead,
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
    getInitials,
    getAvatarColor,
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

    // Composer
    attachments,
    addMockAttachment,
    removeAttachment,
    clearAttachments,
    replyingTo,
    editingMessage,
    showEmojiPicker,
    showTemplatePicker,
    showMentionDropdown,
    mentionQuery,
    injectTemplate,
    injectEmoji,

    // Panels & Details
    showTicketPanel,
    activeLinkedTicket,
    showChatInfoPanel,
    composerLinkedTicket,
    toggleChatInfoPanel,

    // Threads
    activeThreadRoot,
    threadReplies,
    isThreadLoading,
    threadLoadError,
    threadFocusId,
    openThread,
    retryThread,
    closeThread,
    sendThreadReply,

    // Seen receipts
    readReceipts,

    // Profile
    showProfileModal,
    selectedProfile,
    viewEmployeeProfile,

    // Message actions
    toggleReaction,
    deleteMessage,
    saveEditedMessage,
    togglePin,
    forwardingMessage,
    openForward,
    closeForward,
    forwardMessageTo,

    // Role
    activeRole,
    isReadOnlyConversation,
    readOnlyReason,
    currentUserId,

    // Channel Sections
    customSections,
    isCustomSectionsLoading,
    fetchChannelSections,
    saveChannelSection,
    deleteChannelSection,
    moveChannelToSection,
  };
}