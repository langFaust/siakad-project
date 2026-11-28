# Logical Record Structure SIAKAD

LRS ini mengacu pada `database/schema.sql`. Penanda `PK` adalah primary key, `FK` adalah foreign key, dan `UK` adalah unique key.

## Master Data

### jurusan

| Field | Tipe | Key |
|---|---|---|
| kode_jurusan | VARCHAR(20) | PK |
| nama_jurusan | VARCHAR(255) | |

### guru

| Field | Tipe | Key |
|---|---|---|
| kode_guru | VARCHAR(20) | PK |
| nama_guru | VARCHAR(255) | |
| nip | VARCHAR(255) | UK |
| jenis_kelamin | ENUM('Laki-laki', 'Perempuan') | |
| tanggal_lahir | DATE | |

### kelas

| Field | Tipe | Key |
|---|---|---|
| kode_kelas | VARCHAR(20) | PK |
| nama_kelas | VARCHAR(255) | |
| tingkat | VARCHAR(255) | |
| kode_jurusan | VARCHAR(20) | FK |
| kode_guru | VARCHAR(20) | FK |

### siswa

| Field | Tipe | Key |
|---|---|---|
| nis | VARCHAR(17) | PK |
| nama | VARCHAR(255) | |
| nisn | VARCHAR(10) | UK |
| jenis_kelamin | ENUM('Laki-laki', 'Perempuan') | |
| tanggal_lahir | DATE | |
| alamat | TEXT | |
| kode_kelas | VARCHAR(20) | FK |

### mata_pelajaran

| Field | Tipe | Key |
|---|---|---|
| kode_matkul | VARCHAR(20) | PK |
| nama_mapel | VARCHAR(255) | |

### semester

| Field | Tipe | Key |
|---|---|---|
| kode_semester | VARCHAR(20) | PK |
| nama_semester | VARCHAR(255) | |

### tahun_ajaran

| Field | Tipe | Key |
|---|---|---|
| kode_tahun_ajaran | VARCHAR(20) | PK |
| tahun_mulai | VARCHAR(255) | |
| tahun_selesai | VARCHAR(255) | |

## Transaksi Akademik

### jadwal

| Field | Tipe | Key |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| kode_matkul | VARCHAR(20) | FK |
| kode_guru | VARCHAR(20) | FK |
| kode_kelas | VARCHAR(20) | FK |
| kode_semester | VARCHAR(20) | FK |
| kode_tahun_ajaran | VARCHAR(20) | FK |
| hari | ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat') | |
| jam_masuk | TIME | |
| jam_keluar | TIME | |
| created_at | TIMESTAMP NULL | |
| updated_at | TIMESTAMP NULL | |

### nilai

| Field | Tipe | Key |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| nis | VARCHAR(17) | FK |
| kode_matkul | VARCHAR(20) | FK |
| kode_semester | VARCHAR(20) | FK |
| kode_tahun_ajaran | VARCHAR(20) | FK |
| nilai_tugas | DECIMAL(5,2) | |
| nilai_uts | DECIMAL(5,2) | |
| nilai_uas | DECIMAL(5,2) | |
| created_at | TIMESTAMP NULL | |
| updated_at | TIMESTAMP NULL | |

Unique key: `nis`, `kode_matkul`, `kode_semester`, `kode_tahun_ajaran`.

### tugas

| Field | Tipe | Key |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| kode_matkul | VARCHAR(20) | FK |
| kode_kelas | VARCHAR(20) | FK |
| kode_guru | VARCHAR(20) | FK |
| judul | VARCHAR(255) | |
| deskripsi | TEXT | |
| tanggal_diberikan | DATE | |
| tenggat | DATE | |
| created_at | TIMESTAMP NULL | |
| updated_at | TIMESTAMP NULL | |

### absensi

| Field | Tipe | Key |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| jadwal_id | BIGINT UNSIGNED | FK |
| nis | VARCHAR(17) | FK |
| tanggal | DATE | |
| status | ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') | |
| keterangan | VARCHAR(255) | |
| created_at | TIMESTAMP NULL | |
| updated_at | TIMESTAMP NULL | |

Unique key: `jadwal_id`, `nis`, `tanggal`.

## Autentikasi

### users

| Field | Tipe | Key |
|---|---|---|
| id | BIGINT UNSIGNED | PK |
| name | VARCHAR(255) | |
| email | VARCHAR(255) | UK |
| email_verified_at | TIMESTAMP NULL | |
| password | VARCHAR(255) | |
| role | ENUM('admin', 'guru', 'siswa') | |
| kode_guru | VARCHAR(20) | FK |
| nis | VARCHAR(17) | FK |
| remember_token | VARCHAR(100) | |
| created_at | TIMESTAMP NULL | |
| updated_at | TIMESTAMP NULL | |

## Relasi Antar Tabel

| Tabel Induk | Tabel Anak | Foreign Key | Kardinalitas |
|---|---|---|---|
| jurusan | kelas | kelas.kode_jurusan | 1:N |
| guru | kelas | kelas.kode_guru | 1:N |
| guru | jadwal | jadwal.kode_guru | 1:N |
| guru | tugas | tugas.kode_guru | 1:N |
| mata_pelajaran | jadwal | jadwal.kode_matkul | 1:N |
| mata_pelajaran | nilai | nilai.kode_matkul | 1:N |
| mata_pelajaran | tugas | tugas.kode_matkul | 1:N |
| kelas | siswa | siswa.kode_kelas | 1:N |
| kelas | jadwal | jadwal.kode_kelas | 1:N |
| kelas | tugas | tugas.kode_kelas | 1:N |
| siswa | nilai | nilai.nis | 1:N |
| siswa | absensi | absensi.nis | 1:N |
| semester | jadwal | jadwal.kode_semester | 1:N |
| semester | nilai | nilai.kode_semester | 1:N |
| tahun_ajaran | jadwal | jadwal.kode_tahun_ajaran | 1:N |
| tahun_ajaran | nilai | nilai.kode_tahun_ajaran | 1:N |
| jadwal | absensi | absensi.jadwal_id | 1:N |
| guru | users | users.kode_guru | 0..1:0..1 |
| siswa | users | users.nis | 0..1:0..1 |
