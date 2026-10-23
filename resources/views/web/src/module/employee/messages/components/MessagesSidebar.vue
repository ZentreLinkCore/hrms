<template>
  <div class="bg-white dark:bg-slate-800 flex flex-col h-full overflow-hidden select-none">
    <!-- Top Header: "Chats" + Action Icons -->
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/80 shrink-0">
      <div class="flex items-center gap-2">
        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">
          Chats
        </h2>
        <span
          v-if="totalUnreadCount > 0"
          class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-500 text-white shadow-xs"
        >
          {{ totalUnreadCount }} new
        </span>
      </div>

      <div class="flex items-center gap-1.5">
        <!-- Below lg the app navbar is hidden (Messages runs full-screen), so its two
             workspace controls live here instead. -->
        <div class="lg:hidden flex items-center gap-1.5">
          <PortalAccessSwitcher tone="surface" :portalList="portalList" />

          <!-- Opens the same search as the navbar carries on desktop -->
          <button
            type="button"
            title="Search messages"
            aria-label="Search messages"
            class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-teal-600 dark:hover:text-teal-400 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
            @click="showMobileSearch = true"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </button>

          <button
            type="button"
            :title="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-teal-600 dark:hover:text-teal-400 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
            @click="toggleDarkMode"
          >
            <svg v-if="isDark" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          <span class="w-px h-5 bg-slate-200 dark:bg-slate-700"></span>
        </div>

        <!-- Notifications button -->
        <div class="relative" ref="notificationDropdownRef">
          <button
            type="button"
            @click="showNotificationsPopover = !showNotificationsPopover"
            title="Notifications"
            class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-teal-600 dark:hover:text-teal-400 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer relative"
          >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span
              v-if="hasNotificationsUnread"
              class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-teal-500 ring-2 ring-white dark:ring-slate-800"
            />
          </button>

          <!-- Notifications Dropdown Popover -->
          <Transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-[-5px]"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-[-5px]"
          >
            <div
              v-if="showNotificationsPopover"
              class="absolute left-0 mt-2 w-72 sm:w-80 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-slate-200 dark:border-slate-700 overflow-hidden z-50"
            >
              <div class="px-3.5 py-2.5 border-b border-slate-100 dark:border-slate-700 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                <span class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider">
                  Notifications & Announcements
                </span>
                <span v-if="announcementsList.length > 0" class="text-[10px] font-semibold text-teal-600 dark:text-teal-400">
                  {{ announcementsList.length }} active
                </span>
              </div>
              <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-700/60">
                <div
                  v-for="item in announcementsList"
                  :key="item.id"
                  @click="emit('select', item); showNotificationsPopover = false;"
                  class="p-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors cursor-pointer flex items-start gap-2.5"
                >
                  <div class="w-7 h-7 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 flex items-center justify-center shrink-0 text-xs">
                    📢
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">
                      {{ item.name }}
                    </p>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-2 mt-0.5">
                      {{ item.lastMessage || 'No recent announcements' }}
                    </p>
                  </div>
                </div>
                <div v-if="announcementsList.length === 0" class="p-6 text-center text-xs text-slate-400">
                  No new notifications or announcements
                </div>
              </div>
            </div>
          </Transition>
        </div>

        <!-- New chat compose button -->
        <button
          type="button"
          @click="$emit('new-conversation')"
          title="New Message"
          class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 bg-slate-100 dark:bg-slate-700/60 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Search input (desktop; on mobile the header's search button opens the full search sheet) -->
    <div class="hidden lg:block px-3.5 pt-3 pb-2 shrink-0">
      <div class="relative">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
        </span>
        <input
          :value="searchQuery"
          type="text"
          placeholder="Search conversations..."
          class="w-full pl-9 pr-4 py-2 bg-slate-100 dark:bg-slate-700/60 rounded-xl text-[13px] text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-teal-500/40 border border-transparent transition-all"
          @input="$emit('update:searchQuery', ($event.target as HTMLInputElement).value)"
        />
      </div>
    </div>

    <!-- Filter Pills (All, Unread, Channels, Direct Messages) -->
    <div class="px-3.5 pt-3 lg:pt-0 pb-2.5 flex items-center gap-1.5 overflow-x-auto no-scrollbar shrink-0 border-b border-slate-100 dark:border-slate-700/60">
      <button
        v-for="pill in filterPills"
        :key="pill.id"
        type="button"
        @click="activeFilter = pill.id"
        class="px-3 py-1 text-xs font-semibold rounded-full transition-all shrink-0 cursor-pointer"
        :class="activeFilter === pill.id
          ? 'bg-teal-500 text-white font-bold shadow-xs'
          : 'bg-slate-100 dark:bg-slate-700/60 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
      >
        {{ pill.label }}
        <span
          v-if="pill.badge && pill.badge > 0"
          class="ml-1 px-1.5 py-0.5 rounded-full text-[9px] font-bold"
          :class="activeFilter === pill.id ? 'bg-white/20 text-white' : 'bg-red-500 text-white'"
        >
          {{ pill.badge }}
        </span>
      </button>
    </div>

    <!-- Scrollable Conversations List with Mobapp-Style Group Sections -->
    <div class="flex-1 overflow-y-auto px-2 py-2 space-y-4 scrollbar">
      <!-- Empty State -->
      <div v-if="filteredTotalCount === 0" class="py-12 text-center text-slate-400 dark:text-slate-500">
        <svg class="w-8 h-8 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
        </svg>
        <p class="text-xs">No conversations found</p>
      </div>

      <!-- 1. PINNED SECTION -->
      <div v-if="pinnedList.length > 0 && (activeFilter === 'all' || activeFilter === 'unread')" class="space-y-1">
        <div class="flex items-center justify-between px-2 py-1 select-none">
          <div class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400">
            <svg class="w-3.5 h-3.5 fill-teal-500 text-teal-500" viewBox="0 0 24 24">
              <path d="M16 12V4h1V2H7v2h1v8l-2 2v2h5.2v6h1.6v-6H18v-2l-2-2z"/>
            </svg>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Pinned
            </span>
          </div>
          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
            {{ pinnedList.length }}
          </span>
        </div>

        <div v-for="conv in pinnedList" :key="`pinned-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="isDraggableChannel(conv)"
            :is-being-dragged="draggedChannel?.id === conv.id"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>

      <!-- 2. FAVORITES SECTION -->
      <div v-if="favoritesList.length > 0 && (activeFilter === 'all' || activeFilter === 'unread')" class="space-y-1">
        <div class="flex items-center justify-between px-2 py-1 select-none">
          <div class="flex items-center gap-1.5 text-amber-500">
            <svg class="w-3.5 h-3.5 fill-amber-400 text-amber-400" viewBox="0 0 24 24">
              <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
            </svg>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Favorites
            </span>
          </div>
          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
            {{ favoritesList.length }}
          </span>
        </div>

        <div v-for="conv in favoritesList" :key="`fav-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="isDraggableChannel(conv)"
            :is-being-dragged="draggedChannel?.id === conv.id"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>

      <!-- 2.5. CUSTOM USER SECTIONS -->
      <template v-if="activeFilter === 'all' || activeFilter === 'channels' || activeFilter === 'unread'">
        <div
          v-for="sec in customSectionsWithItems"
          :key="`custom-sec-${sec.id}`"
          class="space-y-1 p-1 rounded-2xl transition-colors"
          :class="[
            activeDropTargetId === sec.id
              ? 'bg-teal-500/10 dark:bg-teal-900/30 border-2 border-dashed border-teal-500 ring-2 ring-teal-400/20 shadow-xs'
              : isDraggingChannel && canDropOnSection(sec.id)
              ? 'border-2 border-dashed border-teal-300/70 dark:border-teal-700/70'
              : 'border-2 border-transparent'
          ]"
          @dragover.prevent="handleDragOver($event, sec.id)"
          @dragenter.prevent="handleDragEnter($event, sec.id)"
          @dragleave="handleDragLeave($event, sec.id)"
          @drop.prevent="handleDrop($event, sec.id)"
        >
          <div class="flex items-center justify-between px-2 py-1 select-none group/sec">
            <div class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400 min-w-0">
              <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">
                {{ sec.name }}
              </span>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
              <!-- Edit Section button (Pencil) -->
              <button
                type="button"
                @click.stop="openEditSection(sec)"
                :title="`Edit ${sec.name}`"
                class="opacity-0 group-hover/sec:opacity-100 p-0.5 rounded text-slate-400 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-all cursor-pointer"
              >
                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
              </button>
              <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
                {{ sec.items.length }}
              </span>
            </div>
          </div>

          <!-- Empty section drop zone placeholder -->
          <div
            v-if="sec.items.length === 0"
            class="py-2.5 px-3 rounded-xl border-2 border-dashed text-center text-[11px] font-medium flex items-center justify-center gap-2 select-none transition-colors"
            :class="activeDropTargetId === sec.id ? 'border-teal-500 bg-teal-50/70 dark:bg-teal-900/40 text-teal-600 dark:text-teal-400' : 'border-slate-200 dark:border-slate-700/80 text-slate-400 dark:text-slate-500'"
          >
            <svg class="w-4 h-4 text-teal-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
            <span>Empty section · Drag channel here</span>
          </div>

          <div v-for="conv in sec.items" :key="`sec-item-${sec.id}-${conv.id}`">
            <ConversationCard
              :conv="conv"
              :is-selected="activeConversation?.id === conv.id"
              :is-pinned="isPinned(conv.id)"
              :is-favorite="isFavorite(conv.id)"
              :is-draggable="isDraggableChannel(conv)"
              :is-being-dragged="draggedChannel?.id === conv.id"
              @select="emit('select', $event)"
              @toggle-pin="togglePin"
              @toggle-favorite="toggleFavorite"
              @move-section="openMoveSection"
              @dragstart="handleDragStart"
              @dragend="handleDragEnd"
            />
          </div>
        </div>
      </template>

      <!-- 3. PUBLIC CHANNELS SECTION -->
      <div
        v-if="activeFilter === 'all' || activeFilter === 'channels' || activeFilter === 'unread'"
        class="space-y-1 p-1 rounded-2xl transition-colors"
        :class="[
          activeDropTargetId === 'default'
            ? 'bg-blue-500/10 dark:bg-blue-900/30 border-2 border-dashed border-blue-500 ring-2 ring-blue-400/20 shadow-xs'
            : isDraggingChannel && canDropOnDefault
            ? 'border-2 border-dashed border-blue-300/70 dark:border-blue-700/70'
            : 'border-2 border-transparent'
        ]"
        @dragover.prevent="handleDragOver($event, 'default')"
        @dragenter.prevent="handleDragEnter($event, 'default')"
        @dragleave="handleDragLeave($event, 'default')"
        @drop.prevent="handleDrop($event, 'default')"
      >
        <div class="flex items-center justify-between px-2 py-1 select-none group/ch">
          <div class="flex items-center gap-1.5 text-blue-500">
            <span class="font-bold text-xs">#</span>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Channels
            </span>
          </div>
          <div class="flex items-center gap-1.5">
            <!-- Create Channel Section Button (+) -->
            <button
              type="button"
              @click.stop="openCreateSection()"
              title="Create Section"
              class="opacity-70 group-hover/ch:opacity-100 p-0.5 rounded text-slate-500 hover:text-teal-600 dark:hover:text-teal-400 hover:bg-slate-100 dark:hover:bg-slate-700/60 transition-all cursor-pointer"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
              </svg>
            </button>
            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
              {{ publicChannelsList.length }}
            </span>
          </div>
        </div>

        <!-- Empty state when all public channels are assigned to custom sections -->
        <div
          v-if="publicChannelsList.length === 0"
          class="py-2.5 px-3 rounded-xl border-2 border-dashed text-center text-[11px] font-medium flex items-center justify-center gap-2 select-none transition-colors"
          :class="activeDropTargetId === 'default' ? 'border-blue-500 bg-blue-50/70 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400' : 'border-slate-200 dark:border-slate-700/80 text-slate-400 dark:text-slate-500'"
        >
          <span class="text-blue-500 font-bold">#</span>
          <span>No unassigned channels · Drag here to reset</span>
        </div>

        <div v-for="conv in publicChannelsList" :key="`channel-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="isDraggableChannel(conv)"
            :is-being-dragged="draggedChannel?.id === conv.id"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>

      <!-- 4. PRIVATE CHANNELS SECTION -->
      <div v-if="privateChannelsList.length > 0 && (activeFilter === 'all' || activeFilter === 'channels' || activeFilter === 'unread')" class="space-y-1">
        <div class="flex items-center justify-between px-2 py-1 select-none">
          <div class="flex items-center gap-1.5 text-indigo-500">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Private Channels
            </span>
          </div>
          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
            {{ privateChannelsList.length }}
          </span>
        </div>

        <div v-for="conv in privateChannelsList" :key="`private-channel-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="false"
            :is-being-dragged="false"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>

      <!-- 5. DIRECT MESSAGE SECTION -->
      <div v-if="directMessagesList.length > 0 && (activeFilter === 'all' || activeFilter === 'dms' || activeFilter === 'unread')" class="space-y-1">
        <div class="flex items-center justify-between px-2 py-1 select-none">
          <div class="flex items-center gap-1.5 text-teal-600 dark:text-teal-400">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Direct Message
            </span>
          </div>
          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
            {{ directMessagesList.length }}
          </span>
        </div>

        <div v-for="conv in directMessagesList" :key="`dm-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="false"
            :is-being-dragged="false"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>

      <!-- 6. ANNOUNCEMENT SECTION -->
      <div v-if="announcementItemsList.length > 0 && (activeFilter === 'all' || activeFilter === 'channels' || activeFilter === 'unread')" class="space-y-1">
        <div class="flex items-center justify-between px-2 py-1 select-none">
          <div class="flex items-center gap-1.5 text-amber-500">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
            </svg>
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
              Announcement
            </span>
          </div>
          <span class="px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-500 dark:text-slate-400 min-w-5 text-center">
            {{ announcementItemsList.length }}
          </span>
        </div>

        <div v-for="conv in announcementItemsList" :key="`ann-${conv.id}`">
          <ConversationCard
            :conv="conv"
            :is-selected="activeConversation?.id === conv.id"
            :is-pinned="isPinned(conv.id)"
            :is-favorite="isFavorite(conv.id)"
            :is-draggable="isDraggableChannel(conv)"
            :is-being-dragged="draggedChannel?.id === conv.id"
            @select="emit('select', $event)"
            @toggle-pin="togglePin"
            @toggle-favorite="toggleFavorite"
            @move-section="openMoveSection"
            @dragstart="handleDragStart"
            @dragend="handleDragEnd"
          />
        </div>
      </div>
    </div>

    <!-- Mobile search sheet: the same search the navbar carries on desktop, full screen like the mobapp -->
    <Drawer :show="showMobileSearch" max-width="max-w-full" panel-class="bg-slate-900" @close="showMobileSearch = false">
      <div class="flex flex-col h-full min-h-0 px-3 py-3">
        <MessagesGlobalSearchBar
          v-if="showMobileSearch"
          variant="sheet"
          autofocus
          @selected="showMobileSearch = false"
        >
          <template #leading>
            <button
              type="button"
              aria-label="Close search"
              class="w-9 h-9 shrink-0 rounded-full flex items-center justify-center bg-slate-800 text-slate-200 hover:bg-slate-700 transition-colors cursor-pointer"
              @click="showMobileSearch = false"
            >
              <svg class="w-[22px] h-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M15 19l-7-7 7-7" />
              </svg>
            </button>
          </template>
        </MessagesGlobalSearchBar>
      </div>
    </Drawer>

    <!-- Customize Section Modal -->
    <CustomizeSectionModal
      :show="isCustomizeSectionOpen"
      :existing-group="editingSection"
      :available-channels="availableChannelsForSection"
      :existing-sections="customSections"
      :preselected-channel-id="preselectedChannelId"
      @close="isCustomizeSectionOpen = false"
      @save="handleSaveSection"
      @delete="handleDeleteSection"
    />

    <!-- Move Channel Section Modal -->
    <MoveChannelSectionModal
      :show="isMoveSectionOpen"
      :channel="movingChannel"
      :custom-sections="customSections"
      @close="isMoveSectionOpen = false"
      @move="handleMoveChannel"
      @create-new-section="handleCreateNewSectionWithChannel"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, inject, type Ref } from 'vue';
import { onClickOutside } from '@vueuse/core';
import PortalAccessSwitcher from '@/src/components/PortalAccessSwitcher.vue';
import Drawer from '@/src/components/Drawer.vue';
import MessagesGlobalSearchBar from './search/MessagesGlobalSearchBar.vue';
import ConversationCard from './ConversationCard.vue';
import CustomizeSectionModal from './CustomizeSectionModal.vue';
import MoveChannelSectionModal from './MoveChannelSectionModal.vue';
import type { MessageConversation, CustomChannelSection } from '../types/types.messages';

const props = withDefaults(
  defineProps<{
    searchQuery?: string;
    activeConversation?: MessageConversation | null;
    filteredConversations?: MessageConversation[];
    announcementsList?: MessageConversation[];
    channelsList?: MessageConversation[];
    dmsList?: MessageConversation[];
    customSections?: CustomChannelSection[];
  }>(),
  {
    searchQuery: '',
    activeConversation: null,
    filteredConversations: () => [],
    announcementsList: () => [],
    channelsList: () => [],
    dmsList: () => [],
    customSections: () => [],
  }
);

const emit = defineEmits<{
  (e: 'update:searchQuery', query: string): void;
  (e: 'select', conv: MessageConversation): void;
  (e: 'new-conversation'): void;
  (e: 'save-section', group: CustomChannelSection): void;
  (e: 'delete-section', id: string, name?: string): void;
  (e: 'move-channel', channelId: number, sectionId: string | 'default'): void;
}>();

// ─── Notifications Popover ──────────────────────────────────────────────────
// DashboardLayout owns the theme and the signed-in user and provides both; this only borrows them
// for the controls that the hidden navbar would otherwise carry on a phone.
const showMobileSearch = ref(false);

const isDark = inject<Ref<boolean>>('isDark', ref(false));
const toggleDarkMode = inject<() => void>('toggleDarkMode', () => {});
const injectedUser = inject<Ref<any>>('user', ref({}));
const portalList = computed(() => injectedUser.value?.portal_access ?? []);

const showNotificationsPopover = ref(false);
const notificationDropdownRef = ref<HTMLElement | null>(null);

onClickOutside(notificationDropdownRef, () => {
  showNotificationsPopover.value = false;
});

const hasNotificationsUnread = computed(() => {
  return props.announcementsList.some(a => (a.unread || 0) > 0 || (a.unreadCount && a.unreadCount > 0));
});

// ─── Filter Pills ────────────────────────────────────────────────────────────
const activeFilter = ref<'all' | 'unread' | 'channels' | 'dms'>('all');

const totalUnreadCount = computed(() => {
  return props.filteredConversations.filter(c => c.unread || (c.unreadCount && c.unreadCount > 0)).length;
});

const filterPills = computed(() => [
  { id: 'all' as const, label: 'All' },
  {
    id: 'unread' as const,
    label: 'Unread',
    badge: totalUnreadCount.value,
  },
  {
    id: 'channels' as const,
    label: 'Channels',
    badge: props.filteredConversations.filter(
      c => (c.type === 'channel' || c.type === 'announcement') && (c.unread || (c.unreadCount && c.unreadCount > 0))
    ).length,
  },
  {
    id: 'dms' as const,
    label: 'Direct',
    badge: props.filteredConversations.filter(
      c => (c.type === 'dm' || c.type === 'direct') && (c.unread || (c.unreadCount && c.unreadCount > 0))
    ).length,
  },
]);

// ─── Pinned & Favorites State ────────────────────────────────────────────────
const pinnedIds = ref<number[]>([]);
const favoriteIds = ref<number[]>([]);

try {
  pinnedIds.value = JSON.parse(localStorage.getItem('messages_pinned_ids') || '[]');
} catch {}

try {
  favoriteIds.value = JSON.parse(localStorage.getItem('messages_favorite_ids') || '[]');
} catch {}

const isPinned = (convId: number) => pinnedIds.value.includes(Number(convId));
const isFavorite = (convId: number) => favoriteIds.value.includes(Number(convId));

const togglePin = (convId: number) => {
  const idNum = Number(convId);
  if (pinnedIds.value.includes(idNum)) {
    pinnedIds.value = pinnedIds.value.filter(id => id !== idNum);
  } else {
    pinnedIds.value = [...pinnedIds.value, idNum];
  }
  try {
    localStorage.setItem('messages_pinned_ids', JSON.stringify(pinnedIds.value));
  } catch {}
};

const toggleFavorite = (convId: number) => {
  const idNum = Number(convId);
  if (favoriteIds.value.includes(idNum)) {
    favoriteIds.value = favoriteIds.value.filter(id => id !== idNum);
  } else {
    favoriteIds.value = [...favoriteIds.value, idNum];
  }
  try {
    localStorage.setItem('messages_favorite_ids', JSON.stringify(favoriteIds.value));
  } catch {}
};

// ─── Helper: Category checks matching Mobapp ─────────────────────────────────
const isPrivateChannel = (c: MessageConversation) => {
  return (c.type === 'channel' || c.type === 'group') && Boolean(c.isPrivate || c.is_private);
};

const isPublicChannel = (c: MessageConversation) => {
  return (c.type === 'channel' || c.type === 'group') && !c.isPrivate && !c.is_private;
};

const isDirectMessage = (c: MessageConversation) => {
  return c.type === 'dm' || c.type === 'direct' || (!c.type && !c.is_system);
};

const isAnnouncement = (c: MessageConversation) => {
  return c.type === 'announcement';
};

// ─── Custom Channel Sections State & Handlers ──────────────────────────────
const isCustomizeSectionOpen = ref(false);
const editingSection = ref<CustomChannelSection | null>(null);
const isMoveSectionOpen = ref(false);
const movingChannel = ref<MessageConversation | null>(null);
const preselectedChannelId = ref<number | null>(null);

const openCreateSection = (preselectedId?: number | null) => {
  editingSection.value = null;
  preselectedChannelId.value = preselectedId || null;
  isCustomizeSectionOpen.value = true;
};

const openEditSection = (section: CustomChannelSection) => {
  editingSection.value = section;
  preselectedChannelId.value = null;
  isCustomizeSectionOpen.value = true;
};

const openMoveSection = (channel: MessageConversation) => {
  movingChannel.value = channel;
  isMoveSectionOpen.value = true;
};

const handleSaveSection = (group: CustomChannelSection) => {
  emit('save-section', group);
};

const handleDeleteSection = (id: string, name?: string) => {
  emit('delete-section', id, name);
};

const handleMoveChannel = (channelId: number, sectionId: string | 'default') => {
  emit('move-channel', channelId, sectionId);
};

const handleCreateNewSectionWithChannel = (channel: MessageConversation | null) => {
  isMoveSectionOpen.value = false;
  openCreateSection(channel ? channel.id : null);
};

const availableChannelsForSection = computed(() => {
  return props.filteredConversations.filter(
    c => (c.type === 'channel' || c.type === 'group' || c.type === 'announcement') && !isPrivateChannel(c)
  );
});

// ─── Drag & Drop Channels between Sections ───────────────────────────────────
const draggedChannel = ref<MessageConversation | null>(null);
const isDraggingChannel = ref(false);
const activeDropTargetId = ref<string | null>(null);
const dragCounters = ref<Record<string, number>>({});

const isDraggableChannel = (c: MessageConversation) => {
  return (c.type === 'channel' || c.type === 'group' || c.type === 'announcement') && !isPrivateChannel(c);
};

const handleDragStart = (e: DragEvent, conv: MessageConversation) => {
  if (!isDraggableChannel(conv)) {
    e.preventDefault();
    return;
  }

  if (e.dataTransfer) {
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', String(conv.id));
    e.dataTransfer.setData(
      'application/json',
      JSON.stringify({
        id: conv.id,
        name: conv.name,
        isPrivate: false,
      })
    );
  }

  // Defer reactive updates via setTimeout so the browser completes initiating the native drag
  // session and captures the drag snapshot without being cancelled by instant DOM reflows
  setTimeout(() => {
    draggedChannel.value = conv;
    isDraggingChannel.value = true;
    dragCounters.value = {};
  }, 0);
};

const handleDragEnd = () => {
  draggedChannel.value = null;
  isDraggingChannel.value = false;
  activeDropTargetId.value = null;
  dragCounters.value = {};
};

const canDropOnSection = (sectionId: string) => {
  if (!draggedChannel.value || isPrivateChannel(draggedChannel.value)) return false;
  const sec = customSectionsWithItems.value.find(s => s.id === sectionId);
  if (!sec) return false;
  return !sec.items.some(item => Number(item.id) === Number(draggedChannel.value!.id));
};

const canDropOnDefault = computed(() => {
  if (!draggedChannel.value || isPrivateChannel(draggedChannel.value)) return false;
  return customSectionAssignedIds.value.has(Number(draggedChannel.value.id));
});

const handleDragEnter = (e: DragEvent, sectionId: string) => {
  if (!draggedChannel.value || isPrivateChannel(draggedChannel.value)) return;
  dragCounters.value[sectionId] = (dragCounters.value[sectionId] || 0) + 1;
  activeDropTargetId.value = sectionId;
};

const handleDragLeave = (e: DragEvent, sectionId: string) => {
  dragCounters.value[sectionId] = Math.max(0, (dragCounters.value[sectionId] || 0) - 1);
  if (dragCounters.value[sectionId] === 0 && activeDropTargetId.value === sectionId) {
    activeDropTargetId.value = null;
  }
};

const handleDragOver = (e: DragEvent, sectionId: string) => {
  if (!draggedChannel.value || isPrivateChannel(draggedChannel.value)) {
    if (e.dataTransfer) e.dataTransfer.dropEffect = 'none';
    return;
  }
  if (e.dataTransfer) e.dataTransfer.dropEffect = 'move';
  activeDropTargetId.value = sectionId;
};

const handleDrop = (e: DragEvent, sectionId: string) => {
  let channel = draggedChannel.value;
  activeDropTargetId.value = null;
  dragCounters.value = {};
  isDraggingChannel.value = false;
  draggedChannel.value = null;

  if (!channel && e.dataTransfer) {
    try {
      const dataStr = e.dataTransfer.getData('application/json');
      if (dataStr) {
        const data = JSON.parse(dataStr);
        if (data.id) {
          channel = props.filteredConversations.find(c => c.id === data.id) || null;
        }
      }
    } catch {}
    if (!channel && e.dataTransfer) {
      const idStr = e.dataTransfer.getData('text/plain');
      if (idStr) {
        channel = props.filteredConversations.find(c => c.id === Number(idStr)) || null;
      }
    }
  }

  if (!channel || isPrivateChannel(channel)) {
    return;
  }

  const channelId = Number(channel.id);

  if (sectionId === 'default') {
    if (!customSectionAssignedIds.value.has(channelId)) {
      return;
    }
  } else {
    const sec = customSectionsWithItems.value.find(s => s.id === sectionId);
    if (sec && sec.items.some(i => Number(i.id) === channelId)) {
      return;
    }
  }

  emit('move-channel', channelId, sectionId as string | 'default');
};

// ─── Filtered Categories ─────────────────────────────────────────────────────
const baseList = computed(() => {
  let list = props.filteredConversations;
  if (activeFilter.value === 'unread') {
    list = list.filter(c => c.unread || (c.unreadCount && c.unreadCount > 0));
  } else if (activeFilter.value === 'channels') {
    list = list.filter(c => c.type === 'channel' || c.type === 'announcement');
  } else if (activeFilter.value === 'dms') {
    list = list.filter(c => isDirectMessage(c));
  }
  return list;
});

const pinnedList = computed(() => {
  return baseList.value.filter(c => isPinned(c.id));
});

const favoritesList = computed(() => {
  return baseList.value.filter(c => isFavorite(c.id) && !isPinned(c.id));
});

const unpinnedUnfavBase = computed(() => {
  return baseList.value.filter(c => !isPinned(c.id) && !isFavorite(c.id));
});

// Custom section item assignment (public channels only)
const customSectionAssignedIds = computed(() => {
  const ids = new Set<number>();
  props.customSections.forEach(sec => {
    (sec.conversationIds || sec.conversation_ids || []).forEach(id => ids.add(Number(id)));
  });
  return ids;
});

const customSectionsWithItems = computed(() => {
  return props.customSections.map(sec => {
    const convIds = (sec.conversationIds || sec.conversation_ids || []).map(Number);
    // Strictly exclude private channels from custom sections
    const items = unpinnedUnfavBase.value.filter(c => convIds.includes(Number(c.id)) && !isPrivateChannel(c));
    return {
      ...sec,
      items,
    };
  });
});

const publicChannelsList = computed(() => {
  return unpinnedUnfavBase.value.filter(c => isPublicChannel(c) && !customSectionAssignedIds.value.has(Number(c.id)));
});

const privateChannelsList = computed(() => {
  // Private channels must NEVER be moved to or affected by custom sections
  return unpinnedUnfavBase.value.filter(c => isPrivateChannel(c));
});

const directMessagesList = computed(() => {
  return unpinnedUnfavBase.value.filter(c => isDirectMessage(c));
});

const announcementItemsList = computed(() => {
  return unpinnedUnfavBase.value.filter(c => isAnnouncement(c));
});

const filteredTotalCount = computed(() => {
  const customCount = customSectionsWithItems.value.reduce((acc, s) => acc + s.items.length, 0);
  return (
    pinnedList.value.length +
    favoritesList.value.length +
    customCount +
    publicChannelsList.value.length +
    privateChannelsList.value.length +
    directMessagesList.value.length +
    announcementItemsList.value.length
  );
});

</script>

<style scoped>
.no-scrollbar::-webkit-scrollbar {
  display: none;
}
.no-scrollbar {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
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
