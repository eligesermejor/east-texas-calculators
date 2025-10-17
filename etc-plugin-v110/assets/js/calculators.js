// Common helpers
window.ETC = window.ETC || {};
ETC.num = function(v){ var n = parseFloat(v); return isNaN(n) ? 0 : n; };
ETC.round = function(n, d=2){ const p = Math.pow(10,d); return Math.round(n*p)/p; };
