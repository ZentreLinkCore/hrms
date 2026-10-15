import http from "@/app/axios/axiosInstance";
import type { MessageItem, Attachment } from '../types/types.messages'; // adjust path as needed

export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    getMessages: async (conversationId: number, sinceId: number | null = null) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, {
        params: sinceId !== null ? { since_id: sinceId } : {}
      });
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

    askAIAssistant: async (query: string) => {
      // Retained as placeholder/mock fallback
      await new Promise(resolve => setTimeout(resolve, 800));
      return {
        success: true,
        answer: "I'm here to assist you. How can I help you today?"
      };
    }
  };
}