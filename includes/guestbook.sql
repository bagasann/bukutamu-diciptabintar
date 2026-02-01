CREATE DATABASE guestbook;
USE guestbook;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'operator') NOT NULL,
    nama VARCHAR(100),
    nip VARCHAR(50),
    jabatan VARCHAR(100),
    alamat TEXT,
    email VARCHAR(100),
    telepon VARCHAR(15),
    foto VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active'
);

CREATE TABLE tamu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    asal_instansi VARCHAR(100),
    keperluan TEXT,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan'),
    telepon VARCHAR(15),
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE log_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    login_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);