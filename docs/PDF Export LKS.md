# Ekspor PDF LKS

## Akses dan preview

- Santri Karya dan Leader dapat membuka **Preview PDF LKS** miliknya sendiri dari **LKS Saya**, lalu mengunduhnya dari dialog preview.
- Admin dapat membuka preview **Rekap PDF** dari halaman **Laporan Periode** serta preview PDF individu dari baris peserta pada **Rekap**, lalu mengunduhnya dari dialog yang sama.
- Dokumen hanya tersedia untuk periode aktif atau periode tertutup. Semua nilai dihitung dari snapshot periode yang sama dengan rekap aplikasi.
- Pada laporan periode, Admin dapat memilih rekap seluruh organisasi, satu departemen dari snapshot periode, seluruh peserta Leader, atau peringkat Staff Ikhwan dan Akhwat. Rekap departemen memuat nilai aktivitas, total, predikat, dan rekomendasi peserta; rincian aktivitas dibagi menjadi kelompok kolom agar laporan panjang tetap terbaca. Rekap Leader menampilkan nilai individu dan rata-rata kelompok bila tersedia, dengan urutan mengikuti pilihan pada laporan. Peringkat hanya memuat Staff, dengan maksimal tiga teratas dan terbawah tanpa pengulangan saat peserta sedikit.
- Dokumen periode aktif diberi label capaian sementara; periode tertutup diberi label hasil akhir. Peserta yang dikecualikan dari laporan tidak disertakan.
- Preview dan unduhan memakai satu file PDF hasil ekspor yang sama. Hak akses dan endpoint ekspor tidak berubah.
- Bila sesi pengguna berakhir atau respons bukan PDF, preview menampilkan pesan pemulihan; pengguna perlu masuk kembali bila sesi telah habis.

## Dokumen dan verifikasi QR

Header PDF LKS individu memakai logo lembaga secara utuh di kiri (bawaan Yayasan Riyadhul Jannah Indonesia) dan logo mitra secara utuh di kanan (bawaan Kotagede Jewellery). Admin dapat mengganti keduanya di **Dokumen dan verifikasi**, dan logo mitra dapat diatur khusus per brand (brand tanpa logo khusus memakai logo mitra pusat); PDF selalu memakai logo terbaru, dan logo lembaga juga dipakai pada semua rekap PDF serta ikut masuk fingerprint verifikasi rekap. Di tengah tercantum judul **Lembar Kendali Spiritual** dan **Program Mentoring Spiritual** (dua baris), dengan **Yayasan Riyadhul Jannah Indonesia** di bawahnya, lalu logo (bila ada) dan nama brand peserta. PDF rekap per brand menampilkan logo brand di kanan atas; hash logo brand ikut masuk fingerprint verifikasi hanya bila logo tersedia. Rentang periode tetap tersedia pada data identitas dokumen agar header tetap ringkas dan PDF tetap satu halaman.

Tampilan PDF mengikuti arah visual Buku Mutaba'ah: tinta indigo `#1f2a55` untuk teks dan garis, `#4f5a7a` untuk label, garis tabel `#dce1ec`/`#c3cadb`, kepala tabel `#e8ecf7`, dan status **Belum tuntas** berwarna `#a8322a`. Nama organisasi tidak lagi ditulis kapital berjarak, dan baris keterangan memakai koma atau titik, bukan titik tengah. Perubahan ini hanya gaya; tata letak, ukuran kertas, dan sidik jari verifikasi tidak berubah.

PDF individu mencantumkan identitas pejabat berikut:

| Urutan | Label | Jabatan |
| --- | --- | --- |
| 1 | Disetujui oleh | General Manager |
| 2 | Diketahui oleh | Kabid. Pengembangan Spiritual |
| 3 | Diterima oleh | Santri Karya |

Leader Tim ditampilkan sebagai data identitas, bukan penandatangan dokumen. PDF rekap Admin mencantumkan identitas dua pejabat.

Pada setiap baris peserta, PDF rekap Admin juga mencantumkan kategori LKS (Reguler atau Magang) dan ambang nilai aktual peserta (termasuk ambang khusus brand) agar status Tuntas dapat ditelusuri.

Bila peserta periode berasal dari lebih dari satu brand, PDF rekap organisasi dan PDF peringkat Mentee menampilkan peringkat terpisah per brand dengan judul brand. Periode satu brand tetap memakai tata letak dan sidik jari verifikasi lama, sehingga kode verifikasi rekap yang sudah terbit tidak berubah. Rekap periode beberapa brand yang diunduh ulang mendapat kode verifikasi baru karena isi peringkatnya berubah.

Admin mengelola **nama dan jabatan** pejabat dari **Pengaturan → Dokumen & Verifikasi**. Tidak ada unggahan gambar TTD. Saat periode diaktifkan, sistem menyimpan snapshot nama dan jabatan yang berlaku; perubahan setelahnya hanya berlaku pada periode berikutnya.

Setiap brand dapat memiliki pejabat sendiri untuk kedua jabatan, termasuk sebutan jabatannya (misalnya Owner atau Direktur). Jabatan yang tidak diatur khusus mengikuti pejabat pusat. PDF individu memakai pejabat brand peserta menurut snapshot periode, sedangkan PDF dan Excel rekap brand memakai pejabat brand tersebut. Rekap seluruh organisasi, rekap Mentor, dan peringkat Mentee ditandatangani pejabat pusat. Snapshot pejabat tiap brand disimpan saat aktivasi; periode yang diaktifkan sebelum fitur ini tetap memakai snapshot pejabat pusat sehingga dokumen dan sidik jari verifikasinya tidak berubah.

PDF individu dari periode tertutup memuat QR verifikasi. Saat PDF tersebut pertama kali dibuat, sistem menerbitkan satu rekam verifikasi untuk kombinasi peserta dan periode; preview dan unduhan berikutnya memakai rekam yang sama. QR mengarah ke halaman publik yang menyatakan dokumen diterbitkan oleh sistem tanpa menampilkan identitas peserta atau nilai LKS.

QR verifikasi menunjukkan asal dokumen dari sistem, bukan tanda tangan elektronik tersertifikasi.

## Rekomendasi otomatis

Rekomendasi memakai hasil kalkulator nilai yang sama untuk LKS Saya, rekap, dan PDF.

- Tanpa checklist: ajakan memulai pencatatan harian.
- Belum tuntas: nilai saat ini, selisih menuju ambang peserta berdasarkan jabatan dan kategori LKS, serta maksimal tiga aktivitas prioritas.
- Tuntas tetapi masih ada aktivitas di bawah batas minimal: arahan menjaga konsistensi pada aktivitas tersebut.
- Seluruh aktivitas tuntas: apresiasi dan arahan mempertahankan konsistensi.

Selama periode aktif, rekomendasi diperbarui dari checklist. Saat periode ditutup, rekomendasi akhir disimpan pada snapshot peserta agar riwayat dan PDF berikutnya tetap sama.

PDF rekap semua cakupan pada periode tertutup memiliki QR bukti penerbitan dan kode di area pengesahan. QR yang sama muncul pada dua pejabat dan membuka halaman publik dengan jenis rekap, periode, kode, dan waktu penerbitan; tidak menampilkan peserta atau nilai. Rekap dengan isi berubah memiliki rekam berbeda, sedangkan rekam lama tetap menunjukkan penerbitan terdahulu. Periode aktif tidak memiliki QR. QR tidak membuktikan isi PDF tidak diubah maupun menjadi tanda tangan elektronik tersertifikasi.

Halaman QR menyatakan bila rekap pada cakupan yang sama diterbitkan kemudian; ini hanya perbandingan penerbitan, bukan jaminan data terkini. Rekam lama yang tidak memiliki identitas cakupan ditandai belum dapat dibandingkan. Perubahan logo menghasilkan fingerprint baru, dan waktu penerbitan ditampilkan dalam WIB.
