import { storeToRefs } from "pinia";
import { useLoansStore } from "../store/loans.store";

export function useLoans() {
  const store = useLoansStore();
  return { ...storeToRefs(store),
    interestRates: store.interestRates,
    fetchLoans: store.fetchLoans,
    toggleSort: store.toggleSort,
    clearFilters: store.clearFilters,
    nextStep: store.nextStep,
    prevStep: store.prevStep,
    addDocuments: store.addDocuments,
    removeDocument: store.removeDocument,
    resetForm: store.resetForm,
    submitApplication: store.submitApplication,
  };
}
