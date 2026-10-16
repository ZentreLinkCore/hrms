<template>
  <div class="h-full w-full flex items-center justify-center bg-slate-50 dark:bg-slate-900 px-4">
    <div
      v-if="state === 'loading'"
      class="flex flex-col items-center text-slate-500 dark:text-slate-400"
      role="status"
    >
      <svg class="animate-spin w-6 h-6 text-teal-600 dark:text-teal-400 mb-3" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
      </svg>
      <span class="text-sm">Opening message...</span>
    </div>

    <div
      v-else
      class="w-full max-w-sm rounded-2xl border border-slate-200/60 dark:border-slate-700 bg-white dark:bg-slate-800 p-6 text-center shadow-sm"
      role="alert"
    >
      <div class="mx-auto mb-3 w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700/60 flex items-center justify-center">
        <svg class="w-6 h-6 text-slate-500 dark:text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"
          />
        </svg>
      </div>
      <h1 class="text-[15px] font-bold text-slate-800 dark:text-white">{{ title }}</h1>
      <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ detail }}</p>
      <div class="mt-5 flex items-center justify-center gap-2">
        <button
          v-if="state === 'failed'"
          type="button"
          class="px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-200 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-700 transition duration-200 cursor-pointer"
          @click="resolve"
        >
          Try again
        </button>
        <button
          type="button"
          class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-teal-600 hover:bg-teal-700 text-white transition duration-200 cursor-pointer"
          @click="goToMessages"
        >
          Go to Messages
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useMessagesApi } from '../api/messages.api';
import { isMessageLinkUuid, rememberPendingMessageLink } from '../utils/messageLink.utils';

// `/messages/link/<uuid>`: asks the server where a shared message link points, then hands over to the Messages page,
// which opens the conversation on that message (or its thread on that reply) and clears the ids from the URL again.
// The server answers 404 for a link that does not exist and for one the viewer may not open alike.
type LinkState = 'loading' | 'unavailable' | 'inactive' | 'throttled' | 'failed';

const route = useRoute();
const router = useRouter();
const api = useMessagesApi();

const state = ref<LinkState>('loading');
const serverMessage = ref('');

const title = computed(() => {
  if (state.value === 'throttled') return 'Too many links opened';
  if (state.value === 'failed') return 'Could not open the link';
  return 'This message is not available';
});

const detail = computed(() => {
  if (state.value === 'inactive') return serverMessage.value || 'Your account is inactive. Please contact HR to restore access.';
  if (state.value === 'throttled') return 'Please wait a minute and open the link again.';
  if (state.value === 'failed') return 'Check your connection and try again.';
  return 'The link may be wrong, the message may have been deleted, or you may not have access to its conversation.';
});

const goToMessages = () => {
  router.replace({ name: 'messages' }).catch(() => {});
};

const resolve = async () => {
  const uuid = route.params.uuid;
  if (!isMessageLinkUuid(uuid)) {
    state.value = 'unavailable';
    return;
  }

  state.value = 'loading';
  try {
    const res = await api.resolveMessageLink(uuid);
    const target = res?.data;
    if (!res?.success || !target?.conversation_id || !target?.message_id) {
      state.value = 'unavailable';
      return;
    }
    await router.replace({
      name: 'messages',
      query: {
        conversation_id: String(target.conversation_id),
        target_message_id: String(target.message_id),
        ...(target.thread_root_id ? { thread_root_id: String(target.thread_root_id) } : {}),
      },
    });
  } catch (err: any) {
    // The http client rejects with its ApiError ({ status, original: AxiosError }); the server's own body is on original
    const status = Number(err?.status ?? err?.response?.status ?? 0);
    const body = err?.original?.response?.data ?? err?.response?.data ?? {};
    if (status === 401 || status === 419) {
      // The session ended: the auth store sends the viewer to sign in; open this link after that
      rememberPendingMessageLink(uuid);
      state.value = 'failed';
    } else if (status === 403 && body.code === 'ACCOUNT_INACTIVE') {
      serverMessage.value = String(body.message || '');
      state.value = 'inactive';
    } else if (status === 429) {
      state.value = 'throttled';
    } else if (status === 404 || status === 403) {
      state.value = 'unavailable';
    } else {
      state.value = 'failed';
    }
  }
};

onMounted(resolve);
</script>
