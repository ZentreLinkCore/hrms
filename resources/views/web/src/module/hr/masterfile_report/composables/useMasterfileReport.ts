import { ref, computed } from "vue";

export interface ReportModuleItem {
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

export function useMasterfileReport() {
    const activeCategory = ref<string>("all");
    const searchQuery = ref<string>("");

    const categories = [
        { id: "all", label: "All Reports", icon: "mdi-view-grid-outline" },
        { id: "personnel", label: "Personnel & Dates", icon: "mdi-account-clock-outline" },
        { id: "org", label: "Organization & Comp", icon: "mdi-domain" },
        { id: "exits", label: "Separations & Exits", icon: "mdi-account-arrow-right-outline" },
    ];

    const reportModules: ReportModuleItem[] = [
        {
            id: "hiredate",
            name: "Hired Dates Report",
            description: "Summary report tracking the exact onboarding and start dates for all company employees with tenure calculation.",
            category: "personnel",
            categoryLabel: "Personnel",
            path: "/hr/masterfile-report/hiredate",
            icon: "mdi-calendar-check-outline",
            image: "/assets/images/illustrations/hiredate.webp",
            colorClasses: "bg-emerald-500/10 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border-emerald-200/60 dark:border-emerald-800/40",
            tags: ["Start Date", "Tenure Years", "Excel Export"],
            featured: true,
        },
        {
            id: "birthday",
            name: "Employee Birthdays",
            description: "Master directory tracking employee birth dates and upcoming celebrations across organizational divisions.",
            category: "personnel",
            categoryLabel: "Personnel",
            path: "/hr/masterfile-report/birthday",
            icon: "mdi-cake-variant-outline",
            image: "/assets/images/illustrations/birthday.webp",
            colorClasses: "bg-teal-500/10 text-teal-600 dark:bg-teal-950/60 dark:text-teal-400 border-teal-200/60 dark:border-teal-800/40",
            tags: ["Birth Dates", "Age Metrics", "Printable"],
            featured: false,
        },
        {
            id: "contacts",
            name: "Employee Contacts",
            description: "Comprehensive emergency contact directory, permanent residential addresses, mobile numbers, and verified corporate emails.",
            category: "personnel",
            categoryLabel: "Directory",
            path: "/hr/masterfile-report/contacts",
            icon: "mdi-card-account-phone-outline",
            image: "/assets/images/illustrations/hr_contacts.webp",
            colorClasses: "bg-blue-500/10 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400 border-blue-200/60 dark:border-blue-800/40",
            tags: ["Phone Numbers", "Emails", "Addresses"],
            featured: false,
        },
        {
            id: "classification",
            name: "Employee Classifications",
            description: "Hierarchical organizational breakdown grouping staff by business unit, position level, and direct superior.",
            category: "org",
            categoryLabel: "Organization",
            path: "/hr/masterfile-report/classification",
            icon: "mdi-domain",
            image: "/assets/images/illustrations/hr_classification.webp",
            colorClasses: "bg-indigo-500/10 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400 border-indigo-200/60 dark:border-indigo-800/40",
            tags: ["Business Units", "Supervisors", "Job Levels"],
            featured: true,
        },
        {
            id: "compensation_benefits",
            name: "Compensation & Benefits",
            description: "Detailed masterfile of payroll salary rates, statutory government registration identifiers (SSS, PhilHealth, HDMF, TIN), and bank accounts.",
            category: "org",
            categoryLabel: "Compensation",
            path: "/hr/masterfile-report/compensation-benefits",
            icon: "mdi-cash-multiple",
            image: "/assets/images/illustrations/hr_comp_benefits.webp",
            colorClasses: "bg-cyan-500/10 text-cyan-600 dark:bg-cyan-950/60 dark:text-cyan-400 border-cyan-200/60 dark:border-cyan-800/40",
            tags: ["Salary Rates", "Statutory IDs", "Bank Accounts"],
            featured: true,
        },
        {
            id: "resigned",
            name: "Resigned Employees",
            description: "Separation audit register documenting former employee resignation logs, hire dates, effective separation dates, and historical departments.",
            category: "exits",
            categoryLabel: "Separations",
            path: "/hr/masterfile-report/resigned",
            icon: "mdi-account-arrow-right-outline",
            image: "/assets/images/illustrations/hr_resigned_emp.webp",
            colorClasses: "bg-amber-500/10 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400 border-amber-200/60 dark:border-amber-800/40",
            tags: ["Exit Logs", "Separation Dates", "Historical Archive"],
            featured: false,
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
