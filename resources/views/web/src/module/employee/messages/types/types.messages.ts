/// types.messages.ts

export interface Attachment {
    id: number;
    name: string;
    size: string;
    type: string;
}

export interface Reactor {
    emoji: string;
    count: number;
    userReacted: boolean;
    reactors: string[];
}

export interface MessageConversation {
    id: number;
    name: string;
    type: string;
    role?: string;
    unread?: boolean;
    unreadCount?: number;
    online?: boolean;
    lastMessage?: string;
    lastMessageSent?: boolean;
    time?: string;
    [key: string]: any;
}

/** Where a shared message link points (`GET api/employee/messages/links/{uuid}`). */
export interface MessageLinkTarget {
    conversation_id: number;
    message_id: number;
    /** Set for a reply that lives only inside its thread (the main feed does not show it). */
    thread_root_id: number | null;
}

export interface MessageItem {
    id: number;
    /** Random public id used by shared message links; absent while the message is still being sent. */
    uuid?: string | null;
    text: string;
    sender?: string;
    senderId?: number | string;
    isSent?: boolean;
    read?: boolean;
    edited?: boolean;
    isDeleted?: boolean;
    time?: string;
    replyTo?: MessageItem | null;
    attachments?: Attachment[];
    reactions?: Reactor[];
    linkedTicket?: unknown | null;
    // Thread summary the server puts on a thread root (GetMessagesQuery::formatMessage).
    threadCount?: number;
    threadLastReplyAt?: string | null;
    threadLastReplyUser?: string | null;
    threadLastReplyAvatar?: string | null;
    threadParticipants?: ThreadParticipant[];
    threadRootId?: number | null;
    isThreadBroadcast?: boolean;
    replyToIsRoot?: boolean | null;
    isPinned?: boolean;
    is_pinned?: boolean;
    pinnedAt?: string | null;
    system_event?: unknown | null;
    isSystemEvent?: boolean;
    [key: string]: any;
}

export interface ThreadParticipant {
    id: number;
    name: string;
    avatar?: string | null;
}

/** One entry of the message action menu / hover toolbar. A host passes the ones it can really perform. */
export type MessageAction =
    | 'react'
    | 'reply'
    | 'thread'
    | 'copy'
    | 'pin'
    | 'forward'
    | 'edit'
    | 'copy_link'
    | 'delete'
    | 'seen_by';

/** A reader of a message (GET .../messages/{id}/seen). */
export interface SeenByEntry {
    id: number;
    name: string;
    avatar?: string | null;
    department?: string | null;
    position?: string | null;
    jobTitle?: string | null;
    seen_time?: string | null;
    seen_at?: string | null;
    [key: string]: any;
}

export interface MessageRecipient {
    id: number;
    name: string;
    department?: string;
    [key: string]: any;
}

export interface EmployeeProfile {
    id: number;
    name: string;
    [key: string]: any;
}

export interface CustomChannelSection {
    id: string;
    name: string;
    originalName?: string;
    original_name?: string;
    conversationIds: number[];
    conversation_ids?: number[];
    icon?: string;
    sort_order?: number;
    isPrivate?: boolean;
    is_private?: boolean;
    created_at?: number | null;
}

// ─── Global message search (GET api/employee/messages/search) ────────────────

/** One matching message. Field names follow SearchMessagesQuery's response. */
export interface SearchMessageItem {
    id: number;
    conversation_id: number;
    conversation_name: string;
    conversation_type: string;
    text: string;
    sender: string;
    sender_id: number | null;
    sender_avatar?: string | null;
    is_self: boolean;
    /** Server-formatted time label ("3:05 PM", "Yesterday ...", "Oct 3, 3:05 PM"). */
    time: string;
    created_at: string | null;
    reply_to_id?: number | null;
    is_thread_broadcast?: boolean;
    attachments_count: number;
    is_pinned: boolean;
}

/** One matching colleague; `id` is the account id, `conversation_id` the existing DM (if any). */
export interface SearchUserItem {
    id: number;
    name: string;
    fname?: string;
    lname?: string;
    nickname?: string;
    jobTitle?: string;
    position?: string;
    department?: string;
    unit?: string;
    avatar?: string | null;
    is_self?: boolean;
    conversation_id: number | null;
}

/** One matching public channel. Private channels are never returned. */
export interface SearchConversationItem {
    id: number;
    name: string;
    type: string;
    is_private?: boolean;
    is_member: boolean;
    description?: string | null;
}

export interface SearchPagination {
    current_page: number;
    per_page: number;
    total: number;
    has_more: boolean;
}

export interface SearchMessagesResponse {
    messages: SearchMessageItem[];
    users: SearchUserItem[];
    conversations: SearchConversationItem[];
    channel: { id: number; name: string; type: string; is_private?: boolean } | null;
    pagination: SearchPagination;
}

export interface SearchMessagesParams {
    q?: string;
    channel?: string;
    colleague?: string;
    conversation_id?: number;
    type?: string;
    mode?: string;
    from?: string;
    sender_id?: number;
    has_file?: boolean;
    is_pinned?: boolean;
    days?: number;
    limit?: number;
    page?: number;
}
