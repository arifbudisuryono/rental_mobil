-- Struktur tabel untuk database db_rental, disusun dari kode aplikasi.
-- Tidak berisi data.

CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  nama_admin VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  foto VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE customer (
  id_customer INT AUTO_INCREMENT PRIMARY KEY,
  nama_customer VARCHAR(100) NOT NULL,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL,
  alamat VARCHAR(255) NULL,
  jns_kelamin VARCHAR(20) NULL,
  no_tlp VARCHAR(20) NULL,
  no_ktp VARCHAR(30) NULL,
  foto VARCHAR(255) NULL,
  role_id INT NOT NULL DEFAULT 2
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE mobil (
  id_mobil INT AUTO_INCREMENT PRIMARY KEY,
  nama_mobil VARCHAR(100) NOT NULL,
  tahun_mobil INT NULL,
  kapasitas_mobil INT NULL,
  harga_mobil INT NOT NULL DEFAULT 0,
  warna_mobil VARCHAR(50) NULL,
  bbm_mobil VARCHAR(50) NULL,
  plat_no_mobil VARCHAR(20) NULL,
  ac_mobil TINYINT NOT NULL DEFAULT 0,
  media_player_mobil TINYINT NOT NULL DEFAULT 0,
  denda_mobil INT NOT NULL DEFAULT 0,
  foto_mobil VARCHAR(255) NULL,
  status_mobil TINYINT NOT NULL DEFAULT 1,
  created_mobil VARCHAR(50) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE transaksi (
  id_rental INT AUTO_INCREMENT PRIMARY KEY,
  id_customer INT NOT NULL,
  id_mobil INT NOT NULL,
  tgl_rental DATE NOT NULL,
  tgl_kembali DATE NOT NULL,
  tgl_pengembalian DATE NULL,
  harga_mobil INT NOT NULL DEFAULT 0,
  denda_mobil INT NOT NULL DEFAULT 0,
  status_rental VARCHAR(20) NOT NULL DEFAULT 'Belum Selesai',
  status_pengembalian VARCHAR(20) NOT NULL DEFAULT 'Belum Kembali',
  status_pembayaran TINYINT NOT NULL DEFAULT 0,
  bukti_pembayaran VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
