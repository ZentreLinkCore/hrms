import express from 'express';
import axios from 'axios';
import fs from 'fs';
import path from 'path';
import dotenv from 'dotenv';

dotenv.config();

const app = express();
app.use(express.json());

const PORT = process.env.PORT || 3000;
const LARAVEL_INTERNAL_URL = process.env.LARAVEL_INTERNAL_URL || 'http://my-laravel-app/api';
const MCP_INTERNAL_TOKEN = process.env.MCP_INTERNAL_TOKEN || 'mcp_secure_access_secret_token_2026';

// Path definitions for markdown resources
const POLICIES_PATH = path.resolve('../resources/markdown/policies');

/**
 * Register all tools conforming to the MCP/Gemini specification schema.
 */
const TOOLS = [
  // Employee Profile Tools
  {
    name: 'employee.profile',
    description: 'Fetch the employment details, department, position, status, and account parameters for a given employee (or the current user if empid is omitted).',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The unique Employee ID (e.g. EMP001).' }
      }
    }
  },
  {
    name: 'employee.search',
    description: 'Search for active employee profiles by name, department, or business unit.',
    parameters: {
      type: 'OBJECT',
      properties: {
        query: { type: 'STRING', description: 'The search term representing first name, last name, or department.' }
      },
      required: ['query']
    }
  },

  // Leave Management Tools
  {
    name: 'leave.balance',
    description: 'Check sick, vacation, and emergency leave credit balances for an employee.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The unique Employee ID.' }
      }
    }
  },
  {
    name: 'leave.apply',
    description: 'Apply for vacation, sick, or emergency leave credits. Requires user confirmation before execution.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The unique Employee ID.' },
        type: { type: 'STRING', description: 'The leave classification: Sick Leave, Vacation Leave, or Emergency Leave.' },
        start_date: { type: 'STRING', description: 'Start date in YYYY-MM-DD format.' },
        end_date: { type: 'STRING', description: 'End date in YYYY-MM-DD format.' },
        reason: { type: 'STRING', description: 'The justification or explanation.' }
      },
      required: ['type', 'start_date', 'end_date', 'reason']
    }
  },
  {
    name: 'leave.approve',
    description: 'Approve or Reject an employee leave request. Restricted to Manager and HR roles.',
    parameters: {
      type: 'OBJECT',
      properties: {
        application_id: { type: 'INTEGER', description: 'Unique leave application transaction ID.' },
        action: { type: 'STRING', description: 'Action to perform: approve or reject.' }
      },
      required: ['application_id', 'action']
    }
  },
  {
    name: 'leave.cancel',
    description: 'Cancel a pending leave application.',
    parameters: {
      type: 'OBJECT',
      properties: {
        application_id: { type: 'INTEGER', description: 'Unique leave application transaction ID.' }
      },
      required: ['application_id']
    }
  },
  {
    name: 'leave.history',
    description: 'View the history of leave requests and their current statuses.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'Filter records for a specific employee ID.' }
      }
    }
  },

  // Interactive Form Rendering Triggers
  {
    name: 'leave.show_form',
    description: 'Show the interactive leave application form to the user in the chatbot UI.',
    parameters: { type: 'OBJECT' }
  },
  {
    name: 'changeshift.show_form',
    description: 'Show the interactive change shift application form to the user in the chatbot UI.',
    parameters: { type: 'OBJECT' }
  },
  {
    name: 'overtime.show_form',
    description: 'Show the interactive overtime application form to the user in the chatbot UI.',
    parameters: { type: 'OBJECT' }
  },
  {
    name: 'businesstrip.show_form',
    description: 'Show the interactive official business trip application form to the user in the chatbot UI.',
    parameters: { type: 'OBJECT' }
  },

  // Timekeeping Application Tools (Change Shift, Overtime, Business Trip)
  {
    name: 'changeshift.apply',
    description: 'Apply for a Change Shift request. Requires user confirmation before execution.',
    parameters: {
      type: 'OBJECT',
      properties: {
        date: { type: 'STRING', description: 'Date of shift change in YYYY-MM-DD format.' },
        old_shift_id: { type: 'INTEGER', description: 'Original Shift ID.' },
        new_shift_id: { type: 'INTEGER', description: 'Target Shift ID.' },
        reason: { type: 'STRING', description: 'Reason for request.' }
      },
      required: ['date', 'old_shift_id', 'new_shift_id', 'reason']
    }
  },
  {
    name: 'changeshift.cancel',
    description: 'Cancel a pending Change Shift request.',
    parameters: {
      type: 'OBJECT',
      properties: {
        application_id: { type: 'INTEGER', description: 'Change Shift request transaction ID.' }
      },
      required: ['application_id']
    }
  },
  {
    name: 'overtime.apply',
    description: 'Apply for Overtime credits. Requires user confirmation before execution.',
    parameters: {
      type: 'OBJECT',
      properties: {
        date: { type: 'STRING', description: 'Target date in YYYY-MM-DD format.' },
        start_time: { type: 'STRING', description: 'Start time (HH:MM in 24hr format).' },
        end_time: { type: 'STRING', description: 'End time (HH:MM in 24hr format).' },
        reason: { type: 'STRING', description: 'Reason for overtime.' }
      },
      required: ['date', 'start_time', 'end_time', 'reason']
    }
  },
  {
    name: 'overtime.cancel',
    description: 'Cancel a pending Overtime request.',
    parameters: {
      type: 'OBJECT',
      properties: {
        application_id: { type: 'INTEGER', description: 'Overtime request transaction ID.' }
      },
      required: ['application_id']
    }
  },
  {
    name: 'businesstrip.apply',
    description: 'Apply for an Official Business Trip. Requires user confirmation before execution.',
    parameters: {
      type: 'OBJECT',
      properties: {
        date: { type: 'STRING', description: 'Date of business trip in YYYY-MM-DD format.' },
        start_time: { type: 'STRING', description: 'Start time (HH:MM in 24hr format).' },
        end_time: { type: 'STRING', description: 'End time (HH:MM in 24hr format).' },
        type: { type: 'STRING', description: 'Type of trip (e.g. Client Visit, Training).' },
        reason: { type: 'STRING', description: 'Reason for the business trip.' }
      },
      required: ['date', 'start_time', 'end_time', 'type', 'reason']
    }
  },
  {
    name: 'businesstrip.cancel',
    description: 'Cancel a pending Official Business Trip request.',
    parameters: {
      type: 'OBJECT',
      properties: {
        application_id: { type: 'INTEGER', description: 'Business Trip transaction ID.' }
      },
      required: ['application_id']
    }
  },

  // Attendance Tools
  {
    name: 'attendance.logs',
    description: 'Retrieve biometrics attendance logs (time-in, time-out, late status) for a date range.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The target employee ID.' },
        start_date: { type: 'STRING', description: 'Start date (YYYY-MM-DD).' },
        end_date: { type: 'STRING', description: 'End date (YYYY-MM-DD).' }
      }
    }
  },
  {
    name: 'attendance.summary',
    description: 'Provide an attendance metrics summary (rate, total hours worked, absences, late minutes).',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The target employee ID.' },
        month: { type: 'STRING', description: 'Format YYYY-MM (e.g. 2026-06).' }
      }
    }
  },
  {
    name: 'attendance.missing_logs',
    description: 'Find missing time-in or time-out logs in a timesheet. Used to identify adjustments needed.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The target employee ID.' }
      }
    }
  },
  {
    name: 'attendance.adjustments',
    description: 'File an attendance timesheet correction request for missing biometrics logs.',
    parameters: {
      type: 'OBJECT',
      properties: {
        date: { type: 'STRING', description: 'Adjustment log target date (YYYY-MM-DD).' },
        type: { type: 'STRING', description: 'Missing Log Type: Time In, Time Out, or Both.' },
        time: { type: 'STRING', description: 'The corrected clock time (HH:MM in 24hr format).' },
        reason: { type: 'STRING', description: 'Reason for the adjustment request.' }
      },
      required: ['date', 'type', 'time', 'reason']
    }
  },

  // Duty Roster Tools
  {
    name: 'roster.view',
    description: 'View active shift schedule and duty roster assignments.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'Filter roster for employee.' },
        week: { type: 'STRING', description: 'Filter week segment (e.g. W26).' }
      }
    }
  },
  {
    name: 'roster.assign',
    description: 'Assign a shift or update roster schedules. Restricted to Timekeepers and Admins.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'The target employee ID.' },
        date: { type: 'STRING', description: 'Target date (YYYY-MM-DD).' },
        shift_id: { type: 'INTEGER', description: 'The target Shift code ID.' }
      },
      required: ['empid', 'date', 'shift_id']
    }
  },

  // Payroll Tools
  {
    name: 'payroll.summary',
    description: 'Fetch payroll computation analytics and summary indicators. Restricted to Payroll Auditors and Admins.',
    parameters: {
      type: 'OBJECT',
      properties: {
        pay_period_id: { type: 'INTEGER', description: 'Target pay cycle period ID.' }
      },
      required: ['pay_period_id']
    }
  },
  {
    name: 'payroll.payslip',
    description: 'Verify take-home salary, allowances, and tax deductions from an encrypted payslip.',
    parameters: {
      type: 'OBJECT',
      properties: {
        empid: { type: 'STRING', description: 'Employee ID.' },
        pay_period_id: { type: 'INTEGER', description: 'Specific pay cycle ID.' }
      }
    }
  },
  {
    name: 'payroll.run_status',
    description: 'Check active computation runs, percentage done, and pending validation flags.',
    parameters: {
      type: 'OBJECT'
    }
  },

  // Incident Reporting Tools
  {
    name: 'incident.create',
    description: 'Report a new incident, biometric discrepancy, or policy deviation.',
    parameters: {
      type: 'OBJECT',
      properties: {
        title: { type: 'STRING', description: 'Brief summary of the incident.' },
        description: { type: 'STRING', description: 'Detailed description of the event.' },
        severity: { type: 'STRING', description: 'Severity level: Low, Medium, High.' }
      },
      required: ['title', 'description']
    }
  },
  {
    name: 'incident.list',
    description: 'Search or filter reported incidents. Restricted to Manager and HR roles.',
    parameters: {
      type: 'OBJECT',
      properties: {
        severity: { type: 'STRING', description: 'Filter by severity: Low, Medium, High.' },
        status: { type: 'STRING', description: 'Filter by status: Unassigned, In Progress, Resolved.' }
      }
    }
  },
  {
    name: 'incident.details',
    description: 'Retrieve detailed information for a specific incident report. Restricted to Manager and HR roles.',
    parameters: {
      type: 'OBJECT',
      properties: {
        incident_id: { type: 'INTEGER', description: 'The unique Incident Report ID.' }
      },
      required: ['incident_id']
    }
  },

  // Admin Tools
  {
    name: 'audit.logs',
    description: 'Review recent system admin audit trails and AI-triggered operations logs.',
    parameters: {
      type: 'OBJECT'
    }
  }
];

/**
 * Endpoint to list all registered tools.
 */
app.get('/mcp/tools', (req, res) => {
  return res.json({ tools: TOOLS });
});

/**
 * Endpoint to execute a tool. Resolves permissions and logic inside Laravel.
 */
app.post('/mcp/tools/execute', async (req, res) => {
  const { tool, arguments: args, user_id } = req.body;

  if (!tool || !user_id) {
    return res.status(400).json({ error: 'Missing tool name or user context.' });
  }

  try {
    // Call Laravel's internal execution bridge endpoint securely
    const response = await axios.post(
      `${LARAVEL_INTERNAL_URL}/mcp/execute`,
      {
        tool,
        arguments: args,
        user_id
      },
      {
        headers: {
          'X-MCP-Token': MCP_INTERNAL_TOKEN,
          'Content-Type': 'application/json'
        }
      }
    );

    return res.json(response.data);
  } catch (error) {
    const status = error.response?.status || 500;
    const data = error.response?.data || { error: 'Connection failed: ' + error.message };
    return res.status(status).json(data);
  }
});

/**
 * Expose markdown policy resource contents.
 */
app.get('/mcp/resources', (req, res) => {
  const { policy } = req.query;

  if (!policy) {
    return res.json({
      resources: [
        { id: 'handbook', label: 'Employee Handbook Guidelines' },
        { id: 'leaves', label: 'Leave Accrual Policies' }
      ]
    });
  }

  const filePath = path.join(POLICIES_PATH, `${policy}.md`);
  if (!fs.existsSync(filePath)) {
    return res.status(404).json({ error: `Policy document '${policy}' not found.` });
  }

  try {
    const content = fs.readFileSync(filePath, 'utf8');
    return res.json({ policy: policy, content: content });
  } catch (e) {
    return res.status(500).json({ error: 'Failed to read policy resource: ' + e.message });
  }
});

app.listen(PORT, () => {
  console.log(`ZentreLink HRMS MCP Server running on port ${PORT}`);
});
