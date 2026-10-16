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
  const showProfileModal   = ref(false);
  const selectedProfile    = ref<EmployeeProfile | null>(null);
  const activeThreadRoot   = ref<MessageItem | null>(null);
  const threadReplies      = ref<MessageItem[]>([]);
  const isThreadLoading    = ref(false);
  const showChatInfoPanel  = ref(true);
  const seenReceipts       = ref<Record<string | number, any[]>>({});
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

  const isReadOnlyConversation = computed(() => {
    if (!activeConversation.value) return false;
    if (activeConversation.value.type === 'announcement') {
      return activeRole.value !== 'admin' && activeRole.value !== 'hr';
    }
    return false;
  });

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
          if (rootMsg) {
            rootMsg.reply_count = (rootMsg.reply_count || 0) + 1;
            rootMsg.thread_reply_count = (rootMsg.thread_reply_count || 0) + 1;
          }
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
      .listen('.MessagesRead', (payload: any) => {
        if (!payload || !payload.lastReadId) return;
        const readMsgId = payload.lastReadId;
        const reader = {
          id: payload.readerId,
          name: payload.readerName,
          avatar: payload.readerAvatar,
        };
        const updated = { ...seenReceipts.value };
        Object.keys(updated).forEach(k => {
          updated[k] = (updated[k] || []).filter((r: any) => int(r.id) !== int(reader.id));
        });
        if (!updated[readMsgId]) {
          updated[readMsgId] = [];
        }
        updated[readMsgId].push(reader);
        seenReceipts.value = updated;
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

    // Switch channel subscription
    activeConversation.value = conv;
    chatMessages.value       = [];
    isViewingOlderWindow.value = false;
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
      seenReceipts.value = res.read_receipts || {};
      showTicketPanel.value = !!activeLinkedTicket.value;

      // The server does not say whether the window ends at the newest message, so ask for anything newer.
      if (aroundId !== null && chatMessages.value.length > 0) {
        const lastLoadedId = chatMessages.value[chatMessages.value.length - 1].id;
        const newer = await apiRequest.getMessages(conv.id, lastLoadedId);
        isViewingOlderWindow.value = Array.isArray(newer?.data) && newer.data.length > 0;
      }
    } catch (err) {
      console.error('[useMessages] selectConversation:', err);
      toast.error('Failed to load messages');
    } finally {
      isMessagesLoading.value = false;
    }

    // Subscribe to this conversation's WebSocket channel (leaves previous automatically)
    subscribeToConversationChannel(conv.id);

    // A jump to a message scrolls to that message instead (see Messages.vue).
    if (aroundId === null) scrollToBottom();
  };

  // Leaves the older window and shows the newest messages again, without touching the composer.
  const reloadLatestMessages = async () => {
    const conv = activeConversation.value;
    if (!conv) return;

    isMessagesLoading.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id);
      chatMessages.value = res.data || [];
      seenReceipts.value = res.read_receipts || {};
      isViewingOlderWindow.value = false;
    } catch (err) {
      console.error('[useMessages] reloadLatestMessages:', err);
      toast.error('Failed to load messages');
    } finally {
      isMessagesLoading.value = false;
    }
    scrollToBottom();
  };

  // ─── Thread and Info Panel Methods ───────────────────────────────────────────
  const toggleChatInfoPanel = () => {
    if (showChatInfoPanel.value || activeThreadRoot.value) {
      showChatInfoPanel.value = false;
      activeThreadRoot.value = null;
      threadReplies.value = [];
    } else {
      showChatInfoPanel.value = true;
    }
  };

  const openThread = async (rootMessage: MessageItem) => {
    activeThreadRoot.value = rootMessage;
    showChatInfoPanel.value = true;
    threadReplies.value = [];
    if (!activeConversation.value) return;

    isThreadLoading.value = true;
    try {
      const res = await apiRequest.getThreadReplies(activeConversation.value.id, rootMessage.id);
      if (res.success && res.data) {
        threadReplies.value = res.data.replies || [];
      }
      apiRequest.markThreadAsRead(activeConversation.value.id, rootMessage.id).catch(() => {});
    } catch (err) {
      console.error('[useMessages] openThread error:', err);
    } finally {
      isThreadLoading.value = false;
    }
  };

  const closeThread = () => {
    activeThreadRoot.value = null;
    threadReplies.value = [];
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
    if (rootInFeed) {
      rootInFeed.reply_count = (rootInFeed.reply_count || 0) + 1;
      rootInFeed.thread_reply_count = (rootInFeed.thread_reply_count || 0) + 1;
    }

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

    const currentReplyTo     = replyingTo.value;
    const currentAttachments = [...attachments.value];

    messageInput.value = '';
    replyingTo.value   = null;
    attachments.value  = [];

    // Edit mode
    if (editingMessage.value) {
      const msg = chatMessages.value.find(m => m.id === editingMessage.value!.id);
      if (msg) { msg.text = text; msg.edited = true; }
      editingMessage.value = null;
      toast.success('Message updated.');
      return;
    }

    // Optimistic UI — add temp message immediately
    const tempId  = Date.now();
    const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    const tempMsg: MessageItem = {
      id: tempId, text, isSent: true, sender: 'You',
      time: timeStr, read: false,
      replyTo: currentReplyTo,
      attachments: currentAttachments,
      reactions: [],
      mentions: customMentions,
    };
    chatMessages.value.push(tempMsg);
    updateSidebarPreview(activeConversation.value.id, tempMsg);
    scrollToBottom();

    // Persist via API (backend fires WebSocket event to others via broadcast())
    try {
      const res = await apiRequest.sendMessage(
        activeConversation.value.id,
        text,
        currentReplyTo,
        currentAttachments,
        false,
        null,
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

  const deleteMessage = (msgId: number) => {
    const msg = chatMessages.value.find(m => m.id === msgId);
    if (msg) { msg.text = '🗑️ This message was deleted.'; msg.isDeleted = true; msg.attachments = []; msg.linkedTicket = null; }
    toast.success('Message deleted.');
  };

  const forwardMessage = (msgText: string) => {
    showNewMessageModal.value = true;
    messageInput.value        = `[Forwarded]: ${msgText}`;
    toast.info('Select a conversation to forward this message to.');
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
    toggleChatInfoPanel,

    // Threads
    activeThreadRoot,
    threadReplies,
    isThreadLoading,
    openThread,
    closeThread,
    sendThreadReply,

    // Seen receipts
    seenReceipts,

    // Profile
    showProfileModal,
    selectedProfile,
    viewEmployeeProfile,

    // Message actions
    toggleReaction,
    deleteMessage,
    forwardMessage,

    // Role
    activeRole,
    isReadOnlyConversation,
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