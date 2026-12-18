CREATE DATABASE IF NOT EXISTS sim_kendaraan_dinas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sim_kendaraan_dinas;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE perangkat_daerah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_pd VARCHAR(30) NOT NULL UNIQUE,
  nama_pd VARCHAR(150) NOT NULL,
  kepala_pd VARCHAR(120) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  telepon VARCHAR(30) DEFAULT NULL,
  keterangan TEXT DEFAULT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  nip VARCHAR(30) NOT NULL UNIQUE,
  jabatan VARCHAR(120) DEFAULT NULL,
  pangkat VARCHAR(80) DEFAULT NULL,
  golongan VARCHAR(20) DEFAULT NULL,
  pd_id INT DEFAULT NULL,
  no_hp VARCHAR(30) DEFAULT NULL,
  status_pegawai ENUM('Aktif','Tidak Aktif') NOT NULL DEFAULT 'Aktif',
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pns_pd FOREIGN KEY (pd_id) REFERENCES perangkat_daerah(id) ON DELETE SET NULL
);

CREATE TABLE kendaraan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_polisi VARCHAR(20) NOT NULL UNIQUE,
  merk VARCHAR(80) NOT NULL,
  model VARCHAR(100) DEFAULT NULL,
  tahun_produksi YEAR DEFAULT NULL,
  warna VARCHAR(40) DEFAULT NULL,
  nomor_rangka VARCHAR(80) DEFAULT NULL,
  nomor_mesin VARCHAR(80) DEFAULT NULL,
  nomor_bpkb VARCHAR(80) DEFAULT NULL,
  kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  status_penggunaan ENUM('Digunakan','Tidak Digunakan') NOT NULL DEFAULT 'Digunakan',
  pd_id INT DEFAULT NULL,
  pns_id INT DEFAULT NULL,
  keterangan TEXT DEFAULT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_kendaraan_pd FOREIGN KEY (pd_id) REFERENCES perangkat_daerah(id) ON DELETE SET NULL,
  CONSTRAINT fk_kendaraan_pns FOREIGN KEY (pns_id) REFERENCES pns(id) ON DELETE SET NULL
);

-- Login awal: admin / password
-- Hash password dibuat oleh PHP password_hash untuk kompatibilitas.
INSERT INTO admins (nama, username, password)
VALUES ('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.heWG/igi.');
