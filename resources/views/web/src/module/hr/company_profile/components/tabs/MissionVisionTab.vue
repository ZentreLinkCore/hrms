<template>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Mission -->
        <article class="relative rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500/5 rounded-full -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700">
                <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-900/40 flex items-center justify-center">
                    <i class="mdi mdi-bullseye-arrow text-teal-600 dark:text-teal-400"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Corporate Mission</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">What we do and why we exist</p>
                </div>
            </div>

            <div class="p-5">
                <textarea
                    maxlength="1000"
                    rows="6"
                    placeholder="Write down the company's mission statement..."
                    v-model="data.mission"
                    class="w-full p-4 bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all leading-relaxed resize-y min-h-[140px]"
                ></textarea>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-2 text-right">
                    {{ (data.mission || "").length }} / 1000
                </p>
            </div>
        </article>

        <!-- Vision -->
        <article class="relative rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-sm overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/5 rounded-full -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

            <div class="flex items-center gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700">
                <div class="w-9 h-9 rounded-lg bg-indigo-50 dark:bg-indigo-900/40 flex items-center justify-center">
                    <i class="mdi mdi-eye-outline text-indigo-600 dark:text-indigo-400"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Corporate Vision</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Where we're headed as an organization</p>
                </div>
            </div>

            <div class="p-5">
                <textarea
                    maxlength="1000"
                    rows="6"
                    placeholder="Write down the company's vision statement..."
                    v-model="data.vision"
                    class="w-full p-4 bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-700 dark:text-slate-300 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:bg-white dark:focus:bg-slate-900 focus:border-teal-500 focus:ring-4 focus:ring-teal-500/10 transition-all leading-relaxed resize-y min-h-[140px]"
                ></textarea>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-2 text-right">
                    {{ (data.vision || "").length }} / 1000
                </p>
            </div>
        </article>
    </div>
</template>

<script setup>
defineProps({
    data: { type: Object, required: true },
});
</script>
