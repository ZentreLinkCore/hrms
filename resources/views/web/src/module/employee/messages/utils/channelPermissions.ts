import type { MessageConversation } from '../types/types.messages';

export interface ChannelPermissions {
  /** System/default channel (General, announcements): access is automatic and no one manages it. */
  isDefaultChannel: boolean;
  /** Lead Admin: the user who created the channel. */
  isCreator: boolean;
  /** Co-Admin: explicitly listed in the channel's adminIds. */
  isCoAdmin: boolean;
  /** Creator or Co-Admin of a channel that is not a default channel. */
  isAdmin: boolean;
}

const sameId = (a: unknown, b: unknown): boolean =>
  a !== null && a !== undefined && b !== null && b !== undefined && String(a) === String(b);

/**
 * The one definition of who may manage a channel, matching the mobapp's
 * `utils/channelPermissions.ts`. The default channel is read from the payload's own flags
 * (is_system / isDefault / is_default), never from its name or id: a channel a user created
 * and named "General" is an ordinary channel.
 */
export function getChannelPermissions(
  channel: (MessageConversation & Record<string, any>) | null | undefined,
  userId: number | string | null | undefined
): ChannelPermissions {
  if (!channel) {
    return { isDefaultChannel: false, isCreator: false, isCoAdmin: false, isAdmin: false };
  }

  const isDefaultChannel = Boolean(
    channel.is_system || channel.isSystem || channel.isDefault || channel.is_default || channel.type === 'announcement'
  );

  const hasUser = userId !== null && userId !== undefined && String(userId) !== '';
  const isCreator = hasUser && (sameId(channel.created_by, userId) || sameId(channel.creatorId, userId));
  const adminIds: any[] = Array.isArray(channel.adminIds)
    ? channel.adminIds
    : Array.isArray(channel.admin_ids)
      ? channel.admin_ids
      : [];
  const isCoAdmin = hasUser && adminIds.some((adminId) => sameId(adminId, userId));

  return {
    isDefaultChannel,
    isCreator,
    isCoAdmin,
    isAdmin: !isDefaultChannel && (isCreator || isCoAdmin),
  };
}
