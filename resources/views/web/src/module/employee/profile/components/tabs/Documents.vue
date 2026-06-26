<template>
    <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 p-6">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center">
                <i class="fa fa-file-alt text-sky-600 dark:text-sky-400"></i>
            </div>
            My Documents
        </h2>

        <!-- Empty State -->
        <div v-if="!documents.length"
            class="py-12 flex flex-col items-center justify-center text-center bg-slate-50 dark:bg-slate-900/30 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
            <div class="w-12 h-12 rounded-2xl bg-white dark:bg-slate-800 flex items-center justify-center mb-3 shadow-sm">
                <i class="fa fa-folder-open text-slate-300 dark:text-slate-600 text-xl"></i>
            </div>
            <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">No documents found</p>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Your uploaded documents will appear here</p>
        </div>

        <!-- Documents List -->
        <div v-else class="space-y-3">
            <div v-for="doc in documents" :key="doc.id"
                class="flex items-center gap-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700/30 hover:bg-slate-100 dark:hover:bg-slate-700/50 transition-colors group">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                    :class="getDocIconBg(doc.file_extension)">
                    <i class="fa text-base" :class="getDocIcon(doc.file_extension)"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ doc.filename || doc.original_filename }}</p>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                        {{ doc.doc_type }} &bull; {{ formatDate(doc.created_at) }}
                    </p>
                </div>
                <a v-if="doc.path" :href="`/attachments/${doc.path}`" target="_blank"
                    class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/20 hover:bg-indigo-100 dark:hover:bg-indigo-900/30">
                    <i class="fa fa-download"></i>
                    Download
                </a>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    documents: { type: Array, default: () => [] }
});

const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const getDocIconBg = (ext) => {
    if (!ext) return 'bg-slate-100 dark:bg-slate-700';
    const e = ext.toLowerCase();
    if (['pdf'].includes(e)) return 'bg-red-100 dark:bg-red-900/30';
    if (['doc', 'docx'].includes(e)) return 'bg-blue-100 dark:bg-blue-900/30';
    if (['xls', 'xlsx'].includes(e)) return 'bg-emerald-100 dark:bg-emerald-900/30';
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(e)) return 'bg-violet-100 dark:bg-violet-900/30';
    return 'bg-slate-100 dark:bg-slate-700';
};

const getDocIcon = (ext) => {
    if (!ext) return 'fa-file text-slate-500';
    const e = ext.toLowerCase();
    if (['pdf'].includes(e)) return 'fa-file-pdf text-red-600 dark:text-red-400';
    if (['doc', 'docx'].includes(e)) return 'fa-file-word text-blue-600 dark:text-blue-400';
    if (['xls', 'xlsx'].includes(e)) return 'fa-file-excel text-emerald-600 dark:text-emerald-400';
    if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(e)) return 'fa-file-image text-violet-600 dark:text-violet-400';
    return 'fa-file text-slate-500';
};
</script>
