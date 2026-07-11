import type { TimeRecorderItem, TimeRecorderFilters, ApiResponse } from '../types/types.time_recorder';
import { mockEmployees } from "../../mockTimekeepingDb";

// Helper to initialize today's logs in localStorage if they don't exist
const LOCAL_STORAGE_LOGS_KEY = "tk_today_attendance_logs";
const LOCAL_STORAGE_FEED_KEY = "tk_live_punches_feed";

function getTodayDateString() {
  // Return current date in YYYY-MM-DD format based on local time
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth() + 1).padStart(2, "0");
  const day = String(now.getDate()).padStart(2, "0");
  return `${year}-${month}-${day}`;
}

function initializeMockData() {
  const today = getTodayDateString();
  
  // 1. Initialize Attendance Board Logs
  if (!localStorage.getItem(LOCAL_STORAGE_LOGS_KEY)) {
    const defaultLogs = [
      { empid: "EMP-001", fullname: "John Doe", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "08:45 AM", clock_out: "06:02 PM", status: "Present", device: "Biometrics", ip: "192.168.1.100", date: today },
      { empid: "EMP-002", fullname: "Jane Smith", unit: "HR", shift: "08:30 AM - 05:30 PM", clock_in: "08:30 AM", clock_out: "05:30 PM", status: "Present", device: "Web App", ip: "192.168.10.15", date: today },
      { empid: "EMP-003", fullname: "Michael Johnson", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "09:45 AM", clock_out: "--:--", status: "Late", device: "Biometrics", ip: "192.168.1.102", date: today },
      { empid: "EMP-004", fullname: "Emily Davis", unit: "Product", shift: "09:00 AM - 06:00 PM", clock_in: "08:55 AM", clock_out: "06:05 PM", status: "Present", device: "Web App", ip: "192.168.12.80", date: today },
      { empid: "EMP-005", fullname: "David Brown", unit: "Engineering", shift: "09:00 AM - 06:00 PM", clock_in: "08:40 AM", clock_out: "--:--", status: "Present", device: "Biometrics", ip: "192.168.1.104", date: today },
      { empid: "EMP-006", fullname: "Sarah Wilson", unit: "Finance", shift: "09:00 AM - 06:00 PM", clock_in: "08:50 AM", clock_out: "06:00 PM", status: "Present", device: "Biometrics", ip: "192.168.20.44", date: today },
      { empid: "EMP-007", fullname: "James Taylor", unit: "Operations", shift: "08:30 AM - 05:30 PM", clock_in: "--:--", clock_out: "--:--", status: "Leave", device: "None", ip: "N/A", date: today },
      { empid: "EMP-008", fullname: "Linda Thomas", unit: "HR", shift: "08:30 AM - 05:30 PM", clock_in: "08:25 AM", clock_out: "05:30 PM", status: "Present", device: "Biometrics", ip: "192.168.10.12", date: today },
      { empid: "EMP-009", fullname: "Robert Anderson", unit: "Finance", shift: "08:30 AM - 05:30 PM", clock_in: "--:--", clock_out: "--:--", status: "Absent", device: "None", ip: "N/A", date: today },
      { empid: "EMP-010", fullname: "Patricia Jackson", unit: "Marketing", shift: "08:30 AM - 05:30 PM", clock_in: "08:45 AM", clock_out: "--:--", status: "Present", device: "Web App", ip: "192.168.30.18", date: today },
      { empid: "EMP-011", fullname: "William White", unit: "Operations", shift: "09:00 AM - 06:00 PM", clock_in: "09:15 AM", clock_out: "--:--", status: "Late", device: "Biometrics", ip: "192.168.4.55", date: today }
    ];
    localStorage.setItem(LOCAL_STORAGE_LOGS_KEY, JSON.stringify(defaultLogs));
  }

  // 2. Initialize Live Punch Feed (Ticker events)
  if (!localStorage.getItem(LOCAL_STORAGE_FEED_KEY)) {
    const defaultFeed = [
      { id: 1, empid: "EMP-002", fullname: "Jane Smith", action: "Clocked Out", time: "05:30 PM", device: "Web App", date: today },
      { id: 2, empid: "EMP-008", fullname: "Linda Thomas", action: "Clocked Out", time: "05:30 PM", device: "Biometrics", date: today },
      { id: 3, empid: "EMP-006", fullname: "Sarah Wilson", action: "Clocked Out", time: "06:00 PM", device: "Biometrics", date: today },
      { id: 4, empid: "EMP-004", fullname: "Emily Davis", action: "Clocked Out", time: "06:05 PM", device: "Web App", date: today },
      { id: 5, empid: "EMP-001", fullname: "John Doe", action: "Clocked Out", time: "06:02 PM", device: "Biometrics", date: today }
    ];
    localStorage.setItem(LOCAL_STORAGE_FEED_KEY, JSON.stringify(defaultFeed));
  }
}

// Ensure mock database is set up on load
initializeMockData();

export function useTimeRecorderApi() {
  
  // Helper to load logs array from localStorage
  const getLogs = () => {
    try {
      return JSON.parse(localStorage.getItem(LOCAL_STORAGE_LOGS_KEY) ?? "[]");
    } catch {
      return [];
    }
  };

  // Helper to save logs array to localStorage
  const saveLogs = (logs: any) => {
    localStorage.setItem(LOCAL_STORAGE_LOGS_KEY, JSON.stringify(logs));
  };

  // Helper to load feed array from localStorage
  const getFeed = () => {
    try {
      return JSON.parse(localStorage.getItem(LOCAL_STORAGE_FEED_KEY) ?? "[]");
    } catch {
      return [];
    }
  };

  // Helper to save feed array to localStorage
  const saveFeed = (feed: any) => {
    localStorage.setItem(LOCAL_STORAGE_FEED_KEY, JSON.stringify(feed));
  };

  return {
    // 1. Search employees list (from mockTimekeepingDb, filtering only active)
    searchEmployees: async (query = "") => {
      await new Promise(resolve => setTimeout(resolve, 200));
      const activeEmps = mockEmployees.filter(e => e.status === 1);
      
      if (!query.trim()) {
        return { success: true, data: activeEmps };
      }

      const q = query.toLowerCase();
      const filtered = activeEmps.filter(e => 
        e.fullname.toLowerCase().includes(q) || 
        e.empid.toLowerCase().includes(q)
      );

      return { success: true, data: filtered };
    },

    // 2. Fetch today's logs for a single employee or all
    getTodayAttendance: async (empid = null) => {
      await new Promise(resolve => setTimeout(resolve, 150));
      const allLogs = getLogs();
      const today = getTodayDateString();
      const todayLogs = allLogs.filter((log: { date: string; }) => log.date === today);

      if (empid) {
        const empLog = todayLogs.find((log: { empid: any; }) => log.empid === empid);
        return { 
          success: true, 
          data: empLog || null 
        };
      }

      return { success: true, data: todayLogs };
    },

    // 3. Fetch latest live punch feed events
    getLivePunches: async () => {
      await new Promise(resolve => setTimeout(resolve, 150));
      const feed = getFeed();
      const today = getTodayDateString();
      // Only return today's feed items, sorted by time/id descending
      return { 
        success: true, 
        data: feed.filter((f: { date: string; }) => f.date === today).sort((a: { id: number; }, b: { id: number; }) => b.id - a.id) 
      };
    },

    // 4. Clock In
    clockIn: async (empid: string, timeStr: { split: (arg0: string) => [any, any]; }) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      const today = getTodayDateString();
      const allLogs = getLogs();
      
      // Check if employee exists and is active
      const emp = mockEmployees.find(e => e.empid === empid);
      if (!emp || emp.status !== 1) {
        return { success: false, message: "Employee not found or inactive." };
      }

      // Check if employee is on leave today in our local state
      const existingLog = allLogs.find((log: { empid: any; date: string; }) => log.empid === empid && log.date === today);
      if (existingLog && existingLog.status === "Leave") {
        return { success: false, message: "Cannot Clock In. Employee is marked on Leave today." };
      }

      // Prevent duplicate clock-in
      if (existingLog && existingLog.clock_in !== "--:--") {
        return { success: false, message: "Duplicate Punch Error: You have already clocked in today." };
      }

      // Compute status based on shift start
      const unit = emp.unit || "Engineering";
      const isEarlyShift = unit === "HR" || unit === "Operations" || unit === "Finance";
      const shiftStartStr = isEarlyShift ? "08:30 AM" : "09:00 AM";
      const shiftStr = isEarlyShift ? "08:30 AM - 05:30 PM" : "09:00 AM - 06:00 PM";
      
      // Parse clock-in time to evaluate lateness
      // Standard grace period is 15 minutes.
      // e.g. Shift starts at 09:00 AM -> late threshold is 09:15 AM
      // e.g. Shift starts at 08:30 AM -> late threshold is 08:45 AM
      let isLate = false;
      try {
        const [timePart, ampm] = timeStr.split(" ");
        const [hours, minutes] = timePart.split(":").map(Number);
        
        let punchMinutes = hours === 12 ? 0 : hours * 60;
        if (ampm === "PM") punchMinutes += 12 * 60;
        punchMinutes += minutes;

        const shiftStartHour = isEarlyShift ? 8.5 : 9.0;
        const shiftStartMin = shiftStartHour * 60;
        
        // Late if punch is > 15 minutes past shift start
        if (punchMinutes > shiftStartMin + 15) {
          isLate = true;
        }
      } catch (err) {
        console.error("Failed to parse punch time for lateness checking:", err);
      }

      const status = isLate ? "Late" : "Present";
      
      let updatedLog;
      if (existingLog) {
        // Update existing record (e.g. if pre-generated as Absent/Leave by administrative default)
        existingLog.clock_in = timeStr;
        existingLog.status = status;
        existingLog.device = "Web App";
        existingLog.ip = "192.168.1.108";
        updatedLog = existingLog;
      } else {
        // Create new record
        updatedLog = {
          empid: emp.empid,
          fullname: emp.fullname,
          unit: emp.unit,
          shift: shiftStr,
          clock_in: timeStr,
          clock_out: "--:--",
          status: status,
          device: "Web App",
          ip: "192.168.1.108",
          date: today
        };
        allLogs.push(updatedLog);
      }

      saveLogs(allLogs);

      // Append to live feed
      const feed = getFeed();
      const nextId = feed.length > 0 ? Math.max(...feed.map((f: { id: any; }) => f.id)) + 1 : 1;
      feed.push({
        id: nextId,
        empid: emp.empid,
        fullname: emp.fullname,
        action: "Clocked In",
        time: timeStr,
        device: "Web App",
        date: today
      });
      saveFeed(feed);

      return { success: true, data: updatedLog };
    },

    // 5. Clock Out
    clockOut: async (empid: any, timeStr: any) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      const today = getTodayDateString();
      const allLogs = getLogs();

      const existingLog = allLogs.find((log: { empid: any; date: string; }) => log.empid === empid && log.date === today);
      
      // Prevent clock out if not clocked in
      if (!existingLog || existingLog.clock_in === "--:--") {
        return { success: false, message: "Punch Error: You cannot Clock Out before Clocking In." };
      }

      // Prevent duplicate clock out
      if (existingLog.clock_out !== "--:--") {
        return { success: false, message: "Duplicate Punch Error: You have already clocked out today." };
      }

      // Update log details
      existingLog.clock_out = timeStr;
      // Keep "Late" status if already late, else "Present"
      if (existingLog.status !== "Late") {
        existingLog.status = "Present";
      }

      saveLogs(allLogs);

      // Append to live feed
      const feed = getFeed();
      const nextId = feed.length > 0 ? Math.max(...feed.map((f: { id: any; }) => f.id)) + 1 : 1;
      feed.push({
        id: nextId,
        empid: empid,
        fullname: existingLog.fullname,
        action: "Clocked Out",
        time: timeStr,
        device: "Web App",
        date: today
      });
      saveFeed(feed);

      return { success: true, data: existingLog };
    }
  };
}
