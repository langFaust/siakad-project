-- ---------------------------------------------------------------------------
-- Data awal SIAKAD MVC
--
-- Akun demo:
--   admin@siakad.test / admin123  (admin)
--   guru@siakad.test  / guru123   (guru, terhubung ke G-001)
--   siswa@siakad.test / siswa123  (siswa, terhubung ke NIS 2024001)
--
-- Dataset:
--   25 guru, 25 siswa, 10 mata pelajaran, 6 kelas,
--   36 jadwal (6 slot per kelas), semester ganjil 2026/2027.
-- ---------------------------------------------------------------------------

USE `siakad_mvc`;

SET NAMES utf8mb4;

INSERT INTO `jurusan` (`kode_jurusan`, `nama_jurusan`, `created_at`, `updated_at`) VALUES
('JUR-RPL', 'Rekayasa Perangkat Lunak', NOW(), NOW()),
('JUR-TKJ', 'Teknik Komputer dan Jaringan', NOW(), NOW()),
('JUR-DKV', 'Desain Komunikasi Visual', NOW(), NOW());

INSERT INTO `guru` (`kode_guru`, `nama_guru`, `nip`, `jenis_kelamin`, `tanggal_lahir`, `created_at`, `updated_at`) VALUES
('G-001', 'Budi Santoso, S.Kom.', '198501012010011001', 'Laki-laki', '1985-01-01', NOW(), NOW()),
('G-002', 'Siti Aminah, S.Pd.', '198705122011012002', 'Perempuan', '1987-05-12', NOW(), NOW()),
('G-003', 'Ahmad Fauzi, S.Kom.', '199009232014031003', 'Laki-laki', '1990-09-23', NOW(), NOW()),
('G-004', 'Dewi Kartika, S.Pd.', '199203142014012004', 'Perempuan', '1992-03-14', NOW(), NOW()),
('G-005', 'Rudi Hartono, S.Kom.', '198811052012011005', 'Laki-laki', '1988-11-05', NOW(), NOW()),
('G-006', 'Sri Wahyuni, S.Pd.', '198306212010012006', 'Perempuan', '1983-06-21', NOW(), NOW()),
('G-007', 'Agus Setiawan, S.Pd.', '198707182011011007', 'Laki-laki', '1987-07-18', NOW(), NOW()),
('G-008', 'Rina Marlina, S.Pd.', '199104252015012008', 'Perempuan', '1991-04-25', NOW(), NOW()),
('G-009', 'Bambang Prasetyo, S.Pd.', '198202092009011009', 'Laki-laki', '1982-02-09', NOW(), NOW()),
('G-010', 'Nurul Hidayah, S.Kom.', '199308302016012010', 'Perempuan', '1993-08-30', NOW(), NOW()),
('G-011', 'Dedi Kurniawan, S.Pd.', '198512112010011011', 'Laki-laki', '1985-12-11', NOW(), NOW()),
('G-012', 'Lestari Handayani, S.Pd.', '198909172013012012', 'Perempuan', '1989-09-17', NOW(), NOW()),
('G-013', 'Iwan Setiadi, S.Kom.', '198604032011011013', 'Laki-laki', '1986-04-03', NOW(), NOW()),
('G-014', 'Fitriani, S.Pd.', '199207282015012014', 'Perempuan', '1992-07-28', NOW(), NOW()),
('G-015', 'Hendra Gunawan, S.Pd.', '198401152009011015', 'Laki-laki', '1984-01-15', NOW(), NOW()),
('G-016', 'Ratna Dewi, S.Pd.', '199006062014012016', 'Perempuan', '1990-06-06', NOW(), NOW()),
('G-017', 'Yusuf Maulana, S.Kom.', '198910222013011017', 'Laki-laki', '1989-10-22', NOW(), NOW()),
('G-018', 'Anisa Rahmawati, S.Pd.', '199405192017012018', 'Perempuan', '1994-05-19', NOW(), NOW()),
('G-019', 'Arif Budiman, S.Pd.', '198309082009011019', 'Laki-laki', '1983-09-08', NOW(), NOW()),
('G-020', 'Melati Kusuma, S.Pd.', '199111302015012020', 'Perempuan', '1991-11-30', NOW(), NOW()),
('G-021', 'Fauzan Akbar, S.Kom.', '198801242012011021', 'Laki-laki', '1988-01-24', NOW(), NOW()),
('G-022', 'Sari Indriani, S.Pd.', '199502122018012022', 'Perempuan', '1995-02-12', NOW(), NOW()),
('G-023', 'Galih Permana, S.Pd.', '198606172011011023', 'Laki-laki', '1986-06-17', NOW(), NOW()),
('G-024', 'Nia Kurniasih, S.Pd.', '199304092016012024', 'Perempuan', '1993-04-09', NOW(), NOW()),
('G-025', 'Bayu Saputra, S.Kom.', '198712282011011025', 'Laki-laki', '1987-12-28', NOW(), NOW());

INSERT INTO `kelas` (`kode_kelas`, `nama_kelas`, `tingkat`, `kode_jurusan`, `kode_guru`, `created_at`, `updated_at`) VALUES
('KLS-X-RPL-1', 'X RPL 1', 'X', 'JUR-RPL', 'G-011', NOW(), NOW()),
('KLS-XI-RPL-1', 'XI RPL 1', 'XI', 'JUR-RPL', 'G-012', NOW(), NOW()),
('KLS-XII-RPL-1', 'XII RPL 1', 'XII', 'JUR-RPL', 'G-001', NOW(), NOW()),
('KLS-X-TKJ-1', 'X TKJ 1', 'X', 'JUR-TKJ', 'G-013', NOW(), NOW()),
('KLS-XI-TKJ-1', 'XI TKJ 1', 'XI', 'JUR-TKJ', 'G-002', NOW(), NOW()),
('KLS-X-DKV-1', 'X DKV 1', 'X', 'JUR-DKV', 'G-003', NOW(), NOW());

INSERT INTO `siswa` (`nis`, `nama`, `nisn`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `kode_kelas`, `created_at`, `updated_at`) VALUES
('2024001', 'Andi Pratama', '0012345601', 'Laki-laki', '2007-03-15', 'Jl. Merdeka No. 10, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024002', 'Bunga Lestari', '0012345602', 'Perempuan', '2007-06-22', 'Jl. Sudirman No. 25, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024003', 'Citra Dewi', '0012345603', 'Perempuan', '2008-01-09', 'Jl. Asia Afrika No. 8, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024004', 'Dimas Saputra', '0012345604', 'Laki-laki', '2008-04-18', 'Jl. Cihampelas No. 77, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024005', 'Eka Ramadhan', '0012345605', 'Laki-laki', '2009-11-02', 'Jl. Dago No. 45, Bandung', 'KLS-X-DKV-1', NOW(), NOW()),
('2024006', 'Fajar Nugroho', '0012345606', 'Laki-laki', '2008-02-14', 'Jl. Buah Batu No. 12, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024007', 'Gita Permata Sari', '0012345607', 'Perempuan', '2008-07-30', 'Jl. Pasteur No. 5, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024008', 'Hendra Wijaya', '0012345608', 'Laki-laki', '2008-11-05', 'Jl. Setiabudi No. 88, Bandung', 'KLS-XII-RPL-1', NOW(), NOW()),
('2024009', 'Indah Puspita', '0012345609', 'Perempuan', '2008-01-21', 'Jl. Sukajadi No. 33, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024010', 'Joko Susilo', '0012345610', 'Laki-laki', '2008-09-12', 'Jl. Cibiru No. 21, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024011', 'Kartika Rahayu', '0012345611', 'Perempuan', '2008-04-03', 'Jl. Antapani No. 9, Bandung', 'KLS-XI-TKJ-1', NOW(), NOW()),
('2024012', 'Lukman Hakim', '0012345612', 'Laki-laki', '2009-06-17', 'Jl. Kopo No. 54, Bandung', 'KLS-X-DKV-1', NOW(), NOW()),
('2024013', 'Maya Anggraini', '0012345613', 'Perempuan', '2009-03-08', 'Jl. Moh. Toha No. 17, Bandung', 'KLS-X-DKV-1', NOW(), NOW()),
('2024014', 'Naufal Ramadhan', '0012345614', 'Laki-laki', '2009-10-25', 'Jl. Leuwi Panjang No. 6, Bandung', 'KLS-X-DKV-1', NOW(), NOW()),
('2024015', 'Olivia Maharani', '0012345615', 'Perempuan', '2009-05-19', 'Jl. Gatot Subroto No. 41, Bandung', 'KLS-X-RPL-1', NOW(), NOW()),
('2024016', 'Putra Mahesa', '0012345616', 'Laki-laki', '2009-12-01', 'Jl. Soekarno Hatta No. 210, Bandung', 'KLS-X-RPL-1', NOW(), NOW()),
('2024017', 'Qonita Zahra', '0012345617', 'Perempuan', '2009-08-14', 'Jl. Riau No. 28, Bandung', 'KLS-X-RPL-1', NOW(), NOW()),
('2024018', 'Rizky Firmansyah', '0012345618', 'Laki-laki', '2009-02-27', 'Jl. Ahmad Yani No. 63, Bandung', 'KLS-X-RPL-1', NOW(), NOW()),
('2024019', 'Salsabila Putri', '0012345619', 'Perempuan', '2008-12-09', 'Jl. Dipatiukur No. 15, Bandung', 'KLS-XI-RPL-1', NOW(), NOW()),
('2024020', 'Taufik Hidayat', '0012345620', 'Laki-laki', '2008-06-23', 'Jl. Ciumbuleuit No. 72, Bandung', 'KLS-XI-RPL-1', NOW(), NOW()),
('2024021', 'Ulfa Nabila', '0012345621', 'Perempuan', '2008-10-16', 'Jl. Pajajaran No. 39, Bandung', 'KLS-XI-RPL-1', NOW(), NOW()),
('2024022', 'Vikram Ardiansyah', '0012345622', 'Laki-laki', '2008-03-29', 'Jl. Wastukancana No. 11, Bandung', 'KLS-XI-RPL-1', NOW(), NOW()),
('2024023', 'Wulan Sari', '0012345623', 'Perempuan', '2009-07-11', 'Jl. Cikutra No. 24, Bandung', 'KLS-X-TKJ-1', NOW(), NOW()),
('2024024', 'Yoga Pratama', '0012345624', 'Laki-laki', '2009-01-04', 'Jl. Supratman No. 7, Bandung', 'KLS-X-TKJ-1', NOW(), NOW()),
('2024025', 'Zahra Aulia', '0012345625', 'Perempuan', '2009-09-22', 'Jl. Banda No. 18, Bandung', 'KLS-X-TKJ-1', NOW(), NOW());

INSERT INTO `mata_pelajaran` (`kode_matkul`, `nama_mapel`, `created_at`, `updated_at`) VALUES
('MP-WEB', 'Pemrograman Web', NOW(), NOW()),
('MP-DB', 'Basis Data', NOW(), NOW()),
('MP-JAR', 'Jaringan Dasar', NOW(), NOW()),
('MP-DKV', 'Desain Grafis', NOW(), NOW()),
('MP-PBO', 'Pemrograman Berorientasi Objek', NOW(), NOW()),
('MP-MTK', 'Matematika', NOW(), NOW()),
('MP-BIND', 'Bahasa Indonesia', NOW(), NOW()),
('MP-BING', 'Bahasa Inggris', NOW(), NOW()),
('MP-PPKN', 'Pendidikan Pancasila dan Kewarganegaraan', NOW(), NOW()),
('MP-SISKOM', 'Sistem Komputer', NOW(), NOW());

INSERT INTO `semester` (`kode_semester`, `nama_semester`, `created_at`, `updated_at`) VALUES
('SMT-GANJIL', 'Ganjil', NOW(), NOW()),
('SMT-GENAP', 'Genap', NOW(), NOW());

INSERT INTO `tahun_ajaran` (`kode_tahun_ajaran`, `tahun_mulai`, `tahun_selesai`, `created_at`, `updated_at`) VALUES
('TA-2025', '2025', '2026', NOW(), NOW()),
('TA-2026', '2026', '2027', NOW(), NOW());

-- Jadwal: 5 hari x 4 jam per kelas (Senin-Jumat), 20 jadwal per kelas.
-- Slot: 1) 07:00-08:30  2) 08:30-10:00  3) 10:15-11:45  4) 12:30-14:00
INSERT INTO `jadwal` (`id`, `hari`, `kode_matkul`, `kode_guru`, `kode_kelas`, `kode_semester`, `kode_tahun_ajaran`, `jam_masuk`, `jam_keluar`, `created_at`, `updated_at`) VALUES
-- X RPL 1
(1, 'Senin', 'MP-WEB', 'G-001', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(2, 'Senin', 'MP-MTK', 'G-006', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(3, 'Senin', 'MP-BIND', 'G-007', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(4, 'Senin', 'MP-BING', 'G-008', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(5, 'Selasa', 'MP-DB', 'G-002', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(6, 'Selasa', 'MP-PPKN', 'G-009', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(7, 'Selasa', 'MP-SISKOM', 'G-010', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(8, 'Selasa', 'MP-JAR', 'G-004', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(9, 'Rabu', 'MP-WEB', 'G-001', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(10, 'Rabu', 'MP-DKV', 'G-003', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(11, 'Rabu', 'MP-PBO', 'G-005', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(12, 'Rabu', 'MP-MTK', 'G-006', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(13, 'Kamis', 'MP-DB', 'G-002', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(14, 'Kamis', 'MP-BIND', 'G-007', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(15, 'Kamis', 'MP-BING', 'G-008', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(16, 'Kamis', 'MP-PPKN', 'G-009', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(17, 'Jumat', 'MP-JAR', 'G-004', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(18, 'Jumat', 'MP-DKV', 'G-003', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(19, 'Jumat', 'MP-PBO', 'G-005', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(20, 'Jumat', 'MP-SISKOM', 'G-010', 'KLS-X-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
-- XI RPL 1
(21, 'Senin', 'MP-DB', 'G-002', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(22, 'Senin', 'MP-BIND', 'G-007', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(23, 'Senin', 'MP-BING', 'G-008', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(24, 'Senin', 'MP-PPKN', 'G-009', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(25, 'Selasa', 'MP-JAR', 'G-004', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(26, 'Selasa', 'MP-SISKOM', 'G-010', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(27, 'Selasa', 'MP-WEB', 'G-001', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(28, 'Selasa', 'MP-DKV', 'G-003', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(29, 'Rabu', 'MP-DB', 'G-002', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(30, 'Rabu', 'MP-PBO', 'G-005', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(31, 'Rabu', 'MP-MTK', 'G-006', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(32, 'Rabu', 'MP-BIND', 'G-007', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(33, 'Kamis', 'MP-JAR', 'G-004', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(34, 'Kamis', 'MP-BING', 'G-008', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(35, 'Kamis', 'MP-PPKN', 'G-009', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(36, 'Kamis', 'MP-SISKOM', 'G-010', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(37, 'Jumat', 'MP-DKV', 'G-003', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(38, 'Jumat', 'MP-PBO', 'G-005', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(39, 'Jumat', 'MP-MTK', 'G-006', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(40, 'Jumat', 'MP-WEB', 'G-001', 'KLS-XI-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
-- XII RPL 1
(41, 'Senin', 'MP-PBO', 'G-005', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(42, 'Senin', 'MP-SISKOM', 'G-010', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(43, 'Senin', 'MP-WEB', 'G-001', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(44, 'Senin', 'MP-DB', 'G-002', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(45, 'Selasa', 'MP-MTK', 'G-006', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(46, 'Selasa', 'MP-JAR', 'G-004', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(47, 'Selasa', 'MP-DKV', 'G-003', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(48, 'Selasa', 'MP-BIND', 'G-007', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(49, 'Rabu', 'MP-PBO', 'G-005', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(50, 'Rabu', 'MP-BING', 'G-008', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(51, 'Rabu', 'MP-PPKN', 'G-009', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(52, 'Rabu', 'MP-SISKOM', 'G-010', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(53, 'Kamis', 'MP-MTK', 'G-006', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(54, 'Kamis', 'MP-WEB', 'G-001', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(55, 'Kamis', 'MP-DB', 'G-002', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(56, 'Kamis', 'MP-JAR', 'G-004', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(57, 'Jumat', 'MP-BIND', 'G-007', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(58, 'Jumat', 'MP-BING', 'G-008', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(59, 'Jumat', 'MP-PPKN', 'G-009', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(60, 'Jumat', 'MP-DKV', 'G-003', 'KLS-XII-RPL-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
-- X TKJ 1
(61, 'Senin', 'MP-JAR', 'G-004', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(62, 'Senin', 'MP-BING', 'G-008', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(63, 'Senin', 'MP-PPKN', 'G-009', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(64, 'Senin', 'MP-SISKOM', 'G-010', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(65, 'Selasa', 'MP-DKV', 'G-003', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(66, 'Selasa', 'MP-WEB', 'G-001', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(67, 'Selasa', 'MP-DB', 'G-002', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(68, 'Selasa', 'MP-PBO', 'G-005', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(69, 'Rabu', 'MP-JAR', 'G-004', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(70, 'Rabu', 'MP-MTK', 'G-006', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(71, 'Rabu', 'MP-BIND', 'G-007', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(72, 'Rabu', 'MP-BING', 'G-008', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(73, 'Kamis', 'MP-DKV', 'G-003', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(74, 'Kamis', 'MP-PPKN', 'G-009', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(75, 'Kamis', 'MP-SISKOM', 'G-010', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(76, 'Kamis', 'MP-WEB', 'G-001', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(77, 'Jumat', 'MP-PBO', 'G-005', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(78, 'Jumat', 'MP-MTK', 'G-006', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(79, 'Jumat', 'MP-BIND', 'G-007', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(80, 'Jumat', 'MP-DB', 'G-002', 'KLS-X-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
-- XI TKJ 1
(81, 'Senin', 'MP-SISKOM', 'G-010', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(82, 'Senin', 'MP-PBO', 'G-005', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(83, 'Senin', 'MP-MTK', 'G-006', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(84, 'Senin', 'MP-BIND', 'G-007', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(85, 'Selasa', 'MP-WEB', 'G-001', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(86, 'Selasa', 'MP-BING', 'G-008', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(87, 'Selasa', 'MP-PPKN', 'G-009', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(88, 'Selasa', 'MP-DB', 'G-002', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(89, 'Rabu', 'MP-SISKOM', 'G-010', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(90, 'Rabu', 'MP-JAR', 'G-004', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(91, 'Rabu', 'MP-DKV', 'G-003', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(92, 'Rabu', 'MP-PBO', 'G-005', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(93, 'Kamis', 'MP-WEB', 'G-001', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(94, 'Kamis', 'MP-MTK', 'G-006', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(95, 'Kamis', 'MP-BIND', 'G-007', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(96, 'Kamis', 'MP-BING', 'G-008', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(97, 'Jumat', 'MP-DB', 'G-002', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(98, 'Jumat', 'MP-JAR', 'G-004', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(99, 'Jumat', 'MP-DKV', 'G-003', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(100, 'Jumat', 'MP-PPKN', 'G-009', 'KLS-XI-TKJ-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
-- X DKV 1
(101, 'Senin', 'MP-DKV', 'G-003', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(102, 'Senin', 'MP-PPKN', 'G-009', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(103, 'Senin', 'MP-SISKOM', 'G-010', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(104, 'Senin', 'MP-WEB', 'G-001', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(105, 'Selasa', 'MP-PBO', 'G-005', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(106, 'Selasa', 'MP-DB', 'G-002', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(107, 'Selasa', 'MP-JAR', 'G-004', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(108, 'Selasa', 'MP-MTK', 'G-006', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(109, 'Rabu', 'MP-DKV', 'G-003', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(110, 'Rabu', 'MP-BIND', 'G-007', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(111, 'Rabu', 'MP-BING', 'G-008', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(112, 'Rabu', 'MP-PPKN', 'G-009', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(113, 'Kamis', 'MP-PBO', 'G-005', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(114, 'Kamis', 'MP-SISKOM', 'G-010', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(115, 'Kamis', 'MP-WEB', 'G-001', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(116, 'Kamis', 'MP-DB', 'G-002', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW()),
(117, 'Jumat', 'MP-MTK', 'G-006', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '07:00:00', '08:30:00', NOW(), NOW()),
(118, 'Jumat', 'MP-BIND', 'G-007', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '08:30:00', '10:00:00', NOW(), NOW()),
(119, 'Jumat', 'MP-BING', 'G-008', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '10:15:00', '11:45:00', NOW(), NOW()),
(120, 'Jumat', 'MP-JAR', 'G-004', 'KLS-X-DKV-1', 'SMT-GANJIL', 'TA-2026', '12:30:00', '14:00:00', NOW(), NOW());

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
(43, '2024001', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Hadir', NULL, NOW(), NOW()),
(43, '2024002', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'Hadir', NULL, NOW(), NOW()),
(43, '2024001', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(43, '2024002', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Izin', 'Acara keluarga', NOW(), NOW()),
(44, '2024001', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(44, '2024002', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Hadir', NULL, NOW(), NOW()),
(88, '2024003', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Hadir', NULL, NOW(), NOW()),
(88, '2024004', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'Sakit', 'Demam', NOW(), NOW()),
(101, '2024005', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Hadir', NULL, NOW(), NOW());

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `kode_guru`, `nis`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@siakad.test', '$2y$10$HoKrlvV0G/N2YGUZXJSOuetDVlHOvQA8RYeXY7xWlEGTRB4YJzVWO', 'admin', NULL, NULL, NOW(), NOW()),
(2, 'Budi Santoso, S.Kom.', 'guru@siakad.test', '$2y$10$MZXuCN3I98lCIGQn3kDS1uYyDubrncj.41HE4CsvGef4b3ZcxoGfu', 'guru', 'G-001', NULL, NOW(), NOW()),
(3, 'Andi Pratama', 'siswa@siakad.test', '$2y$10$89nV5ybF2D/.1KtFBsGNPO4jADtDyuHhh/3Ga1/ngrfA/UiGWJs7W', 'siswa', NULL, '2024001', NOW(), NOW());
