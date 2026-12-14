CREATE DATABASE IF NOT EXISTS latihan1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE latihan1;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default user: admin / admin123
INSERT INTO users (username, password, nama, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin')
ON DUPLICATE KEY UPDATE username=username;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, isi) VALUES
('Pengenalan REST API dengan PHP', 'REST API memungkinkan pertukaran data dalam format JSON secara terstruktur antara client dan server.'),
('Menggunakan Fetch API di JavaScript', 'Fetch API menggantikan XMLHttpRequest untuk melakukan request HTTP asynchronous tanpa reload halaman.');
