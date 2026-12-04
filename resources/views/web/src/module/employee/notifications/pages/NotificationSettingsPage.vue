<template>
  <div class="p-4 sm:p-6 max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-800 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
      <div class="flex items-center gap-3">
        <router-link
          to="/notifications"
          class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors"
          title="Back to notifications"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
        </router-link>
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">Notification Settings</h1>
          <p class="text-sm text-slate-500 dark:text-slate-400">
            Configure delivery channels, quiet hours, and reminder preferences
          </p>
        </div>
      </div>

      <button
        @click="saveGlobalSettings"
        :disabled="saving"
        class="inline-flex items-center gap-2 px-4 py-2 bg-teal-700 hover:bg-teal-800 text-white rounded-xl text-sm font-semibold transition-colors disabled:opacity-50 cursor-pointer shadow-sm shadow-teal-700/20"
      >
        <span v-if="saving" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
        <span>Save Changes</span>
      </button>
    </div>

    <!-- Alert / Toast Message -->
    <div
      v-if="feedbackMessage"
      :class="[
        'p-4 rounded-xl text-sm font-medium transition-all flex items-center justify-between',
        feedbackType === 'success'
          ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800'
          : 'bg-rose-50 dark:bg-rose-900/30 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-800'
      ]"
    >
      <span>{{ feedbackMessage }}</span>
      <button @click="feedbackMessage = ''" class="text-current opacity-70 hover:opacity-100">✕</button>
    </div>

    <!-- Part 1: Do Not Disturb Schedule -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="text-base font-semibold text-slate-900 dark:text-white">Do Not Disturb (Quiet Hours)</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Mute push notifications and audio alerts during specified hours (operational alerts record silently in-app)
          </p>
        </div>
        <input
          type="checkbox"
          v-model="formSettings.dnd_enabled"
          aria-label="Do not disturb"
          class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
        />
      </div>

      <div v-if="formSettings.dnd_enabled" class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100 dark:border-slate-700">
        <div>
          <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Quiet Hours Start</label>
          <input
            type="time"
            v-model="formSettings.dnd_start_time"
            class="w-full text-sm bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-xl px-3 py-2 text-slate-800 dark:text-slate-200 focus:ring-teal-500 focus:border-teal-500"
          />
        </div>

        <div>
          <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Quiet Hours End</label>
          <input
            type="time"
            v-model="formSettings.dnd_end_time"
            class="w-full text-sm bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-xl px-3 py-2 text-slate-800 dark:text-slate-200 focus:ring-teal-500 focus:border-teal-500"
          />
        </div>
      </div>
    </div>

    <!-- Part 2: Operational Reminders -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
      <h2 class="text-base font-semibold text-slate-900 dark:text-white">Operational & Timekeeping Reminders</h2>

      <div class="space-y-3">
        <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50 cursor-pointer">
          <div>
            <span class="text-sm font-medium text-slate-900 dark:text-white block">Missing Attendance Alerts</span>
            <span class="text-xs text-slate-600 dark:text-slate-300 block">
              Notify me if I miss a scheduled time-in or time-out on a working day
            </span>
          </div>
          <input
            type="checkbox"
            v-model="formSettings.reminder_missing_attendance"
            class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
          />
        </label>

        <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50 cursor-pointer">
          <div>
            <span class="text-sm font-medium text-slate-900 dark:text-white block">Cutoff Filing Deadline Reminders</span>
            <span class="text-xs text-slate-600 dark:text-slate-300 block">
              Remind me to file pending leave and adjustments before pay period lock
            </span>
          </div>
          <input
            type="checkbox"
            v-model="formSettings.reminder_filing_deadlines"
            class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
          />
        </label>

        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50">
          <div>
            <span class="text-sm font-medium text-slate-900 dark:text-white block">Reminder Lead Time</span>
            <span class="text-xs text-slate-600 dark:text-slate-300 block">Hours before deadline to receive notifications</span>
          </div>
          <select
            v-model="formSettings.reminder_lead_hours"
            class="text-sm bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-lg px-3 py-1.5 text-slate-800 dark:text-slate-200 focus:ring-teal-500 focus:border-teal-500"
          >
            <option :value="2">2 Hours Before</option>
            <option :value="4">4 Hours Before</option>
            <option :value="8">8 Hours Before</option>
            <option :value="24">24 Hours Before</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Part 3: Privacy & Milestone Opt-Outs -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
      <h2 class="text-base font-semibold text-slate-900 dark:text-white">Milestone & Privacy Preferences</h2>

      <div class="space-y-3">
        <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50 cursor-pointer">
          <div>
            <span class="text-sm font-medium text-slate-900 dark:text-white block">Opt out of Birthday Milestone Greetings</span>
            <span class="text-xs text-slate-600 dark:text-slate-300 block">
              Prevent public milestone announcements and notifications on your birthday
            </span>
          </div>
          <input
            type="checkbox"
            v-model="formSettings.birthday_privacy_opt_out"
            class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
          />
        </label>

        <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 border border-slate-100 dark:border-slate-700/50 cursor-pointer">
          <div>
            <span class="text-sm font-medium text-slate-900 dark:text-white block">Opt out of Work Anniversary Greetings</span>
            <span class="text-xs text-slate-600 dark:text-slate-300 block">
              Prevent public milestone announcements on your employment anniversary
            </span>
          </div>
          <input
            type="checkbox"
            v-model="formSettings.anniversary_privacy_opt_out"
            class="w-5 h-5 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
          />
        </label>
      </div>
    </div>

    <!-- Part 4: Per-Category Channels Matrix -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-6 space-y-4">
      <div>
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Category Delivery Channels</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          Customize which channels deliver notifications for each functional area
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-500 dark:text-slate-400">
              <th class="py-3 px-3">Notification Category</th>
              <th class="py-3 px-3 text-center">In-App Feed</th>
              <th class="py-3 px-3 text-center">Push Alerts</th>
              <th class="py-3 px-3 text-center">Email</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60 text-sm">
            <tr v-for="pref in store.preferences" :key="pref.category" class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30">
              <td class="py-3 px-3">
                <div class="flex items-center gap-2">
                  <span class="font-medium text-slate-900 dark:text-white">{{ pref.name }}</span>
                  <span
                    v-if="pref.is_mandatory"
                    class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-900/40 text-rose-700 dark:text-rose-300"
                    title="Mandatory compliance alert. In-app notifications cannot be muted."
                  >
                    🛡️ Mandatory
                  </span>
                </div>
              </td>

              <!-- In-App Toggle -->
              <td class="py-3 px-3 text-center">
                <input
                  type="checkbox"
                  :checked="pref.channel_in_app"
                  :disabled="pref.is_mandatory"
                  :aria-label="`${pref.name} in-app`"
                  @change="handleChannelToggle(pref, 'channel_in_app', ($event.target as HTMLInputElement).checked)"
                  class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                />
              </td>

              <!-- Push Toggle -->
              <td class="py-3 px-3 text-center">
                <input
                  type="checkbox"
                  :checked="pref.channel_push"
                  :aria-label="`${pref.name} push`"
                  @change="handleChannelToggle(pref, 'channel_push', ($event.target as HTMLInputElement).checked)"
                  class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
                />
              </td>

              <!-- Email Toggle -->
              <td class="py-3 px-3 text-center">
                <input
                  type="checkbox"
                  :checked="pref.channel_email"
                  :aria-label="`${pref.name} email`"
                  @change="handleChannelToggle(pref, 'channel_email', ($event.target as HTMLInputElement).checked)"
                  class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 text-teal-600 focus:ring-teal-500 cursor-pointer"
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useNotificationStore } from '../store/useNotificationStore';
import type { NotificationPreference } from '../types';

const store = useNotificationStore();
const saving = ref(false);
const feedbackMessage = ref('');
const feedbackType = ref<'success' | 'error'>('success');

const formSettings = ref({
  dnd_enabled: false,
  dnd_start_time: '22:00:00',
  dnd_end_time: '07:00:00',
  email_notifications_enabled: true,
  push_notifications_enabled: true,
  in_app_notifications_enabled: true,
  reminder_missing_attendance: true,
  reminder_filing_deadlines: true,
  reminder_lead_hours: 4,
  birthday_privacy_opt_out: false,
  anniversary_privacy_opt_out: false,
});

onMounted(async () => {
  await store.fetchSettings();
  if (store.settings) {
    formSettings.value = { ...formSettings.value, ...store.settings };
  }
});

const saveGlobalSettings = async () => {
  saving.value = true;
  feedbackMessage.value = '';
  try {
    await store.updateSettings(formSettings.value);
    feedbackType.value = 'success';
    feedbackMessage.value = 'Notification settings saved successfully.';
  } catch (err: any) {
    feedbackType.value = 'error';
    feedbackMessage.value = err.response?.data?.message || err.message || 'Failed to save settings.';
  } finally {
    saving.value = false;
  }
};

const handleChannelToggle = async (
  pref: NotificationPreference,
  channelKey: 'channel_in_app' | 'channel_push' | 'channel_email',
  value: boolean
) => {
  if (pref.is_mandatory && channelKey === 'channel_in_app' && !value) {
    feedbackType.value = 'error';
    feedbackMessage.value = 'This notification category is mandatory for compliance and cannot be disabled.';
    return;
  }

  feedbackMessage.value = '';
  try {
    const payload: any = {
      channel_in_app: pref.channel_in_app,
      channel_push: pref.channel_push,
      channel_email: pref.channel_email,
    };
    payload[channelKey] = value;

    await store.updatePreference(pref.category, payload);
    pref[channelKey] = value;
  } catch (err: any) {
    feedbackType.value = 'error';
    feedbackMessage.value = err.response?.data?.message || err.message || 'Failed to update channel preference.';
  }
};
</script>
