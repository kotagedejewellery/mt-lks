// Menu samping: kartu periode (hari ke-X dari Y) dan menu mana yang ditandai aktif.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to));
const context = { formatDate: (date) => `[${date}]`, Intl };
vm.runInNewContext(slice('function dateInputValue(', 'function localDateValue('), context);
vm.runInNewContext(slice('// Menu samping: kartu periode', '// Akhir menu samping'), context);

const period = { start_date: '2026-12-01T00:00:00Z', end_date: '2026-12-31' };

// Hari ke-11 dari 31 hari pada 11 Desember.
let summary = context.sidebarPeriodSummary(period, '2026-12-11');
assert.equal(summary.text, 'Hari ke-11 dari 31. Berakhir [2026-12-31]');
assert.equal(summary.ratio.toFixed(4), (11 / 31).toFixed(4));

// Hari pertama dan hari terakhir.
assert.equal(context.sidebarPeriodSummary(period, '2026-12-01').text, 'Hari ke-1 dari 31. Berakhir [2026-12-31]');
summary = context.sidebarPeriodSummary(period, '2026-12-31');
assert.equal(summary.text, 'Hari ke-31 dari 31. Berakhir [2026-12-31]');
assert.equal(summary.ratio, 1);

// Sebelum periode dimulai: tidak ada hari ke-berapa, garis kosong.
summary = context.sidebarPeriodSummary(period, '2026-11-28');
assert.equal(summary.text, 'Mulai [2026-12-01]');
assert.equal(summary.ratio, 0);

// Setelah tanggal akhir: periode masih aktif sampai ditutup Admin, garis penuh.
summary = context.sidebarPeriodSummary(period, '2027-01-02');
assert.equal(summary.text, 'Berakhir [2026-12-31]');
assert.equal(summary.ratio, 1);

// Menu aktif: detail periode menandai Periode LKS di menu samping.
assert.equal(context.navTargetView('period-detail', false), 'periods');
assert.equal(context.navTargetView('organization', false), 'organization');
assert.equal(context.navTargetView('lks', false), 'lks');
// Menu bawah HP hanya punya Pengaturan: semua halaman Pengaturan menandainya.
for (const view of ['settings', 'organization', 'people', 'periods', 'period-detail', 'activities', 'calendar', 'documents']) {
  assert.equal(context.navTargetView(view, true), 'settings');
}
assert.equal(context.navTargetView('history', true), 'history');

console.log('sidebar-nav: ok');
