<template>
    <div class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8">
        <!-- Spinner Overlay -->
        <LoadingState :is-visible="isLoading" message="Loading..." />

        <!-- Breadcrumbs -->
        <nav class="mb-4" aria-label="Breadcrumb">
            <ol class="flex items-center gap-2 text-sm">
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors">
                        <i class="mdi mdi-home text-base"></i>
                    </a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <a href="#" class="text-slate-400 dark:text-slate-500 hover:text-teal-600 transition-colors uppercase font-bold tracking-wider text-[10px]">HR</a>
                </li>
                <li class="text-slate-300 dark:text-slate-600">/</li>
                <li>
                    <span class="text-slate-700 dark:text-slate-300 font-bold uppercase tracking-wider text-[10px]">Employment Record Reports</span>
                </li>
            </ol>
        </nav>

        <!-- Header Card -->
        <div class="relative overflow-hidden rounded-2xl border border-slate-200/65 bg-gradient-to-r from-slate-900 to-slate-800 p-6 md:p-8 shadow-lg dark:border-slate-700 mb-8">
            <!-- Decorative Background Glows -->
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-teal-500/10 blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-emerald-500/10 blur-2xl"></div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-1">
                <div>
                    <h1 class="text-2xl font-black text-white tracking-tight">
                        Employment Record <span class="text-teal-400">Reports</span>
                    </h1>
                    <p class="mt-2 text-sm text-slate-400 max-w-2xl leading-relaxed">
                        Access and download report spreadsheets summarizing educational attainment, employment history, movement records, licenses, exams, trainings, awards, and disciplinary logs.
                    </p>
                </div>
            </div>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div v-for="(ca, index) in categories" :key="index"
                 class="card p-6 flex flex-col items-center justify-between text-center group cursor-pointer hover:border-teal-500/40 transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex flex-col items-center">
                    <!-- Icon Container -->
                    <div class="h-20 w-20 flex items-center justify-center rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700/50 shadow-inner group-hover:scale-110 transition-transform duration-300">
                        <template v-if="ca.icon.includes('/assets')">
                            <img :src="ca.icon" :alt="ca.name" class="h-12 w-12 object-contain" />
                        </template>
                        <template v-else>
                            <span :class="['text-slate-400 group-hover:text-teal-500 transition-colors', ca.icon]" style="font-size: 36px;"></span>
                        </template>
                    </div>

                    <h3 class="text-sm font-black text-slate-800 dark:text-slate-200 mt-4 tracking-tight">
                        {{ ca.name }}
                    </h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 max-w-xs leading-relaxed">
                        Generates a comprehensive report detailing employee {{ ca.name.toLowerCase() }}.
                    </p>
                </div>

                <div class="mt-6 w-full">
                    <router-link class="btn-primary w-full justify-center text-xs font-bold py-2 rounded-lg" :to="ca.path">
                        View Report
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from "vue";
import LoadingState from "@/src/components/LoadingState.vue";

const isLoading = ref(false);

const categories = [
    { name: "Educational Attainment", icon: "/assets/images/illustrations/hr_educ_attain.webp", path: "employment-record/educational-attainment" },
    { name: "Employment History", icon: "/assets/images/illustrations/hr_employment_history.webp", path: "employment-record/employment-history" },
    { name: "Employee Movement", icon: "/assets/images/illustrations/hr_employee_movement.webp", path: "employment-record/employees-movement" },
    { name: "Examinations Taken", icon: "/assets/images/illustrations/hr_exams_taken.webp", path: "employment-record/examinations-taken" },
    { name: "Licences", icon: "/assets/images/illustrations/hr_licences.webp", path: "employment-record/licences" },
    { name: "Trainings Taken", icon: "/assets/images/illustrations/hr_trainings_taken.webp", path: "employment-record/training-taken" },
    { name: "Disciplinary Action", icon: "/assets/images/illustrations/hr_disciplinary_action.webp", path: "employment-record/disciplinary-action" },
    { name: "Employee Awards", icon: "/assets/images/illustrations/hr_awards.webp", path: "employment-record/awards" }
];
</script>