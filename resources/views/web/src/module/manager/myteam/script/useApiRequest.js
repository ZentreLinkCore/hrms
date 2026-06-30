import http from '@/app/axios/axiosInstance';

export function useApiRequest() {
  return {
    getAttendanceToday: async (params = {}) => {
      const response = await http.get("api/manager/myteam/attendance", { params });
      return response.data;
    },

    getEmployeesList: async () => {
      const response = await http.get("api/manager/myteam/employees");
      return response.data;
    },

    getTimesheetDetails: async (params = {}) => {
      const response = await http.get("api/manager/myteam/timesheet", { params });
      return response.data;
    },

    getRecentFilings: async () => {
      const response = await http.get("api/manager/myteam/recent-filings");
      return response.data;
    },

    generateSchedule: async (params = {}) => {
      const { type, date } = params;
      const start = new Date(date?.startDate || "2026-06-01");
      const end = new Date(date?.endDate || date?.startDate || "2026-06-01");

      if (type === 'ot') {
        return {
          type: 'ot',
          generated_events: {
            title: "08:00 AM - 05:00 PM",
            stime: "17:00",
            etime: "19:00",
            planhrs: "2h",
            remarks: ""
          }
        };
      }

      const generated = [];
      const current = new Date(start);
      while (current <= end) {
        const formattedDate = current.toISOString().split('T')[0];
        
        if (type === 'cs') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            newshift: ""
          });
        } else if (type === 'aa') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            timein: "",
            timeout: "",
            break: 60
          });
        } else if (type === 'obt') {
          generated.push({
            start: formattedDate,
            title: "08:00 AM - 05:00 PM",
            reghrs: 8,
            period: 1,
            stime: "08:00",
            ftime: "17:00",
            breakin: "12:00",
            breakout: "13:00",
            origstime: "08:00",
            origftime: "17:00",
            origreghrs: 8
          });
        }

        current.setDate(current.getDate() + 1);
      }

      return {
        type,
        generated_events: generated,
        shifts: [
          { id: 1, text: "08:00 AM - 05:00 PM" }
        ]
      };
    },

    getLeavesCredit: async (params = {}) => {
      const response = await http.get("api/manager/myteam/leaves-credit", { params });
      return response.data;
    },

    submitFilingOnBehalf: async (payload = {}) => {
      const response = await http.post("api/manager/myteam/file-behalf", payload);
      return response.data;
    }
  };
}
