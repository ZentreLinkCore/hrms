// API request layer for Timekeeping Holidays module
// Simulated network endpoints with local memory states

// In-memory mock database of holidays
let mockHolidays = [
  {
    id: "HOL-001",
    name: "New Year's Day",
    date: "2026-01-01",
    type: "Regular",
    rate: 200,
    description: "Official start of the calendar year. Public holiday nationwide."
  },
  {
    id: "HOL-002",
    name: "Chinese New Year",
    date: "2026-02-17",
    type: "Special Non-Working",
    rate: 130,
    description: "Traditional lunar celebration. Special non-working day."
  },
  {
    id: "HOL-003",
    name: "Maundy Thursday",
    date: "2026-04-02",
    type: "Regular",
    rate: 200,
    description: "Holy Week commemoration. Regular holiday."
  },
  {
    id: "HOL-004",
    name: "Good Friday",
    date: "2026-04-03",
    type: "Regular",
    rate: 200,
    description: "Holy Week commemoration. Regular holiday."
  },
  {
    id: "HOL-005",
    name: "Araw ng Kagitingan (Day of Valor)",
    date: "2026-04-09",
    type: "Regular",
    rate: 200,
    description: "National day of remembrance for WWII veterans."
  },
  {
    id: "HOL-006",
    name: "Labor Day",
    date: "2026-05-01",
    type: "Regular",
    rate: 200,
    description: "International Workers' Day tribute. Regular holiday."
  },
  {
    id: "HOL-007",
    name: "Independence Day",
    date: "2026-06-12",
    type: "Regular",
    rate: 200,
    description: "Commemoration of the declaration of Philippine Independence."
  },
  {
    id: "HOL-008",
    name: "Ninoy Aquino Day",
    date: "2026-08-21",
    type: "Special Non-Working",
    rate: 130,
    description: "Commemoration of the death anniversary of Senator Benigno Aquino Jr."
  },
  {
    id: "HOL-009",
    name: "National Heroes Day",
    date: "2026-08-31",
    type: "Regular",
    rate: 200,
    description: "Tribute to all heroes of the nation. Celebrated last Monday of August."
  },
  {
    id: "HOL-010",
    name: "All Saints' Day",
    date: "2026-11-01",
    type: "Special Non-Working",
    rate: 130,
    description: "Traditional day of remembrance for departed loved ones."
  },
  {
    id: "HOL-011",
    name: "ZentreLink Anniversary",
    date: "2026-11-15",
    type: "Company Holiday",
    rate: 100,
    description: "Founding anniversary of ZentreLink. Paid day-off for all employees."
  },
  {
    id: "HOL-012",
    name: "Bonifacio Day",
    date: "2026-11-30",
    type: "Regular",
    rate: 200,
    description: "Birth anniversary celebration of Andres Bonifacio."
  },
  {
    id: "HOL-013",
    name: "Christmas Day",
    date: "2026-12-25",
    type: "Regular",
    rate: 200,
    description: "Christmas Day celebration. Regular holiday."
  },
  {
    id: "HOL-014",
    name: "Rizal Day",
    date: "2026-12-30",
    type: "Regular",
    rate: 200,
    description: "Death anniversary commemoration of Dr. Jose Rizal."
  }
];

export function useApiRequest() {
  return {
    // 1. Get holidays with filtering
    getHolidays: async (filters = {}) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      let filtered = [...mockHolidays];

      if (filters.year) {
        filtered = filtered.filter(item => item.date.startsWith(String(filters.year)));
      }

      if (filters.search) {
        const query = filters.search.toLowerCase();
        filtered = filtered.filter(item => 
          item.name.toLowerCase().includes(query) ||
          (item.description && item.description.toLowerCase().includes(query))
        );
      }

      if (filters.type && filters.type !== "All") {
        filtered = filtered.filter(item => item.type === filters.type);
      }

      // Sort chronological by date
      filtered.sort((a, b) => new Date(a.date) - new Date(b.date));

      return {
        success: true,
        data: filtered,
        total: filtered.length
      };
    },

    // 2. Add new holiday
    createHoliday: async (data) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const newId = `HOL-${Math.floor(100 + Math.random() * 900)}`;
      const newHoliday = {
        id: newId,
        name: data.name,
        date: data.date,
        type: data.type,
        rate: parseFloat(data.rate || 100),
        description: data.description || ""
      };

      mockHolidays.push(newHoliday);
      return {
        success: true,
        data: newHoliday
      };
    },

    // 3. Update existing holiday
    updateHoliday: async (id, data) => {
      await new Promise(resolve => setTimeout(resolve, 400));
      const holiday = mockHolidays.find(h => h.id === id);
      if (holiday) {
        holiday.name = data.name;
        holiday.date = data.date;
        holiday.type = data.type;
        holiday.rate = parseFloat(data.rate || 100);
        holiday.description = data.description || "";
        return { success: true, data: holiday };
      }
      return { success: false, message: "Holiday not found." };
    },

    // 4. Delete holiday
    deleteHoliday: async (id) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      const index = mockHolidays.findIndex(h => h.id === id);
      if (index !== -1) {
        mockHolidays.splice(index, 1);
        return { success: true };
      }
      return { success: false, message: "Holiday not found." };
    },

    // 5. Import standard national holidays for a specific year
    importNationalHolidays: async (year) => {
      await new Promise(resolve => setTimeout(resolve, 1500)); // Longer loading effect
      
      const defaults = [
        { name: "New Year's Day", date: `${year}-01-01`, type: "Regular", rate: 200, description: "National regular holiday" },
        { name: "Chinese New Year", date: `${year}-02-12`, type: "Special Non-Working", rate: 130, description: "National special holiday" },
        { name: "Good Friday", date: `${year}-04-02`, type: "Regular", rate: 200, description: "National regular holiday" },
        { name: "Labor Day", date: `${year}-05-01`, type: "Regular", rate: 200, description: "National regular holiday" },
        { name: "Independence Day", date: `${year}-06-12`, type: "Regular", rate: 200, description: "National regular holiday" },
        { name: "Ninoy Aquino Day", date: `${year}-08-21`, type: "Special Non-Working", rate: 130, description: "National special holiday" },
        { name: "All Saints' Day", date: `${year}-11-01`, type: "Special Non-Working", rate: 130, description: "National special holiday" },
        { name: "Christmas Day", date: `${year}-12-25`, type: "Regular", rate: 200, description: "National regular holiday" }
      ];

      let addedCount = 0;
      defaults.forEach(item => {
        const exists = mockHolidays.some(h => h.name === item.name && h.date === item.date);
        if (!exists) {
          const newId = `HOL-${Math.floor(100 + Math.random() * 900)}`;
          mockHolidays.push({ id: newId, ...item });
          addedCount++;
        }
      });

      return {
        success: true,
        added: addedCount,
        message: `Successfully imported ${addedCount} standard holidays for year ${year}.`
      };
    },

    // 6. Get stats computed on selected year
    getStatistics: async (year) => {
      await new Promise(resolve => setTimeout(resolve, 200));
      const yearStr = String(year);
      const yearHolidays = mockHolidays.filter(h => h.date.startsWith(yearStr));

      const total = yearHolidays.length;
      const regular = yearHolidays.filter(h => h.type === "Regular").length;
      const special = yearHolidays.filter(h => h.type === "Special Non-Working" || h.type === "Special Working").length;

      // Compute remaining holidays relative to current time (July 1, 2026)
      const targetDate = new Date("2026-07-01");
      const remaining = yearHolidays.filter(h => new Date(h.date) >= targetDate).length;

      return {
        success: true,
        data: { total, regular, special, remaining }
      };
    }
  };
}
