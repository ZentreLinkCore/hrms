import { computed, shallowRef, type Ref } from 'vue';
import { useRouter } from 'vue-router';
import type { MessageConversation } from '../types/types.messages';

export type OpenConversationHandler = (conversationId: number, messageId?: number | null) => Promise<void>;

export interface MessagesPageBridge {
  conversations: Ref<MessageConversation[]>;
  currentUserId: Ref<number | null>;
  /** Selects the conversation (loading it first if the list does not have it) and, when given, jumps to a message. */
  openConversation: OpenConversationHandler;
}

// Module-level shared singleton: the Messages page registers itself here, and the navbar search bar, which lives in
// a different component tree, reads it. `useMessages()` keeps its state per call, so the navbar must not call it:
// that would create a second, detached copy of the conversations, the open chat and the websocket subscriptions.
const activePage = shallowRef<MessagesPageBridge | null>(null);

export function useMessagesNavigation() {
  const router = useRouter();

  const conversations = computed<MessageConversation[]>(() => activePage.value?.conversations.value ?? []);
  const currentUserId = computed<number | null>(() => activePage.value?.currentUserId.value ?? null);

  /** Returns the function that unregisters the page again (call it when the page unmounts). */
  const registerPage = (bridge: MessagesPageBridge) => {
    activePage.value = bridge;
    return () => {
      if (activePage.value === bridge) activePage.value = null;
    };
  };

  const openConversation: OpenConversationHandler = async (conversationId, messageId = null) => {
    if (activePage.value) {
      await activePage.value.openConversation(conversationId, messageId);
      return;
    }

    // The page is not mounted yet (its route is still loading): its route-query handling picks the request up.
    await router
      .push({
        path: '/messages',
        query: {
          conversation_id: String(conversationId),
          ...(messageId ? { target_message_id: String(messageId) } : {}),
        },
      })
      .catch(() => {});
  };

  return { conversations, currentUserId, registerPage, openConversation };
}
