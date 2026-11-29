-- Jadwal berlaku untuk satu tahun ajaran penuh.
-- Kolom legacy kode_semester dipertahankan nullable agar data lama dan relasi
-- absensi tetap aman, tetapi aplikasi tidak lagi mengisinya atau memakainya
-- untuk membedakan jadwal ganjil/genap.

ALTER TABLE `jadwal`
    MODIFY COLUMN `kode_semester` VARCHAR(20) NULL DEFAULT NULL;
