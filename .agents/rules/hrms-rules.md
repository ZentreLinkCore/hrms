# HRMS Domain Rules

This document outlines the strict business rules, government compliance requirements, and calculation standards for the Human Resource Management System (HRMS).

---

## 1. Timekeeping & Attendance Calculations

- **Late & Grace Period**:
  - The standard grace period is 15 minutes from the shift start. Logs after this window are computed as late from the actual shift start (no offset allowed unless flexi-time is active).
  - Late time is calculated in minutes and directly impacts the daily wage rate.
- **Overtime (OT)**:
  - OT must be pre-approved by the manager/supervisor before processing.
  - **Regular Day OT**: $125\%$ of the hourly rate.
  - **Rest Day / Special Holiday OT**: $130\%$ of the hourly rate.
  - **Regular Holiday OT**: $200\%$ of the hourly rate.
- **Night Differential (ND)**:
  - Active between **10:00 PM and 6:00 AM**.
  - Standard rate is $110\%$ of the hourly rate (regular, overtime, or holiday rate depending on shift type).

---

## 2. Leave Management & Approvals

- **Leave Credits Accrual**:
  - Accruals are computed monthly (e.g. 1.25 credits/month for a standard 15-day annual leave plan) or loaded annually.
  - Leaves cannot be applied if the employee has insufficient credits, unless unpaid leave is explicitly selected.
- **Approval Workflow**:
  - A leave request must go through a minimum 2-step verification:
    1. Direct Supervisor / Manager approval.
    2. HR / Timekeeping administrator verification.
  - Cancelled or rejected leaves must immediately release/restore the locked leave credits.

---

## 3. Payroll Calculation Standards (Philippine Compliance)

- **Daily Rate Formula (Monthly to Daily Conversion)**:
  - Standard monthly rate to daily wage formula must use the standard annual factor rate (e.g., 261 days for a 5-day work week, or 313 days for a 6-day work week):
    $$\text{Daily Wage} = \frac{\text{Monthly Basic Salary} \times 12}{\text{Factor Rate}}$$
- **Government Deductions**:
  - **SSS (Social Security System)**: Deducted monthly matching the latest BIR/SSS contribution tables. Split between Employee (EE) and Employer (ER).
  - **PhilHealth**: Deducted matching percentage brackets (e.g., 5% of monthly salary split equally between EE and ER).
  - **Pag-IBIG**: Standard contribution capped at ₱100/₱200 for EE and ER.
- **Withholding Tax**:
  - Calculated using the daily/semi-monthly/monthly BIR graduated tax table on taxable income (Gross Pay minus SSS, PhilHealth, Pag-IBIG contributions).
- **13th Month Pay**:
  - Calculated as $1/12$ of the total basic salary earned by the employee within the calendar year.

---

## 4. Portal Separations & Access Controls

The HRMS operates with 6 distinct access portals. No system query or UI layout may cross these boundaries without validation checks:

1. **Employee Portal**: Access to self-service logs, profile details, payslips, leave applications, and loan status.
2. **Manager Portal**: Access to direct reports' timesheets, schedule modifications, and leave approvals.
3. **HR Portal**: Access to company profile, employee masterlist, employment records, and incident reports.
4. **Timekeeping Portal**: Access to time recorder devices, holiday configurations, shift scheduling, and resolution center.
5. **Payroll Portal**: Access to payroll calculations, account classifications, government routine reporting, and final pay.
6. **Admin Portal**: Access to system logs, portal configurations, and preferences.
