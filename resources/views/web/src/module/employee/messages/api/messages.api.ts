export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    getMessages: async (conversationId, sinceId = null) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, {
        params: sinceId !== null ? { since_id: sinceId } : {}
      });
      return response.data;
    },

    sendMessage: async (conversationId, text, replyTo = null, attachments = []) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages`, {
        text,
        reply_to: replyTo,
        attachments
      });
      return response.data;
    },

    sendTypingEvent: async (conversationId) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/typing`);
      return response.data;
    },

    getRecipients: async () => {
      const response = await http.get("api/employee/messages/recipients");
      return response.data;
    },

    createConversation: async (recipientId) => {
      const response = await http.post("api/employee/messages/conversations", {
        recipient_id: recipientId
      });
      return response.data;
    },

    getEmployeeProfile: async (employeeId) => {
      const response = await http.get(`api/employee/messages/employee-profile/${employeeId}`);
      return response.data;
    },

    /**
     * Toggle a reaction emoji on a message.
     * Returns the full updated reactions array (with reactors) from the server.
     */
    toggleReaction: async (conversationId, messageId, emoji) => {
      const response = await http.post(
        `api/employee/messages/conversations/${conversationId}/messages/${messageId}/reactions`,
        { emoji }
      );
      return response.data;
    },

    markConversationAsRead: async (conversationId) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/read`);
      return response.data;
    },

    askAIAssistant: async (query) => {
      // Retained as placeholder/mock fallback
      await new Promise(resolve => setTimeout(resolve, 800));
      return {
        success: true,
        answer: "I'm here to assist you. How can I help you today?"
      };
    }
  };
}
