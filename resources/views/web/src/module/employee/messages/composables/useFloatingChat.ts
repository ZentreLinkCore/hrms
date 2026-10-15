import { ref, computed } from "vue";
import type { Router } from "vue-router";
import type { MessageConversation, MessageItem } from "../types/types.messages";

export interface DockedChatWindow {
    conversationId: number;
    conversation?: MessageConversation | null;
    isMinimized: boolean;
    unreadCount: number;
    activeThreadRoot?: MessageItem | null;
}

// Module-level shared singleton state
const dockedWindows = ref<DockedChatWindow[]>([]);
const MAX_ACTIVE_WINDOWS = 2;

export function useFloatingChat() {
    const activeWindows = computed(() => dockedWindows.value.filter(w => !w.isMinimized));
    const minimizedWindows = computed(() => dockedWindows.value.filter(w => w.isMinimized));

    const enforceMaxActive = (targetConversationId?: number) => {
        const active = dockedWindows.value.filter(w => !w.isMinimized);
        if (active.length > MAX_ACTIVE_WINDOWS) {
            // Find the oldest active window that is NOT the newly activated one and minimize it
            const toMinimize = active.find(w => w.conversationId !== targetConversationId) || active[0];
            if (toMinimize) {
                toMinimize.isMinimized = true;
            }
        }
    };

    const openFloatingChat = (conversationId: number, conversationData?: MessageConversation | null) => {
        const numericId = Number(conversationId);
        const existing = dockedWindows.value.find(w => Number(w.conversationId) === numericId);

        if (existing) {
            existing.isMinimized = false;
            existing.unreadCount = 0;
            if (conversationData && !existing.conversation) {
                existing.conversation = conversationData;
            }
            enforceMaxActive(numericId);
            return;
        }

        // New window to open
        const newWindow: DockedChatWindow = {
            conversationId: numericId,
            conversation: conversationData || null,
            isMinimized: false,
            unreadCount: 0,
            activeThreadRoot: null,
        };

        dockedWindows.value.push(newWindow);
        enforceMaxActive(numericId);
    };

    const minimizeChat = (conversationId: number) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem) {
            windowItem.isMinimized = true;
        }
    };

    const restoreChat = (conversationId: number) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem) {
            windowItem.isMinimized = false;
            windowItem.unreadCount = 0;
            enforceMaxActive(numericId);
        }
    };

    const toggleMinimizeChat = (conversationId: number) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (!windowItem) return;

        if (windowItem.isMinimized) {
            restoreChat(numericId);
        } else {
            minimizeChat(numericId);
        }
    };

    const closeChat = (conversationId: number) => {
        const numericId = Number(conversationId);
        dockedWindows.value = dockedWindows.value.filter(w => Number(w.conversationId) !== numericId);
    };

    const expandToFullView = (conversationId: number, router: Router) => {
        const numericId = Number(conversationId);
        // Close floating window instance when expanding to full view
        closeChat(numericId);
        if (router) {
            router.push({
                path: "/messages",
                query: { conversation_id: numericId },
            });
        }
    };

    const openThreadInDock = (conversationId: number, rootMessage: MessageItem) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem) {
            windowItem.activeThreadRoot = rootMessage;
        }
    };

    const closeThreadInDock = (conversationId: number) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem) {
            windowItem.activeThreadRoot = null;
        }
    };

    const updateWindowConversation = (conversationId: number, data: MessageConversation) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem) {
            windowItem.conversation = data;
        }
    };

    const incrementUnread = (conversationId: number) => {
        const numericId = Number(conversationId);
        const windowItem = dockedWindows.value.find(w => Number(w.conversationId) === numericId);
        if (windowItem && windowItem.isMinimized) {
            windowItem.unreadCount = (windowItem.unreadCount || 0) + 1;
        }
    };

    return {
        dockedWindows,
        activeWindows,
        minimizedWindows,
        openFloatingChat,
        minimizeChat,
        restoreChat,
        toggleMinimizeChat,
        closeChat,
        expandToFullView,
        openThreadInDock,
        closeThreadInDock,
        updateWindowConversation,
        incrementUnread,
    };
}
