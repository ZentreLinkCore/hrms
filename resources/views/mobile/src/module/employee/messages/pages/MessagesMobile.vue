<style lang="scss">
@use '/resources/views/mobile/assets/scss/module/employee/messages-tab';
</style>

<template>
    <div class="messages-page">
        <!-- Header -->
        <div class="page-header">
            <div class="header-title">
                <i class="fas fa-comments"></i>
                <span>Messages</span>
            </div>
            <button class="header-btn primary" @click="showNewMessageModal = true">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <!-- Search Bar -->
        <div class="search-bar">
            <i class="fas fa-search"></i>
            <input type="text" v-model="searchQuery" placeholder="Search messages..." />
        </div>

        <!-- Quick Access -->
        <div class="quick-access">
            <div class="quick-scroll">
                <button v-for="contact in quickContacts" :key="contact.id" class="quick-contact"
                    @click="openQuickContact(contact)">
                    <div class="quick-avatar" :class="contact.color">
                        <span>{{ contact.initials }}</span>
                        <span v-if="contact.online" class="online-dot"></span>
                    </div>
                    <span class="quick-name">{{ contact.name }}</span>
                </button>
            </div>
        </div>

        <!-- Conversations List -->
        <div class="chat-list">
            <div v-for="conversation in filteredConversations" :key="conversation.id" class="chat-item"
                @click="openConversation(conversation)">
                <div class="chat-avatar">
                    <div class="avatar-circle" :class="getAvatarColor(conversation.id)">
                        <span>{{ getInitials(conversation.name) }}</span>
                    </div>
                    <span v-if="conversation.online" class="online-dot"></span>
                </div>

                <div class="chat-content">
                    <div class="chat-top">
                        <span class="chat-name">{{ conversation.name }}</span>
                        <span class="chat-time" :class="{ 'unread': conversation.unread }">{{ conversation.time
                            }}</span>
                    </div>
                    <div class="chat-bottom">
                        <p class="chat-preview">
                            <i v-if="conversation.lastMessageSent" class="fas fa-check-double"
                                :class="{ 'read': conversation.lastMessageRead }"></i>
                            {{ conversation.lastMessage }}
                        </p>
                        <span v-if="conversation.unreadCount" class="unread-badge">{{ conversation.unreadCount }}</span>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div class="empty-state" v-if="filteredConversations.length === 0">
                <i class="fas fa-comments"></i>
                <p>{{ searchQuery ? 'No results found' : 'No conversations yet' }}</p>
            </div>
        </div>

        <!-- New Message Modal -->
        <MobileSheetModal v-model:show="showNewMessageModal" title="New Message" :show-close="true" size="large">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" v-model="recipientSearch" placeholder="Search contacts..." />
            </div>

            <div class="contact-list">
                <button v-for="recipient in filteredRecipients" :key="recipient.id" class="contact-item"
                    @click="startNewConversation(recipient)">
                    <div class="contact-avatar" :class="getAvatarColor(recipient.id)">
                        <span>{{ getInitials(recipient.name) }}</span>
                    </div>
                    <div class="contact-info">
                        <span class="contact-name">{{ recipient.name }}</span>
                        <span class="contact-dept">{{ recipient.department }}</span>
                    </div>
                </button>
            </div>
        </MobileSheetModal>

        <!-- Chat View Full Page -->
        <ChatViewFullPage 
            :show="showChatView"
            :conversation="activeConversation"
            :messages="chatMessages"
            :is-typing="isTyping"
            @close="showChatView = false"
            @send-message="handleSendMessage"
        />
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import MobileSheetModal from '@mobile/src/components/MobileSheetModal.vue';
import ChatViewFullPage from '../components/ChatViewFullPage.vue';

const router = useRouter();
const route = useRoute();

// State
const searchQuery = ref('');
const recipientSearch = ref('');
const showNewMessageModal = ref(false);
const showChatView = ref(false);
const activeConversation = ref(null);
const newMessage = ref('');
const isTyping = ref(false);

// Quick contacts
const quickContacts = ref([
    { id: 1, name: 'HR', initials: 'HR', color: 'purple', online: true },
    { id: 2, name: 'Manager', initials: 'JM', color: 'blue', online: true },
    { id: 3, name: 'Payroll', initials: 'PT', color: 'green', online: false },
    { id: 4, name: 'IT Help', initials: 'IT', color: 'orange', online: true },
    { id: 5, name: 'Admin', initials: 'AD', color: 'teal', online: false },
    { id: 6, name: 'Training', initials: 'TR', color: 'pink', online: true },
]);

// Sample conversations data
const conversations = ref([
    {
        id: 1,
        name: 'HR Department',
        lastMessage: 'Your leave request has been approved. Let me know if you need anything else.',
        lastMessageSent: false,
        lastMessageRead: true,
        time: '10:24 PM',
        unread: true,
        unreadCount: 1,
        online: true
    },
    {
        id: 2,
        name: 'John Manager',
        lastMessage: 'Had such a great time today! 😊 Let\'s do it again soon!',
        lastMessageSent: false,
        lastMessageRead: true,
        time: '10:24 PM',
        unread: true,
        unreadCount: 1,
        online: false
    },
    {
        id: 3,
        name: 'Payroll Team',
        lastMessage: 'The game last night was crazy! Did you see that final goal?',
        lastMessageSent: true,
        lastMessageRead: true,
        time: '10:24 PM',
        unread: false,
        unreadCount: 0,
        online: true
    },
    {
        id: 4,
        name: 'IT Support',
        lastMessage: 'Morning! Don\'t forget our meeting. Let me know if you need anything then.',
        lastMessageSent: true,
        lastMessageRead: true,
        time: '10:24 PM',
        unread: false,
        unreadCount: 0,
        online: false
    },
    {
        id: 5,
        name: 'Admin Office',
        lastMessage: 'Yo, are you free to catch up later? Got some news!',
        lastMessageSent: false,
        lastMessageRead: false,
        time: 'Yesterday',
        unread: false,
        unreadCount: 0,
        online: false
    }
]);

// Sample recipients
const recipients = ref([
    { id: 1, name: 'HR Department', department: 'Human Resources' },
    { id: 2, name: 'John Manager', department: 'Management' },
    { id: 3, name: 'Payroll Team', department: 'Finance' },
    { id: 4, name: 'IT Support', department: 'Information Technology' },
    { id: 5, name: 'Admin Office', department: 'Administration' },
    { id: 6, name: 'Training Team', department: 'Learning & Development' }
]);

// Chat messages
const chatMessages = ref([]);

// Avatar colors
const avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];

// Computed
const filteredConversations = computed(() => {
    if (!searchQuery.value) return conversations.value;
    const query = searchQuery.value.toLowerCase();
    return conversations.value.filter(conv =>
        conv.name.toLowerCase().includes(query) ||
        conv.lastMessage.toLowerCase().includes(query)
    );
});

const filteredRecipients = computed(() => {
    if (!recipientSearch.value) return recipients.value;
    const query = recipientSearch.value.toLowerCase();
    return recipients.value.filter(r =>
        r.name.toLowerCase().includes(query) ||
        r.department.toLowerCase().includes(query)
    );
});

// Methods
const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
};

const getAvatarColor = (id) => {
    return avatarColors[(id || 0) % avatarColors.length];
};

const getLastSeen = (conversation) => {
    return 'Last seen 2 hours ago';
};

const openQuickContact = (contact) => {
    const recipient = recipients.value.find(r => r.id === contact.id);
    if (recipient) {
        startNewConversation(recipient);
    }
};

const openConversation = (conversation) => {
    activeConversation.value = conversation;
    chatMessages.value = [
        { id: 1, text: 'Hello! How can I help you today?', isSent: false, time: '2:25 PM', read: true },
        { id: 2, text: 'Hi, I wanted to check on my leave request status.', isSent: true, time: '2:26 PM', read: true },
        { id: 3, text: 'Wow, these look amazing! 😍\nWhere are you?', isSent: true, time: '10:24 PM', read: true },
        { id: 4, text: 'Thanks! I\'m at Bali, the weather is perfect! Wish you were here!', isSent: false, time: '10:24 PM', read: true },
        { id: 5, text: 'That sounds incredible! Enjoy your trip, and send more pics! 📸', isSent: true, time: '10:25 PM', read: true }
    ];
    conversation.unread = false;
    conversation.unreadCount = 0;
    showChatView.value = true;
    
    // Update URL with chat parameter
    router.push({ query: { chat: conversation.id } });
};

const startNewConversation = (recipient) => {
    showNewMessageModal.value = false;
    activeConversation.value = {
        id: recipient.id,
        name: recipient.name,
        online: false
    };
    chatMessages.value = [];
    showChatView.value = true;
    
    // Update URL with chat parameter
    router.push({ query: { chat: recipient.id } });
};

const handleSendMessage = (text) => {
    if (!text.trim()) return;

    const now = new Date();
    const time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });

    chatMessages.value.push({
        id: Date.now(),
        text: text,
        isSent: true,
        time: time,
        read: false
    });

    // Simulate response
    isTyping.value = true;
    setTimeout(() => {
        isTyping.value = false;
        chatMessages.value.push({
            id: Date.now() + 1,
            text: 'Thanks for your message! We\'ll get back to you shortly.',
            isSent: false,
            time: time,
            read: true
        });
    }, 2000);
};

// Watch for chat view closing to update URL
watch(showChatView, (newValue) => {
    if (!newValue) {
        // Remove chat query parameter when closing
        router.push({ query: {} });
    }
});

// On mount, check if there's a chat parameter in URL
onMounted(() => {
    const chatId = route.query.chat;
    if (chatId) {
        const conversation = conversations.value.find(c => c.id === parseInt(chatId));
        if (conversation) {
            openConversation(conversation);
        }
    }
});
</script>