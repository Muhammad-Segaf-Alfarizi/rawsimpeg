-- =====================================================================================
-- TABEL PENYIMPANAN DRAFT SURAT TUGAS (SPT) BGTK PROVINSI LAMPUNG
-- Catatan: Tabel ini juga otomatis dibuat oleh DraftSuratModel::ensureSchema()
--          ketika menu Draft Surat pertama kali dibuka di aplikasi.
-- =====================================================================================

SET NAMES utf8mb4 COLLATE utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `draft_surat` (
    `id_draft` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_kegiatan` INT(11) UNSIGNED NULL DEFAULT NULL,
    `jenis_dokumen` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'spt',
    `judul_draft` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `nomor_surat` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
    `model_format` VARCHAR(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tabel_lokus',
    `gaya_isi` VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'blok',
    `mode_srikandi` TINYINT(1) NOT NULL DEFAULT 0,
    `payload_json` LONGTEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `jumlah_petugas` INT(11) NOT NULL DEFAULT 0,
    `dibuat_oleh` VARCHAR(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
    `created_at` DATETIME NULL DEFAULT NULL,
    `updated_at` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id_draft`),
    KEY `idx_draft_kegiatan` (`id_kegiatan`),
    KEY `idx_draft_updated` (`updated_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
