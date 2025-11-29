function escapeHtml(s) { if (!s) return ''; 
  return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": "&#39;" }[c]; }); }

async function apiPost(url, formData) {
  const res = await fetch(url, { method: 'POST', body: formData });
  try { return await res.json(); } catch (e) { return { ok: false, message: 'Response bukan JSON' }; }
}
