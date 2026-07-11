import type { AnnouncementItem } from "../types/types.announcement";

export function useAnnouncementApi() {
  return {
    getAnnouncements: async (): Promise<{ data: AnnouncementItem[] }> => {
      // Return list of mock employee announcements
      return {
        data: [
          {
            id: "ANN-2026-0001",
            title: "Critical: Scheduled IT Maintenance & Network Downtime",
            category: "IT Alert",
            importance: "Critical",
            pinned: true,
            read: false,
            content: `<p>Please be informed that the IT department will be conducting a critical database upgrade and network server maintenance on Sunday, July 5th, from 12:00 AM to 6:00 AM.</p>
                      <p>During this window, internal systems, VPN, and HRMS platforms will be offline. We advise all employees to save their active work and log out of all systems prior to this downtime.</p>
                      <p>Thank you for your cooperation and understanding as we work to improve our system reliability and security.</p>`,
            summary: "Internal systems and HRMS platforms will be offline for database upgrade on July 5th, 12 AM - 6 AM.",
            author: {
              name: "Marcus Aurelius",
              role: "IT Infrastructure Team",
              avatar: ""
            },
            published_at: "2026-06-28",
            attachments: [
              { name: "IT_Maintenance_Schedule.pdf", size: "380 KB", url: "#" }
            ]
          },
          {
            id: "ANN-2026-0002",
            title: "New Employee HMO Benefits & Dependents Coverage",
            category: "Benefits",
            importance: "High",
            pinned: true,
            read: false,
            content: `<p>We are excited to announce our upgraded Health Maintenance Organization (HMO) coverage details for the fiscal year 2026-2027.</p>
                      <p>Key changes include:</p>
                      <ul class="list-disc pl-5 space-y-1 my-2">
                        <li>Increased Maximum Coverage Limit (MBL) per illness/confinement.</li>
                        <li>Up to 2 eligible dependents covered at 100% premium by the company.</li>
                        <li>Enhanced dental benefits and free annual physical exam (APE).</li>
                        <li>Mental health consultations and outpatient psychologist services included.</li>
                      </ul>
                      <p>Please download the enrollment form below and submit the filled-up document to HR on or before July 15th, 2026.</p>`,
            summary: "Upgraded HMO coverage for 2026-2027 including dependent coverage, higher limits, and dental benefits. Deadline July 15.",
            author: {
              name: "Sarah Jenkins",
              role: "Benefits & Wellness Committee",
              avatar: ""
            },
            published_at: "2026-06-27",
            attachments: [
              { name: "HMO_Enrollment_Form_2026.pdf", size: "1.2 MB", url: "#" },
              { name: "HMO_Benefits_Summary_2026.pdf", size: "2.4 MB", url: "#" }
            ]
          },
          {
            id: "ANN-2026-0003",
            title: "Update on Hybrid Work Policy (Q3 2026)",
            category: "Company Policy",
            importance: "High",
            pinned: false,
            read: true,
            content: `<p>Following executive leadership discussions, the official hybrid work guidelines for Q3 have been finalized.</p>
                      <p>Employees are requested to report to the office a minimum of 3 days a week. Core collaborative days will be Tuesday and Thursday, where all teams are highly encouraged to work on-site to facilitate cross-functional brainstorms and syncs.</p>
                      <p>Exceptions to this schedule due to special circumstances must be approved in writing by your department heads. Full details are attached in the handbook addendum below.</p>`,
            summary: "Final Q3 hybrid work guidelines: Minimum 3 days in office, core days are Tuesday and Thursday.",
            author: {
              name: "Victoria Reynolds",
              role: "Policy & Employee Relations",
              avatar: ""
            },
            published_at: "2026-06-25",
            attachments: [
              { name: "Hybrid_Work_Policy_Addendum_Q3.pdf", size: "950 KB", url: "#" }
            ]
          },
          {
            id: "ANN-2026-0004",
            title: "Annual Team Building Event - Save the Date!",
            category: "Events",
            importance: "Normal",
            pinned: false,
            read: false,
            content: `<p>Get ready for a fun-filled weekend! Our Annual Team Building event is scheduled on August 8-9 at the Suncrest Cove Resort.</p>
                      <p>There will be outdoor group activities, beach games, buffet lunch, and our signature annual raffle prizes. Transport will be provided from the head office lobby starting at 6:30 AM on Saturday.</p>
                      <p>Registration closes on July 20. Fill out the RSVP form attached to choose your meal preference and shuttle service slot.</p>`,
            summary: "Our annual team-building trip is set for August 8-9 at Suncrest Cove Resort. RSVP deadline is July 20.",
            author: {
              name: "Jonathan Cruz",
              role: "Employee Engagement Coordinator",
              avatar: ""
            },
            published_at: "2026-06-22",
            attachments: [
              { name: "RSVP_Team_Building_2026.xlsx", size: "150 KB", url: "#" }
            ]
          },
          {
            id: "ANN-2026-0005",
            title: "Q2 Financial Performance Review Townhall",
            category: "General",
            importance: "Normal",
            pinned: false,
            read: true,
            content: `<p>Join us for our virtual Q2 Townhall where the executive leadership team will present corporate performance results, key milestones, and strategic growth projects for the second half of the year.</p>
                      <p>The meeting link and dial-in details are sent via calendar invitation. An online Q&A session will open during the second half of the presentation, allowing you to ask questions anonymously or live.</p>`,
            summary: "Virtual corporate townhall covering Q2 results and H2 projects on July 2nd, 3:00 PM.",
            author: {
              name: "Dominic Reyes",
              role: "Corporate Communications",
              avatar: ""
            },
            published_at: "2026-06-20",
            attachments: []
          },
          {
            id: "ANN-2026-0006",
            title: "New Parking Space Allocation guidelines",
            category: "Company Policy",
            importance: "Normal",
            pinned: false,
            read: true,
            content: `<p>Due to the upcoming resurfacing work on the East parking lot, parking allocations will be adjusted starting next week.</p>
                      <p>Reserved parking spaces will be temporarily reassigned to the main parking basement. A shuttle will also operate between the secondary lot and building entrance during peak hours.</p>`,
            summary: "Parking slot assignment changes due to resurfacing work on East parking lot.",
            author: {
              name: "Victor Cole",
              role: "Facilities Management",
              avatar: ""
            },
            published_at: "2026-06-18",
            attachments: [
              { name: "Parking_Reassignment_Map.pdf", size: "1.1 MB", url: "#" }
            ]
          }
        ]
      };
    },

    markAsRead: async (id: any) => {
      await new Promise(resolve => setTimeout(resolve, 300));
      return { success: true, id };
    },

    markAllAsRead: async () => {
      await new Promise(resolve => setTimeout(resolve, 500));
      return { success: true };
    }
  };
}
