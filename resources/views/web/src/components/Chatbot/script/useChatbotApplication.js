/**
 * File an application through the standard generate_schedule -> submit_application flow.
 */
export const fileApplication = async ({ type, startDate, endDate, remarks, decorate, extraAdditional = {}, file = null }) => {
  const generated = await window.http.post('/api/employee/generate_schedule', {
    type,
    date: { startDate, endDate }
  });

  const events = generated.data?.generated_events;
  const isEmpty = !events || (Array.isArray(events) && events.length === 0);

  if (isEmpty) {
    throw new Error('No working schedule was found for those dates, so the request cannot be filed.');
  }

  if (decorate) decorate(events);

  if (file) {
    const formData = new FormData();
    formData.append('additional', JSON.stringify({ type, remarks, ...extraAdditional }));
    formData.append('data', JSON.stringify(events));
    formData.append('file', file);

    return window.http.post('/api/employee/submit_application', formData);
  }

  return window.http.post('/api/employee/submit_application', {
    additional: { type, remarks, ...extraAdditional },
    data: events
  });
};

/** Mirrors the Overtime tab's plan-hours display, e.g. "2h 30m". */
export const planHoursOf = (event) => {
  if (!event?.stime || !event?.etime) return '0h';
  const [sh, sm] = String(event.stime).split(':').map(Number);
  const [eh, em] = String(event.etime).split(':').map(Number);
  const diff = (eh * 60 + em) - (sh * 60 + sm);
  if (!Number.isFinite(diff) || diff <= 0) return '0h';
  const h = Math.floor(diff / 60);
  const m = diff % 60;
  return m ? `${h}h ${m}m` : `${h}h`;
};

/** calculateHours() parses "h:mm AM/PM"; the time inputs give 24-hour "HH:mm". */
export const to12Hour = (value) => {
  if (!value) return '';
  const [h, m] = String(value).split(':').map(Number);
  if (!Number.isFinite(h) || !Number.isFinite(m)) return '';
  const period = h >= 12 ? 'PM' : 'AM';
  const hour12 = h % 12 === 0 ? 12 : h % 12;
  return `${hour12}:${String(m).padStart(2, '0')} ${period}`;
};

export const handleFileChange = (e, msg) => {
  const file = e.target.files?.[0] || null;
  if (msg?.formData) {
    msg.formData.file = file;
    msg.formData.fileName = file ? file.name : '';
  }
};

export const removeFile = (msg) => {
  if (msg?.formData) {
    msg.formData.file = null;
    msg.formData.fileName = '';
  }
};
