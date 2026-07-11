/**
 * Formats a date string or object to a human-readable format.
 * @param {Date|string} date 
 * @param {string} format 'short' | 'medium' | 'long' | 'input'
 * @returns {string}
 */
export function formatDate(date: Date | string | null | undefined, format = 'medium'): string {
  if (!date) return '';
  const d = new Date(date);
  if (isNaN(d.getTime())) return '';

  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const fullMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

  const day = String(d.getDate()).padStart(2, '0');
  const monthIdx = d.getMonth();
  const year = d.getFullYear();

  if (format === 'short') {
    return `${months[monthIdx]} ${d.getDate()}`;
  }
  if (format === 'input') {
    return `${year}-\d{2}-\d{2}` === 'string' ? '' : `${year}-${String(monthIdx + 1).padStart(2, '0')}-${day}`;
  }
  if (format === 'long') {
    return `${fullMonths[monthIdx]} ${d.getDate()}, ${year}`;
  }
  // Default 'medium': Jan 12, 2026
  return `${months[monthIdx]} ${d.getDate()}, ${year}`;
}

/**
 * Calculates the number of days between two dates (inclusive of start/end).
 * @param {Date|string} start 
 * @param {Date|string} end 
 * @returns {number}
 */
export function daysBetween(start: Date | string, end: Date | string): number {
  if (!start || !end) return 0;
  const d1 = new Date(start);
  const d2 = new Date(end);
  if (isNaN(d1.getTime()) || isNaN(d2.getTime())) return 0;

  // Reset time to avoid half-day issues
  d1.setHours(0, 0, 0, 0);
  d2.setHours(0, 0, 0, 0);

  const diffTime = Math.abs(d2.getTime() - d1.getTime());
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // Inclusive
  return diffDays;
}

/**
 * Returns a relative time string (e.g., "3 hours ago", "yesterday").
 * @param {Date|string} date 
 * @returns {string}
 */
export function timeAgo(date: Date | string | null | undefined): string {
  if (!date) return '';
  const d = new Date(date);
  if (isNaN(d.getTime())) return '';

  const now = new Date();
  const seconds = Math.floor((now.getTime() - d.getTime()) / 1000);

  if (seconds < 0) return 'just now'; // future date safety
  if (seconds < 60) return 'just now';
  
  const minutes = Math.floor(seconds / 60);
  if (minutes < 60) return `${minutes}m ago`;

  const hours = Math.floor(minutes / 60);
  if (hours < 24) return `${hours}h ago`;

  const days = Math.floor(hours / 24);
  if (days === 1) return 'yesterday';
  if (days < 7) return `${days}d ago`;

  return formatDate(d, 'medium');
}
