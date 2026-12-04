-- ============================================================================
-- SQL UPDATE HOSTING: FITUR TABEL ABK JF PTP & UPLOAD SPT OPSIONAL
-- Kompatibel untuk MySQL 5.7 / 8.0 maupun MariaDB 10.x / 11.x (phpMyAdmin)
-- Aman dijalankan berulang kali (tidak menghapus data ABK lama)
-- ============================================================================

-- 1. Pastikan tabel `abk` tersedia jika belum ada di database hosting
CREATE TABLE IF NOT EXISTS `abk` (
    `id_abk`             INT(11)        NOT NULL AUTO_INCREMENT,
    `nip`                VARCHAR(25)    NOT NULL,
    `kode_butir`         VARCHAR(50)    NULL DEFAULT NULL,
    `kategori_tugas`     VARCHAR(255)   NULL DEFAULT NULL,
    `uraian_tugas`       TEXT           NULL DEFAULT NULL,
    `nama_kegiatan`      TEXT           NULL DEFAULT NULL,
    `satuan_hasil`       VARCHAR(150)   NULL DEFAULT NULL,
    `satuan`             VARCHAR(150)   NULL DEFAULT NULL,
    `volume`             DECIMAL(10,2)  NULL DEFAULT 0.00,
    `volume_kerja`       INT(11)        NULL DEFAULT 0,
    `norma_jam`          DECIMAL(10,4)  NULL DEFAULT 0.0000,
    `waktu_penyelesaian` DECIMAL(10,2)  NULL DEFAULT 0.00,
    `norma_waktu`        DECIMAL(10,2)  NULL DEFAULT 0.00,
    `keterangan`         TEXT           NULL DEFAULT NULL,
    `file`               VARCHAR(255)   NULL DEFAULT NULL,
    PRIMARY KEY (`id_abk`),
    KEY `idx_abk_nip_kode` (`nip`, `kode_butir`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tambahkan / sesuaikan kolom pada tabel `abk` yang sudah ada (tanpa hapus data)
SET @db = DATABASE();

-- Kolom kode_butir
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'kode_butir';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `kode_butir` VARCHAR(50) NULL DEFAULT NULL AFTER `nip`',
    'ALTER TABLE `abk` MODIFY COLUMN `kode_butir` VARCHAR(50) NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom kategori_tugas (diperlebar ke VARCHAR(255) untuk sub-header Tim Pendukung)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'kategori_tugas';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `kategori_tugas` VARCHAR(255) NULL DEFAULT NULL AFTER `kode_butir`',
    'ALTER TABLE `abk` MODIFY COLUMN `kategori_tugas` VARCHAR(255) NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom uraian_tugas (TEXT agar indikator panjang tidak terpotong)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'uraian_tugas';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `uraian_tugas` TEXT NULL DEFAULT NULL',
    'ALTER TABLE `abk` MODIFY COLUMN `uraian_tugas` TEXT NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom nama_kegiatan (sinkronisasi kompatibilitas ABK non-PTP)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'nama_kegiatan';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `nama_kegiatan` TEXT NULL DEFAULT NULL',
    'ALTER TABLE `abk` MODIFY COLUMN `nama_kegiatan` TEXT NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom satuan_hasil
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'satuan_hasil';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `satuan_hasil` VARCHAR(150) NULL DEFAULT NULL',
    'ALTER TABLE `abk` MODIFY COLUMN `satuan_hasil` VARCHAR(150) NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom satuan
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'satuan';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `satuan` VARCHAR(150) NULL DEFAULT NULL',
    'ALTER TABLE `abk` MODIFY COLUMN `satuan` VARCHAR(150) NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom volume (DECIMAL agar mendukung volume desimal bila diperlukan)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'volume';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `volume` DECIMAL(10,2) NULL DEFAULT 0.00',
    'ALTER TABLE `abk` MODIFY COLUMN `volume` DECIMAL(10,2) NULL DEFAULT 0.00');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom volume_kerja
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'volume_kerja';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `volume_kerja` INT(11) NULL DEFAULT 0',
    'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom norma_jam (Jam Kerja Efektif per 1x pengerjaan, 4 desimal untuk konversi menit/berkas)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'norma_jam';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `norma_jam` DECIMAL(10,4) NULL DEFAULT 0.0000',
    'ALTER TABLE `abk` MODIFY COLUMN `norma_jam` DECIMAL(10,4) NULL DEFAULT 0.0000');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom waktu_penyelesaian (dalam menit)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'waktu_penyelesaian';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `waktu_penyelesaian` DECIMAL(10,2) NULL DEFAULT 0.00',
    'ALTER TABLE `abk` MODIFY COLUMN `waktu_penyelesaian` DECIMAL(10,2) NULL DEFAULT 0.00');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom norma_waktu (dalam menit)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'norma_waktu';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `norma_waktu` DECIMAL(10,2) NULL DEFAULT 0.00',
    'ALTER TABLE `abk` MODIFY COLUMN `norma_waktu` DECIMAL(10,2) NULL DEFAULT 0.00');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom keterangan (catatan rincian kegiatan / rumus kalkulator bertahap)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'keterangan';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `keterangan` TEXT NULL DEFAULT NULL',
    'ALTER TABLE `abk` MODIFY COLUMN `keterangan` TEXT NULL DEFAULT NULL');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Kolom file (lampiran opsional)
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND COLUMN_NAME = 'file';
SET @q = IF(@col_exists = 0,
    'ALTER TABLE `abk` ADD COLUMN `file` VARCHAR(255) NULL DEFAULT NULL',
    'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Index pencarian cepat per NIP & kode_butir
SELECT COUNT(*) INTO @idx_exists FROM INFORMATION_SCHEMA.STATISTICS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'abk' AND INDEX_NAME = 'idx_abk_nip_kode';
SET @q = IF(@idx_exists = 0,
    'ALTER TABLE `abk` ADD INDEX `idx_abk_nip_kode` (`nip`, `kode_butir`)',
    'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3. (Opsional) Pastikan kolom `file_spt` tersedia pada tabel `kegiatan`
SELECT COUNT(*) INTO @tbl_keg FROM INFORMATION_SCHEMA.TABLES
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'kegiatan';
SELECT COUNT(*) INTO @col_spt FROM INFORMATION_SCHEMA.COLUMNS
 WHERE TABLE_SCHEMA = @db AND TABLE_NAME = 'kegiatan' AND COLUMN_NAME = 'file_spt';
SET @q = IF(@tbl_keg > 0 AND @col_spt = 0,
    'ALTER TABLE `kegiatan` ADD COLUMN `file_spt` VARCHAR(255) NULL DEFAULT NULL AFTER `catatan_ket`',
    'SELECT 1');
PREPARE stmt FROM @q; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- [SEED_URAIAN_TUGAS_18_PTP]
-- ============================================================================
-- ISI URAIAN TUGAS MURNI ABK 18 PEGAWAI JF PTP (TANPA DATA UJI COBA)
-- Seluruh nilai volume & norma waktu diset 0 (siap diisi masing-masing PTP).
-- Data ABK pegawai non-PTP maupun data PTP yang sudah terisi TIDAK AKAN TERHAPUS.
-- ============================================================================

START TRANSACTION;

-- Bersihkan baris draf kosong lama milik 18 PTP (yang belum terisi angka) agar tidak duplikat
DELETE FROM `abk`
 WHERE `nip` IN ('196807161994032002', '198003052008011012', '197508172005012001', '197112072001122001', '197106012001121002', '197507062002122002', '198107172003122002', '197509142005012001', '197701112003122002', '197707042003121003', '197506132002121002', '198101012003121003', '197001182003122001', '198412302019022005', '198812262019022008', '198407072019021003', '199512312019022004', '198005042002122001')
   AND COALESCE(`volume`, 0) = 0
   AND COALESCE(`volume_kerja`, 0) = 0
   AND COALESCE(`norma_jam`, 0) = 0
   AND COALESCE(`waktu_penyelesaian`, 0) = 0
   AND COALESCE(`norma_waktu`, 0) = 0
   AND (`keterangan` IS NULL OR TRIM(`keterangan`) = '');

-- Pegawai: Nuryulinda, S.E., M.Pd. (196807161994032002 — PTP Ahli Madya)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A1', 'A. Tugas Utama PTP Ahli Madya', 'Menganalisis kebutuhan serta memimpin studi kelayakan pengembangan model dan aplikasi e-pembelajaran', 'Menganalisis kebutuhan serta memimpin studi kelayakan pengembangan model dan aplikasi e-pembelajaran', 'Laporan / Dokumen', 'Laporan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A2', 'A. Tugas Utama PTP Ahli Madya', 'Menyusun rancangan, standar layanan, pedoman pengelolaan, dan petunjuk pemanfaatan model/aplikasi e-pembelajaran', 'Menyusun rancangan, standar layanan, pedoman pengelolaan, dan petunjuk pemanfaatan model/aplikasi e-pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A3', 'A. Tugas Utama PTP Ahli Madya', 'Melaksanakan prosedur pengembangan serta memimpin pembuatan model/aplikasi berbasis e-pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin pembuatan model/aplikasi berbasis e-pembelajaran', 'Model / Aplikasi', 'Model / Aplikasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A4', 'A. Tugas Utama PTP Ahli Madya', 'Melaksanakan penerapan model/aplikasi e-pembelajaran (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model/aplikasi e-pembelajaran (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A5', 'A. Tugas Utama PTP Ahli Madya', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan model/aplikasi e-pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan model/aplikasi e-pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'A6', 'A. Tugas Utama PTP Ahli Madya', 'Mengendalikan, memantau, dan mengevaluasi penerapan serta pemanfaatan model/aplikasi e-pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi penerapan serta pemanfaatan model/aplikasi e-pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'D_ZI_MP1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Dokumen / Instrumen', 'Dokumen / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'D_ZI_MP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'D_ZI_MP2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'D_ZI_MP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'D_ZI_MP3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Dokumen Evidence', 'Dokumen Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'D_ZI_MP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '196807161994032002', 'D_ZI_MP4', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '196807161994032002' AND `kode_butir` = 'D_ZI_MP4');

-- Pegawai: Tommy Marsan, S.Kom., M.I.P. (198003052008011012 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'C_KP1', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Konten / Kegiatan', 'Konten / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'C_KP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'C_KP2', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'C_KP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'C_KP3', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan / Laporan', 'Layanan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'C_KP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'C_KP4', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'C_KP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ZI_LP1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Peningkatan Kualitas Layanan Publik (Anggota Tim)', 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.', 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.', 'Layanan / Kegiatan', 'Layanan / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ZI_LP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ZI_LP2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Peningkatan Kualitas Layanan Publik (Anggota Tim)', 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.', 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.', 'Data / Rekapitulasi', 'Data / Rekapitulasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ZI_LP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ZI_LP3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Peningkatan Kualitas Layanan Publik (Anggota Tim)', 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.', 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ZI_LP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan', 'Program Kerja Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit', 'Kertas Kerja Audit', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu', 'Catatan Hasil Reviu', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan', 'Laporan Hasil Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_5', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI', 'Data Responden e-SPI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_SPI_6', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat', 'Notula Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_SPI_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ULT_SKM1', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Pengelolaan Aplikasi & Instrumen SKM: Mengelola dan memutakhirkan tautan/sistem aplikasi e-Survei Kepuasan Masyarakat BGTK Lampung.', 'Pengelolaan Aplikasi & Instrumen SKM: Mengelola dan memutakhirkan tautan/sistem aplikasi e-Survei Kepuasan Masyarakat BGTK Lampung.', 'Sistem / Instrumen', 'Sistem / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ULT_SKM1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ULT_SKM2', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Rekapitulasi & Analisis Data SKM: Merekapitulasi hasil penilaian kepuasan masyarakat secara berkala (bulanan/triwulanan).', 'Rekapitulasi & Analisis Data SKM: Merekapitulasi hasil penilaian kepuasan masyarakat secara berkala (bulanan/triwulanan).', 'Rekapitulasi Data', 'Rekapitulasi Data', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ULT_SKM2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198003052008011012', 'D_ULT_SKM3', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Penyusunan Laporan Indeks Kepuasan: Menyusun draf Laporan Hasil SKM dan rekomendasi perbaikan kualitas layanan publik kepada Pimpinan.', 'Penyusunan Laporan Indeks Kepuasan: Menyusun draf Laporan Hasil SKM dan rekomendasi perbaikan kualitas layanan publik kepada Pimpinan.', 'Laporan & Infografis', 'Laporan & Infografis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198003052008011012' AND `kode_butir` = 'D_ULT_SKM3');

-- Pegawai: Emilia Zulaiha Zahara, S.Si., M.M (197508172005012001 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'D_ZI_SEK1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Tim Utama (Sekretaris)', 'Mengoordinasikan pengumpulan draf dokumen dan Lembar Kerja Evaluasi (LKE) berdasarkan PermenPANRB Nomor 90 Tahun 2021 jo Nomor 5 Tahun 2024 dari seluruh area perubahan.', 'Mengoordinasikan pengumpulan draf dokumen dan Lembar Kerja Evaluasi (LKE) berdasarkan PermenPANRB Nomor 90 Tahun 2021 jo Nomor 5 Tahun 2024 dari seluruh area perubahan.', 'Dokumen LKE', 'Dokumen LKE', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'D_ZI_SEK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'D_ZI_SEK2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Tim Utama (Sekretaris)', 'Menyelaraskan, merekapitulasi, dan mengevaluasi kelengkapan draf laporan progres ZI sebelum diajukan secara final kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Menyelaraskan, merekapitulasi, dan mengevaluasi kelengkapan draf laporan progres ZI sebelum diajukan secara final kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Draf Laporan Progres', 'Draf Laporan Progres', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'D_ZI_SEK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197508172005012001', 'D_ZI_SEK3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Tim Utama (Sekretaris)', 'Menjadi narahubung utama dalam memfasilitasi komunikasi, sinkronisasi jadwal, dan pengawasan antar tim kerja guna mendukung percepatan terwujudnya WBK.', 'Menjadi narahubung utama dalam memfasilitasi komunikasi, sinkronisasi jadwal, dan pengawasan antar tim kerja guna mendukung percepatan terwujudnya WBK.', 'Kegiatan Koordinasi', 'Kegiatan Koordinasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197508172005012001' AND `kode_butir` = 'D_ZI_SEK3');

-- Pegawai: Tentrem Desilowati, M.Pd. (197112072001122001 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'C_DE1', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'C_DE1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'C_DE2', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'C_DE2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'C_DE3', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'C_DE3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'C_DE4', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Kelas / Kegiatan', 'Kelas / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'C_DE4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'C_DE5', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Laporan / Dokumen', 'Laporan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'C_DE5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_1', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Data Pelaksanaan Anggaran', 'Data Pelaksanaan Anggaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_2', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Lembar Kerja Penilaian', 'Lembar Kerja Penilaian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_3', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Dokumen Evaluasi RPD', 'Dokumen Evaluasi RPD', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_4', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Dokumen Capaian IKPA', 'Dokumen Capaian IKPA', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_5', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Dokumen Identifikasi Risiko', 'Dokumen Identifikasi Risiko', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_PIPK_6', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Kertas Kerja Pemeriksaan', 'Kertas Kerja Pemeriksaan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_PIPK_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_ZI_SDM_K1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Ketua Tim)', 'Pelaporan & Pengawasan: Mengoordinasikan pemutakhiran data SIMPEG/SIASN, penegakan kode etik, dan melaporkan progres manajemen SDM kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Pelaporan & Pengawasan: Mengoordinasikan pemutakhiran data SIMPEG/SIASN, penegakan kode etik, dan melaporkan progres manajemen SDM kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Laporan / Kegiatan', 'Laporan / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_ZI_SDM_K1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_ZI_SDM1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Ketua Tim)', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Dokumen Rekapitulasi SDM', 'Dokumen Rekapitulasi SDM', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_ZI_SDM1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_ZI_SDM2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Ketua Tim)', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Draf Peta Jabatan', 'Draf Peta Jabatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_ZI_SDM2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197112072001122001', 'D_ZI_SDM3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Ketua Tim)', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Berkas Evidence ZI', 'Berkas Evidence ZI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197112072001122001' AND `kode_butir` = 'D_ZI_SDM3');

-- Pegawai: Kamil, S.S., M.Pd. (197106012001121002 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'D_ZI_AK_K1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Ketua Tim)', 'Keterlibatan Pimpinan: Mengoordinasikan penyiapan draf target kinerja dan Perjanjian Kinerja (PK) yang melibatkan pimpinan untuk disahkan dan ditetapkan oleh Kepala BGTK.', 'Keterlibatan Pimpinan: Mengoordinasikan penyiapan draf target kinerja dan Perjanjian Kinerja (PK) yang melibatkan pimpinan untuk disahkan dan ditetapkan oleh Kepala BGTK.', 'Dokumen PK', 'Dokumen PK', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'D_ZI_AK_K1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'D_ZI_AK_K2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Ketua Tim)', 'Pengelolaan SAKIP: Mengoordinasikan penyusunan draf Indikator Kinerja Utama (IKU), pelaporan kinerja (LAKIP), dan evaluasi SAKIP internal.', 'Pengelolaan SAKIP: Mengoordinasikan penyusunan draf Indikator Kinerja Utama (IKU), pelaporan kinerja (LAKIP), dan evaluasi SAKIP internal.', 'Dokumen SAKIP / LAKIP', 'Dokumen SAKIP / LAKIP', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'D_ZI_AK_K2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197106012001121002', 'D_ZI_AK_K3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Ketua Tim)', 'Peningkatan Kapasitas & Pelaporan: Mengoordinasikan upaya peningkatan kapasitas SDM pengelola akuntabilitas kinerja dan melaporkan capaiannya kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Peningkatan Kapasitas & Pelaporan: Mengoordinasikan upaya peningkatan kapasitas SDM pengelola akuntabilitas kinerja dan melaporkan capaiannya kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Laporan / Kegiatan', 'Laporan / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197106012001121002' AND `kode_butir` = 'D_ZI_AK_K3');

-- Pegawai: Cecilia Yuliana, S.E., M.M (197507062002122002 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'D_ZI_MP1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Dokumen / Instrumen', 'Dokumen / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'D_ZI_MP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'D_ZI_MP2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'D_ZI_MP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'D_ZI_MP3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Dokumen Evidence', 'Dokumen Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'D_ZI_MP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197507062002122002', 'D_ZI_MP4', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197507062002122002' AND `kode_butir` = 'D_ZI_MP4');

-- Pegawai: Diana Sari Dj., S.Si., M.T (198107172003122002 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_ZI_MP1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Dokumen / Instrumen', 'Dokumen / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_ZI_MP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_ZI_MP2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_ZI_MP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_ZI_MP3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Dokumen Evidence', 'Dokumen Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_ZI_MP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_ZI_MP4', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_ZI_MP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_DWP_SEK1', 'D.2 Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan — Sekretaris DWP', 'Mengelola administrasi dan tata usaha organisasi Dharma Wanita Persatuan (DWP) secara menyeluruh.', 'Mengelola administrasi dan tata usaha organisasi Dharma Wanita Persatuan (DWP) secara menyeluruh.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_DWP_SEK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_DWP_SEK2', 'D.2 Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan — Sekretaris DWP', 'Mengonsep, meregistrasi, dan mendistribusikan surat masuk serta surat keluar DWP.', 'Mengonsep, meregistrasi, dan mendistribusikan surat masuk serta surat keluar DWP.', 'Dokumen / Surat', 'Dokumen / Surat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_DWP_SEK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_DWP_SEK3', 'D.2 Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan — Sekretaris DWP', 'Menyiapkan agenda, bahan rapat, dan menyusun notulensi untuk setiap rapat pengurus maupun rapat paripurna anggota DWP.', 'Menyiapkan agenda, bahan rapat, dan menyusun notulensi untuk setiap rapat pengurus maupun rapat paripurna anggota DWP.', 'Notula / Kegiatan', 'Notula / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_DWP_SEK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_DWP_SEK4', 'D.2 Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan — Sekretaris DWP', 'Menyusun Laporan Pelaksanaan Kegiatan (LPK) berkala dan laporan tahunan organisasi DWP.', 'Menyusun Laporan Pelaksanaan Kegiatan (LPK) berkala dan laporan tahunan organisasi DWP.', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_DWP_SEK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198107172003122002', 'D_DWP_SEK5', 'D.2 Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan — Sekretaris DWP', 'Mengelola, mengklasifikasi, dan memelihara arsip serta dokumen legal organisasi DWP.', 'Mengelola, mengklasifikasi, dan memelihara arsip serta dokumen legal organisasi DWP.', 'Dokumen Arsip', 'Dokumen Arsip', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198107172003122002' AND `kode_butir` = 'D_DWP_SEK5');

-- Pegawai: Wiwi Fitriyani, S.Psi., M.Pd. (197509142005012001 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_ZI_MP1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Dokumen / Instrumen', 'Dokumen / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_ZI_MP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_ZI_MP2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_ZI_MP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_ZI_MP3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Dokumen Evidence', 'Dokumen Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_ZI_MP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_ZI_MP4', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Manajemen Perubahan (Anggota Tim)', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_ZI_MP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_MAGANG_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Kegiatan Pembimbingan', 'Kegiatan Pembimbingan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_MAGANG_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_MAGANG_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Dokumen Evaluasi Bulanan', 'Dokumen Evaluasi Bulanan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_MAGANG_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_MAGANG_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Laporan Evaluasi Akhir', 'Laporan Evaluasi Akhir', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_MAGANG_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_1', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.', 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.', 'Dokumen Rencana Tindak', 'Dokumen Rencana Tindak', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_2', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan langkah konkret perubahan di unit kerja serta mengadministrasikan seluruh tahapan pelaksanaan rencana tindak secara konsisten.', 'Melaksanakan langkah konkret perubahan di unit kerja serta mengadministrasikan seluruh tahapan pelaksanaan rencana tindak secara konsisten.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_3', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan internalisasi rencana tindak perubahan dan rencana aksi Reformasi Birokrasi kepada pegawai melalui pertemuan rutin berbagi pengetahuan, sosialisasi, atau pelatihan kantor sendiri.', 'Melaksanakan internalisasi rencana tindak perubahan dan rencana aksi Reformasi Birokrasi kepada pegawai melalui pertemuan rutin berbagi pengetahuan, sosialisasi, atau pelatihan kantor sendiri.', 'Kegiatan Sosialisasi', 'Kegiatan Sosialisasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_4', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Memberikan keyakinan, keteladanan perilaku, serta menggerakkan partisipasi aktif seluruh pegawai untuk menerapkan budaya kerja positif menuju unit kerja yang lebih baik.', 'Memberikan keyakinan, keteladanan perilaku, serta menggerakkan partisipasi aktif seluruh pegawai untuk menerapkan budaya kerja positif menuju unit kerja yang lebih baik.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_5', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Merumuskan alternatif solusi atas kendala perubahan serta memfasilitasi mediasi penyelesaian masalah dan komunikasi dua arah antara pegawai dengan pengambil keputusan.', 'Merumuskan alternatif solusi atas kendala perubahan serta memfasilitasi mediasi penyelesaian masalah dan komunikasi dua arah antara pegawai dengan pengambil keputusan.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_6', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan koordinasi pertukaran pengetahuan dan replikasi kemajuan perubahan antar unit kerja melalui pertemuan Forum Agen Perubahan bersama Tim Reformasi Birokrasi Internal.', 'Melaksanakan koordinasi pertukaran pengetahuan dan replikasi kemajuan perubahan antar unit kerja melalui pertemuan Forum Agen Perubahan bersama Tim Reformasi Birokrasi Internal.', 'Kegiatan Forum', 'Kegiatan Forum', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_7', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Mengikuti kegiatan pembinaan dan pengembangan kapasitas Agen Perubahan melalui pelatihan, studi banding, lokakarya, seminar, atau diskusi kelompok terpumpun.', 'Mengikuti kegiatan pembinaan dan pengembangan kapasitas Agen Perubahan melalui pelatihan, studi banding, lokakarya, seminar, atau diskusi kelompok terpumpun.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_7');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_8', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan pemantauan dan evaluasi mandiri secara berkala terhadap perkembangan capaian target kinerja dan efektivitas proses pelaksanaan rencana tindak perubahan.', 'Melaksanakan pemantauan dan evaluasi mandiri secara berkala terhadap perkembangan capaian target kinerja dan efektivitas proses pelaksanaan rencana tindak perubahan.', 'Kegiatan Monev', 'Kegiatan Monev', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_8');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197509142005012001', 'D_AGEN_9', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Menyusun laporan tertulis hasil pemantauan dan evaluasi pelaksanaan rencana tindak yang memuat capaian kerja, hambatan, serta usulan pemecahan masalah kepada pimpinan instansi dan Tim Reformasi Birokrasi Internal.', 'Menyusun laporan tertulis hasil pemantauan dan evaluasi pelaksanaan rencana tindak yang memuat capaian kerja, hambatan, serta usulan pemecahan masalah kepada pimpinan instansi dan Tim Reformasi Birokrasi Internal.', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197509142005012001' AND `kode_butir` = 'D_AGEN_9');

-- Pegawai: Nurningsih, S.T., M.Stat. (197701112003122002 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'C_DE1', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'C_DE1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'C_DE2', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'C_DE2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'C_DE3', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'C_DE3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'C_DE4', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Kelas / Kegiatan', 'Kelas / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'C_DE4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'C_DE5', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Laporan / Dokumen', 'Laporan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'C_DE5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'D_ZI_SDM1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Dokumen Rekapitulasi SDM', 'Dokumen Rekapitulasi SDM', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'D_ZI_SDM1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'D_ZI_SDM2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Draf Peta Jabatan', 'Draf Peta Jabatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'D_ZI_SDM2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197701112003122002', 'D_ZI_SDM3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Berkas Evidence ZI', 'Berkas Evidence ZI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197701112003122002' AND `kode_butir` = 'D_ZI_SDM3');

-- Pegawai: Tri Wibawanto, S.Si., M.Si (197707042003121003 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_KOORD_JF', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Mengoordinasikan pembagian peran, peta jalan (roadmap), dan penyelarasan tugas seluruh Pejabat Fungsional Pengembang Teknologi Pembelajaran (PTP) dalam mendukung program strategis BGTK Provinsi Lampung', 'Mengoordinasikan pembagian peran, peta jalan (roadmap), dan penyelarasan tugas seluruh Pejabat Fungsional Pengembang Teknologi Pembelajaran (PTP) dalam mendukung program strategis BGTK Provinsi Lampung', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_KOORD_JF');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_DE1', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_DE1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_DE2', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_DE2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_DE3', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_DE3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_DE4', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Kelas / Kegiatan', 'Kelas / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_DE4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'C_DE5', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Anggota)', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Laporan / Dokumen', 'Laporan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'C_DE5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_ZI_TL1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Dokumen SOP', 'Dokumen SOP', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_ZI_TL1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_ZI_TL2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Dokumen / Sistem', 'Dokumen / Sistem', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_ZI_TL2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_ZI_TL3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_ZI_TL3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_MAGANG_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Kegiatan Pembimbingan', 'Kegiatan Pembimbingan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_MAGANG_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_MAGANG_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Dokumen Evaluasi Bulanan', 'Dokumen Evaluasi Bulanan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_MAGANG_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_MAGANG_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Laporan Evaluasi Akhir', 'Laporan Evaluasi Akhir', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_MAGANG_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_1', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.', 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.', 'Dokumen Rencana Tindak', 'Dokumen Rencana Tindak', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_2', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan langkah konkret perubahan di unit kerja serta mengadministrasikan seluruh tahapan pelaksanaan rencana tindak secara konsisten.', 'Melaksanakan langkah konkret perubahan di unit kerja serta mengadministrasikan seluruh tahapan pelaksanaan rencana tindak secara konsisten.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_3', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan internalisasi rencana tindak perubahan dan rencana aksi Reformasi Birokrasi kepada pegawai melalui pertemuan rutin berbagi pengetahuan, sosialisasi, atau pelatihan kantor sendiri.', 'Melaksanakan internalisasi rencana tindak perubahan dan rencana aksi Reformasi Birokrasi kepada pegawai melalui pertemuan rutin berbagi pengetahuan, sosialisasi, atau pelatihan kantor sendiri.', 'Kegiatan Sosialisasi', 'Kegiatan Sosialisasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_4', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Memberikan keyakinan, keteladanan perilaku, serta menggerakkan partisipasi aktif seluruh pegawai untuk menerapkan budaya kerja positif menuju unit kerja yang lebih baik.', 'Memberikan keyakinan, keteladanan perilaku, serta menggerakkan partisipasi aktif seluruh pegawai untuk menerapkan budaya kerja positif menuju unit kerja yang lebih baik.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_5', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Merumuskan alternatif solusi atas kendala perubahan serta memfasilitasi mediasi penyelesaian masalah dan komunikasi dua arah antara pegawai dengan pengambil keputusan.', 'Merumuskan alternatif solusi atas kendala perubahan serta memfasilitasi mediasi penyelesaian masalah dan komunikasi dua arah antara pegawai dengan pengambil keputusan.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_6', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan koordinasi pertukaran pengetahuan dan replikasi kemajuan perubahan antar unit kerja melalui pertemuan Forum Agen Perubahan bersama Tim Reformasi Birokrasi Internal.', 'Melaksanakan koordinasi pertukaran pengetahuan dan replikasi kemajuan perubahan antar unit kerja melalui pertemuan Forum Agen Perubahan bersama Tim Reformasi Birokrasi Internal.', 'Kegiatan Forum', 'Kegiatan Forum', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_7', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Mengikuti kegiatan pembinaan dan pengembangan kapasitas Agen Perubahan melalui pelatihan, studi banding, lokakarya, seminar, atau diskusi kelompok terpumpun.', 'Mengikuti kegiatan pembinaan dan pengembangan kapasitas Agen Perubahan melalui pelatihan, studi banding, lokakarya, seminar, atau diskusi kelompok terpumpun.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_7');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_8', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Melaksanakan pemantauan dan evaluasi mandiri secara berkala terhadap perkembangan capaian target kinerja dan efektivitas proses pelaksanaan rencana tindak perubahan.', 'Melaksanakan pemantauan dan evaluasi mandiri secara berkala terhadap perkembangan capaian target kinerja dan efektivitas proses pelaksanaan rencana tindak perubahan.', 'Kegiatan Monev', 'Kegiatan Monev', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_8');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_AGEN_9', 'D.3 Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan', 'Menyusun laporan tertulis hasil pemantauan dan evaluasi pelaksanaan rencana tindak yang memuat capaian kerja, hambatan, serta usulan pemecahan masalah kepada pimpinan instansi dan Tim Reformasi Birokrasi Internal.', 'Menyusun laporan tertulis hasil pemantauan dan evaluasi pelaksanaan rencana tindak yang memuat capaian kerja, hambatan, serta usulan pemecahan masalah kepada pimpinan instansi dan Tim Reformasi Birokrasi Internal.', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_AGEN_9');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_KORPRI_WK1', 'D.4 Keterlibatan di Tim Pendukung Internal — Wakil Ketua KORPRI', 'Membantu Ketua dalam merumuskan, merencanakan, dan mengevaluasi pelaksanaan program kerja KORPRI di lingkungan Balai GTK Provinsi Lampung.', 'Membantu Ketua dalam merumuskan, merencanakan, dan mengevaluasi pelaksanaan program kerja KORPRI di lingkungan Balai GTK Provinsi Lampung.', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_KORPRI_WK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_KORPRI_WK2', 'D.4 Keterlibatan di Tim Pendukung Internal — Wakil Ketua KORPRI', 'Mewakili Ketua KORPRI dalam menghadiri pertemuan, memimpin rapat, atau melaksanakan tugas organisasi lainnya apabila Ketua sedang berhalangan.', 'Mewakili Ketua KORPRI dalam menghadiri pertemuan, memimpin rapat, atau melaksanakan tugas organisasi lainnya apabila Ketua sedang berhalangan.', 'Kegiatan / Rapat', 'Kegiatan / Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_KORPRI_WK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_KORPRI_WK3', 'D.4 Keterlibatan di Tim Pendukung Internal — Wakil Ketua KORPRI', 'Melakukan pengawasan dan pengendalian teknis terhadap pelaksanaan kegiatan operasional kepengurusan KORPRI.', 'Melakukan pengawasan dan pengendalian teknis terhadap pelaksanaan kegiatan operasional kepengurusan KORPRI.', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_KORPRI_WK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197707042003121003', 'D_KORPRI_WK4', 'D.4 Keterlibatan di Tim Pendukung Internal — Wakil Ketua KORPRI', 'Memberikan pertimbangan, saran, dan masukan strategis kepada Ketua terkait pengembangan kepengurusan organisasi dan penyelesaian isu-isu keanggotaan.', 'Memberikan pertimbangan, saran, dan masukan strategis kepada Ketua terkait pengembangan kepengurusan organisasi dan penyelesaian isu-isu keanggotaan.', 'Masukan / Kegiatan', 'Masukan / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197707042003121003' AND `kode_butir` = 'D_KORPRI_WK4');

-- Pegawai: Yudi Setiadi, S.T., M.Pd. (197506132002121002 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'D_ZI_TL1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Dokumen SOP', 'Dokumen SOP', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'D_ZI_TL1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'D_ZI_TL2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Dokumen / Sistem', 'Dokumen / Sistem', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'D_ZI_TL2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197506132002121002', 'D_ZI_TL3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197506132002121002' AND `kode_butir` = 'D_ZI_TL3');

-- Pegawai: Dr. Agung Sedayu, S.Si., M.T. (198101012003121003 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'C_KP1', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Konten / Kegiatan', 'Konten / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'C_KP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'C_KP2', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'C_KP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'C_KP3', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan / Laporan', 'Layanan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'C_KP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'C_KP4', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'C_KP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_ZI_AK1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Anggota Tim)', 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.', 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.', 'Dokumen', 'Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_ZI_AK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_ZI_AK2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Anggota Tim)', 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.', 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_ZI_AK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_ZI_AK3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Akuntabilitas (Anggota Tim)', 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.', 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_ZI_AK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan', 'Program Kerja Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit', 'Kertas Kerja Audit', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu', 'Catatan Hasil Reviu', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan', 'Laporan Hasil Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_5', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI', 'Data Responden e-SPI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198101012003121003', 'D_SPI_6', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat', 'Notula Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198101012003121003' AND `kode_butir` = 'D_SPI_6');

-- Pegawai: Ferismayanti, M.Pd. (197001182003122001 — PTP Ahli Muda)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A1', 'A. Tugas Utama PTP Ahli Muda', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian', 'Laporan Kajian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A2', 'A. Tugas Utama PTP Ahli Muda', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A3', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia', 'Produk Hypermedia', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A4', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A5', 'A. Tugas Utama PTP Ahli Muda', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'A6', 'A. Tugas Utama PTP Ahli Muda', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'D_ZI_PP1', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'D_ZI_PP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'D_ZI_PP2', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'D_ZI_PP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '197001182003122001', 'D_ZI_PP3', 'D. Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '197001182003122001' AND `kode_butir` = 'D_ZI_PP3');

-- Pegawai: Lilis Setya Rini, S.Kom, M.T.I. (198412302019022005 — PTP Ahli Pertama)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A1', 'A. Tugas Utama PTP Ahli Pertama', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis', 'Laporan Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A2', 'A. Tugas Utama PTP Ahli Pertama', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A3', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran', 'Media Pembelajaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A4', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A5', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'A6', 'A. Tugas Utama PTP Ahli Pertama', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'C_KETUA', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Ketua Tim)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Kemitraan dan Publikasi (Ketua Tim Kerja)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Kemitraan dan Publikasi (Ketua Tim Kerja)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'C_KETUA');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'C_KP1', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Ketua Tim)', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Konten / Kegiatan', 'Konten / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'C_KP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'C_KP2', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Ketua Tim)', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'C_KP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'C_KP3', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Ketua Tim)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan / Laporan', 'Layanan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'C_KP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'C_KP4', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Ketua Tim)', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'C_KP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_1', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Data Pelaksanaan Anggaran', 'Data Pelaksanaan Anggaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_2', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Lembar Kerja Penilaian', 'Lembar Kerja Penilaian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_3', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Dokumen Evaluasi RPD', 'Dokumen Evaluasi RPD', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_4', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Dokumen Capaian IKPA', 'Dokumen Capaian IKPA', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_5', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Dokumen Identifikasi Risiko', 'Dokumen Identifikasi Risiko', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_PIPK_6', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Kertas Kerja Pemeriksaan', 'Kertas Kerja Pemeriksaan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_PIPK_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SAKIP_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Data / Laporan', 'Data / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SAKIP_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SAKIP_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Dokumen / Naskah', 'Dokumen / Naskah', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SAKIP_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SAKIP_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SAKIP_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SAKIP_4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Hasil Analisis', 'Hasil Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SAKIP_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ZI_PP1', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ZI_PP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ZI_PP2', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ZI_PP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ZI_PP3', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ZI_PP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_1', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan', 'Program Kerja Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_2', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit', 'Kertas Kerja Audit', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_3', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu', 'Catatan Hasil Reviu', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_4', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan', 'Laporan Hasil Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_5', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI', 'Data Responden e-SPI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_SPI_6', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat', 'Notula Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_SPI_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ULT_BO1', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Bahan Konsultasi', 'Bahan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ULT_BO1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ULT_BO2', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Layanan Konsultasi', 'Layanan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ULT_BO2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_ULT_BO3', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Data Tervalidasi', 'Data Tervalidasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_ULT_BO3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_MAGANG_1', 'D.6 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Kegiatan Pembimbingan', 'Kegiatan Pembimbingan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_MAGANG_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_MAGANG_2', 'D.6 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Dokumen Evaluasi Bulanan', 'Dokumen Evaluasi Bulanan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_MAGANG_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198412302019022005', 'D_MAGANG_3', 'D.6 Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Laporan Evaluasi Akhir', 'Laporan Evaluasi Akhir', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198412302019022005' AND `kode_butir` = 'D_MAGANG_3');

-- Pegawai: Destri Melyanda, M.I.Kom (198812262019022008 — PTP Ahli Pertama)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A1', 'A. Tugas Utama PTP Ahli Pertama', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis', 'Laporan Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A2', 'A. Tugas Utama PTP Ahli Pertama', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A3', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran', 'Media Pembelajaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A4', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A5', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'A6', 'A. Tugas Utama PTP Ahli Pertama', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_KETUA', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Data dan Evaluasi (Ketua Tim Kerja)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Data dan Evaluasi (Ketua Tim Kerja)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_KETUA');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_DE1', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_DE1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_DE2', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_DE2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_DE3', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Berkas', 'Berkas', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_DE3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_DE4', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Kelas / Kegiatan', 'Kelas / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_DE4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'C_DE5', 'C. Tugas Inti Tim Kerja Data dan Evaluasi (Ketua Tim)', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Laporan / Dokumen', 'Laporan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'C_DE5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_1', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Data Pelaksanaan Anggaran', 'Data Pelaksanaan Anggaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_2', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Lembar Kerja Penilaian', 'Lembar Kerja Penilaian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_3', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Dokumen Evaluasi RPD', 'Dokumen Evaluasi RPD', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_4', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Dokumen Capaian IKPA', 'Dokumen Capaian IKPA', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_5', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Dokumen Identifikasi Risiko', 'Dokumen Identifikasi Risiko', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_PIPK_6', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Kertas Kerja Pemeriksaan', 'Kertas Kerja Pemeriksaan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_PIPK_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SAKIP_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Data / Laporan', 'Data / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SAKIP_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SAKIP_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Dokumen / Naskah', 'Dokumen / Naskah', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SAKIP_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SAKIP_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SAKIP_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SAKIP_4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Hasil Analisis', 'Hasil Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SAKIP_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ZI_PP1', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ZI_PP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ZI_PP2', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ZI_PP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ZI_PP3', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ZI_PP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_1', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan', 'Program Kerja Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_2', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit', 'Kertas Kerja Audit', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_3', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu', 'Catatan Hasil Reviu', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_4', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan', 'Laporan Hasil Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_5', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI', 'Data Responden e-SPI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_SPI_6', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat', 'Notula Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_SPI_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ULT_BO1', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Bahan Konsultasi', 'Bahan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ULT_BO1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ULT_BO2', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Layanan Konsultasi', 'Layanan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ULT_BO2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198812262019022008', 'D_ULT_BO3', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Data Tervalidasi', 'Data Tervalidasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198812262019022008' AND `kode_butir` = 'D_ULT_BO3');

-- Pegawai: Nasib Wasito, S.E., M.Pd (198407072019021003 — PTP Ahli Pertama)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A1', 'A. Tugas Utama PTP Ahli Pertama', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis', 'Laporan Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A2', 'A. Tugas Utama PTP Ahli Pertama', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A3', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran', 'Media Pembelajaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A4', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A5', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'A6', 'A. Tugas Utama PTP Ahli Pertama', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'C_KETUA', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Ketua Tim)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Peningkatan Kompetensi (Ketua Tim Kerja)', 'Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi Tim Kerja Peningkatan Kompetensi (Ketua Tim Kerja)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'C_KETUA');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Ketua Tim)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Ketua Tim)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Ketua Tim)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Ketua Tim)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_1', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Data Pelaksanaan Anggaran', 'Data Pelaksanaan Anggaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_2', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Lembar Kerja Penilaian', 'Lembar Kerja Penilaian', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_3', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Dokumen Evaluasi RPD', 'Dokumen Evaluasi RPD', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_4', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Dokumen Capaian IKPA', 'Dokumen Capaian IKPA', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_5', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Dokumen Identifikasi Risiko', 'Dokumen Identifikasi Risiko', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_PIPK_6', 'D.1 Keterlibatan di Tim Pendukung Internal — PIPK — Tim Penilai (Anggota)', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Kertas Kerja Pemeriksaan', 'Kertas Kerja Pemeriksaan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_PIPK_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SAKIP_1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Data / Laporan', 'Data / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SAKIP_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SAKIP_2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Dokumen / Naskah', 'Dokumen / Naskah', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SAKIP_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SAKIP_3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SAKIP_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SAKIP_4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim SAKIP (Anggota)', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Hasil Analisis', 'Hasil Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SAKIP_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ZI_PP1', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Dokumen / Laporan', 'Dokumen / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ZI_PP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ZI_PP2', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ZI_PP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ZI_PP3', 'D.3 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penguatan Pengawasan (Anggota Tim)', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ZI_PP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_1', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan', 'Program Kerja Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_2', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit', 'Kertas Kerja Audit', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_3', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu', 'Catatan Hasil Reviu', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_4', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan', 'Laporan Hasil Pengawasan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_5', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI', 'Data Responden e-SPI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_SPI_6', 'D.4 Keterlibatan di Tim Pendukung Internal — Tim SPI (Anggota)', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat', 'Notula Rapat', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_SPI_6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ULT_BO1', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Bahan Konsultasi', 'Bahan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ULT_BO1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ULT_BO2', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Layanan Konsultasi', 'Layanan Konsultasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ULT_BO2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198407072019021003', 'D_ULT_BO3', 'D.5 Keterlibatan di Tim Pendukung Internal — Tim ULT — Back Office (Anggota ULT)', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Data Tervalidasi', 'Data Tervalidasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198407072019021003' AND `kode_butir` = 'D_ULT_BO3');

-- Pegawai: Nur Indah Sari, S.I.Kom (199512312019022004 — PTP Ahli Pertama)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A1', 'A. Tugas Utama PTP Ahli Pertama', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis', 'Laporan Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A2', 'A. Tugas Utama PTP Ahli Pertama', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A3', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran', 'Media Pembelajaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A4', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A5', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'A6', 'A. Tugas Utama PTP Ahli Pertama', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'C_KP1', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Konten / Kegiatan', 'Konten / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'C_KP1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'C_KP2', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'C_KP2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'C_KP3', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan / Laporan', 'Layanan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'C_KP3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'C_KP4', 'C. Tugas Inti Tim Kerja Kemitraan dan Publikasi (Anggota)', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Laporan', 'Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'C_KP4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ZI_TL1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Dokumen SOP', 'Dokumen SOP', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ZI_TL1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ZI_TL2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Dokumen / Sistem', 'Dokumen / Sistem', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ZI_TL2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ZI_TL3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Tata Laksana (Anggota Tim)', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Berkas Evidence', 'Berkas Evidence', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ZI_TL3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ULT_SKM1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Pengelolaan Aplikasi & Instrumen SKM: Mengelola dan memutakhirkan tautan/sistem aplikasi e-Survei Kepuasan Masyarakat BGTK Lampung.', 'Pengelolaan Aplikasi & Instrumen SKM: Mengelola dan memutakhirkan tautan/sistem aplikasi e-Survei Kepuasan Masyarakat BGTK Lampung.', 'Sistem / Instrumen', 'Sistem / Instrumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ULT_SKM1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ULT_SKM2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Rekapitulasi & Analisis Data SKM: Merekapitulasi hasil penilaian kepuasan masyarakat secara berkala (bulanan/triwulanan).', 'Rekapitulasi & Analisis Data SKM: Merekapitulasi hasil penilaian kepuasan masyarakat secara berkala (bulanan/triwulanan).', 'Rekapitulasi Data', 'Rekapitulasi Data', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ULT_SKM2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '199512312019022004', 'D_ULT_SKM3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim ULT — Survei Kepuasan (Anggota ULT)', 'Penyusunan Laporan Indeks Kepuasan: Menyusun draf Laporan Hasil SKM dan rekomendasi perbaikan kualitas layanan publik kepada Pimpinan.', 'Penyusunan Laporan Indeks Kepuasan: Menyusun draf Laporan Hasil SKM dan rekomendasi perbaikan kualitas layanan publik kepada Pimpinan.', 'Laporan & Infografis', 'Laporan & Infografis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '199512312019022004' AND `kode_butir` = 'D_ULT_SKM3');

-- Pegawai: Erma Listiana, M.T (198005042002122001 — PTP Ahli Pertama)
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A1', 'A. Tugas Utama PTP Ahli Pertama', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis', 'Laporan Analisis', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A2', 'A. Tugas Utama PTP Ahli Pertama', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan', 'Dokumen Rancangan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A3', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran', 'Media Pembelajaran', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A4', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A5', 'A. Tugas Utama PTP Ahli Pertama', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'A6', 'A. Tugas Utama PTP Ahli Pertama', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'A6');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'B1', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Program / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'B1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'B2', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'B2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'B3', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'B3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'B4', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'B4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'B5', 'B. Peran Utama pada Program / Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'B5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'C_PK1', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Dokumen / Modul', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'C_PK1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'C_PK2', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Kegiatan / Dokumen', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'C_PK2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'C_PK3', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'C_PK3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'C_PK4', 'C. Tugas Inti Tim Kerja Peningkatan Kompetensi (Anggota)', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Kegiatan / Laporan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'C_PK4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_ZI_SDM1', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Dokumen Rekapitulasi SDM', 'Dokumen Rekapitulasi SDM', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_ZI_SDM1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_ZI_SDM2', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Draf Peta Jabatan', 'Draf Peta Jabatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_ZI_SDM2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_ZI_SDM3', 'D.1 Keterlibatan di Tim Pendukung Internal — Tim Pembangunan ZI WBK — Penataan Manajemen SDM (Anggota Tim)', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Berkas Evidence ZI', 'Berkas Evidence ZI', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_ZI_SDM3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K1', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Mengoordinasikan pelaksanaan rencana kerja pengendalian Gratifikasi serta memberikan saran dan pertimbangan strategis terkait kebijakan pengendalian Gratifikasi kepada pimpinan unit kerja.', 'Mengoordinasikan pelaksanaan rencana kerja pengendalian Gratifikasi serta memberikan saran dan pertimbangan strategis terkait kebijakan pengendalian Gratifikasi kepada pimpinan unit kerja.', 'Dokumen / Kegiatan', 'Dokumen / Kegiatan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K1');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K2', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Mengoordinasikan penyusunan dan pemutakhiran dokumen identifikasi titik rawan praktik Gratifikasi pada proses bisnis unit kerja serta memantau tindak lanjutnya secara berkala.', 'Mengoordinasikan penyusunan dan pemutakhiran dokumen identifikasi titik rawan praktik Gratifikasi pada proses bisnis unit kerja serta memantau tindak lanjutnya secara berkala.', 'Dokumen Identifikasi', 'Dokumen Identifikasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K2');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K3', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Memimpin penelaahan atas laporan penerimaan atau penolakan Gratifikasi yang masuk dalam batas waktu lima hari kerja serta menindaklanjuti hasil penelaahan tersebut.', 'Memimpin penelaahan atas laporan penerimaan atau penolakan Gratifikasi yang masuk dalam batas waktu lima hari kerja serta menindaklanjuti hasil penelaahan tersebut.', 'Berkas Telaahan', 'Berkas Telaahan', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K3');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K4', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Melakukan koordinasi dan konsultasi dengan KPK maupun UPG tingkat atas terkait pelaksanaan program dan penetapan status kepemilikan Gratifikasi.', 'Melakukan koordinasi dan konsultasi dengan KPK maupun UPG tingkat atas terkait pelaksanaan program dan penetapan status kepemilikan Gratifikasi.', 'Kegiatan Koordinasi', 'Kegiatan Koordinasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K4');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K5', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Melaksanakan pemantauan dan evaluasi tahunan atas efektivitas pengendalian Gratifikasi untuk memetakan kendala serta kerentanan layanan atau jabatan di unit kerja.', 'Melaksanakan pemantauan dan evaluasi tahunan atas efektivitas pengendalian Gratifikasi untuk memetakan kendala serta kerentanan layanan atau jabatan di unit kerja.', 'Laporan Evaluasi', 'Laporan Evaluasi', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K5');
INSERT INTO `abk` (`nip`, `kode_butir`, `kategori_tugas`, `uraian_tugas`, `nama_kegiatan`, `satuan_hasil`, `satuan`, `volume`, `volume_kerja`, `norma_jam`, `waktu_penyelesaian`, `norma_waktu`, `keterangan`)
SELECT '198005042002122001', 'D_GRAT_K6', 'D.2 Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi (Koordinator Anti Gratifikasi)', 'Memastikan pemberian perlindungan dan kerahasiaan identitas Pelapor serta mengesahkan draf laporan pengendalian Gratifikasi triwulanan, tengah tahunan, dan tahunan kepada pimpinan.', 'Memastikan pemberian perlindungan dan kerahasiaan identitas Pelapor serta mengesahkan draf laporan pengendalian Gratifikasi triwulanan, tengah tahunan, dan tahunan kepada pimpinan.', 'Laporan Berkala', 'Laporan Berkala', 0, 0, 0, 0, 0, NULL
  FROM (SELECT 1 AS d) AS tmp
 WHERE NOT EXISTS (SELECT 1 FROM `abk` WHERE `nip` = '198005042002122001' AND `kode_butir` = 'D_GRAT_K6');

COMMIT;
