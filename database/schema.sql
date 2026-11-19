-- ---------------------------------------------------------------------------
-- SIAKAD MVC - Skema Database
-- Diadaptasi dari migration project siakad-kel3 (Laravel)
--
-- Primary key menggunakan kode bisnis (bukan id auto increment):
--   jurusan         -> kode_jurusan
--   modul           -> kode_modul
--   guru            -> kode_guru
--   kelas           -> kode_kelas
--   siswa           -> nis
--   mata_pelajaran  -> kode_matkul
--   semester        -> kode_semester
--   tahun_ajaran    -> kode_tahun_ajaran
--   jadwal          -> id
--   nilai           -> id
--   tugas           -> id
--   absensi         -> id
--
-- Catatan:
--  1. Tabel `users` diberi kolom `role`, `kode_guru`, dan `nis` untuk autentikasi
--     multi-role (admin, guru, siswa).
--  2. Tabel bawaan Laravel tidak disertakan karena tidak dipakai aplikasi ini.
--  3. Foreign key memakai kode yang sama dengan primary key tabel induk.
-- ---------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `siakad_mvc`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `siakad_mvc`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `absensi`;
DROP TABLE IF EXISTS `tugas`;
DROP TABLE IF EXISTS `nilai`;
DROP TABLE IF EXISTS `jadwal`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `kelas`;
DROP TABLE IF EXISTS `mata_pelajaran`;
DROP TABLE IF EXISTS `tahun_ajaran`;
DROP TABLE IF EXISTS `semester`;
DROP TABLE IF EXISTS `modul`;
DROP TABLE IF EXISTS `guru`;
DROP TABLE IF EXISTS `jurusan`;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------------
-- jurusan (PK: kode_jurusan)
-- ---------------------------------------------------------------------------
CREATE TABLE `jurusan` (
    `kode_jurusan` VARCHAR(20) NOT NULL,
    `nama_jurusan` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_jurusan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- guru (PK: kode_guru)
-- ---------------------------------------------------------------------------
CREATE TABLE `guru` (
    `kode_guru` VARCHAR(20) NOT NULL,
    `nama_guru` VARCHAR(255) NOT NULL,
    `nip` VARCHAR(255) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_guru`),
    UNIQUE KEY `guru_nip_unique` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- modul (PK: kode_modul)
-- ---------------------------------------------------------------------------
CREATE TABLE `modul` (
    `kode_modul` VARCHAR(20) NOT NULL,
    `nama_modul` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_modul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- kelas (PK: kode_kelas)
-- ---------------------------------------------------------------------------
CREATE TABLE `kelas` (
    `kode_kelas` VARCHAR(20) NOT NULL,
    `nama_kelas` VARCHAR(255) NOT NULL,
    `tingkat` VARCHAR(255) NOT NULL,
    `kode_jurusan` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_kelas`),
    KEY `kelas_kode_jurusan_foreign` (`kode_jurusan`),
    KEY `kelas_kode_guru_foreign` (`kode_guru`),
    CONSTRAINT `kelas_kode_jurusan_foreign` FOREIGN KEY (`kode_jurusan`) REFERENCES `jurusan` (`kode_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `kelas_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- siswa (PK: nis)
-- ---------------------------------------------------------------------------
CREATE TABLE `siswa` (
    `nis` VARCHAR(17) NOT NULL,
    `nama` VARCHAR(255) NOT NULL,
    `nisn` VARCHAR(10) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `alamat` TEXT NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`nis`),
    UNIQUE KEY `siswa_nisn_unique` (`nisn`),
    KEY `siswa_kode_kelas_foreign` (`kode_kelas`),
    CONSTRAINT `siswa_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- mata_pelajaran (PK: kode_matkul)
-- ---------------------------------------------------------------------------
CREATE TABLE `mata_pelajaran` (
    `kode_matkul` VARCHAR(20) NOT NULL,
    `nama_mapel` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_matkul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- semester (PK: kode_semester)
-- ---------------------------------------------------------------------------
CREATE TABLE `semester` (
    `kode_semester` VARCHAR(20) NOT NULL,
    `nama_semester` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- tahun_ajaran (PK: kode_tahun_ajaran)
-- ---------------------------------------------------------------------------
CREATE TABLE `tahun_ajaran` (
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `tahun_mulai` VARCHAR(255) NOT NULL,
    `tahun_selesai` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`kode_tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- jadwal (PK: id)
-- ---------------------------------------------------------------------------
CREATE TABLE `jadwal` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_matkul` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    `kode_semester` VARCHAR(20) NOT NULL,
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `jam_masuk` TIME NOT NULL,
    `jam_keluar` TIME NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `jadwal_kode_matkul_foreign` (`kode_matkul`),
    KEY `jadwal_kode_guru_foreign` (`kode_guru`),
    KEY `jadwal_kode_kelas_foreign` (`kode_kelas`),
    KEY `jadwal_kode_semester_foreign` (`kode_semester`),
    KEY `jadwal_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    CONSTRAINT `jadwal_kode_matkul_foreign` FOREIGN KEY (`kode_matkul`) REFERENCES `mata_pelajaran` (`kode_matkul`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_semester_foreign` FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_tahun_ajaran_foreign` FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- nilai (PK: id) - satu baris per siswa + mapel + semester + tahun ajaran
-- ---------------------------------------------------------------------------
CREATE TABLE `nilai` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nis` VARCHAR(17) NOT NULL,
    `kode_matkul` VARCHAR(20) NOT NULL,
    `kode_semester` VARCHAR(20) NOT NULL,
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `nilai_tugas` DECIMAL(5,2) NULL DEFAULT NULL,
    `nilai_uts` DECIMAL(5,2) NULL DEFAULT NULL,
    `nilai_uas` DECIMAL(5,2) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nilai_unik` (`nis`, `kode_matkul`, `kode_semester`, `kode_tahun_ajaran`),
    KEY `nilai_kode_matkul_foreign` (`kode_matkul`),
    KEY `nilai_kode_semester_foreign` (`kode_semester`),
    KEY `nilai_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    CONSTRAINT `nilai_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_matkul_foreign` FOREIGN KEY (`kode_matkul`) REFERENCES `mata_pelajaran` (`kode_matkul`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_semester_foreign` FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_tahun_ajaran_foreign` FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- tugas (PK: id)
-- ---------------------------------------------------------------------------
CREATE TABLE `tugas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_matkul` VARCHAR(20) NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    `judul` VARCHAR(255) NOT NULL,
    `deskripsi` TEXT NULL DEFAULT NULL,
    `tanggal_diberikan` DATE NOT NULL,
    `tenggat` DATE NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `tugas_kode_matkul_foreign` (`kode_matkul`),
    KEY `tugas_kode_kelas_foreign` (`kode_kelas`),
    KEY `tugas_kode_guru_foreign` (`kode_guru`),
    CONSTRAINT `tugas_kode_matkul_foreign` FOREIGN KEY (`kode_matkul`) REFERENCES `mata_pelajaran` (`kode_matkul`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- absensi (PK: id) - absensi siswa per jadwal dan tanggal
-- ---------------------------------------------------------------------------
CREATE TABLE `absensi` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `jadwal_id` BIGINT UNSIGNED NOT NULL,
    `nis` VARCHAR(17) NOT NULL,
    `tanggal` DATE NOT NULL,
    `status` ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') NOT NULL DEFAULT 'Hadir',
    `keterangan` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `absensi_unik` (`jadwal_id`, `nis`, `tanggal`),
    KEY `absensi_nis_foreign` (`nis`),
    KEY `absensi_tanggal_index` (`tanggal`),
    CONSTRAINT `absensi_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `absensi_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- users (PK: id) - akun login multi-role
-- ---------------------------------------------------------------------------
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'guru', 'siswa') NOT NULL DEFAULT 'admin',
    `kode_guru` VARCHAR(20) NULL DEFAULT NULL,
    `nis` VARCHAR(17) NULL DEFAULT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_kode_guru_foreign` (`kode_guru`),
    KEY `users_nis_foreign` (`nis`),
    CONSTRAINT `users_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `users_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
