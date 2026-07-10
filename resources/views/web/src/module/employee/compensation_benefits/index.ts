export { useCompensationBenefitsApi } from "./api/compensation_benefits.api";
export { useCompensationBenefits } from "./composables/useCompensationBenefits";
export { useCompensationBenefitsStore } from "./store/compensation_benefits.store";
export type { ClaimRecord, ClaimFormData, CompensationProfile } from "./types/types.compensation_benefits";
export { default as compensationBenefitsRoutes } from "./route/compensation_benefits.routes";