const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const fn = (name) => { const start = source.indexOf(`function ${name}(`); return source.slice(start, source.indexOf('\n}\n', start) + 2); };

// Hari ini mengikuti WIB, bukan UTC maupun zona perangkat.
const dayAt = (iso) => {
  class FixedDate extends Date { constructor(...args) { super(...(args.length ? args : [iso])); } }
  return vm.runInNewContext(`${fn('todayIso')}\ntodayIso()`, { Date: FixedDate, Intl, Object });
};
assert.equal(dayAt('2026-12-29T06:50:00+07:00'), '2026-12-29');
assert.equal(dayAt('2026-12-29T00:00:00+07:00'), '2026-12-29');
assert.equal(dayAt('2026-12-28T23:59:00+07:00'), '2026-12-28');
assert.equal(dayAt('2027-01-01T00:01:00+07:00'), '2027-01-01');
assert.ok(!source.includes('new Date().toISOString()'));

const context = {
  activePeriod: { recording_available: true, end_date: '2026-12-31' }, activeParticipant: { participation_start_date: '2026-12-23' },
  todayIso: () => '2026-12-29', formatDate: () => 'Kamis, 31 Desember 2026',
};
vm.runInNewContext(['dateInputValue', 'weekdayValues', 'ledgerHint'].map(fn).join('\n'), context);
const weekdays = [{ allowed_weekdays: [1, 2, 3, 4, 5] }];
assert.equal(context.ledgerHint(weekdays), 'Tanda "–" berarti amalan tidak dijadwalkan pada hari itu. Tanggal terjadwal yang terlewat bisa diisi lewat ikon kalender, paling lambat Kamis, 31 Desember 2026.');
assert.ok(!context.ledgerHint([{ allowed_weekdays: [] }]).includes('Tanda'));
context.activePeriod.recording_available = false;
assert.ok(!context.ledgerHint(weekdays).includes('ikon kalender'));
console.log('wib today: ok');
