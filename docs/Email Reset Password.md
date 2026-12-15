# Panduan Resend untuk Email Reset Password

Fitur **Lupa password?** memakai Laravel Fortify. Pengguna meminta tautan melalui `/forgot-password`, lalu menerima tautan sekali pakai untuk menetapkan password baru. Token berlaku 60 menit. Permintaan baru untuk email yang sama dibatasi satu kali per 60 detik, dan satu alamat IP dibatasi lima permintaan per menit.

Email dikirim oleh `App\Notifications\ResetPasswordNotification` dengan template `resources/views/mail/reset-password.blade.php` (HTML) dan `reset-password-text.blade.php` (teks biasa). Subjeknya **Atur ulang password MT LKS** dan nama **MT LKS** tertulis tetap di template, jadi tidak bergantung pada `APP_NAME`.

Pengiriman memakai SMTP Resend tanpa package tambahan. Bila Resend menolak atau koneksi gagal, pengguna tetap melihat pesan umum yang sama dan tidak ada halaman error. Audit mencatat permintaan dengan `delivery: failed`, dan form peserta di Admin menampilkan bahwa permintaan terakhir gagal dikirim.

## Persiapan di Resend

1. Buat akun di [resend.com](https://resend.com).
2. Buka **Domains → Add Domain** dan tambahkan domain pengirim, misalnya `domain-anda.id`. Resend akan menampilkan record DNS.
3. Tambahkan record tersebut di pengelola DNS domain:
   - **DKIM**: record `TXT` `resend._domainkey`.
   - **SPF**: record `MX` dan `TXT` pada subdomain `send`.
   - **DMARC** (dianjurkan): record `TXT` `_dmarc` dengan nilai awal `v=DMARC1; p=none;`.
4. Tunggu hingga status domain di Resend menjadi **Verified**.
5. Buka **API Keys → Create API Key**. Pilih permission **Sending access** dan batasi ke domain tadi. Salin key yang diawali `re_`; key hanya ditampilkan sekali.

API key hanya boleh disimpan di `backend/.env` server. Jangan memasukkannya ke `.env.example`, `compose.yml`, atau repository.

## Konfigurasi production

Di VPS, ubah bagian berikut pada `backend/.env`:

```dotenv
APP_NAME="MT LKS"
APP_URL=https://lks.domain-anda.id

MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=re_API_KEY_DARI_RESEND
MAIL_FROM_ADDRESS=no-reply@domain-anda.id
MAIL_FROM_NAME="MT LKS"
```

- `MAIL_USERNAME` memang bernilai tetap `resend`; API key diisikan sebagai `MAIL_PASSWORD`.
- `MAIL_FROM_ADDRESS` harus memakai domain yang sudah **Verified** di Resend.
- Bila port `587` diblokir VPS, gunakan `MAIL_PORT=2587`. Untuk TLS implisit, gunakan `MAIL_PORT=465` (atau `2465`) dengan `MAIL_SCHEME=smtps`.
- Hapus nilai Brevo lama (`smtp-relay.brevo.com` dan SMTP key Brevo) dari `.env`.

Untuk memeriksa apakah port dapat dijangkau dari VPS:

```bash
nc -vz smtp.resend.com 587
```

## Terapkan dan verifikasi

Setelah `backend/.env` diperbarui, jalankan dari direktori proyek di VPS (`/opt/apps/sistem-mt-lks`):

```bash
docker compose -p mt-lks exec -T app php artisan optimize:clear
```

Lalu buka halaman login, pilih **Lupa password?**, masukkan email akun yang aktif, dan pastikan:

1. Email bersubjek **Atur ulang password MT LKS** masuk dari alamat `MAIL_FROM_ADDRESS`.
2. Tautan mengarah ke domain HTTPS pada `APP_URL`.
3. Password baru dapat dipakai untuk login.
4. Di Resend, menu **Emails** menampilkan email tersebut dengan status **Delivered**.

Bila email tidak masuk, buka form peserta di Admin. Keterangan **gagal dikirim** berarti server tidak dapat menyerahkan email ke Resend: periksa `MAIL_*`, port, dan status domain. Detail error ada di `storage/logs/laravel.log`. Bila keterangan menyebut email diteruskan, periksa status pengirimannya di menu **Emails** Resend.

`MAIL_MAILER=log` hanya tepat untuk lokal: email ditulis ke log dan tidak dikirim ke inbox. Alur ini tidak memerlukan migrasi atau worker queue.
