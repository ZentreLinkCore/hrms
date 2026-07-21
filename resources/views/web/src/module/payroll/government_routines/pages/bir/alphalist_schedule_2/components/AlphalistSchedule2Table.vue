<template>
  <div class="space-y-8 w-full text-[10px] text-slate-800 dark:text-slate-200">

    <!-- ================= TABLE 1: PRESENT EMPLOYER (MWE EXEMPTIONS) ================= -->
    <div ref="t1Ref"
      class="w-full overflow-x-auto border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-slate-900 shadow-sm p-4 select-none [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-track]:bg-slate-100 dark:[&::-webkit-scrollbar-track]:bg-slate-800/50 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-thumb]:bg-slate-600 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:rounded-full">
      <div
        class="mb-2 text-xs font-black uppercase text-slate-700 dark:text-slate-300 flex justify-between items-center pointer-events-none">
        <span>Schedule 2 – Alphalist of Minimum Wage Earners <span
            class="text-slate-400 font-normal italic text-[10px]">(Declared and Certified using BIR Form No.
            2316)</span></span>
        <span
          class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[9px]">P
          R E S E N T &nbsp; E M P L O Y E R</span>
      </div>

      <table class="w-full border-collapse min-w-[2500px] border border-slate-300 dark:border-slate-700 text-center">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700">
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-10">Seq. No.</th>
            <th colspan="3" class="border border-slate-300 dark:border-slate-700 p-1 font-black">NAME OF EMPLOYEES</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-24">Current Employ-
              ment Status★</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-24">Region No. Where
              Assigned</th>
            <th colspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black">PERIOD OF EMPLOYMENT
            </th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-24">Reason of
              Separation, if applicable★★</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-28">Gross Compensation
              Income</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-16">Basic/ SMW per Day
            </th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-18">Basic/ SMW per
              Month</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-20">Basic/ SMW per
              Year</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-14">Factor Used (No.
              of Days/Year)</th>
            <th colspan="9"
              class="border border-slate-300 dark:border-slate-700 p-1 font-black bg-cyan-50/10 dark:bg-cyan-950/10">NON
              - TAXABLE</th>
            <th colspan="3"
              class="border border-slate-300 dark:border-slate-700 p-1 font-black bg-emerald-50/10 dark:bg-emerald-950/10">
              TAXABLE</th>
          </tr>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700 text-[9px]">
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-36">Last Name</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-36">First Name</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-36">Middle Name</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-20">From (MM/DD)</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-20">To (MM/DD)</th>

            <!-- Non-Taxable breakdowns -->
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">Basic/SMW
              (actual)</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Holiday Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Overtime Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Night Shift
              Differential</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Hazard Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">13th Month &
              Other Benefits</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">De Minimis
              Benefits</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">SSS/PHIC/HDMF
              Contributions</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">Salaries &
              Other Forms</th>
            <th
              class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-24 bg-cyan-50/10 dark:bg-cyan-950/5">
              Total Non-Taxable</th>

            <!-- Taxable breakdowns -->
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-emerald-50/5">13th Month
              Pay (Excess)</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-emerald-50/5">Salaries &
              Other Forms</th>
            <th
              class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-24 bg-emerald-50/10 dark:bg-emerald-950/5">
              Total Taxable</th>
          </tr>

          <!-- Column Indices -->
          <tr
            class="bg-slate-50 dark:bg-slate-900 border-b border-slate-300 dark:border-slate-700 font-mono text-[9px] text-slate-400">
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">1</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">2a</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">2b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">2c</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">3</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">4</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">5a</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">5b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">6</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">7a=(7o+7r)</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7c</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7d</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7e</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7f</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7g</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7h</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7i</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7j</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7k</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7l</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7m</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7n</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">7o=(sum 7f..7n)
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7p</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">7q</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">7r=(7p+7q)</td>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
          <tr v-if="employees.length === 0">
            <td colspan="27"
              class="p-6 text-center text-slate-400 font-bold uppercase tracking-wider bg-slate-50/20 dark:bg-slate-900/10">
              No minimum wage earner records found for this year
            </td>
          </tr>
          <tr v-else v-for="(emp, index) in employees" :key="emp.id"
            class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10">
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 font-mono text-[9px]">{{ index + 1 }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-left font-semibold">{{
              splitName(emp.fullname).last }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-left">{{ splitName(emp.fullname).first
              }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-left">{{ splitName(emp.fullname).middle
              || '—' }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-center font-bold text-slate-650 dark:text-slate-400">
              R</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-500">Region VII</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center font-mono">{{
              formatMMDD(emp.sdate) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center font-mono">{{
              formatMMDD(emp.edate) || '12/31' }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-400">{{ emp.edate ?
              'Resigned' : '—' }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold">{{
              formatCurrency(emp.gross_amount) }}</td>

            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.smw_day) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.smw_month) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.smw_year) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center font-mono text-slate-500">{{
              emp.factor }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold bg-cyan-50/5 dark:bg-cyan-950/5 text-slate-750 dark:text-slate-300">
              {{ formatCurrency(emp.basic_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(emp.holiday_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(emp.ot_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(emp.night_diff_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(emp.hazard_pay_exempt) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.max90k) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.deminimis) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.gov_contri) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.nontaxsof) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold bg-cyan-50/10 dark:bg-cyan-950/5 text-teal-750 dark:text-teal-400">
              {{ formatCurrency(emp.nontaxincome) }}</td>

            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(emp.excess90k) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(emp.taxsof) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-black bg-emerald-50/5 dark:bg-emerald-950/5 text-emerald-700 dark:text-emerald-400">
              {{ formatCurrency(emp.totaltaxcompincome) }}</td>
          </tr>

          <!-- Totals Indicators Row -->
          <tr class="bg-slate-50 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-700 font-bold">
            <td colspan="9" class="border border-slate-300 dark:border-slate-700 p-1 text-left uppercase">TOTALS</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td colspan="4" class="bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700"></td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-cyan-50/5 dark:bg-cyan-950/5">
              P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-cyan-50/10 dark:bg-cyan-950/5 font-bold">
              P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-emerald-50/5 dark:bg-emerald-950/5">
              P</td>
          </tr>

          <!-- Actual Totals Row -->
          <tr class="bg-slate-100 dark:bg-slate-800 font-black">
            <td colspan="9" class="border border-slate-300 dark:border-slate-700 p-1.5 text-left">Present MWE Totals
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono">{{
              formatCurrency(totals.gross_amount) }}</td>
            <td colspan="4" class="bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700"></td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-cyan-50/5 dark:bg-cyan-950/5 text-slate-700 dark:text-slate-300">
              {{ formatCurrency(totals.basic_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(totals.holiday_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(totals.ot_pay_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(totals.night_diff_exempt) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-550 dark:text-slate-400">
              {{ formatCurrency(totals.hazard_pay_exempt) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.max90k) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.deminimis) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.gov_contri) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.nontaxsof) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-teal-50/10 dark:bg-teal-950/5 text-teal-750 dark:text-teal-400">
              {{ formatCurrency(totals.nontaxincome) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(totals.excess90k) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(totals.taxsof) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-emerald-50/5 dark:bg-emerald-950/5 text-emerald-700 dark:text-emerald-400">
              {{ formatCurrency(totals.totaltaxcompincome) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ================= TABLE 2: PREVIOUS EMPLOYER ================= -->
    <div ref="t2Ref"
      class="w-full overflow-x-auto border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-slate-900 shadow-sm p-4 select-none [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-track]:bg-slate-100 dark:[&::-webkit-scrollbar-track]:bg-slate-800/50 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-thumb]:bg-slate-600 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:rounded-full">
      <div
        class="mb-2 text-xs font-black uppercase text-slate-700 dark:text-slate-300 flex justify-between items-center pointer-events-none">
        <span>Schedule 2 (continuation)</span>
        <span
          class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[9px]">P
          R E V I O U S &nbsp; E M P L O Y E R</span>
      </div>

      <table class="w-full border-collapse min-w-[2000px] border border-slate-300 dark:border-slate-700 text-center">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700">
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-36">TIN (previous
              employer)</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-24">Employment Status*
            </th>
            <th colspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black">Period of Employment
            </th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-24">Reason of
              Separation, if applicable★★</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-28">Gross Compensation
              Income</th>
            <th colspan="9"
              class="border border-slate-300 dark:border-slate-700 p-1 font-black bg-cyan-50/10 dark:bg-cyan-950/10">NON
              - TAXABLE</th>
            <th colspan="3"
              class="border border-slate-300 dark:border-slate-700 p-1 font-black bg-emerald-50/10 dark:bg-emerald-950/10">
              TAXABLE</th>
          </tr>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700 text-[9px]">
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-20">From (MM/DD)</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-20">To (MM/DD)</th>

            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">Basic Salary
              (Exempt)</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Holiday Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Overtime Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Night Shift
              Differential</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">Hazard Pay
            </th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">13th Month &
              Benefits</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-20 bg-cyan-50/5">De Minimis
              Benefits</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">SSS/PHIC/HDMF
              Contributions</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-cyan-50/5">Salaries &
              Other Forms</th>
            <th
              class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-24 bg-cyan-50/10 dark:bg-cyan-950/5">
              Total Non-Taxable</th>

            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-emerald-50/5">13th Month
              & Benefits</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-24 bg-emerald-50/5">Salaries &
              Other Forms</th>
            <th
              class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-24 bg-emerald-50/10 dark:bg-emerald-950/5">
              Total Taxable</th>
          </tr>

          <tr
            class="bg-slate-50 dark:bg-slate-900 border-b border-slate-300 dark:border-slate-700 font-mono text-[9px] text-slate-400">
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">8</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">9</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">10a</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">10b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">11</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">12a=(12k+12n)</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12c</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12d</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12e</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12f</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12g</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12h</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12i</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12j</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">12k=(sum 12b..12j)
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12l</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">12m</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">12n=(12l+12m)</td>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
          <tr v-if="employees.length === 0">
            <td colspan="19"
              class="p-6 text-center text-slate-400 font-bold uppercase tracking-wider bg-slate-50/20 dark:bg-slate-900/10">
              No previous employer MWE records found for this year
            </td>
          </tr>
          <tr v-else v-for="emp in employees" :key="emp.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10">
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 font-mono text-[9px]">{{ emp.prev_tin || '—'
              }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-400">—</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-400">—</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-400">—</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-center text-slate-400">—</td>

            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold text-slate-700 dark:text-slate-350">
              {{ formatCurrency(emp.prev_gross_amount) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.prev_gross_amount - emp.prev_nontaxincome) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.prev_nontaxincome) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">0.00
            </td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold bg-cyan-50/5 dark:bg-cyan-950/5">
              {{ formatCurrency(emp.prev_nontaxincome) }}</td>

            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(emp.prev_taxincome) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              0.00</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-black bg-emerald-50/5 dark:bg-emerald-950/5 text-emerald-700 dark:text-emerald-400">
              {{ formatCurrency(emp.prev_taxincome) }}</td>
          </tr>

          <!-- Totals Indicators Row -->
          <tr class="bg-slate-50 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-700 font-bold">
            <td colspan="5" class="border border-slate-300 dark:border-slate-700 p-1 text-left uppercase">TOTALS</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td colspan="7" class="bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700"></td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-cyan-50/5 dark:bg-cyan-950/5">
              P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-emerald-50/5 dark:bg-emerald-950/5 font-bold">
              P</td>
          </tr>

          <!-- Actual Totals Row -->
          <tr class="bg-slate-100 dark:bg-slate-800 font-black">
            <td colspan="5" class="border border-slate-300 dark:border-slate-700 p-1.5 text-left">Previous MWE Totals
            </td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-700 dark:text-slate-300">
              {{ formatCurrency(totals.prev_gross_amount) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.prev_gross_amount - totals.prev_nontaxincome) }}</td>
            <td colspan="7" class="bg-slate-100 dark:bg-slate-800 border border-slate-300 dark:border-slate-700"></td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-cyan-50/5 dark:bg-cyan-950/5">
              {{ formatCurrency(totals.prev_nontaxincome) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              {{ formatCurrency(totals.prev_taxincome) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-650 dark:text-slate-400">
              0.00</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-emerald-50/5 dark:bg-emerald-950/5 text-emerald-700 dark:text-emerald-400">
              {{ formatCurrency(totals.prev_taxincome) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ================= TABLE 3: TAX DUE & ADJUSTMENTS ================= -->
    <div ref="t3Ref"
      class="w-full overflow-x-auto border border-slate-300 dark:border-slate-700 rounded bg-white dark:bg-slate-900 shadow-sm p-4 select-none [&::-webkit-scrollbar]:h-1.5 [&::-webkit-scrollbar-track]:bg-slate-100 dark:[&::-webkit-scrollbar-track]:bg-slate-800/50 [&::-webkit-scrollbar-thumb]:bg-slate-300 dark:[&::-webkit-scrollbar-thumb]:bg-slate-600 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:rounded-full">
      <div
        class="mb-2 text-xs font-black uppercase text-slate-700 dark:text-slate-300 flex justify-between items-center pointer-events-none">
        <span>Schedule 2 (continuation)</span>
        <span
          class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-[9px]">T
          A X &nbsp; A D J U S T M E N T S</span>
      </div>

      <table class="w-full border-collapse min-w-[1200px] border border-slate-300 dark:border-slate-700 text-center">
        <thead>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700">
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-48">Total Taxable
              Compensation Income (Present & Previous)</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-36">Tax Due<br><span
                class="text-[9px] font-normal font-sans">(January to December)</span></th>
            <th colspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black">Tax Withheld<br><span
                class="text-[9px] font-normal font-sans">(January to November)</span></th>
            <th colspan="2"
              class="border border-slate-300 dark:border-slate-700 p-1 font-black bg-rose-50/10 dark:bg-rose-950/10">
              Year-End Adjustment</th>
            <th rowspan="2" class="border border-slate-300 dark:border-slate-700 p-1 font-black w-44">Amount of Tax
              Withheld as Adjusted<br><span class="text-[9px] font-normal font-sans">(reflected in 2316)</span></th>
          </tr>
          <tr class="bg-slate-100 dark:bg-slate-800/80 border-b border-slate-300 dark:border-slate-700 text-[9px]">
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-32">Previous Employer</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-bold w-32">Present Employer</th>

            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-36 bg-rose-50/5">Amount
              Withheld & Paid in Dec</th>
            <th class="border border-slate-300 dark:border-slate-700 p-1 font-semibold w-36 bg-rose-50/5">Over Withheld
              Refunded</th>
          </tr>

          <tr
            class="bg-slate-50 dark:bg-slate-900 border-b border-slate-300 dark:border-slate-700 font-mono text-[9px] text-slate-400">
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">13 = (7r + 12n)</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">14</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">15a</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">15b</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">16a = 14 - (15a + 15b)</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5">16b = (15a + 15b) - 14</td>
            <td class="border border-slate-300 dark:border-slate-700 p-0.5 font-bold text-slate-500">17=(15b+16a) OR
              (15b-16b)</td>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
          <tr v-if="employees.length === 0">
            <td colspan="7"
              class="p-6 text-center text-slate-400 font-bold uppercase tracking-wider bg-slate-50/20 dark:bg-slate-900/10">
              No tax adjustments found for this year
            </td>
          </tr>
          <tr v-else v-for="emp in employees" :key="emp.id" class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10">
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold bg-indigo-50/5 dark:bg-indigo-950/5 text-indigo-750 dark:text-indigo-400">
              {{ formatCurrency(emp.total_taxable_combined) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold">{{
              formatCurrency(emp.tax_due) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.prev_wtax) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(emp.wtaxjannov) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-rose-600 dark:text-rose-400 bg-rose-50/5">
              {{ emp.tax_payable > 0 ? formatCurrency(emp.tax_payable) : '0.00' }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-emerald-600 dark:text-emerald-400 bg-rose-50/5">
              {{ emp.tax_refund > 0 ? formatCurrency(emp.tax_refund) : '0.00' }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono font-bold bg-slate-50 dark:bg-slate-800">
              {{ formatCurrency(emp.wtax) }}</td>
          </tr>

          <!-- Totals Indicators Row -->
          <tr class="bg-slate-50 dark:bg-slate-900 border-t-2 border-slate-300 dark:border-slate-700 font-bold">
            <td
              class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-indigo-50/5 dark:bg-indigo-950/5">
              P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-rose-50/5">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono bg-rose-50/5">P</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1 text-center font-mono">P</td>
          </tr>

          <!-- Actual Totals Row -->
          <tr class="bg-slate-100 dark:bg-slate-800 font-black">
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono bg-indigo-50/5 dark:bg-indigo-950/5 text-indigo-750 dark:text-indigo-400">
              {{ formatCurrency(totals.total_taxable_combined) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono">{{
              formatCurrency(totals.tax_due) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.prev_wtax) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-slate-500">{{
              formatCurrency(totals.wtaxjannov) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-rose-600 dark:text-rose-400 bg-rose-50/5">
              {{ formatCurrency(totals.tax_payable) }}</td>
            <td
              class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono text-emerald-600 dark:text-emerald-400 bg-rose-50/5">
              {{ formatCurrency(totals.tax_refund) }}</td>
            <td class="border border-slate-300 dark:border-slate-700 p-1.5 text-right font-mono">{{
              formatCurrency(totals.wtax) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ================= LEGEND / FOOTER ================= -->
    <div class="px-4 pb-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full text-[9px] mt-4">

        <!-- Left Box: Reason of Separation -->
        <div class="border border-slate-300 dark:border-slate-700 rounded bg-slate-50 dark:bg-slate-900/60 p-4">
          <div
            class="font-black uppercase tracking-wider mb-2 text-slate-700 dark:text-slate-300 border-b border-slate-300 dark:border-slate-700 pb-1">
            ★★ Reason of Separation:
          </div>
          <div class="space-y-1.5 font-mono text-slate-600 dark:text-slate-400">
            <div><span class="font-black text-slate-800 dark:text-slate-200">T</span> = Terminated/Resigned</div>
            <div><span class="font-black text-slate-800 dark:text-slate-200">TR</span> = Transferred</div>
            <div><span class="font-black text-slate-800 dark:text-slate-200">R</span> = Retirement</div>
            <div><span class="font-black text-slate-800 dark:text-slate-200">D</span> = Death</div>
          </div>
        </div>

        <!-- Right Box: Requisites of Substituted Filing -->
        <div class="border border-slate-300 dark:border-slate-700 rounded bg-slate-50 dark:bg-slate-900/60 p-4">
          <div
            class="font-black uppercase tracking-wider mb-2 text-slate-700 dark:text-slate-300 border-b border-slate-300 dark:border-slate-700 pb-1">
            ★★★ Requisites of Substituted Filing:
          </div>
          <ol class="list-decimal pl-4 space-y-1 text-slate-600 dark:text-slate-400">
            <li>Receiving purely compensation income regardless of amount;</li>
            <li>Working for only one employer in the Philippines for the calendar year;</li>
            <li>Income tax has been withheld correctly by the employer (tax due equals tax withheld);</li>
            <li>The employee's spouse also complies with all the three conditions stated above;</li>
            <li>Employer filed to BIR Form No. 1604-C with Alphalists of Employees on or before January 31 of the
              following year;</li>
            <li>Employer issues to each employee BIR Form No. 2316 on or before January 31 of the following year or upon
              last payment of wage; and</li>
            <li>Employer to file/submit duplicate copy of BIR Form No. 2316 to the BIR not later than February 28 of the
              following year.</li>
          </ol>
        </div>

      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { formatCurrency } from '@/src/utils/currency';
import type { AlphalistSchedule2Employee, AlphalistSchedule2Totals } from '../types/types.alphalist_schedule_2';

defineProps<{
  employees: AlphalistSchedule2Employee[];
  totals: AlphalistSchedule2Totals;
}>();

// Template Refs for click-and-drag horizontal scroll
const t1Ref = ref<HTMLElement | null>(null);
const t2Ref = ref<HTMLElement | null>(null);
const t3Ref = ref<HTMLElement | null>(null);

function bindDragScroll(el: HTMLElement | null) {
  if (!el) return;
  let isDown = false;
  let startX = 0;
  let scrollLeft = 0;

  el.addEventListener('mousedown', (e: MouseEvent) => {
    isDown = true;
    el.style.cursor = 'grabbing';
    startX = e.pageX - el.offsetLeft;
    scrollLeft = el.scrollLeft;
  });

  el.addEventListener('mouseleave', () => {
    isDown = false;
    el.style.cursor = 'grab';
  });

  el.addEventListener('mouseup', () => {
    isDown = false;
    el.style.cursor = 'grab';
  });

  el.addEventListener('mousemove', (e: MouseEvent) => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - el.offsetLeft;
    const walk = (x - startX) * 1.5; // Drag scroll multiplier
    el.scrollLeft = scrollLeft - walk;
  });

  el.style.cursor = 'grab';
}

onMounted(() => {
  bindDragScroll(t1Ref.value);
  bindDragScroll(t2Ref.value);
  bindDragScroll(t3Ref.value);
});

function formatMMDD(dStr: string | null) {
  if (!dStr) return '';
  const parts = dStr.split('-');
  if (parts.length < 3) return dStr;
  return `${parts[1]}/${parts[2]}`; // MM/DD
}

function splitName(fullname: string) {
  const clean = fullname.trim().replace(/\s+/g, ' ');
  const parts = clean.split(' ');

  if (parts.length === 1) {
    return { last: parts[0], first: '—', middle: '' };
  }
  if (parts.length === 2) {
    return { last: parts[1], first: parts[0], middle: '' };
  }
  const last = parts[parts.length - 1];
  const middle = parts[parts.length - 2];
  const first = parts.slice(0, parts.length - 2).join(' ');

  return { last, first, middle };
}
</script>

<style scoped>
table {
  border-collapse: collapse;
}

th,
td {
  border-width: 1px;
}
</style>
