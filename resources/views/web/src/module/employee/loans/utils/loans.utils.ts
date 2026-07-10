import type { LoanFormData } from "../types/types.loans";

export const INTEREST_RATES: Record<string, number> = {
    "Salary Loan": 0.02,
    "Emergency Loan": 0.015,
    "Educational Loan": 0.01,
    "Calamity Loan": 0.0,
    "Housing Loan": 0.035,
    "Car Loan": 0.04,
};

export const createInitialLoanFormData = (): LoanFormData => ({
    loan_type: "",
    amount_requested: null,
    reason: "",
    tenure: null,
    start_date: "",
    agree_to_terms: false,
    documents: [],
});