import http from "@/app/axios/axiosInstance";
import type { MessageItem, Attachment } from '../types/types.messages'; // adjust path as needed

export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    getMessages: async (
      conversationId: number,
      options?: { since_id?: number; before_id?: number; limit?: number } | number | null
    ) => {
      let params = {};
      if (typeof options === 'number') {
        params = { since_id: options };
      } else if (options && typeof options === 'object') {
        params = options;
      }
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, {
        params
      });
      return response.data;
    },

    sendMessage: async (
      conversationId: number,
      text: string,
      replyTo: MessageItem | null = null,
      attachments: Attachment[] = []
    ) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages`, {
        text,
        reply_to: replyTo,
        attachments
      });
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

    editMessage: async (conversationId: number, messageId: number, text: string) => {
      const response = await http.put(
        `api/employee/messages/conversations/${conversationId}/messages/${messageId}`,
        { text }
      );
      return response.data;
    },

    deleteMessage: async (conversationId: number, messageId: number) => {
      const response = await http.delete(
        `api/employee/messages/conversations/${conversationId}/messages/${messageId}`
      );
      return response.data;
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