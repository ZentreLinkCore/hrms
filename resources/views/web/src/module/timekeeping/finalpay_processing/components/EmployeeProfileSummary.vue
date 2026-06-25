<template>
  <div class="relative overflow-hidden bg-linear-to-r from-slate-800 via-slate-800 to-slate-900 rounded-2xl border border-slate-700/60 p-5 shadow-sm text-white">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg%20width%3D%2260%22%20height%3D%2260%22%20viewBox%3D%220%200%2060%2060%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cg%20fill%3D%22none%22%20fill-rule%3D%22evenodd%22%3E%3Cg%20fill%3D%22%23ffffff%22%20fill-opacity%3D%220.03%22%3E%3Cpath%20d%3D%22M36%2034v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6%2034v-4H4v4H0v2h4v4h2V36h4v-2H6zM6%204V0H4v4H0v2h4v4h2V6h4V4H6z%22%2F%3E%3C%2Fg%3E%3C%2Fg%3E%3C%2Fsvg%3E')] opacity-40"></div>
    
    <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div class="flex items-center gap-4">
        <!-- Initials Avatar -->
        <div class="w-12 h-12 rounded-xl bg-teal-500/20 text-teal-400 border border-teal-500/30 flex items-center justify-center shrink-0 font-extrabold text-sm uppercase">
          {{ getInitials(employee.fullname) }}
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h2 class="text-base font-black text-white tracking-tight">{{ employee.fullname }}</h2>
            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded bg-slate-700 text-slate-350 tracking-wider">
              {{ employee.empid }}
            </span>
          </div>
          <p class="text-xs text-slate-400 mt-0.5">{{ employee.position }} • {{ employee.unit }}</p>
        </div>
      </div>

      <!-- Separation Specifics Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Separation Type</span>
          <div class="mt-1">
            <span class="px-2 py-0.5 rounded-md font-black text-[9.5px] uppercase tracking-wide"
                  :class="getSeparationClass(employee.separationType)">
              {{ employee.separationType }}
            </span>
          </div>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Last Work Day</span>
          <p class="font-extrabold text-slate-200 mt-1">{{ formatDate(employee.lastWorkingDate) }}</p>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Effective Date</span>
          <p class="font-extrabold text-slate-200 mt-1">{{ formatDate(employee.effectiveDate) }}</p>
        </div>
        <div>
          <span class="text-[9px] uppercase font-bold text-slate-450 tracking-wider">Workflow Status</span>
          <div class="mt-1">
            <span class="px-2.5 py-0.5 rounded-full text-[8.5px] font-black uppercase tracking-wider border inline-flex items-center gap-1"
                  :class="getStatusClass(employee.status)">
              <i class="mdi mdi-circle text-[6px]"></i>
              {{ employee.status }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  employee: {
    type: Object,
    required: true
  }
});

function getInitials(name) {
  if (!name) return "";
  return name.split(" ").map(n => n[0]).join("").slice(0, 2);
}

function formatDate(dateStr) {
  if (!dateStr) return "-";
  return new Date(dateStr).toLocaleDateString(undefined, {
    month: "short",
    day: "numeric",
    year: "numeric"
  });
}

function getSeparationClass(type) {
  switch (type) {
    case "Resignation":
      return "bg-teal-500/10 text-teal-400 border border-teal-500/20";
    case "Termination":
      return "bg-rose-500/10 text-rose-455 border border-rose-500/20";
    case "Retirement":
      return "bg-blue-500/10 text-blue-400 border border-blue-500/20";
    default:
      return "bg-slate-500/10 text-slate-400 border border-slate-500/20";
  }
}

function getStatusClass(status) {
  switch (status) {
    case "Completed":
      return "bg-emerald-500/10 text-emerald-400 border-emerald-500/20";
    case "Endorsed to Payroll":
      return "bg-purple-500/10 text-purple-400 border-purple-500/20";
    case "Validated":
      return "bg-teal-500/10 text-teal-400 border-teal-500/20";
    case "Under Review":
      return "bg-amber-500/10 text-amber-400 border-amber-500/20";
    case "Returned for Correction":
      return "bg-rose-500/10 text-rose-455 border border-rose-500/20";
    default:
      return "bg-slate-500/10 text-slate-400 border-slate-500/20";
  }
}
</script>
