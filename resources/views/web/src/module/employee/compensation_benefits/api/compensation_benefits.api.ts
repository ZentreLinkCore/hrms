export function useCompensationBenefitsApi() {
  return {
    getCompensationDetails: async () => {
      // Simulate small delay
      await new Promise(resolve => setTimeout(resolve, 300));
      return {
        success: true,
        data: {
          salary: {
            basic_salary: 75000,
            allowance_total: 8500,
            gross_salary: 83500,
            net_salary: 69250
          },
          allowances: [
            { id: 1, name: "Rice Allowance", amount: 2500, frequency: "Monthly" },
            { id: 2, name: "Meal Allowance", amount: 2000, frequency: "Monthly" },
            { id: 3, name: "Clothing Allowance", amount: 1500, frequency: "Monthly" },
            { id: 4, name: "Transportation Allowance", amount: 2500, frequency: "Monthly" }
          ],
          contributions: {
            sss: { employee: 1350, employer: 2700, total: 4050 },
            philhealth: { employee: 1125, employer: 1125, total: 2250 },
            pagibig: { employee: 200, employer: 200, total: 400 }
          },
          hmo: {
            plan_name: "CareHealth Max Premium Plus",
            member_id: "HMO-2026-89472",
            coverage: "Individual + 2 Dependents",
            max_limit: 250000,
            dependents: [
              { name: "Jane Doe", relationship: "Spouse", status: "Active", enrolled_date: "2025-01-10" },
              { name: "Billy Doe", relationship: "Child", status: "Active", enrolled_date: "2025-01-10" }
            ]
          },
          insurance: {
            provider: "SunLife Corporate Secure",
            policy_id: "LIFE-SUN-77291",
            coverage_amount: 1500000,
            beneficiaries: "Jane Doe (100% Share)",
            enrolled_date: "2025-01-10"
          }
        }
      };
    },

    getClaims: async () => {
      await new Promise(resolve => setTimeout(resolve, 400));
      return {
        success: true,
        data: [
          {
            id: "CLM-2026-0001",
            claim_type: "Medical Reimbursement",
            amount: 2450.50,
            date_filed: "2026-06-15",
            description: "Prescribed antibiotic medications and checkup invoice.",
            status: 1, // Approved
            receipt: "medical_invoice_001.pdf"
          },
          {
            id: "CLM-2026-0002",
            claim_type: "Optical Claim",
            amount: 5000.00,
            date_filed: "2026-06-10",
            description: "Annual eye examination and prescription glass frames.",
            status: 0, // Pending
            receipt: "optical_receipt_294.jpg"
          },
          {
            id: "CLM-2026-0003",
            claim_type: "Dental Claim",
            amount: 1800.00,
            date_filed: "2026-05-20",
            description: "Routine oral prophylaxis and tooth restoration.",
            status: 1, // Approved
            receipt: "dental_clinic_invoice.jpg"
          },
          {
            id: "CLM-2026-0004",
            claim_type: "Wellness Benefit",
            amount: 3000.00,
            date_filed: "2026-03-05",
            description: "Gym subscription reimbursement request.",
            status: 2, // Rejected
            receipt: "gym_membership_bill.pdf"
          }
        ]
      };
    },

    submitClaim: async (formData: any) => {
      await new Promise(resolve => setTimeout(resolve, 1000));
      return {
        success: true,
        message: "Your benefit claim has been successfully submitted and is queued for review.",
        data: {
          id: `CLM-2026-00${Math.floor(Math.random() * 90) + 10}`,
          ...formData,
          status: 0,
          date_filed: new Date().toISOString().split('T')[0]
        }
      };
    }
  };
}
