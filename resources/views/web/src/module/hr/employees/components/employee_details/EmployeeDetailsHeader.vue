<template>
    <div class="relative w-full mb-8 group shrink-0">
        <!-- Modern SaaS Banner -->
        <div class="h-48 md:h-64 w-full bg-slate-200 dark:bg-slate-800 relative overflow-hidden rounded-3xl shadow-2xl transition-all duration-700">
            <!-- Dynamic Gradient Pattern -->
            <div class="absolute inset-0 opacity-40 dark:opacity-60 bg-gradient-to-br from-indigo-600 via-cyan-500 to-emerald-400 animate-pulse"></div>
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20"></div>
            
            <!-- Glassmorphism Overlay (Bottom) -->
            <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-slate-900/40 to-transparent backdrop-blur-[2px]"></div>
        </div>

        <!-- Profile Hero Section -->
        <div class="max-w-[1600px] mx-auto px-6 md:px-12 -mt-16 md:-mt-24 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-2">
                <!-- Avatar & Core Info -->
                <div class="flex flex-col md:flex-row md:items-end gap-6 group/profile">
                    <!-- Overlapping Avatar Holder -->
                    <div class="relative">
                        <div class="w-32 h-32 md:w-44 md:h-44 rounded-[2.5rem] p-1.5 bg-white dark:bg-slate-900 shadow-2xl transition-transform duration-500 group-hover/profile:scale-[1.02] overflow-hidden">
                            <img 
                                :src="data?.employee?.profile || '/assets/images/profile/default.webp'" 
                                class="w-full h-full object-cover rounded-[2rem] bg-slate-100 dark:bg-slate-800 shadow-inner"
                                alt="Profile Avatar"
                            />
                        </div>
                        <!-- Status Indicator Pill -->
                        <div class="absolute -bottom-2 -right-2 bg-white dark:bg-slate-900 p-1.5 rounded-2xl shadow-xl">
                            <div :class="[
                                'px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest flex items-center gap-1.5 shadow-inner transition-colors duration-300',
                                data?.employee?.status == 1 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-slate-500/10 text-slate-500'
                            ]">
                                <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                {{ data?.employee?.status_str || 'Active' }}
                            </div>
                        </div>
                    </div>

                    <!-- Identity Info -->
                    <div class="pb-2 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tight leading-none">
                                {{ data?.employee?.fname }} {{ data?.employee?.lname }}
                            </h1>
                            <div class="px-2.5 py-1 rounded-lg bg-white/50 dark:bg-slate-800/50 backdrop-blur-md text-slate-500 dark:text-slate-400 font-mono text-xs font-bold border border-slate-200/50 dark:border-slate-700/50 shadow-sm mt-1">
                                #{{ data?.employee?.empid || '---' }}
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-500 dark:text-slate-400 font-medium tracking-wide">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-teal-500/10 flex items-center justify-center">
                                    <i class="mdi mdi-briefcase-outline text-lg text-teal-600 dark:text-teal-400"></i>
                                </div>
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200 tracking-tight">{{ data?.employee?.position || 'Position Not Set' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center">
                                    <i class="mdi mdi-domain text-lg text-indigo-600 dark:text-indigo-400"></i>
                                </div>
                                <span class="text-sm">{{ data?.employee?.unit || 'Unassigned Unit' }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center">
                                    <i class="mdi mdi-map-marker-outline text-lg text-rose-600 dark:text-rose-400"></i>
                                </div>
                                <span class="text-sm font-semibold">{{ data?.employee?.site_info?.name || 'Main Campus' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons: Contextual Header Actions -->
                <div class="flex items-center gap-3 pb-2 self-center md:self-end">
                    <button class="px-5 py-2.5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 text-slate-700 dark:text-slate-200 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-all shadow-sm flex items-center gap-2">
                        <i class="mdi mdi-export-variant"></i>
                        Share
                    </button>
                    <button class="px-6 py-2.5 rounded-2xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-sm font-black hover:opacity-90 transition-all shadow-xl flex items-center gap-2 shadow-indigo-500/20 active:scale-95 duration-200">
                        <i class="mdi mdi-account-edit"></i>
                        Edit Profile
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    data: {
        type: Object,
        required: true
    }
});
</script>