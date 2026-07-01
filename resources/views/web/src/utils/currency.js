/**
 * Formats a numeric value into Philippine Peso (PHP) or target currency.
 * @param {number|string} value The number to format.
 * @param {string} symbol Currency symbol. Defaults to '₱'.
 * @param {number} decimals Number of decimal places. Defaults to 2.
 * @returns {string} Formatted currency string.
 */
export function formatCurrency(value, symbol = '₱', decimals = 2) {
  const num = parseFloat(value);
  if (isNaN(num)) return `${symbol}0.00`;

  const formatted = num.toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  return `${symbol}${formatted}`;
}

/**
 * Parses a currency string back to a float number.
 * @param {string} value Formatted currency string.
 * @returns {number} Float representation of currency.
 */
export function parseCurrency(value) {
  if (typeof value === 'number') return value;
  if (!value) return 0;
  const clean = value.replace(/[^0-9.-]+/g, '');
  const parsed = parseFloat(clean);
  return isNaN(parsed) ? 0 : parsed;
}
