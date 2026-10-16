export const MESSAGE_AVATAR_COLORS = ["purple", "blue", "green", "orange", "teal", "pink", "indigo"] as const;

/** Exact 6-color palette from mobapp UserAvatar.tsx */
export const MOBAPP_AVATAR_PALETTE = [
  '#CB793A', // Warm Orange/Brown
  '#2563EB', // Blue
  '#0891B2', // Cyan
  '#10B981', // Emerald Green
  '#8B5CF6', // Purple/Violet
  '#DC2626', // Red
] as const;

export function getAvatarColorByName(name?: string): string {
  if (!name) return MOBAPP_AVATAR_PALETTE[0];
  let hash = 0;
  for (let i = 0; i < name.length; i++) {
    hash = (hash + name.charCodeAt(i)) % MOBAPP_AVATAR_PALETTE.length;
  }
  return MOBAPP_AVATAR_PALETTE[hash];
}

export function getMessageInitials(name: string): string {
    return (name || "?")
        .split(" ")
        .map((part) => part[0])
        .join("")
        .substring(0, 2)
        .toUpperCase();
}

export function getMessageAvatarColor(id: number | string): string {
    const numericId = Number(id || 0);
    return MESSAGE_AVATAR_COLORS[numericId % MESSAGE_AVATAR_COLORS.length];
}

/**
 * Parses raw message text for forwarded prefix brackets matching mobapp.
 */
export function parseForwardedMessage(rawText?: string | null): {
  isForwarded: boolean;
  sender?: string;
  label: string;
  cleanText: string;
} {
  if (!rawText || typeof rawText !== 'string') {
    return { isForwarded: false, label: '', cleanText: '' };
  }

  const match = rawText.match(/^\[Forwarded(?: File)?(?: from ([^\]]+))?\]:\s*([\s\S]*)/i);
  if (match) {
    const rawSender = match[1]?.trim();
    const sender = rawSender && rawSender.toLowerCase() !== 'colleague' ? rawSender : undefined;
    const body = (match[2] || '').trim();
    const cleanText = body.replace(/[\r\n]+/g, ' ').trim();
    const label = sender
      ? sender === 'You'
        ? 'Forwarded from You'
        : `Forwarded from ${sender}`
      : 'Forwarded';

    return {
      isForwarded: true,
      sender,
      label,
      cleanText,
    };
  }

  return {
    isForwarded: false,
    label: '',
    cleanText: rawText.replace(/[\r\n]+/g, ' ').trim(),
  };
}

/**
 * Strip Markdown code blocks from preview text.
 */
export function stripCodeBlocks(text: string): string {
    if (!text) return "";
    return text
        .replace(/```[\s\S]*?```/g, " ")
        .replace(/`([^`]+)`/g, "$1")
        .replace(/\s+/g, " ")
        .trim();
}

/**
 * Deterministically formats the one-line latest message preview matching mobile T00001 contract.
 */
export function formatLatestMessagePreview(message: any): string {
    if (!message) return "No messages yet";

    // If a raw string is passed
    if (typeof message === "string") {
        const cleaned = stripCodeBlocks(message);
        return cleaned || "No messages yet";
    }

    // Check deleted flag
    if (message.isDeleted || message.is_deleted || message.text === "This message was deleted." || message.text === "You deleted this message") {
        return "This message was deleted.";
    }

    // Check attachments
    const attachments = message.attachments || message.attachment_list;
    if (Array.isArray(attachments) && attachments.length > 0) {
        const first = attachments[0];
        const type = String(first?.type || first?.mime_type || first?.file_type || "").toLowerCase();
        const name = String(first?.name || first?.file_name || "").toLowerCase();
        if (type.includes("image") || type.includes("photo") || type.includes("gif") || name.endsWith('.gif') || name.endsWith('.jpg') || name.endsWith('.jpeg') || name.endsWith('.png') || name.endsWith('.webp')) {
            return "Sent a photo";
        }
        if (type.includes("video") || name.endsWith('.mp4') || name.endsWith('.mov') || name.endsWith('.webm') || name.endsWith('.mkv')) {
            return "Sent a video";
        }
        if (type.includes("audio") || type.includes("voice") || name.endsWith('.mp3') || name.endsWith('.wav') || name.endsWith('.m4a') || name.endsWith('.ogg')) {
            return "Sent a voice message";
        }
        return "Sent a file";
    }

    // Check explicit lastAttachmentType field (returned by backend or local state)
    const lastAttType = String(message.lastAttachmentType || "").toLowerCase();
    const rawText = message.text || message.lastMessage || message.last_message;
    const trimmed = typeof rawText === "string" ? rawText.trim() : "";

    if (!trimmed || trimmed === "No messages yet") {
        if (lastAttType) {
            if (lastAttType.includes("image") || lastAttType.includes("gif") || lastAttType === "photo") return "Sent a photo";
            if (lastAttType.includes("video")) return "Sent a video";
            if (lastAttType.includes("audio") || lastAttType.includes("voice")) return "Sent a voice message";
            return "Sent a file";
        }
        return "No messages yet";
    }

    // Forwarded message parsing
    const forwarded = parseForwardedMessage(trimmed);
    let effectiveText = trimmed;
    if (forwarded.isForwarded) {
        if (forwarded.cleanText) {
            effectiveText = forwarded.cleanText;
        } else {
            return "Forwarded message";
        }
    }

    // Check linked HR ticket
    if (message.linkedTicket?.title || message.linked_ticket_title) {
        return `Ticket: ${message.linkedTicket?.title || message.linked_ticket_title}`;
    }

    // Check cleaned text
    if (effectiveText && effectiveText.length > 0) {
        const cleaned = stripCodeBlocks(effectiveText);
        return cleaned || "No messages yet";
    }

    return "No messages yet";
}

/**
 * Determines if two consecutive messages from the same sender within 5 minutes should group.
 */
export function shouldGroupWithPrevious(currentMsg: any, prevMsg: any): boolean {
    if (!currentMsg || !prevMsg) return false;

    // Do not group deleted messages or system events
    if (currentMsg.isDeleted || prevMsg.isDeleted || currentMsg.system_event || prevMsg.system_event) {
        return false;
    }

    // Senders must match
    const currentSenderId = currentMsg.sender_id ?? currentMsg.senderId ?? (currentMsg.sender ? currentMsg.sender.id : null);
    const prevSenderId = prevMsg.sender_id ?? prevMsg.senderId ?? (prevMsg.sender ? prevMsg.sender.id : null);

    if (currentSenderId === null || currentSenderId === undefined || prevSenderId === null || prevSenderId === undefined) {
        return false;
    }

    if (String(currentSenderId) !== String(prevSenderId)) {
        return false;
    }

    // Thread messages should not group with main messages
    const currentParentId = currentMsg.parent_id ?? currentMsg.parentId;
    const prevParentId = prevMsg.parent_id ?? prevMsg.parentId;
    if (currentParentId !== prevParentId) {
        return false;
    }

    // Parse timestamps and check 5-minute threshold (300,000 ms)
    const currentTimeVal = currentMsg.created_at ?? currentMsg.timestamp ?? currentMsg.time;
    const prevTimeVal = prevMsg.created_at ?? prevMsg.timestamp ?? prevMsg.time;

    if (!currentTimeVal || !prevTimeVal) return false;

    const currentEpoch = new Date(currentTimeVal).getTime();
    const prevEpoch = new Date(prevTimeVal).getTime();

    if (isNaN(currentEpoch) || isNaN(prevEpoch)) {
        return false;
    }

    const diffMs = Math.abs(currentEpoch - prevEpoch);
    return diffMs <= 5 * 60 * 1000;
}