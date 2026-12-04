<template>
  <component :is="shell" :show="show" v-bind="shellProps('max-w-3xl')" @close="handleOuterClose">
    <div v-if="channel" class="flex flex-col" :class="isMobileView ? 'h-full' : 'max-h-[85vh]'">
      <!-- Mobile header: the mobapp's top bar (back, centered title, action pill) -->
      <div
        v-if="isMobileView"
        class="px-4 py-3 flex items-center gap-3 border-b border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
      >
        <button
          type="button"
          aria-label="Close"
          class="w-9 h-9 rounded-full bg-slate-100 dark:bg-white/[0.07] text-slate-700 dark:text-slate-100 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-white/[0.12] transition-colors cursor-pointer shrink-0"
          @click="$emit('close')"
        >
          <ChevronLeft class="w-5 h-5" />
        </button>

        <div class="flex-1 min-w-0 text-center">
          <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">Manage Channel</h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
            {{ isPrivate ? '&#128274; Private Channel' : '&#127758; Public Channel' }}
          </p>
        </div>

        <button
          type="button"
          :disabled="!canSave || isSubmitting"
          class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer disabled:cursor-not-allowed"
          :class="canSave && !isSubmitting
            ? 'bg-teal-500 hover:bg-teal-600 text-white'
            : 'bg-slate-200 dark:bg-white/[0.08] text-slate-400 dark:text-slate-500'"
          @click="handleSave"
        >
          {{ isSubmitting ? 'Saving...' : 'Save' }}
        </button>

        <!-- Channel actions (lead admin): tucked away so the destructive ones are not a row of buttons -->
        <div v-if="isCreator && !isDefaultChannel" class="relative shrink-0" v-click-outside="() => (showActionsMenu = false)">
          <button
            type="button"
            aria-label="Channel actions"
            :aria-expanded="showActionsMenu"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            :class="showActionsMenu ? 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-200' : ''"
            @click="showActionsMenu = !showActionsMenu"
          >
            <MoreHorizontal class="w-4 h-4" />
          </button>

          <Transition
            enter-active-class="transition ease-out duration-150"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition ease-in duration-100"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
          >
            <div
              v-if="showActionsMenu"
              class="absolute right-0 top-full mt-1.5 w-60 origin-top-right rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-lg ring-1 ring-slate-900/5 dark:ring-white/10 overflow-hidden z-10 p-1"
            >
              <button
                type="button"
                :disabled="isArchiving"
                class="w-full flex items-start gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer disabled:opacity-50"
                @click="showActionsMenu = false; showArchiveConfirm = true"
              >
                <ArchiveRestore v-if="isArchived" class="w-4 h-4 text-slate-400 shrink-0 mt-px" />
                <Archive v-else class="w-4 h-4 text-slate-400 shrink-0 mt-px" />
                <span class="min-w-0">
                  <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                    {{ isArchived ? 'Unarchive channel' : 'Archive channel' }}
                  </span>
                  <span class="block text-[11px] text-slate-400 mt-0.5 leading-snug">
                    {{ isArchived ? 'Let members post again' : 'Make it read-only for everyone' }}
                  </span>
                </span>
              </button>

              <button
                type="button"
                :disabled="isDropping"
                class="w-full flex items-start gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer disabled:opacity-50"
                @click="showActionsMenu = false; showDropConfirm = true"
              >
                <Trash2 class="w-4 h-4 text-red-500 shrink-0 mt-px" />
                <span class="min-w-0">
                  <span class="block text-xs font-bold text-red-600 dark:text-red-400">Drop channel</span>
                  <span class="block text-[11px] text-slate-400 mt-0.5 leading-snug">
                    Delete it and every message in it
                  </span>
                </span>
              </button>
            </div>
          </Transition>
        </div>
      </div>

      <!-- Desktop header -->
      <div
        v-else
        class="px-6 pt-6 pb-4 border-b border-slate-100 dark:border-slate-700/80 flex items-start justify-between gap-3 shrink-0"
      >
        <div class="flex items-center gap-3 min-w-0">
          <div
            class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-xs"
            :class="isPrivate
              ? 'bg-indigo-50 dark:bg-indigo-900/40 text-indigo-600 dark:text-indigo-400'
              : 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400'"
          >
            <Lock v-if="isPrivate" class="w-5 h-5" />
            <Sliders v-else class="w-5 h-5" />
          </div>
          <div class="min-w-0">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Manage Channel</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
              #{{ cleanChannelName }}
              <span class="text-slate-300 dark:text-slate-600">·</span>
              {{ isPrivate ? 'Private channel' : 'Public channel' }}
              <template v-if="totalMembers">
                <span class="text-slate-300 dark:text-slate-600">·</span>
                {{ totalMembers }} {{ totalMembers === 1 ? 'member' : 'members' }}
              </template>
            </p>
          </div>
        </div>

        <div class="flex items-center gap-1 shrink-0">
        <!-- Channel actions (lead admin): tucked away so the destructive ones are not a row of buttons -->
        <div v-if="isCreator && !isDefaultChannel" class="relative shrink-0" v-click-outside="() => (showActionsMenu = false)">
          <button
            type="button"
            aria-label="Channel actions"
            :aria-expanded="showActionsMenu"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
            :class="showActionsMenu ? 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-200' : ''"
            @click="showActionsMenu = !showActionsMenu"
          >
            <MoreHorizontal class="w-4 h-4" />
          </button>

          <Transition
            enter-active-class="transition ease-out duration-150"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition ease-in duration-100"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
          >
            <div
              v-if="showActionsMenu"
              class="absolute right-0 top-full mt-1.5 w-60 origin-top-right rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-lg ring-1 ring-slate-900/5 dark:ring-white/10 overflow-hidden z-10 p-1"
            >
              <button
                type="button"
                :disabled="isArchiving"
                class="w-full flex items-start gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-slate-50 dark:hover:bg-slate-700/60 transition-colors cursor-pointer disabled:opacity-50"
                @click="showActionsMenu = false; showArchiveConfirm = true"
              >
                <ArchiveRestore v-if="isArchived" class="w-4 h-4 text-slate-400 shrink-0 mt-px" />
                <Archive v-else class="w-4 h-4 text-slate-400 shrink-0 mt-px" />
                <span class="min-w-0">
                  <span class="block text-xs font-bold text-slate-700 dark:text-slate-200">
                    {{ isArchived ? 'Unarchive channel' : 'Archive channel' }}
                  </span>
                  <span class="block text-[11px] text-slate-400 mt-0.5 leading-snug">
                    {{ isArchived ? 'Let members post again' : 'Make it read-only for everyone' }}
                  </span>
                </span>
              </button>

              <button
                type="button"
                :disabled="isDropping"
                class="w-full flex items-start gap-2.5 px-2.5 py-2 rounded-lg text-left hover:bg-red-50 dark:hover:bg-red-950/30 transition-colors cursor-pointer disabled:opacity-50"
                @click="showActionsMenu = false; showDropConfirm = true"
              >
                <Trash2 class="w-4 h-4 text-red-500 shrink-0 mt-px" />
                <span class="min-w-0">
                  <span class="block text-xs font-bold text-red-600 dark:text-red-400">Drop channel</span>
                  <span class="block text-[11px] text-slate-400 mt-0.5 leading-snug">
                    Delete it and every message in it
                  </span>
                </span>
              </button>
            </div>
          </Transition>
        </div>

          <button
            type="button"
            @click="$emit('close')"
            aria-label="Close"
            class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer"
          >
            <X class="w-4 h-4" />
          </button>
        </div>
      </div>

      <!-- Body (one markup; the mobile sheet just gets tighter spacing) -->
      <div class="flex-1 overflow-y-auto scrollbar space-y-6" :class="isMobileView ? 'px-4 py-4' : 'px-6 py-5'">
        <!-- View-only notice -->
        <div
          v-if="!isUserAdmin"
          class="flex items-start gap-2.5 px-3.5 py-3 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/50"
        >
          <AlertCircle class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0 mt-px" />
          <p class="text-xs text-amber-800 dark:text-amber-300 leading-relaxed">
            <span class="font-bold">View-Only Mode.</span>
            Only channel admins can update the name, photo, or manage members.
          </p>
        </div>

        <!-- Channel identity: photo beside the fields -->
        <div class="flex items-start gap-5">
          <div class="shrink-0 w-24 flex flex-col items-center gap-2">
            <div
              class="w-20 h-20 rounded-2xl flex items-center justify-center text-white shrink-0 overflow-hidden shadow-xs"
              :class="avatarPreview ? 'bg-slate-200 dark:bg-slate-700' : (isPrivate ? 'bg-indigo-500' : 'bg-teal-500')"
            >
              <img v-if="avatarPreview" :src="avatarPreview" alt="Channel photo" class="w-full h-full object-cover" />
              <Lock v-else-if="isPrivate" class="w-8 h-8" />
              <Hash v-else class="w-8 h-8" />
            </div>

            <button
              type="button"
              :disabled="!isUserAdmin"
              class="text-[11px] font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer disabled:opacity-50 disabled:no-underline disabled:cursor-not-allowed"
              @click="pickAvatar"
            >
              {{ avatarPreview ? 'Change photo' : 'Upload photo' }}
            </button>
            <button
              v-if="avatarPreview"
              type="button"
              :disabled="!isUserAdmin"
              class="text-[11px] font-bold text-red-600 dark:text-red-400 hover:underline cursor-pointer disabled:opacity-50 disabled:no-underline disabled:cursor-not-allowed"
              @click="removeAvatar"
            >
              Remove
            </button>
            <input ref="avatarInputRef" type="file" accept="image/*" class="hidden" @change="onAvatarPicked" />
          </div>

          <div class="flex-1 min-w-0 space-y-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Channel Name <span class="text-red-500">*</span>
              </label>
              <div class="relative flex items-center">
                <span class="absolute left-3.5 text-slate-400 font-bold text-xs">#</span>
                <input
                  v-model="channelName"
                  type="text"
                  maxlength="50"
                  placeholder="channel-name"
                  :disabled="!isUserAdmin"
                  class="w-full pl-7 pr-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-all disabled:opacity-60"
                />
              </div>
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1.5">
                Description
                <span class="text-[11px] font-normal lowercase text-slate-400">({{ description.length }}/200)</span>
              </label>
              <textarea
                v-model="description"
                rows="3"
                maxlength="200"
                placeholder="Add a topic or description for this channel..."
                :disabled="!isUserAdmin"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-all resize-none disabled:opacity-60"
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Access: one switch, and the people waiting on it right underneath -->
        <div v-if="!isDefaultChannel && !isPrivate" class="space-y-2">
          <div class="flex items-center gap-4 px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/60">
            <div class="flex-1 min-w-0">
              <p class="text-xs font-bold text-slate-800 dark:text-slate-200">Require admin approval</p>
              <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                {{ requiresApproval
                  ? 'People ask to join and wait for an admin.'
                  : 'Anyone in the workspace can join instantly.' }}
              </p>
            </div>

            <button
              type="button"
              role="switch"
              :aria-checked="requiresApproval"
              :disabled="!isUserAdmin"
              aria-label="Require admin approval to join"
              class="relative inline-flex h-5 w-9 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none disabled:opacity-50 disabled:cursor-not-allowed"
              :class="requiresApproval ? 'bg-teal-500' : 'bg-slate-300 dark:bg-slate-600'"
              @click="isUserAdmin && (requiresApproval = !requiresApproval)"
            >
              <span
                class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                :class="requiresApproval ? 'translate-x-4' : 'translate-x-0'"
              />
            </button>
          </div>

          <!-- Only ever shown when somebody is actually waiting -->
          <div
            v-if="canSeeJoinRequests && (joinRequests.length > 0 || isLoadingRequests || requestsError)"
            class="rounded-xl bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200/70 dark:border-amber-900/40 overflow-hidden"
          >
            <div class="flex items-center gap-2 px-4 pt-3 pb-2">
              <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 dark:text-amber-500">
                Waiting to join
              </span>
              <span
                v-if="joinRequests.length"
                class="px-1.5 py-0.5 rounded-full text-[10px] font-bold text-amber-700 dark:text-amber-400 bg-amber-500/20"
              >
                {{ joinRequests.length }}
              </span>
            </div>

            <p v-if="isLoadingRequests" class="px-4 pb-3 text-[11px] text-slate-500 dark:text-slate-400">
              Loading requests...
            </p>

            <div v-else-if="requestsError" class="px-4 pb-3 flex items-center gap-2">
              <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ requestsError }}</p>
              <button
                type="button"
                class="text-[11px] font-bold text-amber-700 dark:text-amber-400 hover:underline cursor-pointer"
                @click="fetchJoinRequests"
              >
                Try again
              </button>
            </div>

            <div v-else class="max-h-40 overflow-y-auto scrollbar px-2 pb-2 space-y-1">
              <div
                v-for="req in joinRequests"
                :key="req.id"
                class="flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-amber-100/50 dark:hover:bg-amber-900/20 transition-colors"
              >
                <div
                  class="w-7 h-7 rounded-full flex items-center justify-center font-bold text-[10px] text-white shrink-0 overflow-hidden"
                  :class="getAvatarBgClass(req.account_id)"
                >
                  <img v-if="req.avatar" :src="req.avatar" :alt="req.name" class="w-full h-full object-cover" />
                  <span v-else>{{ getInitials(req.name) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ req.name }}</p>
                  <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                    {{ req.position || 'Staff' }} &middot; {{ req.department || 'Operations' }}
                  </p>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                  <button
                    type="button"
                    :disabled="processingRequestId !== null"
                    class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-white/70 dark:hover:bg-slate-800/60 transition-colors cursor-pointer disabled:opacity-50"
                    @click="declineRequest(req)"
                  >
                    Decline
                  </button>
                  <button
                    type="button"
                    :disabled="processingRequestId !== null"
                    class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-white bg-teal-500 hover:bg-teal-600 transition-colors cursor-pointer disabled:opacity-50"
                    @click="approveRequest(req)"
                  >
                    Approve
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>


        <!-- Members -->
        <div>
          <div class="flex items-center justify-between gap-3 mb-1.5">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
              Members
              <span class="text-[11px] font-normal lowercase text-slate-400">({{ totalMembers }})</span>
            </label>
            <button
              v-if="isUserAdmin"
              type="button"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold text-teal-600 dark:text-teal-400 bg-teal-50 dark:bg-teal-950/40 hover:bg-teal-100 dark:hover:bg-teal-900/50 transition-colors cursor-pointer"
              @click="openAddMembers"
            >
              <UserPlus class="w-3.5 h-3.5" />
              Add Members
            </button>
          </div>

          <div class="relative mb-2">
            <Search class="w-3.5 h-3.5 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search members..."
              class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-all"
            />
          </div>

          <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
            <p v-if="isLoadingMembers" class="px-3.5 py-8 text-center text-xs text-slate-400">Loading members...</p>
            <p v-else-if="membersError" class="px-3.5 py-6 text-center text-xs text-red-500">{{ membersError }}</p>
            <p v-else-if="members.length === 0" class="px-3.5 py-8 text-center text-xs text-slate-400">
              No members found.
            </p>

            <div v-else class="max-h-64 overflow-y-auto scrollbar divide-y divide-slate-100 dark:divide-slate-700/80">
              <div
                v-for="member in members"
                :key="member.id"
                class="flex items-center gap-3 px-3.5 py-2.5 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors"
              >
                <div
                  class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-[10px] text-white shrink-0 overflow-hidden"
                  :class="getAvatarBgClass(member.id)"
                >
                  <img v-if="member.avatar" :src="member.avatar" :alt="member.name" class="w-full h-full object-cover" />
                  <span v-else>{{ getInitials(member.name) }}</span>
                </div>

                <div class="flex-1 min-w-0">
                  <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">
                    {{ member.name }}<span v-if="member.isCurrentUser" class="font-normal text-slate-400"> (You)</span>
                  </p>
                  <p class="text-[11px] text-slate-400 truncate">{{ member.jobTitle || 'Staff' }}</p>
                </div>

                <!-- Role: a badge for everyone, a toggle for an admin -->
                <button
                  type="button"
                  :disabled="!canToggleRole(member) || updatingRoleId === member.id"
                  :title="canToggleRole(member)
                    ? (member.isAdmin ? 'Demote to Member' : 'Promote to Co-Admin')
                    : undefined"
                  class="px-2 py-0.5 rounded-md text-[10px] font-bold shrink-0 border transition-colors"
                  :class="[
                    member.isCreator
                      ? 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-900/60'
                      : member.isAdmin
                        ? 'bg-teal-50 dark:bg-teal-950/40 text-teal-700 dark:text-teal-400 border-teal-200 dark:border-teal-900/60'
                        : 'bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-700',
                    canToggleRole(member) ? 'cursor-pointer hover:ring-2 hover:ring-teal-500/30' : 'cursor-default',
                  ]"
                  @click="askToggleRole(member)"
                >
                  {{ updatingRoleId === member.id
                    ? 'Saving...'
                    : (member.isCreator ? 'Lead Admin' : (member.isAdmin ? 'Co-Admin' : 'Member')) }}
                </button>

                <button
                  v-if="canRemoveMember(member)"
                  type="button"
                  :disabled="removingMemberId === member.id"
                  title="Remove from channel"
                  class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors shrink-0 cursor-pointer disabled:opacity-50"
                  @click="askRemoveMember(member)"
                >
                  <UserMinus class="w-3.5 h-3.5" />
                </button>
              </div>
            </div>

            <button
              v-if="hasMore"
              type="button"
              :disabled="isLoadingMoreMembers"
              class="w-full px-3.5 py-2 border-t border-slate-100 dark:border-slate-700/80 text-[11px] font-bold text-teal-600 dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-teal-950/30 transition-colors cursor-pointer disabled:opacity-50"
              @click="loadMore"
            >
              {{ isLoadingMoreMembers ? 'Loading...' : 'Load more members' }}
            </button>
          </div>
          <p v-if="loadMoreError" class="text-[11px] text-red-500 mt-1">{{ loadMoreError }}</p>
        </div>

        <!-- Privacy note -->
        <p class="flex items-start gap-2 text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">
          <Globe v-if="!isPrivate" class="w-3.5 h-3.5 shrink-0 mt-px text-slate-400" />
          <Lock v-else class="w-3.5 h-3.5 shrink-0 mt-px text-slate-400" />
          <span>
            <span class="font-bold text-slate-600 dark:text-slate-300">
              {{ isPrivate ? 'Private channel.' : 'Public channel.' }}
            </span>
            {{ privacyBannerText }}
          </span>
        </p>

      </div>

      <!-- Desktop footer -->
      <div
        v-if="!isMobileView"
        class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-3 shrink-0"
      >
        <div class="flex items-center gap-2 shrink-0">
          <button
            type="button"
            @click="$emit('close')"
            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="!canSave || isSubmitting"
            class="px-4 py-2 text-xs font-bold text-white bg-teal-500 hover:bg-teal-600 active:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer"
            @click="handleSave"
          >
            <Check v-if="!isSubmitting" class="w-3.5 h-3.5" />
            {{ isSubmitting ? 'Saving...' : 'Save Changes' }}
          </button>
        </div>
      </div>
    </div>
  </component>

  <!-- Add Members -->
  <component :is="shell" :show="showAddMembers" v-bind="shellProps('max-w-lg')" @close="closeAddMembers">
    <div class="flex flex-col" :class="isMobileView ? 'h-full p-4' : 'p-6'">
      <!-- Mobile header: the mobapp's back + centered title + Done pill -->
      <div
        v-if="isMobileView"
        class="-mx-4 -mt-4 mb-4 px-4 py-3 flex items-center gap-3 border-b border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-800 shrink-0"
      >
        <button
          type="button"
          aria-label="Back to channel settings"
          class="w-9 h-9 rounded-full bg-slate-100 dark:bg-white/[0.07] text-slate-700 dark:text-slate-100 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-white/[0.12] transition-colors cursor-pointer shrink-0"
          @click="closeAddMembers"
        >
          <ChevronLeft class="w-5 h-5" />
        </button>
        <div class="flex-1 min-w-0 text-center">
          <h3 class="text-sm font-bold text-slate-900 dark:text-white truncate">Add Members</h3>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
            Select colleagues for #{{ cleanChannelName }}
          </p>
        </div>
        <button
          type="button"
          :disabled="!canAddMembers || isSavingMembers"
          class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors shrink-0 cursor-pointer disabled:cursor-not-allowed"
          :class="canAddMembers && !isSavingMembers
            ? 'bg-teal-500 hover:bg-teal-600 text-white'
            : 'bg-slate-200 dark:bg-white/[0.08] text-slate-400 dark:text-slate-500'"
          @click="handleSaveAddMembers"
        >
          {{ isSavingMembers ? 'Adding...' : `Done${canAddMembers ? ` (${selectedToAdd.length})` : ''}` }}
        </button>
      </div>

      <!-- Desktop header -->
      <div v-else class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-700/80">
        <div class="flex items-center gap-3 min-w-0">
          <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 shadow-xs">
            <UserPlus class="w-5 h-5" />
          </div>
          <div class="min-w-0">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">Add Members</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
              Select colleagues for #{{ cleanChannelName }}
            </p>
          </div>
        </div>
        <button
          type="button"
          @click="closeAddMembers"
          aria-label="Close"
          class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-colors cursor-pointer shrink-0"
        >
          <X class="w-4 h-4" />
        </button>
      </div>

      <div class="space-y-3 min-h-0 flex-1 overflow-y-auto scrollbar" :class="isMobileView ? '' : 'mt-4'">
        <div class="relative">
          <Search class="w-3.5 h-3.5 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" />
          <input
            v-model="colleagueSearch"
            type="text"
            placeholder="Search colleagues..."
            class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 focus:border-teal-500 transition-all"
          />
        </div>

        <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
          <p v-if="isLoadingColleagues" class="px-3.5 py-10 text-center text-xs text-slate-400">
            Loading colleagues...
          </p>

          <div v-else-if="colleaguesError" class="px-3.5 py-8 text-center">
            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Could not load colleagues</p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ colleaguesError }}</p>
            <button
              type="button"
              class="mt-2 text-[11px] font-bold text-teal-600 dark:text-teal-400 hover:underline cursor-pointer"
              @click="loadAddableColleagues"
            >
              Try again
            </button>
          </div>

          <div v-else-if="filteredColleagues.length === 0" class="px-3.5 py-10 text-center">
            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">No colleagues to add</p>
            <p class="text-[11px] text-slate-400 mt-0.5">
              {{ colleagueSearch.trim() ? 'No one matches that search.' : 'Everyone is already a member of this channel.' }}
            </p>
          </div>

          <div v-else class="overflow-y-auto scrollbar divide-y divide-slate-100 dark:divide-slate-700/80" :class="isMobileView ? 'max-h-full' : 'max-h-72'">
            <button
              v-for="colleague in filteredColleagues"
              :key="colleague.id"
              type="button"
              class="w-full flex items-center justify-between gap-3 px-3.5 py-2.5 text-left hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer"
              @click="toggleSelectToAdd(Number(colleague.id))"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <div
                  class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-[10px] text-white shrink-0 overflow-hidden"
                  :class="getAvatarBgClass(colleague.id)"
                >
                  <img v-if="colleague.avatar" :src="colleague.avatar" :alt="colleague.name" class="w-full h-full object-cover" />
                  <span v-else>{{ getInitials(colleague.name) }}</span>
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ colleague.name }}</p>
                  <p class="text-[11px] text-slate-400 truncate">
                    {{ colleague.department || colleague.role || colleague.job_title || 'Colleague' }}
                  </p>
                </div>
              </div>
              <div
                class="w-5 h-5 rounded-md border flex items-center justify-center transition-colors shrink-0"
                :class="selectedToAdd.includes(Number(colleague.id))
                  ? 'bg-teal-500 border-teal-500 text-white'
                  : 'border-slate-300 dark:border-slate-600'"
              >
                <Check v-if="selectedToAdd.includes(Number(colleague.id))" class="w-3.5 h-3.5 stroke-[3]" />
              </div>
            </button>
          </div>
        </div>
      </div>

      <div
        v-if="!isMobileView"
        class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between shrink-0"
      >
        <span class="text-xs text-slate-500 dark:text-slate-400">{{ selectedToAdd.length }} selected</span>
        <div class="flex items-center gap-2">
          <button
            type="button"
            @click="closeAddMembers"
            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
          >
            Cancel
          </button>
          <button
            type="button"
            :disabled="!canAddMembers || isSavingMembers"
            class="px-4 py-2 text-xs font-bold text-white bg-teal-500 hover:bg-teal-600 active:bg-teal-700 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-xs transition-all cursor-pointer"
            @click="handleSaveAddMembers"
          >
            {{ isSavingMembers ? 'Adding...' : `Add Members${canAddMembers ? ` (${selectedToAdd.length})` : ''}` }}
          </button>
        </div>
      </div>
    </div>
  </component>

  <!-- Archive / unarchive confirmation -->
  <Modal :show="showArchiveConfirm" dialog-class="max-w-md" @close="showArchiveConfirm = false">
    <div class="p-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0 shadow-xs">
          <ArchiveRestore v-if="isArchived" class="w-5 h-5" />
          <Archive v-else class="w-5 h-5" />
        </div>
        <div class="min-w-0">
          <h3 class="text-base font-bold text-slate-900 dark:text-white">
            {{ isArchived ? 'Unarchive Channel' : 'Archive Channel' }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">#{{ cleanChannelName }}</p>
        </div>
      </div>

      <p class="mt-4 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
        {{ isArchived
          ? 'Members will be able to send messages in this channel again.'
          : 'Members will no longer be able to send messages here until it is unarchived.' }}
      </p>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="showArchiveConfirm = false"
          class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="isArchiving"
          class="px-4 py-2 text-xs font-bold text-white bg-amber-500 hover:bg-amber-600 disabled:opacity-50 rounded-xl shadow-xs transition-all cursor-pointer"
          @click="confirmArchive"
        >
          {{ isArchiving ? 'Working...' : (isArchived ? 'Unarchive' : 'Archive') }}
        </button>
      </div>
    </div>
  </Modal>

  <!-- Drop channel confirmation -->
  <Modal :show="showDropConfirm" dialog-class="max-w-md" @close="showDropConfirm = false">
    <div class="p-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-900/40 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0 shadow-xs">
          <Trash2 class="w-5 h-5" />
        </div>
        <div class="min-w-0">
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Drop Channel</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">#{{ cleanChannelName }}</p>
        </div>
      </div>

      <div class="mt-4 px-3.5 py-3 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50">
        <p class="text-xs font-bold text-red-700 dark:text-red-300">Permanent and irreversible</p>
        <p class="text-[11px] text-red-600 dark:text-red-400 mt-1 leading-relaxed">
          The channel, its messages, and its memberships are removed for every workspace member.
        </p>
      </div>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="showDropConfirm = false"
          class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="isDropping"
          class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 disabled:opacity-50 rounded-xl shadow-xs transition-all cursor-pointer"
          @click="confirmDrop"
        >
          {{ isDropping ? 'Dropping...' : 'Drop Channel' }}
        </button>
      </div>
    </div>
  </Modal>

  <!-- Remove member confirmation -->
  <Modal :show="Boolean(memberToRemove)" dialog-class="max-w-md" @close="memberToRemove = null">
    <div v-if="memberToRemove" class="p-6">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-red-50 dark:bg-red-900/40 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0 shadow-xs">
          <UserMinus class="w-5 h-5" />
        </div>
        <div class="min-w-0">
          <h3 class="text-base font-bold text-slate-900 dark:text-white">Remove Member</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ memberToRemove.name }}</p>
        </div>
      </div>

      <p class="mt-4 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
        <span class="font-bold text-slate-800 dark:text-white">{{ memberToRemove.name }}</span>
        loses access to #{{ cleanChannelName }} and its history.
      </p>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="memberToRemove = null"
          class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="removingMemberId !== null"
          class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 disabled:opacity-50 rounded-xl shadow-xs transition-all cursor-pointer"
          @click="confirmRemoveMember"
        >
          {{ removingMemberId !== null ? 'Removing...' : 'Remove Member' }}
        </button>
      </div>
    </div>
  </Modal>

  <!-- Promote / demote confirmation -->
  <Modal :show="Boolean(memberToToggleRole)" dialog-class="max-w-md" @close="memberToToggleRole = null">
    <div v-if="memberToToggleRole" class="p-6">
      <div class="flex items-center gap-3">
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-xs"
          :class="memberToToggleRole.isAdmin
            ? 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'
            : 'bg-teal-50 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400'"
        >
          <Shield class="w-5 h-5" />
        </div>
        <div class="min-w-0">
          <h3 class="text-base font-bold text-slate-900 dark:text-white">
            {{ memberToToggleRole.isAdmin ? 'Demote to Member' : 'Promote to Co-Admin' }}
          </h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">{{ memberToToggleRole.name }}</p>
        </div>
      </div>

      <p class="mt-4 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
        {{ memberToToggleRole.isAdmin
          ? `${memberToToggleRole.name} goes back to being a regular member.`
          : `${memberToToggleRole.name} will be able to manage this channel's members and settings.` }}
      </p>

      <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-end gap-2">
        <button
          type="button"
          @click="memberToToggleRole = null"
          class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/60 rounded-xl transition-colors cursor-pointer"
        >
          Cancel
        </button>
        <button
          type="button"
          :disabled="updatingRoleId !== null"
          class="px-4 py-2 text-xs font-bold text-white disabled:opacity-50 rounded-xl shadow-xs transition-all cursor-pointer"
          :class="memberToToggleRole.isAdmin ? 'bg-red-600 hover:bg-red-700' : 'bg-teal-500 hover:bg-teal-600'"
          @click="confirmToggleRole"
        >
          {{ memberToToggleRole.isAdmin ? 'Demote' : 'Promote' }}
        </button>
      </div>
    </div>
  </Modal>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import {
  AlertCircle,
  Archive,
  ArchiveRestore,
  Check,
  ChevronLeft,
  Globe,
  Hash,
  Lock,
  MoreHorizontal,
  Search,
  Shield,
  Sliders,
  Trash2,
  UserMinus,
  UserPlus,
  X,
} from 'lucide-vue-next';
import { useToast } from 'vue-toastification';
import Modal from '@/src/components/Modal.vue';
import Drawer from '@/src/components/Drawer.vue';
import { useMessagesApi } from '../api/messages.api';
import { useChannelMembers, type ChannelMember } from '../composables/useChannelMembers';
import { getChannelPermissions } from '../utils/channelPermissions';
import { getMessageInitials, getMessageAvatarColor } from '../utils/messages.utils';
import type { MessageConversation } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    show: boolean;
    channel: (MessageConversation & Record<string, any>) | null;
    currentUserId?: number | string | null;
    /** Open straight on the Add Members step (the Channel Info members page uses this). */
    initialView?: 'settings' | 'add_members';
  }>(),
  { currentUserId: null, initialView: 'settings' }
);

const emit = defineEmits<{
  (e: 'close'): void;
  /** The channel as the server returned it, so the caller can refresh its own lists. */
  (e: 'updated', channel: MessageConversation & Record<string, any>): void;
  (e: 'archived', channelId: number | string, isArchived: boolean): void;
  (e: 'dropped', channelId: number | string): void;
  (e: 'members-changed'): void;
}>();

const api = useMessagesApi();
const toast = useToast();

const channelName = ref('');
const description = ref('');
/** The stored avatar URL, or the object URL of a photo picked but not yet uploaded. */
const avatarPreview = ref<string | null>(null);
const pickedAvatarFile = ref<File | null>(null);
const avatarInputRef = ref<HTMLInputElement | null>(null);
const isSubmitting = ref(false);
const isArchived = ref(false);
const isArchiving = ref(false);
const isDropping = ref(false);

const requiresApproval = ref(false);
const joinRequests = ref<any[]>([]);
const isLoadingRequests = ref(false);
const requestsError = ref<string | null>(null);
const processingRequestId = ref<number | null>(null);

const showAddMembers = ref(false);
const availableColleagues = ref<any[]>([]);
const selectedToAdd = ref<number[]>([]);
const colleagueSearch = ref('');
const isLoadingColleagues = ref(false);
const colleaguesError = ref<string | null>(null);
const isSavingMembers = ref(false);

const showActionsMenu = ref(false);
const showArchiveConfirm = ref(false);
const showDropConfirm = ref(false);
const memberToRemove = ref<ChannelMember | null>(null);
const memberToToggleRole = ref<ChannelMember | null>(null);

// Below md the whole thing becomes a full-height drawer with the mobapp's layout;
// from md up it is an ordinary web modal. The body markup is the same either way.
const viewportWidth = ref(typeof window !== 'undefined' ? window.innerWidth : 1280);
const onViewportResize = () => {
  viewportWidth.value = window.innerWidth;
};
onMounted(() => window.addEventListener('resize', onViewportResize));
onUnmounted(() => window.removeEventListener('resize', onViewportResize));

const isMobileView = computed(() => viewportWidth.value < 768);
const shell = computed(() => (isMobileView.value ? Drawer : Modal));

// Each shell takes its own sizing prop, so only the one it understands is bound.
const shellProps = (modalWidth: string) =>
  isMobileView.value ? { maxWidth: 'max-w-full' } : { dialogClass: modalWidth };

const permissions = computed(() => getChannelPermissions(props.channel, props.currentUserId));
const isDefaultChannel = computed(() => permissions.value.isDefaultChannel);
const isCreator = computed(() => permissions.value.isCreator);
const isPrivate = computed(() => Boolean(props.channel?.isPrivate || props.channel?.is_private));
const cleanChannelName = computed(() => (props.channel?.name || '').replace(/^#+/, ''));

const channelIdRef = computed(() => props.channel?.id ?? null);
const membersEnabled = computed(() => props.show && Boolean(props.channel));

const {
  members,
  totalMembers,
  hasMore,
  isLoading: isLoadingMembers,
  isLoadingMore: isLoadingMoreMembers,
  error: membersError,
  loadMoreError,
  isCurrentUserAdmin,
  searchQuery,
  removingMemberId,
  updatingRoleId,
  refresh: refreshMembers,
  loadMore,
  fetchAllMemberIds,
  addMembers,
  removeMember,
  setMemberAdmin,
} = useChannelMembers(channelIdRef, membersEnabled);

// Admin = creator or co-admin per the channel payload, or the admin flag the members endpoint returns
// (the conversation payload does not always carry adminIds).
const isUserAdmin = computed(() => !isDefaultChannel.value && (permissions.value.isAdmin || isCurrentUserAdmin.value));

const canSave = computed(() => channelName.value.trim().length > 0 && isUserAdmin.value);
const canAddMembers = computed(() => selectedToAdd.value.length > 0);
const canSeeJoinRequests = computed(() => isUserAdmin.value && !isDefaultChannel.value && !isPrivate.value);

const privacyBannerText = computed(() => {
  if (isDefaultChannel.value || props.channel?.is_system) {
    return 'Everyone with an active HRMS account has access to this channel. Membership is automatic.';
  }
  if (isPrivate.value) {
    return 'This channel is invite-only and cannot be searched by non-members. Only admins can add or remove members.';
  }
  return 'Anyone in the workspace can find and join this channel.';
});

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

const errorText = (err: any, fallback: string) => err?.response?.data?.message || err?.message || fallback;

// Reset the form every time the modal opens or the channel changes (mobapp's open effect).
// Not immediate: it runs during setup, before the handlers below are initialised.
watch(
  () => [props.show, props.channel?.id],
  () => {
    if (!props.show || !props.channel) return;
    channelName.value = cleanChannelName.value;
    description.value = props.channel.description || '';
    avatarPreview.value = props.channel.avatar || null;
    pickedAvatarFile.value = null;
    isArchived.value = Boolean(props.channel.is_archived || props.channel.isArchived);
    requiresApproval.value = Boolean(props.channel.requires_approval || props.channel.requiresApproval);
    showAddMembers.value = false;
    showActionsMenu.value = false;
    selectedToAdd.value = [];
    colleagueSearch.value = '';
    availableColleagues.value = [];
    fetchJoinRequests();
    if (props.initialView === 'add_members') openAddMembers();
  }
);

const fetchJoinRequests = async () => {
  if (!props.channel || !canSeeJoinRequests.value) {
    joinRequests.value = [];
    return;
  }
  isLoadingRequests.value = true;
  requestsError.value = null;
  try {
    joinRequests.value = await api.getChannelJoinRequests(props.channel.id);
  } catch (err: any) {
    console.error('Failed to load channel join requests:', err);
    requestsError.value = errorText(err, 'Could not load join requests.');
  } finally {
    isLoadingRequests.value = false;
  }
};

// The admin flag can only be read once the members endpoint has answered, so the requests
// are fetched again when it does.
watch(isCurrentUserAdmin, (isAdmin) => {
  if (isAdmin && props.show && joinRequests.value.length === 0) fetchJoinRequests();
});

const approveRequest = async (req: any) => {
  if (!props.channel || processingRequestId.value !== null) return;
  processingRequestId.value = req.id;
  try {
    await api.approveChannelJoinRequest(props.channel.id, req.id);
    joinRequests.value = joinRequests.value.filter((r) => r.id !== req.id);
    refreshMembers();
    emit('members-changed');
    toast.success(`${req.name} joined the channel`);
  } catch (err: any) {
    toast.error(errorText(err, 'Unable to approve request'));
  } finally {
    processingRequestId.value = null;
  }
};

const declineRequest = async (req: any) => {
  if (!props.channel || processingRequestId.value !== null) return;
  processingRequestId.value = req.id;
  try {
    await api.declineChannelJoinRequest(props.channel.id, req.id);
    joinRequests.value = joinRequests.value.filter((r) => r.id !== req.id);
  } catch (err: any) {
    toast.error(errorText(err, 'Unable to decline request'));
  } finally {
    processingRequestId.value = null;
  }
};

const pickAvatar = () => {
  if (!isUserAdmin.value) {
    toast.error('Only channel admins can update the channel profile picture.');
    return;
  }
  avatarInputRef.value?.click();
};

const onAvatarPicked = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];
  if (!file) return;
  if (avatarPreview.value?.startsWith('blob:')) URL.revokeObjectURL(avatarPreview.value);
  pickedAvatarFile.value = file;
  avatarPreview.value = URL.createObjectURL(file);
  input.value = '';
};

const removeAvatar = () => {
  if (!isUserAdmin.value) {
    toast.error('Only channel admins can remove the channel profile picture.');
    return;
  }
  if (avatarPreview.value?.startsWith('blob:')) URL.revokeObjectURL(avatarPreview.value);
  avatarPreview.value = null;
  pickedAvatarFile.value = null;
};

const handleSave = async () => {
  const channel = props.channel;
  if (!channel || !isUserAdmin.value) {
    toast.error('Only channel admins can save changes to channel settings.');
    return;
  }
  const trimmed = channelName.value.trim();
  if (!trimmed || isSubmitting.value) return;

  isSubmitting.value = true;
  try {
    // 1. A newly picked photo is uploaded first; the returned URL is what gets saved.
    let avatarChange: { avatar: string | null } | null = null;
    if (pickedAvatarFile.value) {
      let uploadedUrl: string | undefined;
      try {
        const uploaded = await api.uploadAttachment(pickedAvatarFile.value, 'image');
        uploadedUrl = uploaded?.url;
      } catch (err: any) {
        toast.error(errorText(err, 'Could not upload photo. Please try again.'));
        return;
      }
      if (!uploadedUrl) {
        toast.error('The server did not return the uploaded photo. Please try again.');
        return;
      }
      avatarChange = { avatar: uploadedUrl };
    } else if (avatarPreview.value === null && channel.avatar) {
      avatarChange = { avatar: null };
    }

    // 2. Save the channel.
    let updated: any;
    try {
      const res = await api.updateConversation(channel.id, {
        name: trimmed,
        description: description.value.trim(),
        requires_approval: requiresApproval.value,
        ...(avatarChange ?? {}),
      });
      updated = res?.data || res || {};
    } catch (err: any) {
      toast.error(errorText(err, 'Could not save changes. Please try again.'));
      return;
    }

    const merged = {
      ...channel,
      ...updated,
      id: channel.id,
      name: trimmed,
      description: description.value.trim(),
      avatar: avatarChange ? avatarChange.avatar : (channel.avatar ?? null),
      isPrivate: isPrivate.value,
      is_private: isPrivate.value,
      requiresApproval: requiresApproval.value,
      requires_approval: requiresApproval.value,
    };

    pickedAvatarFile.value = null;
    emit('updated', merged);
    toast.success('Channel updated');
    emit('close');
  } finally {
    isSubmitting.value = false;
  }
};

/** Everyone who can still be added: all colleagues minus every current member, not just the visible page. */
const loadAddableColleagues = async () => {
  if (!props.channel) return;
  isLoadingColleagues.value = true;
  colleaguesError.value = null;
  try {
    const [recipientsRes, memberIds] = await Promise.all([api.getRecipients(), fetchAllMemberIds()]);
    const all = recipientsRes?.data || recipientsRes || [];
    const currentMemberIds = new Set(memberIds.map(Number));
    availableColleagues.value = (Array.isArray(all) ? all : []).filter(
      (r: any) => !r.isChannel && !r.is_channel && !r.isAnnouncement && !currentMemberIds.has(Number(r.id))
    );
  } catch (err: any) {
    console.error('Failed to load colleagues for channel:', err);
    availableColleagues.value = [];
    colleaguesError.value = errorText(err, 'Could not load colleagues.');
  } finally {
    isLoadingColleagues.value = false;
  }
};

const filteredColleagues = computed(() => {
  const q = colleagueSearch.value.trim().toLowerCase();
  if (!q) return availableColleagues.value;
  return availableColleagues.value.filter(
    (c: any) =>
      (c.name || '').toLowerCase().includes(q) ||
      (c.department || '').toLowerCase().includes(q) ||
      (c.role || '').toLowerCase().includes(q)
  );
});

const openAddMembers = async () => {
  if (!props.channel || !isUserAdmin.value) {
    toast.error('Only channel admins can add members to this channel.');
    return;
  }
  showAddMembers.value = true;
  selectedToAdd.value = [];
  colleagueSearch.value = '';
  await loadAddableColleagues();
};

const toggleSelectToAdd = (id: number) => {
  const idx = selectedToAdd.value.indexOf(id);
  if (idx > -1) selectedToAdd.value.splice(idx, 1);
  else selectedToAdd.value.push(id);
};

const handleSaveAddMembers = async () => {
  if (!props.channel || selectedToAdd.value.length === 0 || isSavingMembers.value) return;
  isSavingMembers.value = true;
  try {
    await addMembers([...selectedToAdd.value]);
    showAddMembers.value = false;
    selectedToAdd.value = [];
    emit('members-changed');
    toast.success('Members added');
  } catch (err: any) {
    toast.error(errorText(err, 'Could not add members to channel.'));
  } finally {
    isSavingMembers.value = false;
  }
};

const canRemoveMember = (member: ChannelMember) =>
  isUserAdmin.value && !member.isCurrentUser && !member.isCreator;

const canToggleRole = (member: ChannelMember) =>
  isUserAdmin.value && !member.isCurrentUser && !member.isCreator && member.role !== 'Lead Admin';

const askRemoveMember = (member: ChannelMember) => {
  if (!canRemoveMember(member)) return;
  memberToRemove.value = member;
};

const confirmRemoveMember = async () => {
  const member = memberToRemove.value;
  if (!member) return;
  try {
    await removeMember(Number(member.id));
    memberToRemove.value = null;
    emit('members-changed');
    toast.success(`${member.name} was removed`);
  } catch (err: any) {
    toast.error(errorText(err, 'Could not remove member from the channel.'));
  }
};

const askToggleRole = (member: ChannelMember) => {
  if (!canToggleRole(member)) return;
  memberToToggleRole.value = member;
};

const confirmToggleRole = async () => {
  const member = memberToToggleRole.value;
  if (!member) return;
  const willBeAdmin = !member.isAdmin;
  try {
    await setMemberAdmin(Number(member.id), willBeAdmin);
    memberToToggleRole.value = null;
    emit('members-changed');
    toast.success(willBeAdmin ? `${member.name} is now a Co-Admin` : `${member.name} is now a Member`);
  } catch (err: any) {
    toast.error(errorText(err, 'Could not update member role.'));
  }
};

const confirmArchive = async () => {
  const channel = props.channel;
  if (!channel || isArchiving.value) return;
  isArchiving.value = true;
  try {
    const res = await api.archiveConversation(channel.id);
    const updatedArchived = Boolean(res?.is_archived ?? res?.data?.is_archived);
    isArchived.value = updatedArchived;
    showArchiveConfirm.value = false;
    emit('archived', channel.id, updatedArchived);
    toast.success(res?.message || `Channel #${cleanChannelName.value} has been ${updatedArchived ? 'archived' : 'unarchived'}.`);
  } catch (err: any) {
    toast.error(errorText(err, 'Could not update archive status.'));
  } finally {
    isArchiving.value = false;
  }
};

const confirmDrop = async () => {
  const channel = props.channel;
  if (!channel || isDropping.value) return;
  isDropping.value = true;
  try {
    await api.dropConversation(channel.id);
    showDropConfirm.value = false;
    emit('dropped', channel.id);
    emit('close');
    toast.success(`Channel #${cleanChannelName.value} has been dropped.`);
  } catch (err: any) {
    toast.error(errorText(err, 'Could not drop channel.'));
  } finally {
    isDropping.value = false;
  }
};

const closeAddMembers = () => {
  showAddMembers.value = false;
  selectedToAdd.value = [];
  colleagueSearch.value = '';
};

// A dialog on top of this one swallows the Escape / backdrop close, so dismissing a
// confirmation does not also close the settings behind it.
const hasDialogOnTop = computed(
  () =>
    showAddMembers.value ||
    showArchiveConfirm.value ||
    showDropConfirm.value ||
    Boolean(memberToRemove.value) ||
    Boolean(memberToToggleRole.value)
);

const handleOuterClose = () => {
  if (hasDialogOnTop.value) return;
  emit('close');
};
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
