// Logo brand: browser memperkecil gambar besar sebelum unggah agar tetap di bawah batas server (1 MB, 3000 px).
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const slice = (from, to) => source.slice(source.indexOf(from), source.indexOf(to));
const context = {};
vm.runInNewContext(slice('// Logo brand: rencana perkecil sebelum unggah', '// Akhir rencana logo brand'), context);
const plan = (input) => JSON.parse(JSON.stringify(context.departmentLogoPlan(input)));
const MB = 1024 * 1024;

// Hanya PNG atau JPG; SVG ditolak karena dapat membawa skrip.
assert.deepEqual(plan({ type: 'image/svg+xml', size: 1000 }), { error: 'Logo harus berupa PNG atau JPG.' });
assert.deepEqual(plan({ type: 'image/webp', size: 1000 }), { error: 'Logo harus berupa PNG atau JPG.' });

// File asli boleh sampai 10 MB; lebih dari itu ditolak sebelum dibaca.
assert.deepEqual(plan({ type: 'image/jpeg', size: 10 * MB + 1 }), { error: 'Ukuran file logo maksimal 10 MB.' });
assert.deepEqual(plan({ type: 'image/jpeg', size: 10 * MB }), { action: 'inspect' });

// Logo kecil dan ringan dikirim apa adanya.
assert.deepEqual(plan({ type: 'image/png', size: 300 * 1024, width: 1000, height: 400 }), { action: 'keep' });

// Sisi terpanjang di atas 1000 px diperkecil ke 1000 px dengan rasio tetap.
assert.deepEqual(plan({ type: 'image/png', size: 2 * MB, width: 2792, height: 2308 }), { action: 'resize', width: 1000, height: 827 });
assert.deepEqual(plan({ type: 'image/jpeg', size: 500 * 1024, width: 3000, height: 4000 }), { action: 'resize', width: 750, height: 1000 });
// Logo sangat pipih tidak pernah menjadi 0 px.
assert.deepEqual(plan({ type: 'image/png', size: 100, width: 5000, height: 2 }), { action: 'resize', width: 1000, height: 1 });

// Resolusi kecil tetapi file lebih dari 1 MB disimpan ulang pada ukuran yang sama.
assert.deepEqual(plan({ type: 'image/png', size: 1.5 * MB, width: 900, height: 900 }), { action: 'resize', width: 900, height: 900 });
assert.deepEqual(plan({ type: 'image/png', size: MB, width: 900, height: 900 }), { action: 'keep' });

console.log('department-logo: ok');
