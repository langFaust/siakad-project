-- ---------------------------------------------------------------------------
-- Data awal SIAKAD MVC
--
-- Akun demo:
--   admin@siakad.test / admin123  (admin)
--   guru@siakad.test  / guru123   (guru, terhubung ke G-001)
--   siswa@siakad.test / siswa123  (siswa, terhubung ke NIS 2024001)
-- ---------------------------------------------------------------------------

USE `siakad_mvc`;

SET NAMES utf8mb4;

INSERT INTO `jurusan` (`kode_jurusan`, `nama_jurusan`, `created_at`, `updated_at`) VALUES
('JUR-RPL', 'Rekayasa Perangkat Lunak', NOW(), NOW()),
('JUR-TKJ', 'Teknik Komputer dan Jaringan', NOW(), NOW()),
('JUR-DKV', 'Desain Komunikasi Visual', NOW(), NOW());

INSERT INTO `modul` (`kode_modul`, `nama_modul`, `created_at`, `updated_at`) VALUES
('MDL-WEB', 'Pemrograman Web', NOW(), NOW()),
('MDL-DB', 'Basis Data', NOW(), NOW()),
('MDL-JAR', 'Jaringan Komputer', NOW(), NOW());

INSERT INTO `guru` (`kode_guru`, `nama_guru`, `nip`, `jenis_kelamin`, `tanggal_lahir`, `created_at`, `updated_at`) VALUES
('G-001', 'Budi Santoso, S.Kom.', '198501012010011001', 'Laki-laki', '1985-01-01', NOW(), NOW()),
('G-002', 'Siti Aminah, S.Pd.', '198705122011012002', 'Perempuan', '1987-05-12', NOW(), NOW()),
('G-003', 'Ahmad Fauzi, S.Kom.', '199009232014031003', 'Laki-laki', '1990-09-23', NOW(), NOW());

INSERT INTO `kelas` (`kode_kelas`, `nama_kelas`, `tingkat`, `kode_jurusan`, `kode_guru`, `created_at`, `updated_at`) VALUES
('KLS-XII-RPL-1', 'XII RPL 1', 'XII', 'JUR-RPL', 'G-001', NOW(), NOW()),
('KLS-XI-TKJ-1', 'XI TKJ 1', 'XI', 'JUR-TKJ', 'G-002', NOW(), NOW()),
('KLS-X-DKV-1', 'X DKV 1', 'X', 'JUR-DKV', 'G-003', NOW(), NOW());

INSERT INTO `siswa` (`nis`, `nama`, `nisn`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `kode_kelas`, `created_at`, `updated_at`) VALUES
('2024001', 'Andi Pratama', '0012345601', 'Laki-laki', '2007-03-15', 'Jl. Merdeka No. 10, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024002', 'Bunga Lestari', '0012345602', 'Perempuan', '2007-06-22', 'Jl. Sudirman No. 25, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024003', 'Citra Dewi', '0012345603', 'Perempuan', '2008-01-09', 'Jl. Asia Afrika No. 8, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024004', 'Dimas Saputra', '0012345604', 'Laki-laki', '2008-04-18', 'Jl. Cihampelas No. 77, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024005', 'Eka Ramadhan', '0012345605', 'Laki-laki', '2009-11-02', 'Jl. Dago No. 45, Bandung', 'KLS-X-DKV-1', NOW(), NOW());

INSERT INTO `mata_pelajaran` (`kode_matkul`, `nama_mapel`, `created_at`, `updated_at`) VALUES
('MP-WEB', 'Pemrograman Web', NOW(), NOW()),
('MP-DB', 'Basis Data', NOW(), NOW()),
('MP-JAR', 'Jaringan Dasar', NOW(), NOW()),
('MP-DKV', 'Desain Grafis', NOW(), NOW());

INSERT INTO `semester` (`kode_semester`, `nama_semester`, `created_at`, `updated_at`) VALUES
('SMT-GANJIL', 'Ganjil', NOW(), NOW()),
('SMT-GENAP', 'Genap', NOW(), NOW());

INSERT INTO `tahun_ajaran` (`kode_tahun_ajaran`, `tahun_mulai`, `tahun_selesai`, `created_at`, `updated_at`) VALUES
('TA-2025', '2025', '2026', NOW(), NOW()),
('TA-2026', '2026', '2027', NOW(), NOW());

INSERT INTO `jadwal` (`id`, `kode_matkul`, `kode_guru`, `kode_kelas`, `kode_semester`, `kode_tahun_ajaran`, `jam_masuk`, `jam_keluar`, `created_at`, `updated_at`) VALUES
(1, 'MP-WEB', 'G-001', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2025', '07:00:00', '08:30:00', NOW(), NOW()),
(2, 'MP-DB', 'G-002', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2025', '08:30:00', '10:00:00', NOW(), NOW()),
(3, 'MP-JAR', 'G-002', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2025', '07:00:00', '08:30:00', NOW(), NOW()),
(4, 'MP-DKV', 'G-003', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2025', '08:30:00', '10:00:00', NOW(), NOW());

INSERT INTO `tugas` (`id`, `kode_matkul`, `kode_kelas`, `kode_guru`, `judul`, `deskripsi`, `tanggal_diberikan`, `tenggat`, `created_at`, `updated_at`) VALUES
(1, 'MP-WEB', 'KLS-XII-RPL-1', 'G-001', 'Membuat CRUD PHP Native', 'Buat aplikasi CRUD sederhana dengan PHP dan MySQL, kumpulkan dalam bentuk link repository.', DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 7 DAY), NOW(), NOW()),
(2, 'MP-DB', 'KLS-XII-RPL-1', 'G-002', 'Normalisasi Basis Data', 'Normalisasi tabel penjualan hingga bentuk 3NF dan buat diagram relasinya.', DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 10 DAY), NOW(), NOW()),
(3, 'MP-JAR', 'KLS-XI-TKJ-1', 'G-002', 'Konfigurasi IP Statis', 'Lakukan konfigurasi IP statis pada dua perangkat dan uji konektivitasnya.', DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 5 DAY), NOW(), NOW()),
(4, 'MP-DKV', 'KLS-X-DKV-1', 'G-003', 'Desain Poster Sekolah', 'Buat poster kegiatan sekolah menggunakan tools desain vektor.', DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), NOW(), NOW());

INSERT INTO `nilai` (`nis`, `kode_matkul`, `kode_semester`, `kode_tahun_ajaran`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `created_at`, `updated_at`) VALUES
('2024001', 'MP-WEB', 'SMT-GANJIL', 'TA-2025', 88.00, 82.00, 85.00, NOW(), NOW()),
('2024001', 'MP-DB', 'SMT-GANJIL', 'TA-2025', 80.00, 78.00, 84.00, NOW(), NOW()),
('2024002', 'MP-WEB', 'SMT-GANJIL', 'TA-2025', 92.00, 88.00, 90.00, NOW(), NOW()),
('2024002', 'MP-DB', 'SMT-GANJIL', 'TA-2025', 85.00, 80.00, 83.00, NOW(), NOW()),
('2024003', 'MP-JAR', 'SMT-GANJIL', 'TA-2025', 78.00, 75.00, 80.00, NOW(), NOW()),
('2024005', 'MP-DKV', 'SMT-GANJIL', 'TA-2025', 90.00, 86.00, 89.00, NOW(), NOW());

INSERT INTO `absensi` (`jadwal_id`, `nis`, `tanggal`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, '2024001', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Hadir', NULL, NOW(), NOW()),
(1, '2024002', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Hadir', NULL, NOW(), NOW()),
(1, '2024001', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(1, '2024002', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Izin', 'Acara keluarga', NOW(), NOW()),
(2, '2024001', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(2, '2024002', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(3, '2024003', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Hadir', NULL, NOW(), NOW()),
(3, '2024004', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Sakit', 'Demam', NOW(), NOW()),
(4, '2024005', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Hadir', NULL, NOW(), NOW());

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `kode_guru`, `nis`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@siakad.test', '$2y$10$HoKrlvV0G/N2YGUZXJSOuetDVlHOvQA8RYeXY7xWlEGTRB4YJzVWO', 'admin', NULL, NULL, NOW(), NOW()),
(2, 'Budi Santoso, S.Kom.', 'guru@siakad.test', '$2y$10$MZXuCN3I98lCIGQn3kDS1uYyDubrncj.41HE4CsvGef4b3ZcxoGfu', 'guru', 'G-001', NULL, NOW(), NOW()),
(3, 'Andi Pratama', 'siswa@siakad.test', '$2y$10$89nV5ybF2D/.1KtFBsGNPO4jADtDyuHhh/3Ga1/ngrfA/UiGWJs7W', 'siswa', NULL, '2024001', NOW(), NOW());
