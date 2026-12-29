# MT LKS — Mentoring Spiritual

**MT LKS** adalah aplikasi web untuk mencatat, menghitung, dan merekap **Lembar Kendali Spiritual (LKS)** dalam Program Mentoring Spiritual Yayasan Riyadhul Jannah Indonesia bersama Kotagede Jewellery. Satu sistem melayani beberapa brand UMKM, dengan satu Admin pusat.

Sebelumnya, checklist ibadah harian dan rekapnya dikelola di Google Sheets. MT LKS memindahkan alur itu ke browser tanpa mengubah konsep LKS yang sudah berjalan. Peserta tetap mencentang amalan harian, lalu sistem menghitung nilai dan menyusun rekapnya secara otomatis.

Aplikasi dapat dibuka dari komputer maupun smartphone.

## Untuk siapa

| Pengguna | Yang dikerjakan di MT LKS |
|---|---|
| **Mentee** | Mencatat amalan harian, melihat capaian, nilai, dan status ketuntasan pribadi, serta membuka riwayat periode sebelumnya. |
| **Mentor** | Juga mencatat LKS miliknya sendiri, dan memantau capaian anggota kelompok yang dibimbingnya beserta rekap tahunan kelompok. Owner brand dapat diberi akses untuk melihat seluruh kelompok di brand-nya. |
| **Admin pusat** | Menyiapkan brand, kelompok, peserta, aktivitas, dan periode; memantau laporan seluruh organisasi; menerbitkan dokumen PDF dan Excel. |

Setiap orang hanya melihat data sesuai tanggung jawabnya: Mentee melihat datanya sendiri, Mentor melihat kelompoknya (atau seluruh kelompok di brand-nya bila diberi akses pantau brand), dan Admin melihat seluruh organisasi.

## Fitur utama

### Pencatatan harian
- Checklist amalan per tanggal yang cepat diisi, termasuk mencatat beberapa tanggal sekaligus.
- Pengingat di beranda bila hari ini belum ada amalan yang dicatat.
- Pencatatan mengikuti jadwal dan batas mingguan tiap aktivitas, misalnya puasa yang hanya berlaku pada hari tertentu.
- Dispensasi haid untuk peserta Akhwat. Dispensasi ini mengurangi target aktivitas tertentu tanpa menambah nilai, dan hanya terlihat oleh peserta yang bersangkutan dan Admin.

### Perhitungan otomatis
- Capaian setiap aktivitas dibandingkan dengan targetnya, lalu digabung menjadi **nilai akhir**, **predikat A–E**, dan status **Tuntas / Belum tuntas**.
- Ambang tuntas dibedakan menurut peran dan tahap. Bawaannya: Mentor 90%, Mentee Tahap Lanjutan 85%, dan Mentee Tahap Awal 75%.
- Peserta baru otomatis berada di **Tahap Awal** selama tiga bulan pertama sejak mulai mentoring, lalu pindah ke **Tahap Lanjutan**.
- Peserta yang bergabung di tengah periode mendapat target yang disesuaikan dengan sisa harinya.
- Rekomendasi singkat dan suportif yang menyebut paling banyak dua aktivitas yang perlu diperhatikan.

### Rekap dan laporan
- Rekap individu, kelompok, Mentor, Ikhwan dan Akhwat, serta brand.
- Grafik dan tren capaian antarperiode untuk brand, Mentor, gender, dan tahap mentoring.
- Laporan tahunan dari periode-periode yang sudah ditutup.
- Unduhan CSV untuk rekap tahunan.

### Dokumen resmi
- **PDF LKS individu** dengan kop lembaga, logo mitra, logo brand peserta, dan nama pejabat penandatangan.
- **PDF dan Excel rekap periode** untuk seluruh organisasi, per brand, Mentor, serta peringkat Mentee.
- **QR verifikasi** pada PDF periode yang sudah ditutup, sehingga siapa pun dapat memastikan dokumen benar diterbitkan oleh sistem.
- Admin dapat mengganti logo kop dokumen dan logo setiap brand, serta mengatur pejabat penandatangan pusat maupun khusus per brand.

### Pengelolaan oleh Admin
- Struktur organisasi berupa brand dan kelompok, termasuk logo brand.
- Data peserta, termasuk mengatur ulang password sementara dan menonaktifkan akun.
- Aktivitas beserta target, jadwal, dan aturan Tahap Awal maupun Tahap Lanjutan.
- Kalender hari libur.
- Siklus periode: draft, aktif, jeda pencatatan, dan tutup. Panduan **Persiapan periode** membantu menyiapkan periode pertama langkah demi langkah.
- Koreksi catatan, pengecualian peserta dari laporan, dan riwayat perubahan penting di audit log.

### Akun dan keamanan
- Login dengan email dan password. Fitur **Lupa password?** mengirim tautan reset melalui email.
- Password minimal delapan karakter, mengandung huruf besar dan kecil, angka, serta simbol.
- Periode yang sudah ditutup bersifat tetap, sehingga perubahan data master di kemudian hari tidak mengubah hasil lama.

## Cara kerja singkat

1. Admin menyiapkan brand, kelompok, peserta, aktivitas, dan pejabat dokumen.
2. Admin membuat periode (umumnya bulanan) lalu mengaktifkannya.
3. Peserta mencatat amalan setiap hari selama periode berjalan.
4. Mentor dan Admin memantau capaian sementara kapan saja.
5. Admin menutup periode. Hasilnya menjadi riwayat tetap dan dokumennya dapat diterbitkan dengan QR verifikasi.

## Istilah

MT LKS adalah turunan dari sistem LKS Santri Karya. Mekanismenya sama, hanya sebutannya yang berbeda:

| LKS Santri Karya | MT LKS |
|---|---|
| Santri Karya | Peserta |
| Staff | Mentee |
| Leader | Mentor |
| Departemen | Brand |
| Tim | Kelompok |
| Magang | Tahap Awal |
| Reguler | Tahap Lanjutan |

## Di luar cakupan

Versi ini sengaja fokus pada alur LKS. Gamifikasi, poin hadiah, fitur sosial, persetujuan bertingkat, notifikasi kompleks, AI, dan integrasi dengan sistem lain tidak termasuk.

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [PRODUCT.md](PRODUCT.md) | Ringkasan produk, pengguna, dan aturan bisnis |
| [docs/PRD.md](docs/PRD.md) | Kebutuhan produk lengkap |
| [docs/Panduan-Admin-Konfigurasi-LKS.md](docs/Panduan-Admin-Konfigurasi-LKS.md) | Panduan Admin menyiapkan LKS |
| [docs/LKS Formula Reference.md](docs/LKS%20Formula%20Reference.md) | Rujukan rumus dari spreadsheet lama |
| [docs/PDF Export LKS.md](docs/PDF%20Export%20LKS.md) | Isi dan aturan dokumen PDF |
| [DESIGN.md](DESIGN.md) | Arah desain tampilan |

Tim pengembang dapat mulai dari [docs/Architecture System.md](docs/Architecture%20System.md), [docs/Tech Stack.md](docs/Tech%20Stack.md), dan [AGENTS.md](AGENTS.md).
