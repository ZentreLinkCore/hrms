<template>
    <div class="relative flex flex-col p-4 md:p-6 lg:p-8 gap-5 h-full overflow-hidden">

        <!-- Global loading overlay -->
        <LoadingState :is-visible="isLoading" message="Loading conversations..." />

        <!-- ── Main layout grid ──────────────────────────── -->
        <div class="flex-1 min-h-0 grid grid-cols-1 xl:grid-cols-12 gap-4">

            <!-- Left sidebar: conversations directory -->
            <div class="col-span-12 xl:col-span-3 min-h-0 h-full" :class="{ 'hidden xl:block': activeConversation }">
                <MessagesSidebar :search-query="searchQuery" :active-conversation="activeConversation"
                    :filtered-conversations="filteredConversations" :announcements-list="announcementsList"
                    :channels-list="channelsList" :dms-list="dmsList" @update:search-query="searchQuery = $event"
                    @select="selectConversation" @new-conversation="showNewMessageModal = true" />
            </div>

            <!-- Right area: active chat + ticket panel -->
            <div v-if="activeConversation" class="col-span-12 xl:col-span-9 grid grid-cols-12 gap-4 min-h-0 h-full">

                <!-- Chat area column -->
                <div class="min-h-0 h-full"
                    :class="!isMobile && showTicketPanel && activeLinkedTicket ? 'col-span-12 lg:col-span-8' : 'col-span-12'">
                    <MessagesChatArea :active-conversation="activeConversation" :chat-messages="chatMessages"
                        :target-message-id="targetMessageId"
                        :is-messages-loading="isMessagesLoading" :is-typing="isTyping" :typing-user="typingUser"
                        :model-value="messageInput" :attachments="attachments" :replying-to="replyingTo"
                        :editing-message="editingMessage" :show-emoji-picker="showEmojiPicker"
                        :show-template-picker="showTemplatePicker" :show-mention-dropdown="showMentionDropdown"
                        :show-ticket-panel="showTicketPanel" :active-linked-ticket="activeLinkedTicket"
                        :recipients="recipients" :is-read-only-conversation="isReadOnlyConversation"
                        @back="activeConversation = null" @view-profile="viewEmployeeProfile"
                        @toggle-ticket-panel="showTicketPanel = !showTicketPanel" @mock-action="mockAction"
                        @toggle-reaction="toggleReaction" @reply-to="replyingTo = $event"
                        @edit-message="(msg) => { editingMessage = msg; messageInput = msg.text; }"
                        @forward-message="forwardMessage" @delete-message="deleteMessage"
                        @update:model-value="onMessageInput" @cancel-reply="replyingTo = null"
                        @cancel-edit="editingMessage = null; messageInput = ''" @remove-attachment="removeAttachment"
                        @add-attachment="addMockAttachment" @inject-emoji="injectEmoji"
                        @inject-template="injectTemplate"
                        @inject-mention="(name) => { messageInput += `${name} `; showMentionDropdown = false; }"
                        @toggle-emoji="showEmojiPicker = !showEmojiPicker; showTemplatePicker = false;"
                        @toggle-template="showTemplatePicker = !showTemplatePicker; showEmojiPicker = false;"
                        @toggle-mention="showMentionDropdown = !showMentionDropdown" @send="handleSendMessage"
                        @scroll-bottom="markActiveAsRead" />
                </div>

                <!-- Collapsible right ticket panel (Desktop only) -->
                <div v-if="!isMobile && showTicketPanel && activeLinkedTicket"
                    class="col-span-12 lg:col-span-4 bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 flex flex-col h-full overflow-y-auto scrollbar">

                    <!-- Panel header -->
                    <div
                        class="flex items-center justify-between px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                        <h4
                            class="text-xs font-bold uppercase text-slate-800 dark:text-white tracking-wider flex items-center gap-2">
                            <i class="mdi mdi-ticket-outline text-teal-500"></i>
                            Linked HR Ticket
                        </h4>
                        <button @click="showTicketPanel = false"
                            class="inline-flex items-center justify-center w-7 h-7 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all">
                            <i class="mdi mdi-close text-base leading-none"></i>
                        </button>
                    </div>

                    <!-- Ticket content -->
                    <div class="p-4 space-y-4">
                        <!-- Ticket card -->
                        <div
                            class="p-3.5 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span
                                    class="text-[9px] font-bold uppercase bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-400 px-2 py-0.5 rounded-md">
                                    {{ activeLinkedTicket.type.toUpperCase() }}
                                </span>
                                <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                                    {{ activeLinkedTicket.id }}
                                </span>
                            </div>
                            <h5 class="text-xs font-bold text-slate-800 dark:text-white leading-snug">
                                {{ activeLinkedTicket.title }}
                            </h5>
                            <div class="flex items-center gap-2 mt-2.5 text-[10px]">
                                <span class="text-slate-500 dark:text-slate-400">Status:</span>
                                <span class="font-bold uppercase" :class="{
                                    'text-amber-500': activeLinkedTicket.statusColor === 'amber',
                                    'text-emerald-500': activeLinkedTicket.statusColor === 'green',
                                    'text-blue-500': activeLinkedTicket.statusColor === 'blue',
                                }">{{ activeLinkedTicket.status }}</span>
                            </div>
                        </div>

                        <!-- Activity timeline -->
                        <div>
                            <h6
                                class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-3">
                                Activity History
                            </h6>
                            <div
                                class="relative border-l border-slate-200 dark:border-slate-700 pl-4 ml-2 space-y-4 text-xs">
                                <div class="relative">
                                    <span
                                        class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800 block"></span>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Ticket Created</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Leave request
                                        registered in system.</p>
                                </div>
                                <div class="relative">
                                    <span
                                        class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full ring-4 ring-white dark:ring-slate-800 block"
                                        :class="activeLinkedTicket.status === 'Pending Approval'
                                            ? 'bg-amber-500 animate-pulse'
                                            : 'bg-emerald-500'"></span>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Pending Manager
                                        Review</p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Notification sent
                                        to supervisor.</p>
                                </div>
                                <div v-if="activeLinkedTicket.status === 'Resolved'" class="relative">
                                    <span
                                        class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800 block"></span>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Approved & Resolved
                                    </p>
                                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Deducted from
                                        accruals balance.</p>
                                </div>
                            </div>
                        </div>

                        <button @click="mockAction('View Portal Ticket')"
                            class="w-full py-2 text-xs font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-xl transition-all">
                            Open Full Ticket Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty state when no conversation is selected -->
            <div v-else
                class="hidden xl:flex xl:col-span-9 bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 flex-col items-center justify-center text-center">
                <div
                    class="w-20 h-20 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center mb-5 shadow-inner">
                    <i class="mdi mdi-chat-outline text-teal-500 dark:text-teal-400 text-4xl"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
                    Welcome to ZentreLink Chat
                </h3>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 max-w-xs mt-2 leading-relaxed">
                    Select a channel or direct message from the sidebar to start communicating with your team.
                </p>
                <button @click="showNewMessageModal = true"
                    class="mt-5 inline-flex items-center gap-2 px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl text-xs font-semibold transition-all">
                    <i class="mdi mdi-plus text-sm leading-none"></i>
                    Start Conversation
                </button>
            </div>
        </div>

        <!-- ── Employee Profile Modal ─────────────────── -->
        <Modal v-model:show="showProfileModal" dialogClass="max-w-md">
            <div v-if="selectedProfile" class="overflow-hidden rounded-2xl">
                <!-- Banner -->
                <div
                    class="h-24 bg-linear-to-tr from-teal-500 to-indigo-600 dark:from-teal-600 dark:to-indigo-700 relative">
                    <button @click="showProfileModal = false"
                        class="absolute top-3 right-3 text-white/80 hover:text-white bg-black/20 hover:bg-black/40 rounded-full p-1.5 transition-all">
                        <i class="mdi mdi-close text-base leading-none"></i>
                    </button>
                </div>
                <!-- Body -->
                <div class="px-6 pb-6 bg-white dark:bg-slate-800 relative">
                    <div class="absolute -top-10 left-6">
                        <div class="w-20 h-20 rounded-2xl border-4 border-white dark:border-slate-800 shadow-lg flex items-center justify-center text-white text-xl font-black"
                            :class="getAvatarGradient(selectedProfile.avatarColor)">
                            {{ getInitials(selectedProfile.name) }}
                        </div>
                    </div>
                    <div class="pt-12 space-y-4">
                        <div>
                            <h3 class="text-base font-black text-slate-900 dark:text-white">{{ selectedProfile.name }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                                {{ selectedProfile.jobTitle }} ·
                                <span class="text-teal-600 dark:text-teal-400">{{ selectedProfile.department }}</span>
                            </p>
                        </div>
                        <div
                            class="grid grid-cols-2 gap-4 py-4 border-y border-slate-100 dark:border-slate-700 text-xs">
                            <div>
                                <span
                                    class="block text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Status</span>
                                <span class="font-semibold text-slate-800 dark:text-slate-200">{{
                                    selectedProfile.employmentStatus }}</span>
                            </div>
                            <div>
                                <span
                                    class="block text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Manager</span>
                                <span class="font-semibold text-slate-800 dark:text-slate-200 truncate block">{{
                                    selectedProfile.reportingManager }}</span>
                            </div>
                            <div>
                                <span
                                    class="block text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Email</span>
                                <span class="font-medium text-slate-700 dark:text-slate-300 break-all">{{
                                    selectedProfile.email }}</span>
                            </div>
                            <div>
                                <span
                                    class="block text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-0.5">Contact</span>
                                <span class="font-medium text-slate-700 dark:text-slate-300">{{ selectedProfile.phone
                                }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2.5">
                            <button @click="showProfileModal = false; mockAction('Start direct message')"
                                class="flex-1 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold text-xs rounded-xl transition-all shadow-sm shadow-teal-500/20 text-center cursor-pointer active:scale-95">
                                Send Message
                            </button>
                            <button @click="mockAction('View full profile')"
                                class="flex-1 py-2.5 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 font-semibold text-xs rounded-xl transition-all text-center cursor-pointer">
                                Full Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Modal>

        <!-- ── New Conversation Modal ──────────────────── -->
        <Modal v-model:show="showNewMessageModal" dialogClass="max-w-md">
            <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">New Conversation</h3>
                <button @click="showNewMessageModal = false"
                    class="inline-flex items-center justify-center w-7 h-7 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all">
                    <i class="mdi mdi-close text-base leading-none"></i>
                </button>
            </div>
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
                <div class="relative">
                    <i
                        class="mdi mdi-magnify absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 text-lg"></i>
                    <input type="text" v-model="recipientSearch" placeholder="Search people or departments..."
                        class="w-full pl-10 pr-4 py-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all outline-none" />
                </div>
            </div>
            <div class="max-h-64 overflow-y-auto p-2 scrollbar">
                <template v-if="filteredRecipients.length > 0">
                    <button v-for="recipient in filteredRecipients" :key="recipient.id"
                        @click="startNewConversation(recipient)"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-all text-left">
                        <div class="relative shrink-0">
                            <img v-if="recipient.avatar" :src="recipient.avatar"
                                class="w-10 h-10 rounded-xl object-cover shadow-sm border border-slate-200/50 dark:border-slate-700/80" />
                            <div v-else
                                class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-xs shadow-sm"
                                :class="getAvatarGradient(getAvatarColor(recipient.id))">
                                {{ getInitials(recipient.name) }}
                            </div>
                        </div>
                        <div class="min-w-0">
                            <h5 class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">
                                {{ recipient.name }}
                            </h5>
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">
                                {{ recipient.department }}<span v-if="recipient.jobTitle"> · {{ recipient.jobTitle
                                }}</span>
                            </span>
                        </div>
                    </button>
                </template>
                <div v-else class="py-10 text-center">
                    <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No contacts found</p>
                </div>
            </div>
            <div
                class="px-5 py-3 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 flex justify-end">
                <button @click="showNewMessageModal = false"
                    class="inline-flex items-center gap-1.5 px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-xl text-xs font-semibold transition-all shadow-sm">
                    Cancel
                </button>
            </div>
        </Modal>

        <!-- ── Linked HR Ticket Modal (Mobile only) ─────────────────── -->
        <Modal :show="isMobile && showTicketPanel && activeLinkedTicket" @update:show="showTicketPanel = $event"
            dialogClass="max-w-md">
            <div class="overflow-hidden rounded-2xl bg-white dark:bg-slate-800">
                <!-- Panel header -->
                <div
                    class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 shrink-0">
                    <h4
                        class="text-sm font-bold uppercase text-slate-800 dark:text-white tracking-wider flex items-center gap-2">
                        <i class="mdi mdi-ticket-outline text-teal-500 text-lg"></i>
                        Linked HR Ticket
                    </h4>
                    <button @click="showTicketPanel = false"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all">
                        <i class="mdi mdi-close text-lg leading-none"></i>
                    </button>
                </div>

                <!-- Ticket content -->
                <div class="p-5 space-y-4 max-h-[70vh] overflow-y-auto scrollbar">
                    <!-- Ticket card -->
                    <div
                        class="p-4 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-700">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span
                                class="text-[9px] font-bold uppercase bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-400 px-2.5 py-0.5 rounded-md">
                                {{ activeLinkedTicket.type.toUpperCase() }}
                            </span>
                            <span class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                                {{ activeLinkedTicket.id }}
                            </span>
                        </div>
                        <h5 class="text-xs font-bold text-slate-800 dark:text-white leading-snug">
                            {{ activeLinkedTicket.title }}
                        </h5>
                        <div class="flex items-center gap-2 mt-2.5 text-[10px]">
                            <span class="text-slate-500 dark:text-slate-400">Status:</span>
                            <span class="font-bold uppercase" :class="{
                                'text-amber-500': activeLinkedTicket.statusColor === 'amber',
                                'text-emerald-500': activeLinkedTicket.statusColor === 'green',
                                'text-blue-500': activeLinkedTicket.statusColor === 'blue',
                            }">{{ activeLinkedTicket.status }}</span>
                        </div>
                    </div>

                    <!-- Activity timeline -->
                    <div>
                        <h6
                            class="text-[10px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider mb-3">
                            Activity History
                        </h6>
                        <div
                            class="relative border-l border-slate-200 dark:border-slate-700 pl-4 ml-2 space-y-4 text-xs">
                            <div class="relative">
                                <span
                                    class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800 block"></span>
                                <p class="font-semibold text-slate-800 dark:text-slate-200">Ticket Created</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Leave request
                                    registered in system.</p>
                            </div>
                            <div class="relative">
                                <span
                                    class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full ring-4 ring-white dark:ring-slate-800 block"
                                    :class="activeLinkedTicket.status === 'Pending Approval'
                                        ? 'bg-amber-500 animate-pulse'
                                        : 'bg-emerald-500'"></span>
                                <p class="font-semibold text-slate-800 dark:text-slate-200">Pending Manager
                                    Review</p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Notification sent
                                    to supervisor.</p>
                            </div>
                            <div v-if="activeLinkedTicket.status === 'Resolved'" class="relative">
                                <span
                                    class="absolute left-[-21px] top-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800 block"></span>
                                <p class="font-semibold text-slate-800 dark:text-slate-200">Approved & Resolved
                                </p>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Deducted from
                                    accruals balance.</p>
                            </div>
                        </div>
                    </div>

                    <button @click="showTicketPanel = false; mockAction('View Portal Ticket')"
                        class="w-full py-2.5 text-xs font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-xl transition-all">
                        Open Full Ticket Details
                    </button>
                </div>
            </div>
        </Modal>
    </div>
</template>

<script setup>
import { computed, watch, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { useMediaQuery } from '@vueuse/core';
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import { useToast } from 'vue-toastification';
import { useMessages } from '../composables/useMessages';

import MessagesHeader from '../components/MessagesHeader.vue';
import MessagesSidebar from '../components/MessagesSidebar.vue';
import MessagesChatArea from '../components/MessagesChatArea.vue';

const toast = useToast();
const route = useRoute();

// True for screens narrower than Tailwind's `lg` breakpoint (1024 px)
// — below this the ticket side-panel would be unusably thin, so we use a modal instead
const isMobile = useMediaQuery('(max-width: 1023px)');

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
    getInitials,
    getAvatarColor,
    selectConversation,
    startNewConversation,
    handleSendMessage,

    attachments,
    addMockAttachment,
    removeAttachment,
    replyingTo,
    editingMessage,
    showEmojiPicker,
    showTemplatePicker,
    showMentionDropdown,
    injectTemplate,
    injectEmoji,

    showTicketPanel,
    activeLinkedTicket,

    showProfileModal,
    selectedProfile,
    viewEmployeeProfile,

    toggleReaction,
    deleteMessage,
    forwardMessage,

    activeRole,
    isReadOnlyConversation,
    markActiveAsRead,
} = useMessages();

// On mobile: close the ticket panel whenever the active conversation changes.
// useMessages.js auto-sets showTicketPanel = true when a linked ticket exists,
// which would immediately pop the modal open — not what we want on mobile.
watch(activeConversation, () => {
    if (isMobile.value) showTicketPanel.value = false;
});

// Stats for the page header
const stats = computed(() => ({
    total: conversations.value.length,
    unread: conversations.value.filter(c => c.unread).length,
    online: conversations.value.filter(c => c.online).length,
    channels: channelsList.value.length,
}));

// Avatar gradient mapper (shared helper)
const getAvatarGradient = (color) => {
    const map = {
        purple: 'bg-linear-to-tr from-purple-500 to-indigo-600 dark:from-purple-600 dark:to-indigo-700',
        blue: 'bg-linear-to-tr from-blue-500 to-indigo-600 dark:from-blue-600 dark:to-indigo-700',
        green: 'bg-linear-to-tr from-emerald-400 to-teal-600 dark:from-emerald-500 dark:to-teal-700',
        orange: 'bg-linear-to-tr from-amber-400 to-orange-600 dark:from-amber-500 dark:to-orange-700',
        teal: 'bg-linear-to-tr from-teal-400 to-cyan-600 dark:from-teal-500 dark:to-cyan-700',
        pink: 'bg-linear-to-tr from-pink-400 to-rose-600 dark:from-pink-500 dark:to-rose-700',
        indigo: 'bg-linear-to-tr from-indigo-500 to-violet-700 dark:from-indigo-600 dark:to-violet-800',
    };
    return map[color] || map.indigo;
};

// Handle messageInput updates from the composer (includes @ mention detection)
const onMessageInput = (value) => {
    messageInput.value = value;
    if (value.endsWith('@')) {
        showMentionDropdown.value = true;
    } else if (!value.includes('@') || value.endsWith(' ')) {
        showMentionDropdown.value = false;
    }
};

// Toast notification helper for preview actions
const mockAction = (name) => {
    toast.info(`${name} is currently a preview feature.`, { timeout: 2000 });
};

const targetMessageId = computed(() => {
    const mid = route.query.message_id || route.query.thread_root_id;
    return mid ? Number(mid) : null;
});

const handleRouteQuery = async () => {
    const convId = route.query.conversation_id ? parseInt(route.query.conversation_id, 10) : null;
    const msgId = (route.query.message_id || route.query.thread_root_id)
        ? parseInt(String(route.query.message_id || route.query.thread_root_id), 10)
        : null;
    const recipientId = route.query.recipient_id ? parseInt(route.query.recipient_id, 10) : null;

    if (convId) {
        let conv = conversations.value.find(c => Number(c.id) === convId);
        if (!conv && isLoading.value) {
            const unwatch = watch(isLoading, async (loading) => {
                if (!loading) {
                    unwatch();
                    const found = conversations.value.find(c => Number(c.id) === convId);
                    if (found) {
                        await selectConversation(found, msgId);
                    }
                }
            });
            return;
        }

        if (conv) {
            if (!activeConversation.value || Number(activeConversation.value.id) !== convId) {
                await selectConversation(conv, msgId);
            }
        } else {
            try {
                const res = await window.http.get('api/employee/messages/conversations');
                const all = res.data?.data || [];
                const found = all.find(c => Number(c.id) === convId);
                if (found) {
                    const exists = conversations.value.find(c => c.id === found.id);
                    if (!exists) {
                        conversations.value.unshift(found);
                    }
                    await selectConversation(found, msgId);
                }
            } catch (err) {
                console.error('[Messages] Failed to load conversation by query id:', err);
            }
        }
    } else if (recipientId) {
        isLoading.value = true;
        try {
            const res = await window.http.post('api/employee/messages/conversations', {
                recipient_id: recipientId
            });
            if (res.data && res.data.success && res.data.data) {
                const conv = res.data.data;
                const exists = conversations.value.find(c => c.id === conv.id);
                if (!exists) {
                    conversations.value.unshift(conv);
                }
                selectConversation(exists || conv, msgId);
            }
        } catch (err) {
            console.error('[Messages] Failed to auto-start conversation:', err);
        } finally {
            isLoading.value = false;
        }
    }
};

onMounted(async () => {
    await handleRouteQuery();
});

watch(() => [route.query.conversation_id, route.query.message_id, route.query.recipient_id], () => {
    handleRouteQuery();
});
</script>

<style scoped>
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(20, 184, 166, 0.2) transparent;
}

.scrollbar::-webkit-scrollbar {
    width: 4px;
}

.scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.scrollbar::-webkit-scrollbar-thumb {
    background: rgba(20, 184, 166, 0.2);
    border-radius: 10px;
}

.scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(20, 184, 166, 0.4);
}
</style>
