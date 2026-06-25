<template>
  <div class="relative flex flex-col p-3 md:p-4 gap-3 select-none h-full overflow-hidden">

    <!-- Loading State Overlay (Only on reload/sidebar fetch) -->
    <LoadingState :is-visible="isLoading" message="Loading conversations..." />

    <!-- Breadcrumb Header (hidden when a conversation is open to maximize chat space) -->
    <header class="space-y-4 shrink-0" v-if="!activeConversation">
      <nav aria-label="Breadcrumb">
        <ol class="flex items-center gap-2 text-xs md:text-sm">
          <li>
            <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-650 transition-colors">
              <i class="mdi mdi-home text-base"></i>
            </a>
          </li>
          <li class="text-slate-300 dark:text-slate-655">/</li>
          <li>
            <span class="text-slate-450 dark:text-slate-500 uppercase font-black tracking-wider text-[9.5px]">Employee's
              Access</span>
          </li>
          <li class="text-slate-300 dark:text-slate-655">/</li>
          <li>
            <span
              class="text-slate-800 dark:text-slate-200 font-extrabold uppercase tracking-wider text-[9.5px]">Messages &
              Chat</span>
          </li>
        </ol>
      </nav>

      <!-- Page title & Role Switcher Simulator -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-xl md:text-2xl font-black text-slate-800 dark:text-white tracking-tight">Messages &
            Communication</h1>
          <p class="text-xs text-slate-450 mt-1">Coordinate with department channels, consult the AI HR Assistant, and
            message team members.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
          <!-- Role Simulation selector -->
          <div
            class="flex items-center gap-2 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xs">
            <span class="text-[10px] font-black uppercase text-slate-400 dark:text-slate-500">Preview Role:</span>
            <select v-model="activeRole"
              class="text-xs font-bold text-teal-600 dark:text-teal-400 bg-transparent border-none outline-none cursor-pointer">
              <option value="employee">Employee</option>
              <option value="manager">Manager</option>
              <option value="hr">HR Specialist</option>
              <option value="timekeeping">Timekeeper</option>
              <option value="payroll">Payroll Specialist</option>
              <option value="admin">Administrator</option>
            </select>
          </div>

          <button @click="showNewMessageModal = true"
            class="px-4 py-2.5 bg-teal-500 hover:bg-teal-600 text-white rounded-xl text-xs font-bold transition-all cursor-pointer flex items-center gap-1.5 shadow-sm transform hover:-translate-y-0.5 active:translate-y-0">
            <i class="mdi mdi-plus text-sm"></i> New Conversation
          </button>
        </div>
      </div>
    </header>

    <!-- Main Responsive Grid Layout (Conversations Sidebar, Active Chat port, Right Panels) -->
    <div class="flex-1 min-h-0 grid grid-cols-1 xl:grid-cols-12 xl:grid-rows-1 gap-4">

      <!-- Left Panel: Conversations Directory (4 Cols on large screen) -->
      <div
        class="col-span-12 xl:col-span-3 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm space-y-4 flex flex-col min-h-0 h-full overflow-hidden"
        :class="{ 'hidden xl:flex': activeConversation }">
        <!-- Search bar -->
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input v-model="searchQuery" type="text" placeholder="Search chats..."
            class="w-full pl-9 pr-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-teal-500 transition-all duration-300" />
        </div>

        <!-- Sidebar Lists: Grouped by type -->
        <div class="grow overflow-y-auto pr-1 scrollbar space-y-5">
          <template v-if="filteredConversations.length > 0">
            <!-- Announcements Channel -->
            <div v-if="announcementsList.length > 0" class="space-y-2">
              <div class="flex items-center justify-between px-1">
                <span class="text-[9px] font-black uppercase text-slate-455 tracking-wider flex items-center gap-1">
                  <i class="fas fa-bullhorn text-teal-500"></i> Announcements
                </span>
                <span class="h-1.5 w-1.5 rounded-full bg-teal-500" v-if="announcementsList.some(a => a.unread)"></span>
              </div>
              <div class="space-y-1">
                <div v-for="conv in announcementsList" :key="conv.id" @click="selectConversation(conv)"
                  class="p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 select-none"
                  :class="activeConversation?.id === conv.id
                    ? 'border-teal-500 bg-teal-500/5 dark:bg-teal-500/10'
                    : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50'">
                  <div
                    class="w-8 h-8 rounded-lg bg-teal-100 dark:bg-teal-950/50 flex items-center justify-center text-teal-650 dark:text-teal-400 shrink-0 text-sm font-bold shadow-xs">
                    📢
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate"
                        :class="{ 'text-teal-600 dark:text-teal-400 font-extrabold': conv.unread }">
                        {{ conv.name }}
                      </span>
                      <span class="text-[8.5px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time }}</span>
                    </div>
                    <p class="text-[10.5px] text-slate-450 dark:text-slate-400 truncate mt-0.5">{{ conv.lastMessage }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Department Channels -->
            <div v-if="channelsList.length > 0" class="space-y-2">
              <label class="block text-[9px] font-black uppercase text-slate-455 tracking-wider px-1">
                <i class="fas fa-hashtag text-slate-400"></i> Department Channels
              </label>
              <div class="space-y-1">
                <div v-for="conv in channelsList" :key="conv.id" @click="selectConversation(conv)"
                  class="p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 select-none"
                  :class="activeConversation?.id === conv.id
                    ? 'border-teal-500 bg-teal-500/5 dark:bg-teal-500/10'
                    : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50'">
                  <div
                    class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 shrink-0 text-xs font-black">
                    #
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate"
                        :class="{ 'text-teal-600 dark:text-teal-400 font-extrabold': conv.unread }">
                        {{ conv.name }}
                      </span>
                      <span class="text-[8.5px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time }}</span>
                    </div>
                    <p class="text-[10.5px] text-slate-455 dark:text-slate-400 truncate mt-0.5">{{ conv.lastMessage }}
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Direct Messages -->
            <div v-if="dmsList.length > 0" class="space-y-2">
              <label class="block text-[9px] font-black uppercase text-slate-455 tracking-wider px-1">
                <i class="fas fa-user-friends text-slate-400"></i> Direct Messages
              </label>
              <div class="space-y-1">
                <div v-for="conv in dmsList" :key="conv.id" @click="selectConversation(conv)"
                  class="p-2.5 rounded-xl border cursor-pointer transition-all duration-200 flex items-center gap-3 select-none"
                  :class="activeConversation?.id === conv.id
                    ? 'border-teal-500 bg-teal-500/5 dark:bg-teal-500/10'
                    : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-900/50'">
                  <div class="relative shrink-0">
                    <img v-if="conv.avatar" :src="conv.avatar"
                      class="w-8 h-8 rounded-full object-cover shadow-xs border border-slate-200/50 dark:border-slate-700/80" />
                    <div v-else
                      class="w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-[10px] shadow-xs"
                      :class="[getAvatarGradient(getAvatarColor(conv.id))]">
                      {{ getInitials(conv.name) }}
                    </div>
                    <span v-if="conv.online"
                      class="absolute bottom-0 right-0 block h-2 w-2 rounded-full bg-emerald-500 ring-1.5 ring-white dark:ring-slate-800"></span>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between">
                      <span class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate"
                        :class="{ 'text-teal-600 dark:text-teal-400 font-extrabold': conv.unread }">
                        {{ conv.name }}
                      </span>
                      <span class="text-[8.5px] text-slate-400 dark:text-slate-500 shrink-0">{{ conv.time }}</span>
                    </div>
                    <p class="text-[10.5px] text-slate-455 dark:text-slate-400 truncate mt-0.5">
                      <span v-if="conv.lastMessageSent" class="mr-1">
                        <i class="fas fa-check text-[9px] text-teal-500"></i>
                      </span>
                      {{ conv.lastMessage || 'Start messaging' }}
                    </p>
                  </div>
                  <div v-if="conv.unreadCount > 0"
                    class="flex h-4 min-w-4 items-center justify-center rounded-full bg-teal-500 px-1 text-[8.5px] font-black text-white">
                    {{ conv.unreadCount }}
                  </div>
                </div>
              </div>
            </div>
          </template>
          <div v-else class="text-center py-12 text-slate-455">
            <i class="mdi mdi-account-search text-3xl opacity-35"></i>
            <p class="font-bold mt-1 uppercase text-[9px] tracking-wider">No matching chats</p>
          </div>
        </div>
      </div>

      <!-- Center Chat & Right Panels Container (9 Cols) -->
      <div v-if="activeConversation"
        class="col-span-12 xl:col-span-9 grid grid-cols-1 lg:grid-cols-12 lg:grid-rows-1 gap-4 min-h-0 h-full"
        :class="{ 'hidden xl:grid': !activeConversation }">

        <!-- Chat Area (Left: 8 Cols inside the 9-col container when sidebars are open, else 12) -->
        <div
          class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm flex flex-col h-full"
          :class="[showTicketPanel ? 'col-span-12 lg:col-span-8' : 'col-span-12']">
          <!-- Chat Header -->
          <div
            class="px-2 py-2 border-b border-slate-100 dark:border-slate-850 pb-3 flex items-center justify-between z-10">
            <div class="flex items-center gap-3">
              <!-- Mobile Back Button -->
              <button @click="activeConversation = null"
                class="xl:hidden text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 p-1.5 -ml-1 rounded-xl">
                <i class="fas fa-chevron-left text-base"></i>
              </button>

              <div class="relative cursor-pointer" @click="viewEmployeeProfile(activeConversation.id)">
                <img v-if="activeConversation.avatar" :src="activeConversation.avatar"
                  class="w-10 h-10 rounded-full object-cover shadow-xs border border-slate-200/50 dark:border-slate-700/80 hover:opacity-90 transition-opacity" />
                <div v-else
                  class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-xs hover:opacity-90 transition-opacity"
                  :class="[getAvatarGradient(getAvatarColor(activeConversation.id))]">
                  {{ getInitials(activeConversation.name) }}
                </div>
                <span v-if="activeConversation.online"
                  class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-800"></span>
              </div>
              <div class="cursor-pointer" @click="viewEmployeeProfile(activeConversation.id)">
                <h3
                  class="text-xs md:text-sm font-black text-slate-850 dark:text-slate-100 leading-tight flex items-center gap-1.5">
                  {{ activeConversation.name }}
                  <span
                    class="px-1.5 py-0.5 bg-slate-100 dark:bg-slate-700 text-[8.5px] font-bold text-slate-500 dark:text-slate-350 rounded-md"
                    v-if="activeConversation.jobTitle">
                    {{ activeConversation.jobTitle }}
                  </span>
                </h3>
                <span class="text-[9.5px] text-slate-450 flex items-center gap-1.5 mt-0.5">
                  <span v-if="activeConversation.online" class="flex h-1.5 w-1.5 relative">
                    <span
                      class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                  </span>
                  {{ activeConversation.online ? 'Active Now' : 'Offline' }}
                  <span v-if="activeConversation.description" class="text-slate-400 dark:text-slate-500">• {{
                    activeConversation.description }}</span>
                </span>
              </div>
            </div>

            <!-- Header Action Controls -->
            <div class="flex items-center gap-1">
              <button @click="mockAction('Audio Call')"
                class="text-slate-450 dark:text-slate-400 hover:text-teal-500 p-2 rounded-xl transition-all"
                title="Voice Call">
                <i class="fas fa-phone text-xs md:text-sm"></i>
              </button>
              <button @click="mockAction('Video Call')"
                class="text-slate-450 dark:text-slate-400 hover:text-teal-500 p-2 rounded-xl transition-all"
                title="Video Call">
                <i class="fas fa-video text-xs md:text-sm"></i>
              </button>

              <div class="w-px h-5 bg-slate-200 dark:bg-slate-700 mx-1"></div>

              <!-- Associated Ticket Tab indicator -->
              <button v-if="activeLinkedTicket" @click="showTicketPanel = !showTicketPanel"
                class="px-2.5 py-1 text-[10px] font-black rounded-lg border flex items-center gap-1.5 transition-all"
                :class="showTicketPanel
                  ? 'bg-teal-50 border-teal-200 text-teal-650 dark:bg-teal-950/20 dark:border-teal-800 dark:text-teal-400'
                  : 'bg-white border-slate-200 text-slate-550 dark:bg-slate-900 dark:border-slate-750 dark:text-slate-400 hover:border-teal-400'">
                <i class="fas fa-ticket-alt"></i> Ticket Linked
              </button>
            </div>
          </div>

          <!-- Messages Body Area -->
          <div ref="chatContainerRef"
            class="grow overflow-y-auto py-4 px-2 bg-slate-50/20 dark:bg-slate-900/10 pr-1 scrollbar flex flex-col gap-4">
            <!-- Loading Skeleton State -->
            <template v-if="isMessagesLoading">
              <div v-for="n in 4" :key="n" class="flex gap-3 max-w-[85%] md:max-w-[70%] animate-pulse"
                :class="[n % 2 === 0 ? 'self-end' : 'self-start']">
                <!-- Avatar skeleton for colleague messages -->
                <div v-if="n % 2 !== 0" class="w-8 h-8 rounded-full bg-slate-200 dark:bg-slate-700 shrink-0"></div>
                <!-- Bubble skeleton -->
                <div class="flex-1 flex flex-col gap-1.5" :class="[n % 2 === 0 ? 'items-end' : 'items-start']">
                  <div class="h-9 rounded-2xl bg-slate-200 dark:bg-slate-700"
                    :style="{ width: n % 2 === 0 ? '160px' : '220px' }"></div>
                  <div class="h-3 w-12 rounded bg-slate-150 dark:bg-slate-800"></div>
                </div>
              </div>
            </template>

            <!-- Message List -->
            <template v-else-if="chatMessages.length > 0">
              <div v-for="msg in chatMessages" :key="msg.id"
                class="relative flex gap-3 max-w-[85%] md:max-w-[70%] group animate-fade-in"
                :class="[msg.isSent ? 'self-end' : 'self-start']">

                <!-- Sender Profile Picture Avatar (Colleague Only) -->
                <div v-if="!msg.isSent" class="shrink-0 flex items-end mb-5">
                  <img v-if="msg.senderAvatar" :src="msg.senderAvatar"
                    class="w-8 h-8 rounded-full object-cover shadow-xs border border-slate-200/50 dark:border-slate-700/80 cursor-pointer hover:opacity-90 transition-opacity"
                    :title="msg.sender"
                    @click="viewEmployeeProfile(msg.senderId)" />
                  <div v-else
                    class="w-8 h-8 rounded-full flex items-center justify-center text-white font-black text-[10px] shadow-xs cursor-pointer hover:opacity-90 transition-opacity"
                    :class="[getAvatarGradient(getAvatarColor(msg.senderId))]"
                    :title="msg.sender"
                    @click="viewEmployeeProfile(msg.senderId)">
                    {{ getInitials(msg.sender) }}
                  </div>
                </div>

                <!-- Message Content Bubble -->
                <div class="flex-1 flex flex-col min-w-0" :class="[msg.isSent ? 'items-end' : 'items-start']">
                  <!-- Reply context header -->
                  <div v-if="msg.replyTo"
                    class="flex items-center gap-1.5 text-[9.5px] text-slate-400 dark:text-slate-500 mb-1 px-2 cursor-pointer hover:underline max-w-full">
                    <i class="fas fa-reply text-[8px] transform rotate-180 shrink-0"></i>
                    <span class="truncate max-w-[220px] md:max-w-[320px]">You replied to: "{{ msg.replyTo.text || 'Attachment' }}"</span>
                  </div>

                  <!-- Message container + Hover actions context bar -->
                  <div class="relative max-w-full">
                    <div class="px-4 py-2.5 rounded-2xl shadow-xs text-xs md:text-sm leading-relaxed break-words" :class="[
                      msg.isSent
                        ? 'bg-teal-500 text-white rounded-tr-none'
                        : 'bg-white dark:bg-slate-800 border border-slate-200/50 dark:border-slate-700/80 text-slate-850 dark:text-slate-200 rounded-tl-none',
                      msg.isDeleted ? 'italic text-slate-400 dark:text-slate-555 bg-slate-100 dark:bg-slate-900' : ''
                    ]">
                      <!-- Sender name for group channels -->
                      <span v-if="!msg.isSent && activeConversation.type !== 'dm'"
                        class="block text-[8.5px] font-black uppercase tracking-wider text-teal-650 dark:text-teal-400 mb-1">
                        {{ msg.sender }}
                      </span>

                      <!-- Message content -->
                      <p class="whitespace-pre-line break-words">{{ msg.text }}</p>

                      <!-- Linked HR Ticket card -->
                      <div v-if="msg.linkedTicket"
                        class="mt-3 p-3 rounded-xl border flex items-center justify-between gap-3 text-left transition-all"
                        :class="[
                          msg.isSent
                            ? 'bg-teal-600/50 border-teal-400 text-white'
                            : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-250'
                        ]">
                        <div class="min-w-0">
                          <div class="flex items-center gap-2">
                            <span
                              class="text-[9.5px] font-extrabold uppercase bg-white/20 dark:bg-black/20 px-1.5 py-0.5 rounded">
                              {{ msg.linkedTicket.type.toUpperCase() }}
                            </span>
                            <span class="text-[10.5px] font-black tracking-tight">{{ msg.linkedTicket.id }}</span>
                          </div>
                          <p class="text-[11px] font-bold truncate mt-1">{{ msg.linkedTicket.title }}</p>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black uppercase text-white shadow-xs shrink-0"
                          :class="{
                            'bg-amber-500': msg.linkedTicket.statusColor === 'amber',
                            'bg-emerald-500': msg.linkedTicket.statusColor === 'green',
                            'bg-blue-500': msg.linkedTicket.statusColor === 'blue'
                          }">
                          {{ msg.linkedTicket.status }}
                        </span>
                      </div>

                      <!-- Attachments preview -->
                      <div v-if="msg.attachments && msg.attachments.length > 0" class="mt-2.5 space-y-1.5">
                        <div v-for="(file, fIdx) in msg.attachments" :key="fIdx"
                          class="flex items-center justify-between gap-3 p-2 rounded-xl text-left border"
                          :class="msg.isSent
                            ? 'bg-teal-600/30 border-teal-400/55 text-white'
                            : 'bg-slate-50 dark:bg-slate-900 border-slate-150 dark:border-slate-750 text-slate-800 dark:text-slate-200'">
                          <div class="flex items-center gap-2 min-w-0">
                            <i class="text-base text-teal-200 dark:text-teal-400 shrink-0" :class="{
                              'far fa-file-pdf': file.type === 'pdf',
                              'far fa-file-excel': file.type === 'excel',
                              'far fa-file-image': file.type === 'image'
                            }"></i>
                            <div class="min-w-0">
                              <p class="text-[11px] font-bold truncate max-w-[150px]">{{ file.name }}</p>
                              <span class="text-[9.5px] opacity-75">{{ file.size }}</span>
                            </div>
                          </div>
                          <button @click="mockAction('Download file')"
                            class="p-1 text-slate-200 dark:text-slate-400 hover:text-white dark:hover:text-white rounded transition-colors">
                            <i class="fas fa-download text-xs"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                    <!-- Hover Floating Options Menu -->
                    <div v-if="!msg.isDeleted"
                      class="absolute -top-3.5 right-2 opacity-0 group-hover:opacity-100 flex items-center gap-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm rounded-xl py-0.5 px-1.5 transition-opacity duration-200 z-20">
                      <button v-for="emoji in ['👍', '❤️', '🔥']" :key="emoji" @click="toggleReaction(msg.id, emoji)"
                        class="hover:bg-slate-50 dark:hover:bg-slate-700 p-1 text-xs rounded transition-colors">
                        {{ emoji }}
                      </button>
                      <div class="w-px h-3 bg-slate-200 dark:bg-slate-700 mx-0.5"></div>
                      <button @click="replyingTo = msg"
                        class="hover:bg-slate-50 dark:hover:bg-slate-700 p-1 text-[10px] text-slate-500 dark:text-slate-400 rounded transition-colors"
                        title="Reply">
                        <i class="fas fa-reply"></i>
                      </button>
                      <button v-if="msg.isSent" @click="editingMessage = msg; messageInput = msg.text"
                        class="hover:bg-slate-50 dark:hover:bg-slate-700 p-1 text-[10px] text-slate-500 dark:text-slate-400 rounded transition-colors"
                        title="Edit">
                        <i class="fas fa-edit"></i>
                      </button>
                      <button @click="forwardMessage(msg.text)"
                        class="hover:bg-slate-50 dark:hover:bg-slate-700 p-1 text-[10px] text-slate-500 dark:text-slate-400 rounded transition-colors"
                        title="Forward">
                        <i class="fas fa-share"></i>
                      </button>
                      <button v-if="msg.isSent" @click="deleteMessage(msg.id)"
                        class="hover:bg-slate-50 dark:hover:bg-slate-700 p-1 text-[10px] text-rose-500 rounded transition-colors"
                        title="Delete">
                        <i class="fas fa-trash-alt"></i>
                      </button>
                    </div>
                  </div>

                  <!-- Message footer: Timestamp + Read receipts + Reactions list -->
                  <div class="flex flex-col mt-1 px-1 gap-1" :class="[msg.isSent ? 'items-end' : 'items-start']">
                    <!-- Reactions Pills display -->
                    <div v-if="msg.reactions && msg.reactions.length > 0" class="flex flex-wrap gap-1">
                      <button v-for="rx in msg.reactions" :key="rx.emoji" @click="toggleReaction(msg.id, rx.emoji)"
                        class="flex items-center gap-1.5 px-2 py-0.5 rounded-full border text-[10px] font-bold tracking-tight shadow-xs transition-colors"
                        :class="[
                          rx.userReacted
                            ? 'bg-teal-50 border-teal-350 text-teal-650 dark:bg-teal-950/20 dark:border-teal-800 dark:text-teal-400'
                            : 'bg-white border-slate-200 dark:bg-slate-800 dark:border-slate-700 text-slate-600 dark:text-slate-300'
                        ]">
                        <span>{{ rx.emoji }}</span>
                        <span>{{ rx.count }}</span>
                      </button>
                    </div>

                    <div class="flex items-center gap-1.5">
                      <span class="text-[9px] text-slate-400 dark:text-slate-500 tracking-wider">
                        {{ msg.time }} <span v-if="msg.edited" class="italic opacity-80">(edited)</span>
                      </span>
                      <span v-if="msg.isSent" class="text-[9px]">
                        <i class="fas fa-check-double text-slate-350 dark:text-slate-600"
                          :class="{ 'text-teal-500!': msg.read }"></i>
                      </span>
                    </div>
                  </div>
                </div>

              </div>
            </template>

            <!-- Empty State -->
            <template v-else>
              <div class="flex flex-col items-center justify-center grow py-12 text-center select-none opacity-60">
                <div class="w-16 h-16 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-teal-500 mb-3 animate-bounce">
                  <i class="fas fa-paper-plane text-xl"></i>
                </div>
                <h4 class="text-xs font-black uppercase tracking-wider text-slate-700 dark:text-slate-200">No Messages Yet</h4>
                <p class="text-[10.5px] text-slate-455 mt-1 max-w-[250px]">Send a greeting to start the conversation with {{ activeConversation.name }}.</p>
              </div>
            </template>

            <!-- Typing Indicator Animation -->
            <div v-if="isTyping" class="self-start flex flex-col max-w-[70%] items-start">
              <div
                class="px-4 py-2.5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/55 dark:border-slate-700/80 rounded-tl-none flex items-center gap-1 shadow-xs">
                <span
                  class="text-[10px] font-extrabold text-slate-455 dark:text-slate-400 uppercase tracking-wide mr-1.5">{{
                  activeConversation.type === 'dm' ? activeConversation.name : typingUser }} is typing</span>
                <div class="typing-dot"></div>
                <div class="typing-dot delay-150"></div>
                <div class="typing-dot delay-300"></div>
              </div>
            </div>
          </div>

          <!-- Composer reply header if replying -->
          <div v-if="replyingTo"
            class="px-4 py-2 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
            <div class="flex items-center gap-1.5 truncate">
              <i class="fas fa-reply text-[10px] text-teal-500"></i>
              <span class="font-bold">Replying to {{ replyingTo.sender }}:</span>
              <span class="truncate italic opacity-85">"{{ replyingTo.text || 'File attachment' }}"</span>
            </div>
            <button @click="replyingTo = null"
              class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5">
              <i class="fas fa-times-circle"></i>
            </button>
          </div>

          <!-- Composer editing header if editing -->
          <div v-if="editingMessage"
            class="px-4 py-2 border-t border-slate-100 dark:border-slate-800 bg-amber-50 dark:bg-amber-950/20 flex items-center justify-between text-xs text-amber-700 dark:text-amber-400">
            <div class="flex items-center gap-1.5 truncate">
              <i class="fas fa-edit text-[10px]"></i>
              <span class="font-bold">Editing Message...</span>
            </div>
            <button @click="editingMessage = null; messageInput = ''"
              class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5">
              <i class="fas fa-times-circle"></i>
            </button>
          </div>

          <!-- Draft Files Previews list in Composer -->
          <div v-if="attachments.length > 0"
            class="px-4 py-2 bg-slate-50 dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-2">
            <div v-for="file in attachments" :key="file.id"
              class="flex items-center gap-2 bg-white dark:bg-slate-850 px-2 py-1 rounded-lg border border-slate-200 dark:border-slate-700 text-[10.5px] font-bold">
              <i class="text-teal-500" :class="{
                'far fa-file-pdf': file.type === 'pdf',
                'far fa-file-excel': file.type === 'excel',
                'far fa-file-image': file.type === 'image'
              }"></i>
              <span class="max-w-[120px] truncate">{{ file.name }}</span>
              <button @click="removeAttachment(file.id)" class="text-rose-500 hover:text-rose-700 shrink-0">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>

          <!-- Bottom Text Composer Input Panel -->
          <div
            class="p-2.5 border-t border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-800 flex flex-col gap-2 relative">
            <!-- Mention Dropdown Overlay -->
            <div v-if="showMentionDropdown"
              class="absolute bottom-full left-4 mb-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg w-52 max-h-48 overflow-y-auto z-35 p-1">
              <p
                class="text-[8.5px] font-black uppercase text-slate-400 dark:text-slate-500 p-1.5 border-b border-slate-100 dark:border-slate-700/50 mb-1">
                Mention Employee</p>
              <button v-for="user in recipients.filter(r => !r.isChannel)" :key="user.id"
                @click="messageInput += `${user.name} `; showMentionDropdown = false;"
                class="w-full text-left px-2.5 py-1.5 text-xs rounded-lg hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-300 font-bold transition-all">
                @{{ user.name }}
              </button>
            </div>

            <!-- Composer Actions drawer/popups list -->
            <div class="flex items-center justify-between px-1">
              <div class="flex items-center gap-1">
                <!-- Emoji trigger -->
                <div class="relative">
                  <button @click="showEmojiPicker = !showEmojiPicker; showTemplatePicker = false;"
                    class="text-slate-450 hover:text-teal-500 p-1.5 rounded-xl transition-all" title="Insert Emoji">
                    <i class="fas fa-smile text-base"></i>
                  </button>
                  <!-- Emoji list mini popup -->
                  <div v-if="showEmojiPicker"
                    class="absolute bottom-full left-0 mb-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg p-2 grid grid-cols-5 gap-1 w-44 z-30">
                    <button v-for="emoji in ['😊', '👍', '❤️', '🔥', '🎉', '😂', '😮', '🙌', '👏', '💡']" :key="emoji"
                      @click="injectEmoji(emoji)"
                      class="hover:bg-slate-100 dark:hover:bg-slate-755 text-sm p-1 rounded transition-colors">
                      {{ emoji }}
                    </button>
                  </div>
                </div>

                <!-- Attachment trigger -->
                <div class="relative flex items-center">
                  <button @click="addMockAttachment('pdf')"
                    class="text-slate-450 hover:text-teal-500 p-1.5 rounded-xl transition-all"
                    title="Attach PDF Document">
                    <i class="far fa-file-pdf text-base"></i>
                  </button>
                  <button @click="addMockAttachment('image')"
                    class="text-slate-450 hover:text-teal-500 p-1.5 rounded-xl transition-all" title="Attach Image">
                    <i class="far fa-image text-base"></i>
                  </button>
                  <button @click="addMockAttachment('excel')"
                    class="text-slate-450 hover:text-teal-500 p-1.5 rounded-xl transition-all"
                    title="Attach Spreadsheet">
                    <i class="far fa-file-excel text-base"></i>
                  </button>
                </div>

                <!-- Mentions trigger -->
                <button @click="showMentionDropdown = !showMentionDropdown"
                  class="text-slate-450 hover:text-teal-500 p-1.5 rounded-xl transition-all text-xs font-black uppercase tracking-wider"
                  title="Mention">
                  <i class="fas fa-at text-base"></i>
                </button>

                <!-- HR Templates dropdown trigger -->
                <div class="relative">
                  <button @click="showTemplatePicker = !showTemplatePicker; showEmojiPicker = false;"
                    class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 dark:bg-slate-750 dark:hover:bg-slate-700 text-slate-650 dark:text-slate-200 rounded-lg text-[9.5px] font-black uppercase tracking-wider flex items-center gap-1 transition-all">
                    <i class="fas fa-file-alt"></i> HR Templates
                  </button>
                  <div v-if="showTemplatePicker"
                    class="absolute bottom-full left-0 mb-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-lg w-56 z-30 p-1.5 divide-y divide-slate-100 dark:divide-slate-700/50">
                    <p class="text-[8.5px] font-black uppercase text-slate-400 dark:text-slate-500 p-1.5">Select HR Form
                      Template</p>
                    <button @click="injectTemplate('leave')"
                      class="w-full text-left px-2.5 py-1.5 text-[10.5px] hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-350 font-bold block">
                      Leave Status Check
                    </button>
                    <button @click="injectTemplate('overtime')"
                      class="w-full text-left px-2.5 py-1.5 text-[10.5px] hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-350 font-bold block">
                      Overtime Log Clarification
                    </button>
                    <button @click="injectTemplate('payroll')"
                      class="w-full text-left px-2.5 py-1.5 text-[10.5px] hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-350 font-bold block">
                      Payroll Dispute Draft
                    </button>
                    <button @click="injectTemplate('attendance')"
                      class="w-full text-left px-2.5 py-1.5 text-[10.5px] hover:bg-slate-50 dark:hover:bg-slate-750 text-slate-700 dark:text-slate-350 font-bold block">
                      Log Correction Inquiry
                    </button>
                  </div>
                </div>
              </div>

              <!-- Read only info tag -->
              <span class="text-[9.5px] text-slate-400 italic" v-if="activeConversation.type === 'announcement'">
                Only Admins can write announcements.
              </span>
            </div>

            <!-- Composer Input Row -->
            <div class="flex items-end gap-2.5 mt-1">
              <!-- Textarea input -->
              <div class="grow relative">
                <textarea v-model="messageInput" @keydown.enter.prevent="handleSend" @input="handleInputWatch" rows="1"
                  :placeholder="isReadOnlyConversation ? 'This channel is read-only for your current role.' : 'Type your message...'"
                  :disabled="isReadOnlyConversation"
                  class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:border-teal-500 max-h-24 md:max-h-32 resize-none disabled:opacity-50 disabled:cursor-not-allowed"
                  ref="textareaRef"></textarea>
              </div>

              <!-- Submit / Voice Record buttons -->
              <div class="pb-0.5">
                <button v-if="!messageInput.trim() && attachments.length === 0" @click="mockAction('Voice Message')"
                  :disabled="isReadOnlyConversation"
                  class="h-9.5 w-9.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-300 flex items-center justify-center transition-all text-xs hover:border-teal-400 disabled:opacity-50"
                  title="Record audio">
                  <i class="fas fa-microphone"></i>
                </button>
                <button v-else @click="handleSend"
                  class="h-9.5 w-9.5 rounded-xl bg-teal-500 hover:bg-teal-600 text-white flex items-center justify-center shadow-xs transition-all text-xs"
                  title="Send message">
                  <i class="fas fa-paper-plane"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Collapsible Panel: Ticket details (4 Cols) -->
        <div v-if="activeConversation && showTicketPanel && activeLinkedTicket"
          class="col-span-12 lg:col-span-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm space-y-4 flex flex-col h-full overflow-y-auto scrollbar">
          <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-750 pb-3">
            <h4
              class="text-xs font-black uppercase text-slate-900 dark:text-white tracking-wider flex items-center gap-1.5">
              <i class="fas fa-ticket-alt text-teal-500"></i> Linked HR Ticket
            </h4>
            <button @click="showTicketPanel = false" class="text-slate-400 hover:text-slate-655 text-sm p-1">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <!-- Ticket card layout -->
          <div class="space-y-4">
            <div class="p-3 bg-slate-50 dark:bg-slate-900 rounded-xl border border-slate-150 dark:border-slate-750">
              <div class="flex items-center justify-between gap-2">
                <span
                  class="text-[9px] font-black uppercase bg-teal-100 text-teal-800 dark:bg-teal-950/40 dark:text-teal-400 px-2 py-0.5 rounded">
                  {{ activeLinkedTicket.type.toUpperCase() }}
                </span>
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ activeLinkedTicket.id }}</span>
              </div>
              <h5 class="text-xs font-extrabold text-slate-800 dark:text-white mt-2 leading-snug">{{
                activeLinkedTicket.title
                }}</h5>
              <div class="flex items-center gap-2 mt-3 text-[10.5px] text-slate-455">
                <span>Status:</span>
                <span class="font-black uppercase text-[9.5px]" :class="{
                  'text-amber-500': activeLinkedTicket.statusColor === 'amber',
                  'text-emerald-500': activeLinkedTicket.statusColor === 'green',
                  'text-blue-500': activeLinkedTicket.statusColor === 'blue'
                }">
                  {{ activeLinkedTicket.status }}
                </span>
              </div>
            </div>

            <!-- Timeline tracker for Ticket -->
            <div class="space-y-3.5 px-2">
              <h6 class="text-[9.5px] font-black uppercase text-slate-400 tracking-wider">Activity History</h6>
              <div class="relative border-l border-slate-200 dark:border-slate-700 pl-4 ml-1.5 space-y-4 text-xs">
                <div class="relative">
                  <span
                    class="absolute -left-[20px] top-0.5 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800"></span>
                  <p class="font-extrabold text-slate-800 dark:text-slate-200">Ticket Created</p>
                  <p class="text-[10px] text-slate-455">Leave request registered in database.</p>
                </div>
                <div class="relative">
                  <span
                    class="absolute -left-[20px] top-0.5 block h-2.5 w-2.5 rounded-full ring-4 ring-white dark:ring-slate-800"
                    :class="[activeLinkedTicket.status === 'Pending Approval' ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500']"></span>
                  <p class="font-extrabold text-slate-800 dark:text-slate-200">Pending Manager Review</p>
                  <p class="text-[10px] text-slate-455">Sent notification to supervisor John Manager.</p>
                </div>
                <div class="relative" v-if="activeLinkedTicket.status === 'Resolved'">
                  <span
                    class="absolute -left-[20px] top-0.5 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-white dark:ring-slate-800"></span>
                  <p class="font-extrabold text-slate-800 dark:text-slate-200">Approved & Resolved</p>
                  <p class="text-[10px] text-slate-455">Deducted from accruals balance.</p>
                </div>
              </div>
            </div>

            <button @click="mockAction('View Portal Ticket')"
              class="w-full py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-650 text-slate-700 dark:text-slate-200 font-bold text-xs rounded-xl transition-all">
              Open Ticket Details
            </button>
          </div>
        </div>

      </div>

      <!-- Right Panel: Elegant Empty State (Shown when no chat selected) -->
      <div v-else
        class="hidden xl:flex xl:col-span-9 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/60 dark:border-slate-700/80 p-4 shadow-sm flex-col items-center justify-center h-full min-h-0 text-center">
        <div
          class="w-20 h-20 rounded-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-teal-500 shadow-xs mb-5 animate-pulse">
          <i class="fas fa-comments text-3xl"></i>
        </div>
        <h3 class="text-xs md:text-sm font-black text-slate-850 dark:text-slate-100 uppercase tracking-wider">Welcome to
          ZentreLink Chat</h3>
        <p class="text-[11px] text-slate-455 max-w-sm mt-2 leading-relaxed">
          Select a channel or direct message from the sidebar directory to start communicating with your team.
        </p>
        <button @click="showNewMessageModal = true"
          class="mt-5 px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-750 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-900 rounded-xl text-xs font-bold transition-all cursor-pointer">
          Start Conversation
        </button>
      </div>

    </div>

    <!-- Employee Profile Preview Modal (Uses the predefined shared modal components) -->
    <Modal v-model:show="showProfileModal" dialogClass="max-w-md">
      <!-- Profile Card Container -->
      <div v-if="selectedProfile" class="overflow-hidden rounded-2xl select-none">
        <!-- Card Header Banner -->
        <div
          class="h-28 bg-linear-to-tr from-teal-500 to-indigo-600 dark:from-teal-650 dark:to-indigo-850 flex items-end p-4 relative">
          <button @click="showProfileModal = false"
            class="absolute top-4 right-4 text-white/80 hover:text-white bg-black/20 hover:bg-black/40 rounded-full p-1.5">
            <i class="mdi mdi-close text-base leading-none"></i>
          </button>
        </div>

        <!-- Card Body Profile -->
        <div class="px-6 pb-6 relative bg-white dark:bg-slate-800">
          <div class="absolute -top-12 left-6">
            <div
              class="w-20 h-20 rounded-full border-4 border-white dark:border-slate-800 shadow-md flex items-center justify-center text-white text-2xl font-black"
              :class="[getAvatarGradient(selectedProfile.avatarColor)]">
              {{ getInitials(selectedProfile.name) }}
            </div>
          </div>

          <div class="pt-10 space-y-5">
            <div>
              <h3 class="text-base font-black text-slate-850 dark:text-white leading-snug">{{ selectedProfile.name }}
              </h3>
              <p class="text-xs text-slate-455 font-bold">{{ selectedProfile.jobTitle }} • <span
                  class="text-teal-600 dark:text-teal-400">{{ selectedProfile.department }}</span></p>
            </div>

            <!-- Profile Info Grid -->
            <div class="grid grid-cols-2 gap-4 py-3 border-y border-slate-100 dark:border-slate-750 text-xs">
              <div>
                <span class="block text-[8.5px] font-black uppercase text-slate-400 tracking-wider mb-0.5">Status</span>
                <span class="font-extrabold text-slate-800 dark:text-slate-200">{{ selectedProfile.employmentStatus
                  }}</span>
              </div>
              <div>
                <span class="block text-[8.5px] font-black uppercase text-slate-400 tracking-wider mb-0.5">Reporting
                  Manager</span>
                <span class="font-extrabold text-slate-850 dark:text-slate-250 truncate block">{{
                  selectedProfile.reportingManager }}</span>
              </div>
              <div>
                <span class="block text-[8.5px] font-black uppercase text-slate-400 tracking-wider mb-0.5">Email</span>
                <span class="font-semibold text-slate-750 dark:text-slate-300 break-all">{{ selectedProfile.email
                  }}</span>
              </div>
              <div>
                <span class="block text-[8.5px] font-black uppercase text-slate-400 tracking-wider mb-0.5">Contact
                  Number</span>
                <span class="font-semibold text-slate-755 dark:text-slate-300">{{ selectedProfile.phone }}</span>
              </div>
            </div>

            <!-- Action buttons in profile -->
            <div class="flex items-center gap-2.5">
              <button @click="showProfileModal = false; mockAction('Start direct message from profile')"
                class="flex-1 py-2 bg-teal-500 hover:bg-teal-650 text-white font-bold text-xs rounded-xl transition-all shadow-xs text-center cursor-pointer">
                Send Message
              </button>
              <button @click="mockAction('View complete profile')"
                class="flex-1 py-2 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 font-bold text-xs rounded-xl transition-all text-center cursor-pointer">
                Full Profile Details
              </button>
            </div>
          </div>
        </div>
      </div>
    </Modal>

    <!-- Global New Message Modal (Uses the predefined shared modal components) -->
    <Modal v-model:show="showNewMessageModal" dialogClass="max-w-md">
      <!-- Header -->
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-850 flex items-center justify-between">
        <h3 class="text-xs md:text-sm font-black uppercase text-slate-900 dark:text-white tracking-wider">New Message
        </h3>
        <button @click="showNewMessageModal = false"
          class="text-slate-400 dark:text-slate-500 hover:text-slate-600 dark:hover:text-slate-300 transition-colors p-1.5 hover:bg-slate-100 dark:hover:bg-slate-850 rounded-lg">
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Search Input -->
      <div class="p-4 bg-slate-50/50 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-850">
        <div class="relative">
          <i class="mdi mdi-magnify absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
          <input type="text" v-model="recipientSearch" placeholder="Search departments or people..."
            class="w-full pl-9 pr-4 py-2 border border-slate-200 dark:border-slate-700 rounded-xl text-xs bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-teal-500 transition-all duration-300" />
        </div>
      </div>

      <!-- Contacts List -->
      <div class="max-h-72 overflow-y-auto divide-y divide-slate-100 dark:divide-slate-800/50 scrollbar p-2">
        <template v-if="filteredRecipients.length > 0">
          <button v-for="recipient in filteredRecipients" :key="recipient.id" @click="startNewConversation(recipient)"
            class="w-full flex items-center gap-3.5 px-4 py-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-all text-left focus:outline-none">
            <div class="relative shrink-0">
              <img v-if="recipient.avatar" :src="recipient.avatar"
                class="w-10 h-10 rounded-full object-cover shadow-sm border border-slate-200/50 dark:border-slate-700/80" />
              <div v-else
                class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-sm"
                :class="[getAvatarGradient(getAvatarColor(recipient.id))]">
                {{ getInitials(recipient.name) }}
              </div>
            </div>
            <div class="min-w-0">
              <h5 class="text-xs md:text-sm font-extrabold text-slate-800 dark:text-slate-200 truncate">
                {{ recipient.name }}
              </h5>
              <span class="text-[10px] text-slate-450 font-medium">
                {{ recipient.department }} <span v-if="recipient.jobTitle">• {{ recipient.jobTitle }}</span>
              </span>
            </div>
          </button>
        </template>

        <div v-else class="text-center py-8 text-slate-550">
          <p class="text-sm font-semibold">No contacts found</p>
        </div>
      </div>

      <!-- Footer -->
      <div
        class="px-6 py-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-end gap-2 bg-slate-50/50 dark:bg-slate-800/20">
        <button @click="showNewMessageModal = false"
          class="px-4 py-2 border border-slate-200 dark:border-slate-700 text-slate-750 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-900 rounded-xl text-xs font-bold transition-all cursor-pointer">
          Cancel
        </button>
      </div>
    </Modal>
  </div>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import Modal from '@/src/components/Modal.vue';
import LoadingState from '@/src/components/LoadingState.vue';
import { useMessages } from '../script/useMessages';
import { useToast } from 'vue-toastification';

const toast = useToast();
const chatContainerRef = ref(null);
const textareaRef = ref(null);

// Import our custom state machine
const {
  conversations,
  activeConversation,
  chatMessages,
  recipients,
  messageInput,
  isLoading,
  isMessagesLoading,
  isTyping,
  typingUser,
  showNewMessageModal,
  searchQuery,
  recipientSearch,
  filteredConversations,
  filteredRecipients,
  channelsList,
  dmsList,
  announcementsList,
  getInitials,
  getAvatarColor,
  selectConversation,
  startNewConversation,
  handleSendMessage,
  fetchConversations,

  // Composer Extensions
  attachments,
  addMockAttachment,
  removeAttachment,
  replyingTo,
  editingMessage,
  showEmojiPicker,
  showTemplatePicker,
  showMentionDropdown,
  injectTemplate,
  injectEmoji,

  // Right collapsible panels
  showTicketPanel,
  activeLinkedTicket,

  // Profile Preview Modal
  showProfileModal,
  selectedProfile,
  viewEmployeeProfile,

  // Messaging actions
  toggleReaction,
  deleteMessage,
  forwardMessage,

  // Role Simulations
  activeRole,
  isReadOnlyConversation,

} = useMessages();

// Gradient color mapper helper for avatars
const getAvatarGradient = (color) => {
  const gradients = {
    purple: 'bg-linear-to-tr from-purple-500 to-indigo-600 dark:from-purple-600 dark:to-indigo-700',
    blue: 'bg-linear-to-tr from-blue-500 to-indigo-600 dark:from-blue-600 dark:to-indigo-700',
    green: 'bg-linear-to-tr from-emerald-400 to-teal-600 dark:from-emerald-500 dark:to-teal-700',
    orange: 'bg-linear-to-tr from-amber-400 to-orange-600 dark:from-amber-500 dark:to-orange-700',
    teal: 'bg-linear-to-tr from-teal-400 to-cyan-600 dark:from-teal-500 dark:to-cyan-700',
    pink: 'bg-linear-to-tr from-pink-400 to-rose-600 dark:from-pink-500 dark:to-rose-700',
    indigo: 'bg-linear-to-tr from-indigo-500 to-violet-700 dark:from-indigo-600 dark:to-violet-800'
  };
  return gradients[color] || gradients.indigo;
};

// Handle @ keys inside composer to show mentions list
const handleInputWatch = () => {
  if (messageInput.value.endsWith('@')) {
    showMentionDropdown.value = true;
  } else if (!messageInput.value.includes('@') || messageInput.value.endsWith(' ')) {
    showMentionDropdown.value = false;
  }
};

// Trigger send actions and adjust height
const handleSend = () => {
  if (!messageInput.value.trim() && attachments.value.length === 0) return;
  handleSendMessage();
  if (textareaRef.value) {
    textareaRef.value.style.height = 'auto';
  }
};

// Auto scroll messages container helper
const scrollMessagesToBottom = () => {
  nextTick(() => {
    if (chatContainerRef.value) {
      chatContainerRef.value.scrollTop = chatContainerRef.value.scrollHeight;
    }
  });
};

// Actions notification mockup helper
const mockAction = (actionName) => {
  toast.info(`${actionName} is currently a preview feature.`, { timeout: 2000 });
};

// Watchers
watch(() => chatMessages.value.length, () => {
  scrollMessagesToBottom();
});

watch(activeConversation, (newVal) => {
  if (newVal) {
    scrollMessagesToBottom();
  }
});

watch(isTyping, (newVal) => {
  if (newVal) {
    scrollMessagesToBottom();
  }
});

// Auto grow textarea height as user types
watch(messageInput, (newVal) => {
  nextTick(() => {
    if (textareaRef.value) {
      textareaRef.value.style.height = 'auto';
      textareaRef.value.style.height = textareaRef.value.scrollHeight + 'px';
    }
  });
});
</script>

<style scoped lang="scss">
/* Thin Custom Scrollbar (Matching FinalPayProcessing list scrollbar style) */
.scrollbar {
  scrollbar-width: thin;
  scrollbar-color: rgba(20, 184, 166, 0.2) transparent;

  &::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }

  &::-webkit-scrollbar-track {
    background: transparent;
  }

  &::-webkit-scrollbar-thumb {
    background: rgba(20, 184, 166, 0.2);
    border-radius: 10px;

    &:hover {
      background: rgba(20, 184, 166, 0.4);
    }
  }
}

/* Hide scrollbar helper */
.scrollbar-none {
  scrollbar-width: none;

  &::-webkit-scrollbar {
    display: none;
  }
}

/* Bouncing Typing Animation dots */
.typing-dot {
  width: 5px;
  height: 5px;
  background-color: rgba(20, 184, 166, 0.6);
  border-radius: 50%;
  animation: bounce 1.4s infinite ease-in-out both;

  &.delay-150 {
    animation-delay: 0.15s;
  }

  &.delay-300 {
    animation-delay: 0.3s;
  }
}

@keyframes bounce {

  0%,
  80%,
  100% {
    transform: scale(0);
  }

  40% {
    transform: scale(1);
  }
}

.markdown-preview {
  p {
    margin-bottom: 4px;

    &:last-child {
      margin-bottom: 0;
    }
  }
}
</style>
