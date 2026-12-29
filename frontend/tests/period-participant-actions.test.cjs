const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const start = source.indexOf('    const participantRows = participantData.participants.map(');
const block = source.slice(start, source.indexOf('    const activityRows = ', start));

const render = (status, participant = {}) => {
  const context = {
    apiBase: '/api/lks',
    escapeHtml: (value) => String(value),
    formatDate: () => 'Rabu, 23 Desember 2026',
    formatDateTime: () => '29 Desember 2026 10.00',
    period: { id: 'p1', status },
    participantData: { participants: [{ id: 'a1', name: 'Adi', checklists_count: 0, account_active: true, ...participant }] },
  };
  vm.runInNewContext(`${block}\nthis.html = participantRows;`, context);
  return context.html;
};
const actions = (html) => [...html.matchAll(/<(?:button|a) class="text-button organization-row-action[^>]*>([^<]+)</g)].map((match) => match[1]);

// Server hanya menerima pengecualian untuk akun nonaktif, jadi akun aktif tidak ditawari Kecualikan.
assert.deepEqual(actions(render('active')), ['Catatan harian', 'Preview PDF', 'Keluarkan']);
assert.deepEqual(actions(render('active', { checklists_count: 3 })), ['Catatan harian', 'Preview PDF']);
assert.deepEqual(actions(render('active', { account_active: false })), ['Catatan harian', 'Preview PDF', 'Kecualikan', 'Keluarkan']);
assert.deepEqual(actions(render('active', { account_active: false, checklists_count: 3 })), ['Catatan harian', 'Preview PDF', 'Kecualikan']);
assert.deepEqual(actions(render('active', { excluded_from_reports: true })), ['Catatan harian', 'Preview PDF', 'Sertakan kembali']);
assert.deepEqual(actions(render('closed')), ['Catatan harian', 'Preview PDF']);

// Pemisah yang rusak menjadi "?" tidak boleh muncul lagi.
const audited = render('active', { exclusion_history: [{ event: 'period.participant_excluded', actor: 'Admin', created_at: 'x', reason: 'Cuti' }] });
assert.ok(audited.includes('Mulai Rabu, 23 Desember 2026. Akun aktif'));
assert.ok(audited.includes('Dikecualikan oleh Admin, 29 Desember 2026 10.00'));
assert.ok(!audited.replace(/<[^>]+>/g, '').includes('?'));

// Catatan harian mencari periode dari data konfigurasi global, bukan variabel lokal fungsi lain.
const reviewStart = source.indexOf('async function reviewParticipantRecord(');
const review = {
  configurationData: { period_options: [{ id: 'p1', name: 'Desember 2026', end_date: '2026-12-31' }] },
  apiBase: '/api/lks', escapeHtml: String, todayIso: () => '2026-12-29', dateInputValue: String, apiError: async () => '',
  adminFormDialog: { open: false, showModal() { this.open = true; } },
  adminFormDialogContent: { innerHTML: '', querySelector: () => null },
  fetch: async (url) => { review.url = url; return { ok: true, json: async () => ({ data: { participant: { name: 'Adi' }, activities: [] } }) }; },
};
vm.runInNewContext(source.slice(reviewStart, source.indexOf('\n}\n', reviewStart) + 2), review);
review.reviewParticipantRecord('p1', 'a1').then(() => {
  assert.equal(review.adminFormDialog.open, true);
  assert.ok(review.url.endsWith('/admin/periods/p1/participants/a1/checklists?date=2026-12-29'));
  assert.ok(review.adminFormDialogContent.innerHTML.includes('Adi, Desember 2026'));
  console.log('period participant actions: ok');
});
