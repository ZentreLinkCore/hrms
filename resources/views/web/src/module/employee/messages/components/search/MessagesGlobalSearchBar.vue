<template>
  <div :class="isSheet ? 'flex flex-col w-full h-full min-h-0' : 'relative w-full'" ref="searchContainerRef">
    <!-- In the sheet the row carries a leading slot (the back arrow); in the navbar it adds no box -->
    <div :class="isSheet ? 'flex items-center gap-2.5 shrink-0' : 'contents'">
      <slot name="leading" />

    <!-- Capsule Search Bar (42px capsule in the sheet, like the mobapp's) -->
    <div
      class="flex items-center w-full transition-all duration-200 border"
      :class="[
        isSheet ? 'h-[42px] px-3.5 rounded-xl' : 'h-8 px-2.5 rounded-lg',
        isDropdownOpen
          ? 'bg-slate-800 border-teal-500/80 ring-2 ring-teal-500/20 shadow-md'
          : 'bg-slate-800/80 hover:bg-slate-800 border-slate-700/70 hover:border-slate-600'
      ]"
    >
      <!-- Search Icon -->
      <span class="text-slate-400 shrink-0" :class="isSheet ? 'mr-2' : 'mr-1.5'">
        <svg :class="isSheet ? 'w-4 h-4' : 'w-3.5 h-3.5'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
      </span>

      <!-- Active Filter Pills inside Search Input -->
      <div class="flex items-center gap-1 shrink-0 overflow-x-auto no-scrollbar py-0.5">
        <!-- Channel Filter Pill -->
        <div
          v-if="channelFilter"
          class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-semibold bg-blue-500/20 text-blue-300 border border-blue-500/30 shrink-0"
        >
          <span v-if="channelFilter.type === 'direct'">@</span>
          <span v-else>#</span>
          <span class="max-w-[100px] truncate">{{ channelFilter.name }}</span>
          <button
            type="button"
            @click.stop="removeChannelFilter"
            class="text-blue-300 hover:text-white ml-0.5 cursor-pointer"
            title="Remove channel filter"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- From Sender Filter Pill -->
        <div
          v-if="fromFilter"
          class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-semibold bg-purple-500/20 text-purple-300 border border-purple-500/30 shrink-0"
        >
          <span class="text-purple-400">from:</span>
          <span class="max-w-[90px] truncate">{{ fromFilter.name }}</span>
          <button
            type="button"
            @click.stop="removeFromFilter"
            class="text-purple-300 hover:text-white ml-0.5 cursor-pointer"
            title="Remove sender filter"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Has File Filter Pill -->
        <div
          v-if="hasFileFilter"
          class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30 shrink-0"
        >
          <span>📎</span>
          <span>files</span>
          <button
            type="button"
            @click.stop="hasFileFilter = false"
            class="text-amber-300 hover:text-white ml-0.5 cursor-pointer"
            title="Remove file filter"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Is Pinned Filter Pill -->
        <div
          v-if="isPinnedFilter"
          class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-semibold bg-pink-500/20 text-pink-300 border border-pink-500/30 shrink-0"
        >
          <span>📌</span>
          <span>pinned</span>
          <button
            type="button"
            @click.stop="isPinnedFilter = false"
            class="text-pink-300 hover:text-white ml-0.5 cursor-pointer"
            title="Remove pinned filter"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Date Range Filter Pill -->
        <div
          v-if="activeDays !== null"
          class="inline-flex items-center gap-1 px-1.5 py-0.2 rounded text-[10px] font-semibold bg-teal-500/20 text-teal-300 border border-teal-500/30 shrink-0"
        >
          <span>⏱</span>
          <span>{{ activeDays }}d</span>
          <button
            type="button"
            @click.stop="activeDays = null"
            class="text-teal-300 hover:text-white ml-0.5 cursor-pointer"
            title="Remove date filter"
          >
            <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      </div>

      <!-- Main Text Input -->
      <input
        ref="inputRef"
        v-model="query"
        type="text"
        :placeholder="resolvedPlaceholder"
        @focus="handleInputFocus"
        @click="handleInputFocus"
        @keydown.esc="closeDropdown"
        @keydown.enter="handleEnter"
        @keydown.backspace="handleBackspace"
        @input="handleInput"
        class="flex-1 min-w-[100px] bg-transparent text-slate-100 placeholder-slate-400 focus:outline-hidden px-1"
        :class="isSheet ? 'text-sm' : 'text-xs'"
      />

      <!-- Right Controls: Clear Button & Kbd Shortcut -->
      <div class="flex items-center gap-1 shrink-0 ml-1">
        <button
          v-if="hasAnyValue"
          type="button"
          @click="clearAll"
          class="p-0.5 rounded-full text-slate-400 hover:text-white hover:bg-slate-700/60 transition-colors cursor-pointer"
          title="Clear search"
        >
          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        <kbd v-if="!isSheet" class="hidden md:inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[9px] font-mono font-medium text-slate-300 bg-slate-700/80 border border-slate-600/80 rounded select-none">
          ⌘K
        </kbd>
      </div>
    </div>
    </div>

    <!-- Results: a floating panel in the navbar, the rest of the screen in the sheet -->
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0 scale-98 translate-y-1"
      enter-to-class="opacity-100 scale-100 translate-y-0"
      leave-active-class="transition duration-100 ease-in"
      leave-from-class="opacity-100 scale-100 translate-y-0"
      leave-to-class="opacity-0 scale-98 translate-y-1"
    >
      <div
        v-if="isDropdownOpen"
        class="overflow-hidden text-slate-200"
        :class="isSheet
          ? 'flex-1 min-h-0 mt-3 w-full flex flex-col'
          : 'absolute left-1/2 -translate-x-1/2 top-full mt-1.5 w-[calc(100vw-24px)] max-w-lg md:max-w-xl lg:max-w-2xl bg-slate-800/95 backdrop-blur-xl border border-slate-700/80 rounded-xl shadow-2xl z-50'"
      >
        <!-- Filter Tabs & Quick Action Bar -->
        <div class="px-3 pt-3 pb-2 border-b border-slate-700/80 bg-slate-900/40">
          <div class="flex items-center justify-between gap-2 overflow-x-auto no-scrollbar">
            <!-- Tabs -->
            <div class="flex items-center gap-1">
              <button
                v-for="tab in filterTabs"
                :key="tab.id"
                type="button"
                @click="activeTab = tab.id"
                class="px-2.5 py-1 text-xs font-semibold rounded-lg transition-all cursor-pointer flex items-center gap-1.5 shrink-0"
                :class="[
                  activeTab === tab.id
                    ? 'bg-teal-500/20 text-teal-300 border border-teal-500/40'
                    : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'
                ]"
              >
                <span>{{ tab.label }}</span>
                <span
                  v-if="tab.count !== undefined"
                  class="text-[10px] px-1.5 py-0.2 rounded-full"
                  :class="activeTab === tab.id ? 'bg-teal-500/40 text-teal-200' : 'bg-slate-700/80 text-slate-300'"
                >
                  {{ tab.count }}
                </span>
              </button>
            </div>

            <!-- Clear All Filters Button (if active) -->
            <button
              v-if="hasActiveFilters"
              type="button"
              @click="clearFiltersOnly"
              class="text-[11px] text-teal-400 hover:text-teal-300 font-medium shrink-0 ml-auto cursor-pointer"
            >
              Reset filters
            </button>
          </div>

          <!-- Quick Filters Chips Row -->
          <div class="flex items-center gap-1.5 mt-2 overflow-x-auto no-scrollbar text-[11px]">
            <span class="text-slate-500 font-medium text-[10px] uppercase tracking-wider shrink-0 mr-0.5">Quick:</span>
            
            <!-- Quick: In Channel -->
            <button
              type="button"
              @click="promptChannelPicker"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border transition-colors cursor-pointer shrink-0"
              :class="channelFilter ? 'bg-blue-500/20 border-blue-500/40 text-blue-300' : 'border-slate-700/60 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'"
            >
              <span>#</span>
              <span>In channel</span>
            </button>

            <!-- Quick: From Colleague -->
            <button
              type="button"
              @click="promptColleaguePicker"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border transition-colors cursor-pointer shrink-0"
              :class="fromFilter ? 'bg-purple-500/20 border-purple-500/40 text-purple-300' : 'border-slate-700/60 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'"
            >
              <span>@</span>
              <span>From someone</span>
            </button>

            <!-- Quick: With Files -->
            <button
              type="button"
              @click="hasFileFilter = !hasFileFilter"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border transition-colors cursor-pointer shrink-0"
              :class="hasFileFilter ? 'bg-amber-500/20 border-amber-500/40 text-amber-300' : 'border-slate-700/60 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'"
            >
              <span>📎</span>
              <span>With files</span>
            </button>

            <!-- Quick: Pinned Only -->
            <button
              type="button"
              @click="isPinnedFilter = !isPinnedFilter"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border transition-colors cursor-pointer shrink-0"
              :class="isPinnedFilter ? 'bg-pink-500/20 border-pink-500/40 text-pink-300' : 'border-slate-700/60 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'"
            >
              <span>📌</span>
              <span>Pinned</span>
            </button>

            <!-- Quick: Last 7 Days -->
            <button
              type="button"
              @click="activeDays = activeDays === 7 ? null : 7"
              class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border transition-colors cursor-pointer shrink-0"
              :class="activeDays === 7 ? 'bg-teal-500/20 border-teal-500/40 text-teal-300' : 'border-slate-700/60 text-slate-400 hover:text-slate-200 hover:bg-slate-700/60'"
            >
              <span>⏱</span>
              <span>Last 7 days</span>
            </button>
          </div>
        </div>

        <!-- Autocomplete picker: opens from a bare #, @ or from: token, or from the In channel / From someone chips -->
        <div v-if="activePicker" class="max-h-72 overflow-y-auto p-2 border-b border-slate-700/80 bg-slate-900/30">
          <div class="px-2 py-1 text-[11px] font-bold text-slate-400 uppercase tracking-wider flex items-center justify-between">
            <span>{{ pickerHeading }}</span>
            <button type="button" @click="manualPicker = null" class="text-slate-500 hover:text-slate-300 cursor-pointer">✕</button>
          </div>
          <div class="space-y-1 mt-1">
            <p v-if="pickerItems.length === 0" class="px-3 py-2 text-xs text-slate-400">{{ pickerEmptyText }}</p>
            <button
              v-for="item in pickerItems"
              :key="item.id"
              type="button"
              @click="selectPickerItem(item)"
              class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-left hover:bg-slate-700/60 transition-colors group cursor-pointer"
            >
              <div class="flex items-center gap-2.5 min-w-0">
                <span
                  v-if="activePicker === 'channel'"
                  class="w-6 h-6 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-xs shrink-0"
                >#</span>
                <div
                  v-else
                  class="w-7 h-7 rounded-full bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white text-[11px] font-bold shrink-0"
                >
                  {{ getInitials(item.name) }}
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-semibold text-slate-200 group-hover:text-white truncate">{{ item.name }}</p>
                  <p class="text-[11px] text-slate-400 truncate">{{ pickerSubtitle(item) }}</p>
                </div>
              </div>
              <span class="text-[10px] text-slate-500 shrink-0 ml-2">{{ pickerActionLabel(item) }}</span>
            </button>
          </div>
        </div>

        <!-- Main Results Container -->
        <div class="overflow-y-auto p-3 space-y-4" :class="isSheet ? 'flex-1 min-h-0' : 'max-h-[420px]'" @scroll.passive="handleResultsScroll">
          <!-- Loading State -->
          <div v-if="isLoading && filteredTotalCount === 0" class="py-10 flex flex-col items-center justify-center text-slate-400">
            <svg class="animate-spin w-6 h-6 text-teal-400 mb-2" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <p class="text-xs">Searching messages, channels, and colleagues...</p>
          </div>

          <!-- Error State -->
          <div v-else-if="searchError" class="py-8 text-center text-slate-400">
            <p class="text-xs text-rose-400 font-semibold mb-2">Search could not be completed.</p>
            <button
              type="button"
              @click="triggerSearch"
              class="px-3 py-1 text-xs font-medium text-slate-200 bg-slate-700 hover:bg-slate-600 rounded-lg border border-slate-600 cursor-pointer"
            >
              Try Again
            </button>
          </div>

          <!-- Active Query with Results -->
          <div v-else-if="hasSearchTarget">
            <!-- No Results Found -->
            <div
              v-if="filteredTotalCount === 0"
              class="py-12 flex flex-col items-center justify-center text-center px-4"
            >
              <div class="w-12 h-12 rounded-2xl bg-slate-800/80 text-slate-400 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <p class="text-sm font-semibold text-slate-200 mb-1">No matches found</p>
              <p class="text-xs text-slate-400 max-w-sm">
                We couldn't find any {{ activeTab !== 'all' ? activeTab : 'conversations or messages' }} matching your criteria.
              </p>
              <button
                v-if="hasActiveFilters"
                type="button"
                @click="clearFiltersOnly"
                class="mt-3 px-3 py-1.5 text-xs font-semibold text-teal-400 hover:text-teal-300 bg-teal-500/10 hover:bg-teal-500/20 border border-teal-500/30 rounded-lg transition-colors cursor-pointer"
              >
                Clear all filters
              </button>
            </div>

            <!-- Grouped Results -->
            <div v-else class="space-y-4">
              <!-- CHANNELS SECTION -->
              <div v-if="(activeTab === 'all' || activeTab === 'channels') && channelResults.length > 0">
                <div class="flex items-center justify-between pb-1.5 mb-1.5 border-b border-slate-800">
                  <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span>Channels</span>
                    <span class="text-teal-400 font-mono">({{ channelResults.length }})</span>
                  </h4>
                </div>
                <div class="space-y-1">
                  <div
                    v-for="ch in channelResults"
                    :key="ch.id"
                    @click="handleSelectChannelItem(ch)"
                    class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-800/70 border border-transparent hover:border-slate-700/60 transition-all cursor-pointer group"
                  >
                    <div class="flex items-center gap-3 min-w-0">
                      <div class="w-8 h-8 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-sm shrink-0">
                        #
                      </div>
                      <div class="min-w-0">
                        <div class="flex items-center gap-2">
                          <p class="text-xs font-bold text-slate-200 group-hover:text-white truncate" v-html="highlight(ch.name)"></p>
                          <span v-if="!ch.is_member" class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/15 text-amber-300">Not joined</span>
                        </div>
                        <p v-if="ch.description" class="text-[11px] text-slate-400 truncate mt-0.5" v-html="highlight(ch.description)"></p>
                      </div>
                    </div>
                    <span class="text-[10px] text-teal-400 group-hover:translate-x-0.5 transition-transform shrink-0 ml-2">{{ ch.is_member ? 'Jump →' : 'Join →' }}</span>
                  </div>
                </div>
              </div>

              <!-- PEOPLE / COLLEAGUES SECTION -->
              <div v-if="(activeTab === 'all' || activeTab === 'people') && userResults.length > 0">
                <div class="flex items-center justify-between pb-1.5 mb-1.5 border-b border-slate-800">
                  <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span>People & Colleagues</span>
                    <span class="text-teal-400 font-mono">({{ userResults.length }})</span>
                  </h4>
                </div>
                <div class="space-y-1">
                  <div
                    v-for="user in userResults"
                    :key="user.id"
                    @click="handleSelectUserItem(user)"
                    class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-800/70 border border-transparent hover:border-slate-700/60 transition-all cursor-pointer group"
                  >
                    <div class="flex items-center gap-3 min-w-0">
                      <div class="relative shrink-0">
                        <img
                          v-if="user.avatar"
                          :src="user.avatar"
                          :alt="user.name"
                          class="w-8 h-8 rounded-full object-cover border border-slate-700"
                        />
                        <div
                          v-else
                          class="w-8 h-8 rounded-full bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white text-xs font-bold"
                        >
                          {{ getInitials(user.name) }}
                        </div>
                      </div>
                      <div class="min-w-0">
                        <div class="flex items-center gap-1.5 min-w-0">
                          <p class="text-xs font-bold text-slate-200 group-hover:text-white truncate" v-html="highlight(user.name)"></p>
                          <span v-if="user.is_self" class="text-[10px] text-slate-400 shrink-0">(You)</span>
                        </div>
                        <p class="text-[11px] text-slate-400 truncate mt-0.5" v-html="highlight([user.position, user.department].filter(Boolean).join(' • ') || 'Colleague')"></p>
                      </div>
                    </div>
                    <span class="text-[10px] text-teal-400 group-hover:translate-x-0.5 transition-transform shrink-0 ml-2">Chat →</span>
                  </div>
                </div>
              </div>

              <!-- MESSAGES SECTION -->
              <div v-if="(activeTab === 'all' || activeTab === 'messages' || activeTab === 'files') && messageResults.length > 0">
                <div class="flex items-center justify-between pb-1.5 mb-1.5 border-b border-slate-800">
                  <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 flex items-center gap-1.5">
                    <span>Messages</span>
                    <span class="text-teal-400 font-mono">({{ messageResults.length }})</span>
                  </h4>
                </div>
                <div class="space-y-1.5">
                  <div
                    v-for="msg in messageResults"
                    :key="msg.id"
                    @click="handleSelectMessageItem(msg)"
                    class="p-3 rounded-xl hover:bg-slate-800/70 border border-slate-800/80 hover:border-slate-700/80 transition-all cursor-pointer group"
                  >
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                      <div class="flex items-center gap-2 min-w-0">
                        <!-- Sender Avatar / Initial -->
                        <div class="w-5 h-5 rounded-full bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-[10px] font-bold text-white shrink-0">
                          {{ getInitials(msg.sender) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-200 truncate">{{ msg.sender }}</span>
                        <!-- Channel badge -->
                        <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-slate-800 text-slate-400 truncate max-w-[130px]">
                          {{ isDirectType(msg.conversation_type) ? '@' : '#' }}{{ msg.conversation_name }}
                        </span>
                      </div>
                      <span class="text-[10px] text-slate-500 shrink-0">{{ msg.time }}</span>
                    </div>

                    <!-- Message Body Snippet with highlighted match -->
                    <p class="text-xs text-slate-300 line-clamp-2 leading-relaxed" v-html="highlight(msg.text)"></p>

                    <!-- Message Metadata Badges (attachment, pin) -->
                    <div v-if="msg.attachments_count > 0 || msg.is_pinned" class="flex items-center gap-2 mt-2 pt-1.5 border-t border-slate-800/60 text-[10px]">
                      <span v-if="msg.is_pinned" class="inline-flex items-center gap-1 text-pink-400 font-medium">
                        📌 Pinned message
                      </span>
                      <span v-if="msg.attachments_count > 0" class="inline-flex items-center gap-1 text-amber-400 font-medium">
                        📎 {{ msg.attachments_count }} attachment{{ msg.attachments_count > 1 ? 's' : '' }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Load more messages (also loads on its own near the end of the list) -->
              <div
                v-if="hasMore && messageResults.length > 0 && activeTab !== 'channels' && activeTab !== 'people'"
                class="flex flex-col items-center gap-1.5 pt-1"
              >
                <p v-if="loadMoreError" class="text-[11px] text-rose-400">Couldn't load more messages.</p>
                <button
                  type="button"
                  :disabled="isLoadingMore"
                  @click="loadMore"
                  class="px-3 py-1.5 text-xs font-semibold text-teal-400 hover:text-teal-300 bg-teal-500/10 hover:bg-teal-500/20 border border-teal-500/30 rounded-lg transition-colors cursor-pointer disabled:opacity-60 disabled:cursor-wait"
                >
                  {{ isLoadingMore ? 'Loading...' : loadMoreError ? 'Retry' : 'Load more messages' }}
                </button>
              </div>
            </div>
          </div>

          <!-- Idle State: Recent Searches & Search Tips -->
          <div v-else class="space-y-4 py-2">
            <!-- Recent Searches -->
            <div v-if="recentSearches.length > 0">
              <div class="flex items-center justify-between pb-1.5 mb-1.5 border-b border-slate-800">
                <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Recent Searches</h4>
                <button
                  type="button"
                  @click="clearRecentSearches"
                  class="text-[11px] text-slate-500 hover:text-slate-300 cursor-pointer"
                >
                  Clear all
                </button>
              </div>
              <div class="flex flex-wrap gap-1.5 mt-2">
                <button
                  v-for="(term, idx) in recentSearches"
                  :key="idx"
                  type="button"
                  @click="applyRecentSearch(term)"
                  class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs bg-slate-800 hover:bg-slate-700/80 text-slate-300 hover:text-white transition-colors cursor-pointer border border-slate-700/60"
                >
                  <span class="text-slate-500 text-[10px]">🔍</span>
                  <span>{{ term }}</span>
                </button>
              </div>
            </div>

            <!-- Recently visited conversations -->
            <div v-if="recentPlaces.length > 0">
              <div class="pb-1.5 mb-1.5 border-b border-slate-800">
                <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Recently visited</h4>
              </div>
              <div class="space-y-1">
                <button
                  v-for="place in recentPlaces"
                  :key="place.id"
                  type="button"
                  @click="handleOpenPlace(place)"
                  class="w-full flex items-center gap-3 p-2 rounded-xl text-left hover:bg-slate-800/70 transition-colors group cursor-pointer"
                >
                  <div
                    v-if="isDirectType(place.type)"
                    class="w-7 h-7 rounded-full bg-linear-to-br from-teal-400 to-blue-500 flex items-center justify-center text-white text-[11px] font-bold shrink-0"
                  >
                    {{ getInitials(place.name) }}
                  </div>
                  <span
                    v-else
                    class="w-7 h-7 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-xs shrink-0"
                  >#</span>
                  <p class="text-xs font-semibold text-slate-200 group-hover:text-white truncate">{{ place.name }}</p>
                </button>
              </div>
            </div>

            <!-- Search Syntax Tips -->
            <div>
              <div class="pb-1.5 mb-2 border-b border-slate-700/80">
                <h4 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Search Tips & Syntax</h4>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                <div class="p-2 rounded-xl bg-slate-900/40 border border-slate-700/70 flex items-start gap-2.5">
                  <span class="text-blue-400 font-bold font-mono text-sm shrink-0">#</span>
                  <div>
                    <p class="font-semibold text-slate-200">#channel</p>
                    <p class="text-[11px] text-slate-400">Filter messages inside a channel</p>
                  </div>
                </div>
                <div class="p-2 rounded-xl bg-slate-900/40 border border-slate-700/70 flex items-start gap-2.5">
                  <span class="text-purple-400 font-bold font-mono text-sm shrink-0">@</span>
                  <div>
                    <p class="font-semibold text-slate-200">from:@name</p>
                    <p class="text-[11px] text-slate-400">Search messages sent by a specific colleague</p>
                  </div>
                </div>
                <div class="p-2 rounded-xl bg-slate-900/40 border border-slate-700/70 flex items-start gap-2.5">
                  <span class="text-amber-400 font-bold font-mono text-sm shrink-0">📎</span>
                  <div>
                    <p class="font-semibold text-slate-200">has:file</p>
                    <p class="text-[11px] text-slate-400">Only messages with file attachments</p>
                  </div>
                </div>
                <div class="p-2 rounded-xl bg-slate-900/40 border border-slate-700/70 flex items-start gap-2.5">
                  <span class="text-teal-400 font-bold font-mono text-sm shrink-0">⏱</span>
                  <div>
                    <p class="font-semibold text-slate-200">during:7d</p>
                    <p class="text-[11px] text-slate-400">Restrict results to the last 7 or 30 days</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Dropdown Footer -->
        <div class="px-3 py-2 bg-slate-900/40 border-t border-slate-700/80 flex items-center justify-between text-[11px] text-slate-400">
          <div class="flex items-center gap-3">
            <span>Press <kbd class="px-1 py-0.5 rounded bg-slate-700 text-slate-300 border border-slate-600 text-[10px]">ESC</kbd> to close</span>
          </div>
          <span class="text-slate-500">Universal Message Search</span>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick, onMounted, onUnmounted } from 'vue';
import { useToast } from 'vue-toastification';
import { useMessagesApi } from '../../api/messages.api';
import { useMessagesNavigation } from '../../composables/useMessagesNavigation';
import { getMessageInitials } from '../../utils/messages.utils';
import {
  SEARCH_DEBOUNCE_MS,
  buildSearchParams,
  detectTokenSuggestion,
  extractModifiers,
  hasActiveFilters as filtersAreActive,
  hasSearchTarget as hasTarget,
  highlightHtml,
  isDirectType,
  matchesNeedle,
  matchLeadingFilter,
  mergeUniqueById,
  normalizeForMatch,
  parseRecentSearches,
  pushRecentSearch,
  selectRecentPlaces,
  type SearchFilterKind,
  type SearchScopeFilters,
} from '../../utils/search.utils';
import type {
  MessageConversation,
  SearchConversationItem,
  SearchMessageItem,
  SearchUserItem,
} from '../../types/types.messages';

// The conversations and the "open this conversation" action come from the Messages page through
// useMessagesNavigation. useMessages() is NOT called here: it keeps its state per call, so it would create a second
// copy of the chat state and websocket subscriptions inside the navbar.
const props = withDefaults(
  defineProps<{
    /** Focus the input as soon as it mounts (the mobile search sheet opens straight into typing). */
    autofocus?: boolean;
    /**
     * 'navbar' (default) is the small capsule with a floating results panel.
     * 'sheet' is the mobile full-screen form: a 42px capsule with the results filling the rest,
     * matching the mobapp's search modal.
     */
    variant?: 'navbar' | 'sheet';
  }>(),
  { autofocus: false, variant: 'navbar' }
);

const isSheet = computed(() => props.variant === 'sheet');

// Lets a host that wraps this bar — the mobile search sheet — close itself once a result is opened.
const emit = defineEmits<{ (e: 'selected'): void }>();

const toast = useToast();
const messagesApi = useMessagesApi();
const { conversations, currentUserId, openConversation } = useMessagesNavigation();

type SearchTab = 'all' | 'messages' | 'channels' | 'people' | 'files';

const searchContainerRef = ref<HTMLElement | null>(null);
const inputRef = ref<HTMLInputElement | null>(null);

const isDropdownOpen = ref(false);
const activeTab = ref<SearchTab>('all');

const query = ref('');
const channelFilter = ref<SearchScopeFilters['channel']>(null);
const fromFilter = ref<SearchScopeFilters['sender']>(null);
const hasFileFilter = ref(false);
const isPinnedFilter = ref(false);
const activeDays = ref<number | null>(null);

// Opened from the "In channel" / "From someone" quick filters; a bare #, @ or from: token opens one on its own.
const manualPicker = ref<SearchFilterKind | null>(null);

const messageResults = ref<SearchMessageItem[]>([]);
const userResults = ref<SearchUserItem[]>([]);
const channelResults = ref<SearchConversationItem[]>([]);
const page = ref(1);
const hasMore = ref(false);
const isLoading = ref(false);
const isLoadingMore = ref(false);
const searchError = ref(false);
const loadMoreError = ref(false);

// Blocks a double click on a person or channel row while its conversation is being created or joined.
const openingKey = ref<string | null>(null);

const recentSearches = ref<string[]>([]);

const filters = computed<SearchScopeFilters>(() => ({
  channel: channelFilter.value,
  sender: fromFilter.value,
  hasFile: hasFileFilter.value,
  isPinned: isPinnedFilter.value,
  days: activeDays.value,
}));

const hasActiveFilters = computed(() => filtersAreActive(filters.value));
const hasSearchTarget = computed(() => hasTarget(query.value, filters.value));
const hasAnyValue = hasSearchTarget;

const resolvedPlaceholder = computed(() => {
  if (channelFilter.value) {
    return isDirectType(channelFilter.value.type)
      ? `Search in @${channelFilter.value.name}...`
      : `Search in #${channelFilter.value.name}...`;
  }
  if (fromFilter.value) return `Search from @${fromFilter.value.name}...`;
  return 'Search conversations, channels, or colleagues... (⌘K)';
});

const filesCount = computed(() => messageResults.value.filter((m) => m.attachments_count > 0).length);

const filteredTotalCount = computed(() => {
  if (activeTab.value === 'channels') return channelResults.value.length;
  if (activeTab.value === 'people') return userResults.value.length;
  if (activeTab.value === 'messages' || activeTab.value === 'files') return messageResults.value.length;
  return channelResults.value.length + userResults.value.length + messageResults.value.length;
});

const filterTabs = computed(() => {
  const counted = hasSearchTarget.value;
  return [
    { id: 'all' as const, label: 'All', count: counted ? filteredTotalCount.value : undefined },
    { id: 'messages' as const, label: 'Messages', count: counted ? messageResults.value.length : undefined },
    { id: 'channels' as const, label: 'Channels', count: counted ? channelResults.value.length : undefined },
    { id: 'people' as const, label: 'People', count: counted ? userResults.value.length : undefined },
    { id: 'files' as const, label: 'Files', count: counted ? filesCount.value : undefined },
  ];
});

// ─── Suggestions (bare #, @, from: tokens and the quick-filter pickers) ──────────────────────────────────────────
const tokenSuggestion = computed(() => detectTokenSuggestion(query.value));
const activePicker = computed<SearchFilterKind | null>(() => tokenSuggestion.value?.kind ?? manualPicker.value);
const pickerNeedle = computed(() => tokenSuggestion.value?.needle ?? '');

const pickerItems = computed<MessageConversation[]>(() => {
  const kind = activePicker.value;
  if (!kind) return [];

  const pool =
    kind === 'channel'
      ? conversations.value.filter((c) => c.type === 'channel' || c.type === 'group' || c.type === 'announcement')
      : conversations.value.filter((c) => isDirectType(c.type));
  const matched = pool.filter((c) => matchesNeedle(c.name, pickerNeedle.value));

  // A typed token shows a short list; the quick-filter picker lists everything and scrolls.
  return tokenSuggestion.value ? matched.slice(0, 8) : matched;
});

const pickerHeading = computed(() => {
  const needle = pickerNeedle.value;
  if (activePicker.value === 'channel') return needle ? `Channels matching #${needle}` : 'Suggested channels';
  if (activePicker.value === 'person') return needle ? `Colleagues matching @${needle}` : 'Colleagues';
  return needle ? `Senders matching "${needle}"` : 'Select sender to scope search';
});

const pickerEmptyText = computed(() => {
  const needle = pickerNeedle.value;
  if (activePicker.value === 'channel') return needle ? `No channels match "#${needle}"` : 'No channels yet';
  return needle ? `No colleagues match "${needle}"` : 'No direct messages yet';
});

const pickerSubtitle = (conv: MessageConversation): string => {
  if (activePicker.value === 'channel') {
    return conv.description || (conv.type === 'announcement' ? 'Announcement channel' : 'Channel');
  }
  const role = conv.role && conv.role !== 'all' ? conv.role : '';
  return conv.department || conv.jobTitle || role || 'Direct message';
};

const pickerActionLabel = (conv: MessageConversation): string => {
  if (activePicker.value === 'sender') return `from:@${conv.name}`;
  if (activePicker.value === 'person') return `@${conv.name}`;
  return 'Select';
};

const afterPickerSelection = () => {
  // A token typed into the input is consumed by the pill; text typed next to a quick-filter pick stays.
  if (tokenSuggestion.value) query.value = '';
  manualPicker.value = null;
  inputRef.value?.focus();
  triggerSearch();
};

const selectPickerItem = (conv: MessageConversation) => {
  if (activePicker.value === 'channel') {
    channelFilter.value = { id: conv.id, name: conv.name, type: conv.type };
  } else if (activePicker.value === 'person') {
    channelFilter.value = { id: conv.id, name: conv.name, type: 'direct' };
  } else {
    // A direct-message conversation id is not an account id, so the sender is sent by name only.
    fromFilter.value = { name: conv.name };
  }
  afterPickerSelection();
};

const promptChannelPicker = () => {
  manualPicker.value = manualPicker.value === 'channel' ? null : 'channel';
};

const promptColleaguePicker = () => {
  manualPicker.value = manualPicker.value === 'sender' ? null : 'sender';
};

// ─── Recent searches (per user, newest first, at most 6) ─────────────────────────────────────────────────────────
const recentsKey = computed(() => `messages_web_recent_searches_${currentUserId.value ?? 'guest'}`);

const loadRecentSearches = () => {
  try {
    recentSearches.value = parseRecentSearches(localStorage.getItem(recentsKey.value));
  } catch {
    recentSearches.value = [];
  }
};

const persistRecentSearches = () => {
  try {
    localStorage.setItem(recentsKey.value, JSON.stringify(recentSearches.value));
  } catch {
    /* storage unavailable: the list just lives for this page */
  }
};

const saveRecentSearch = (text: string) => {
  const next = pushRecentSearch(recentSearches.value, text);
  if (next === recentSearches.value) return;
  recentSearches.value = next;
  persistRecentSearches();
};

const clearRecentSearches = () => {
  recentSearches.value = [];
  try {
    localStorage.removeItem(recentsKey.value);
  } catch {
    /* nothing to clear */
  }
};

const applyRecentSearch = (term: string) => {
  query.value = term;
  inputRef.value?.focus();
  triggerSearch();
};

watch(recentsKey, loadRecentSearches, { immediate: true });

const recentPlaces = computed(() => selectRecentPlaces(conversations.value));

// ─── Input handling ──────────────────────────────────────────────────────────────────────────────────────────────
const handleInputFocus = () => {
  isDropdownOpen.value = true;
};

const closeDropdown = () => {
  isDropdownOpen.value = false;
  manualPicker.value = null;
};

const removeChannelFilter = () => {
  channelFilter.value = null;
  inputRef.value?.focus();
  triggerSearch();
};

const removeFromFilter = () => {
  fromFilter.value = null;
  inputRef.value?.focus();
  triggerSearch();
};

const clearFiltersOnly = () => {
  channelFilter.value = null;
  fromFilter.value = null;
  hasFileFilter.value = false;
  isPinnedFilter.value = false;
  activeDays.value = null;
  activeTab.value = 'all';
  triggerSearch();
};

const clearResults = () => {
  messageResults.value = [];
  userResults.value = [];
  channelResults.value = [];
  hasMore.value = false;
  page.value = 1;
};

const clearAll = () => {
  query.value = '';
  clearFiltersOnly();
  clearResults();
};

// A typed name has no spaces (`from:john-cruz`), so it is matched to a direct-message contact ignoring case, spaces,
// hyphens and underscores; without a match the typed text is used as the name and the server resolves it.
const findConversationByName = (name: string, kind: SearchFilterKind): MessageConversation | undefined => {
  const wanted = normalizeForMatch(name);
  return conversations.value.find((c) => {
    const kindMatches =
      kind === 'channel' ? !isDirectType(c.type) && c.type !== 'request' : isDirectType(c.type);
    return kindMatches && normalizeForMatch(c.name) === wanted;
  });
};

const applyLeadingFilter = (kind: SearchFilterKind, value: string) => {
  const match = findConversationByName(value, kind);
  if (kind === 'channel') {
    channelFilter.value = match ? { id: match.id, name: match.name, type: match.type } : { name: value };
  } else if (kind === 'person') {
    channelFilter.value = match
      ? { id: match.id, name: match.name, type: 'direct' }
      : { name: value, type: 'direct' };
  } else {
    fromFilter.value = { name: match ? match.name : value };
  }
};

// Modifiers (has:file, is:pinned, during:7d) become chips; a leading #channel, @name or from:name followed by a space
// becomes a pill. The input keeps whatever is left.
const handleInput = () => {
  isDropdownOpen.value = true;
  const modifiers = extractModifiers(query.value);
  if (modifiers.hasFile) hasFileFilter.value = true;
  if (modifiers.isPinned) isPinnedFilter.value = true;
  if (modifiers.days !== null) activeDays.value = modifiers.days;
  let text = modifiers.text;

  const leading = matchLeadingFilter(text);
  if (leading) {
    const slotIsFree = leading.kind === 'sender' ? !fromFilter.value : !channelFilter.value;
    if (slotIsFree) {
      applyLeadingFilter(leading.kind, leading.value);
      text = leading.rest;
    }
  }

  query.value = text;
  triggerSearch();
};

const handleEnter = () => {
  saveRecentSearch(query.value);
};

// Backspace on an empty input takes the sender pill off first, then the channel pill.
const handleBackspace = () => {
  if (query.value.length > 0) return;
  if (fromFilter.value) {
    fromFilter.value = null;
    triggerSearch();
  } else if (channelFilter.value) {
    channelFilter.value = null;
    triggerSearch();
  }
};

// ─── Search (300ms debounce, stale responses dropped, 30 per page) ───────────────────────────────────────────────
let searchTimeout: ReturnType<typeof setTimeout> | null = null;
let searchToken = 0;

const triggerSearch = () => {
  if (searchTimeout) clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => void performSearch(), SEARCH_DEBOUNCE_MS);
};

const performSearch = async () => {
  const token = ++searchToken;
  isLoadingMore.value = false;
  loadMoreError.value = false;

  if (!hasSearchTarget.value) {
    clearResults();
    isLoading.value = false;
    searchError.value = false;
    return;
  }

  isLoading.value = true;
  searchError.value = false;

  try {
    const res = await messagesApi.searchMessages(
      buildSearchParams(query.value, filters.value, { page: 1, filesOnly: activeTab.value === 'files' })
    );
    if (token !== searchToken) return;

    messageResults.value = res.messages;
    page.value = 1;
    hasMore.value = res.pagination.has_more;

    // People and channels only make sense for a plain text search; any filter narrows to messages.
    const messagesOnly = hasActiveFilters.value || activeTab.value === 'files';
    userResults.value = messagesOnly ? [] : res.users;
    channelResults.value = messagesOnly ? [] : res.conversations;
  } catch (err) {
    if (token !== searchToken) return;
    console.error('[MessagesGlobalSearchBar] Search error:', err);
    searchError.value = true;
    clearResults();
  } finally {
    if (token === searchToken) isLoading.value = false;
  }
};

const loadMore = async () => {
  if (isLoading.value || isLoadingMore.value || !hasMore.value) return;

  const token = searchToken;
  const nextPage = page.value + 1;
  isLoadingMore.value = true;
  loadMoreError.value = false;

  try {
    const res = await messagesApi.searchMessages(
      buildSearchParams(query.value, filters.value, { page: nextPage, filesOnly: activeTab.value === 'files' })
    );
    if (token !== searchToken) return;

    messageResults.value = mergeUniqueById(messageResults.value, res.messages);
    page.value = nextPage;
    hasMore.value = res.pagination.has_more;
  } catch (err) {
    if (token !== searchToken) return;
    console.error('[MessagesGlobalSearchBar] Load more error:', err);
    loadMoreError.value = true;
  } finally {
    if (token === searchToken) isLoadingMore.value = false;
  }
};

// Loads the next page once the list is scrolled to within one screen of its end.
const handleResultsScroll = (event: Event) => {
  const el = event.target as HTMLElement;
  if (el.scrollHeight - el.scrollTop - el.clientHeight < el.clientHeight) void loadMore();
};

watch([hasFileFilter, isPinnedFilter, activeDays], () => {
  triggerSearch();
});

// The tabs filter what is already loaded, except Files, which asks the server for messages with attachments.
watch(activeTab, (next, previous) => {
  if ((next === 'files') !== (previous === 'files')) triggerSearch();
});

// ─── Opening a result ────────────────────────────────────────────────────────────────────────────────────────────
const finishSelection = () => {
  closeDropdown();
  inputRef.value?.blur();
  emit('selected');
};

const handleSelectChannelItem = async (channel: SearchConversationItem) => {
  if (openingKey.value) return;
  openingKey.value = `channel-${channel.id}`;

  try {
    saveRecentSearch(query.value || channel.name);

    if (!channel.is_member) {
      // Search lists public channels the user has not joined; the web has no preview, so opening one joins it.
      const res = await messagesApi.joinChannel(channel.id);
      if (res?.requires_approval) {
        toast.info(res.message || 'Join request sent. Awaiting channel admin approval.', { timeout: 3500 });
        finishSelection();
        return;
      }
      toast.success(res?.message || `You joined #${channel.name}`, { timeout: 2500 });
    }

    finishSelection();
    await openConversation(channel.id);
  } catch (err) {
    console.error('[MessagesGlobalSearchBar] Open channel failed:', err);
    toast.error('Could not open that channel');
  } finally {
    openingKey.value = null;
  }
};

const handleSelectUserItem = async (user: SearchUserItem) => {
  if (openingKey.value) return;
  openingKey.value = `user-${user.id}`;

  try {
    saveRecentSearch(query.value || user.name);

    let conversationId = user.conversation_id;
    if (!conversationId) {
      const res = await messagesApi.createConversation(user.id);
      conversationId = res?.success ? (res.data?.id ?? null) : null;
      if (!conversationId) throw new Error('The conversation could not be created');
    }

    finishSelection();
    await openConversation(conversationId);
  } catch (err) {
    console.error('[MessagesGlobalSearchBar] Open conversation failed:', err);
    toast.error('Could not open conversation');
  } finally {
    openingKey.value = null;
  }
};

const handleSelectMessageItem = async (message: SearchMessageItem) => {
  // Only what was typed is remembered, never a snippet of someone's message.
  saveRecentSearch(query.value);
  finishSelection();
  await openConversation(message.conversation_id, message.id);
};

const handleOpenPlace = async (place: MessageConversation) => {
  finishSelection();
  await openConversation(place.id);
};

// ─── Display helpers ─────────────────────────────────────────────────────────────────────────────────────────────
const highlight = (text?: string | null) => highlightHtml(text, query.value);

const getInitials = (name?: string | null) => getMessageInitials(name || '?');

// ─── Global hotkeys & click outside ──────────────────────────────────────────────────────────────────────────────
const handleClickOutside = (event: MouseEvent) => {
  // The sheet is the panel: closing it is the host's job (its back button), not a stray tap's.
  if (isSheet.value) return;
  const container = searchContainerRef.value;
  if (!container) return;
  // Vue re-renders between the clicked button's listener and this document listener, so a clicked item that the
  // re-render removes (a picked suggestion, "Reset filters", a recent-search chip) is already detached and
  // `container.contains(event.target)` would call it "outside". composedPath() is fixed when the click is dispatched.
  if (event.composedPath().includes(container)) return;
  closeDropdown();
};

const handleGlobalKeydown = (event: KeyboardEvent) => {
  if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
    event.preventDefault();
    inputRef.value?.focus();
    isDropdownOpen.value = true;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
  window.addEventListener('keydown', handleGlobalKeydown);
  // The sheet opens straight into typing, with the panel already showing recent searches.
  if (props.autofocus) {
    nextTick(() => {
      inputRef.value?.focus();
      isDropdownOpen.value = true;
    });
  }
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
  window.removeEventListener('keydown', handleGlobalKeydown);
  if (searchTimeout) clearTimeout(searchTimeout);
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
</style>
