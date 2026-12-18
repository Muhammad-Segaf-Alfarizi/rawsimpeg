<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Pengelola 2 tabel pendukung Perhitungan Sisa Cuti ASN (PNS & PPPK):
 * 1. `kalender_libur_cuti` : Daftar Hari Libur Nasional (SKB 3 Menteri) & Cuti Bersama (Keppres ASN) per tahun.
 * 2. `cuti_saldo_pegawai`  : Saldo Carry-Over (N-1 / N-2), flag penangguhan dinas, & penyesuaian manual per pegawai/tahun.
 */
class CutiSaldoModel extends Model
{
    protected $table         = 'cuti_saldo_pegawai';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nip', 'tahun', 'sisa_n1', 'sisa_n2', 'ditangguhkan_n1',
        'penyesuaian_hari', 'catatan', 'updated_by', 'updated_at',
    ];

    private static bool $schemaChecked = false;

    /**
     * Daftar resmi 25 tanggal Libur Nasional (17 hari) & Cuti Bersama ASN Keppres No. 42 Tahun 2025 (8 hari) untuk 2026.
     *
     * @return list<array{tanggal:string, jenis:string, keterangan:string}>
     */
    public static function getDefaultKalender2026(): array
    {
        return [
            // ── Hari Libur Nasional 2026 (17 Hari) ──
            ['tanggal' => '2026-01-01', 'jenis' => 'libur_nasional', 'keterangan' => 'Tahun Baru 2026 Masehi'],
            ['tanggal' => '2026-01-16', 'jenis' => 'libur_nasional', 'keterangan' => 'Isra Mikraj Nabi Muhammad SAW'],
            ['tanggal' => '2026-02-17', 'jenis' => 'libur_nasional', 'keterangan' => 'Tahun Baru Imlek 2577 Kongzili'],
            ['tanggal' => '2026-03-19', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Suci Nyepi (Tahun Baru Saka 1948)'],
            ['tanggal' => '2026-03-21', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Raya Idulfitri 1447 H (Hari Pertama)'],
            ['tanggal' => '2026-03-22', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Raya Idulfitri 1447 H (Hari Kedua)'],
            ['tanggal' => '2026-04-03', 'jenis' => 'libur_nasional', 'keterangan' => 'Wafat Yesus Kristus'],
            ['tanggal' => '2026-04-05', 'jenis' => 'libur_nasional', 'keterangan' => 'Kebangkitan Yesus Kristus (Paskah)'],
            ['tanggal' => '2026-05-01', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2026-05-14', 'jenis' => 'libur_nasional', 'keterangan' => 'Kenaikan Yesus Kristus'],
            ['tanggal' => '2026-05-27', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Raya Iduladha 1447 H'],
            ['tanggal' => '2026-05-31', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Raya Waisak 2570 BE'],
            ['tanggal' => '2026-06-01', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2026-06-16', 'jenis' => 'libur_nasional', 'keterangan' => '1 Muharam Tahun Baru Islam 1448 H'],
            ['tanggal' => '2026-08-17', 'jenis' => 'libur_nasional', 'keterangan' => 'Hari Proklamasi Kemerdekaan RI'],
            ['tanggal' => '2026-08-25', 'jenis' => 'libur_nasional', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2026-12-25', 'jenis' => 'libur_nasional', 'keterangan' => 'Kelahiran Yesus Kristus (Natal)'],

            // ── Cuti Bersama ASN 2026 — Keppres No. 42 Tahun 2025 (8 Hari) ──
            ['tanggal' => '2026-02-16', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Tahun Baru Imlek 2577 Kongzili'],
            ['tanggal' => '2026-03-18', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Hari Suci Nyepi 1948'],
            ['tanggal' => '2026-03-20', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Hari Raya Idulfitri 1447 H'],
            ['tanggal' => '2026-03-23', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Hari Raya Idulfitri 1447 H'],
            ['tanggal' => '2026-03-24', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Hari Raya Idulfitri 1447 H'],
            ['tanggal' => '2026-05-15', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Kenaikan Yesus Kristus'],
            ['tanggal' => '2026-05-28', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Hari Raya Iduladha 1447 H'],
            ['tanggal' => '2026-12-24', 'jenis' => 'cuti_bersama', 'keterangan' => 'Cuti Bersama Kelahiran Yesus Kristus (Natal)'],
        ];
    }

    /**
     * Pastikan tabel `kalender_libur_cuti` & `cuti_saldo_pegawai` tersedia dan 2026 sudah ter-seed otomatis.
     */
    public function ensureSchema(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $db = \Config\Database::connect();

            $db->query("
                CREATE TABLE IF NOT EXISTS `kalender_libur_cuti` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `tanggal` DATE NOT NULL,
                    `tahun` SMALLINT(4) UNSIGNED NOT NULL,
                    `jenis` ENUM('libur_nasional','cuti_bersama') NOT NULL DEFAULT 'libur_nasional',
                    `keterangan` VARCHAR(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_tanggal_libur` (`tanggal`),
                    KEY `idx_tahun_libur` (`tahun`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
            ");

            $db->query("
                CREATE TABLE IF NOT EXISTS `cuti_saldo_pegawai` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `nip` VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
                    `tahun` SMALLINT(4) UNSIGNED NOT NULL,
                    `sisa_n1` TINYINT(3) UNSIGNED NULL DEFAULT NULL,
                    `sisa_n2` TINYINT(3) UNSIGNED NULL DEFAULT NULL,
                    `ditangguhkan_n1` TINYINT(1) NOT NULL DEFAULT 0,
                    `penyesuaian_hari` SMALLINT(4) NOT NULL DEFAULT 0,
                    `catatan` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
                    `updated_by` VARCHAR(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
                    `updated_at` DATETIME NULL DEFAULT NULL,
                    PRIMARY KEY (`id`),
                    UNIQUE KEY `uq_nip_tahun` (`nip`, `tahun`),
                    KEY `idx_saldo_tahun` (`tahun`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
            ");

            $cnt2026 = (int) ($db->table('kalender_libur_cuti')->where('tahun', 2026)->countAllResults());
            if ($cnt2026 === 0) {
                foreach (self::getDefaultKalender2026() as $item) {
                    $db->query(
                        'INSERT IGNORE INTO `kalender_libur_cuti` (`tanggal`, `tahun`, `jenis`, `keterangan`) VALUES (?, ?, ?, ?)',
                        [$item['tanggal'], 2026, $item['jenis'], $item['keterangan']]
                    );
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'CutiSaldoModel::ensureSchema error: ' . $e->getMessage());
        }
    }

    /**
     * Ambil seluruh tanggal Libur Nasional & Cuti Bersama pada tahun tertentu.
     *
     * @return list<array{id:int, tanggal:string, tahun:int, jenis:string, keterangan:string}>
     */
    public function getKalenderTahun(int $tahun): array
    {
        $this->ensureSchema();
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('kalender_libur_cuti')
                ->where('tahun', $tahun)
                ->orderBy('tanggal', 'ASC')
                ->get()
                ->getResultArray();

            if (! empty($rows)) {
                return $rows;
            }
        } catch (\Throwable $e) {
            log_message('error', 'CutiSaldoModel::getKalenderTahun error: ' . $e->getMessage());
        }

        if ($tahun === 2026) {
            $fallback = [];
            foreach (self::getDefaultKalender2026() as $i => $row) {
                $fallback[] = [
                    'id'         => $i + 1,
                    'tanggal'    => $row['tanggal'],
                    'tahun'      => 2026,
                    'jenis'      => $row['jenis'],
                    'keterangan' => $row['keterangan'],
                ];
            }
            return $fallback;
        }

        return [];
    }

    /**
     * Ambil peta saldo/penyesuaian cuti per NIP untuk tahun tertentu.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getSaldoMapTahun(int $tahun): array
    {
        $this->ensureSchema();
        try {
            $rows = $this->where('tahun', $tahun)->findAll();
            $map  = [];
            foreach ($rows as $r) {
                $map[(string) $r['nip']] = $r;
            }
            return $map;
        } catch (\Throwable $e) {
            log_message('error', 'CutiSaldoModel::getSaldoMapTahun error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Simpan atau perbarui saldo carry-over / penangguhan / penyesuaian manual untuk 1 pegawai pada tahun tertentu.
     *
     * @param array<string, mixed> $data
     */
    public function upsertSaldo(array $data): bool
    {
        $this->ensureSchema();
        $nip   = trim((string) ($data['nip'] ?? ''));
        $tahun = (int) ($data['tahun'] ?? date('Y'));
        if ($nip === '' || $tahun < 2000 || $tahun > 2100) {
            return false;
        }

        $payload = [
            'nip'              => $nip,
            'tahun'            => $tahun,
            'sisa_n1'          => ($data['sisa_n1'] !== null && $data['sisa_n1'] !== '') ? max(0, min(24, (int) $data['sisa_n1'])) : null,
            'sisa_n2'          => ($data['sisa_n2'] !== null && $data['sisa_n2'] !== '') ? max(0, min(24, (int) $data['sisa_n2'])) : null,
            'ditangguhkan_n1'  => ! empty($data['ditangguhkan_n1']) ? 1 : 0,
            'penyesuaian_hari' => max(-24, min(24, (int) ($data['penyesuaian_hari'] ?? 0))),
            'catatan'          => mb_substr(trim((string) ($data['catatan'] ?? '')), 0, 255) ?: null,
            'updated_by'       => mb_substr(trim((string) ($data['updated_by'] ?? '')), 0, 30) ?: null,
            'updated_at'       => date('Y-m-d H:i:s'),
        ];

        $existing = $this->where('nip', $nip)->where('tahun', $tahun)->first();
        if ($existing) {
            return (bool) $this->update((int) $existing['id'], $payload);
        }

        return (bool) $this->insert($payload);
    }

    public function simpanTanggalLibur(string $tanggal, string $jenis, string $keterangan): bool
    {
        $this->ensureSchema();
        $ts = strtotime($tanggal);
        if ($ts === false) {
            return false;
        }

        $tgl   = date('Y-m-d', $ts);
        $tahun = (int) date('Y', $ts);
        $jenis = ($jenis === 'cuti_bersama') ? 'cuti_bersama' : 'libur_nasional';
        $ket   = mb_substr(trim($keterangan), 0, 180) ?: ($jenis === 'cuti_bersama' ? 'Cuti Bersama ASN' : 'Hari Libur Nasional');

        $db  = \Config\Database::connect();
        $row = $db->table('kalender_libur_cuti')->where('tanggal', $tgl)->get()->getRowArray();
        if ($row) {
            return (bool) $db->table('kalender_libur_cuti')
                ->where('id', (int) $row['id'])
                ->update(['tahun' => $tahun, 'jenis' => $jenis, 'keterangan' => $ket]);
        }

        return (bool) $db->table('kalender_libur_cuti')->insert([
            'tanggal'    => $tgl,
            'tahun'      => $tahun,
            'jenis'      => $jenis,
            'keterangan' => $ket,
        ]);
    }

    public function hapusTanggalLibur(int $id): bool
    {
        $this->ensureSchema();
        if ($id <= 0) {
            return false;
        }
        $db = \Config\Database::connect();
        return (bool) $db->table('kalender_libur_cuti')->where('id', $id)->delete();
    }

    /**
     * Tarik daftar Hari Libur Nasional resmi dari API kalender Indonesia dan simpan ke `kalender_libur_cuti`.
     * Tidak menimpa entri tanggal yang sudah dikustomisasi Admin secara default ($timpaEksisting = false).
     *
     * @param callable|null $fetcher Opsional injeksi fungsi pengambil JSON ($url => string|false) untuk pengujian unit.
     * @return array{ok:bool, tahun:int, sumber:string, total_api:int, inserted:int, updated:int, skipped:int, message:string}
     */
    public function sinkronLiburNasionalDariApi(int $tahun, bool $timpaEksisting = false, ?callable $fetcher = null): array
    {
        $this->ensureSchema();

        if ($tahun < 2020 || $tahun > 2100) {
            return [
                'ok' => false, 'tahun' => $tahun, 'sumber' => '', 'total_api' => 0,
                'inserted' => 0, 'updated' => 0, 'skipped' => 0,
                'message' => 'Tahun kalender tidak valid.',
            ];
        }

        $sources = [
            'api-harilibur.pages.dev'  => 'https://api-harilibur.pages.dev/api?year=' . $tahun,
            'api-harilibur.vercel.app' => 'https://api-harilibur.vercel.app/api?year=' . $tahun,
        ];

        $parsedItems = [];
        $usedSource  = '';

        foreach ($sources as $label => $url) {
            $raw = $fetcher !== null ? $fetcher($url) : $this->fetchJsonUrl($url);
            if (! is_string($raw) || trim($raw) === '') {
                continue;
            }
            $decoded = json_decode($raw, true);
            if (! is_array($decoded)) {
                continue;
            }

            $valid = [];
            foreach ($decoded as $item) {
                if (! is_array($item) || empty($item['is_national_holiday'])) {
                    continue;
                }
                $rawDate = trim((string) ($item['holiday_date'] ?? ''));
                $ts      = $rawDate !== '' ? strtotime($rawDate) : false;
                if ($ts === false) {
                    continue;
                }
                $tgl = date('Y-m-d', $ts);
                if ((int) date('Y', $ts) !== $tahun) {
                    continue;
                }
                $nama = trim((string) ($item['holiday_name'] ?? 'Hari Libur Nasional'));
                $nama = preg_replace('/\s+/u', ' ', $nama) ?? $nama;
                $nama = mb_substr($nama !== '' ? $nama : 'Hari Libur Nasional', 0, 180);
                $jenis = (stripos($nama, 'cuti bersama') !== false) ? 'cuti_bersama' : 'libur_nasional';

                $valid[$tgl] = [
                    'tanggal'    => $tgl,
                    'jenis'      => $jenis,
                    'keterangan' => $nama,
                ];
            }

            if (! empty($valid)) {
                $parsedItems = $valid;
                $usedSource  = $label;
                break;
            }
        }

        if (empty($parsedItems)) {
            return [
                'ok' => false, 'tahun' => $tahun, 'sumber' => '', 'total_api' => 0,
                'inserted' => 0, 'updated' => 0, 'skipped' => 0,
                'message' => "Data Hari Libur Nasional resmi tahun {$tahun} belum tersedia dari API atau koneksi ke server API gagal.",
            ];
        }

        $db           = \Config\Database::connect();
        $existingRows = $db->table('kalender_libur_cuti')->where('tahun', $tahun)->get()->getResultArray();
        $existingMap  = [];
        foreach ($existingRows as $er) {
            if (! empty($er['tanggal'])) {
                $existingMap[(string) $er['tanggal']] = $er;
            }
        }

        $inserted = 0;
        $updated  = 0;
        $skipped  = 0;

        foreach ($parsedItems as $tgl => $item) {
            if (isset($existingMap[$tgl])) {
                if (! $timpaEksisting) {
                    $skipped++;
                    continue;
                }
                $db->table('kalender_libur_cuti')
                    ->where('id', (int) $existingMap[$tgl]['id'])
                    ->update([
                        'jenis'      => $item['jenis'],
                        'keterangan' => $item['keterangan'],
                    ]);
                $updated++;
            } else {
                $db->table('kalender_libur_cuti')->insert([
                    'tanggal'    => $tgl,
                    'tahun'      => $tahun,
                    'jenis'      => $item['jenis'],
                    'keterangan' => $item['keterangan'],
                ]);
                $inserted++;
            }
        }

        $msg = "Sinkronisasi tahun {$tahun} dari {$usedSource} selesai: {$inserted} tanggal baru ditambahkan";
        if ($updated > 0) {
            $msg .= ", {$updated} diperbarui";
        }
        if ($skipped > 0) {
            $msg .= ", {$skipped} tanggal yang sudah ada dipertahankan";
        }
        $msg .= '.';

        return [
            'ok'        => true,
            'tahun'     => $tahun,
            'sumber'    => $usedSource,
            'total_api' => count($parsedItems),
            'inserted'  => $inserted,
            'updated'   => $updated,
            'skipped'   => $skipped,
            'message'   => $msg,
        ];
    }

    private function fetchJsonUrl(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            if ($ch !== false) {
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_CONNECTTIMEOUT => 6,
                    CURLOPT_TIMEOUT        => 10,
                    CURLOPT_HTTPHEADER     => ['Accept: application/json', 'User-Agent: SIMPEG-BGTK-Lampung/1.0'],
                ]);
                $body = curl_exec($ch);
                $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if (is_string($body) && $body !== '' && $code >= 200 && $code < 300) {
                    return $body;
                }
            }
        }

        $ctx = stream_context_create([
            'http' => [
                'timeout'       => 10,
                'ignore_errors' => true,
                'header'        => "Accept: application/json\r\nUser-Agent: SIMPEG-BGTK-Lampung/1.0\r\n",
            ],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        return is_string($raw) && $raw !== '' ? $raw : null;
    }
}
