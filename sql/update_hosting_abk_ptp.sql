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
