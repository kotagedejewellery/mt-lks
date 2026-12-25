// Aktivitas, ambang, dan peringkat per brand pada antarmuka Admin dan rekap.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');

function slice(startMarker, endMarker) {
  const start = source.indexOf(startMarker);
  const end = source.indexOf(endMarker, start);
  assert.ok(start >= 0 && end > start, `potongan ${startMarker} tidak ditemukan`);
  return source.slice(start, end);
}

const brandCode = slice('function lksBrandOptions(', '\nfunction magangAudiencePicker(');
const rankingCode = slice('function renderParticipantRankings(', '\nfunction departmentReportGroups(');
const matrixCode = slice('function annualMatrixHasSeveralBrands(', '\nfunction renderRoleDashboard(');

function input(attributes) {
  return { ...attributes, dataset: attributes.dataset ?? {} };
}

function thresholdRow(id, values) {
  const inputs = Object.entries(values).map(([key, value]) => input({ value, dataset: { thresholdKey: key } }));
  return { dataset: { brandThreshold: id }, querySelectorAll: () => inputs };
}

const brands = [{ id: 'b1', name: 'SportiID' }, { id: 'b2', name: 'Brand Kedua' }];
const context = {
  organizationData: { department_options: brands },
  escapeHtml: (value) => String(value ?? ''),
  percentage: (value) => `${value}%`,
  lksCategoryLabel: () => 'Tahap Lanjutan',
  lksCategory: () => 'regular',
  participantStatus: () => 'tuntas',
};
vm.runInNewContext(`${brandCode}\n${rankingCode}\n${matrixCode}\nthis.api = { brandScopeLabel, brandPicker, brandPickerValue, brandThresholdPayload, renderBrandParticipantRankings, renderAdminAnnualMatrix };`, context);
const { api } = context;

// Label brand: kosong berarti semua brand.
assert.equal(api.brandScopeLabel(null), 'Semua brand');
assert.equal(api.brandScopeLabel(['b2']), 'Brand Kedua');

// Pemilih brand muncul bila ada lebih dari satu brand; tanpa pemilih, nilai tidak dikirim.
assert.match(api.brandPicker(['b1'], 'default_applicable_department_ids'), /value="b1" checked/);
assert.equal(api.brandPickerValue({ querySelector: () => null }, 'applicable_department_ids'), undefined);
context.organizationData = { department_options: [brands[0]] };
assert.equal(api.brandPicker([], 'applicable_department_ids'), '');
context.organizationData = { department_options: brands };

// Baris ambang brand: kosong dilewati, kolom yang dikosongkan sebagian memakai ambang periode.
const form = { querySelectorAll: () => [
  thresholdRow('b1', { final_passing_threshold: '80', staff_passing_threshold: '', magang_passing_threshold: '50' }),
  thresholdRow('b2', { final_passing_threshold: '', staff_passing_threshold: '', magang_passing_threshold: '' }),
] };
assert.deepEqual(
  JSON.parse(JSON.stringify(api.brandThresholdPayload(form, { final_passing_threshold: '90', staff_passing_threshold: '85', magang_passing_threshold: '75' }))),
  [{ department_id: 'b1', final_passing_threshold: 80, staff_passing_threshold: 85, magang_passing_threshold: 50 }],
);
assert.equal(api.brandThresholdPayload({ querySelectorAll: () => [] }, {}), undefined);

// Peringkat: satu brand tampil seperti sebelumnya, beberapa brand dipisah dengan judul brand.
const ranking = (name) => ({ ikhwan: { participant_count: 1, highest: [{ participant_id: name, name, final_percentage: 90, gender: 'ikhwan' }], lowest: [] }, akhwat: { participant_count: 0, highest: [], lowest: [] } });
const single = api.renderBrandParticipantRankings([{ department: 'SportiID', rankings: ranking('Ali') }], {});
assert.doesNotMatch(single, /report-brand-rankings/);
assert.match(single, /Ali/);
const multiple = api.renderBrandParticipantRankings([{ department: 'SportiID', rankings: ranking('Ali') }, { department: 'Brand Kedua', rankings: ranking('Citra') }], {});
assert.equal((multiple.match(/class="report-brand-rankings"/g) ?? []).length, 2);
assert.match(multiple, /Peringkat Mentee Brand Kedua<\/h3>/);
assert.match(multiple, /<h4>1 capaian Mentee Ikhwan tertinggi<\/h4>/);

// Peringkat tahunan: baris peserta dikelompokkan per brand terakhir bila lebih dari satu brand.
const period = { id: 'p1', name: 'November 2026' };
const row = (name, department, rank) => ({ name, department, cells: { p1: 90 }, average_percentage: 90, period_count: 1, rank });
Object.assign(context, { adminAnnualMatrixTab: 'ikhwan', adminAnnualMatrixSearch: '' });
context.adminAnnualMatrix = { periods: [period], groups: { ikhwan: [row('Ali', 'Brand A', 1), row('Budi', 'Brand A', 2), row('Citra', 'Brand B', 1)], department: [row('Brand A', null, 1)] } };
let matrixHtml = api.renderAdminAnnualMatrix();
assert.equal((matrixHtml.match(/class="admin-annual-matrix-brand"/g) ?? []).length, 2);
assert.match(matrixHtml, /Peringkat dalam brand/);
context.adminAnnualMatrix.groups.ikhwan = [row('Ali', 'Brand A', 1), row('Budi', 'Brand A', 2)];
matrixHtml = api.renderAdminAnnualMatrix();
assert.doesNotMatch(matrixHtml, /admin-annual-matrix-brand/);
assert.match(matrixHtml, /Peringkat rata-rata/);
context.adminAnnualMatrixTab = 'department';
assert.doesNotMatch(api.renderAdminAnnualMatrix(), /admin-annual-matrix-brand/);

console.log('brand-scope ok');
