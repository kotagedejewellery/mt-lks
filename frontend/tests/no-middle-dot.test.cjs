// MT LKS: teks antarmuka tidak memakai "·" sebagai pemisah meta (aturan desain DESIGN.md).
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
for (const file of ['app.js', 'index.html']) {
  const text = fs.readFileSync(path.join(__dirname, '..', file), 'utf8');
  const lines = text.split(/\r?\n/).map((line, index) => [index + 1, line]).filter(([, line]) => line.includes('·'));
  assert.equal(lines.length, 0, `${file} masih memakai "·" pada baris ${lines.map(([n]) => n).join(', ')}`);
}
console.log('no-middle-dot ok');
