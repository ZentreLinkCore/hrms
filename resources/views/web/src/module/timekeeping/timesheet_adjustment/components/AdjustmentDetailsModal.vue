<template>
  <Modal :show="show" @update:show="$emit('update:show', $event)" dialogClass="max-w-lg">
    <div class="flex flex-col">
      <!-- Modal Header -->
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <i class="mdi mdi-text-box-search-outline text-xl text-blue-600 dark:text-blue-400"></i>
          <h3 class="text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Adjustment Details</h3>
        </div>
        <button 
          @click="close"
          class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors p-1.5 rounded-full hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
        >
          <i class="mdi mdi-close text-lg"></i>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="px-6 py-6 space-y-5 text-slate-700 dark:text-slate-350 text-xs overflow-y-auto max-h-[70vh]">
        <!-- Info Card: Employee and Status -->
        <div class="p-4 bg-slate-50 dark:bg-slate-950/30 rounded-xl border border-slate-200/50 dark:border-slate-850 flex items-start justify-between gap-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-sm font-black text-blue-600 dark:text-blue-400 uppercase">
              {{ request?.fullname?.charAt(0) }}
            </div>
            <div class="flex flex-col">
              <span class="font-extrabold text-slate-800 dark:text-white text-sm">
                {{ request?.fullname }}
              </span>
              <span class="text-[10px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">
                ID: {{ request?.empid }} • {{ request?.unit }}
              </span>
            </div>
          </div>
          <StatusBadge v-if="request" :status="request.status" />
        </div>

        <!-- Adjustment Request Data Grid -->
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col gap-1">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Request ID</span>
            <span class="font-mono font-bold text-slate-800 dark:text-white tracking-wider text-xs">{{ request?.id }}</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Adjustment Type</span>
            <div>
              <span 
                class="px-2 py-0.5 rounded-lg text-[9px] font-black uppercase tracking-wider border shadow-xs"
                :class="getTypeStyles(request?.adjustment_type)"
              >
                {{ request?.adjustment_type }}
              </span>
            </div>
          </div>
          <div class="flex flex-col gap-1">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Target Date</span>
            <span class="font-bold text-slate-750 dark:text-slate-250">{{ request?.date }}</span>
          </div>
          <div class="flex flex-col gap-1">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Date Filed</span>
            <span class="font-bold text-slate-750 dark:text-slate-250">{{ request?.submitted_at }}</span>
          </div>
        </div>

        <div class="h-px bg-slate-100 dark:bg-slate-800/80"></div>

        <!-- Details Summary -->
        <div class="flex flex-col gap-1.5">
          <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Adjustment Details Summary</span>
          <p class="px-4 py-3 bg-slate-50 dark:bg-slate-950/20 border border-slate-200/50 dark:border-slate-850 rounded-xl leading-relaxed text-slate-650 dark:text-slate-300 font-medium">
            {{ request?.details }}
          </p>
        </div>

        <!-- Filing Reason -->
        <div class="flex flex-col gap-1.5">
          <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Reason / Justification</span>
          <p class="px-4 py-3 bg-slate-50/50 dark:bg-slate-950/10 border border-slate-200/50 dark:border-slate-850/60 rounded-xl leading-relaxed text-slate-600 dark:text-slate-400 font-medium">
            {{ request?.reason || 'No reason provided.' }}
          </p>
        </div>

        <!-- Processed Status Details (Approved/Rejected Info) -->
        <div 
          v-if="request?.status !== 'Pending'" 
          class="p-4 rounded-xl border"
          :class="request?.status === 'Approved' 
            ? 'bg-emerald-500/3 border-emerald-500/10 text-emerald-800 dark:text-emerald-450 dark:bg-emerald-950/5' 
            : 'bg-rose-500/3 border-rose-500/10 text-rose-800 dark:text-rose-455 dark:bg-rose-950/5'"
        >
          <h4 class="font-extrabold uppercase text-[9px] tracking-wider mb-2">Processing Audit Log</h4>
          <div class="grid grid-cols-2 gap-y-2 gap-x-4 text-[11px] mb-3">
            <div class="flex flex-col">
              <span class="text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-widest font-black">Processed By</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">{{ request?.approved_by }}</span>
            </div>
            <div class="flex flex-col">
              <span class="text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-widest font-black">Processed Date</span>
              <span class="font-bold text-slate-700 dark:text-slate-300">{{ request?.approved_at }}</span>
            </div>
          </div>
          <div class="flex flex-col gap-1 border-t border-slate-200/40 dark:border-slate-800/40 pt-2.5">
            <span class="text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-widest font-black">Processing Remarks</span>
            <p class="font-medium text-slate-650 dark:text-slate-350 italic">
              "{{ request?.comments || 'No remarks provided.' }}"
            </p>
          </div>
        </div>

        <!-- Processing Form (For Pending requests) -->
        <div v-else class="space-y-3.5 border-t border-slate-150 dark:border-slate-850 pt-4">
          <div class="flex flex-col gap-1.5">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 dark:text-slate-500">Timekeeper Processing Remarks</span>
            <textarea
              v-model="localRemarks"
              rows="3"
              placeholder="Enter internal verification remarks or reason for rejection (required for rejections)..."
              class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white dark:bg-slate-950/40 dark:focus:bg-slate-950/80 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 placeholder-slate-400 dark:placeholder-slate-500 rounded-xl text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-end gap-2.5 bg-slate-50/50 dark:bg-slate-900/30">
        <button 
          @click="close"
          class="px-4 py-2.5 text-xs font-bold text-slate-750 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all border border-slate-200 dark:border-slate-800 cursor-pointer active:scale-97"
        >
          Cancel
        </button>
        <template v-if="request?.status === 'Pending'">
          <button
            @click="reject"
            :disabled="isActionLoading"
            class="px-4 py-2.5 bg-rose-500/10 hover:bg-rose-500 hover:text-white border border-rose-500/20 hover:border-rose-500 text-rose-600 dark:text-rose-455 rounded-xl text-xs font-bold transition-all duration-150 cursor-pointer disabled:opacity-50 active:scale-97 shadow-sm"
          >
            Reject Request
          </button>
          <button
            @click="approve"
            :disabled="isActionLoading"
            class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all duration-150 cursor-pointer disabled:opacity-50 active:scale-97 shadow-md shadow-blue-500/10"
          >
            Approve Request
          </button>
        </template>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, watch } from "vue";
import Modal from "@/src/components/Modal.vue";
import StatusBadge from "@/src/components/StatusBadge.vue";

const props = defineProps({
  show: { type: Boolean, required: true },
  request: { type: Object, default: null },
  isActionLoading: { type: Boolean, default: false }
});

const emit = defineEmits(["update:show", "approve", "reject"]);

const localRemarks = ref("");

watch(() => props.show, (val) => {
  if (val) {
    localRemarks.value = "";
  }
});

function close() {
  emit("update:show", false);
}

function approve() {
  emit("approve", { request: props.request, remarks: localRemarks.value });
}

function reject() {
  emit("reject", { request: props.request, remarks: localRemarks.value });
}

function getTypeStyles(type) {
  const map = {
    "Overtime": "bg-purple-50 text-purple-700 border-purple-200/50 dark:bg-purple-950/20 dark:text-purple-400 dark:border-purple-900/30",
    "Change Shift": "bg-amber-50 text-amber-700 border-amber-200/50 dark:bg-amber-950/20 dark:text-amber-400 dark:border-amber-900/30",
    "Logsheet": "bg-teal-50 text-teal-700 border-teal-200/50 dark:bg-teal-950/20 dark:text-teal-400 dark:border-teal-900/30",
    "Official Business Trip": "bg-blue-50 text-blue-700 border-blue-200/50 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-900/30",
    "Leaves": "bg-rose-50 text-rose-700 border-rose-200/50 dark:bg-rose-950/20 dark:text-rose-455 dark:border-rose-900/30"
  };
  return map[type] || "bg-slate-50 text-slate-700 border-slate-200/50 dark:bg-slate-900 dark:text-slate-400 dark:border-slate-800";
}
</script>
