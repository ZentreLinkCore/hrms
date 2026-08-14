import { onMounted, watch } from 'vue';
import { storeToRefs } from 'pinia';
import { useYearToDateStore } from '../store/year_to_date.store';
export { fmt, fmtPct } from '../utils/year_to_date.utils';

export function useYearToDate() {
    const store = useYearToDateStore();
    const refs = storeToRefs(store);

    watch(refs.selectedYear, (newYear) => {
        void store.loadYtdData(newYear);
    });

    onMounted(() => {
        if (!refs.hasLoaded.value) {
            void store.loadYtdData();
        }
    });

    return {
        ...refs,
        toggleSort: store.toggleSort,
        resetFilters: store.resetFilters,
        printTable: store.printTable,
        exportToExcel: store.exportToExcel,
        exportToPDF: store.exportToPDF,
        loadYtdData: store.loadYtdData,
    };
}
