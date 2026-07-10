export type AnnouncementImportance = "Critical" | "High" | "Normal";
export type AnnouncementSortOption = "newest" | "oldest" | "importance" | "unread";
export type AnnouncementViewMode = "grid" | "list";

export interface AnnouncementAuthor {
    name: string;
    role: string;
    avatar: string;
}

export interface AnnouncementAttachment {
    name: string;
    size: string;
    url: string;
}

export interface AnnouncementItem {
    id: string;
    title: string;
    category: string;
    importance: AnnouncementImportance;
    pinned: boolean;
    read: boolean;
    content: string;
    summary: string;
    author: AnnouncementAuthor;
    published_at: string;
    attachments: AnnouncementAttachment[];
}