SISTEM INFORMASI MANAJEMEN KENDARAAN DINAS
PHP Native + MySQL + Bootstrap 5

CARA INSTALASI (XAMPP)
1. Ekstrak folder sim_kendaraan_dinas ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file database.sql.
5. Pastikan konfigurasi database di config/database.php sesuai:
   host=localhost, db=sim_kendaraan_dinas, user=root, password kosong (default XAMPP).
6. Buka http://localhost/sim_kendaraan_dinas

LOGIN AWAL
Username: admin
Password: password

MODUL
- Dashboard statistik kendaraan, PNS, dan Perangkat Daerah
- CRUD Kendaraan Dinas
- CRUD PNS Penanggung Jawab
- CRUD Perangkat Daerah
- Pencarian data
- Laporan kendaraan dan cetak / simpan PDF melalui browser

CATATAN PENTING
- Segera ganti password administrator sebelum aplikasi digunakan.
- Untuk pemakaian produksi, aktifkan HTTPS, buat backup database rutin,
  batasi akses administrator, dan lakukan audit keamanan.
- Modul ini merupakan starter aplikasi. Sesuaikan format NIP, kode PD,
  kebijakan inventaris, dan format laporan dengan ketentuan pemerintah daerah.
- Kolom nomor rangka, nomor mesin, dan BPKB bersifat opsional.


SISEM INI DI BANGUN DAN DI BANTU MENGGUNAKAN AI DAN CHATGPT