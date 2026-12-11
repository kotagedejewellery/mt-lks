// Halaman Pengaturan: langkah persiapan periode pertama dihitung dari data tersimpan.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to));
const context = {};
vm.runInNewContext(slice('// Pengaturan: langkah persiapan', '// Akhir langkah persiapan'), context);
vm.runInNewContext(slice('// Kueri daftar Admin', '// Akhir kueri daftar Admin'), Object.assign(context, { URLSearchParams }));

const empty = { departments: 0, teams: 0, participants: 0, activities: 20, holidays: 0, calendarYear: 2026, signatoriesReady: 0, signatoriesTotal: 2, periods: 0, activePeriod: null };

// Data produksi kosong: belum berjalan, langkah berikutnya Struktur organisasi.
let setup = context.settingsSetup(empty);
assert.equal(setup.running, false);
assert.equal(setup.steps.map((step) => step.view).join(), ['organization', 'people', 'activities', 'calendar', 'documents', 'periods'].join());
assert.equal(setup.next, 'organization');
const byView = (result, view) => result.steps.find((step) => step.view === view);
assert.equal(byView(setup, 'organization').done, false);
assert.equal(byView(setup, 'organization').need, 'Belum ada brand dan kelompok.');
assert.equal(byView(setup, 'people').text, 'Tambahkan setelah kelompok tersedia.');
assert.equal(byView(setup, 'activities').done, true);
assert.equal(byView(setup, 'activities').text, '20 aktivitas master tersedia.');
assert.equal(byView(setup, 'calendar').optional, true);
assert.equal(byView(setup, 'calendar').text, '0 hari libur pada 2026.');
assert.equal(byView(setup, 'documents').need, 'Perlu dilengkapi:');
assert.equal(byView(setup, 'documents').text, '0 dari 2 identitas pejabat siap.');
assert.equal(byView(setup, 'periods').text, 'Belum ada periode. Buat dan aktifkan setelah langkah 1 sampai 5.');

// Brand ada tetapi kelompok belum: Struktur masih langkah berikutnya.
setup = context.settingsSetup({ ...empty, departments: 1 });
assert.equal(byView(setup, 'organization').need, 'Belum ada kelompok.');
assert.equal(setup.next, 'organization');

// Kalender opsional tidak pernah menjadi langkah berikutnya.
setup = context.settingsSetup({ ...empty, departments: 3, teams: 3, participants: 7, signatoriesReady: 2 });
assert.equal(byView(setup, 'calendar').done, false);
assert.equal(setup.next, 'periods');
assert.equal(byView(setup, 'documents').done, true);

// Periode tersimpan tetapi belum aktif.
setup = context.settingsSetup({ ...empty, departments: 3, teams: 3, participants: 7, signatoriesReady: 2, periods: 1 });
assert.equal(byView(setup, 'periods').text, '1 periode tersimpan, belum ada yang aktif.');
assert.equal(setup.running, false);

// Periode aktif: ringkasan berjalan, tidak ada langkah berikutnya.
setup = context.settingsSetup({ ...empty, departments: 3, teams: 3, participants: 7, activities: 11, holidays: 1, signatoriesReady: 2, periods: 1, activePeriod: 'Desember 2026' });
assert.equal(setup.running, true);
assert.equal(setup.next, null);
assert.equal(byView(setup, 'organization').text, '3 brand, 3 kelompok.');
assert.equal(byView(setup, 'people').text, '7 peserta terdaftar.');
assert.equal(byView(setup, 'periods').text, 'Desember 2026 berjalan, 1 periode tersimpan.');

// Judul: periode pertama hanya bila belum ada periode tersimpan.
assert.equal(context.settingsSetup(empty).title, 'Persiapan periode pertama');
assert.equal(context.settingsSetup({ ...empty, periods: 2 }).title, 'Persiapan periode berikutnya');

// Hitungan Pengaturan tidak ikut filter yang dipakai di halaman lain.
const filtered = { organization: { page: 3, search: 'brand x' }, people: { page: 2, search: 'budi', departmentId: 'd1', teamId: 't1', status: 'inactive', level: 'staff', category: 'magang', needsEmploymentStartedOn: true }, periods: { page: 2, search: 'jan' }, activities: { page: 2, search: 'dzikir' }, calendar: { year: 2025 } };
let query = context.adminListQuery('settings', filtered, 2026);
for (const key of ['organization_search', 'people_search', 'people_department_id', 'people_team_id', 'people_status', 'people_level', 'people_category', 'people_needs_employment_started_on', 'period_search', 'activity_search']) assert.equal(query.get(key), '', key);
assert.equal(query.get('people_page'), '1');
assert.equal(query.get('calendar_year'), '2026');
// Halaman daftar tetap memakai filternya sendiri.
query = context.adminListQuery('people', filtered, 2026);
assert.equal(query.get('people_search'), 'budi');
assert.equal(query.get('people_status'), 'inactive');
assert.equal(query.get('people_needs_employment_started_on'), '1');
assert.equal(query.get('calendar_year'), '2025');

console.log('settings-setup: ok');
