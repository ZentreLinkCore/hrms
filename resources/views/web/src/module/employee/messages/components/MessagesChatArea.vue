<template>
    <div
        class="bg-white dark:bg-slate-800/95 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-sm backdrop-blur-xl ring-1 ring-slate-100 dark:ring-slate-800 flex flex-col h-full">

        <!-- ── Chat Header ─────────────────────────────── -->
        <div
            class="px-4 py-3 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Mobile back -->
                <button @click="$emit('back')"
                    class="xl:hidden inline-flex items-center justify-center w-8 h-8 text-slate-500 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all shrink-0 -ml-1">
                    <i class="mdi mdi-chevron-left text-xl leading-none"></i>
                </button>

                <!-- Avatar -->
                <div class="relative shrink-0 cursor-pointer" @click="$emit('view-profile', activeConversation.id)">
                    <img v-if="activeConversation.avatar" :src="activeConversation.avatar"
                        class="w-10 h-10 rounded-xl object-cover shadow-sm border border-slate-200/50 dark:border-slate-700/80 hover:opacity-90 transition-opacity" />
                    <div v-else
                        class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-xs shadow-sm hover:opacity-90 transition-opacity"
                        :class="getAvatarGradient(getAvatarColor(activeConversation.id))">
                        {{ getInitials(activeConversation.name) }}
                    </div>
                    <span v-if="activeConversation.online"
                        class="absolute -bottom-0.5 -right-0.5 block h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-slate-800 shadow-sm"></span>
                </div>

                <!-- Name + status -->
                <div class="min-w-0 cursor-pointer" @click="$emit('view-profile', activeConversation.id)">
                    <h3
                        class="text-sm font-bold text-slate-900 dark:text-slate-100 leading-tight truncate flex items-center gap-1.5">
                        {{ activeConversation.name }}
                        <span v-if="activeConversation.jobTitle"
                            class="inline-block px-1.5 py-0.5 bg-slate-100 dark:bg-slate-700 text-[8.5px] font-bold text-slate-500 dark:text-slate-400 rounded-md shrink-0">
                            {{ activeConversation.jobTitle }}
                        </span>
                    </h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span v-if="activeConversation.online" class="flex h-1.5 w-1.5 relative shrink-0">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-500"></span>
                        </span>
                        <span class="text-[10px] text-slate-500 dark:text-slate-400">
                            {{ activeConversation.online ? 'Active now' : 'Offline' }}
                            <span v-if="activeConversation.description" class="text-slate-400"> ·
                                {{ activeConversation.description }}</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Header actions -->
            <div class="flex items-center gap-0.5 shrink-0">
                <button @click="$emit('mock-action', 'Audio Call')"
                    class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-teal-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-lg transition-all"
                    title="Voice Call">
                    <i class="mdi mdi-phone-outline text-base leading-none"></i>
                </button>
                <button @click="$emit('mock-action', 'Video Call')"
                    class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-teal-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-lg transition-all"
                    title="Video Call">
                    <i class="mdi mdi-video-outline text-base leading-none"></i>
                </button>
                <div class="w-px h-5 bg-slate-200 dark:bg-slate-700 mx-1"></div>
                <!-- Ticket toggle -->
                <button v-if="activeLinkedTicket" @click="$emit('toggle-ticket-panel')"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-[10px] font-semibold rounded-lg border transition-all"
                    :class="showTicketPanel
                        ? 'bg-teal-50 border-teal-300 text-teal-700 dark:bg-teal-900/20 dark:border-teal-700/50 dark:text-teal-400'
                        : 'bg-white border-slate-200 text-slate-600 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-400 hover:border-teal-400 hover:text-teal-600'">
                    <i class="mdi mdi-ticket-outline text-xs leading-none"></i>
                    Ticket
                </button>
            </div>
        </div>

        <!-- ── Messages Body ───────────────────────────── -->
        <div class="relative flex-1 min-h-0 flex flex-col">
            <!-- Floating earlier messages pill -->
            <transition enter-active-class="transition duration-150 ease-out"
                enter-from-class="opacity-0 -translate-y-2" enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
                <div v-if="isLoadingOlder"
                    class="absolute top-3 left-1/2 -translate-x-1/2 z-20 pointer-events-none">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white dark:bg-slate-800 text-xs text-slate-600 dark:text-slate-300 shadow-md border border-slate-200/80 dark:border-slate-700/80">
                        <i class="mdi mdi-loading mdi-spin text-teal-500 text-sm"></i>
                        <span class="font-medium">Loading earlier messages...</span>
                    </div>
                </div>
            </transition>

            <div ref="chatContainerRef" @scroll="handleScroll"
                class="flex-1 overflow-y-auto px-4 py-5 flex flex-col gap-4 bg-slate-50/30 dark:bg-slate-900/10 scrollbar"
                style="overflow-anchor: none;">

                <!-- Skeleton loaders -->
                <template v-if="isMessagesLoading">
                    <div v-for="n in 5" :key="n" class="flex gap-3 animate-pulse"
                        :class="n % 2 === 0 ? 'justify-end' : 'justify-start'">
                        <div v-if="n % 2 !== 0" class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0"></div>
                        <div class="flex flex-col gap-1.5" :class="n % 2 === 0 ? 'items-end' : 'items-start'">
                            <div class="h-10 rounded-2xl bg-slate-200 dark:bg-slate-700"
                                :style="{ width: n % 2 === 0 ? '150px' : '210px' }"></div>
                            <div class="h-2.5 w-12 rounded bg-slate-150 dark:bg-slate-800"></div>
                        </div>
                    </div>
                </template>

                <!-- Message list -->
                <template v-else-if="chatMessages.length > 0">
                    <div v-for="msg in chatMessages" :key="msg.id" :id="'web-chat-msg-' + msg.id" class="flex gap-2.5 group"
                        :class="msg.isSent ? 'justify-end' : 'justify-start'">

                    <!-- Received avatar -->
                    <div v-if="!msg.isSent" class="shrink-0 flex items-end mb-5">
                        <img v-if="msg.senderAvatar" :src="msg.senderAvatar"
                            class="w-8 h-8 rounded-xl object-cover shadow-sm border border-slate-200/50 dark:border-slate-700/80 cursor-pointer hover:opacity-90 transition-opacity"
                            :title="msg.sender" @click="$emit('view-profile', msg.senderId)" />
                        <div v-else
                            class="w-8 h-8 rounded-xl flex items-center justify-center text-white font-bold text-[10px] shadow-sm cursor-pointer hover:opacity-90 transition-opacity"
                            :class="getAvatarGradient(getAvatarColor(msg.senderId))" :title="msg.sender"
                            @click="$emit('view-profile', msg.senderId)">
                            {{ getInitials(msg.sender) }}
                        </div>
                    </div>

                    <!-- Bubble column -->
                    <div class="flex flex-col max-w-[75%] md:max-w-[65%]"
                        :class="msg.isSent ? 'items-end' : 'items-start'">

                        <!-- Reply quote -->
                        <div v-if="msg.replyTo"
                            class="flex items-center gap-1.5 text-[10px] text-slate-400 dark:text-slate-500 mb-1 px-1">
                            <i class="mdi mdi-reply text-[9px] shrink-0"></i>
                            <span class="truncate max-w-[200px] italic">"{{ msg.replyTo.text || 'Attachment' }}"</span>
                        </div>

                        <!-- Bubble wrapper + hover action bar -->
                        <div class="relative">
                            <!-- Floating hover actions -->
                            <div v-if="!msg.isDeleted"
                                class="absolute -top-8 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-150 flex items-center gap-0.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-lg rounded-xl py-1 px-1.5"
                                :class="msg.isSent ? 'right-0' : 'left-0'">
                                <button v-for="emoji in ['👍', '❤️', '🔥']" :key="emoji"
                                    @click="$emit('toggle-reaction', msg.id, emoji)"
                                    class="hover:bg-slate-100 dark:hover:bg-slate-700 p-1 text-sm rounded-lg transition-colors leading-none">
                                    {{ emoji }}
                                </button>
                                <div class="w-px h-4 bg-slate-200 dark:bg-slate-700 mx-0.5"></div>
                                <button @click="$emit('reply-to', msg)"
                                    class="inline-flex items-center justify-center w-6 h-6 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 rounded-lg transition-colors"
                                    title="Reply">
                                    <i class="mdi mdi-reply text-sm leading-none"></i>
                                </button>
                                <button v-if="msg.isSent" @click="$emit('edit-message', msg)"
                                    class="inline-flex items-center justify-center w-6 h-6 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 rounded-lg transition-colors"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline text-sm leading-none"></i>
                                </button>
                                <button @click="$emit('forward-message', msg.text)"
                                    class="inline-flex items-center justify-center w-6 h-6 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-500 dark:text-slate-400 rounded-lg transition-colors"
                                    title="Forward">
                                    <i class="mdi mdi-share-outline text-sm leading-none"></i>
                                </button>
                                <button v-if="msg.isSent" @click="$emit('delete-message', msg.id)"
                                    class="inline-flex items-center justify-center w-6 h-6 hover:bg-rose-50 dark:hover:bg-rose-900/30 text-rose-500 rounded-lg transition-colors"
                                    title="Delete">
                                    <i class="mdi mdi-trash-can-outline text-sm leading-none"></i>
                                </button>
                            </div>

                            <!-- Bubble -->
                            <div class="px-3.5 py-2.5 rounded-2xl text-sm leading-relaxed break-words shadow-sm" :class="[
                                msg.isDeleted
                                    ? 'bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-400 italic'
                                    : msg.isSent
                                        ? 'bg-linear-to-br from-teal-500 to-teal-600 text-white rounded-tr-sm'
                                        : 'bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 text-slate-800 dark:text-slate-100 rounded-tl-sm',
                            ]">
                                <!-- Group channel sender name -->
                                <span v-if="!msg.isSent && activeConversation.type !== 'dm'"
                                    class="block text-[9px] font-bold uppercase tracking-wider text-teal-600 dark:text-teal-400 mb-1.5">
                                    {{ msg.sender }}
                                </span>

                                <!-- Message text -->
                                <p class="whitespace-pre-line">{{ msg.text }}</p>

                                <!-- Linked ticket card -->
                                <div v-if="msg.linkedTicket"
                                    class="mt-3 p-2.5 rounded-xl border flex items-center justify-between gap-3" :class="msg.isSent
                                        ? 'bg-teal-600/40 border-teal-400/50'
                                        : 'bg-slate-50 dark:bg-slate-900 border-slate-200 dark:border-slate-700'">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 mb-1">
                                            <span
                                                class="text-[9px] font-bold uppercase bg-white/20 dark:bg-black/20 px-1.5 py-0.5 rounded">
                                                {{ msg.linkedTicket.type.toUpperCase() }}
                                            </span>
                                            <span class="text-[10px] font-bold">{{ msg.linkedTicket.id }}</span>
                                        </div>
                                        <p class="text-[11px] font-semibold truncate">{{ msg.linkedTicket.title }}</p>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase text-white shrink-0"
                                        :class="{
                                            'bg-amber-500': msg.linkedTicket.statusColor === 'amber',
                                            'bg-emerald-500': msg.linkedTicket.statusColor === 'green',
                                            'bg-blue-500': msg.linkedTicket.statusColor === 'blue',
                                        }">
                                        {{ msg.linkedTicket.status }}
                                    </span>
                                </div>

                                <!-- Attachments -->
                                <div v-if="msg.attachments?.length > 0" class="mt-2 space-y-1.5">
                                    <div v-for="(file, fIdx) in msg.attachments" :key="fIdx"
                                        class="flex items-center justify-between gap-2 p-2 rounded-xl border" :class="msg.isSent
                                            ? 'bg-teal-600/30 border-teal-400/40'
                                            : 'bg-slate-50 dark:bg-slate-900 border-slate-150 dark:border-slate-700'">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <i class="text-base shrink-0" :class="{
                                                'mdi mdi-file-pdf-box text-rose-400': file.type === 'pdf',
                                                'mdi mdi-microsoft-excel text-emerald-400': file.type === 'excel',
                                                'mdi mdi-image text-blue-400': file.type === 'image',
                                            }"></i>
                                            <div class="min-w-0">
                                                <p class="text-[11px] font-semibold truncate max-w-[140px]">
                                                    {{ file.name }}
                                                </p>
                                                <span class="text-[9px] opacity-70">{{ file.size }}</span>
                                            </div>
                                        </div>
                                        <button @click="$emit('mock-action', 'Download file')"
                                            class="p-1 rounded-lg transition-colors opacity-60 hover:opacity-100">
                                            <i class="mdi mdi-download text-sm leading-none"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer: reactions + timestamp + read receipt -->
                        <div class="flex flex-col mt-1 px-0.5 gap-1" :class="msg.isSent ? 'items-end' : 'items-start'">
                            <div v-if="msg.reactions?.length > 0" class="flex flex-wrap gap-1">
                                <div v-for="rx in msg.reactions" :key="rx.emoji" class="relative group/rx">
                                    <!-- Reactor tooltip (shown on hover) -->
                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1.5 z-30 pointer-events-none
                                               opacity-0 group-hover/rx:opacity-100 transition-opacity duration-150
                                               whitespace-nowrap">
                                        <div class="bg-slate-900 dark:bg-slate-950 text-white text-[10px] font-semibold
                                                    px-2 py-1 rounded-lg shadow-xl border border-slate-700/60
                                                    flex items-center gap-1">
                                            <span class="text-sm leading-none">{{ rx.emoji }}</span>
                                            <span class="text-slate-300">{{ (rx.reactors || []).join(', ') || rx.count +
                                                ' reaction' }}</span>
                                        </div>
                                        <!-- Arrow -->
                                        <div
                                            class="absolute top-full left-1/2 -translate-x-1/2 w-0 h-0
                                                    border-l-4 border-r-4 border-t-4
                                                    border-l-transparent border-r-transparent border-t-slate-900 dark:border-t-slate-950">
                                        </div>
                                    </div>
                                    <!-- Reaction pill button -->
                                    <button @click="$emit('toggle-reaction', msg.id, rx.emoji)"
                                        class="flex items-center gap-1 px-2 py-0.5 rounded-full border text-[11px] font-semibold transition-all shadow-sm"
                                        :class="rx.userReacted
                                            ? 'bg-teal-50 border-teal-300 text-teal-700 dark:bg-teal-900/20 dark:border-teal-700 dark:text-teal-400 scale-105'
                                            : 'bg-white border-slate-200 dark:bg-slate-800 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:scale-105'">
                                        {{ rx.emoji }} {{ rx.count }}
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-[9px] text-slate-400 dark:text-slate-500 tracking-wide">
                                    {{ msg.time }}<span v-if="msg.edited" class="ml-1 italic opacity-75">(edited)</span>
                                </span>
                                <i v-if="msg.isSent" class="mdi mdi-check-all text-[10px] leading-none"
                                    :class="msg.read ? 'text-teal-500' : 'text-slate-400 dark:text-slate-600'"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Empty state -->
            <template v-else>
                <div class="flex flex-col items-center justify-center flex-1 py-16 text-center">
                    <div
                        class="w-16 h-16 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center mb-4 shadow-inner">
                        <i class="mdi mdi-send text-teal-500 dark:text-teal-400 text-2xl"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-700 dark:text-slate-200">No messages yet</h4>
                    <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 max-w-[220px] leading-relaxed">
                        Say hello and start the conversation with {{ activeConversation.name }}.
                    </p>
                </div>
            </template>

            <!-- Typing indicator -->
            <div v-if="isTyping" class="flex items-end gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-slate-200 dark:bg-slate-700 shrink-0 animate-pulse"></div>
                <div
                    class="px-4 py-3 bg-white dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/80 rounded-2xl rounded-tl-sm shadow-sm flex items-center gap-1">
                    <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mr-1.5">
                        {{ activeConversation.type === 'dm' ? activeConversation.name : typingUser }} is typing
                    </span>
                    <span class="typing-dot"></span>
                    <span class="typing-dot" style="animation-delay: 0.15s"></span>
                    <span class="typing-dot" style="animation-delay: 0.3s"></span>
                </div>
            </div>
            </div>
        </div>

        <!-- ── Composer Area ───────────────────────────── -->
        <div class="border-t border-slate-100 dark:border-slate-700/60 bg-white dark:bg-slate-800 shrink-0 relative">

            <!-- Reply banner -->
            <div v-if="replyingTo"
                class="flex items-center justify-between gap-3 px-4 py-2 bg-teal-50 dark:bg-teal-900/20 border-b border-teal-100 dark:border-teal-800/30 text-xs">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="mdi mdi-reply text-teal-500 text-sm shrink-0"></i>
                    <span class="font-semibold text-teal-700 dark:text-teal-400 shrink-0">Replying to
                        {{ replyingTo.sender }}</span>
                    <span class="text-slate-500 dark:text-slate-400 truncate italic">"{{ replyingTo.text || 'File attachment' }}"</span>
                </div>
                <button @click="$emit('cancel-reply')"
                    class="inline-flex items-center justify-center w-6 h-6 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all shrink-0">
                    <i class="mdi mdi-close text-base leading-none"></i>
                </button>
            </div>

            <!-- Editing banner -->
            <div v-if="editingMessage"
                class="flex items-center justify-between gap-3 px-4 py-2 bg-amber-50 dark:bg-amber-900/20 border-b border-amber-100 dark:border-amber-800/30 text-xs">
                <div class="flex items-center gap-2">
                    <i class="mdi mdi-pencil text-amber-500 text-sm shrink-0"></i>
                    <span class="font-semibold text-amber-700 dark:text-amber-400">Editing message</span>
                </div>
                <button @click="$emit('cancel-edit')"
                    class="inline-flex items-center justify-center w-6 h-6 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all shrink-0">
                    <i class="mdi mdi-close text-base leading-none"></i>
                </button>
            </div>

            <!-- Attachment previews -->
            <div v-if="attachments.length > 0"
                class="flex flex-wrap gap-2 px-4 py-2.5 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/80 dark:bg-slate-900/40">
                <div v-for="file in attachments" :key="file.id"
                    class="flex items-center gap-1.5 bg-white dark:bg-slate-800 px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 text-xs font-semibold shadow-sm">
                    <i class="text-sm shrink-0" :class="{
                        'mdi mdi-file-pdf-box text-rose-500': file.type === 'pdf',
                        'mdi mdi-microsoft-excel text-emerald-500': file.type === 'excel',
                        'mdi mdi-image text-blue-500': file.type === 'image',
                    }"></i>
                    <span class="max-w-[110px] truncate text-slate-700 dark:text-slate-300">{{ file.name }}</span>
                    <button @click="$emit('remove-attachment', file.id)"
                        class="text-slate-400 hover:text-rose-500 ml-0.5 transition-colors">
                        <i class="mdi mdi-close text-sm leading-none"></i>
                    </button>
                </div>
            </div>

            <!-- Mention dropdown -->
            <div v-if="showMentionDropdown"
                class="absolute bottom-full left-4 mb-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl w-52 max-h-48 overflow-y-auto z-40 p-1.5 backdrop-blur-sm">
                <p
                    class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 px-2 py-1.5 border-b border-slate-100 dark:border-slate-700 mb-1">
                    Mention Employee</p>
                <button v-for="user in recipients.filter(r => !r.isChannel)" :key="user.id"
                    @click="$emit('inject-mention', user.name)"
                    class="w-full text-left px-2.5 py-1.5 text-xs rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-medium transition-colors">
                    @{{ user.name }}
                </button>
            </div>

            <!-- Emoji picker -->
            <div v-if="showEmojiPicker"
                class="absolute bottom-full left-4 mb-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl p-2.5 grid grid-cols-5 gap-1 w-44 z-40 backdrop-blur-sm">
                <button v-for="emoji in ['😊', '👍', '❤️', '🔥', '🎉', '😂', '😮', '🙌', '👏', '💡']" :key="emoji"
                    @click="$emit('inject-emoji', emoji)"
                    class="hover:bg-slate-100 dark:hover:bg-slate-700 text-base p-1.5 rounded-lg transition-colors leading-none">
                    {{ emoji }}
                </button>
            </div>

            <!-- Template picker -->
            <div v-if="showTemplatePicker"
                class="absolute bottom-full left-4 mb-1 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl w-56 z-40 overflow-hidden backdrop-blur-sm">
                <p
                    class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 px-3 py-2.5 border-b border-slate-100 dark:border-slate-700 bg-slate-50 dark:bg-slate-900">
                    HR Templates</p>
                <div class="p-1.5 space-y-0.5">
                    <button v-for="tpl in hrTemplates" :key="tpl.id" @click="$emit('inject-template', tpl.id)"
                        class="w-full text-left px-3 py-2 text-xs rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-medium transition-colors">
                        {{ tpl.label }}
                    </button>
                </div>
            </div>

            <!-- Toolbar row -->
            <div class="flex items-center justify-between px-4 pt-3 pb-0">
                <div class="flex items-center gap-0.5">
                    <button @click="$emit('toggle-emoji')"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-teal-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-lg transition-all"
                        title="Emoji">
                        <i class="mdi mdi-emoticon-happy-outline text-lg leading-none"></i>
                    </button>
                    <button @click="$emit('add-attachment', 'pdf')"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-rose-500 hover:bg-rose-50 dark:hover:bg-rose-900/30 rounded-lg transition-all"
                        title="Attach PDF">
                        <i class="mdi mdi-file-pdf-box text-lg leading-none"></i>
                    </button>
                    <button @click="$emit('add-attachment', 'image')"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg transition-all"
                        title="Attach Image">
                        <i class="mdi mdi-image-plus text-lg leading-none"></i>
                    </button>
                    <button @click="$emit('add-attachment', 'excel')"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-emerald-500 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 rounded-lg transition-all"
                        title="Attach Spreadsheet">
                        <i class="mdi mdi-microsoft-excel text-lg leading-none"></i>
                    </button>
                    <button @click="$emit('toggle-mention')"
                        class="inline-flex items-center justify-center w-8 h-8 text-slate-500 dark:text-slate-400 hover:text-teal-500 hover:bg-teal-50 dark:hover:bg-teal-900/30 rounded-lg transition-all"
                        title="Mention someone">
                        <i class="mdi mdi-at text-lg leading-none"></i>
                    </button>
                    <div class="w-px h-5 bg-slate-200 dark:bg-slate-700 mx-1"></div>
                    <button @click="$emit('toggle-template')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 rounded-lg hover:bg-white dark:hover:bg-slate-800 hover:border-slate-300 transition-all shadow-sm">
                        <i class="mdi mdi-file-document-outline text-sm leading-none"></i>
                        HR Templates
                    </button>
                </div>
                <span v-if="isReadOnlyConversation" class="text-[10px] text-slate-400 dark:text-slate-500 italic">
                    Read-only for your role
                </span>
            </div>

            <!-- Input row -->
            <div class="flex items-end gap-2.5 px-4 pb-3 pt-2.5">
                <textarea ref="textareaRef" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)"
                    @keydown.enter.exact.prevent="handleSend" rows="1"
                    :placeholder="isReadOnlyConversation ? 'This channel is read-only for your current role.' : 'Type a message... (Enter to send, Shift+Enter for new line)'"
                    :disabled="isReadOnlyConversation"
                    class="flex-1 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700/60 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:bg-white dark:focus:bg-slate-800 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 max-h-28 resize-none disabled:opacity-50 disabled:cursor-not-allowed transition-all leading-relaxed"></textarea>

                <!-- Voice / Send button -->
                <button v-if="!modelValue?.trim() && attachments.length === 0"
                    @click="$emit('mock-action', 'Voice Message')" :disabled="isReadOnlyConversation"
                    class="flex items-center justify-center w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:border-teal-400 hover:text-teal-500 transition-all disabled:opacity-50 shrink-0"
                    title="Voice message">
                    <i class="mdi mdi-microphone-outline text-lg leading-none"></i>
                </button>
                <button v-else @click="handleSend"
                    class="flex items-center justify-center w-10 h-10 rounded-xl bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95 shrink-0"
                    title="Send message">
                    <i class="mdi mdi-send text-base leading-none"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';

const props = defineProps({
    activeConversation: { type: Object, required: true },
    chatMessages: { type: Array, default: () => [] },
    isMessagesLoading: { type: Boolean, default: false },
    isTyping: { type: Boolean, default: false },
    typingUser: { type: String, default: '' },
    modelValue: { type: String, default: '' },
    attachments: { type: Array, default: () => [] },
    replyingTo: { type: Object, default: null },
    editingMessage: { type: Object, default: null },
    showEmojiPicker: { type: Boolean, default: false },
    showTemplatePicker: { type: Boolean, default: false },
    showMentionDropdown: { type: Boolean, default: false },
    showTicketPanel: { type: Boolean, default: false },
    activeLinkedTicket: { type: Object, default: null },
    recipients: { type: Array, default: () => [] },
    isReadOnlyConversation: { type: Boolean, default: false },
    hasMoreMessages: { type: Boolean, default: false },
    isLoadingOlder: { type: Boolean, default: false },
});

const emit = defineEmits([
    'back', 'view-profile', 'toggle-ticket-panel', 'mock-action',
    'toggle-reaction', 'reply-to', 'edit-message', 'forward-message', 'delete-message',
    'update:modelValue', 'cancel-reply', 'cancel-edit',
    'remove-attachment', 'add-attachment',
    'inject-emoji', 'inject-template', 'inject-mention',
    'toggle-emoji', 'toggle-template', 'toggle-mention',
    'send', 'scroll-bottom', 'load-older-messages'
]);

const chatContainerRef = ref(null);
const textareaRef = ref(null);

const hrTemplates = [
    { id: 'leave', label: 'Leave Status Check' },
    { id: 'overtime', label: 'Overtime Log Clarification' },
    { id: 'payroll', label: 'Payroll Dispute Draft' },
    { id: 'attendance', label: 'Log Correction Inquiry' },
];

const handleSend = () => {
    if (!props.modelValue?.trim() && props.attachments.length === 0) return;
    emit('send');
    nextTick(() => {
        if (textareaRef.value) textareaRef.value.style.height = 'auto';
    });
};

const isPrepending = ref(false);

const triggerLoadOlderMessages = () => {
    const container = chatContainerRef.value;
    if (!container || isPrepending.value) return;

    const firstMsg = props.chatMessages[0];
    const firstMsgEl = firstMsg ? document.getElementById(`web-chat-msg-${firstMsg.id}`) : null;
    const prevOffsetTop = firstMsgEl ? firstMsgEl.offsetTop : null;
    const previousScrollTop = container.scrollTop;
    const previousScrollHeight = container.scrollHeight;

    isPrepending.value = true;
    emit('load-older-messages', async (olderMessages) => {
        if (olderMessages && olderMessages.length > 0) {
            await nextTick();
            const firstMsgElAfter = firstMsg ? document.getElementById(`web-chat-msg-${firstMsg.id}`) : null;
            if (firstMsgElAfter && prevOffsetTop !== null) {
                const delta = firstMsgElAfter.offsetTop - prevOffsetTop;
                container.scrollTop = previousScrollTop + delta;
            } else {
                const newScrollHeight = container.scrollHeight;
                container.scrollTop = previousScrollTop + (newScrollHeight - previousScrollHeight);
            }
        }
        isPrepending.value = false;
    });
};

const handleScroll = () => {
    if (!chatContainerRef.value) return;
    const { scrollTop, clientHeight, scrollHeight } = chatContainerRef.value;
    if (scrollTop + clientHeight >= scrollHeight - 30) {
        emit('scroll-bottom');
    }
    if (scrollTop <= 60 && props.hasMoreMessages && !props.isLoadingOlder && !isPrepending.value) {
        triggerLoadOlderMessages();
    }
};

const scrollToBottom = () => {
    nextTick(() => {
        if (chatContainerRef.value) {
            chatContainerRef.value.scrollTop = chatContainerRef.value.scrollHeight;
        }
    });
};

watch(() => props.chatMessages.length, () => {
    if (isPrepending.value) return;
    scrollToBottom();
});
watch(() => props.activeConversation, (val) => { if (val) scrollToBottom(); });
watch(() => props.isTyping, (val) => { if (val) scrollToBottom(); });
watch(() => props.modelValue, () => {
    nextTick(() => {
        if (textareaRef.value) {
            textareaRef.value.style.height = 'auto';
            textareaRef.value.style.height = textareaRef.value.scrollHeight + 'px';
        }
    });
});

// Utility helpers
const getInitials = (name) =>
    (name || '?').split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();
const getAvatarColor = (id) =>
    ['purple', 'blue', 'green', 'orange', 'teal', 'pink', 'indigo'][(id || 0) % 7];
const getAvatarGradient = (color) => {
    const map = {
        purple: 'bg-linear-to-tr from-purple-500 to-indigo-600',
        blue: 'bg-linear-to-tr from-blue-500 to-indigo-600',
        green: 'bg-linear-to-tr from-emerald-400 to-teal-600',
        orange: 'bg-linear-to-tr from-amber-400 to-orange-600',
        teal: 'bg-linear-to-tr from-teal-400 to-cyan-600',
        pink: 'bg-linear-to-tr from-pink-400 to-rose-600',
        indigo: 'bg-linear-to-tr from-indigo-500 to-violet-700',
    };
    return map[color] || map.indigo;
};

</script>

<style scoped lang="scss">
.scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(20, 184, 166, 0.15) transparent;

    &::-webkit-scrollbar {
        width: 4px;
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

.typing-dot {
    display: inline-block;
    width: 5px;
    height: 5px;
    background-color: rgba(20, 184, 166, 0.6);
    border-radius: 50%;
    animation: typing-bounce 1.4s infinite ease-in-out;
}

@keyframes typing-bounce {

    0%,
    80%,
    100% {
        transform: scale(0);
    }

    40% {
        transform: scale(1);
    }
}
</style>
