import { ref, computed } from "vue";

export interface EmploymentReportModuleItem {
    id: string;
    name: string;
    description: string;
    category: string;
    categoryLabel: string;
    path: string;
    icon: string;
    image?: string;
    colorClasses: string;
    tags: string[];
    featured?: boolean;
}

export function useEmploymentRecord() {
    const activeCategory = ref<string>("all");
    const searchQuery = ref<string>("");

    const categories = [
        { id: "all", label: "All Reports", icon: "mdi-view-grid-outline" },
        { id: "credentials", label: "Credentials & Education", icon: "mdi-school-outline" },
        { id: "career", label: "Career & Movement", icon: "mdi-briefcase-account-outline" },
        { id: "conduct", label: "Conduct & Recognition", icon: "mdi-trophy-award" },
    ];

    const reportModules: EmploymentReportModuleItem[] = [
        {
            id: "educational_attainment",
            name: "Educational Attainment",
            description: "Directory of formal education, degrees, completed courses, and graduated academic institutions.",
            category: "credentials",
            categoryLabel: "Education",
            path: "/hr/employment-record/educational-attainment",
            icon: "mdi-school-outline",
            image: "/assets/images/illustrations/hr_educ_attain.webp",
            colorClasses: "bg-emerald-500/10 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/40",
            tags: ["Degrees", "Schools", "Graduation Years"],
            featured: true,
        },
        {
            id: "employment_history",
            name: "Employment History",
            description: "Prior external work experience, past company tenures, job positions, and professional backgrounds.",
            category: "career",
            categoryLabel: "Career",
            path: "/hr/employment-record/employment-history",
            icon: "mdi-history",
            image: "/assets/images/illustrations/hr_employment_history.webp",
            colorClasses: "bg-teal-500/10 text-teal-600 dark:bg-teal-950/60 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/40",
            tags: ["Past Employers", "Positions", "Tenure Timeline"],
            featured: true,
        },
        {
            id: "employees_movement",
            name: "Employee Movement",
            description: "Internal transfers, position promotions, organizational reassignments, and department movements.",
            category: "career",
            categoryLabel: "Movement",
            path: "/hr/employment-record/employees-movement",
            icon: "mdi-transfer",
            image: "/assets/images/illustrations/hr_employee_movement.webp",
            colorClasses: "bg-cyan-500/10 text-cyan-600 dark:bg-cyan-950/60 dark:text-cyan-400 border-cyan-200/60 dark:border-cyan-800/40",
            tags: ["Promotions", "Transfers", "Unit Changes"],
            featured: false,
        },
        {
            id: "examinations_taken",
            name: "Examinations Taken",
            description: "Civil service assessments, government examinations, competency tests, and certifications.",
            category: "credentials",
            categoryLabel: "Exams",
            path: "/hr/employment-record/examinations-taken",
            icon: "mdi-file-certificate-outline",
            image: "/assets/images/illustrations/hr_exams_taken.webp",
            colorClasses: "bg-blue-500/10 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400 border-blue-200/60 dark:border-blue-800/40",
            tags: ["Board Exams", "Civil Service", "Ratings"],
            featured: false,
        },
        {
            id: "licences",
            name: "Professional Licences",
            description: "PRC licenses, driver's licenses, government accreditations, and regulatory permits.",
            category: "credentials",
            categoryLabel: "Licenses",
            path: "/hr/employment-record/licences",
            icon: "mdi-card-account-details-outline",
            image: "/assets/images/illustrations/hr_licences.webp",
            colorClasses: "bg-indigo-500/10 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/40",
            tags: ["PRC License", "License Numbers", "Validations"],
            featured: false,
        },
        {
            id: "training",
            name: "Trainings Taken",
            description: "Corporate workshops, certified seminars, technical skill bootcamps, and continuing education.",
            category: "career",
            categoryLabel: "Trainings",
            path: "/hr/employment-record/training-taken",
            icon: "mdi-certificate-outline",
            image: "/assets/images/illustrations/hr_trainings_taken.webp",
            colorClasses: "bg-violet-500/10 text-violet-600 dark:bg-violet-950/60 dark:text-violet-400 border-violet-200/60 dark:border-violet-800/40",
            tags: ["Seminars", "Facilitators", "Certificates"],
            featured: true,
        },
        {
            id: "disciplinary_action",
            name: "Disciplinary Actions",
            description: "Formal notices, administrative sanctions, memorandum records, and penalty logs.",
            category: "conduct",
            categoryLabel: "Conduct",
            path: "/hr/employment-record/disciplinary-action",
            icon: "mdi-gavel",
            image: "/assets/images/illustrations/hr_disciplinary_action.webp",
            colorClasses: "bg-rose-500/10 text-rose-600 dark:bg-rose-950/60 dark:text-rose-400 border-rose-200/60 dark:border-rose-800/40",
            tags: ["Sanctions", "Incident Dates", "Penalty Status"],
            featured: false,
        },
        {
            id: "awards",
            name: "Employee Awards",
            description: "Merit recognitions, service awards, employee excellence honors, and company achievements.",
            category: "conduct",
            categoryLabel: "Recognition",
            path: "/hr/employment-record/awards",
            icon: "mdi-trophy-award",
            image: "/assets/images/illustrations/hr_awards.webp",
            colorClasses: "bg-amber-500/10 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/40",
            tags: ["Excellence", "Service Awards", "Honors"],
            featured: true,
        },
    ];

    const filteredModules = computed(() => {
        return reportModules.filter((module) => {
            const matchesCategory =
                activeCategory.value === "all" || module.category === activeCategory.value;
            const query = searchQuery.value.trim().toLowerCase();
            const matchesSearch =
                !query ||
                module.name.toLowerCase().includes(query) ||
                module.description.toLowerCase().includes(query) ||
                module.categoryLabel.toLowerCase().includes(query) ||
                module.tags.some((tag) => tag.toLowerCase().includes(query));

            return matchesCategory && matchesSearch;
        });
    });

    function getCategoryCount(catId: string) {
        if (catId === "all") return reportModules.length;
        return reportModules.filter((m) => m.category === catId).length;
    }

    return {
        activeCategory,
        searchQuery,
        categories,
        reportModules,
        filteredModules,
        getCategoryCount,
    };
}
