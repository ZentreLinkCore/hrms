import http from "@/app/axios/axiosInstance";
import type { MessageItem, Attachment, SearchMessagesParams, SearchMessagesResponse } from '../types/types.messages'; // adjust path as needed

export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    // `aroundId` loads a window of messages on both sides of that message (used to jump to a search hit).
    getMessages: async (conversationId: number, sinceId: number | null = null, aroundId: number | null = null) => {
      const params: Record<string, number> = {};
      if (sinceId !== null) params.since_id = sinceId;
      if (aroundId !== null) params.around_id = aroundId;
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, { params });
      return response.data;
    },

    sendMessage: async (
      conversationId: number,
      text: string,
      replyTo: MessageItem | number | null = null,
      attachments: Attachment[] = [],
      isThreadBroadcast: boolean = false,
      linkedTicket: any = null,
      mentions: any[] = []
    ) => {
      const replyId = typeof replyTo === 'object' && replyTo !== null ? replyTo.id : replyTo;
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages`, {
        text,
        reply_to: replyId,
        reply_to_id: replyId,
        is_thread_broadcast: isThreadBroadcast,
        attachments,
        linked_ticket: linkedTicket,
        mentions
      });
      return response.data;
    },

    getThreadReplies: async (conversationId: number, messageId: number) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/thread`);
      return response.data;
    },

    markThreadAsRead: async (conversationId: number, messageId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/thread/read`);
      return response.data;
    },

    sendTypingEvent: async (conversationId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/typing`);
      return response.data;
    },

    getRecipients: async () => {
      const response = await http.get("api/employee/messages/recipients");
      return response.data;
    },

    createConversation: async (recipientId: number) => {
      const response = await http.post("api/employee/messages/conversations", {
        recipient_id: recipientId
      });
      return response.data;
    },

    getEmployeeProfile: async (employeeId: number) => {
      const response = await http.get(`api/employee/messages/employee-profile/${employeeId}`);
      return response.data;
    },

    /**
     * Toggle a reaction emoji on a message.
     * Returns the full updated reactions array (with reactors) from the server.
     */
    toggleReaction: async (conversationId: number, messageId: number, emoji: string) => {
      const response = await http.post(
        `api/employee/messages/conversations/${conversationId}/messages/${messageId}/reactions`,
        { emoji }
      );
      return response.data;
    },

    markConversationAsRead: async (conversationId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/read`);
      return response.data;
    },

    searchMentions: async (params: { conversation_id?: number; q?: string; limit?: number }) => {
      const response = await http.get("api/employee/mentions/search", { params });
      return response.data?.data || { people: [], positions: [], units: [], special: [], custom: [] };
    },

    // The controller answers { data, messages, users, conversations, channel, pagination }, where `data` is only the
    // messages array, so the envelope itself is returned, normalized for the caller.
    searchMessages: async (params: SearchMessagesParams): Promise<SearchMessagesResponse> => {
      const response = await http.get("api/employee/messages/search", { params });
      const raw = response.data ?? {};
      const messages = Array.isArray(raw.messages) ? raw.messages : Array.isArray(raw.data) ? raw.data : [];
      return {
        messages,
        users: Array.isArray(raw.users) ? raw.users : [],
        conversations: Array.isArray(raw.conversations) ? raw.conversations : [],
        channel: raw.channel ?? null,
        pagination: {
          current_page: Number(raw.pagination?.current_page ?? 1),
          per_page: Number(raw.pagination?.per_page ?? messages.length),
          total: Number(raw.pagination?.total ?? messages.length),
          has_more: Boolean(raw.pagination?.has_more),
        },
      };
    },

    // Joins a public channel, or files a join request when the channel needs approval (`requires_approval`).
    joinChannel: async (conversationId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/join`);
      return response.data;
    },

    askAIAssistant: async (query: string) => {
      // Retained as placeholder/mock fallback
      await new Promise(resolve => setTimeout(resolve, 800));
      return {
        success: true,
        answer: "I'm here to assist you. How can I help you today?"
      };
    },

    getChannelSections: async () => {
      const response = await http.get("api/employee/messages/channel-sections");
      return response.data;
    },

    saveChannelSection: async (data: {
      id?: string | number;
      name: string;
      original_name?: string;
      icon?: string;
      conversation_ids?: number[];
      conversationIds?: number[];
    }) => {
      const response = await http.post("api/employee/messages/channel-sections", data);
      return response.data;
    },

    deleteChannelSection: async (id: string | number, name?: string) => {
      const response = await http.post("api/employee/messages/channel-sections/delete", {
        id,
        name,
      });
      return response.data;
    },

    moveChannelToSection: async (conversationId: number, sectionId: string | number | null) => {
      const response = await http.post("api/employee/messages/channel-sections/move", {
        conversation_id: conversationId,
        section_id: sectionId === 'default' ? null : sectionId,
      });
      return response.data;
    }
  };
}