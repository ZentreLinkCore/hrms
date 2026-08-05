<template>
  <Modal 
    :show="show" 
    @update:show="close"
    dialogClass="max-w-4xl"
  >
    <div v-if="dispute" class="flex flex-col h-[80vh] max-h-[650px]">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700/60 flex items-center justify-between shrink-0">
        <h3 class="text-sm font-black uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-1.5">
          <i class="mdi mdi-forum-outline text-lg text-blue-500"></i>
          <span>Dispute Review: {{ dispute.id }}</span>
        </h3>
        <button 
          type="button" 
          @click="close" 
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-xl"></i>
        </button>
      </div>

      <!-- Modal Body (Two-Column Flex/Grid Layout) -->
      <div class="flex-1 min-h-0 flex flex-col md:flex-row divide-y md:divide-y-0 md:divide-x divide-slate-150 dark:divide-slate-750">
        
        <!-- Left Panel: Dispute Details & Action Controls -->
        <div class="w-full md:w-1/2 p-6 overflow-y-auto space-y-6 flex flex-col justify-between">
          <div class="space-y-4">
            <!-- Employee Card -->
            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-850 rounded-xl">
              <div class="w-9 h-9 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center shrink-0 border border-blue-500/20 overflow-hidden">
                <img v-if="hasCustomProfile(dispute.profile)" class="w-full h-full object-cover" :src="getProfileImage(dispute.profile)" :alt="dispute.fullname" />
                <span v-else>{{ getInitials(dispute.fullname) }}</span>
              </div>
              <div class="min-w-0">
                <p class="font-bold text-slate-900 dark:text-white leading-tight truncate">{{ dispute.fullname }}</p>
                <p class="text-[10px] text-slate-450 mt-0.5 truncate">{{ dispute.empid }} • {{ dispute.position }}</p>
              </div>
            </div>

            <!-- Details Block -->
            <div class="space-y-2">
              <div class="flex justify-between items-center text-[10px] uppercase font-black tracking-wider text-slate-450">
                <span>Disputed Item</span>
                <span class="text-blue-600 dark:text-blue-450">{{ dispute.date }}</span>
              </div>
              <h4 class="font-black text-slate-900 dark:text-white text-xs leading-snug">
                {{ dispute.issue_type }}
              </h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed bg-slate-50/50 dark:bg-slate-900/30 p-3 rounded-xl border border-slate-100 dark:border-slate-850">
                {{ dispute.description }}
              </p>
            </div>

            <!-- Attachments / Uploaded Evidence -->
            <div class="space-y-2">
              <h5 class="font-black text-slate-900 dark:text-white text-[10px] uppercase tracking-wider">
                Submitted Evidences ({{ dispute.attachments ? dispute.attachments.length : 0 }})
              </h5>
              <div 
                v-if="dispute.attachments && dispute.attachments.length > 0"
                class="grid grid-cols-1 gap-2"
              >
                <div 
                  v-for="file in dispute.attachments" 
                  :key="file.name"
                  class="flex items-center justify-between p-2.5 bg-slate-50 dark:bg-slate-900/50 hover:bg-slate-100/50 dark:hover:bg-slate-850 border border-slate-200/60 dark:border-slate-700 rounded-lg group transition-colors"
                >
                  <div class="flex items-center gap-2 min-w-0">
                    <i class="mdi mdi-file-document-outline text-base text-blue-500 shrink-0"></i>
                    <div class="min-w-0">
                      <p class="font-bold text-[10px] text-slate-700 dark:text-slate-250 truncate">{{ file.name }}</p>
                      <p class="text-[9px] text-slate-400 mt-0.5">{{ file.size }}</p>
                    </div>
                  </div>
                  <button 
                    type="button" 
                    class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-black text-[10px] uppercase tracking-wider px-2 py-1 rounded hover:bg-blue-500/10 transition-all cursor-pointer"
                  >
                    Download
                  </button>
                </div>
              </div>
              <p v-else class="text-[10px] text-slate-400 italic">No attachments submitted for audit.</p>
            </div>
          </div>

          <!-- Dispute Quick Decision Actions Block (Only for pending disputes) -->
          <div class="pt-4 border-t border-slate-100 dark:border-slate-700/60 space-y-2.5">
            <div class="flex items-center justify-between">
              <span class="text-[10px] uppercase font-black tracking-widest text-slate-450">Current Status:</span>
              <StatusBadge :status="dispute.status" />
            </div>
            
            <div v-if="dispute.status === 'Pending'" class="grid grid-cols-3 gap-2">
              <button
                type="button"
                class="flex items-center justify-center gap-1 py-2 px-1 border border-emerald-500/30 hover:border-transparent rounded-lg font-bold text-[10px] uppercase tracking-wider text-emerald-600 hover:text-white bg-emerald-500/5 hover:bg-emerald-600 transition-all cursor-pointer"
                :disabled="isLoading"
                @click="process('Approved')"
              >
                <i class="mdi mdi-check"></i>
                <span>Approve</span>
              </button>
              
              <button
                type="button"
                class="flex items-center justify-center gap-1 py-2 px-1 border border-rose-500/30 hover:border-transparent rounded-lg font-bold text-[10px] uppercase tracking-wider text-rose-600 hover:text-white bg-rose-500/5 hover:bg-rose-600 transition-all cursor-pointer"
                :disabled="isLoading"
                @click="process('Rejected')"
              >
                <i class="mdi mdi-close"></i>
                <span>Reject</span>
              </button>
              
              <button
                type="button"
                class="flex items-center justify-center gap-1 py-2 px-1 border border-slate-300 dark:border-slate-650 hover:border-transparent rounded-lg font-bold text-[10px] uppercase tracking-wider text-slate-600 hover:text-white hover:bg-slate-600 dark:text-slate-300 transition-all cursor-pointer"
                :disabled="isLoading"
                @click="process('Info Requested')"
              >
                <i class="mdi mdi-comment-question-outline"></i>
                <span>Need Info</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Right Panel: Message Thread & Chat timeline -->
        <div class="w-full md:w-1/2 p-6 flex flex-col h-full overflow-hidden">
          <h5 class="font-black text-slate-900 dark:text-white text-[10px] uppercase tracking-wider mb-3 shrink-0">
            Discussion History
          </h5>
          
          <!-- Scrollable Message Log -->
          <div class="flex-1 overflow-y-auto space-y-3 pr-1 py-1 mb-4 select-text">
            <div 
              v-for="(msg, index) in dispute.timeline" 
              :key="index"
              class="flex flex-col max-w-[85%] rounded-2xl p-3 text-xs leading-normal"
              :class="msg.role === 'Timekeeper' 
                ? 'self-end ml-auto bg-blue-500/10 dark:bg-blue-950/20 text-slate-800 dark:text-slate-200 border border-blue-500/15 rounded-tr-none' 
                : 'self-start mr-auto bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-350 border border-slate-200/60 dark:border-slate-800/80 rounded-tl-none'"
            >
              <div class="flex items-center justify-between gap-4 mb-1 text-[9px] font-black text-slate-450 uppercase tracking-widest shrink-0">
                <span>{{ msg.sender }}</span>
                <span class="font-medium text-[8px] lowercase tracking-normal">{{ msg.timestamp }}</span>
              </div>
              <p class="whitespace-pre-line">{{ msg.message }}</p>
            </div>
          </div>

          <!-- Bottom Text Response Input Box -->
          <div class="pt-3 border-t border-slate-100 dark:border-slate-700/65 shrink-0 space-y-2">
            <div class="relative">
              <textarea 
                rows="2"
                v-model="replyText"
                placeholder="Type response, remarks or requests..."
                class="w-full pl-3.5 pr-10 py-2.5 text-xs bg-slate-50 dark:bg-slate-900/60 border border-slate-250 dark:border-slate-700 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 text-slate-700 dark:text-slate-200 transition-colors"
                @keydown.enter.prevent="sendMessage"
              ></textarea>
              <button 
                type="button"
                class="absolute right-2.5 bottom-3.5 text-blue-500 hover:text-blue-700 transition-colors p-1.5 rounded-lg hover:bg-blue-500/10 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                :disabled="!replyText.trim() || isLoading"
                @click="sendMessage"
              >
                <i class="mdi mdi-send text-base"></i>
              </button>
            </div>
            <p class="text-[9px] text-slate-400 italic">Press enter or click send icon to send comments.</p>
          </div>
        </div>

      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch } from "vue";
import Modal from "@/src/components/Modal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";
import { useInitialProfile } from "@/src/composables/useInitialProfile";

const { getInitials, getProfileImage, hasCustomProfile } = useInitialProfile();

const props = defineProps({
  show: {
    type: Boolean,
    required: true
  },
  dispute: {
    type: Object,
    default: null
  },
  isLoading: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(["update:show", "dispute-action", "send-message"]);

const replyText = ref("");

// Watch show to reset local replies
watch(() => props.show, (val) => {
  if (val) replyText.value = "";
});

function close() {
  emit("update:show", false);
}

function process(status) {
  emit("dispute-action", status, replyText.value);
  replyText.value = ""; // clear
}

function sendMessage() {
  if (!replyText.value.trim()) return;
  emit("send-message", replyText.value);
  replyText.value = ""; // clear
}
</script>
