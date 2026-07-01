// API request layer for Leave Master (Policies) module
// Simulated network endpoints with local memory states

// In-memory mock database of leave policies
let mockPolicies = [
  {
    id: "POL-01",
    code: "VL",
    name: "Vacation Leave",
    credits: 15.0,
    accrual: "Monthly",
    paid: true,
    eligibility: "All",
    attachment_threshold: 0,
    status: "Active",
    description: "Paid vacation credits for rest and recreation activities."
  },
  {
    id: "POL-02",
    code: "SL",
    name: "Sick Leave",
    credits: 15.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "All",
    attachment_threshold: 2,
    status: "Active",
    description: "Paid leave credits for medical check-ups, illnesses, or recovery. Medical certificates are required if duration exceeds 2 days."
  },
  {
    id: "POL-03",
    code: "EL",
    name: "Emergency Leave",
    credits: 5.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "All",
    attachment_threshold: 0,
    status: "Active",
    description: "Paid leave credits for urgent and unforeseen family or household incidents."
  },
  {
    id: "POL-04",
    code: "ML",
    name: "Maternity Leave",
    credits: 105.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "Female",
    attachment_threshold: 1,
    status: "Active",
    description: "Extended paid leave for childbirth recovery. Requires medical/birth certificates upload."
  },
  {
    id: "POL-05",
    code: "PL",
    name: "Paternity Leave",
    credits: 7.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "Male",
    attachment_threshold: 1,
    status: "Active",
    description: "Paid leave for male regular employees to assist spouses in childbirth recovery."
  },
  {
    id: "POL-06",
    code: "SPL",
    name: "Solo Parent Leave",
    credits: 7.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "All",
    attachment_threshold: 1,
    status: "Active",
    description: "Special paid leave under R.A. 8972 for solo parents. Valid Solo Parent ID must be on record."
  },
  {
    id: "POL-07",
    code: "BL",
    name: "Bereavement Leave",
    credits: 3.0,
    accrual: "Lump Sum",
    paid: true,
    eligibility: "All",
    attachment_threshold: 1,
    status: "Active",
    description: "Paid leave for employees suffering death in their immediate family circles. Requires death certificate audit."
  },
  {
    id: "POL-08",
    code: "UPL",
    name: "Unpaid Leave",
    credits: 30.0,
    accrual: "Lump Sum",
    paid: false,
    eligibility: "All",
    attachment_threshold: 0,
    status: "Active",
    description: "Unpaid leave of absence when standard paid credits are exhausted."
  }
];

export function useApiRequest() {
  return {
    // 1. Get policies with filtering
    getPolicies: async (filters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      let filtered = [...mockPolicies];

      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.name.toLowerCase().includes(query) ||
          item.code.toLowerCase().includes(query) ||
          (item.description && item.description.toLowerCase().includes(query))
        );
      }

      if (filters.paid !== undefined && filters.paid !== "All") {
        const isPaid = filters.paid === "Paid";
        filtered = filtered.filter(item => item.paid === isPaid);
      }

      if (filters.status && filters.status !== "All") {
        filtered = filtered.filter(item => item.status === filters.status);
      }

      return {
        success: true,
        data: filtered,
        total: filtered.length
      };
    },

    // 2. Create new policy
    createPolicy: async (data) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      
      // Make sure code doesn't exist
      const exists = mockPolicies.some(p => p.code.toUpperCase() === data.code.toUpperCase());
      if (exists) {
        return { success: false, message: `Leave code '${data.code.toUpperCase()}' already exists.` };
      }

      const newId = `POL-${Math.floor(10 + Math.random() * 90)}`;
      const newPolicy = {
        id: newId,
        code: data.code.toUpperCase(),
        name: data.name,
        credits: parseFloat(data.credits || 0),
        accrual: data.accrual,
        paid: !!data.paid,
        eligibility: data.eligibility || "All",
        attachment_threshold: parseInt(data.attachment_threshold || 0),
        status: "Active",
        description: data.description || ""
      };

      mockPolicies.push(newPolicy);
      return {
        success: true,
        data: newPolicy
      };
    },

    // 3. Update existing policy
    updatePolicy: async (id, data) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const policy = mockPolicies.find(p => p.id === id);
      if (policy) {
        policy.name = data.name;
        policy.credits = parseFloat(data.credits || 0);
        policy.accrual = data.accrual;
        policy.paid = !!data.paid;
        policy.eligibility = data.eligibility || "All";
        policy.attachment_threshold = parseInt(data.attachment_threshold || 0);
        policy.description = data.description || "";
        return { success: true, data: policy };
      }
      return { success: false, message: "Policy configuration not found." };
    },

    // 4. Delete policy
    deletePolicy: async (id) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      const index = mockPolicies.findIndex(p => p.id === id);
      if (index !== -1) {
        mockPolicies.splice(index, 1);
        return { success: true };
      }
      return { success: false, message: "Policy configuration not found." };
    },

    // 5. Toggle active/inactive status
    togglePolicyStatus: async (id) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      const policy = mockPolicies.find(p => p.id === id);
      if (policy) {
        policy.status = policy.status === "Active" ? "Inactive" : "Active";
        return { success: true, data: policy };
      }
      return { success: false, message: "Policy configuration not found." };
    },

    // 6. Get stats summary
    getStatistics: async () => {
      await new Promise(resolve => setTimeout(resolve, 200));
      const total = mockPolicies.length;
      const active = mockPolicies.filter(p => p.status === "Active").length;
      const paid = mockPolicies.filter(p => p.paid && p.status === "Active").length;
      const unpaid = mockPolicies.filter(p => !p.paid && p.status === "Active").length;
      
      // Calculate average credits cap (excluding extreme exceptions or maternity which bias averages)
      const standardCredits = mockPolicies.filter(p => p.credits < 100);
      const totalCredits = standardCredits.reduce((sum, p) => sum + p.credits, 0);
      const averageCredits = standardCredits.length > 0 ? (totalCredits / standardCredits.length) : 0;

      return {
        success: true,
        data: {
          total,
          active,
          paid,
          unpaid,
          averageCredits: parseFloat(averageCredits.toFixed(1))
        }
      };
    }
  };
}
