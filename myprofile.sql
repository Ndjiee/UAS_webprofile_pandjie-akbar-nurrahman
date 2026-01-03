CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(100) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS bahasa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_bahasa VARCHAR(100) NOT NULL,
    tingkat VARCHAR(50) NOT NULL,
    keterangan VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS piagam (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_piagam VARCHAR(150) NOT NULL,
    tahun VARCHAR(4) NOT NULL,
    penyelenggara VARCHAR(150),
    keterangan VARCHAR(255)
);

INSERT INTO users (username, password, nama_lengkap) VALUES
('pandjie', '12345', 'PANDJIE Akbar Nurahman');

INSERT INTO bahasa (nama_bahasa, tingkat, keterangan) VALUES
('SQL & Basis Data', 'Mahir', 'Menguasai perancangan basis data dan query SQL dasar-menengah'),
('PHP', 'Menengah', 'Pengembangan web backend sederhana'),
('JavaScript', 'Menengah', 'Interaksi di sisi client dan basic DOM'),
('HTML', 'Mahir', 'Struktur halaman web'),
('CSS', 'Menengah', 'Tampilan dan layout halaman web');

INSERT INTO piagam (nama_piagam, tahun, penyelenggara, keterangan) VALUES
('Sertifikat Pelatihan Basis Data', '2024', 'Universitas Dian Nuswantoro', 'Pelatihan dasar - lanjutan basis data'),
('Sertifikat Web Development Dasar', '2023', 'Bootcamp Internal Kampus', 'Belajar HTML, CSS, dan PHP dasar'),
('Piagam Keaktifan Organisasi Mahasiswa', '2023', 'BEM Fakultas Teknik Informatika', 'Aktif dalam kegiatan organisasi');
