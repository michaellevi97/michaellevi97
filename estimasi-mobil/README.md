# Estimasi Perbaikan Mobil (XAMPP, PHP, MySQL)

Aplikasi sederhana agar customer dapat upload foto kerusakan mobil untuk estimasi. Admin meninjau pengajuan, memberi estimasi, dan mengirim hasil ke WhatsApp (otomatis via WhatsApp Cloud API jika dikonfigurasi, atau tautan `wa.me` untuk diklik).

## Fitur
- Form pelanggan: nama, WhatsApp, detail mobil, deskripsi, unggah foto (JPG/PNG)
- Admin login sederhana
- Dashboard admin: daftar pengajuan
- Detail pengajuan: lihat foto, beri estimasi, kirim hasil via WhatsApp
- Menyimpan data ke MySQL

## Kebutuhan
- XAMPP (PHP 8+, MySQL)
- Browser

## Instalasi (Local XAMPP)
1. Salin folder ini `estimasi-mobil` ke direktori `htdocs` XAMPP.
   - Atau gunakan path ini sebagai panduan: `C:\xampp\htdocs\estimasi-mobil` (Windows) atau `/Applications/XAMPP/htdocs/estimasi-mobil` (macOS) atau `/opt/lampp/htdocs/estimasi-mobil` (Linux).
2. Buat database dan tabel:
   - Buka phpMyAdmin → Import → pilih file `database.sql` → jalankan.
   - Pastikan database bernama `estimasi_mobil` (default dalam file SQL).
3. Konfigurasi:
   - Buka `config.php` dan sesuaikan jika perlu:
     - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
     - Ubah `ADMIN_USERNAME` dan `ADMIN_PASSWORD`
     - (Opsional) Isi `WHATSAPP_TOKEN` dan `WHATSAPP_PHONE_ID` untuk mengaktifkan pengiriman otomatis via WhatsApp Cloud API.
4. Pastikan folder `uploads` dapat ditulisi oleh web server.

## Menjalankan
- Form pelanggan: `http://localhost/estimasi-mobil/public/`
- Admin panel: `http://localhost/estimasi-mobil/admin/login.php`
  - Default: user `admin`, password `admin123` (ubah di `config.php`).

## WhatsApp
- Jika `WHATSAPP_TOKEN` dan `WHATSAPP_PHONE_ID` dikosongkan, saat admin menyimpan estimasi akan diarahkan ke tautan `wa.me` yang membuka WhatsApp untuk mengirim pesan secara manual.
- Jika diisi dengan kredensial WhatsApp Cloud API (Facebook Graph API), sistem akan mencoba mengirim otomatis via API.
- Masukkan nomor pelanggan dengan format Indonesia biasa (misal 0812xxxx), sistem akan mengubahnya ke E.164 (62...).

## Catatan Keamanan
- Kredensial admin saat ini disimpan di `config.php`. Gantilah setelah instalasi.
- Eksekusi PHP dinonaktifkan di folder `uploads` via `.htaccess`.

## Struktur Folder
- `public/` — halaman pelanggan (form)
- `admin/` — panel admin
- `uploads/` — file foto yang diunggah
- `config.php` — konfigurasi aplikasi
- `helpers.php` — helper functions
- `database.sql` — skema database

## Lisensi
Gunakan bebas untuk kebutuhan internal/usaha Anda.