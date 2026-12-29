const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to));
const context = { viewer: { identity: { oversees_department: false } }, todayIso: () => '2026-12-29' };
vm.runInNewContext(slice('function mentorScope(', '\nfunction renderRoleTrend('), context);
vm.runInNewContext(slice('function syncMagangJobLevel(', '\ndocument.addEventListener(\'change\', (event) => {\n  if (!event.target.matches(\'[data-admin-form="santri"] [name="employment_started_on"]'), context);

assert.equal(context.mentorScope().noun, 'kelompok');
context.viewer.identity.oversees_department = true;
assert.equal(context.mentorScope().noun, 'brand');
assert.ok(!context.brandOversightField().includes(' checked'));
assert.ok(context.brandOversightField(true).includes(' checked'));

const form = (startedOn, role) => {
  const parts = {
    '[name="employment_started_on"]': { value: startedOn },
    '[name="level"]': { value: role },
    '[data-magang-leader-note]': { textContent: '' },
    '[data-brand-oversight]': { hidden: true },
  };
  return { parts, querySelector: (selector) => parts[selector] ?? null };
};
const early = form('2026-12-01', 'leader');
context.syncMagangJobLevel(early);
assert.equal(early.parts['[name="level"]'].value, 'leader', 'Tahap Awal tetap boleh menjadi Mentor');
assert.ok(early.parts['[data-magang-leader-note]'].textContent.includes('ambang Mentor'));
assert.equal(early.parts['[data-brand-oversight]'].hidden, false);
const mentee = form('2026-12-01', 'staff');
context.syncMagangJobLevel(mentee);
assert.equal(mentee.parts['[data-brand-oversight]'].hidden, true);
// Kelola kelompok harus menyimpan nama asli, bukan label gabungan "Brand — Kelompok".
assert.ok(source.includes('Nama kelompok<input name="name" maxlength="100" value="${escapeHtml(selectedTeam.team_name)}"'));
console.log('mentor access: ok');
