CREATE DATABASE IF NOT EXISTS db_aspirasi;
USE db_aspirasi;

CREATE TABLE admin (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50),
  password VARCHAR(50)
);

CREATE TABLE siswa (
  nis INT(10) PRIMARY KEY,
  kelas VARCHAR(10)
);

CREATE TABLE kategori (
  id_kategori INT(5) PRIMARY KEY AUTO_INCREMENT,
  ket_kategori VARCHAR(30)
);

CREATE TABLE aspirasi (
  id_aspirasi INT(5) PRIMARY KEY AUTO_INCREMENT,
  nis INT(10),
  id_kategori INT(5),
  lokasi VARCHAR(50),
  ket VARCHAR(50),
  status ENUM('Menunggu','Proses','Selesai') DEFAULT 'Menunggu',
  feedback TEXT,
  tgl DATE DEFAULT (CURDATE()),
  FOREIGN KEY (nis) REFERENCES siswa(nis),
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

INSERT INTO admin VALUES (1,'admin','admin123');
INSERT INTO siswa VALUES (1001,'X-A'),(1002,'X-B');
INSERT INTO kategori VALUES (1,'Kebersihan'),(2,'Fasilitas'),(3,'Keamanan');
