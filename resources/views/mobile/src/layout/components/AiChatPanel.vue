<template>
    <div class="ai-chat-panel" :class="{ 'show': show }">
        <div class="ai-chat-header">
            <div class="ai-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="ai-info">
                <span class="ai-name">HR Assistant</span>
                <span class="ai-status">Online • Ready to help</span>
            </div>
            <button class="ai-close-btn" @click="$emit('update:show', false)">
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>
        <div class="ai-chat-messages" ref="chatMessagesRef">
            <div class="ai-message received">
                <div class="message-bubble">
                    <p>👋 Hi! I'm your HR Assistant. I can help you with:</p>
                    <ul>
                        <li>Leave balance inquiries</li>
                        <li>Payslip questions</li>
                        <li>Policy information</li>
                        <li>Application status</li>
                    </ul>
                    <p>How can I assist you today?</p>
                </div>
            </div>
            <div 
                v-for="message in messages" 
                :key="message.id"
                class="ai-message"
                :class="{ 'sent': message.isSent, 'received': !message.isSent }"
            >
                <div class="message-bubble">
                    <p>{{ message.text }}</p>
                    <span class="message-time">{{ message.time }}</span>
                </div>
            </div>
            <div v-if="isTyping" class="ai-message received">
                <div class="message-bubble typing">
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                    <span class="typing-dot"></span>
                </div>
            </div>
        </div>
        <div class="ai-quick-actions">
            <button @click="sendQuickAction('What is my leave balance?')">📅 Leave Balance</button>
            <button @click="sendQuickAction('Show my pending applications')">📋 Pending Apps</button>
            <button @click="sendQuickAction('When is the next holiday?')">🎉 Holidays</button>
        </div>
        <div class="ai-chat-input">
            <input 
                type="text" 
                v-model="inputMessage" 
                placeholder="Ask me anything..."
                @keyup.enter="sendMessage"
            />
            <button @click="sendMessage" :disabled="!inputMessage.trim()">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

defineEmits(['update:show']);

const chatMessagesRef = ref(null);
const inputMessage = ref('');
const messages = ref([]);
const isTyping = ref(false);

const getAiResponse = (question) => {
    const q = question.toLowerCase();
    if (q.includes('leave balance')) {
        return '📅 Based on your records, you have:\n• Vacation Leave: 10 days\n• Sick Leave: 5 days\n• Emergency Leave: 3 days\n\nWould you like to apply for a leave?';
    } else if (q.includes('pending')) {
        return '📋 You have 2 pending applications:\n1. Leave Request (Jan 15-16)\n2. Overtime Request (Jan 20)\n\nYou can check the status in the Application Status page.';
    } else if (q.includes('holiday')) {
        return '🎉 The next upcoming holiday is:\n• February 25, 2026 - EDSA Revolution Anniversary\n\nWould you like to see all holidays this year?';
    } else if (q.includes('payslip')) {
        return '💰 Your latest payslip for January 2026 is available. You can view it in the Payslip section under your Profile.';
    } else {
        return "I understand you're asking about \"" + question + "\". Let me connect you with our HR team for more specific assistance. In the meantime, you can also check our FAQ section or use the Support Chat for urgent matters.";
    }
};

const sendMessage = () => {
    if (!inputMessage.value.trim()) return;
    
    const now = new Date();
    const time = now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
    
    messages.value.push({
        id: Date.now(),
        text: inputMessage.value,
        isSent: true,
        time: time
    });
    
    const userQuestion = inputMessage.value;
    inputMessage.value = '';
    
    // Simulate AI response
    isTyping.value = true;
    setTimeout(() => {
        isTyping.value = false;
        messages.value.push({
            id: Date.now() + 1,
            text: getAiResponse(userQuestion),
            isSent: false,
            time: time
        });
    }, 1500);
};

const sendQuickAction = (question) => {
    inputMessage.value = question;
    sendMessage();
};
</script>
