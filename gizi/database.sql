CREATE DATABASE IF NOT EXISTS db_gizi;
USE db_gizi;

CREATE TABLE menu_makanan (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100)
);

CREATE TABLE kandungan_gizi (
    id_gizi INT AUTO_INCREMENT PRIMARY KEY,
    id_menu INT,
    kalori DECIMAL(10,2),
    protein DECIMAL(10,2),
    lemak DECIMAL(10,2),
    karbohidrat DECIMAL(10,2),
    CONSTRAINT fk_gizi_menu
    FOREIGN KEY (id_menu)
    REFERENCES menu_makanan(id_menu)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

INSERT INTO users
(nama, username, password, role)
VALUES
('Administrator', 'admin', 'admin123', 'admin');

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    role ENUM('admin','petugas','dapur','sekolah') DEFAULT 'admin'
);