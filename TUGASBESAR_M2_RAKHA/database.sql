CREATE DATABASE IF NOT EXISTS db_dosen;
USE db_dosen;

CREATE TABLE IF NOT EXISTS dosen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nidn VARCHAR(13) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    kepakaran VARCHAR(150) NOT NULL
);

INSERT INTO dosen (nidn, nama, jabatan, kepakaran) VALUES
('6767676767676', 'Wowok Gendut', 'Lektor Kepala', 'Sistem Basis Data');
