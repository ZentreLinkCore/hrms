<template>
    <section class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
        <!-- Section Header -->
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700/60 bg-slate-50/50 dark:bg-slate-900/30 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center">
                    <i class="mdi mdi-book-open-page-variant text-emerald-600 dark:text-emerald-400 text-base"></i>
                </div>
                <div>
                    <h4 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                        Employee Handbook &amp; Governance
                    </h4>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">
                        Official corporate guidelines, policies, compliance rules, and employee guidelines (PDF)
                    </p>
                </div>
            </div>
        </div>

        <!-- Sub-tabs: Documents | Create Statement -->
        <div class="px-5 pt-4">
            <nav
                class="flex gap-1.5 overflow-x-auto p-1 bg-slate-100/80 dark:bg-slate-900/60 rounded-xl border border-slate-200/80 dark:border-slate-700/80 shadow-2xs"
                aria-label="Handbook sections"
            >
                <button
                    v-for="tab in subTabs"
                    :key="tab.id"
                    type="button"
                    :class="[
                        'flex items-center gap-2 px-3.5 py-2 text-xs font-bold rounded-lg whitespace-nowrap transition-all cursor-pointer',
                        activeSubTab === tab.id
                            ? 'bg-white dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 shadow-xs ring-1 ring-slate-200/60 dark:ring-slate-700'
                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 hover:bg-white/60 dark:hover:bg-slate-800/50'
                    ]"
                    @click="$emit('update:activeSubTab', tab.id)"
                >
                    <i :class="['mdi', tab.icon, 'text-sm']"></i>
                    <span>{{ tab.label }}</span>
                    <span
                        v-if="tab.id === 'documents' && attachments?.length"
                        class="ml-0.5 px-1.5 py-0.5 text-[9px] font-bold rounded-md bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300"
                    >
                        {{ attachments.length }}
                    </span>
                </button>
            </nav>
        </div>

        <div class="p-5">
            <!-- Documents Tab -->
            <div v-if="activeSubTab === 'documents'">
                <!-- Empty State -->
                <div
                    v-if="!attachments?.length"
                    class="flex flex-col items-center justify-center py-14 px-6 text-center rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20"
                >
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center mb-3.5">
                        <i class="mdi mdi-file-document-outline text-2xl text-emerald-600 dark:text-emerald-400"></i>
                    </div>
                    <p class="text-sm font-bold text-slate-700 dark:text-slate-300">No handbook documents registered</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 max-w-sm mb-4">
                        Create a document statement type first, then upload the corresponding PDF handbook files.
                    </p>
                    <button
                        type="button"
                        class="h-9 inline-flex items-center gap-1.5 px-4 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white shadow-2xs transition-all cursor-pointer"
                        @click="$emit('update:activeSubTab', 'create')"
                    >
                        <i class="mdi mdi-plus text-base"></i>
                        <span>Create Document Statement</span>
                    </button>
                </div>

                <!-- Document Cards Grid -->
                <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <article
                        v-for="(item, index) in attachments"
                        :key="item.company_id || item.id"
                        :class="[
                            'group relative rounded-2xl border p-4.5 flex flex-col min-h-[180px] transition-all duration-200 cursor-pointer overflow-hidden shadow-2xs',
                            activeRow === index
                                ? 'border-emerald-500 dark:border-emerald-400 bg-emerald-50/30 dark:bg-emerald-950/20 shadow-md ring-1 ring-emerald-500/20'
                                : 'border-slate-200/80 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-emerald-500/40 dark:hover:border-emerald-500/40 hover:shadow-md'
                        ]"
                        @click="$emit('highlight', index)"
                    >
                        <div class="flex items-start gap-3 mb-4">
                            <div
                                class="w-11 h-11 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-100 dark:border-red-900/30 flex items-center justify-center shrink-0"
                            >
                                <i class="mdi mdi-file-pdf-box text-2xl text-red-500"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h5 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug">
                                    {{ item.doctype }}
                                </h5>
                                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-1">
                                    {{ item.attachment ? 'Uploaded PDF Document' : 'Pending Upload' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <a
                                    v-if="item.attachment"
                                    :href="getAttachmentPath(item.attachment)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-600 hover:bg-slate-100 dark:hover:bg-slate-600 transition-all"
                                    title="View PDF document"
                                    @click.stop
                                >
                                    <i class="mdi mdi-eye-outline text-base"></i>
                                </a>
                                <button
                                    type="button"
                                    class="h-8 w-8 inline-flex items-center justify-center rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/50 transition-all cursor-pointer"
                                    title="Delete document"
                                    @click.stop="$emit('delete', item)"
                                >
                                    <i class="mdi mdi-trash-can-outline text-base"></i>
                                </button>
                            </div>

                            <button
                                type="button"
                                class="h-8 inline-flex items-center gap-1 px-3 text-[11px] font-bold rounded-lg bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/40 hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition-all cursor-pointer"
                                @click.stop="$emit('edit', item)"
                            >
                                <i class="mdi mdi-cloud-upload-outline"></i>
                                <span>{{ item.attachment ? 'Re-upload' : 'Upload' }}</span>
                            </button>
                        </div>

                        <!-- Upload Overlay Modal Inside Card -->
                        <div
                            v-if="isEditingAttachment(item.id)"
                            class="absolute inset-0 bg-white/95 dark:bg-slate-900/95 p-4 flex flex-col justify-between z-10 rounded-2xl"
                            @click.stop
                        >
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 uppercase tracking-wider mb-2">
                                    Select PDF Document
                                </label>
                                <div
                                    class="border-2 border-dashed border-emerald-300 dark:border-emerald-700 rounded-xl p-3 bg-emerald-50/40 dark:bg-emerald-950/20 flex flex-col items-center"
                                >
                                    <i class="mdi mdi-file-pdf-box text-2xl text-red-500 mb-1"></i>
                                    <input
                                        type="file"
                                        accept="application/pdf"
                                        class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer"
                                        @change="$emit('file-upload', $event)"
                                    />
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-2 mt-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                                <button
                                    type="button"
                                    class="h-7.5 px-3 text-xs font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-colors cursor-pointer"
                                    @click="$emit('cancel-edit')"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="button"
                                    class="h-7.5 inline-flex items-center gap-1 px-3 text-xs font-bold bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg transition-all shadow-2xs cursor-pointer"
                                    @click="$emit('upload', item)"
                                >
                                    <i class="mdi mdi-check"></i>
                                    <span>Save</span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Create Statement Tab -->
            <div v-else-if="activeSubTab === 'create'">
                <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 p-5 md:p-6">
                    <div class="flex items-start gap-3 mb-5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200/60 dark:border-emerald-800/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-file-document-plus text-emerald-600 dark:text-emerald-400 text-lg"></i>
                        </div>
                        <div>
                            <h5 class="text-xs font-black text-slate-900 dark:text-white uppercase tracking-wider">
                                Add Handbook Document Statement
                            </h5>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                Define the document label/category (e.g., Code of Conduct, Safety Manual), then upload the PDF.
                            </p>
                        </div>
                    </div>

                    <form class="space-y-4" @submit.prevent="$emit('submit')">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-2">
                                Document Type Title
                            </label>
                            <input
                                type="text"
                                :value="doctype"
                                class="w-full h-9.5 px-3 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs outline-none"
                                placeholder="e.g. Employee Handbook 2026 Edition"
                                @input="$emit('update:doctype', ($event.target as HTMLInputElement).value)"
                            />
                            <span v-if="attachmentError" class="text-xs text-rose-500 mt-1 block">{{ attachmentError }}</span>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button
                                type="button"
                                class="h-9 px-4 text-xs font-bold rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all cursor-pointer"
                                @click="$emit('cancel-create')"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="h-9 inline-flex items-center gap-1.5 px-5 text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white shadow-2xs transition-all cursor-pointer"
                            >
                                <i class="mdi mdi-plus text-sm"></i>
                                <span>Add Document</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
defineProps<{
    attachments: any[];
    activeRow?: number | null;
    activeSubTab?: string;
    doctype?: string;
    attachmentError?: string;
    getAttachmentPath: (path: string) => string;
    isEditingAttachment: (id: number | string) => boolean;
}>();

defineEmits<{
    (e: "update:activeSubTab", val: string): void;
    (e: "update:doctype", val: string): void;
    (e: "highlight", index: number): void;
    (e: "delete", item: any): void;
    (e: "edit", item: any): void;
    (e: "cancel-edit"): void;
    (e: "file-upload", event: Event): void;
    (e: "upload", item: any): void;
    (e: "submit"): void;
    (e: "cancel-create"): void;
}>();

const subTabs = [
    { id: "documents", label: "Registered Documents", icon: "mdi-folder-outline" },
    { id: "create", label: "Create Statement", icon: "mdi-file-document-plus-outline" },
];
</script>
