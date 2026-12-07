CREATE DATABASE permohonan_db;

USE permohonan_db;

CREATE TABLE permohonan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_ic VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefon VARCHAR(20) NOT NULL,
    program VARCHAR(100) NOT NULL,
    institusi VARCHAR(100) NOT NULL,
    tarikh_permohonan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);