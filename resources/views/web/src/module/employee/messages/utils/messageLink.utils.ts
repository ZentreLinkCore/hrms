/**
 * Shared message links: `<origin>/messages/link/<uuid>`. The uuid is the message's random public id (never its
 * sequential id), and the server decides who may follow it (`GET api/employee/messages/links/{uuid}`), so a link
 * reveals nothing on its own. Pure helpers plus the per-tab "open this after signing in" note.
 */

const UUID_PATTERN = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i;
const PENDING_LINK_KEY = 'messages_pending_link';

export const MESSAGE_LINK_ROUTE_NAME = 'messages_link';

/** Whether a value is a UUID: anything else is never sent to the server or put in a path. */
export const isMessageLinkUuid = (value: unknown): value is string => typeof value === 'string' && UUID_PATTERN.test(value);

/** The in-app path of a message link, or null when the uuid is not one. */
export const messageLinkPath = (uuid: unknown): string | null => (isMessageLinkUuid(uuid) ? `/messages/link/${uuid.toLowerCase()}` : null);

/** The full link to copy and share, or null when the message has no public id yet (still being sent). */
export function buildMessageLink(uuid: unknown, origin: string = window.location.origin): string | null {
  const path = messageLinkPath(uuid);
  return path ? `${origin}${path}` : null;
}

/** Remembers, for this tab only, a link opened while signed out, so it opens once the viewer has signed in. */
export function rememberPendingMessageLink(uuid: unknown): void {
  if (!isMessageLinkUuid(uuid)) return;
  try {
    sessionStorage.setItem(PENDING_LINK_KEY, uuid.toLowerCase());
  } catch {}
}

/** The path of the link remembered above, removing it (it is used once), or null. */
export function takePendingMessageLinkPath(): string | null {
  let stored: string | null = null;
  try {
    stored = sessionStorage.getItem(PENDING_LINK_KEY);
    sessionStorage.removeItem(PENDING_LINK_KEY);
  } catch {}
  return messageLinkPath(stored);
}
