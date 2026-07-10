import type { ClaimFormData } from "../types/types.compensation_benefits";

export const createInitialClaimFormData = (): ClaimFormData => ({
    claim_type: "",
    amount: null,
    claim_date: "",
    description: "",
    documents: [],
});