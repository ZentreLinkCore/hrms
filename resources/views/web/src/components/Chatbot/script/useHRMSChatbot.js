import { ref, computed, watch, onMounted } from 'vue';
import { useAuthStore } from '@/app/store';
import { useRoute } from 'vue-router';

export function useHRMSChatbot() {
  const store = useAuthStore();
  const route = useRoute();

  // Chat window visibility states
  const isOpen = ref(false);
  const isMinimized = ref(false);
  const settingsOpen = ref(false);
  const isLoading = ref(false);
  const searchQuery = ref('');

  // Pinia store roles:
  // 1 or 7 = Admin
  // 2 = Manager
  // 3 = Employee
  // 4 = HR
  // 5 = Timekeeping
  // 6 = Payroll
  const storeRole = computed(() => Number(store?.role || 3));

  // Automatically set activeRole based on the current URL portal route prefix
  const activeRole = ref(3);

  // Suggestion/Notification badge count based on active portal context
  const getInitialNotificationCount = (role) => {
    switch (role) {
      case 2: // Manager: Pending approval requests
        return 2;
      case 4: // HR Specialist: Active incident reports
        return 2;
      case 5: // Timekeeper: Missing time logs & roster overlaps
        return 2;
      case 3: // Employee: Dynamic suggestions
      default:
        return 1;
    }
  };

  // Persist the unread badge count per role so it survives a page refresh.
  // Without this, refreshing re-seeds the initial count even after the user
  // already opened (read) the suggestions.
  const notifCountKey = (role) => `hrms_chat_unread_${role}`;

  const loadNotificationCount = (role) => {
    try {
      const stored = localStorage.getItem(notifCountKey(role));
      if (stored !== null) return parseInt(stored, 10) || 0;
    } catch (e) { /* ignore storage errors */ }
    // No saved state yet → first-time seed for this role.
    return getInitialNotificationCount(role);
  };

  const persistNotificationCount = (role, count) => {
    try {
      localStorage.setItem(notifCountKey(role), String(count));
    } catch (e) { /* ignore storage errors */ }
  };

  const notificationsCount = ref(loadNotificationCount(activeRole.value));

  // Persist any change — increments while closed, or the reset to 0 when the
  // panel is opened (toggleChat). This is what makes "read" stick on refresh.
  watch(notificationsCount, (count) => {
    persistNotificationCount(activeRole.value, count);
  });

  const getRoleFromPath = (path) => {
    if (!path) return storeRole.value;
    if (path.startsWith('/admin')) return 1;
    if (path.startsWith('/manager')) return 2;
    if (path.startsWith('/hr')) return 4;
    if (path.startsWith('/timekeeping')) return 5;
    if (path.startsWith('/payroll')) return 6;
    if (path.startsWith('/employee')) return 3;
    return storeRole.value;
  };

  watch(
    () => route?.path,
    (newPath) => {
      if (newPath) {
        activeRole.value = getRoleFromPath(newPath);
      }
    },
    { immediate: true }
  );

  // Map role ID to portal name
  const rolePortalNames = {
    1: 'Admin Portal',
    7: 'Admin Portal',
    2: 'Manager Portal',
    3: 'Employee Portal',
    4: 'HR Portal',
    5: 'Timekeeping Portal',
    6: 'Payroll Portal'
  };

  const portalBadgeColors = {
    1: 'bg-red-500/10 text-red-500 border border-red-500/20',
    7: 'bg-red-500/10 text-red-500 border border-red-500/20',
    2: 'bg-amber-500/10 text-amber-500 border border-amber-500/20',
    3: 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20',
    4: 'bg-indigo-500/10 text-indigo-500 border border-indigo-500/20',
    5: 'bg-cyan-500/10 text-cyan-500 border border-cyan-500/20',
    6: 'bg-fuchsia-500/10 text-fuchsia-500 border border-fuchsia-500/20'
  };

  const currentPortalName = computed(() => rolePortalNames[activeRole.value] || 'HRMS Portal');
  const roleBadgeClass = computed(() => portalBadgeColors[activeRole.value] || 'bg-slate-500/10 text-slate-500');

  const roleLabels = {
    1: 'Super Admin',
    7: 'Admin',
    2: 'Team Manager',
    3: 'Employee',
    4: 'HR Specialist',
    5: 'Timekeeper',
    6: 'Payroll Auditor'
  };
  const currentRoleLabel = computed(() => roleLabels[activeRole.value] || 'Guest');

  const sessionId = ref(null);

  // Messages Store
  const messages = ref([]);

  // Load chat history from localStorage or set defaults
  const loadHistory = () => {
    try {
      const stored = localStorage.getItem(`hrms_chat_history_${activeRole.value}`);
      if (stored) {
        messages.value = JSON.parse(stored);
      } else {
        resetToWelcomeMessage();
      }
    } catch (e) {
      resetToWelcomeMessage();
    }
  };

  const saveHistory = () => {
    try {
      localStorage.setItem(`hrms_chat_history_${activeRole.value}`, JSON.stringify(messages.value));
    } catch (e) {
      console.error('Failed to save chat history', e);
    }
  };

  // Watch role changes to reload relevant history & greet
  watch(activeRole, (newRole) => {
    loadHistory();
    // Load this role's persisted unread count (respects prior "read" state).
    notificationsCount.value = loadNotificationCount(newRole);
  });

  const getFilteredMessages = computed(() => {
    if (!searchQuery.value.trim()) return messages.value;
    const query = searchQuery.value.toLowerCase();
    return messages.value.filter(m => 
      (m.text && m.text.toLowerCase().includes(query)) ||
      (m.type && m.type.toLowerCase().includes(query))
    );
  });

  // Welcome state messages depending on role
  const resetToWelcomeMessage = () => {
    messages.value = [
      {
        id: Date.now(),
        sender: 'ai',
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
        text: getWelcomeGreeting(),
        type: 'welcome'
      }
    ];
  };

  const getWelcomeGreeting = () => {
    const name = store?.authUser?.name || 'User';
    switch (activeRole.value) {
      case 1:
      case 7:
        return `Hello **${name}**. Ready to assist with **System Administration** and **Audit Log Review**. Monitor AI system statistics or verify system permissions below.`;
      case 2:
        return `Hello Manager **${name}**. Ready to assist with **Team Approvals**, **Attendance Tracking**, and **Overtime Validation**. I can help you process requests swiftly today.`;
      case 4:
        return `Hello HR Partner **${name}**. I can assist with **Employee Directory Lookup**, **Incident Reports**, and **Onboarding Progress**. What can I find for you?`;
      case 5:
        return `Hello Timekeeper **${name}**. Attendance tracking is active. Ready to review **Missing Logs**, adjust sheets, or validate shift rosters.`;
      case 6:
        return `Hello Payroll Auditor **${name}**. Live data loaded. I can review **Deductions summaries**, generate **Pay runs status**, or check government contributions.`;
      case 3:
      default:
        return `Hi **${name}**! I'm your digital HR assistant. Ask me anything about your **Leave balances**, **Payslips**, **Duty roster**, or company policies!`;
    }
  };

  // Context Awareness triggers based on route changes
  watch(
    () => route?.path,
    (newPath) => {
      if (!newPath) return;
      // Synthesize recommendation based on page context
      let contextualMsg = '';
      if (newPath.includes('payslip')) {
        contextualMsg = "I see you are viewing the **Payslips** module. Would you like me to fetch a comparison of your recent net payouts?";
      } else if (newPath.includes('finalpay')) {
        contextualMsg = "You are on the **Final Pay Processing** page. I can help compute remaining payable leave credits or show the checkout checklist.";
      } else if (newPath.includes('roster') || newPath.includes('schedule')) {
        contextualMsg = "Duty Roster is active. Would you like to check for any overlapping shifts or pending schedule requests?";
      } else if (newPath.includes('approval')) {
        contextualMsg = "Viewing the approval queue. I can group requests by type or suggest bulk actions to save time.";
      }

      if (contextualMsg) {
        setTimeout(() => {
          // Check if this contextual message is already the latest message in history to avoid redundant logs
          const lastMsg = messages.value[messages.value.length - 1];
          if (lastMsg && lastMsg.text === contextualMsg) {
            return;
          }

          messages.value.push({
            id: Date.now(),
            sender: 'ai',
            timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
            text: contextualMsg,
            type: 'text',
            isContextual: true
          });
          saveHistory();

          // Increment suggestion/notification badge if the chat panel is closed
          if (!isOpen.value) {
            notificationsCount.value++;
          }
        }, 1000);
      }
    }
  );

  // Send message simulation
  const sendMessage = async (text) => {
    if (!text.trim()) return;

    // Add user message
    messages.value.push({
      id: Date.now(),
      sender: 'user',
      timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      text: text
    });
    saveHistory();

    // Trigger AI Typing state
    isLoading.value = true;
    
    try {
      const payload = {
        message: text,
        session_id: sessionId.value,
        portal: currentPortalName.value,
        page: route?.meta?.title || 'Dashboard',
        active_record_id: route?.params?.empid || route?.query?.empid || null
      };

      const res = await window.http.post('/api/ai/chat', payload);
      
      if (res.data && res.data.text) {
        sessionId.value = res.data.session_id;

        messages.value.push({
          id: Date.now(),
          sender: 'ai',
          timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
          text: res.data.text,
          type: res.data.rich_data ? res.data.rich_data.tool : 'text',
          data: res.data.rich_data ? res.data.rich_data.result : null
        });
        saveHistory();
        isLoading.value = false;
        return;
      }
    } catch (err) {
      console.warn('API call failed or Gemini keys unconfigured. Falling back to local mock:', err);
    }

    // Simulate AI response delay (Fallback)
    setTimeout(() => {
      isLoading.value = false;
      const lower = text.toLowerCase();
      let reply = {
        id: Date.now(),
        sender: 'ai',
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      };

      // Match responses based on role and keywords
      // 1 & 7 Admin
      if (activeRole.value === 1 || activeRole.value === 7) {
        if (lower.includes('user') || lower.includes('permission') || lower.includes('role')) {
          reply.type = 'admin-permissions';
          reply.text = "Here is the current **Role and Access Permission** matrix configuration. Admin override permissions are enabled.";
        } else if (lower.includes('audit') || lower.includes('log') || lower.includes('monitor') || lower.includes('ai')) {
          reply.type = 'audit-logs';
          reply.text = "Retrieved the recent **AI Activity and System Audit Log**. Access restricted to security admins.";
        } else {
          reply.type = 'text';
          reply.text = "I can assist with system configurations. Try asking me for **'user permissions'** or **'system audit logs'**.";
        }
      }
      // 2 Manager
      else if (activeRole.value === 2) {
        if (lower.includes('approve') || lower.includes('pending') || lower.includes('request')) {
          reply.type = 'approval-list';
          reply.text = "Found **3 pending team requests** requiring your validation. Click Approve or Reject to process them with secure authorization.";
        } else if (lower.includes('attendance') || lower.includes('team') || lower.includes('performance')) {
          reply.type = 'team-attendance';
          reply.text = "Here is the **Team Attendance and Performance summary** for the current shift period.";
        } else {
          reply.type = 'text';
          reply.text = "As manager, you can command me to: **'list pending approvals'** or show **'team attendance'**.";
        }
      }
      // 4 HR
      else if (activeRole.value === 4) {
        if (lower.includes('lookup') || lower.includes('employee') || lower.includes('search')) {
          reply.type = 'employee-lookup';
          reply.text = "Use the active lookup field below to view employment history, movement track, or leave eligibility details.";
        } else if (lower.includes('incident') || lower.includes('report')) {
          reply.type = 'incident-management';
          reply.text = "Displaying submitted **Incident and Policy violation reports** requiring HR case officer assignments.";
        } else if (lower.includes('policy') || lower.includes('rule') || lower.includes('handbook')) {
          reply.type = 'policy-search';
          reply.text = "Parsed HR Handbook query. Here are the relevant clauses regarding **Leaves, Movement, and Benefits**.";
        } else {
          reply.type = 'text';
          reply.text = "I can help HR search staff profiles. Ask me to **'search employee'** or show **'incident reports'**.";
        }
      }
      // 5 Timekeeping
      else if (activeRole.value === 5) {
        if (lower.includes('missing') || lower.includes('log') || lower.includes('timesheet') || lower.includes('adjustment')) {
          reply.type = 'logs-adjustment';
          reply.text = "Here is the **Missing Time Logs adjustment form**. Submitting will recalculate the timesheet validation pipeline.";
        } else if (lower.includes('schedule') || lower.includes('roster') || lower.includes('validate')) {
          reply.type = 'roster-validation';
          reply.text = "Showing shift roster allocations and validated overlap markers. 2 anomalies detected.";
        } else {
          reply.type = 'text';
          reply.text = "Try asking for **'missing log adjustment'** or **'attendance roster validation'** to start time computations.";
        }
      }
      // 6 Payroll
      else if (activeRole.value === 6) {
        if (lower.includes('run') || lower.includes('status') || lower.includes('payroll')) {
          reply.type = 'payroll-run';
          reply.text = "Displaying **Payroll Computation Run status** and active deductions distribution chart.";
        } else if (lower.includes('contribution') || lower.includes('tax') || lower.includes('sss')) {
          reply.type = 'contributions-review';
          reply.text = "Here is the statutory government contribution summary matrix computed for June 2026.";
        } else {
          reply.type = 'text';
          reply.text = "Try typing **'payroll run status'** or **'government contributions'** for analytics.";
        }
      }
      // 3 Employee
      else {
        if (lower.includes('leave') || lower.includes('vacation') || lower.includes('sick') || lower.includes('balance')) {
          if (lower.includes('apply') || lower.includes('request')) {
            reply.type = 'leave-form';
            reply.text = "I've loaded the **Leave Application Form** inside our chat. Please select details to submit to your manager:";
          } else {
            reply.type = 'leave-balance';
            reply.text = "Here are your current **Leave Balances** as of today. You are fully eligible to apply for vacation or sick leaves.";
          }
        } else if (lower.includes('change shift') || lower.includes('shift change') || lower.includes('changeshift')) {
          if (lower.includes('apply') || lower.includes('request') || lower.includes('file')) {
            reply.type = 'changeshift-form';
            reply.text = "I've loaded the **Change Shift Application Form** inside our chat. Please specify details to request a shift schedule modification:";
          } else {
            reply.type = 'roster';
            reply.text = "Here is your duty schedule roster for the current week:";
          }
        } else if (lower.includes('overtime') || lower.includes('ot ') || lower.includes('apply ot')) {
          if (lower.includes('apply') || lower.includes('request') || lower.includes('file')) {
            reply.type = 'overtime-form';
            reply.text = "I've loaded the **Overtime Application Form** inside our chat. Please select the date and times for your overtime credit request:";
          } else {
            reply.type = 'text';
            reply.text = "Would you like to file an overtime request? Just type **'apply for overtime'**.";
          }
        } else if (lower.includes('business trip') || lower.includes('official business') || lower.includes('obt') || lower.includes('trip')) {
          if (lower.includes('apply') || lower.includes('request') || lower.includes('file')) {
            reply.type = 'businesstrip-form';
            reply.text = "I've loaded the **Official Business Trip Form** inside our chat. Please fill out details for your business travel schedule:";
          } else {
            reply.type = 'text';
            reply.text = "Would you like to file an Official Business Trip (OBT)? Just type **'apply for business trip'**.";
          }
        } else if (lower.includes('attendance') && (lower.includes('summary') || lower.includes('check') || lower.includes('today') || lower.includes('status'))) {
          reply.type = 'attendance-summary';
          reply.text = "Here is your active **Attendance Summary** for today's shift:";
        } else if (lower.includes('roster') || lower.includes('schedule') || lower.includes('shift')) {
          reply.type = 'roster';
          reply.text = "Here is your duty schedule roster for the current week:";
        } else if (lower.includes('payslip') || lower.includes('salary') || lower.includes('pay')) {
          reply.type = 'payslip';
          reply.text = "Your payslips are processed and encrypted. Here is your latest available pay summary card:";
        } else if (lower.includes('policy') || lower.includes('handbook') || lower.includes('rule')) {
          reply.type = 'policy';
          reply.text = "Found matching rules in the Employee Handbook. Here are the core details regarding standard working hours and leaves:";
        } else {
          reply.type = 'text';
          reply.text = "I'm not fully sure of that command. Try asking for **'my leave balance'**, **'apply for leave'**, **'my payslips'**, or **'my schedule roster'**.";
        }
      }

      messages.value.push(reply);
      saveHistory();
    }, 1200);
  };

  const handleQuickAction = (action) => {
    switch (action) {
      // Employee actions
      case 'apply_leave':
        sendMessage("Apply for leave");
        break;
      case 'apply_changeshift':
        sendMessage("Apply for change shift");
        break;
      case 'apply_overtime':
        sendMessage("Apply for overtime");
        break;
      case 'apply_businesstrip':
        sendMessage("Apply for business trip");
        break;
      case 'leave_balance':
        sendMessage("Show my leave balance");
        break;
      case 'attendance_summary':
        sendMessage("Check my attendance summary");
        break;
      case 'my_schedule':
        sendMessage("Show my roster shift schedule");
        break;
      case 'my_payslips':
        sendMessage("Show my payslips");
        break;

      // Manager actions
      case 'pending_approvals':
        sendMessage("List pending approvals");
        break;
      case 'team_attendance':
        sendMessage("Show team attendance summary");
        break;
      case 'team_leaves':
        sendMessage("Show team leave requests");
        break;
      case 'overtime_requests':
        sendMessage("Show team overtime requests");
        break;

      // HR actions
      case 'employee_lookup':
        sendMessage("Search employee profiles");
        break;
      case 'leave_monitoring':
        sendMessage("Show workforce leave analytics");
        break;
      case 'incident_reports':
        sendMessage("List active incident reports");
        break;
      case 'policy_search':
        sendMessage("Search company policy handbook");
        break;

      // Timekeeping actions
      case 'missing_logs':
        sendMessage("Time card missing logs form");
        break;
      case 'attendance_adjustments':
        sendMessage("Request attendance timesheet adjustment");
        break;
      case 'duty_roster_val':
        sendMessage("Show shift roster validation status");
        break;
      case 'attendance_validation':
        sendMessage("Run attendance rule validation checks");
        break;

      // Payroll actions
      case 'payroll_status':
        sendMessage("Show payroll processing run status");
        break;
      case 'final_pay':
        sendMessage("Compute final pay credits");
        break;
      case 'payslip_gen':
        sendMessage("Verify payslips generation schedule");
        break;
      case 'contribution_reports':
        sendMessage("Show government contribution reports");
        break;

      // Admin actions
      case 'user_management':
        sendMessage("Manage user accounts and credentials");
        break;
      case 'permissions':
        sendMessage("Show role permission mapping table");
        break;
      case 'audit_logs':
        sendMessage("Show admin system audit logs");
        break;
      case 'system_settings':
        sendMessage("Review global system settings configurations");
        break;

      default:
        sendMessage(action);
    }
  };

  const clearChat = () => {
    resetToWelcomeMessage();
    saveHistory();
    settingsOpen.value = false;
  };

  onMounted(() => {
    loadHistory();
    // Sync the badge to the resolved portal role (route is known by mount time).
    notificationsCount.value = loadNotificationCount(activeRole.value);
  });

  return {
    isOpen,
    isMinimized,
    settingsOpen,
    isLoading,
    searchQuery,
    notificationsCount,
    activeRole,
    currentPortalName,
    roleBadgeClass,
    currentRoleLabel,
    messages,
    getFilteredMessages,
    sendMessage,
    handleQuickAction,
    clearChat,
    resetToWelcomeMessage
  };
}
