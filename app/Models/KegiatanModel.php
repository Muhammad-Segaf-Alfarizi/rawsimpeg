<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table            = 'kegiatan';
    protected $primaryKey       = 'id_kegiatan';
    protected $allowedFields    = [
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
     * Pastikan kolom `file_spt` tersedia pada tabel `kegiatan` (aman untuk localhost & hosting).
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        $db = \Config\Database::connect();
        if (! $db->fieldExists('file_spt', $this->table)) {
            $db->query("ALTER TABLE `{$this->table}` ADD COLUMN `file_spt` VARCHAR(255) NULL DEFAULT NULL AFTER `catatan_ket`");
        }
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
     * Ambil seluruh kegiatan urut kode numerik (1 s.d. 43+) beserta rincian penugasan SDM-nya
     */
    public function getAllWithPenugasan(): array
    {
        $this->syncAutoDoneStatuses();
        $db = \Config\Database::connect();

        $kegiatan = $db->table('kegiatan')
            ->orderBy('CAST(kode_kegiatan AS UNSIGNED)', 'ASC')
            ->orderBy('id_kegiatan', 'ASC')
            ->get()
            ->getResultArray();

        $penugasanRows = $db->table('penugasan_sdm ps')
            ->select('ps.*, p.no_urut_rekap')
            ->join('pegawai p', 'p.nip = ps.nip', 'left')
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
