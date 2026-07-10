export interface MessageConversation {
    id: number;
    name: string;
    type: string;
    role?: string;
    unread?: boolean;
    unreadCount?: number;
    online?: boolean;
    lastMessage?: string;
    time?: string;
    [key: string]: any;
}

export interface MessageItem {
    id: number;
    text: string;
    sender?: string;
    isSent?: boolean;
    read?: boolean;
    time?: string;
    reactions?: Array<{ emoji: string; count: number; userReacted?: boolean; reactors?: string[] }>;
    [key: string]: any;
}

export interface MessageRecipient {
    id: number;
    name: string;
    department?: string;
    [key: string]: any;
}