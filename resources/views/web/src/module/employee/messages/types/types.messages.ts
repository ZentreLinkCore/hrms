/// types.messages.ts

export interface Attachment {
    id: number;
    name: string;
    size: string;
    type: string;
    path?: string;
    url?: string;
}

export interface Reactor {
    emoji: string;
    count: number;
    userReacted: boolean;
    reactors: string[];
    userIds?: number[];
    reactorList?: { id: number; name: string }[];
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

export interface MessageItem {
    id: number;
    /**
     * Optimistic message still in flight. Delivery state lives here rather
     * than being inferred from the size of `id`.
     */
    pending?: boolean;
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
    isSystemEvent?: boolean;
    system_event?: Record<string, any> | null;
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