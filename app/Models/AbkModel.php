<?php

namespace App\Models;

use CodeIgniter\Model;

class AbkModel extends Model
{
    protected $table      = 'abk';
    protected $primaryKey = 'id_abk';

    protected $allowedFields = [
        'nip', 'kode_butir', 'nama_kegiatan', 'uraian_tugas', 'satuan', 'satuan_hasil',
        'volume', 'volume_kerja', 'norma_jam', 'norma_waktu', 'waktu_penyelesaian',
        'uraian_tahapan_kerja', 'kategori_tugas', 'peralatan_kerja',
        'catatan_norma_waktu', 'dokumen_pendukung', 'keterangan', 'file',
    ];

    private static bool $schemaChecked = false;

    /**
     * Pastikan kolom pendukung ABK PTP (kode_butir, norma_jam, kategori_tugas, keterangan)
     * tersedia pada tabel `abk` baik di localhost maupun hosting.
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $db        = \Config\Database::connect();
            $fieldData = $db->getFieldData($this->table);
            $colMap    = [];
            foreach ($fieldData as $fd) {
                $colMap[strtolower((string) $fd->name)] = $fd;
            }
            $altered = false;

            if (! isset($colMap['kode_butir'])) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `kode_butir` VARCHAR(50) NULL DEFAULT NULL AFTER `nip`");
                $altered = true;
            }
            if (! isset($colMap['kategori_tugas'])) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `kategori_tugas` VARCHAR(255) NULL DEFAULT NULL");
                $altered = true;
            } elseif ((int) ($colMap['kategori_tugas']->max_length ?? 0) > 0 && (int) $colMap['kategori_tugas']->max_length < 255) {
                $db->query("ALTER TABLE `{$this->table}` MODIFY COLUMN `kategori_tugas` VARCHAR(255) NULL DEFAULT NULL");
                $altered = true;
            }
            if (isset($colMap['nama_kegiatan']) && stripos((string) ($colMap['nama_kegiatan']->type ?? ''), 'text') === false) {
                $db->query("ALTER TABLE `{$this->table}` MODIFY COLUMN `nama_kegiatan` TEXT NULL DEFAULT NULL");
                $altered = true;
            }
            if (! isset($colMap['norma_jam'])) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `norma_jam` DECIMAL(10,4) NULL DEFAULT NULL");
                $altered = true;
            }
            if (! isset($colMap['keterangan'])) {
                $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `keterangan` TEXT NULL DEFAULT NULL");
                $altered = true;
            }

            if ($altered && method_exists($db, 'resetDataCache')) {
                $db->resetDataCache();
            }
        } catch (\Throwable $e) {
            log_message('error', 'AbkModel::ensureSchema gagal dijalankan: ' . $e->getMessage());
        }
    }

    public function getByNip(string $nip): array
    {
        $this->ensureSchema();
        return $this->where('nip', $nip)->orderBy('id_abk', 'ASC')->findAll();
    }
}
