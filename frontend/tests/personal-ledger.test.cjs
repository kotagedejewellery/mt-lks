// Lembar mutaba'ah pada halaman Aktivitas Ibadah Saya: kolom hari sebelumnya dibangun dari recorded_dates.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const same = (actual, expected) => assert.equal(JSON.stringify(actual), JSON.stringify(expected));
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to));
const context = {
  escapeHtml: (value) => String(value).replace(/[&<>'"]/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' })[char]),
  formatDate: (date) => date,
  checkIcon: () => '<svg class="tick"></svg>',
  Intl,
};
vm.runInNewContext(slice('function dateInputValue(', 'function escapeHtml('), context);
vm.runInNewContext(slice('function weekdayValues(', 'function weekdayPicker('), context);
vm.runInNewContext(slice('const LEDGER_PAST_DAYS', 'function renderFullCheck('), context);

// Kamis 10 Desember 2026; peserta mulai Selasa 8 Desember, jadi hanya Sel 8 dan Rab 9 yang tampil.
vm.runInNewContext("selectedChecklistDate = '2026-12-10'; activeParticipant = { participation_start_date: '2026-12-08', menstruation_dispensations: [] };", context);
let days = context.ledgerDays();
same(days.map((day) => day.value), ['2026-12-08', '2026-12-09']);
same(days.map((day) => day.age), [2, 1]);

// Peserta lama: enam hari penuh, terlama lebih dulu.
vm.runInNewContext("activeParticipant = { participation_start_date: '2026-11-01', menstruation_dispensations: [{ start_date: '2026-12-07', end_date: '2026-12-07' }] };", context);
days = context.ledgerDays();
same(days.map((day) => day.value), ['2026-12-04', '2026-12-05', '2026-12-06', '2026-12-07', '2026-12-08', '2026-12-09']);

// Senin–Jumat: Sabtu/Minggu tidak dijadwalkan; tanggal tercatat diberi centang.
const weekdaysOnly = context.renderLedgerPast({ recorded_dates: ['2026-12-04', '2026-12-09'], allowed_weekdays: [1, 2, 3, 4, 5], menstruation_exempt: false }, days);
const cells = weekdaysOnly.match(/class="ledger-cell is-(\w+)"/g).map((cell) => cell.match(/is-(\w+)/)[1]);
same(cells, ['done', 'off', 'off', 'open', 'open', 'done']);
assert.ok(weekdaysOnly.includes('2026-12-05: tidak dijadwalkan'));
assert.ok(weekdaysOnly.includes('2026-12-08: tidak tercatat'));
assert.ok(weekdaysOnly.includes('2026-12-09: tercatat'));

// Dispensasi hanya membebaskan aktivitas yang memakai dispensasi; tanggal tercatat tetap menang.
const exempt = context.renderLedgerPast({ recorded_dates: [], allowed_weekdays: [], menstruation_exempt: true }, days);
assert.ok(exempt.includes('2026-12-07: dibebaskan dispensasi'));
const notExempt = context.renderLedgerPast({ recorded_dates: [], allowed_weekdays: [], menstruation_exempt: false }, days);
assert.ok(notExempt.includes('2026-12-07: tidak tercatat'));

// Kepala lembar: label hari mengikuti kolom, tanggal yang dibuka diberi kolom sendiri.
const head = context.renderLedgerHead(days);
assert.ok(head.includes('aria-hidden="true"'));
assert.equal((head.match(/class="ledger-cell"/g) ?? []).length, 6);
assert.ok(head.includes('<span class="ledger-today">Kam<b>10</b></span>'));

console.log('personal-ledger ok');

// Nama kelompok yang sudah diawali "Kelompok" tidak diberi awalan kedua.
const teamContext = {};
vm.runInNewContext(slice('function teamDisplayName(', 'function dashboardNotice('), teamContext);
assert.equal(teamContext.teamDisplayName('Kelompok A1'), 'Kelompok A1');
assert.equal(teamContext.teamDisplayName('kelompok b'), 'kelompok b');
assert.equal(teamContext.teamDisplayName('A1'), 'Kelompok A1');
assert.equal(teamContext.teamDisplayName('Kelompoknya'), 'Kelompok Kelompoknya');
console.log('team-display ok');
