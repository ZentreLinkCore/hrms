import http from "@/app/axios/axiosInstance";
import type { MessageItem, Attachment, MessageLinkTarget, SearchMessagesParams, SearchMessagesResponse } from '../types/types.messages'; // adjust path as needed

export function useMessagesApi() {
  return {
    getConversations: async () => {
      const response = await http.get("api/employee/messages/conversations");
      return response.data;
    },

    // `aroundId` loads a window of messages on both sides of that message (used to jump to a search hit);
    // `beforeId` loads the page of messages older than that id (scrolling up).
    getMessages: async (
      conversationId: number,
      sinceId: number | null = null,
      aroundId: number | null = null,
      beforeId: number | null = null
    ) => {
      const params: Record<string, number> = {};
      if (sinceId !== null) params.since_id = sinceId;
      if (aroundId !== null) params.around_id = aroundId;
      if (beforeId !== null) params.before_id = beforeId;
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages`, { params });
      return response.data;
    },

    editMessage: async (conversationId: number, messageId: number, text: string, mentions: any[] = []) => {
      const response = await http.put(`api/employee/messages/conversations/${conversationId}/messages/${messageId}`, {
        text,
        mentions,
      });
      return response.data;
    },

    // Hard delete (own messages only). Answers { data: { deletedMessageIds, isThreadRoot, newLatestMessage } }.
    deleteMessage: async (conversationId: number, messageId: number) => {
      const response = await http.delete(`api/employee/messages/conversations/${conversationId}/messages/${messageId}`);
      return response.data;
    },

    togglePin: async (conversationId: number, messageId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/pin`);
      return response.data;
    },

    // Readers of one message: { seen_by: SeenByEntry[], seen_count }.
    getMessageSeenReceipts: async (conversationId: number, messageId: number, threadRootId: number | null = null) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/seen`, {
        params: threadRootId !== null ? { thread_root_id: threadRootId } : {},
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

    // GET .../messages/{id}/replies (the route is /replies; there is no /thread). With `originalRoot` the server walks
    // up from a reply to the root of its thread, so a quote reply that was also sent to the channel opens that thread.
    getThreadReplies: async (conversationId: number, messageId: number, originalRoot: boolean = false) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/replies`, {
        params: originalRoot ? { original_root: 1 } : {},
      });
      return response.data;
    },

    markThreadAsRead: async (conversationId: number, messageId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/messages/${messageId}/read`);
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
      const response = await http.get("api/employee/messages/mentions/search", { params });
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
    // Where a shared message link points, for the viewer: `{ conversation_id, message_id, thread_root_id }`.
    // 404 when the link is unknown, the message was deleted, or the viewer may not read that conversation.
    resolveMessageLink: async (uuid: string): Promise<{ success: boolean; data: MessageLinkTarget }> => {
      // The link page shows its own "not available" state, so a 404 must not send the app to the 404 page
      const response = await http.get(`api/employee/messages/links/${encodeURIComponent(uuid)}`, { skipNotFoundRedirect: true } as any);
      return response.data;
    },

    joinChannel: async (conversationId: number) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/join`);
      return response.data;
    },

    // --- Channel management (Manage Channel modal / Channel Info panel) ---

    // The members endpoint is paginated (30 a page by default) and searches on the server,
    // so never assume the first page is the whole channel.
    getConversationMembers: async (
      conversationId: number | string,
      params: { page?: number; limit?: number; search?: string } = {}
    ) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/members`, { params });
      return response.data?.data || response.data || {};
    },

    addConversationMembers: async (conversationId: number | string, memberIds: number[]) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/members`, {
        member_ids: memberIds,
      });
      return response.data;
    },

    removeConversationMember: async (conversationId: number | string, memberId: number | string) => {
      const response = await http.delete(`api/employee/messages/conversations/${conversationId}/members/${memberId}`);
      return response.data;
    },

    updateConversationMemberRole: async (
      conversationId: number | string,
      memberId: number | string,
      makeAdmin: boolean
    ) => {
      const response = await http.put(
        `api/employee/messages/conversations/${conversationId}/members/${memberId}/role`,
        { is_admin: makeAdmin, role: makeAdmin ? 'co-admin' : 'member' }
      );
      return response.data;
    },

    updateConversation: async (
      conversationId: number | string,
      payload: {
        name?: string;
        description?: string;
        avatar?: string | null;
        requires_approval?: boolean;
        is_private?: boolean;
      }
    ) => {
      const response = await http.put(`api/employee/messages/conversations/${conversationId}`, payload);
      return response.data;
    },

    archiveConversation: async (conversationId: number | string) => {
      const response = await http.post(`api/employee/messages/conversations/${conversationId}/archive`);
      return response.data;
    },

    dropConversation: async (conversationId: number | string) => {
      const response = await http.delete(`api/employee/messages/conversations/${conversationId}`);
      return response.data;
    },

    getChannelJoinRequests: async (conversationId: number | string) => {
      const response = await http.get(`api/employee/messages/conversations/${conversationId}/join-requests`);
      const data = response.data?.data || response.data || [];
      return Array.isArray(data) ? data : [];
    },

    approveChannelJoinRequest: async (conversationId: number | string, requestId: number) => {
      const response = await http.post(
        `api/employee/messages/conversations/${conversationId}/join-requests/${requestId}/approve`
      );
      return response.data;
    },

    declineChannelJoinRequest: async (conversationId: number | string, requestId: number) => {
      const response = await http.post(
        `api/employee/messages/conversations/${conversationId}/join-requests/${requestId}/decline`
      );
      return response.data;
    },

    // The server stores channel avatars as URLs, so a picked photo is uploaded first
    // and the returned url is what gets saved on the channel.
    uploadAttachment: async (file: File, type?: string) => {
      const form = new FormData();
      form.append('file', file);
      if (type) form.append('type', type);
      const response = await http.post('api/employee/messages/upload', form);
      return response.data?.data || response.data || {};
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