<template>
    <MobileSheetModal 
        v-model:show="showSheet" 
        title="Support"
        :show-close="true"
        size="large"
    >
        <template #header>
            <div class="support-header">
                <div class="support-avatar">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="support-info">
                    <h3>HR Support</h3>
                    <p class="support-status">Usually responds within 1 hour</p>
                </div>
            </div>
        </template>
        
        <div class="support-chat-messages" ref="chatRef">
            <div class="support-message received">
                <div class="message-bubble">
                    <p>Hello! How can we help you today?</p>
                    <span class="message-time">Support Team</span>
                </div>
            </div>
            <div 
                v-for="message in messages" 
                :key="message.id"
                class="support-message"
                :class="{ 'sent': message.isSent, 'received': !message.isSent }"
            >
                <div class="message-bubble">
                    <p>{{ message.text }}</p>
                    <span class="message-time">{{ message.time }}</span>
                </div>
            </div>
        </div>

        <template #footer>
            <div class="support-input-container">
                <input 
                    type="text" 
                    v-model="inputMessage" 
                    placeholder="Describe your issue..."
                    @keyup.enter="sendMessage"
                />
                <button @click="sendMessage" :disabled="!inputMessage.trim()">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </template>
    </MobileSheetModal>
</template>

<script setup>
import { ref, computed } from 'vue';
import MobileSheetModal from '@mobile/src/components/MobileSheetModal.vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show']);

const showSheet = computed({
    get: () => props.show,
    set: (value) => emit('update:show', value)
});

const chatRef = ref(null);
const inputMessage = ref('');
const messages = ref([]);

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
    
    inputMessage.value = '';
    // TODO: Send to support API
};
</script>
