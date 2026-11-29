-- Migration aman untuk database yang sudah berjalan.
-- Jalankan hanya sekali setelah memastikan backup database tersedia.

ALTER TABLE `tugas`
    ADD COLUMN `kode_semester` VARCHAR(20) NULL DEFAULT NULL AFTER `kode_guru`,
    ADD COLUMN `kode_tahun_ajaran` VARCHAR(20) NULL DEFAULT NULL AFTER `kode_semester`,
    ADD KEY `tugas_kode_semester_foreign` (`kode_semester`),
    ADD KEY `tugas_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    ADD CONSTRAINT `tugas_kode_semester_foreign`
        FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT `tugas_kode_tahun_ajaran_foreign`
        FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`)
        ON DELETE CASCADE ON UPDATE CASCADE;

CREATE TABLE `nilai_tugas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tugas_id` BIGINT UNSIGNED NOT NULL,
    `nis` VARCHAR(17) NOT NULL,
    `nilai` DECIMAL(5,2) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nilai_tugas_unik` (`tugas_id`, `nis`),
    KEY `nilai_tugas_nis_foreign` (`nis`),
    CONSTRAINT `nilai_tugas_tugas_id_foreign`
        FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_tugas_nis_foreign`
        FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pengaturan_nilai` (
    `id` TINYINT UNSIGNED NOT NULL,
    `bobot_tugas` DECIMAL(5,2) NOT NULL DEFAULT 30.00,
    `bobot_uts` DECIMAL(5,2) NOT NULL DEFAULT 30.00,
    `bobot_uas` DECIMAL(5,2) NOT NULL DEFAULT 40.00,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pengaturan_nilai` (`id`, `bobot_tugas`, `bobot_uts`, `bobot_uas`)
VALUES (1, 30.00, 30.00, 40.00);
