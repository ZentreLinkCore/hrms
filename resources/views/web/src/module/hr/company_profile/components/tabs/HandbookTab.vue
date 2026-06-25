<template>
    <section class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
        <!-- Section header -->
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-900/40 flex items-center justify-center">
                    <i class="mdi mdi-book-open-page-variant text-amber-600 dark:text-amber-400 text-lg"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Employee Handbook</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">PDF guidelines, rules, and policies</p>
                </div>
            </div>
        </div>

        <!-- Sub-tabs: Documents | Create Statement -->
        <div class="px-5 pt-4">
            <nav
                class="flex gap-1 overflow-x-auto p-1 bg-slate-50 dark:bg-slate-900/60 rounded-xl border border-slate-200 dark:border-slate-700"
                aria-label="Handbook sections"
            >
                <button
                    v-for="tab in subTabs"
                    :key="tab.id"
                    type="button"
                    @click="$emit('update:activeSubTab', tab.id)"
                    :class="[
                        'flex items-center gap-2 px-4 py-2.5 text-sm font-semibold rounded-lg whitespace-nowrap transition-all',
                        activeSubTab === tab.id
                            ? 'bg-white dark:bg-slate-800 text-teal-600 dark:text-teal-400 shadow-sm ring-1 ring-slate-200/60 dark:ring-slate-700'
                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-white/60 dark:hover:bg-slate-800/50',
                    ]"
                >
                    <i :class="['mdi', tab.icon, 'text-base']"></i>
                    {{ tab.label }}
                    <span
                        v-if="tab.id === 'documents' && attachments?.length"
                        class="ml-0.5 px-1.5 py-0.5 text-[10px] font-bold rounded-md bg-slate-200/80 dark:bg-slate-700 text-slate-600 dark:text-slate-300"
                    >
                        {{ attachments.length }}
                    </span>
                </button>
            </nav>
        </div>

        <div class="p-5">
            <!-- Documents tab -->
            <div v-if="activeSubTab === 'documents'">
                <div
                    v-if="!attachments?.length"
                    class="flex flex-col items-center justify-center py-14 px-6 text-center rounded-xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20"
                >
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                        <i class="mdi mdi-file-document-outline text-2xl text-slate-400"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300">No handbook documents yet</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mb-5">
                        Create a statement first, then upload your PDF handbook files.
                    </p>
                    <button
                        type="button"
                        @click="$emit('update:activeSubTab', 'create')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                    >
                        <i class="mdi mdi-plus text-base"></i>
                        Create Statement
                    </button>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    <article
                        v-for="(item, index) in attachments"
                        :key="item.company_id || item.id"
                        @click="$emit('highlight', index)"
                        :class="[
                            'group relative rounded-xl border p-5 flex flex-col min-h-[180px] transition-all duration-200 cursor-pointer',
                            activeRow === index
                                ? 'border-teal-500 dark:border-teal-400 bg-teal-50/30 dark:bg-teal-950/20 shadow-md ring-1 ring-teal-500/20'
                                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/40 hover:border-slate-300 dark:hover:border-slate-600 hover:shadow-md',
                        ]"
                    >
                        <div class="flex items-start gap-3 mb-4">
                            <div
                                class="w-11 h-11 rounded-xl bg-red-50 dark:bg-red-950/30 border border-red-100 dark:border-red-900/30 flex items-center justify-center shrink-0"
                            >
                                <i class="mdi mdi-file-pdf-box text-xl text-red-500"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h5 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-2 leading-snug">
                                    {{ item.doctype }}
                                </h5>
                                <p class="text-[10px] font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mt-1">
                                    PDF Handbook
                                </p>
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 dark:border-slate-700 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <a
                                    v-if="item.attachment"
                                    :href="getAttachmentPath(item.attachment)"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    @click.stop
                                    class="inline-flex items-center justify-center p-2 rounded-lg bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all"
                                    title="View PDF"
                                >
                                    <i class="mdi mdi-eye-outline text-base"></i>
                                </a>
                                <button
                                    type="button"
                                    @click.stop="$emit('delete', item)"
                                    class="inline-flex items-center justify-center p-2 rounded-lg bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30 hover:bg-rose-100 dark:hover:bg-rose-950/50 transition-all"
                                    title="Delete"
                                >
                                    <i class="mdi mdi-trash-can-outline text-base"></i>
                                </button>
                            </div>

                            <button
                                type="button"
                                @click.stop="$emit('edit', item)"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[10px] font-bold rounded-lg bg-teal-50 dark:bg-teal-950/30 text-teal-700 dark:text-teal-400 border border-teal-100 dark:border-teal-900/30 hover:bg-teal-100 dark:hover:bg-teal-900/40 transition-all"
                            >
                                <i class="mdi mdi-cloud-upload-outline"></i>
                                Upload
                            </button>
                        </div>

                        <!-- Upload overlay -->
                        <div
                            v-if="isEditingAttachment(item.id)"
                            class="absolute inset-0 bg-white/95 dark:bg-slate-900/95 p-4 flex flex-col justify-between z-10 rounded-xl"
                            @click.stop
                        >
                            <div>
                                <label class="block text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                    Upload Document
                                </label>
                                <div
                                    class="border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-xl p-4 bg-slate-50 dark:bg-slate-950 flex flex-col items-center"
                                >
                                    <i class="mdi mdi-file-pdf-box text-3xl text-red-500 mb-2"></i>
                                    <input
                                        type="file"
                                        accept="application/pdf"
                                        class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer"
                                        @change="$emit('file-upload', $event)"
                                    />
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-2 mt-3">
                                <button
                                    type="button"
                                    @click="$emit('cancel-edit')"
                                    class="px-3 py-1.5 text-xs font-semibold text-slate-500 hover:text-slate-700 dark:text-slate-400 dark:hover:text-slate-200 transition-colors"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="button"
                                    @click="$emit('upload', item)"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-all shadow-sm"
                                >
                                    <i class="mdi mdi-check"></i>
                                    Save
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Create Statement tab -->
            <div v-else-if="activeSubTab === 'create'" class="max-w-xl">
                <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30 p-5 md:p-6">
                    <div class="flex items-start gap-3 mb-5">
                        <div class="w-10 h-10 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center shrink-0">
                            <i class="mdi mdi-file-document-plus text-teal-600 dark:text-teal-400 text-xl"></i>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-slate-900 dark:text-white">Create Statement</h5>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Add a document type, then upload the PDF from the Documents tab.
                            </p>
                        </div>
                    </div>

                    <form @submit.prevent="$emit('submit')" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                Document Type
                            </label>
                            <input
                                type="text"
                                :value="doctype"
                                class="w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-lg text-sm text-slate-700 dark:text-slate-200 placeholder:text-slate-400 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all shadow-sm"
                                placeholder="e.g. Employee Handbook"
                                @input="$emit('update:doctype', $event.target.value)"
                            />
                            <span v-if="attachmentError" class="text-xs text-rose-500 mt-1 block">{{ attachmentError }}</span>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button
                                type="button"
                                @click="$emit('cancel-create')"
                                class="px-4 py-2 text-sm font-semibold rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-bold rounded-lg bg-teal-600 hover:bg-teal-700 text-white shadow-sm shadow-teal-500/20 transition-all active:scale-95"
                            >
                                <i class="mdi mdi-plus text-base"></i>
                                Add Document
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
defineProps({
    attachments: { type: Array, default: () => [] },
    activeRow: { type: Number, default: null },
    activeSubTab: { type: String, default: "documents" },
    doctype: { type: String, default: "" },
    attachmentError: { type: String, default: "" },
    getAttachmentPath: { type: Function, required: true },
    isEditingAttachment: { type: Function, required: true },
});

defineEmits([
    "update:activeSubTab",
    "update:doctype",
    "highlight",
    "delete",
    "edit",
    "cancel-edit",
    "file-upload",
    "upload",
    "submit",
    "cancel-create",
]);

const subTabs = [
    { id: "documents", label: "Documents", icon: "mdi-folder-outline" },
    { id: "create", label: "Create Statement", icon: "mdi-file-document-plus-outline" },
];
</script>
