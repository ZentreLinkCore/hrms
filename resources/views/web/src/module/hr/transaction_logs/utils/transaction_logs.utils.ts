export function actionTypeClass(type: string | number) {
    const val = Number(type);
    if (val === 0) {
        // Insert
        return "bg-emerald-50 dark:bg-emerald-950/20 text-emerald-600 dark:text-emerald-400 border-emerald-100/50 dark:border-emerald-900/30";
    } else if (val === 1) {
        // Update
        return "bg-amber-50 dark:bg-amber-950/20 text-amber-600 dark:text-amber-400 border-amber-100/50 dark:border-amber-900/30";
    } else {
        // Delete
        return "bg-rose-50 dark:bg-rose-950/20 text-rose-600 dark:text-rose-400 border-rose-100/50 dark:border-rose-900/30";
    }
}

export function actionTypeLabel(type: string | number) {
    const val = Number(type);
    return val === 0 ? "Insert" : val === 1 ? "Update" : "Delete";
}

export function moduleBadgeClass(moduleName: string) {
    if (!moduleName) return "bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300";
    const name = moduleName.toLowerCase();
    if (name.includes("hr")) {
        return "bg-indigo-50 dark:bg-indigo-950/30 text-indigo-600 dark:text-indigo-400 border border-indigo-100/50 dark:border-indigo-900/30";
    } else if (name.includes("payroll")) {
        return "bg-sky-50 dark:bg-sky-950/30 text-sky-600 dark:text-sky-400 border border-sky-100/50 dark:border-sky-900/30";
    } else if (name.includes("timekeeping")) {
        return "bg-teal-50 dark:bg-teal-950/30 text-teal-600 dark:text-teal-400 border border-teal-100/50 dark:border-teal-900/30";
    }
    return "bg-slate-50 dark:bg-slate-900 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-800";
}

export function userInitials(fullname: string) {
    if (!fullname) return "?";
    return fullname
        .split(" ")
        .map((n) => n[0])
        .slice(0, 2)
        .join("")
        .toUpperCase();
}

export function avatarColorClass(fullname: string) {
    if (!fullname) return "bg-slate-200 text-slate-600";
    const charCode = fullname.charCodeAt(0) + (fullname.charCodeAt(1) || 0);
    const colors = [
        "bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300",
        "bg-teal-100 text-teal-700 dark:bg-teal-900/50 dark:text-teal-300",
        "bg-sky-100 text-sky-700 dark:bg-sky-900/50 dark:text-sky-300",
        "bg-violet-100 text-violet-700 dark:bg-violet-900/50 dark:text-violet-300",
        "bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300",
        "bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300",
    ];
    return colors[charCode % colors.length];
}
