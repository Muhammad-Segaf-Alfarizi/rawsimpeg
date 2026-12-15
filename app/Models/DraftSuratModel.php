<?php

namespace App\Models;

use CodeIgniter\Model;

class DraftSuratModel extends Model
{
    protected $table            = 'draft_surat';
    protected $primaryKey       = 'id_draft';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $allowedFields    = [
        'id_kegiatan',
        'jenis_dokumen',
        'judul_draft',
        'nomor_surat',
        'model_format',
        'gaya_isi',
        'mode_srikandi',
        'payload_json',
        'jumlah_petugas',
        'dibuat_oleh',
    ];

    private static bool $schemaChecked = false;

    /**
     * Pastikan tabel `draft_surat` tersedia dengan collation `utf8mb4_general_ci`
     * (aman berjalan otomatis di localhost maupun hosting).
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        $db = \Config\Database::connect();
        if (! $db->tableExists($this->table)) {
            $db->query("
                CREATE TABLE IF NOT EXISTS `{$this->table}` (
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
            ");
        } elseif (! $db->fieldExists('jenis_dokumen', $this->table)) {
            $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `jenis_dokumen` VARCHAR(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'spt' AFTER `id_kegiatan`");
        }
    }

    /**
     * Ambil daftar seluruh draft SPT beserta info kode kegiatan (jika terhubung).
     */
    public function getDaftarDraft(): array
    {
        $this->ensureSchema();
        $db = \Config\Database::connect();

        return $db->table($this->table . ' ds')
            ->select('ds.*, k.kode_kegiatan, k.nama_kegiatan AS nama_kegiatan_ref')
            ->join('kegiatan k', 'k.id_kegiatan = ds.id_kegiatan', 'left')
            ->orderBy('ds.updated_at', 'DESC')
            ->orderBy('ds.id_draft', 'DESC')
            ->get()
            ->getResultArray();
    }
}
