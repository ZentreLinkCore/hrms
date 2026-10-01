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
  const isLoadingOlder      = ref(false);
  const hasMoreMessages     = ref(false);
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
  const showTicketPanel  = ref(false);
  const showProfileModal = ref(false);
  const selectedProfile  = ref<EmployeeProfile | null>(null);

  // ─── WebSocket Channel Tracking ─────────────────────────────────────────────
  // Track which channel names we are subscribed to for clean teardown
  let activeConversationChannel: string | null = null; // e.g. 'conversation.5'
  let typingTimeoutId: ReturnType<typeof setTimeout> | null = null;
  let currentUserId: number | null = null; // resolved from API on mount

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

  const updateSidebarPreview = (convId: number, latestMsg: Partial<MessageItem>) => {
    const conv = conversations.value.find(c => c.id === convId);
    if (!conv) return;
    conv.lastMessage     = latestMsg.text || (latestMsg.attachments?.length ? '📎 Attachment' : '');
    conv.lastMessageSent = latestMsg.isSent;
    conv.time            = latestMsg.time;
    // Bubble conversation to top
    conversations.value = [conv, ...conversations.value.filter(c => c.id !== convId)];
  };

  // ─── API: Initial load & real-time sync ─────────────────────────────────────
  const fetchConversations = async (showLoading: boolean = true) => {
    if (showLoading) {
      isLoading.value = true;
    }
    try {
      const res = await apiRequest.getConversations();
      conversations.value = res.data || [];
    } catch (err) {
      console.error('[useMessages] fetchConversations:', err);
      if (showLoading) {
        toast.error('Failed to load conversations');
      }
    } finally {
      if (showLoading) {
        isLoading.value = false;
      }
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

        const isSys = Boolean(
          msg.isSystemEvent ||
          msg.system_event ||
          (msg.text && /(created|renamed the channel from|changed the channel description|archived|unarchived|joined|left|was added to|were added to|was removed from|were removed from|promoted to|changed to member|demoted to)\s+/i.test(msg.text))
        );

        // Skip if this is a normal message we sent ourselves (optimistic UI already added it)
        const isOwnMessage = !isSys && currentUserId !== null && (int(msg.senderId) === int(currentUserId));
        if (isOwnMessage) {
          // Just replace the temp message with the real server ID
          const tempIdx = chatMessages.value.findIndex(m => m.isSent && m.pending);
          if (tempIdx !== -1) {
            chatMessages.value[tempIdx] = { ...msg, isSent: true };
          }
          return;
        }

        // Message from another user — push to list
        const existingIds = new Set(chatMessages.value.map(m => m.id));
        if (!existingIds.has(msg.id)) {
          // If this is a thread-only reply (not broadcast), it belongs to its thread and does not appear in room
          const isThreadOnly = Boolean((msg as any).reply_to_id || (msg as any).threadRootId) && !(msg as any).isThreadBroadcast;
          if (!isThreadOnly) {
            // Mark as not sent (received)
            chatMessages.value.push({ ...msg, isSent: false });
            updateSidebarPreview(convId, { ...msg, isSent: false });

            // Mark active conversation as unread locally.
            // The scroll-bottom event will trigger marking it as read on the server.
            if (activeConversation.value && activeConversation.value.id === convId) {
              activeConversation.value.unread = true;
              activeConversation.value.unreadCount = (activeConversation.value.unreadCount || 0) + 1;
            }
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
          const myId = currentUserId !== null ? int(currentUserId) : null;
          msg.reactions = (payload.reactions || []).map(rx => {
            const userReacted = (rx.userIds && myId !== null)
              ? rx.userIds.map(Number).includes(myId)
              : rx.userReacted;

            let reactors = rx.reactors || [];
            if (rx.reactorList && myId !== null) {
              reactors = rx.reactorList.map(r => int(r.id) === myId ? 'You' : r.name);
            }

            return {
              emoji: rx.emoji,
              count: rx.count,
              userReacted,
              reactors,
              userIds: rx.userIds,
              reactorList: rx.reactorList,
            };
          });
        }
      })
      .listen('.UserTyping', (payload: { sender_id: number | string; sender_name: string }) => {
        // Ignore typing events from self
        if (currentUserId !== null && int(payload.sender_id) === int(currentUserId)) return;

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
      .listen('.UnreadCountUpdated', (payload: { conversation_id: number; unread_count: number; last_message: string; last_message_time: string }) => {
        const { conversation_id, unread_count, last_message, last_message_time } = payload;

        // Only update unread badge for conversations we're NOT currently viewing
        const isActive = activeConversation.value?.id === conversation_id;

        const conv = conversations.value.find(c => c.id === conversation_id);
        if (conv) {
          if (!isActive) {
            conv.unread      = unread_count > 0;
            conv.unreadCount = unread_count;
          }
          conv.lastMessage     = last_message;
          conv.lastMessageSent = false;
          conv.time             = last_message_time;
          // Bubble to top
          conversations.value = [conv, ...conversations.value.filter(c => c.id !== conversation_id)];
        } else {
          // If conversation is not found in the list (e.g. newly created channel or DM), fetch silently
          fetchConversations(false);
        }
      });
  };

  const leaveUserChannel = (userId: number) => {
    if (userId) {
      getEcho().leave(`user.${userId}`);
    }
  };

  // ─── Conversation Selection ─────────────────────────────────────────────────
  const selectConversation = async (conv: MessageConversation) => {
    // Switch channel subscription
    activeConversation.value = conv;
    chatMessages.value       = [];
    replyingTo.value         = null;
    editingMessage.value     = null;
    attachments.value        = [];

    // Clear unread badge immediately
    conv.unread      = false;
    conv.unreadCount = 0;

    // Mark as read immediately on the server
    apiRequest.markConversationAsRead(conv.id).catch(console.error);

    // Fetch messages once via API
    isMessagesLoading.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id, { limit: 25 });
      chatMessages.value = res.data || res.messages || [];
      hasMoreMessages.value = res.has_more ?? res.hasMore ?? false;
      showTicketPanel.value = !!activeLinkedTicket.value;
    } catch (err) {
      console.error('[useMessages] selectConversation:', err);
      toast.error('Failed to load messages');
    } finally {
      isMessagesLoading.value = false;
    }

    // Subscribe to this conversation's WebSocket channel (leaves previous automatically)
    subscribeToConversationChannel(conv.id);
    // MessagesChatArea watches activeConversation and scrolls to the newest
    // message itself — the container is its ref, so scrolling is its job.
  };

  // ─── Load Older Messages (Infinite scroll up) ─────────────────────────────
  const loadOlderMessages = async (): Promise<MessageItem[]> => {
    if (isLoadingOlder.value || isMessagesLoading.value || !hasMoreMessages.value || !activeConversation.value) {
      return [];
    }

    const confirmed = chatMessages.value.filter(m => m.id && !m.pending);
    if (confirmed.length === 0) return [];
    const oldestId = confirmed[0]?.id;
    if (!oldestId) return [];

    isLoadingOlder.value = true;
    try {
      const res = await apiRequest.getMessages(activeConversation.value.id, {
        before_id: oldestId,
        limit: 25,
      });
      const older = res.data || res.messages || [];
      hasMoreMessages.value = older.length > 0
        ? (res.has_more ?? res.hasMore ?? false)
        : false;
      return older;
    } catch (err) {
      console.error('[useMessages] loadOlderMessages:', err);
      return [];
    } finally {
      isLoadingOlder.value = false;
    }
  };

  // ─── Send Message ──────────────────────────────────────────────────────────
  const handleSendMessage = async () => {
    const text = messageInput.value.trim();
    if ((!text && attachments.value.length === 0) || !activeConversation.value) return;

    const currentReplyTo     = replyingTo.value;
    const currentAttachments = [...attachments.value];

    messageInput.value = '';
    replyingTo.value   = null;
    attachments.value  = [];

    // Edit mode
    if (editingMessage.value) {
      const msgId = editingMessage.value.id;
      const msg = chatMessages.value.find(m => m.id === msgId);
      if (msg) { msg.text = text; msg.edited = true; }
      editingMessage.value = null;
      if (activeConversation.value) {
        apiRequest.editMessage(activeConversation.value.id, msgId, text).catch((err) => {
          console.error('Failed to edit message on server', err);
          toast.error('Failed to save message edit.');
        });
      }
      toast.success('Message updated.');
      return;
    }

    // Optimistic UI — add temp message immediately
    const tempId  = Date.now();
    const timeStr = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    const tempMsg: MessageItem = {
      id: tempId, text, isSent: true, sender: 'You',
      pending: true,
      time: timeStr, read: false,
      replyTo: currentReplyTo,
      attachments: currentAttachments,
      reactions: [],
    };
    chatMessages.value.push(tempMsg);
    updateSidebarPreview(activeConversation.value.id, tempMsg);

    // Persist via API (backend fires WebSocket event to others via broadcast())
    try {
      const res = await apiRequest.sendMessage(activeConversation.value.id, text, currentReplyTo, currentAttachments);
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
    // Permanently remove the message from chatMessages immediately
    chatMessages.value = chatMessages.value.filter(m => m.id !== msgId && (m as any).threadRootId !== msgId);

    // Update latest message preview if this was the latest message
    if (activeConversation.value) {
      const remaining = chatMessages.value;
      const newLatest = remaining.length > 0 ? remaining[remaining.length - 1] : null;
      const newPreview = newLatest ? (newLatest.text || (newLatest.attachments?.length ? 'Attachment' : '')) : '';
      activeConversation.value.lastMessage = newPreview;
      const conv = conversations.value.find(c => c.id === activeConversation.value?.id);
      if (conv) {
        conv.lastMessage = newPreview;
      }

      apiRequest.deleteMessage(activeConversation.value.id, msgId).catch((err) => {
        console.error('Failed to delete message on server', err);
        toast.error('Failed to delete message.');
      });
    }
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
    await fetchConversations();
    fetchRecipients();

    // 2. Resolve current user ID for self-message filtering
    try {
      const res = await window.http.get('api/account');
      currentUserId = res.data?.id ?? null;
    } catch { /* non-fatal */ }

    // 3. Subscribe to per-user channel (once, persistent for badge updates)
    if (currentUserId) {
      subscribeToUserChannel(currentUserId);
    }
  });

  onBeforeUnmount(() => {
    // Clean up ALL WebSocket subscriptions — prevents duplicate listeners on re-mount
    leaveConversationChannel();
    if (currentUserId) leaveUserChannel(currentUserId);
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
    isLoadingOlder,
    hasMoreMessages,
    loadOlderMessages,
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

    // Panels
    showTicketPanel,
    activeLinkedTicket,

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
  };
}