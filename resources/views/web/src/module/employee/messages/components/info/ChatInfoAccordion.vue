<template>
  <div class="h-full flex flex-col bg-white dark:bg-slate-800 overflow-hidden select-none">
    <!-- 1. Active Thread Header -->
    <div
      v-if="activeThreadRoot"
      class="h-16 px-4 border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 flex items-center justify-between gap-2 shrink-0"
    >
      <div class="flex items-center gap-2.5 min-w-0">
        <button
          type="button"
          @click="$emit('close-thread')"
          title="Back to info"
          aria-label="Back to info"
          class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center bg-slate-100 hover:bg-slate-200/80 dark:bg-slate-700/60 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition-colors cursor-pointer"
        >
          <ChevronLeft class="w-5 h-5" />
        </button>

        <div class="min-w-0">
          <h4 class="text-[15px] font-bold leading-tight text-slate-800 dark:text-white">Thread</h4>
          <p v-if="threadSubtitle" class="mt-0.5 text-xs font-semibold text-teal-600 dark:text-teal-400 truncate">
            {{ threadSubtitle }}
          </p>
        </div>
      </div>

      <button
        type="button"
        @click="$emit('close')"
        title="Close panel"
        class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/70 rounded-lg transition-colors cursor-pointer shrink-0"
      >
        <X class="w-4 h-4" />
      </button>
    </div>

    <!-- 2. Sub-View Header (when viewing Pinned Messages, Members, or Profile Information) -->
    <div
      v-else-if="currentView !== 'overview'"
      class="h-16 px-4 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
    >
      <div class="flex items-center gap-2.5 min-w-0 flex-1 mr-2">
        <button
          type="button"
          @click="currentView = 'overview'"
          title="Go back"
          aria-label="Go back"
          class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center bg-slate-100 hover:bg-slate-200/80 dark:bg-slate-700/60 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition-colors cursor-pointer"
        >
          <ChevronLeft class="w-5 h-5" />
        </button>

        <div class="min-w-0">
          <h3 class="text-[15px] font-bold text-slate-900 dark:text-white leading-tight truncate">
            {{ subViewTitle }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
            {{ subViewSubtitle }}
          </p>
        </div>
      </div>

      <div class="flex items-center gap-1.5 shrink-0">
        <!-- Add Members button when in members view and not default channel -->
        <button
          v-if="currentView === 'members' && !isDefaultChannel"
          type="button"
          @click="openAddMembers"
          class="flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-teal-50 hover:bg-teal-100 dark:bg-teal-950/50 dark:hover:bg-teal-900/60 text-teal-600 dark:text-teal-400 text-xs font-bold transition-colors cursor-pointer"
        >
          <UserPlus class="w-3.5 h-3.5" />
          <span>Add</span>
        </button>

        <button
          type="button"
          @click="$emit('close')"
          title="Close panel"
          class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/70 rounded-lg transition-colors cursor-pointer shrink-0"
        >
          <X class="w-4 h-4" />
        </button>
      </div>
    </div>

    <!-- 3. Standard Overview Header (Channel Info / Contact Info matching mobapp) -->
    <div
      v-else
      class="h-16 px-4 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
    >
      <div class="min-w-0 flex-1 mr-2">
        <h3 class="text-[15px] font-bold text-slate-900 dark:text-white leading-tight truncate">
          {{ headerTitle }}
        </h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">
          {{ headerSubtitle }}
        </p>
      </div>
      <button
        type="button"
        @click="$emit('close')"
        title="Close panel"
        class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/70 rounded-lg transition-colors cursor-pointer shrink-0"
      >
        <X class="w-4 h-4" />
      </button>
    </div>

    <!-- Active Thread Stream Mode (takes over right panel when a thread is open) -->
    <div v-if="activeThreadRoot" class="flex-1 flex flex-col min-h-0">
      <ThreadPanel
        :root-message="activeThreadRoot"
        :replies="threadReplies"
        :channel-name="conversation?.name"
        :is-loading="isThreadLoading"
        :load-error="threadLoadError"
        :focus-message-id="threadFocusId"
        :current-user-id="currentUserId"
        :current-user-name="currentUserName"
        :conversation-id="conversation?.id"
        :conversation-type="conversation?.type"
        :actions="threadActions"
        :read-only-reason="readOnlyReason"
        :fetch-seen-by="fetchSeenBy"
        :hide-header="true"
        @close="$emit('close-thread')"
        @send-reply="(text, broadcast, mentions) => $emit('send-thread-reply', text, broadcast, mentions)"
        @edit-reply="(id, text, mentions) => $emit('edit-reply', id, text, mentions)"
        @toggle-reaction="(msgId, emoji) => $emit('toggle-reaction', msgId, emoji)"
        @delete-message="(msgId) => $emit('delete-message', msgId)"
        @pin="(msgId) => $emit('pin', msgId)"
        @retry="$emit('retry-thread')"
      />
    </div>

    <!-- Sub-View: PINNED MESSAGES (Dedicated page matching mobapp) -->
    <div v-else-if="currentView === 'pinned_messages'" class="flex-1 overflow-y-auto scrollbar p-4">
      <div v-if="pinnedMessages.length === 0" class="h-full min-h-[300px] flex flex-col items-center justify-center text-center px-6">
        <div class="w-14 h-14 rounded-full bg-amber-500/15 dark:bg-amber-400/15 flex items-center justify-center text-amber-500 mb-3.5">
          <Pin class="w-7 h-7" fill="#F59E0B" />
        </div>
        <h4 class="text-base font-bold text-slate-800 dark:text-slate-100">No Pinned Messages</h4>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-[240px] leading-relaxed">
          Pin important messages in this conversation so you and your team can find them easily.
        </p>
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="pin in pinnedMessages"
          :key="pin.id"
          class="rounded-2xl border border-amber-500/25 bg-white dark:bg-slate-900/80 p-3.5 shadow-2xs hover:border-amber-500/50 hover:shadow-sm transition-all group"
        >
          <!-- Pin Card Header -->
          <div class="flex items-center justify-between gap-2 mb-2">
            <div class="flex items-center gap-2 min-w-0">
              <div
                v-if="pin.senderAvatar"
                class="w-7 h-7 rounded-full overflow-hidden shrink-0 ring-1 ring-slate-200 dark:ring-slate-700"
              >
                <img :src="pin.senderAvatar" :alt="pin.sender" class="w-full h-full object-cover" />
              </div>
              <div
                v-else
                class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-xs text-white shrink-0 shadow-2xs"
                :class="getAvatarBgClass(pin.senderId)"
              >
                {{ getInitials(pin.sender) }}
              </div>
              <span class="text-xs font-bold text-slate-900 dark:text-white truncate">
                {{ pin.sender || 'Sender' }}
              </span>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
              <span class="text-[11px] text-slate-400">{{ pin.time || '' }}</span>
              <!-- Unpin action matching mobapp -->
              <button
                type="button"
                @click.stop="handleUnpinMessage(pin)"
                title="Unpin message"
                class="flex items-center gap-1 px-1.5 py-0.5 rounded-md text-amber-600 dark:text-amber-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-[11px] font-semibold transition-colors cursor-pointer"
              >
                <PinOff class="w-3.5 h-3.5" />
                <span>Unpin</span>
              </button>
            </div>
          </div>

          <!-- Pin Message Content -->
          <p class="text-xs text-slate-700 dark:text-slate-300 line-clamp-3 leading-relaxed">
            {{ pin.text }}
          </p>

          <!-- Pin Card Footer -->
          <div
            @click="$emit('jump-to-message', pin.id)"
            class="flex items-center justify-between mt-3 pt-2 border-t border-slate-100 dark:border-white/5 text-[11px] cursor-pointer"
          >
            <div class="flex items-center gap-1.5 text-amber-600 dark:text-amber-400 font-semibold">
              <Pin class="w-3.5 h-3.5" fill="#F59E0B" />
              <span>Pinned Message</span>
            </div>
            <span class="text-slate-400 group-hover:text-amber-600 dark:group-hover:text-amber-400 flex items-center gap-0.5 font-medium transition-colors">
              Jump to message
              <ChevronRight class="w-3.5 h-3.5" />
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Sub-View: MEMBERS (Dedicated page matching mobapp) -->
    <div v-else-if="currentView === 'members'" class="flex-1 overflow-y-auto scrollbar p-4 flex flex-col min-h-0">
      <!-- Search Input inside Members View -->
      <div class="relative mb-3">
        <Search class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
        <input
          v-model="memberSearch"
          type="text"
          placeholder="Search channel members..."
          class="w-full pl-9 pr-8 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700/80 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-teal-500"
        />
        <button
          v-if="memberSearch"
          type="button"
          @click="memberSearch = ''"
          class="absolute right-2.5 top-1/2 -translate-y-1/2 p-0.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer"
        >
          <X class="w-3.5 h-3.5" />
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="isFetchingMembers" class="py-12 flex flex-col items-center justify-center text-center">
        <div class="w-5 h-5 border-2 border-teal-500 border-t-transparent rounded-full animate-spin mb-2"></div>
        <p class="text-xs text-slate-400">Loading channel members...</p>
      </div>

      <!-- Members List -->
      <div v-else class="space-y-1.5 flex-1 overflow-y-auto scrollbar pr-0.5">
        <div
          v-for="member in filteredMembers"
          :key="member.id"
          class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/40 transition-colors group/row"
        >
          <div class="flex items-center gap-2.5 min-w-0">
            <div
              v-if="member.avatar"
              class="w-8 h-8 rounded-full overflow-hidden shrink-0 ring-1 ring-slate-200 dark:ring-slate-700"
            >
              <img :src="member.avatar" :alt="member.name" class="w-full h-full object-cover" />
            </div>
            <div
              v-else
              class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs text-white shrink-0"
              :class="getAvatarBgClass(member.id)"
            >
              {{ getInitials(member.name) }}
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-1.5 flex-wrap">
                <span class="text-xs font-bold text-slate-800 dark:text-slate-100 truncate">
                  {{ member.name }}
                </span>
                <!-- Lead Admin badge -->
                <span
                  v-if="member.isCreator || member.role === 'Lead Admin'"
                  class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/20"
                >
                  Lead Admin
                </span>
                <!-- Co-Admin / Admin badge -->
                <span
                  v-else-if="member.isAdmin || member.isCoAdmin || (member.role && member.role.toLowerCase().includes('admin'))"
                  class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-blue-500/15 text-blue-600 dark:text-blue-400 border border-blue-500/20"
                >
                  Co-Admin
                </span>
              </div>
              <p class="text-[11px] text-slate-400 truncate">
                {{ member.department || member.jobTitle || member.job_title || 'Team Member' }}
              </p>
            </div>
          </div>

          <!-- Actions on member row -->
          <div class="flex items-center gap-1 shrink-0">
            <!-- Toggle Admin button (for channel lead admin/creator on other members) -->
            <button
              v-if="canManageMembers && !member.isCreator && !member.isCurrentUser"
              type="button"
              :disabled="updatingRoleId === member.id"
              @click="handleToggleAdminRole(member)"
              :title="member.isAdmin || member.isCoAdmin ? 'Dismiss Co-Admin' : 'Make Co-Admin'"
              class="p-1.5 rounded-lg transition-colors cursor-pointer"
              :class="(member.isAdmin || member.isCoAdmin)
                ? 'text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/40'
                : 'text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-600/50'"
            >
              <Shield class="w-3.5 h-3.5" :fill="(member.isAdmin || member.isCoAdmin) ? 'currentColor' : 'none'" />
            </button>

            <!-- Remove Member button (for channel admin on other members) -->
            <button
              v-if="canManageMembers && !member.isCreator && !member.isCurrentUser"
              type="button"
              @click="openRemoveMemberConfirm(member)"
              title="Remove from channel"
              class="p-1.5 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-lg transition-colors cursor-pointer"
            >
              <UserMinus class="w-3.5 h-3.5" />
            </button>

            <!-- Message button -->
            <button
              type="button"
              @click="$emit('message-member', member)"
              title="Message"
              class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-600/50 rounded-lg transition-colors cursor-pointer"
            >
              <MessageSquare class="w-3.5 h-3.5" />
            </button>

            <!-- View Profile button -->
            <button
              type="button"
              @click="$emit('view-profile', member.id)"
              title="View Profile"
              class="p-1.5 text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-600/50 rounded-lg transition-colors cursor-pointer"
            >
              <User class="w-3.5 h-3.5" />
            </button>
          </div>
        </div>

        <div v-if="filteredMembers.length === 0" class="py-8 text-center text-xs text-slate-400">
          No members found
        </div>
      </div>
    </div>

    <!-- Sub-View: PROFILE INFORMATION (Dedicated page for Contact matching mobapp) -->
    <div v-else-if="currentView === 'profile_information'" class="flex-1 overflow-y-auto scrollbar p-4">
      <!-- Loading State -->
      <div v-if="isLoadingProfile" class="py-12 flex flex-col items-center justify-center text-center">
        <div class="w-5 h-5 border-2 border-teal-500 border-t-transparent rounded-full animate-spin mb-2"></div>
        <p class="text-xs text-slate-400">Loading profile details...</p>
      </div>

      <div v-else class="space-y-4">
        <!-- Hero in Profile Information -->
        <div class="flex flex-col items-center text-center pb-2">
          <div class="relative mb-2.5">
            <div
              v-if="resolvedAvatar"
              class="w-16 h-16 rounded-full overflow-hidden shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
            >
              <img :src="resolvedAvatar" :alt="resolvedName" class="w-full h-full object-cover" />
            </div>
            <div
              v-else
              class="w-16 h-16 rounded-full flex items-center justify-center font-bold text-xl text-white shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
              :class="getAvatarBgClass(conversation?.id)"
            >
              <span>{{ getInitials(resolvedName) }}</span>
            </div>
          </div>
          <h3 class="text-base font-bold text-slate-900 dark:text-white leading-tight">
            {{ resolvedName }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
            {{ resolvedJobTitle }} • {{ resolvedDepartment }}
          </p>
        </div>

        <!-- Section Title -->
        <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 px-1">
          Employment & Contact Details
        </h4>

        <!-- Detail Cards -->
        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-900/60 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800 shadow-2xs">
          <!-- Employee ID with copy button -->
          <div
            v-if="resolvedEmployeeId"
            @click="copyText(String(resolvedEmployeeId), 'empid')"
            class="p-3.5 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Hash class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Employee ID</span>
                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 font-mono mt-0.5">
                  {{ resolvedEmployeeId }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-1 text-[11px] text-slate-400 group-hover:text-teal-600 dark:group-hover:text-teal-400">
              <span v-if="copiedKey === 'empid'" class="text-emerald-500 font-bold">Copied</span>
              <Check v-if="copiedKey === 'empid'" class="w-3.5 h-3.5 text-emerald-500" />
              <Copy v-else class="w-3.5 h-3.5" />
            </div>
          </div>

          <!-- Department -->
          <div class="p-3.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
              <Building2 class="w-4 h-4" />
            </div>
            <div class="min-w-0">
              <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Department</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                {{ resolvedDepartment }}
              </p>
            </div>
          </div>

          <!-- Position -->
          <div class="p-3.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
              <Briefcase class="w-4 h-4" />
            </div>
            <div class="min-w-0">
              <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Position</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                {{ resolvedJobTitle }}
              </p>
            </div>
          </div>

          <!-- Direct Supervisor -->
          <div v-if="resolvedManager" class="p-3.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
              <User class="w-4 h-4" />
            </div>
            <div class="min-w-0">
              <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Direct Supervisor</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                {{ resolvedManager }}
              </p>
            </div>
          </div>

          <!-- Employment Status -->
          <div v-if="resolvedStatus" class="p-3.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
              <ShieldCheck class="w-4 h-4" />
            </div>
            <div class="min-w-0">
              <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Employment Status</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                {{ resolvedStatus }}
              </p>
            </div>
          </div>

          <!-- Email with copy button -->
          <div
            v-if="resolvedEmail"
            @click="copyText(resolvedEmail, 'email')"
            class="p-3.5 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Mail class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5 truncate">
                  {{ resolvedEmail }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-1 text-[11px] text-slate-400 group-hover:text-teal-600 dark:group-hover:text-teal-400">
              <span v-if="copiedKey === 'email'" class="text-emerald-500 font-bold">Copied</span>
              <Check v-if="copiedKey === 'email'" class="w-3.5 h-3.5 text-emerald-500" />
              <Copy v-else class="w-3.5 h-3.5" />
            </div>
          </div>

          <!-- Phone with copy button -->
          <div
            v-if="resolvedPhone"
            @click="copyText(resolvedPhone, 'phone')"
            class="p-3.5 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Phone class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone</span>
                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                  {{ resolvedPhone }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-1 text-[11px] text-slate-400 group-hover:text-teal-600 dark:group-hover:text-teal-400">
              <span v-if="copiedKey === 'phone'" class="text-emerald-500 font-bold">Copied</span>
              <Check v-if="copiedKey === 'phone'" class="w-3.5 h-3.5 text-emerald-500" />
              <Copy v-else class="w-3.5 h-3.5" />
            </div>
          </div>

          <!-- Status Indicator -->
          <div class="p-3.5 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
              <span
                class="w-3 h-3 rounded-full"
                :class="conversation?.online ? 'bg-emerald-500 ring-2 ring-emerald-500/20' : 'bg-slate-400'"
              ></span>
            </div>
            <div class="min-w-0">
              <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Activity Status</span>
              <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 mt-0.5">
                {{ conversation?.online ? 'Active now' : 'Offline' }}
              </p>
            </div>
          </div>
        </div>

        <button
          type="button"
          @click="$emit('view-profile', Number(conversation?.id))"
          class="w-full py-2.5 rounded-xl border border-slate-200/80 dark:border-slate-700/80 hover:bg-slate-50 dark:hover:bg-slate-700/50 text-xs font-bold text-slate-700 dark:text-slate-200 transition-colors flex items-center justify-center gap-1.5 cursor-pointer shadow-2xs"
        >
          <ExternalLink class="w-4 h-4 text-slate-400" />
          <span>View Full Employee Profile</span>
        </button>
      </div>
    </div>

    <!-- 4. Standard Overview Mode (matching mobapp drawer) -->
    <div v-else class="flex-1 overflow-y-auto scrollbar p-4 space-y-4">
      <!-- Hero Section -->
      <div class="flex flex-col items-center text-center pt-2 pb-1">
        <!-- Avatar / Icon -->
        <div class="relative mb-3">
          <div
            v-if="isChannel || isGroup"
            class="w-16 h-16 rounded-[18px] bg-gradient-to-br from-teal-500 to-emerald-600 flex items-center justify-center text-white text-2xl font-bold shadow-sm"
          >
            <span v-if="isChannel">#</span>
            <Users v-else class="w-7 h-7 text-white" />
          </div>
          <div
            v-else-if="conversation?.avatar"
            class="w-16 h-16 rounded-full overflow-hidden shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
          >
            <img :src="conversation.avatar" :alt="conversation?.name" class="w-full h-full object-cover" />
          </div>
          <div
            v-else
            class="w-16 h-16 rounded-full flex items-center justify-center font-bold text-xl text-white shadow-md ring-2 ring-slate-100 dark:ring-slate-700"
            :class="getAvatarBgClass(conversation?.id)"
          >
            <span>{{ getInitials(conversation?.name) }}</span>
          </div>

          <!-- Online indicator dot (for DMs) -->
          <span
            v-if="!isChannel && !isGroup && conversation?.online"
            class="absolute bottom-0.5 right-0.5 w-4 h-4 bg-emerald-500 border-2 border-white dark:border-slate-800 rounded-full shadow-xs"
          ></span>
        </div>

        <!-- Name & Badges -->
        <div class="flex items-center justify-center gap-1.5 px-2">
          <h3 class="text-base font-bold text-slate-900 dark:text-white leading-tight truncate">
            {{ isChannel ? '#' + (conversation?.name || '').replace(/^#+/, '') : conversation?.name }}
          </h3>
          <span
            v-if="conversation?.type === 'announcement'"
            class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/20"
          >
            Official
          </span>
          <span
            v-if="isArchived"
            class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400 border border-amber-500/20"
          >
            Archived
          </span>
        </div>

        <!-- Subtitle / Description -->
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-[280px] leading-relaxed">
          {{ heroDescription }}
        </p>

        <!-- Status pill (for DMs) -->
        <span
          v-if="!isChannel && !isGroup"
          class="mt-2 text-[10px] font-semibold px-2 py-0.5 rounded-full"
          :class="conversation?.online
            ? 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-400'
            : 'bg-slate-100 dark:bg-slate-700/60 text-slate-500 dark:text-slate-400'"
        >
          {{ conversation?.online ? 'Active now' : 'Offline' }}
        </span>
      </div>

      <!-- Quick Action Circular Buttons (Mobapp style: 44px circular pills with icon + label) -->
      <div class="flex items-center justify-center gap-7 py-1">
        <!-- Share button (for Channel / Group) -->
        <button
          v-if="isChannel || isGroup"
          type="button"
          @click="handleShare"
          class="flex flex-col items-center gap-1.5 group cursor-pointer"
        >
          <div
            class="w-11 h-11 rounded-full bg-slate-100 hover:bg-slate-200/80 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-200 flex items-center justify-center transition-all duration-150 shadow-2xs group-active:scale-95"
          >
            <Share2 class="w-5 h-5" />
          </div>
          <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">
            {{ copiedShare ? 'Copied' : 'Share' }}
          </span>
        </button>

        <!-- Profile button (for Contact / Direct Message) -->
        <button
          v-if="!isChannel && !isGroup"
          type="button"
          @click="currentView = 'profile_information'"
          class="flex flex-col items-center gap-1.5 group cursor-pointer"
        >
          <div
            class="w-11 h-11 rounded-full bg-slate-100 hover:bg-slate-200/80 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-200 flex items-center justify-center transition-all duration-150 shadow-2xs group-active:scale-95"
          >
            <User class="w-5 h-5" />
          </div>
          <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">Profile</span>
        </button>

        <!-- Search button (both) -->
        <button
          type="button"
          @click="$emit('focus-search')"
          class="flex flex-col items-center gap-1.5 group cursor-pointer"
        >
          <div
            class="w-11 h-11 rounded-full bg-slate-100 hover:bg-slate-200/80 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-200 flex items-center justify-center transition-all duration-150 shadow-2xs group-active:scale-95"
          >
            <Search class="w-5 h-5" />
          </div>
          <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">Search</span>
        </button>

        <!-- Mute button (both) -->
        <button
          type="button"
          @click="isMuted = !isMuted"
          class="flex flex-col items-center gap-1.5 group cursor-pointer"
        >
          <div
            class="w-11 h-11 rounded-full flex items-center justify-center transition-all duration-150 shadow-2xs group-active:scale-95"
            :class="isMuted
              ? 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400'
              : 'bg-slate-100 hover:bg-slate-200/80 dark:bg-white/[0.08] dark:hover:bg-white/[0.12] text-slate-700 dark:text-slate-200'"
          >
            <BellOff v-if="isMuted" class="w-5 h-5" />
            <Bell v-else class="w-5 h-5" />
          </div>
          <span class="text-[11px] font-medium text-slate-600 dark:text-slate-400">
            {{ isMuted ? 'Muted' : 'Mute' }}
          </span>
        </button>
      </div>

      <!-- Section 1: Details Card (Menu rows matching mobapp) -->
      <div>
        <h4 class="px-1 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          {{ isChannel ? 'Channel Details' : (isGroup ? 'Group Details' : 'Contact Details') }}
        </h4>

        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-900/60 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800 shadow-2xs">
          <!-- Channel/Group: Members Row -->
          <button
            v-if="isChannel || isGroup"
            type="button"
            @click="currentView = 'members'"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Users class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Members</p>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ totalMembers }} {{ totalMembers === 1 ? 'member' : 'members' }}</p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Contact (DM): Profile Information Row -->
          <button
            v-if="!isChannel && !isGroup"
            type="button"
            @click="currentView = 'profile_information'"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <User class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Profile Information</p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  {{ resolvedJobTitle ? `${resolvedJobTitle} • ${resolvedDepartment}` : 'View role, email & contact details' }}
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Pinned Messages Row (Navigates to pinned_messages view) -->
          <button
            type="button"
            @click="currentView = 'pinned_messages'"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div
                class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0"
                :class="pinnedMessages.length > 0 ? 'bg-amber-500/15 text-amber-600 dark:text-amber-400' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
              >
                <Pin class="w-4 h-4" :fill="pinnedMessages.length > 0 ? '#F59E0B' : 'none'" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Pinned messages</p>
                <p class="text-[11px] text-slate-400 mt-0.5">
                  {{ pinnedMessages.length > 0 ? `${pinnedMessages.length} pinned message${pinnedMessages.length === 1 ? '' : 's'}` : 'None' }}
                </p>
              </div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span
                v-if="pinnedMessages.length > 0"
                class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-600 dark:text-amber-400"
              >
                {{ pinnedMessages.length }}
              </span>
              <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
            </div>
          </button>
        </div>
      </div>

      <!-- Section 2: Actions & Details -->
      <div>
        <h4 class="px-1 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          {{ isChannel || isGroup ? 'Actions' : 'Actions & Notifications' }}
        </h4>

        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-900/60 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800 shadow-2xs">
          <!-- Move to Section (Channels only, hidden for default) -->
          <button
            v-if="isChannel && !isDefaultChannel"
            type="button"
            @click="showMoveSectionModal = true"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0">
                <FolderKanban class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  Move to Section
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Section: {{ currentSectionName }}
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Manage Channel (Hidden for default/system channels) -->
          <button
            v-if="isChannel && !isDefaultChannel"
            type="button"
            @click="openManageChannel"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Sliders class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  Manage Channel
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Channel name, description, avatar & members
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Copy Channel Name / Contact Handle -->
          <button
            type="button"
            @click="handleShare"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Check v-if="copiedShare" class="w-4 h-4 text-emerald-500" />
                <Copy v-else class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  {{ copiedShare ? 'Copied to Clipboard!' : (isChannel ? (conversation?.type === 'announcement' ? 'Copy Announcement Title' : 'Copy Channel Name') : 'Copy Colleague Name') }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  {{ isChannel ? (conversation?.type === 'announcement' ? (conversation?.name || '').replace(/^#+/, '') : '#' + (conversation?.name || '').replace(/^#+/, '')) : conversation?.name }}
                </p>
              </div>
            </div>
            <span v-if="copiedShare" class="text-[10px] font-bold text-emerald-500 px-2 py-0.5 rounded-full bg-emerald-500/10">Copied</span>
            <ChevronRight v-else class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Copy Channel Link (Channels / Groups) -->
          <button
            v-if="isChannel || isGroup"
            type="button"
            @click="handleCopyChannelLink"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Check v-if="copiedLink" class="w-4 h-4 text-emerald-500" />
                <ExternalLink v-else class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  {{ copiedLink ? 'Link Copied to Clipboard!' : 'Copy Channel Link' }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Share direct link to this channel
                </p>
              </div>
            </div>
            <span v-if="copiedLink" class="text-[10px] font-bold text-emerald-500 px-2 py-0.5 rounded-full bg-emerald-500/10">Copied</span>
            <ChevronRight v-else class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Create Channel with Colleague (Direct Messages only) -->
          <button
            v-if="!isChannel && !isGroup"
            type="button"
            @click="$emit('create-channel-with-user', conversation!)"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <Users class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  Create Channel with {{ colleagueFirstName }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Start a team channel with {{ conversation?.name }}
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- View Employee Profile (Direct Messages only) -->
          <button
            v-if="!isChannel && !isGroup"
            type="button"
            @click="$emit('view-profile', Number(conversation?.id))"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-300 shrink-0">
                <UserCheck class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                  View Profile Details
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Open full employee profile and records
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-slate-400 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Linked HR Ticket (if present) -->
          <div v-if="activeLinkedTicket" class="p-3">
            <div class="flex items-center justify-between text-[10px] mb-1">
              <span class="font-bold uppercase text-teal-600 dark:text-teal-400 flex items-center gap-1">
                <Ticket class="w-3 h-3" />
                <span>{{ activeLinkedTicket.type?.toUpperCase() }}</span>
              </span>
              <span class="text-slate-400 font-semibold">{{ activeLinkedTicket.id }}</span>
            </div>
            <h5 class="text-xs font-bold text-slate-800 dark:text-white leading-snug">
              {{ activeLinkedTicket.title }}
            </h5>
            <div class="mt-1 flex items-center gap-1.5 text-[10px]">
              <span class="text-slate-400">Status:</span>
              <span class="font-bold uppercase text-emerald-600 dark:text-emerald-400">
                {{ activeLinkedTicket.status || 'Under Review' }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 3: Privacy & Support (Channels/Groups only, hidden for default) -->
      <div v-if="(isChannel || isGroup) && !isDefaultChannel">
        <h4 class="px-1 mb-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
          Privacy & Support
        </h4>

        <div class="rounded-xl border border-slate-200/80 dark:border-slate-700/80 bg-white dark:bg-slate-900/60 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800 shadow-2xs">
          <!-- Leave Channel -->
          <button
            type="button"
            @click="showLeaveConfirmModal = true"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-rose-50/70 dark:hover:bg-rose-950/20 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/40 flex items-center justify-center text-rose-500 shrink-0">
                <LogOut class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-rose-600 dark:text-rose-400">
                  {{ isChannel ? 'Leave Channel' : 'Leave Group' }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  You will no longer receive messages from this {{ isChannel ? 'channel' : 'group' }}
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-rose-300 dark:text-rose-700 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Archive Channel (For Channel Creator / Admin) -->
          <button
            v-if="canManageChannel"
            type="button"
            @click="showArchiveConfirmModal = true"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-amber-50/70 dark:hover:bg-amber-950/20 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-950/40 flex items-center justify-center text-amber-600 dark:text-amber-400 shrink-0">
                <ArchiveRestore v-if="isArchived" class="w-4 h-4" />
                <Archive v-else class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-amber-700 dark:text-amber-400">
                  {{ isArchived ? 'Unarchive Channel' : 'Archive Channel' }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  {{ isArchived ? 'Restore channel so members can chat again' : 'Make channel read-only for all members' }}
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-amber-300 dark:text-amber-700 group-hover:translate-x-0.5 transition-transform" />
          </button>

          <!-- Delete Channel (For Channel Creator / Admin) -->
          <button
            v-if="canManageChannel"
            type="button"
            @click="showDeleteConfirmModal = true"
            class="w-full p-3 flex items-center justify-between text-left hover:bg-rose-50/70 dark:hover:bg-rose-950/20 transition-colors cursor-pointer group"
          >
            <div class="flex items-center gap-3 min-w-0">
              <div class="w-8 h-8 rounded-lg bg-rose-50 dark:bg-rose-950/40 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0">
                <Trash2 class="w-4 h-4" />
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold text-rose-600 dark:text-rose-400">
                  Delete Channel
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                  Permanently remove channel and message history
                </p>
              </div>
            </div>
            <ChevronRight class="w-4 h-4 text-rose-300 dark:text-rose-700 group-hover:translate-x-0.5 transition-transform" />
          </button>
        </div>
      </div>
    </div>

    <!-- Move Channel Section Modal -->
    <MoveChannelSectionModal
      :show="showMoveSectionModal"
      :channel="conversation"
      :custom-sections="customSections"
      @close="showMoveSectionModal = false"
      @move="(cId, sId) => $emit('move-channel', cId, sId)"
    />

    <!-- Leave Channel Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="showLeaveConfirmModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showLeaveConfirmModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-sm w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0">
              <LogOut class="w-5 h-5" />
            </div>
            <div class="min-w-0">
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Leave Channel</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                #{{ (conversation?.name || '').replace(/^#+/, '') }}
              </p>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
            Are you sure you want to leave this channel? You will no longer receive messages or notifications from this team channel.
          </p>

          <div class="flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showLeaveConfirmModal = false"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="button"
              @click="confirmLeaveChannel"
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition-colors shadow-sm cursor-pointer"
            >
              Leave Channel
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Archive Channel Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="showArchiveConfirmModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showArchiveConfirmModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-sm w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 dark:bg-amber-950/50 flex items-center justify-center text-amber-600 dark:text-amber-400 shrink-0">
              <ArchiveRestore v-if="isArchived" class="w-5 h-5" />
              <Archive v-else class="w-5 h-5" />
            </div>
            <div class="min-w-0">
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                {{ isArchived ? 'Unarchive Channel' : 'Archive Channel' }}
              </h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                #{{ (conversation?.name || '').replace(/^#+/, '') }}
              </p>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
            {{ isArchived
              ? 'Are you sure you want to unarchive this channel? Members will be able to post messages again.'
              : 'Are you sure you want to archive this channel? It will become read-only for all members until unarchived.' }}
          </p>

          <div class="flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showArchiveConfirmModal = false"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="button"
              @click="confirmArchiveChannel"
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 transition-colors shadow-sm cursor-pointer"
            >
              {{ isArchived ? 'Unarchive' : 'Archive' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Delete Channel Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="showDeleteConfirmModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showDeleteConfirmModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-sm w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0">
              <Trash2 class="w-5 h-5" />
            </div>
            <div class="min-w-0">
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Delete Channel</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                #{{ (conversation?.name || '').replace(/^#+/, '') }}
              </p>
            </div>
          </div>

          <div class="p-3 mb-4 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50">
            <p class="text-xs font-bold text-rose-700 dark:text-rose-300">
              Permanent and irreversible action
            </p>
            <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1 leading-relaxed">
              This channel and all its messages will be permanently deleted from the database.
            </p>
          </div>

          <div class="flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showDeleteConfirmModal = false"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="button"
              @click="confirmDeleteChannel"
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition-colors shadow-sm cursor-pointer"
            >
              Delete Channel
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Remove Member Confirmation Modal -->
    <Teleport to="body">
      <div
        v-if="showRemoveMemberModal && memberToRemove"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showRemoveMemberModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-sm w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-full bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center text-rose-600 dark:text-rose-400 shrink-0">
              <UserMinus class="w-5 h-5" />
            </div>
            <div class="min-w-0">
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Remove Member</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                {{ memberToRemove.name }}
              </p>
            </div>
          </div>

          <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-5">
            Are you sure you want to remove <span class="font-bold text-slate-800 dark:text-white">{{ memberToRemove.name }}</span> from #{{ (conversation?.name || '').replace(/^#+/, '') }}? They will lose access to all channel history.
          </p>

          <div class="flex items-center justify-end gap-2">
            <button
              type="button"
              @click="showRemoveMemberModal = false"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="button"
              :disabled="isRemovingMember"
              @click="confirmRemoveMember"
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 disabled:opacity-50 transition-colors shadow-sm cursor-pointer"
            >
              {{ isRemovingMember ? 'Removing...' : 'Remove Member' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Manage Channel Modal -->
    <Teleport to="body">
      <div
        v-if="showManageModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showManageModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-md w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700 mb-4">
            <div class="flex items-center gap-2">
              <Sliders class="w-4 h-4 text-teal-600 dark:text-teal-400" />
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Manage Channel</h3>
            </div>
            <button
              type="button"
              @click="showManageModal = false"
              class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg"
            >
              <X class="w-4 h-4" />
            </button>
          </div>

          <div class="space-y-4 text-xs">
            <div>
              <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Channel Name
              </label>
              <div class="relative flex items-center">
                <span class="absolute left-3 text-slate-400 font-bold">#</span>
                <input
                  v-model="manageName"
                  type="text"
                  placeholder="channel-name"
                  class="w-full pl-7 pr-3 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40"
                />
              </div>
            </div>

            <div>
              <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Description
              </label>
              <textarea
                v-model="manageDescription"
                rows="3"
                placeholder="What is this channel about?"
                class="w-full px-3 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 resize-none"
              ></textarea>
            </div>
          </div>

          <div class="flex items-center justify-end gap-2 mt-5 pt-3 border-t border-slate-100 dark:border-slate-700">
            <button
              type="button"
              @click="showManageModal = false"
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            >
              Cancel
            </button>
            <button
              type="button"
              :disabled="isSavingManage || !manageName.trim()"
              @click="saveManageChannel"
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50 transition-colors shadow-sm cursor-pointer flex items-center gap-1.5"
            >
              <Check v-if="!isSavingManage" class="w-3.5 h-3.5" />
              <span>{{ isSavingManage ? 'Saving...' : 'Save Changes' }}</span>
            </button>
          </div>
        </div>
      </div>
    </Teleport>

    <!-- Add Members Modal -->
    <Teleport to="body">
      <div
        v-if="showAddMembersModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
        @click.self="showAddMembersModal = false"
      >
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xl max-w-md w-full p-5 overflow-hidden animate-in fade-in zoom-in-95 duration-150">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700 mb-3">
            <div>
              <h3 class="text-sm font-bold text-slate-900 dark:text-white">Add Members</h3>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Invite colleagues to #{{ (conversation?.name || '').replace(/^#+/, '') }}
              </p>
            </div>
            <button
              type="button"
              @click="showAddMembersModal = false"
              class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 rounded-lg"
            >
              <X class="w-4 h-4" />
            </button>
          </div>

          <!-- Search input -->
          <div class="mb-3">
            <input
              v-model="addMemberSearch"
              type="text"
              placeholder="Search colleagues to add..."
              class="w-full px-3 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40"
            />
          </div>

          <!-- Colleagues list -->
          <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/40 pr-0.5 scrollbar mb-4">
            <div
              v-for="colleague in filteredAddColleagues"
              :key="colleague.id"
              @click="toggleSelectMember(colleague.id)"
              class="flex items-center justify-between p-2.5 hover:bg-slate-50 dark:hover:bg-slate-700/40 rounded-xl cursor-pointer transition-colors"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <div
                  class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-[10px] text-white shrink-0"
                  :class="getAvatarBgClass(colleague.id)"
                >
                  {{ getInitials(colleague.name) }}
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-semibold text-slate-800 dark:text-slate-200 truncate">
                    {{ colleague.name }}
                  </p>
                  <p class="text-[10px] text-slate-400 truncate">
                    {{ colleague.department || colleague.job_title || 'Colleague' }}
                  </p>
                </div>
              </div>

              <!-- Checkbox -->
              <div
                class="w-5 h-5 rounded-md border flex items-center justify-center transition-colors shrink-0"
                :class="selectedMemberIds.includes(colleague.id)
                  ? 'bg-teal-600 border-teal-600 text-white'
                  : 'border-slate-300 dark:border-slate-600'"
              >
                <Check v-if="selectedMemberIds.includes(colleague.id)" class="w-3.5 h-3.5 stroke-[3]" />
              </div>
            </div>

            <div v-if="filteredAddColleagues.length === 0" class="py-8 text-center text-xs text-slate-400">
              {{ isFetchingColleagues ? 'Loading colleagues...' : 'No matching colleagues' }}
            </div>
          </div>

          <!-- Footer -->
          <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-700">
            <span class="text-xs text-slate-500 dark:text-slate-400">
              {{ selectedMemberIds.length }} selected
            </span>
            <div class="flex items-center gap-2">
              <button
                type="button"
                @click="showAddMembersModal = false"
                class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
              >
                Cancel
              </button>
              <button
                type="button"
                :disabled="isAddingMembers || selectedMemberIds.length === 0"
                @click="confirmAddMembers"
                class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 disabled:opacity-50 transition-colors shadow-sm cursor-pointer"
              >
                {{ isAddingMembers ? 'Adding...' : `Add (${selectedMemberIds.length})` }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import {
  Archive,
  ArchiveRestore,
  Bell,
  BellOff,
  Briefcase,
  Building2,
  Check,
  ChevronLeft,
  ChevronRight,
  Copy,
  ExternalLink,
  FolderKanban,
  Hash,
  LogOut,
  Mail,
  MessageSquare,
  Phone,
  Pin,
  PinOff,
  Search,
  Share2,
  Shield,
  ShieldCheck,
  Sliders,
  Ticket,
  Trash2,
  User,
  UserCheck,
  UserMinus,
  UserPlus,
  Users,
  X,
} from 'lucide-vue-next';
import ThreadPanel from '../thread/ThreadPanel.vue';
import MoveChannelSectionModal from '../MoveChannelSectionModal.vue';
import http from '@/app/axios/axiosInstance';
import { getMessageInitials, getMessageAvatarColor } from '../../utils/messages.utils';
import type { MessageAction, MessageConversation, MessageItem, SeenByEntry, CustomChannelSection } from '../../types/types.messages';

type ViewMode = 'overview' | 'pinned_messages' | 'members' | 'profile_information';

const props = withDefaults(
  defineProps<{
    conversation: MessageConversation | null;
    activeLinkedTicket?: any | null;
    messages?: MessageItem[];
    activeThreadRoot?: MessageItem | null;
    threadReplies?: MessageItem[];
    isThreadLoading?: boolean;
    threadLoadError?: boolean;
    threadFocusId?: number | null;
    currentUserId?: number | string | null;
    currentUserName?: string | null;
    threadActions?: MessageAction[];
    readOnlyReason?: 'archived' | 'announcement' | null;
    fetchSeenBy?: ((message: MessageItem) => Promise<SeenByEntry[]>) | null;
    customSections?: CustomChannelSection[];
  }>(),
  {
    activeLinkedTicket: null,
    messages: () => [],
    activeThreadRoot: null,
    threadReplies: () => [],
    isThreadLoading: false,
    threadLoadError: false,
    threadFocusId: null,
    currentUserId: null,
    currentUserName: '',
    threadActions: () => ['react', 'copy'] as MessageAction[],
    readOnlyReason: null,
    fetchSeenBy: null,
    customSections: () => [],
  }
);

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'view-profile', id?: number): void;
  (e: 'focus-search'): void;
  (e: 'close-thread'): void;
  (e: 'send-thread-reply', text: string, isBroadcast: boolean, mentions: any[]): void;
  (e: 'edit-reply', msgId: number, text: string, mentions: any[]): void;
  (e: 'toggle-reaction', msgId: number, emoji: string): void;
  (e: 'delete-message', msgId: number): void;
  (e: 'pin', msgId: number): void;
  (e: 'retry-thread'): void;
  (e: 'jump-to-message', id: number): void;
  (e: 'manage-channel', channel: MessageConversation): void;
  (e: 'leave-channel', channelId: number | string): void;
  (e: 'create-channel-with-user', user: MessageConversation): void;
  (e: 'add-members', payload: { conversationId: number | string; memberIds: number[] }): void;
  (e: 'message-member', member: any): void;
  (e: 'move-channel', channelId: number, sectionId: string | 'default'): void;
  (e: 'archive-channel', channelId: number | string): void;
  (e: 'delete-channel', channelId: number | string): void;
}>();

const currentView = ref<ViewMode>('overview');

const isChannel = computed(() => props.conversation?.type === 'channel' || props.conversation?.type === 'announcement');
const isGroup = computed(() => props.conversation?.type === 'group');
const isArchived = computed(() => Boolean(props.conversation?.is_archived || (props.conversation as any)?.isArchived));

const isDefaultChannel = computed(() => {
  const conv = props.conversation;
  if (!conv) return false;
  const name = (conv.name || '').toLowerCase().replace(/^#+/, '').trim();
  return (
    name === 'general' ||
    name === 'announcements' ||
    conv.type === 'announcement' ||
    Boolean((conv as any).is_default) ||
    Boolean((conv as any).is_system)
  );
});

// Section name for Move to Section action
const currentSectionName = computed(() => {
  if (!props.conversation || isDefaultChannel.value) return 'Channels';
  const convId = Number(props.conversation.id);
  const found = (props.customSections || []).find((sec) =>
    (sec.conversationIds || []).map(Number).includes(convId)
  );
  return found ? found.name : 'Channels';
});

// Real members state
const conversationMembers = ref<any[]>([]);
const isFetchingMembers = ref(false);
const isCurrentUserAdminServer = ref(false);
const updatingRoleId = ref<number | null>(null);

const canManageMembers = computed(() => {
  if (isDefaultChannel.value) return false;
  if (isCurrentUserAdminServer.value) return true;
  if (props.conversation?.created_by && String(props.conversation.created_by) === String(props.currentUserId)) return true;
  return false;
});

const canManageChannel = computed(() => {
  if (isDefaultChannel.value) return false;
  if (props.conversation?.created_by && String(props.conversation.created_by) === String(props.currentUserId)) return true;
  if (isCurrentUserAdminServer.value) return true;
  return false;
});

const totalMembers = computed(() => {
  if (conversationMembers.value.length > 0) return conversationMembers.value.length;
  return props.conversation?.members_count ?? props.conversation?.member_count ?? props.conversation?.members?.length ?? 1;
});

const fetchConversationMembers = async () => {
  if (!props.conversation?.id || isDefaultChannel.value) {
    conversationMembers.value = [];
    return;
  }
  isFetchingMembers.value = true;
  try {
    const res = await http.get(`api/employee/messages/conversations/${props.conversation.id}/members`);
    const data = res.data?.data || res.data || {};
    isCurrentUserAdminServer.value = Boolean(data.isCurrentUserAdmin);
    conversationMembers.value = Array.isArray(data.members) ? data.members : [];
  } catch (e) {
    console.error('Failed to load members:', e);
  } finally {
    isFetchingMembers.value = false;
  }
};

// Colleague Profile State
const profileData = ref<any>(null);
const isLoadingProfile = ref(false);

const fetchColleagueProfile = async () => {
  if (isChannel.value || isGroup.value) return;
  const otherId = (props.conversation as any)?.other_user_id ||
    (props.conversation as any)?.otherUserId ||
    props.conversation?.id;
  if (!otherId) return;
  isLoadingProfile.value = true;
  try {
    const res = await http.get(`api/employee/messages/employee-profile/${otherId}`);
    profileData.value = res.data?.data || res.data || null;
  } catch (err) {
    console.error('fetchColleagueProfile error:', err);
  } finally {
    isLoadingProfile.value = false;
  }
};

// Declared before the immediate watcher below, which runs during setup and resets it
const copiedKey = ref<string | null>(null);

watch(
  () => props.conversation?.id,
  () => {
    currentView.value = 'overview';
    copiedKey.value = null;
    if (isChannel.value || isGroup.value) {
      fetchConversationMembers();
    } else {
      fetchColleagueProfile();
    }
  },
  { immediate: true }
);

watch(
  () => currentView.value,
  (newView) => {
    if (newView === 'members' && conversationMembers.value.length === 0) {
      fetchConversationMembers();
    }
    if (newView === 'profile_information' && !profileData.value) {
      fetchColleagueProfile();
    }
  }
);

// Resolved Profile details
const resolvedName = computed(() => profileData.value?.name || props.conversation?.name || 'Colleague');
const resolvedJobTitle = computed(() => profileData.value?.jobTitle || props.conversation?.job_title || props.conversation?.role || 'Team Member');
const resolvedDepartment = computed(() => profileData.value?.department || props.conversation?.department || 'Operations');
const resolvedEmployeeId = computed(() => profileData.value?.employeeId || (props.conversation as any)?.empid || (props.conversation as any)?.employee_id || null);
const resolvedEmail = computed(() => profileData.value?.email || null);
const resolvedPhone = computed(() => profileData.value?.phone || null);
const resolvedManager = computed(() => profileData.value?.reportingManager || null);
const resolvedStatus = computed(() => profileData.value?.employmentStatus || null);
const resolvedAvatar = computed(() => props.conversation?.avatar || null);

const colleagueFirstName = computed(() => {
  const name = props.conversation?.name || '';
  return name.trim().split(' ')[0] || 'Colleague';
});

// Mobapp titles: "Channel Info", "Group Info", "Contact Info"
const headerTitle = computed(() => {
  if (isChannel.value) return 'Channel Info';
  if (isGroup.value) return 'Group Info';
  return 'Contact Info';
});

const headerSubtitle = computed(() => {
  const conv = props.conversation;
  if (!conv) return '';
  if (conv.type === 'announcement') return 'Official Broadcast Channel';
  if (conv.type === 'channel') return 'Team Discussion Channel';
  if (conv.type === 'group') return `${totalMembers.value} members`;
  const job = resolvedJobTitle.value;
  const dept = resolvedDepartment.value;
  return dept ? `${job} • ${dept}` : job;
});

const subViewTitle = computed(() => {
  if (currentView.value === 'pinned_messages') return 'Pinned Messages';
  if (currentView.value === 'members') return 'Channel Members';
  if (currentView.value === 'profile_information') return 'Profile Information';
  return headerTitle.value;
});

const subViewSubtitle = computed(() => {
  if (currentView.value === 'pinned_messages') {
    const len = pinnedMessages.value.length;
    return `${len} pinned message${len === 1 ? '' : 's'}`;
  }
  if (currentView.value === 'members') {
    const len = totalMembers.value;
    return `${len} member${len === 1 ? '' : 's'}`;
  }
  if (currentView.value === 'profile_information') {
    const job = resolvedJobTitle.value;
    const dept = resolvedDepartment.value;
    return dept ? `${job} • ${dept}` : job;
  }
  return '';
});

const heroDescription = computed(() => {
  const conv = props.conversation;
  if (!conv) return '';
  if (conv.description) return conv.description;
  if (conv.type === 'announcement') {
    return 'Official workspace company broadcast & team announcement channel.';
  }
  if (conv.type === 'channel') {
    return `${totalMembers.value} members collaborating in this channel.`;
  }
  if (conv.type === 'group') {
    return `${totalMembers.value} members collaborating in this group.`;
  }
  const job = resolvedJobTitle.value;
  const dept = resolvedDepartment.value ? ` • ${resolvedDepartment.value}` : '';
  return `${job}${dept}`;
});

const threadSubtitle = computed(() => {
  const conv = props.conversation;
  if (!conv) return '';
  if (conv.type === 'channel' || conv.type === 'announcement') return `#${conv.name || 'general'}`;
  return conv.name || 'Direct message';
});

const isMuted = ref(false);
const copiedShare = ref(false);
const copiedLink = ref(false);
const memberSearch = ref('');

const copyText = (text: string, key: string) => {
  try {
    navigator.clipboard.writeText(text);
    copiedKey.value = key;
    setTimeout(() => {
      copiedKey.value = null;
    }, 2000);
  } catch {}
};

const handleShare = () => {
  const name = props.conversation?.name || '';
  const cleanName = (isChannel.value ? '#' : '') + name.replace(/^#+/, '');
  try {
    navigator.clipboard.writeText(cleanName);
    copiedShare.value = true;
    setTimeout(() => {
      copiedShare.value = false;
    }, 2000);
  } catch {}
};

const handleCopyChannelLink = () => {
  const url = `${window.location.origin}/employee/messages?conversation=${props.conversation?.id}`;
  try {
    navigator.clipboard.writeText(url);
    copiedLink.value = true;
    setTimeout(() => {
      copiedLink.value = false;
    }, 2000);
  } catch {}
};

// Modals State
const showMoveSectionModal = ref(false);
const showLeaveConfirmModal = ref(false);
const showArchiveConfirmModal = ref(false);
const showDeleteConfirmModal = ref(false);
const showRemoveMemberModal = ref(false);
const memberToRemove = ref<any | null>(null);
const isRemovingMember = ref(false);

const confirmLeaveChannel = () => {
  if (props.conversation?.id) {
    emit('leave-channel', props.conversation.id);
  }
  showLeaveConfirmModal.value = false;
};

const confirmArchiveChannel = () => {
  if (props.conversation?.id) {
    emit('archive-channel', props.conversation.id);
  }
  showArchiveConfirmModal.value = false;
};

const confirmDeleteChannel = () => {
  if (props.conversation?.id) {
    emit('delete-channel', props.conversation.id);
  }
  showDeleteConfirmModal.value = false;
};

// Remove Member Logic
const openRemoveMemberConfirm = (member: any) => {
  memberToRemove.value = member;
  showRemoveMemberModal.value = true;
};

const confirmRemoveMember = async () => {
  if (!props.conversation?.id || !memberToRemove.value) return;
  isRemovingMember.value = true;
  try {
    await http.delete(`api/employee/messages/conversations/${props.conversation.id}/members/${memberToRemove.value.id}`);
    conversationMembers.value = conversationMembers.value.filter(
      (m: any) => Number(m.id) !== Number(memberToRemove.value.id)
    );
    showRemoveMemberModal.value = false;
    memberToRemove.value = null;
  } catch (err: any) {
    console.error('Failed to remove member:', err);
  } finally {
    isRemovingMember.value = false;
  }
};

// Toggle Admin Role
const handleToggleAdminRole = async (member: any) => {
  if (!props.conversation?.id || updatingRoleId.value !== null) return;
  const newIsAdmin = !Boolean(member.isAdmin || member.isCoAdmin);
  updatingRoleId.value = member.id;
  try {
    await http.post(`api/employee/messages/conversations/${props.conversation.id}/members/${member.id}/role`, {
      is_admin: newIsAdmin,
      role: newIsAdmin ? 'co-admin' : 'member',
    });
    member.isAdmin = newIsAdmin;
    member.isCoAdmin = newIsAdmin;
    member.role = newIsAdmin ? 'Co-Admin' : 'Member';
  } catch (err: any) {
    console.error('Failed to update member role:', err);
  } finally {
    updatingRoleId.value = null;
  }
};

// Manage Channel Modal State & Logic
const showManageModal = ref(false);
const manageName = ref('');
const manageDescription = ref('');
const isSavingManage = ref(false);

const openManageChannel = () => {
  manageName.value = (props.conversation?.name || '').replace(/^#+/, '');
  manageDescription.value = props.conversation?.description || '';
  showManageModal.value = true;
};

const saveManageChannel = async () => {
  if (!props.conversation) return;
  isSavingManage.value = true;
  try {
    emit('manage-channel', {
      ...props.conversation,
      name: manageName.value.trim(),
      description: manageDescription.value.trim(),
    });
    props.conversation.name = manageName.value.trim();
    props.conversation.description = manageDescription.value.trim();
    showManageModal.value = false;
  } catch (err) {
    console.error('saveManageChannel error:', err);
  } finally {
    isSavingManage.value = false;
  }
};

// Add Members Modal State & Logic
const showAddMembersModal = ref(false);
const addMemberSearch = ref('');
const selectedMemberIds = ref<number[]>([]);
const isAddingMembers = ref(false);
const availableAddColleagues = ref<any[]>([]);
const isFetchingColleagues = ref(false);

const openAddMembers = async () => {
  selectedMemberIds.value = [];
  addMemberSearch.value = '';
  showAddMembersModal.value = true;
  if (availableAddColleagues.value.length === 0) {
    isFetchingColleagues.value = true;
    try {
      const res = await http.get('api/employee/messages/recipients', {
        params: { type: 'colleagues' },
      });
      const data = res.data?.data || res.data || [];
      availableAddColleagues.value = Array.isArray(data) ? data : [];
    } catch (e) {
      console.error('Failed to fetch colleagues:', e);
    } finally {
      isFetchingColleagues.value = false;
    }
  }
};

const toggleSelectMember = (id: number) => {
  const idx = selectedMemberIds.value.indexOf(id);
  if (idx > -1) {
    selectedMemberIds.value.splice(idx, 1);
  } else {
    selectedMemberIds.value.push(id);
  }
};

const filteredAddColleagues = computed(() => {
  const currentIds = new Set(membersList.value.map((m: any) => String(m.id)));
  const notYetMembers = availableAddColleagues.value.filter(
    (c: any) => !currentIds.has(String(c.id))
  );
  const q = addMemberSearch.value.trim().toLowerCase();
  if (!q) return notYetMembers;
  return notYetMembers.filter((c: any) => (c.name || '').toLowerCase().includes(q));
});

const confirmAddMembers = async () => {
  if (!props.conversation?.id || selectedMemberIds.value.length === 0) return;
  isAddingMembers.value = true;
  try {
    emit('add-members', {
      conversationId: props.conversation.id,
      memberIds: [...selectedMemberIds.value],
    });
    showAddMembersModal.value = false;
    setTimeout(() => {
      fetchConversationMembers();
    }, 400);
  } catch (err) {
    console.error('confirmAddMembers error:', err);
  } finally {
    isAddingMembers.value = false;
  }
};

const getInitials = (name?: string) => getMessageInitials(name || '?');

const getAvatarBgClass = (id?: number | string) => {
  const color = getMessageAvatarColor(id || 0);
  const map: Record<string, string> = {
    purple: 'bg-purple-600',
    blue: 'bg-blue-600',
    green: 'bg-emerald-600',
    orange: 'bg-amber-600',
    teal: 'bg-teal-600',
    pink: 'bg-pink-600',
    indigo: 'bg-indigo-600',
  };
  return map[color] || 'bg-slate-600';
};

const pinnedMessages = computed(() => {
  return (props.messages || []).filter((m) => Boolean(m.isPinned || m.is_pinned));
});

const handleUnpinMessage = (pin: MessageItem) => {
  emit('pin', Number(pin.id));
};

const membersList = computed(() => {
  if (conversationMembers.value.length > 0) {
    return conversationMembers.value;
  }
  if (Array.isArray(props.conversation?.members) && props.conversation.members.length > 0) {
    return props.conversation.members;
  }
  const map = new Map<string, any>();
  if (props.conversation) {
    map.set(String(props.conversation.id), {
      id: props.conversation.id,
      name: props.conversation.name,
      role: 'Member',
      avatar: props.conversation.avatar,
      department: props.conversation.department,
    });
  }
  (props.messages || []).forEach((m) => {
    if (m.sender && m.senderId) {
      if (!map.has(String(m.senderId))) {
        map.set(String(m.senderId), {
          id: m.senderId,
          name: m.sender,
          role: 'Member',
          avatar: m.senderAvatar,
        });
      }
    }
  });
  return Array.from(map.values());
});

const filteredMembers = computed(() => {
  const q = memberSearch.value.trim().toLowerCase();
  if (!q) return membersList.value;
  return membersList.value.filter((m: any) => (m.name || '').toLowerCase().includes(q));
});
</script>

<style scoped>
.scrollbar {
  scrollbar-width: thin;
  scrollbar-color: rgba(20, 184, 166, 0.2) transparent;
}
.scrollbar::-webkit-scrollbar {
  width: 4px;
}
.scrollbar::-webkit-scrollbar-thumb {
  background: rgba(20, 184, 166, 0.2);
  border-radius: 10px;
}
</style>
