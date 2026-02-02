<template>
    <FullPageModal :show="show" @update:show="$emit('update:show', $event)" @back="$emit('close')">
        <div class="chat-page">
            <div class="chat-page-header" v-if="conversation">
                <button class="back-btn" @click="$emit('close')">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="chat-user-info">
                    <div class="chat-page-avatar" :class="getAvatarColor(conversation.id)">
                        <span>{{ getInitials(conversation.name) }}</span>
                    </div>
                    <div class="chat-page-details">
                        <span class="chat-page-name">{{ conversation.name }}</span>
                        <span class="chat-page-status">
                            {{ conversation.online ? 'Online' : getLastSeen() }}
                        </span>
                    </div>
                </div>
                <div class="chat-page-actions">
                    <button class="action-btn call"><i class="fas fa-phone"></i></button>
                    <button class="action-btn video"><i class="fas fa-video"></i></button>
                </div>
            </div>

            <div class="chat-page-messages" ref="chatMessagesRef">
                <div v-for="message in messages" :key="message.id" class="message-row"
                    :class="message.isSent ? 'sent' : 'received'">
                    <div class="message-bubble">
                        <p>{{ message.text }}</p>
                        <div class="message-meta">
                            <span v-if="message.isSent" class="message-time-right">{{ message.time }}</span>
                            <span v-else class="message-time-left">{{ message.time }}</span>
                            <i v-if="message.isSent" class="fas fa-check-double" :class="{ 'read': message.read }"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="typing-bar" v-if="isTyping">
                <span>{{ conversation?.name }}, is typing...</span>
            </div>

            <div class="chat-page-input">
                <button class="attach-btn"><i class="fas fa-plus"></i></button>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        v-model="messageInput" 
                        placeholder="Type Here..." 
                        @keyup.enter="handleSendMessage" 
                    />
                    <button class="mic-btn"><i class="fas fa-microphone"></i></button>
                </div>
                <button 
                    class="send-btn" 
                    :class="{ 'active': messageInput.trim() }" 
                    @click="handleSendMessage"
                    :disabled="!messageInput.trim()"
                >
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </FullPageModal>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import FullPageModal from '@mobile/src/components/FullPageModal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    conversation: {
        type: Object,
        default: null
    },
    messages: {
        type: Array,
        default: () => []
    },
    isTyping: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['close', 'update:show', 'send-message']);

const messageInput = ref('');
const chatMessagesRef = ref(null);

// Avatar colors
const avatarColors = ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'];

// Methods
const getInitials = (name) => {
    if (!name) return '?';
    return name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
};

const getAvatarColor = (id) => {
    return avatarColors[(id || 0) % avatarColors.length];
};

const getLastSeen = () => {
    return 'Last seen 2 hours ago';
};

const handleSendMessage = () => {
    if (!messageInput.value.trim()) return;
    
    emit('send-message', messageInput.value);
    messageInput.value = '';
};

const scrollToBottom = () => {
    nextTick(() => {
        if (chatMessagesRef.value) {
            chatMessagesRef.value.scrollTop = chatMessagesRef.value.scrollHeight;
        }
    });
};

// Watch for new messages and scroll
watch(() => props.messages.length, () => {
    scrollToBottom();
});

// Watch for show prop to scroll when opened
watch(() => props.show, (newVal) => {
    if (newVal) {
        scrollToBottom();
    }
});

// Expose scrollToBottom for parent component
defineExpose({
    scrollToBottom
});
</script>
