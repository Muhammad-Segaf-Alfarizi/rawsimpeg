<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table            = 'kegiatan';
    protected $primaryKey       = 'id_kegiatan';
    protected $allowedFields    = [
        'tahun',
        'kode_kegiatan',
        'nama_kegiatan',
        'tim_kerja',
        'warna_hex',
        'kuota_keterangan',
        'tanggal_mulai',
        'tanggal_selesai',
        'rentang_tanggal_teks',
        'tempat_lokus',
        'status_kegiatan',
        'catatan_ket',
        'file_spt',
    ];
    protected $useTimestamps    = false;

    private static bool $schemaChecked = false;
    private static bool $autoDoneSynced = false;

    /**
     * Pastikan kolom `tahun`, `file_spt`, dan indeks unik per `(tahun, kode_kegiatan)`
     * tersedia pada tabel `kegiatan` (aman untuk localhost & hosting).
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        $db = \Config\Database::connect();
        if (! $db->fieldExists('tahun', $this->table)) {
            $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `tahun` SMALLINT UNSIGNED NOT NULL DEFAULT 2026 AFTER `id_kegiatan`");
            $db->query("
                UPDATE `{$this->table}`
                SET `tahun` = COALESCE(
                    YEAR(NULLIF(`tanggal_mulai`, '0000-00-00')),
                    YEAR(NULLIF(`tanggal_selesai`, '0000-00-00')),
                    2026
                )
            ");
        }

        if (! $db->fieldExists('file_spt', $this->table)) {
            $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `file_spt` VARCHAR(255) NULL DEFAULT NULL AFTER `catatan_ket`");
        }

        // Ubah indeks unik lama (hanya kode_kegiatan) menjadi unik per (tahun, kode_kegiatan)
        // agar nomor kode kegiatan dapat digunakan ulang setiap pergantian tahun.
        try {
            $oldIdx = $db->query("SHOW INDEX FROM `{$this->table}` WHERE Key_name = 'idx_kode_kegiatan'")->getResultArray();
            if (! empty($oldIdx)) {
                $db->query("ALTER TABLE `{$this->table}` DROP INDEX `idx_kode_kegiatan`");
            }
            $newIdx = $db->query("SHOW INDEX FROM `{$this->table}` WHERE Key_name = 'idx_tahun_kode_kegiatan'")->getResultArray();
            if (empty($newIdx)) {
                $db->query("ALTER TABLE `{$this->table}` ADD UNIQUE KEY `idx_tahun_kode_kegiatan` (`tahun`, `kode_kegiatan`)");
            }
        } catch (\Throwable $e) {
            log_message('error', 'KegiatanModel::ensureSchema index update error: ' . $e->getMessage());
        }
    }

    /**
     * Ambil daftar tahun yang sudah berjalan (mulai dari 2026 / tahun data tertua
     * hingga tahun kalender saat ini, serta tahun lain yang sudah memiliki data).
     *
     * @return int[]
     */
    public function getAvailableYears(): array
    {
        $this->ensureSchema();
        $db = \Config\Database::connect();

        $currentYear = (int) date('Y');
        $rows = $db->table($this->table)
            ->select('DISTINCT(tahun) AS thn', false)
            ->where('tahun >', 0)
            ->get()
            ->getResultArray();

        $years = [];
        foreach ($rows as $r) {
            $y = (int) ($r['thn'] ?? 0);
            if ($y >= 2000 && $y <= 2100) {
                $years[$y] = true;
            }
        }

        $minYear = ! empty($years) ? min(min(array_keys($years)), 2026, $currentYear) : min(2026, $currentYear);
        for ($y = $minYear; $y <= $currentYear; $y++) {
            $years[$y] = true;
        }

        $result = array_keys($years);
        sort($result);

        return $result;
    }

    /**
     * Otomatis ubah status_kegiatan menjadi DONE apabila tanggal pelaksanaan
     * kegiatan sudah lewat dari hari ini (WIB / Asia/Jakarta).
     */
    public function syncAutoDoneStatuses(): void
    {
        $this->ensureSchema();
        if (self::$autoDoneSynced) {
            return;
        }
        self::$autoDoneSynced = true;

        $today = date('Y-m-d');
        $db    = \Config\Database::connect();

        $db->query("
            UPDATE `kegiatan`
            SET
                `status_kegiatan` = 'DONE',
                `catatan_ket` = CASE
                    WHEN `catatan_ket` IS NULL OR UPPER(TRIM(`catatan_ket`)) IN ('', 'TERJADWAL', 'DARING')
                    THEN 'DONE'
                    ELSE `catatan_ket`
                END
            WHERE `status_kegiatan` != 'DONE'
              AND COALESCE(
                  NULLIF(`tanggal_selesai`, '0000-00-00'),
                  NULLIF(`tanggal_mulai`, '0000-00-00')
              ) < ?
        ", [$today]);
    }

    /**
     * Ambil seluruh kegiatan (opsional filter per tahun) urut kode numerik beserta rincian penugasan SDM-nya.
     */
    public function getAllWithPenugasan(?int $tahun = null): array
    {
        $this->syncAutoDoneStatuses();
        $db = \Config\Database::connect();

        $kegBuilder = $db->table('kegiatan');
        if ($tahun !== null) {
            $kegBuilder->where('tahun', $tahun);
        }
        $kegiatan = $kegBuilder
            ->orderBy('CAST(kode_kegiatan AS UNSIGNED)', 'ASC')
            ->orderBy('id_kegiatan', 'ASC')
            ->get()
            ->getResultArray();

        $penBuilder = $db->table('penugasan_sdm ps')
            ->select('ps.*, p.no_urut_rekap')
            ->join('kegiatan k', 'k.id_kegiatan = ps.id_kegiatan', 'inner')
            ->join('pegawai p', 'p.nip = ps.nip', 'left');
        if ($tahun !== null) {
            $penBuilder->where('k.tahun', $tahun);
        }
        $penugasanRows = $penBuilder
            ->orderBy('ps.tahap', 'ASC')
            ->orderBy('ps.kategori_peran', 'ASC')
            ->orderBy('ps.kab_kota_lokus', 'ASC')
            ->orderBy('ps.detail_lokus', 'ASC')
            ->orderBy('p.no_urut_rekap', 'ASC')
            ->get()
            ->getResultArray();

        $byKegiatan = [];
        foreach ($penugasanRows as $r) {
            $byKegiatan[$r['id_kegiatan']][] = $r;
        }

        foreach ($kegiatan as &$k) {
            $list = $byKegiatan[$k['id_kegiatan']] ?? [];
            $k['penugasan'] = $list;
            $k['jumlah_sdm'] = count($list);

            // Kelompokkan SDM berdasarkan Tahap -> Peran/Kabupaten/Detail Lokus untuk tampilan seperti Excel "Kode dan SDM"
            $groups = [];
            foreach ($list as $item) {
                $tahapPrefix = !empty($item['tahap']) ? $item['tahap'] . ' — ' : '';
                if ($item['kategori_peran'] === 'Dinas Luar') {
                    $kab = $item['kab_kota_lokus'] ?: 'Lokus';
                    $det = $item['detail_lokus'] && $item['detail_lokus'] !== $kab && $item['detail_lokus'] !== '-'
                        ? " ({$item['detail_lokus']})"
                        : '';
                    $groupKey = $tahapPrefix . $kab . $det . " [{$item['zona']}]";
                } else {
                    $det = $item['detail_lokus'] && $item['detail_lokus'] !== '-'
                        ? " — {$item['detail_lokus']}"
                        : '';
                    $groupKey = $tahapPrefix . $item['kategori_peran'] . $det;
                }
                $groups[$groupKey][] = $item;
            }
            $k['grouped_sdm'] = $groups;
        }

        return $kegiatan;
    }
}
