export function useLoansApi() {
  return {
    getLoans: async () => {
      // Return list of mock loans
      return {
        data: [
          {
            id: "LN-2026-0001",
            loan_type: "Salary Loan",
            amount_requested: 50000,
            tenure: 12,
            interest_rate: 2.0, // 2% flat annual
            monthly_deduction: 4250, // (50000 + 1000) / 12 = 4250
            start_date: "2026-07-15",
            reason: "Personal medical expenses and checkup.",
            status: 0, // Pending
            created_at: "2026-06-25",
            documents: ["medical_abstract.pdf"]
          },
          {
            id: "LN-2026-0002",
            loan_type: "Emergency Loan",
            amount_requested: 15000,
            tenure: 6,
            interest_rate: 1.5,
            monthly_deduction: 2537.5, // (15000 + 225) / 6 = 2537.5
            start_date: "2026-05-15",
            reason: "Urgent home roof repairs due to storm damage.",
            status: 1, // Approved
            created_at: "2026-05-02",
            documents: ["roof_damage_photo.jpg"]
          },
          {
            id: "LN-2026-0003",
            loan_type: "Educational Loan",
            amount_requested: 30000,
            tenure: 12,
            interest_rate: 1.0,
            monthly_deduction: 2525, // (30000 + 300) / 12 = 2525
            start_date: "2025-09-15",
            reason: "Tuition fee payment for graduate school.",
            status: 3, // Paid
            created_at: "2025-08-10",
            documents: ["tuition_invoice.pdf"]
          },
          {
            id: "LN-2026-0004",
            loan_type: "Calamity Loan",
            amount_requested: 20000,
            tenure: 6,
            interest_rate: 0.0, // Interest free
            monthly_deduction: 3333.33,
            start_date: "2026-01-15",
            reason: "Flooding rehabilitation assistance.",
            status: 2, // Rejected
            created_at: "2026-01-05",
            documents: []
          }
        ]
      };
    },
    
    submitLoan: async (formData: any) => {
      // Simulate API delay
      await new Promise(resolve => setTimeout(resolve, 1000));
      return {
        success: true,
        message: "Your loan application has been submitted successfully and is pending review.",
        data: {
          id: `LN-2026-000${Math.floor(Math.random() * 900) + 100}`,
          ...formData,
          status: 0,
          created_at: new Date().toISOString().split('T')[0]
        }
      };
    }
  };
}
