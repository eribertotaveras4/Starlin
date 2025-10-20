// Global JS for the app
window.App = {
  toCurrency(value, currency = 'RD$') {
    const num = Number(value || 0);
    return `${currency} ${num.toLocaleString('es-DO', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
  },
  toPercent(value) { return `${(Number(value || 0) * 100).toFixed(2)}%`; },
};
