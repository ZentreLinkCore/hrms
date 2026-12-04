import { ref, watch, onUnmounted, type Ref } from 'vue';
import { useMessagesApi } from '../api/messages.api';

const DEFAULT_PAGE_SIZE = 30;
/** The server caps `limit` at 100. */
const ID_PAGE_SIZE = 100;
const SEARCH_DEBOUNCE_MS = 320;
const MAX_ID_PAGES = 200;

export interface ChannelMember {
  id: number;
  name: string;
  avatar?: string | null;
  jobTitle?: string;
  department?: string;
  role?: string;
  isAdmin?: boolean;
  isCreator?: boolean;
  isCoAdmin?: boolean;
  isCurrentUser?: boolean;
}

const messageOf = (err: any, fallback: string): string => err?.response?.data?.message || err?.message || fallback;

/**
 * The member list of one channel, shared by Manage Channel and the Channel Info panel: first page,
 * paging, debounced server-side search, add, remove and role changes. Port of the mobapp's
 * `hooks/useChannelMembers.ts`, so both apps page and search the same way.
 *
 * Replies are matched to a request counter instead of a drop-if-busy flag, so a slow earlier reply
 * (a search for "a" still in flight when "ab" is typed) can never overwrite a newer list. The
 * mutations reject with the server's error so the caller can show it; confirmations stay with the caller.
 */
export function useChannelMembers(
  conversationId: Ref<number | string | null | undefined>,
  enabled: Ref<boolean>,
  pageSize = DEFAULT_PAGE_SIZE
) {
  const api = useMessagesApi();

  const members = ref<ChannelMember[]>([]);
  const totalMembers = ref(0);
  const hasMore = ref(false);
  const isLoading = ref(false);
  const isLoadingMore = ref(false);
  const error = ref<string | null>(null);
  const loadMoreError = ref<string | null>(null);
  const isCurrentUserAdmin = ref(false);
  const searchQuery = ref('');
  const removingMemberId = ref<number | null>(null);
  const updatingRoleId = ref<number | null>(null);

  // Control flow reads these; rendering reads the refs above.
  let requestSeq = 0;
  let page = 1;
  let hasMoreInternal = false;
  let isLoadingMoreInternal = false;
  /** The search term of the list on screen (or being fetched). */
  let searched = '';
  let searchTimer: ReturnType<typeof setTimeout> | null = null;

  const isActive = () =>
    enabled.value && conversationId.value !== null && conversationId.value !== undefined && conversationId.value !== '';

  const reset = () => {
    members.value = [];
    totalMembers.value = 0;
    hasMore.value = false;
    isLoadingMore.value = false;
    error.value = null;
    loadMoreError.value = null;
    isCurrentUserAdmin.value = false;
    searchQuery.value = '';
    page = 1;
    hasMoreInternal = false;
    isLoadingMoreInternal = false;
    searched = '';
  };

  const fetchFirstPage = async (search: string, showLoading: boolean) => {
    if (!isActive()) return;
    const seq = ++requestSeq;
    page = 1;
    hasMoreInternal = false;
    isLoadingMoreInternal = false;
    isLoadingMore.value = false;
    loadMoreError.value = null;
    if (showLoading) isLoading.value = true;
    try {
      const data = await api.getConversationMembers(conversationId.value as number, {
        page: 1,
        limit: pageSize,
        search: search.trim(),
      });
      if (seq !== requestSeq) return;
      const more = Boolean(data.hasMore || data.has_more);
      hasMoreInternal = more;
      members.value = Array.isArray(data.members) ? data.members : [];
      hasMore.value = more;
      isCurrentUserAdmin.value = Boolean(data.isCurrentUserAdmin);
      totalMembers.value = Number(data.totalMembers ?? data.member_count ?? members.value.length ?? 0);
      error.value = null;
    } catch (err: any) {
      if (seq !== requestSeq) return;
      console.error('Failed to load channel members:', err);
      members.value = [];
      hasMore.value = false;
      error.value = messageOf(err, 'Could not load the members.');
    } finally {
      if (seq === requestSeq) isLoading.value = false;
    }
  };

  const refresh = () => fetchFirstPage(searched, true);

  const loadMore = async () => {
    if (!isActive() || isLoadingMoreInternal || !hasMoreInternal) return;
    const seq = requestSeq;
    isLoadingMoreInternal = true;
    isLoadingMore.value = true;
    loadMoreError.value = null;
    const nextPage = page + 1;
    try {
      const data = await api.getConversationMembers(conversationId.value as number, {
        page: nextPage,
        limit: pageSize,
        search: searched,
      });
      if (seq !== requestSeq) return;
      const incoming: ChannelMember[] = Array.isArray(data.members) ? data.members : [];
      if (incoming.length > 0) {
        page = nextPage;
        const known = new Set(members.value.map((m) => Number(m.id)));
        members.value = [...members.value, ...incoming.filter((m) => !known.has(Number(m.id)))];
      }
      const more = Boolean(data.hasMore || data.has_more);
      hasMoreInternal = more;
      hasMore.value = more;
    } catch (err: any) {
      if (seq !== requestSeq) return;
      console.error('Failed to load more channel members:', err);
      loadMoreError.value = messageOf(err, 'Could not load more members.');
    } finally {
      if (seq === requestSeq) {
        isLoadingMoreInternal = false;
        isLoadingMore.value = false;
      }
    }
  };

  /** Every member id, for excluding existing members from the add list (the visible page is not enough). */
  const fetchAllMemberIds = async (): Promise<number[]> => {
    if (!isActive()) return [];
    const found = new Set<number>();
    for (let p = 1; p <= MAX_ID_PAGES; p += 1) {
      const data = await api.getConversationMembers(conversationId.value as number, { page: p, limit: ID_PAGE_SIZE });
      const batch: ChannelMember[] = Array.isArray(data.members) ? data.members : [];
      batch.forEach((m) => found.add(Number(m.id)));
      if (batch.length === 0 || !(data.hasMore || data.has_more)) break;
    }
    return Array.from(found);
  };

  const addMembers = async (memberIds: number[]) => {
    if (!isActive()) return;
    await api.addConversationMembers(conversationId.value as number, memberIds);
    // Back to page 1 of the list on screen: the old page counter no longer matches the new list.
    await fetchFirstPage(searched, false);
  };

  const removeMember = async (memberId: number) => {
    if (!isActive()) return;
    removingMemberId.value = memberId;
    try {
      await api.removeConversationMember(conversationId.value as number, memberId);
      members.value = members.value.filter((m) => Number(m.id) !== Number(memberId));
      totalMembers.value = Math.max(0, totalMembers.value - 1);
    } finally {
      removingMemberId.value = null;
    }
  };

  const setMemberAdmin = async (memberId: number, makeAdmin: boolean) => {
    if (!isActive()) return;
    updatingRoleId.value = memberId;
    try {
      await api.updateConversationMemberRole(conversationId.value as number, memberId, makeAdmin);
      members.value = members.value.map((m) =>
        Number(m.id) === Number(memberId)
          ? { ...m, isAdmin: makeAdmin, isCoAdmin: makeAdmin, role: makeAdmin ? 'Co-Admin' : 'Member' }
          : m
      );
    } finally {
      updatingRoleId.value = null;
    }
  };

  // Open, close and channel switch: start from an empty list so the previous channel's
  // members are never painted for the new one.
  watch(
    [() => conversationId.value, () => enabled.value],
    () => {
      requestSeq += 1; // a reply for the previous session that lands after this is dropped
      reset();
      if (isActive()) {
        isLoading.value = true;
        fetchFirstPage('', true);
      } else {
        isLoading.value = false;
      }
    },
    { immediate: true }
  );

  // Debounced search; the list on screen stays until the matching reply arrives.
  watch(searchQuery, (q) => {
    if (!isActive()) return;
    if (searchTimer) clearTimeout(searchTimer);
    if (searched === q.trim()) return;
    searchTimer = setTimeout(() => {
      searched = q.trim();
      fetchFirstPage(q, false);
    }, SEARCH_DEBOUNCE_MS);
  });

  onUnmounted(() => {
    if (searchTimer) clearTimeout(searchTimer);
  });

  return {
    members,
    totalMembers,
    hasMore,
    isLoading,
    isLoadingMore,
    error,
    loadMoreError,
    isCurrentUserAdmin,
    searchQuery,
    removingMemberId,
    updatingRoleId,
    refresh,
    loadMore,
    fetchAllMemberIds,
    addMembers,
    removeMember,
    setMemberAdmin,
  };
}
