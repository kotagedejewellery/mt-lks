const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to, source.indexOf(from)));
const noop = () => {};
const panel = { innerHTML: '', querySelectorAll: () => [] };
const periods = [{ id: 'now', name: 'Periode Berjalan' }, { id: 'old', name: 'Periode Lalu' }];
const person = (name) => ({ participant_id: name, name, team: 'Tim', category: 'regular', final_percentage: 50, passing_threshold: 85, activities: [] });
let failNext = false;
let clickHandler;
const opened = [];
const context = {
  URLSearchParams, AbortController, apiBase: '', recapRequest: 0, departmentTrendRequest: 0, recapAbortController: null,
  viewer: { id: 'mentor', roles: ['santri', 'leader'], identity: {} }, recapScope: 'team', recapData: null, leaderDashboardRecap: null, recapPeriods: [],
  recapMemberFocus: '', recapDepartmentFilter: '', recapTeamFilter: '', recapCategoryFilter: '', roleTrendData: [], roleTrendError: '',
  fetch: async (url) => {
    if (url.includes('role-trends')) return { ok: true, json: async () => ({ data: [] }) };
    if (failNext) { failNext = false; return { ok: false, status: 500 }; }
    const query = new URLSearchParams(url.split('?')[1]);
    const participants = query.get('scope') === 'personal' ? [person('Mentor Sendiri')] : [person('Anggota Ali'), person('Anggota Budi')];
    return { ok: true, status: 200, json: async () => ({ data: { period: periods.find((period) => period.id === (query.get('period_id') ?? 'now')), periods, participants, summary: { participant_count: participants.length, average_percentage: 50, tuntas_count: 0 } } }) };
  },
  document: { querySelector: () => panel, addEventListener: (type, handler) => { clickHandler = handler; } },
  openView: (name) => opened.push(name),
  apiError: async () => 'Gagal', canUsePersonalLks: () => true, displayRole: () => 'leader', escapeHtml: String, percentage: (value) => `${value}%`, initials: String,
  teamDisplayName: String, lksCategory: (participant) => participant.category, lksCategoryLabel: String, participantStatus: () => 'belum_tuntas', statusBadge: () => '',
  participationStartNote: noop, renderRoleTrend: () => '', dashboardNotice: (title, message) => `${title} ${message}`,
  showPageProgress: noop, hidePageProgress: noop, showToast: noop, renderPersonalRecap: noop, renderRecapViews: noop, renderRecapUnavailable: noop, loadAdminAnnualHistory: noop,
};
vm.runInNewContext([
  slice('function mentorScope(', '\nfunction renderRoleTrend('),
  slice('function renderRoleDashboard(', '\nfunction renderUnavailableDashboard('),
  slice('function renderUnavailableDashboard(', '\n}\n') + '\n}',
  slice('async function loadRecap(', '\n}\n') + '\n}',
  slice("document.addEventListener('click', (event) => {\n  const action = event.target.closest('[data-go]');", '\n});') + '\n});',
].join('\n'), context);

const showsTeam = (message) => {
  assert.ok(panel.innerHTML.includes('Anggota Ali') && panel.innerHTML.includes('Periode Berjalan'), message);
  assert.ok(!panel.innerHTML.includes('Mentor Sendiri'), message);
};

(async () => {
  await context.loadRecap('', { scope: 'team' });
  showsTeam('data awal');

  await context.loadRecap('', { scope: 'personal' });
  assert.equal(context.recapScope, 'personal', 'pilihan di Rekap tetap tersimpan');
  assert.equal(context.recapData.participants[0].name, 'Mentor Sendiri');
  showsTeam('LKS saya tidak mengubah Beranda');

  await context.loadRecap('old', { scope: 'team' });
  assert.equal(context.recapData.period.id, 'old');
  showsTeam('periode lama di Rekap tidak mengubah Beranda');

  failNext = true;
  await context.loadRecap('', { scope: 'personal' });
  showsTeam('kegagalan rekap pribadi tidak mengosongkan Beranda');

  // Tautan dari Beranda harus membuka rekap kelompok walau pilihan terakhir LKS saya.
  const link = { dataset: { go: 'recap', recapMember: 'Anggota Ali' }, closest: (selector) => (selector === '[data-role-panel="leader"]' ? panel : null) };
  clickHandler({ target: { closest: () => link } });
  assert.equal(context.recapScope, 'team');
  assert.deepEqual(opened, ['recap']);

  failNext = true;
  await context.loadRecap('', { scope: 'team' });
  assert.ok(panel.innerHTML.includes('Ringkasan belum tersedia'), 'kegagalan data kelompok tetap ditampilkan');
  console.log('mentor dashboard scope: ok');
})().catch((error) => { console.error(error); process.exit(1); });
