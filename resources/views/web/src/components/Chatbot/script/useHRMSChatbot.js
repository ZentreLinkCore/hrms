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
        messages.value = (JSON.parse(stored) || []).filter((m) => m.type !== 'error');
      } else {
        resetToWelcomeMessage();
      }
    } catch (e) {
      resetToWelcomeMessage();
    }
  };

  const saveHistory = () => {
    try {
      // Error bubbles are transient by design — persisting one would resurrect a
      // failure that is no longer true on the next page load.
      const durable = messages.value.filter((m) => m.type !== 'error');
      localStorage.setItem(`hrms_chat_history_${activeRole.value}`, JSON.stringify(durable));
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
      // Matched against the real route paths, and every match below lands on a
      // route where the assistant is mounted (meta.chatbot) — otherwise the
      // nudge fires into a page with no launcher to raise its badge.
      //
      // Two of these used to be dead: no route contains the literal 'finalpay'
      // (they are 'final-pay'), and none contains 'approval' (they are
      // 'approvers-menu'). A bare 'schedule' was worse than dead — it fired the
      // duty-roster nudge on the BIR alphalist and control-total pages.
      let contextualMsg = '';
      if (newPath.includes('payslip')) {
        contextualMsg = "I see you are viewing the **Payslips** module. Would you like me to fetch a comparison of your recent net payouts?";
      } else if (newPath.includes('final-pay')) {
        contextualMsg = "You are on the **Final Pay Processing** page. I can help compute remaining payable leave credits or show the checkout checklist.";
      } else if (
        newPath.includes('duty-roster') ||
        newPath.includes('shift-schedule') ||
        newPath.includes('calendar-schedule') ||
        newPath.includes('staff-scheduler')
      ) {
        contextualMsg = "Duty Roster is active. Would you like to check for any overlapping shifts or pending schedule requests?";
      } else if (newPath.includes('approvers-menu')) {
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

  // The server bounds its own Gemini call at 30s (+2 retries), so the client
  // must wait slightly longer than that or it aborts before the typed 504
  // arrives and the real reason is lost.
  const AI_REQUEST_TIMEOUT_MS = 45000;

  const nowStamp = () => new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

  /**
   * Derive an error code for failures that never reached the application —
   * a client-side abort or a dead network produce no response body.
   */
  const clientErrorCode = (apiError) => {
    const original = apiError?.original;
    if (original?.code === 'ECONNABORTED' || /timeout/i.test(original?.message || '')) {
      return 'provider_timeout';
    }
    if (!original?.response) return 'network_error';
    return 'provider_error';
  };

  const clientErrorMessage = (code) => {
    switch (code) {
      case 'provider_timeout':
        return 'The AI assistant took too long to respond. Please try again.';
      case 'network_error':
        return 'Could not reach the server. Check your connection and try again.';
      default:
        return 'The AI assistant could not complete your request. Please try again.';
    }
  };

  /**
   * Render the failure instead of inventing an answer.
   *
   * This used to catch every API failure into a console.warn and then, after a
   * fake 1.2s "typing" delay, produce a role-appropriate reply built from
   * hardcoded constants — so a missing API key, an exhausted quota, a 500, or a
   * dead network all rendered as a confident answer about the user's leave
   * balance, indistinguishable from a real one.
   *
   * Error bubbles are deliberately NOT persisted: a stale error resurrected on
   * reload is its own kind of lie.
   */
  const pushErrorMessage = (apiError, retryOf) => {
    const body = apiError?.original?.response?.data || {};
    const code = body.error_code || clientErrorCode(apiError);

    messages.value.push({
      id: Date.now(),
      sender: 'ai',
      timestamp: nowStamp(),
      type: 'error',
      errorCode: code,
      // Prefer the server's user-safe message: the shared error normaliser
      // rewrites some statuses generically (503 in particular), which would
      // discard the specific reason the endpoint reported.
      text: body.message || clientErrorMessage(code),
      retryOf
    });
  };

  /** Drop any error bubble still on screen — a retry replaces it. */
  const clearErrorMessages = () => {
    messages.value = messages.value.filter((m) => m.type !== 'error');
  };

  /**
   * One turn against the assistant.
   *
   * `allowSessionReset` guards the single legitimate retry: a session deleted
   * server-side (another tab, an admin) makes the stored session_id miss with a
   * 404, and the right recovery is to start a new session — once, never a loop.
   */
  const getPortalPrefix = (path) => {
    if (!path) return '/employee';
    if (path.startsWith('/admin')) return '/admin';
    if (path.startsWith('/manager')) return '/manager';
    if (path.startsWith('/hr')) return '/hr';
    if (path.startsWith('/timekeeping')) return '/timekeeping';
    if (path.startsWith('/payroll')) return '/payroll';
    if (path.startsWith('/employee')) return '/employee';
    return '/employee';
  };

  const requestTurn = async (text, { allowSessionReset = true, isRetry = false } = {}) => {
    const payload = {
      message: text,
      session_id: sessionId.value,
      portal: currentPortalName.value,
      portal_prefix: getPortalPrefix(route?.path),
      current_route: route?.path || '/',
      page: route?.meta?.title || 'Dashboard',
      active_record_id: route?.params?.empid || route?.query?.empid || null,
      // The failed turn already persisted this question; without the flag the
      // server writes it a second time and GET /history shows it twice.
      is_retry: isRetry
    };

    try {
      const res = await window.http.post('/api/ai/chat', payload, {
        timeout: AI_REQUEST_TIMEOUT_MS,
        // A stale session_id is recovered below, not by navigating the whole
        // app to the 404 page.
        skipNotFoundRedirect: true
      });

      const body = res?.data || {};

      // A 200 carrying empty text is a failure, not an answer. The backend now
      // reports that case as 502 tool_loop_exhausted; this stays as a guard so
      // an empty string can never again be filled in with a fabricated reply.
      if (!body.text) {
        pushErrorMessage(
          { original: { response: { data: { error_code: 'tool_loop_exhausted' } } } },
          text
        );
        return;
      }

      sessionId.value = body.session_id ?? sessionId.value;

      const msgType = body.rich_data?.tool || 'text';
      let initialFormData = null;
      if (msgType.endsWith('-form')) {
        const today = new Date().toISOString().split('T')[0];
        if (msgType === 'leave-form') {
          initialFormData = { idleave: null, start: today, end: today, reason: '', file: null, fileName: '' };
        } else if (msgType === 'changeshift-form') {
          initialFormData = { date: today, new_shift_id: null, reason: '' };
        } else if (msgType === 'overtime-form') {
          initialFormData = { date: today, start_time: '18:00', end_time: '21:00', reason: '' };
        } else if (msgType === 'businesstrip-form') {
          initialFormData = { date: today, type: 'Client Visit', start_time: '08:00', end_time: '17:00', reason: '', file: null, fileName: '' };
        } else if (msgType === 'adjustment-form') {
          initialFormData = { date: today, timein: '', timeout: '', reason: '', file: null, fileName: '' };
        }
      }

      messages.value.push({
        id: Date.now(),
        sender: 'ai',
        timestamp: nowStamp(),
        text: body.text,
        type: msgType,
        data: body.rich_data?.result ?? null,
        formData: initialFormData,
        submitted: false
      });
      saveHistory();
    } catch (err) {
      // 401 is not a chat error: the interceptor already dispatched
      // `auth:unauthorized` once and the auth store owns the logout.
      if (err?.status === 401 || err?.status === 419) return;

      if (err?.status === 404 && sessionId.value && allowSessionReset) {
        // The stored session is gone, so its user row is gone with it — the
        // new session must record the question.
        sessionId.value = null;
        await requestTurn(text, { allowSessionReset: false, isRetry: false });
        return;
      }

      pushErrorMessage(err, text);
    }
  };

  const sendMessage = async (text, { isRetry = false } = {}) => {
    const trimmed = (text || '').trim();
    if (!trimmed) return;

    // One in-flight turn at a time, so a double-clicked Send posts once.
    if (isLoading.value) return;

    if (isRetry) {
      // The user bubble is already in the transcript — only the failed reply
      // is replaced, so a retry never duplicates the question.
      clearErrorMessages();
    } else {
      messages.value.push({
        id: Date.now(),
        sender: 'user',
        timestamp: nowStamp(),
        text: trimmed
      });
      saveHistory();
    }

    isLoading.value = true;

    try {
      await requestTurn(trimmed, { isRetry });
    } finally {
      isLoading.value = false;
    }
  };

  /** Re-send the message an error bubble failed on. */
  const retryMessage = (text) => sendMessage(text, { isRetry: true });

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
      case 'apply_adjustment':
        sendMessage("File an attendance adjustment for a missing time log");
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

      // Manager / Reviewer actions
      case 'pending_approvals':
        sendMessage("Show list of pending approval requests");
        break;
      case 'approve_requests':
        sendMessage("Open approval form to approve pending requests");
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
      case 'attendance_logs':
        sendMessage("Show daily attendance monitoring and recent logs");
        break;
      case 'timesheet_summary':
        sendMessage("Show timesheet attendance summary and hours worked");
        break;
      case 'duty_roster':
        sendMessage("Show shift schedules and duty roster");
        break;
      case 'missing_logs':
        sendMessage("Show missing biometric time logs and attendance discrepancies");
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
    retryMessage,
    handleQuickAction,
    clearChat,
    resetToWelcomeMessage,
    saveHistory
  };
}
