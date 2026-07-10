<template>
    <Modal :show="show" @update:show="$emit('update:show', $event)" dialog-class="max-w-4xl">
        <div v-if="period" class="flex flex-col max-h-[90vh] rounded-2xl overflow-hidden bg-white dark:bg-slate-800">

            <!-- ── Toolbar ─────────────────────────────── -->
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 dark:border-slate-700/60 shrink-0 bg-slate-50/50 dark:bg-slate-900/20">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                        <i class="mdi mdi-file-document-outline text-emerald-600 dark:text-emerald-400 text-sm leading-none"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ period.label }}</p>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ period.coverage }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="handlePrint"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold rounded-lg hover:bg-slate-50 dark:hover:bg-slate-700 transition-all shadow-sm">
                        <i class="mdi mdi-printer-outline text-sm leading-none"></i>Print
                    </button>
                    <button @click="handleDownloadPDF"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm shadow-emerald-500/20 transition-all active:scale-95">
                        <i class="mdi mdi-download text-sm leading-none"></i>PDF
                    </button>
                    <button @click="$emit('update:show', false)"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <i class="mdi mdi-close text-lg leading-none"></i>
                    </button>
                </div>
            </div>

            <!-- ── Payslip Document ────────────────────── -->
            <div id="payslip-document" class="flex-1 overflow-y-auto scrollbar">

                <!-- Header: Company + Period -->
                <div class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-600 px-7 py-6 overflow-hidden">
                    <div class="absolute -right-12 -top-12 w-40 h-40 rounded-full bg-white/5"></div>
                    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/20 border border-white/30 flex items-center justify-center shrink-0">
                                <i class="mdi mdi-domain text-white text-2xl leading-none"></i>
                            </div>
                            <div>
                                <h2 class="text-lg font-black text-white tracking-tight">ZentreLink Corp.</h2>
                                <p class="text-emerald-200 text-xs font-medium">123 Ayala Avenue, Makati City 1226</p>
                                <p class="text-emerald-200 text-xs">TIN: 000-123-456-000</p>
                            </div>
                        </div>
                        <div class="text-left sm:text-right">
                            <span class="inline-block px-3 py-1 bg-white/20 border border-white/30 rounded-full text-[10px] font-black uppercase tracking-widest text-white mb-2">
                                Official Payslip
                            </span>
                            <p class="text-emerald-200 text-[10px] font-bold uppercase tracking-wider">Coverage</p>
                            <p class="text-white text-sm font-black">{{ period.coverage }}</p>
                            <p class="text-emerald-200 text-[10px] mt-1 font-medium">Issued: {{ period.date_issued }}</p>
                        </div>
                    </div>
                </div>

                <!-- Employee Info -->
                <div class="bg-slate-50/80 dark:bg-slate-900/20 border-b border-slate-100 dark:border-slate-700/60 px-7 py-4">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white font-black text-sm shrink-0">
                            JC
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-black text-slate-900 dark:text-white">Juan dela Cruz</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">HR Specialist · Human Resources</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-700/50 text-emerald-700 dark:text-emerald-400 text-[9px] font-black uppercase tracking-wider rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Regular
                        </span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-2">
                        <div v-for="f in employeeFields" :key="f.label">
                            <p class="text-[9px] font-bold uppercase text-slate-400 dark:text-slate-500 tracking-wider">{{ f.label }}</p>
                            <p class="text-xs font-bold text-slate-700 dark:text-slate-200" :class="f.mono ? 'font-mono' : ''">{{ f.value }}</p>
                        </div>
                    </div>
                </div>

                <!-- Earnings & Deductions -->
                <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 dark:divide-slate-700/60">

                    <!-- EARNINGS -->
                    <div class="px-6 py-5">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-emerald-500 rounded-full"></div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Earnings</p>
                        </div>
                        <div class="space-y-0">
                            <div v-for="item in period.earnings" :key="item.label"
                                class="flex items-center justify-between py-2 border-b border-slate-50 dark:border-slate-700/40 last:border-0">
                                <p class="text-xs font-semibold" :class="item.amount === 0 ? 'text-slate-400 dark:text-slate-500' : 'text-slate-700 dark:text-slate-200'">
                                    {{ item.label }}
                                </p>
                                <p class="text-xs font-semibold tabular-nums" :class="item.amount === 0 ? 'text-slate-400 dark:text-slate-500' : 'text-slate-800 dark:text-slate-100'">
                                    {{ item.amount === 0 ? '₱ 0.00' : `₱ ${fmt(item.amount)}` }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t-2 border-emerald-100 dark:border-emerald-900/50 flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">Gross Earnings</span>
                            <span class="text-sm font-black text-emerald-600 dark:text-emerald-400 tabular-nums">₱ {{ fmt(period.gross) }}</span>
                        </div>
                    </div>

                    <!-- DEDUCTIONS -->
                    <div class="px-6 py-5">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-1.5 h-5 bg-rose-500 rounded-full"></div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Deductions</p>
                        </div>
                        <div class="space-y-0">
                            <div v-for="item in period.deduction_items" :key="item.label"
                                class="flex items-center justify-between py-2 border-b border-slate-50 dark:border-slate-700/40 last:border-0">
                                <div>
                                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">{{ item.label }}</p>
                                    <p v-if="item.sub" class="text-[9px] text-slate-400 dark:text-slate-500 font-medium">{{ item.sub }}</p>
                                </div>
                                <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 tabular-nums">₱ {{ fmt(item.amount) }}</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-t-2 border-rose-100 dark:border-rose-900/50 flex items-center justify-between">
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">Total Deductions</span>
                            <span class="text-sm font-black text-rose-500 dark:text-rose-400 tabular-nums">₱ {{ fmt(period.deductions) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Net Pay Hero -->
                <div class="px-6 pb-5 pt-1">
                    <div class="relative bg-gradient-to-r from-emerald-700 to-teal-600 rounded-2xl px-6 py-5 overflow-hidden">
                        <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>
                        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-emerald-200 text-[9px] font-black uppercase tracking-widest mb-1">Net Pay · {{ period.label }}</p>
                                <p class="text-3xl md:text-4xl font-black text-white tracking-tight tabular-nums">₱ {{ fmt(period.net) }}</p>
                                <p class="text-emerald-200 text-[10px] font-medium mt-1.5">
                                    ₱{{ fmt(period.gross) }} gross &nbsp;–&nbsp; ₱{{ fmt(period.deductions) }} deductions
                                </p>
                            </div>
                            <div class="px-3.5 py-2 bg-white/15 border border-white/20 rounded-xl shrink-0">
                                <p class="text-emerald-200 text-[9px] font-bold uppercase tracking-wider">Credit to</p>
                                <p class="text-white text-xs font-black">BDO · **** 4872</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer: Disclaimer + Signatures -->
                <div class="border-t border-slate-100 dark:border-slate-700/60 px-6 py-5">
                    <div class="flex items-start gap-2.5 bg-slate-50 dark:bg-slate-900/30 rounded-xl px-4 py-3 mb-5">
                        <i class="mdi mdi-information-outline text-slate-400 text-sm leading-none mt-0.5 shrink-0"></i>
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 leading-relaxed">
                            This is a <strong>computer-generated payslip</strong> and is valid without a wet signature.
                            Report discrepancies to HR within <strong>5 banking days</strong> from the date of issuance.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-8">
                        <div v-for="sig in signatures" :key="sig.name">
                            <div class="h-12 border-b-2 border-dashed border-slate-200 dark:border-slate-700 mb-2"></div>
                            <div class="text-center">
                                <p class="text-xs font-black text-slate-700 dark:text-slate-200">{{ sig.name }}</p>
                                <p class="text-[9px] text-slate-400 dark:text-slate-500 uppercase tracking-wider font-bold">{{ sig.role }}</p>
                                <p class="text-[9px] text-slate-400 dark:text-slate-500 mt-0.5">{{ sig.date }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                        <p class="text-[9px] text-slate-300 dark:text-slate-600 font-mono">DOC-PS-{{ period.id }}-EMP00142</p>
                        <p class="text-[9px] text-slate-300 dark:text-slate-600">ZentreLink HRMS · Payroll v3.1</p>
                    </div>
                </div>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import html2canvas from 'html2canvas';
import jsPDF from 'jspdf';
import Modal from '@/src/components/Modal.vue';
import { fmt } from '../composables/usePayslip';

const props = defineProps({
    show:   { type: Boolean, required: true },
    period: { type: Object,  default: null  },
});
defineEmits(['update:show']);

const employeeFields = [
    { label: 'Employee ID',    value: 'EMP-00142',    mono: true  },
    { label: 'Payment',        value: 'Bank Transfer', mono: false },
    { label: 'Account',        value: 'BDO · **** 4872', mono: true },
    { label: 'TIN',            value: '123-456-789',   mono: true  },
];

const signatures = [
    { name: 'Juan dela Cruz', role: 'Employee · Received By',  date: 'Date: _______________' },
    { name: 'Maria Santos',   role: 'HR Manager · Authorized', date: props.period?.date_issued ?? '' },
];

const handlePrint = () => window.print();

const handleDownloadPDF = async () => {
    const el = document.getElementById('payslip-document');
    if (!el) return;
    const canvas = await html2canvas(el, { scale: 2, useCORS: true });
    const imgData = canvas.toDataURL('image/png');
    const pdf = new jsPDF('p', 'pt', 'a4');
    const pW = pdf.internal.pageSize.getWidth();
    pdf.addImage(imgData, 'PNG', 0, 0, pW, (canvas.height * pW) / canvas.width);
    pdf.save(`Payslip-${props.period?.id}-EMP00142.pdf`);
};
</script>

<style scoped>
.scrollbar { scrollbar-width: thin; scrollbar-color: rgba(16,185,129,0.2) transparent; }
.scrollbar::-webkit-scrollbar { width: 4px; }
.scrollbar::-webkit-scrollbar-track { background: transparent; }
.scrollbar::-webkit-scrollbar-thumb { background: rgba(16,185,129,0.2); border-radius: 10px; }
</style>
