<?php

namespace App\Models;

use CodeIgniter\Model;

class TnaMatriksModel extends Model
{
    protected $table            = 'tna_matriks_kompetensi';
    protected $primaryKey       = 'id_matriks';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'nip',
        'no_jab',
        'nama_jabatan',
        'bagian',
        'aspek_1_aktual', 'aspek_1_nilai',
        'aspek_2_aktual', 'aspek_2_nilai',
        'aspek_3_aktual', 'aspek_3_nilai',
        'aspek_4_aktual', 'aspek_4_nilai',
        'aspek_5_aktual', 'aspek_5_nilai',
        'aspek_6_aktual', 'aspek_6_nilai',
        'aspek_7_aktual', 'aspek_7_nilai',
        'aspek_8_aktual', 'aspek_8_nilai',
        'aspek_dinilai',
        'jumlah_nilai',
        'status_kompetensi',
        'rekomendasi_tna',
        'updated_by',
    ];

    private static bool $schemaChecked = false;

    public function __construct()
    {
        parent::__construct();
        $this->ensureSchema();
    }

    /**
     * Pastikan tabel tna_matriks_kompetensi tersedia agar modul tidak gagal saat migrasi awal.
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }

        try {
            $sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS `tna_matriks_kompetensi` (
  `id_matriks` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nip` varchar(30) NOT NULL,
  `no_jab` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `nama_jabatan` varchar(200) DEFAULT NULL,
  `bagian` varchar(150) DEFAULT NULL,
  `aspek_1_aktual` text DEFAULT NULL,
  `aspek_1_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_2_aktual` text DEFAULT NULL,
  `aspek_2_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_3_aktual` text DEFAULT NULL,
  `aspek_3_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_4_aktual` text DEFAULT NULL,
  `aspek_4_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_5_aktual` text DEFAULT NULL,
  `aspek_5_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_6_aktual` text DEFAULT NULL,
  `aspek_6_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_7_aktual` text DEFAULT NULL,
  `aspek_7_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_8_aktual` text DEFAULT NULL,
  `aspek_8_nilai` tinyint(3) unsigned DEFAULT NULL,
  `aspek_dinilai` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `jumlah_nilai` tinyint(3) unsigned DEFAULT NULL,
  `status_kompetensi` varchar(30) NOT NULL DEFAULT 'Belum Dinilai',
  `rekomendasi_tna` text DEFAULT NULL,
  `updated_by` varchar(30) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_matriks`),
  UNIQUE KEY `uq_tna_matriks_nip` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL;
            $this->db->query($sql);
            self::$schemaChecked = true;
        } catch (\Throwable $e) {
            log_message('error', 'TnaMatriksModel::ensureSchema error: ' . $e->getMessage());
        }
    }

    public function getByNip(string $nip): ?array
    {
        $row = $this->where('nip', $nip)->first();
        return is_array($row) ? $row : null;
    }

    /**
     * Ambil seluruh isian matriks kompetensi terindeks berdasarkan NIP.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getAllIndexedByNip(): array
    {
        $rows = $this->findAll();
        $out  = [];
        foreach ($rows as $r) {
            if (! empty($r['nip'])) {
                $out[$r['nip']] = $r;
            }
        }
        return $out;
    }

    /**
     * Simpan atau perbarui isian Matriks Kompetensi TNA berdasarkan NIP.
     */
    public function upsertByNip(string $nip, array $data): bool
    {
        $data['nip'] = $nip;
        $existing    = $this->getByNip($nip);

        if ($existing !== null) {
            return (bool) $this->update($existing['id_matriks'], $data);
        }

        return (bool) $this->insert($data, false);
    }
}
