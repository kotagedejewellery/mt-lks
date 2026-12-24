// Logo kop PDF: Admin mengunggah logo baru (POST) atau mengembalikan logo bawaan (DELETE) per slot.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(require('node:path').join(__dirname, '../app.js'), 'utf8').replace(/\r\n/g, '\n');
const start = source.indexOf('async function submitDocumentLogoForm(');
const code = source.slice(start, source.indexOf('\nasync function submitBulkChecklistForm(', start));
assert.ok(start >= 0 && code.length > 0);

function run({ file = null, restore = false, ok = true, target, prepare = async (input) => ({ prepared: input }) }) {
  const calls = { fetch: [], errors: [], toasts: [], reloads: [], closed: false };
  const dialog = { dataset: { returnView: 'documents' }, close() { calls.closed = true; } };
  const form = {
    elements: { logo: { files: file ? [file] : [] }, remove_logo: { checked: restore }, slot: { value: target === undefined ? 'institution' : 'partner' }, ...(target === undefined ? {} : { target: { value: target } }) },
    closest: () => dialog,
  };
  const context = {
    apiBase: '/api/lks', csrfToken: 'token', documentSignatoriesData: [], documentBrandSignatoriesData: [{ id: 'b1', name: 'SportiID' }, { id: 'b2', name: 'Brand B' }],
    FormData: class { constructor() { this.entries = []; } append(key, value) { this.entries.push([key, value]); } },
    prepareDepartmentLogo: prepare,
    setFormError: (_form, message) => { if (message) calls.errors.push(message); },
    setFormBusy() {},
    showToast: (message) => calls.toasts.push(message),
    apiFormError: async () => new Error('Logo ditolak server.'),
    loadAdminView: (view) => calls.reloads.push(view),
    fetch: async (url, options) => { calls.fetch.push({ url, ...options }); return { ok }; },
  };
  vm.runInNewContext(`${code}\nresult = submitDocumentLogoForm(form);`, Object.assign(context, { form }));
  return context.result.then(() => ({ calls, context }));
}

(async () => {
  // Tanpa file dan tanpa pilihan kembali ke bawaan: tidak ada request.
  let { calls } = await run({});
  assert.equal(calls.fetch.length, 0);
  assert.deepEqual(calls.errors, ['Pilih file logo baru terlebih dahulu.']);

  // File baru diperkecil dulu, lalu dikirim sebagai multipart ke slot yang dipilih.
  ({ calls } = await run({ file: { name: 'lembaga.png' } }));
  assert.equal(calls.fetch.length, 1);
  assert.equal(calls.fetch[0].url, '/api/lks/admin/document-logos/institution');
  assert.equal(calls.fetch[0].method, 'POST');
  assert.deepEqual(calls.fetch[0].body.entries, [['logo', { prepared: { name: 'lembaga.png' } }]]);
  assert.equal(calls.fetch[0].headers['X-CSRF-TOKEN'], 'token');
  assert.ok(calls.closed);
  assert.deepEqual(calls.reloads, ['documents']);

  // File yang ditolak di browser tidak dikirim.
  ({ calls } = await run({ file: { name: 'besar.png' }, prepare: async () => { throw new Error('Ukuran file logo maksimal 10 MB.'); } }));
  assert.equal(calls.fetch.length, 0);
  assert.deepEqual(calls.errors, ['Ukuran file logo maksimal 10 MB.']);

  // Kembali ke logo bawaan memakai DELETE.
  ({ calls } = await run({ restore: true }));
  assert.equal(calls.fetch[0].method, 'DELETE');
  assert.deepEqual(calls.toasts, ['Logo bawaan dipakai kembali']);

  // Penolakan server tetap di dialog dengan pesannya.
  ({ calls } = await run({ file: { name: 'a.png' }, ok: false }));
  assert.equal(calls.closed, false);
  assert.deepEqual(calls.errors, ['Logo ditolak server.']);

  // Brand lebih dari satu: logo mitra khusus brand dikirim ke endpoint brand tersebut.
  ({ calls } = await run({ file: { name: 'mitra.png' }, target: 'b1' }));
  assert.equal(calls.fetch[0].url, '/api/lks/admin/departments/b1/partner-logo');
  assert.equal(calls.fetch[0].method, 'POST');
  assert.deepEqual(calls.toasts, ['Logo mitra SportiID tersimpan']);

  // Brand kembali mengikuti logo mitra pusat.
  ({ calls } = await run({ restore: true, target: 'b1' }));
  assert.equal(calls.fetch[0].url, '/api/lks/admin/departments/b1/partner-logo');
  assert.equal(calls.fetch[0].method, 'DELETE');
  assert.deepEqual(calls.toasts, ['SportiID kembali memakai logo mitra pusat']);

  // Pilihan "Semua brand" tetap mengganti logo mitra pusat.
  ({ calls } = await run({ file: { name: 'pusat.png' }, target: '' }));
  assert.equal(calls.fetch[0].url, '/api/lks/admin/document-logos/partner');

  console.log('document-logo: ok');
})().catch((error) => { console.error(error); process.exit(1); });
