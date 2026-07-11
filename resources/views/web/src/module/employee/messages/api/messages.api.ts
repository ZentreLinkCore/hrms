import http from "@/app/axios/axiosInstance";

export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    getMessages: async (conversationId: any, sinceId = null) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, {
        params: sinceId !== null ? { since_id: sinceId } : {}
      });
      return response.data;
    },

    sendMessage: async (conversationId: any, text: any, replyTo = null, attachments = []) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages`, {
        text,
        reply_to: replyTo,
        attachments
      });
      return response.data;
    },

    sendTypingEvent: async (conversationId: any) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/typing`);
      return response.data;
    },

    getRecipients: async () => {
      const response = await http.get("api/employee/messages/recipients");
      return response.data;
    },

    createConversation: async (recipientId: any) => {
      const response = await http.post("api/employee/messages/conversations", {
        recipient_id: recipientId
      });
      return response.data;
    },

    getEmployeeProfile: async (employeeId: any) => {
      const response = await http.get(`api/employee/messages/employee-profile/${employeeId}`);
      return response.data;
    },

    /**
     * Toggle a reaction emoji on a message.
     * Returns the full updated reactions array (with reactors) from the server.
     */
    toggleReaction: async (conversationId: any, messageId: any, emoji: any) => {
      const response = await http.post(
        `api/employee/messages/conversations/${conversationId}/messages/${messageId}/reactions`,
        { emoji }
      );
      return response.data;
    },

    markConversationAsRead: async (conversationId: any) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/read`);
      return response.data;
    },

    askAIAssistant: async (query: any) => {
      // Retained as placeholder/mock fallback
      await new Promise(resolve => setTimeout(resolve, 800));
      return {
        success: true,
        answer: "I'm here to assist you. How can I help you today?"
      };
    }
  };
}
