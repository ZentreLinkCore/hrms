import { storeToRefs } from "pinia";
import { useCompensationBenefitsStore } from "../store/compensation_benefits.store";

export function useCompensationBenefits() {
  const store = useCompensationBenefitsStore();
  return {
    ...storeToRefs(store),
    toggleSort: store.toggleSort,
    clearFilters: store.clearFilters,
    validateClaim: store.validateClaim,
    addClaimDocuments: store.addClaimDocuments,
    removeClaimDocument: store.removeClaimDocument,
    resetForm: store.resetForm,
    submitClaim: store.submitClaim,
    fetchCompensationData: store.fetchCompensationData,
    fetchClaims: store.fetchClaims,
  };
}
