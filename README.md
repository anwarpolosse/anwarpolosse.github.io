# SPMB Digital — SMK Ma'arif NU 2 Karanglewas
## Tahun Pelajaran 2027/2028 | PHP + MySQL

Paket aplikasi meliputi landing page publik, formulir pendaftaran, nomor registrasi otomatis, cek status, kartu pendaftaran siap cetak/simpan PDF, dashboard admin, pengaturan periode/kontak/pengumuman, verifikasi status, akses dokumen khusus admin, dan ekspor CSV.

### Persyaratan
- PHP 8.1+ (PDO MySQL, Fileinfo, Sessions)
- MySQL 5.7+ / MariaDB 10.4+
- Apache atau Nginx
- HTTPS wajib saat digunakan melalui internet

### Instalasi XAMPP
1. Ekstrak folder ini ke `htdocs`.
2. Jalankan Apache dan MySQL.
3. Import `schema.sql` melalui phpMyAdmin.
4. Sesuaikan konfigurasi koneksi di `config.php`.
5. Pastikan `uploads/` dapat ditulisi oleh PHP.
6. Buka `http://localhost/spmb_smkmaarif_2027/`.
7. Buka `http://localhost/spmb_smkmaarif_2027/admin-setup.php` untuk membuat admin pertama.
8. Password admin minimal 12 karakter.
9. Setelah admin berhasil dibuat, hapus `admin-setup.php` dari server.
10. Login di `admin-login.php`; atur WhatsApp dan pengumuman di menu Pengaturan.

### Fitur admin
- Ringkasan jumlah pendaftar, pencarian, filter jurusan/status.
- Perubahan status Menunggu, Diverifikasi, Diterima, Tidak Diterima.
- Catatan verifikasi.
- Dokumen pendaftar hanya dapat dibuka setelah admin login.
- Ekspor CSV yang dapat dibuka di Microsoft Excel.
- Pengaturan buka/tutup pendaftaran, tanggal periode, kontak, dan pengumuman.

### Kartu pendaftaran
Calon murid membuka `kartu-pendaftaran.php`, memasukkan nomor pendaftaran dan NISN, lalu memilih **Cetak / Simpan PDF** pada browser. Ini menggunakan fitur print browser sehingga tidak membutuhkan library PDF eksternal.

### Sebelum go-live
- Ganti nomor WhatsApp contoh `6281234567890` melalui Dashboard Admin → Pengaturan.
- Masukkan logo resmi sekolah dan foto kegiatan sekolah yang mendapat izin publikasi.
- Verifikasi seluruh informasi resmi: jadwal, kuota, biaya, jalur seleksi, persyaratan, dan narahubung.
- Pastikan kebijakan privasi, dasar pemrosesan, akses petugas, masa simpan, dan prosedur penghapusan data telah ditetapkan sekolah.
- Gunakan HTTPS, backup database rutin, pembatasan akses server, dan password unik.
- Uji skenario pendaftaran ganda, upload file, pencarian, perubahan status, kartu, dan ekspor.
- Sesuaikan konfigurasi web server agar `config.php`, `schema.sql`, dan file setup tidak dapat diakses publik. File `.htaccess` membantu Apache; pada Nginx aturan deny perlu ditambahkan di konfigurasi server.

### Catatan
- Dokumen upload dibatasi 2 MB per file, format JPG/PNG/PDF.
- Nomor NIK, NISN, dan dokumen adalah data pribadi; batasi akses admin hanya kepada panitia yang berwenang.
- WhatsApp chat menggunakan tautan wa.me; belum merupakan integrasi WhatsApp Business API.
- Email/SMS gateway, QR code verifikasi, dan integrasi Dapodik belum disediakan.
- Pengumuman hasil seleksi publik perlu ditetapkan format dan kebijakan publikasinya; aplikasi ini menyediakan status individual melalui cek status.
