export const MESSAGE_AVATAR_COLORS = ["purple", "blue", "green", "orange", "teal", "pink", "indigo"] as const;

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