import { ref, computed, onMounted, watch, onBeforeUnmount } from 'vue';
import { useApiRequest } from './useApiRequest';
import { useToast } from 'vue-toastification';

export function useMessages() {
  const apiRequest = useApiRequest();
  const toast = useToast();

  // Core States
  const conversations = ref([]);
  const activeConversation = ref(null);
  const chatMessages = ref([]);
  const recipients = ref([]);
  const messageInput = ref('');
  
  // Security & Role Simulation
  const activeRole = ref('employee'); // employee, manager, hr, timekeeping, payroll, admin

  // UI States
  const isLoading = ref(false);
  const isTyping = ref(false);
  const typingUser = ref('');
  const showNewMessageModal = ref(false);
  const searchQuery = ref('');
  const recipientSearch = ref('');

  // Composer Add-ons
  const attachments = ref([]);
  const replyingTo = ref(null);
  const editingMessage = ref(null);
  const showEmojiPicker = ref(false);
  const showTemplatePicker = ref(false);
  const showMentionDropdown = ref(false);
  const mentionQuery = ref('');

  // Collapsible Right Panels
  const showTicketPanel = ref(false);

  // Profile Preview Modal
  const showProfileModal = ref(false);
  const selectedProfile = ref(null);



  // Computed: Group and Filter Conversations based on Active Tab, Role, Search
  const filteredConversations = computed(() => {
    let list = conversations.value;

    // Role-based visibility check:
    // Only managers and administrators can access conversation id: 6 (Management Board)
    list = list.filter(conv => {
      if (conv.role === 'manager') {
        return activeRole.value === 'manager' || activeRole.value === 'admin';
      }
      return true;
    });

    if (!searchQuery.value) return list;
    const query = searchQuery.value.toLowerCase();
    return list.filter(conv =>
      conv.name.toLowerCase().includes(query) ||
      (conv.lastMessage && conv.lastMessage.toLowerCase().includes(query))
    );
  });

  const channelsList = computed(() => {
    return filteredConversations.value.filter(c => c.type === 'channel');
  });

  const dmsList = computed(() => {
    return filteredConversations.value.filter(c => c.type === 'dm');
  });

  const announcementsList = computed(() => {
    return filteredConversations.value.filter(c => c.type === 'announcement');
  });

  const filteredRecipients = computed(() => {
    if (!recipientSearch.value) return recipients.value;
    const query = recipientSearch.value.toLowerCase();
    return recipients.value.filter(r =>
      r.name.toLowerCase().includes(query) ||
      (r.department && r.department.toLowerCase().includes(query))
    );
  });

  // Check if current user is authorized to send message in active conversation (Announcements are read-only)
  const isReadOnlyConversation = computed(() => {
    if (!activeConversation.value) return false;
    if (activeConversation.value.type === 'announcement') {
      // Only Admin and HR roles can post in announcements
      return activeRole.value !== 'admin' && activeRole.value !== 'hr';
    }
    return false;
  });

  // Get active linked ticket if any
  const activeLinkedTicket = computed(() => {
    // Check if any message in the current thread has a linked ticket
    const ticketMsg = chatMessages.value.find(m => m.linkedTicket);
    return ticketMsg ? ticketMsg.linkedTicket : null;
  });

  // Methods
  const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
  };

  const getAvatarColor = (id) => {
    const avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];
    return avatarColors[(id || 0) % avatarColors.length];
  };

  const fetchConversations = async () => {
    isLoading.value = true;
    try {
      const res = await apiRequest.getConversations();
      conversations.value = res.data || [];
    } catch (err) {
      console.error(err);
      toast.error('Failed to load conversations');
    } finally {
      isLoading.value = false;
    }
  };

  const pollingIntervalId = ref(null);
  const backgroundSidebarIntervalId = ref(null);
  const isTabActive = ref(true);

  const stopPolling = () => {
    if (pollingIntervalId.value) {
      clearInterval(pollingIntervalId.value);
      pollingIntervalId.value = null;
    }
  };

  const startPolling = () => {
    stopPolling();
    
    pollingIntervalId.value = setInterval(async () => {
      if (!isTabActive.value || !activeConversation.value) return;

      try {
        const databaseMessages = chatMessages.value.filter(m => m.id < 1000000000);
        const lastMsgId = databaseMessages.length > 0 
          ? Math.max(...databaseMessages.map(m => m.id)) 
          : null;

        const res = await apiRequest.getMessages(activeConversation.value.id, lastMsgId);
        
        if (res.success) {
          if (res.typing) {
            isTyping.value = res.typing.is_typing;
            typingUser.value = res.typing.user || '';
          } else {
            isTyping.value = false;
            typingUser.value = '';
          }

          if (res.data && res.data.length > 0) {
            const existingIds = new Set(chatMessages.value.map(m => m.id));
            const newMessages = res.data.filter(m => !existingIds.has(m.id));

            if (newMessages.length > 0) {
              chatMessages.value.push(...newMessages);

              const conv = conversations.value.find(c => c.id === activeConversation.value.id);
              if (conv) {
                const latestMsg = newMessages[newMessages.length - 1];
                conv.lastMessage = latestMsg.text || (latestMsg.attachments && latestMsg.attachments.length > 0 ? '📎 Sent an attachment' : '');
                conv.lastMessageSent = latestMsg.isSent;
                conv.lastMessageRead = latestMsg.isSent;
                conv.time = latestMsg.time;
              }

              const chatBody = document.querySelector('.chat-messages-container');
              if (chatBody) {
                setTimeout(() => {
                  chatBody.scrollTop = chatBody.scrollHeight;
                }, 100);
              }
            }
          }
        }
      } catch (err) {
        console.error('Error polling messages:', err);
      }
    }, 3000);
  };

  const startBackgroundSidebarRefresh = () => {
    if (backgroundSidebarIntervalId.value) {
      clearInterval(backgroundSidebarIntervalId.value);
    }
    
    backgroundSidebarIntervalId.value = setInterval(async () => {
      if (!isTabActive.value) return;
      try {
        const res = await apiRequest.getConversations();
        if (res.success && res.data) {
          res.data.forEach(updatedConv => {
            const current = conversations.value.find(c => c.id === updatedConv.id);
            if (current) {
              if (!activeConversation.value || activeConversation.value.id !== updatedConv.id) {
                current.lastMessage = updatedConv.lastMessage;
                current.lastMessageSent = updatedConv.lastMessageSent;
                current.time = updatedConv.time;
                current.unread = updatedConv.unread;
                current.unreadCount = updatedConv.unreadCount;
              }
            } else {
              conversations.value.push(updatedConv);
            }
          });
        }
      } catch (err) {
        console.error('Error background refreshing conversations:', err);
      }
    }, 10000);
  };

  const stopBackgroundSidebarRefresh = () => {
    if (backgroundSidebarIntervalId.value) {
      clearInterval(backgroundSidebarIntervalId.value);
      backgroundSidebarIntervalId.value = null;
    }
  };

  const selectConversation = async (conv) => {
    stopPolling();
    activeConversation.value = conv;
    chatMessages.value = [];
    replyingTo.value = null;
    editingMessage.value = null;
    attachments.value = [];
    
    // Clear unread count locally
    conv.unread = false;
    conv.unreadCount = 0;

    isLoading.value = true;
    try {
      const res = await apiRequest.getMessages(conv.id);
      chatMessages.value = res.data || [];
      // Auto-open ticket panel if conversation has a linked ticket
      if (activeLinkedTicket.value) {
        showTicketPanel.value = true;
      } else {
        showTicketPanel.value = false;
      }
      startPolling();
    } catch (err) {
      console.error(err);
      toast.error('Failed to load messages');
    } finally {
      isLoading.value = false;
    }
  };

  const fetchRecipients = async () => {
    try {
      const res = await apiRequest.getRecipients();
      recipients.value = res.data || [];
    } catch (err) {
      console.error(err);
    }
  };

  const startNewConversation = async (recipient) => {
    showNewMessageModal.value = false;
    recipientSearch.value = '';

    // Check if conversation already exists
    const existing = conversations.value.find(c => c.id === recipient.id);
    if (existing) {
      selectConversation(existing);
      return;
    }

    isLoading.value = true;
    try {
      const res = await apiRequest.createConversation(recipient.id);
      if (res.success) {
        const newConv = res.data;
        conversations.value.unshift(newConv);
        activeConversation.value = newConv;
        chatMessages.value = [];
      }
    } catch (err) {
      console.error(err);
      toast.error('Failed to start conversation');
    } finally {
      isLoading.value = false;
    }
  };

  // Composer attachments methods
  const addMockAttachment = (type) => {
    const mockFiles = {
      pdf: { name: 'Leave_Request_Attachment.pdf', size: '1.2 MB', type: 'pdf' },
      image: { name: 'Medical_Certificate_Receipt.jpg', size: '920 KB', type: 'image' },
      excel: { name: 'Timesheet_Logs_June.xlsx', size: '310 KB', type: 'excel' }
    };
    const file = mockFiles[type] || mockFiles.pdf;
    attachments.value.push({ ...file, id: Date.now() });
    toast.success(`${file.name} attached.`);
  };

  const removeAttachment = (id) => {
    attachments.value = attachments.value.filter(a => a.id !== id);
  };

  const clearAttachments = () => {
    attachments.value = [];
  };

  // Quick message template injector
  const injectTemplate = (templateName) => {
    const templates = {
      leave: 'Dear HR, I would like to check the status of my filed Sick Leave request. Thank you.',
      overtime: 'Hi Team, requesting clarification regarding the overtime hours approved on my logs for June 15 shift.',
      payroll: 'Hi Payroll department, my latest payslip does not reflect the holiday pay for June 12. Kindly review.',
      attendance: 'Dear Timekeeping, I missed logging out yesterday due to system downtime. Can we file an adjustment?'
    };
    messageInput.value = templates[templateName] || '';
    showTemplatePicker.value = false;
    toast.success('Template loaded into composer.');
  };

  // Emoji picker injector
  const injectEmoji = (emoji) => {
    messageInput.value += emoji;
    showEmojiPicker.value = false;
  };

  // Profile Preview helper
  const viewEmployeeProfile = async (userId) => {
    try {
      const res = await apiRequest.getEmployeeProfile(userId);
      selectedProfile.value = res.data;
      showProfileModal.value = true;
    } catch (err) {
      console.error(err);
      toast.error('Failed to load employee profile');
    }
  };

  // Messaging CRUD Actions
  const handleSendMessage = async () => {
    if ((!messageInput.value.trim() && attachments.value.length === 0) || !activeConversation.value) return;

    const text = messageInput.value;
    const currentReplyTo = replyingTo.value;
    const currentAttachments = [...attachments.value];

    messageInput.value = '';
    replyingTo.value = null;
    attachments.value = [];

    // Check if we are editing an existing message
    if (editingMessage.value) {
      const msg = chatMessages.value.find(m => m.id === editingMessage.value.id);
      if (msg) {
        msg.text = text;
        msg.edited = true;
      }
      try {
        // Mock save
        editingMessage.value = null;
        toast.success('Message updated.');
      } catch (err) {
        console.error(err);
      }
      return;
    }

    const tempId = Date.now();
    const now = new Date();
    const timeStr = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

    const newMsg = {
      id: tempId,
      text: text,
      isSent: true,
      sender: 'You',
      time: timeStr,
      read: false,
      replyTo: currentReplyTo,
      attachments: currentAttachments
    };
    chatMessages.value.push(newMsg);

    // Update conversation preview in sidebar
    const conv = conversations.value.find(c => c.id === activeConversation.value.id);
    if (conv) {
      conv.lastMessage = text || (currentAttachments.length > 0 ? `📎 Sent an attachment` : '');
      conv.lastMessageSent = true;
      conv.lastMessageRead = false;
      conv.time = timeStr;
      
      // Move this conversation to top
      conversations.value = [
        conv,
        ...conversations.value.filter(c => c.id !== conv.id)
      ];
    }

    try {
      const res = await apiRequest.sendMessage(activeConversation.value.id, text, currentReplyTo, currentAttachments);
      
      if (res.success && res.data) {
        const msgIndex = chatMessages.value.findIndex(m => m.id === tempId);
        if (msgIndex !== -1) {
          chatMessages.value[msgIndex] = {
            ...res.data,
            isSent: true
          };
        }
      }
    } catch (err) {
      console.error(err);
      toast.error('Failed to send message');
    }
  };

  const toggleReaction = (msgId, emoji) => {
    const msg = chatMessages.value.find(m => m.id === msgId);
    if (!msg) return;

    if (!msg.reactions) {
      msg.reactions = [];
    }

    const rx = msg.reactions.find(r => r.emoji === emoji);
    if (rx) {
      if (rx.userReacted) {
        rx.count--;
        rx.userReacted = false;
      } else {
        rx.count++;
        rx.userReacted = true;
      }
      if (rx.count <= 0) {
        msg.reactions = msg.reactions.filter(r => r.emoji !== emoji);
      }
    } else {
      msg.reactions.push({ emoji, count: 1, userReacted: true });
    }
  };

  const deleteMessage = (msgId) => {
    const msg = chatMessages.value.find(m => m.id === msgId);
    if (msg) {
      msg.text = '🗑️ This message was deleted.';
      msg.isDeleted = true;
      msg.attachments = [];
      msg.linkedTicket = null;
      toast.success('Message deleted.');
    }
  };

  const forwardMessage = (msgText) => {
    toast.info('Select a conversation to forward this message to.');
    showNewMessageModal.value = true;
    // Set search to quick contacts or search input to assist
    recipientSearch.value = '';
    messageInput.value = `[Forwarded]: ${msgText}`;
  };



  const handleVisibilityChange = () => {
    isTabActive.value = !document.hidden;
    if (isTabActive.value) {
      if (activeConversation.value) {
        startPolling();
      }
      startBackgroundSidebarRefresh();
    } else {
      stopPolling();
      stopBackgroundSidebarRefresh();
    }
  };

  onMounted(() => {
    fetchConversations();
    fetchRecipients();
    document.addEventListener('visibilitychange', handleVisibilityChange);
    startBackgroundSidebarRefresh();
  });

  onBeforeUnmount(() => {
    stopPolling();
    stopBackgroundSidebarRefresh();
    document.removeEventListener('visibilitychange', handleVisibilityChange);
  });

  // Watchers to adjust visibility of management chat if role changes
  watch(activeRole, (newRole) => {
    toast.info(`Switched view to ${newRole.toUpperCase()} permissions.`);
    // If active conversation is no longer accessible, deselect it
    if (activeConversation.value && activeConversation.value.role === 'manager') {
      if (newRole !== 'manager' && newRole !== 'admin') {
        activeConversation.value = null;
      }
    }
  });

  let lastTypingSentTime = 0;
  watch(messageInput, (newVal) => {
    if (newVal && newVal.trim() !== '' && activeConversation.value) {
      const now = Date.now();
      if (now - lastTypingSentTime > 3000) {
        lastTypingSentTime = now;
        apiRequest.sendTypingEvent(activeConversation.value.id).catch(err => {
          console.error('Failed to send typing event:', err);
        });
      }
    }
  });

  return {
    conversations,
    activeConversation,
    chatMessages,
    recipients,
    messageInput,
    isLoading,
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

    // Composer Extensions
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

    // Right collapsible panels
    showTicketPanel,
    activeLinkedTicket,

    // Profile Preview Modal
    showProfileModal,
    selectedProfile,
    viewEmployeeProfile,

    // Messaging actions
    toggleReaction,
    deleteMessage,
    forwardMessage,

    // Role Simulations
    activeRole,
    isReadOnlyConversation,

  };
}
