<?php

namespace App\Libraries;

use App\Models\CutiSaldoModel;

/**
 * Mesin Perhitungan Hak & Sisa Cuti ASN (PNS & PPPK) BGTK Provinsi Lampung
 * Mengacu pada Buku Saku ASN (UU No. 20/2023, PP No. 17/2020, PP No. 49/2018,
 * PerBKN No. 24/2017 & No. 7/2022, serta Keppres Cuti Bersama ASN).
 *
 * Terintegrasi langsung dengan:
 * - Data pegawai (`pegawai.status_pegawai`, `pegawai.tmt_awal`)
 * - Data riwayat cuti (`riwayat_status` status='Cuti')
 * - Data penugasan Kode & SDM (`penugasan_sdm` + `kegiatan`) untuk mendeteksi
 *   penambahan hak cuti pengganti Cuti Bersama saat pegawai tetap bertugas dinas.
 */
class CutiQuotaCalculator
{
    public const TRACKING_START_YEAR = 2026;

    /** @var array<int, list<array<string, mixed>>>|null */
    private ?array $injectedKalenderByYear = null;

    /** @var array<int, list<array<string, mixed>>>|null */
    private ?array $injectedPenugasanByYear = null;

    /** @var list<array<string, mixed>>|null */
    private ?array $injectedRiwayatAll = null;

    /** @var array<int, array<string, array<string, mixed>>>|null */
    private ?array $injectedSaldoByYear = null;

    private ?string $referenceDateOverride = null;

    /**
     * Konstruktor opsional dengan dukungan injeksi data in-memory (untuk batch maupun pengujian unit tanpa MySQL).
     *
     * @param array<string, mixed> $deps
     */
    public function __construct(array $deps = [])
    {
        if (isset($deps['kalender_by_year']) && is_array($deps['kalender_by_year'])) {
            $this->injectedKalenderByYear = $deps['kalender_by_year'];
        }
        if (isset($deps['penugasan_by_year']) && is_array($deps['penugasan_by_year'])) {
            $this->injectedPenugasanByYear = $deps['penugasan_by_year'];
        }
        if (isset($deps['riwayat_all']) && is_array($deps['riwayat_all'])) {
            $this->injectedRiwayatAll = $deps['riwayat_all'];
        }
        if (isset($deps['saldo_by_year']) && is_array($deps['saldo_by_year'])) {
            $this->injectedSaldoByYear = $deps['saldo_by_year'];
        }
        if (! empty($deps['reference_date'])) {
            $this->referenceDateOverride = (string) $deps['reference_date'];
        }
    }

    /**
     * Hitung hari kerja efektif (Senin–Jumat, mengecualikan Hari Libur Nasional & Cuti Bersama).
     *
     * @param array<string, array<string, mixed>|string> $nonWorkingDateMap Map 'YYYY-MM-DD' => keterangan/row
     */
    public static function hitungHariKerjaEfektif(string $ymdMulai, string $ymdSelesai, array $nonWorkingDateMap = []): int
    {
        $ts1 = strtotime($ymdMulai);
        $ts2 = strtotime($ymdSelesai);
        if ($ts1 === false || $ts2 === false || $ts2 < $ts1) {
            return 0;
        }

        $cur   = new \DateTime(date('Y-m-d', $ts1));
        $end   = new \DateTime(date('Y-m-d', $ts2));
        $count = 0;
        $guard = 0;

        while ($cur <= $end && $guard < 400) {
            $guard++;
            $dow = (int) $cur->format('N'); // 1=Senin .. 5=Jumat
            $ymd = $cur->format('Y-m-d');
            if ($dow <= 5 && ! isset($nonWorkingDateMap[$ymd])) {
                $count++;
            }
            $cur->modify('+1 day');
        }

        return $count;
    }

    public static function hitungHariKalender(string $ymdMulai, string $ymdSelesai): int
    {
        $ts1 = strtotime($ymdMulai);
        $ts2 = strtotime($ymdSelesai);
        if ($ts1 === false || $ts2 === false || $ts2 < $ts1) {
            return 0;
        }
        return (int) round(($ts2 - $ts1) / 86400) + 1;
    }

    /**
     * Ambil peta tanggal non-kerja ('YYYY-MM-DD' => row) untuk suatu tahun.
     *
     * @return array<string, array{tanggal:string, jenis:string, keterangan:string}>
     */
    public function getNonWorkingDateMap(int $tahun): array
    {
        $rows = $this->loadKalenderTahun($tahun);
        $map  = [];
        foreach ($rows as $r) {
            $tgl = (string) ($r['tanggal'] ?? '');
            if ($tgl !== '') {
                $map[$tgl] = [
                    'tanggal'    => $tgl,
                    'jenis'      => (string) ($r['jenis'] ?? 'libur_nasional'),
                    'keterangan' => (string) ($r['keterangan'] ?? ''),
                ];
            }
        }
        return $map;
    }

    /**
     * Ambil daftar tanggal Cuti Bersama (Senin–Jumat) pada tahun tertentu.
     *
     * @return array<string, string> Map 'YYYY-MM-DD' => keterangan
     */
    public function getCutiBersamaMap(int $tahun): array
    {
        $rows = $this->loadKalenderTahun($tahun);
        $map  = [];
        foreach ($rows as $r) {
            if (($r['jenis'] ?? '') !== 'cuti_bersama') {
                continue;
            }
            $tgl = (string) ($r['tanggal'] ?? '');
            $ts  = strtotime($tgl);
            if ($ts !== false && (int) date('N', $ts) <= 5) {
                $map[$tgl] = (string) ($r['keterangan'] ?? 'Cuti Bersama ASN');
            }
        }
        return $map;
    }

    /**
     * Hitung hak & sisa cuti untuk seluruh pegawai dalam 1 batch efisien (tanpa N+1 query).
     *
     * @param list<array<string, mixed>>|null $pegawaiList
     * @return array<string, array<string, mixed>> Map nip => hasil perhitungan
     */
    public function hitungSemuaPegawai(int $tahun, ?array $pegawaiList = null): array
    {
        if ($pegawaiList === null) {
            $pegawaiList = $this->loadAllPegawai();
        }

        $kalenderCur   = $this->getNonWorkingDateMap($tahun);
        $cutiBersama   = $this->getCutiBersamaMap($tahun);
        $penugasanCur  = $this->groupByNip($this->loadPenugasanTahun($tahun));
        $riwayatAll    = $this->groupByNip($this->loadRiwayatCutiAll());
        $saldoCur      = $this->loadSaldoTahun($tahun);

        // Bila tahun >= 2027, siapkan data tahun N-1 (dan N-2 bila >= 2028) untuk carry-over otomatis
        $prevKalender  = ($tahun > self::TRACKING_START_YEAR) ? $this->getNonWorkingDateMap($tahun - 1) : [];
        $prevCutiBers  = ($tahun > self::TRACKING_START_YEAR) ? $this->getCutiBersamaMap($tahun - 1) : [];
        $prevPenugasan = ($tahun > self::TRACKING_START_YEAR) ? $this->groupByNip($this->loadPenugasanTahun($tahun - 1)) : [];

        $prev2Kalender  = ($tahun > self::TRACKING_START_YEAR + 1) ? $this->getNonWorkingDateMap($tahun - 2) : [];
        $prev2CutiBers  = ($tahun > self::TRACKING_START_YEAR + 1) ? $this->getCutiBersamaMap($tahun - 2) : [];
        $prev2Penugasan = ($tahun > self::TRACKING_START_YEAR + 1) ? $this->groupByNip($this->loadPenugasanTahun($tahun - 2)) : [];

        $result = [];
        foreach ($pegawaiList as $peg) {
            $nip = trim((string) ($peg['nip'] ?? ''));
            if ($nip === '') {
                continue;
            }
            $result[$nip] = $this->computeSingle(
                $peg,
                $tahun,
                $kalenderCur,
                $cutiBersama,
                $penugasanCur[$nip] ?? [],
                $riwayatAll[$nip] ?? [],
                $saldoCur[$nip] ?? null,
                [
                    'prev_kalender'  => $prevKalender,
                    'prev_cb'        => $prevCutiBers,
                    'prev_penugasan' => $prevPenugasan[$nip] ?? [],
                    'prev2_kalender' => $prev2Kalender,
                    'prev2_cb'       => $prev2CutiBers,
                    'prev2_penugasan'=> $prev2Penugasan[$nip] ?? [],
                ]
            );
        }

        return $result;
    }

    /**
     * Hitung hak & sisa cuti untuk 1 pegawai pada tahun tertentu.
     *
     * @param array<string, mixed> $pegawai
     * @return array<string, mixed>
     */
    public function hitungUntukPegawai(array $pegawai, int $tahun, ?int $excludeRiwayatId = null): array
    {
        $nip         = trim((string) ($pegawai['nip'] ?? ''));
        $kalenderCur = $this->getNonWorkingDateMap($tahun);
        $cutiBersama = $this->getCutiBersamaMap($tahun);
        $penugasan   = $this->loadPenugasanTahun($tahun, $nip);
        $riwayat     = $this->loadRiwayatCutiAll($nip);
        $saldoMap    = $this->loadSaldoTahun($tahun);

        if ($excludeRiwayatId !== null && $excludeRiwayatId > 0) {
            $riwayat = array_values(array_filter($riwayat, static fn (array $r): bool => (int) ($r['id'] ?? 0) !== $excludeRiwayatId));
        }

        $prevData = [
            'prev_kalender'   => ($tahun > self::TRACKING_START_YEAR) ? $this->getNonWorkingDateMap($tahun - 1) : [],
            'prev_cb'         => ($tahun > self::TRACKING_START_YEAR) ? $this->getCutiBersamaMap($tahun - 1) : [],
            'prev_penugasan'  => ($tahun > self::TRACKING_START_YEAR) ? $this->loadPenugasanTahun($tahun - 1, $nip) : [],
            'prev2_kalender'  => ($tahun > self::TRACKING_START_YEAR + 1) ? $this->getNonWorkingDateMap($tahun - 2) : [],
            'prev2_cb'        => ($tahun > self::TRACKING_START_YEAR + 1) ? $this->getCutiBersamaMap($tahun - 2) : [],
            'prev2_penugasan' => ($tahun > self::TRACKING_START_YEAR + 1) ? $this->loadPenugasanTahun($tahun - 2, $nip) : [],
        ];

        return $this->computeSingle(
            $pegawai,
            $tahun,
            $kalenderCur,
            $cutiBersama,
            $penugasan,
            $riwayat,
            $saldoMap[$nip] ?? null,
            $prevData
        );
    }

    /**
     * Validasi pengajuan cuti berdasarkan ketentuan Buku Saku ASN (PNS & PPPK).
     *
     * @param array<string, mixed> $pegawai
     * @return array{ok:bool, hari_kerja:int, hari_kalender:int, message:string, warning:string, quota:array<string, mixed>}
     */
    public function validasiPengajuanCuti(
        array $pegawai,
        string $jenisCuti,
        string $tglMulai,
        string $tglSelesai,
        ?int $excludeRiwayatId = null,
        ?int $overrideHariKerja = null,
        ?int $overrideHariKalender = null
    ): array {
        $ts1 = strtotime($tglMulai);
        $ts2 = strtotime($tglSelesai);
        if ($ts1 === false || $ts2 === false || $ts2 < $ts1) {
            return [
                'ok'            => false,
                'hari_kerja'    => 0,
                'hari_kalender' => 0,
                'message'       => 'Rentang tanggal cuti tidak valid.',
                'warning'       => '',
                'quota'         => [],
            ];
        }

        $tahun         = (int) date('Y', $ts1);
        $nonWorkingMap = $this->getNonWorkingDateMap($tahun);
        if ((int) date('Y', $ts2) !== $tahun) {
            $nonWorkingMap = array_merge($nonWorkingMap, $this->getNonWorkingDateMap((int) date('Y', $ts2)));
        }

        $hariKalender = self::hitungHariKalender($tglMulai, $tglSelesai);
        $hariKalenderEfektif = ($overrideHariKalender !== null && $overrideHariKalender > 0)
            ? max($hariKalender, $overrideHariKalender)
            : $hariKalender;
        $hariKerja    = ($overrideHariKerja !== null && $overrideHariKerja > 0)
            ? $overrideHariKerja
            : self::hitungHariKerjaEfektif($tglMulai, $tglSelesai, $nonWorkingMap);

        $quota  = $this->hitungUntukPegawai($pegawai, $tahun, $excludeRiwayatId);
        $status = $quota['status_pegawai'];
        $isPppk = ($status === 'PPPK');
        $jNorm  = strtolower(trim($jenisCuti));

        // 1. Tugas Kedinasan Lain tidak dibatasi kuota cuti
        if ($jNorm === 'tugas kedinasan lain') {
            return [
                'ok'            => true,
                'hari_kerja'    => $hariKerja,
                'hari_kalender' => $hariKalender,
                'message'       => '',
                'warning'       => '',
                'quota'         => $quota,
            ];
        }

        // 2. Cuti Besar: Hanya PNS dengan masa kerja >= 5 tahun terus-menerus (maks. 3 bulan)
        if ($jNorm === 'cuti besar') {
            if ($isPppk) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                    'message' => 'Berdasarkan ketentuan Buku Saku ASN BGTK Lampung, Cuti Besar tidak berlaku bagi pegawai PPPK.',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if (! $quota['memenuhi_syarat_5_tahun']) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                    'message' => 'Cuti Besar hanya berlaku bagi PNS dengan masa kerja minimal 5 tahun terus-menerus (masa kerja saat ini: ' . $quota['masa_kerja_teks'] . ').',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if ($hariKalenderEfektif > 93) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Lama Cuti Besar paling lama 3 bulan (maksimal 93 hari kalender).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            return [
                'ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                'message' => '',
                'warning' => 'Catatan: PNS yang mengambil Cuti Besar tidak berhak lagi mengajukan Cuti Tahunan pada tahun yang sama.',
                'quota' => $quota,
            ];
        }

        // 3. Cuti di Luar Tanggungan Negara (CLTN): Hanya PNS masa kerja >= 5 tahun (maks. 3 tahun + perpanjangan 1 tahun)
        if ($jNorm === 'cuti di luar tanggungan negara' || $jNorm === 'cltn') {
            if ($isPppk) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Cuti di Luar Tanggungan Negara (CLTN) tidak berlaku bagi pegawai PPPK.',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if (! $quota['memenuhi_syarat_5_tahun']) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'CLTN hanya berlaku bagi PNS dengan masa kerja minimal 5 tahun terus-menerus (masa kerja saat ini: ' . $quota['masa_kerja_teks'] . ').',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if ($hariKalenderEfektif > 1462) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Lama Cuti di Luar Tanggungan Negara paling lama 3 tahun (atau maksimal 4 tahun termasuk perpanjangan 1 tahun).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            $warnCltn = $hariKalenderEfektif > 1096
                ? 'Catatan: CLTN di atas 3 tahun memerlukan persetujuan perpanjangan paling lama 1 tahun.'
                : '';
            return ['ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif, 'message' => '', 'warning' => $warnCltn, 'quota' => $quota];
        }

        // 4. Cuti Karena Alasan Penting (CAP): khusus PNS (maks. 1 bulan); PPPK tidak berdiri terpisah
        if ($jNorm === 'cuti alasan penting' || $jNorm === 'cuti karena alasan penting') {
            if ($isPppk) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Cuti Karena Alasan Penting tidak berdiri terpisah bagi PPPK. Kebutuhan mendesak keluarga bagi PPPK diajukan melalui Cuti Tahunan (maks. 6 hari kerja bila masa kerja < 1 tahun).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if ($hariKalenderEfektif > 31) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Cuti Karena Alasan Penting (CAP) paling lama 1 bulan (maksimal 31 hari kalender).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            return ['ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif, 'message' => '', 'warning' => '', 'quota' => $quota];
        }

        // 5. Cuti Sakit: PNS maks. 1 tahun (+ perpanjangan 6 bulan); PPPK sakit berkepanjangan maks. 1 bulan (gugur kandungan 1,5 bulan)
        if ($jNorm === 'cuti sakit') {
            $warn = '';
            if (! $isPppk && $hariKalenderEfektif > 548) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Bagi PNS, Cuti Sakit paling lama 1 tahun (atau maksimal 1,5 tahun termasuk perpanjangan 6 bulan).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            if ($isPppk && $hariKalenderEfektif > 31 && $hariKalenderEfektif <= 46) {
                $warn = 'Catatan PPPK: Cuti sakit berkepanjangan dibatasi maksimal 1 bulan (kecuali gugur kandungan 1,5 bulan).';
            } elseif ($isPppk && $hariKalenderEfektif > 46) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Bagi PPPK, Cuti Sakit paling lama 1 bulan (atau 1,5 bulan khusus gugur kandungan).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            return ['ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif, 'message' => '', 'warning' => $warn, 'quota' => $quota];
        }

        // 6. Cuti Melahirkan: PNS & PPPK maksimal 3 bulan
        if ($jNorm === 'cuti melahirkan') {
            if ($hariKalenderEfektif > 93) {
                return [
                    'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif,
                    'message' => 'Lama Cuti Melahirkan paling lama 3 bulan (maksimal 93 hari kalender).',
                    'warning' => '', 'quota' => $quota,
                ];
            }
            return ['ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalenderEfektif, 'message' => '', 'warning' => '', 'quota' => $quota];
        }

        // 7. Cuti Tahunan (dan Cuti Izin)
        if ($hariKerja <= 0) {
            return [
                'ok' => false, 'hari_kerja' => 0, 'hari_kalender' => $hariKalender,
                'message' => 'Rentang tanggal yang dipilih seluruhnya jatuh pada akhir pekan, Hari Libur Nasional, atau Cuti Bersama (0 hari kerja efektif).',
                'warning' => '', 'quota' => $quota,
            ];
        }

        if ($quota['ambil_cuti_besar']) {
            return [
                'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                'message' => 'Pegawai PNS ini sudah mengambil Cuti Besar pada tahun ' . $tahun . ', sehingga tidak berhak lagi mengajukan Cuti Tahunan di tahun yang sama.',
                'warning' => '', 'quota' => $quota,
            ];
        }

        if (! $quota['memenuhi_syarat_1_tahun']) {
            if ($isPppk) {
                $sisaKhusus = (int) $quota['sisa_khusus_pppk'];
                if ($hariKerja > $sisaKhusus) {
                    return [
                        'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                        'message' => 'PPPK dengan masa kerja < 1 tahun hanya berhak maksimal 6 hari kerja untuk alasan mendesak keluarga (sisa kuota khusus: ' . $sisaKhusus . ' hari kerja, diajukan: ' . $hariKerja . ' hari kerja).',
                        'warning' => '', 'quota' => $quota,
                    ];
                }
                return [
                    'ok' => true, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                    'message' => '',
                    'warning' => 'PPPK masa kerja < 1 tahun: pengajuan menggunakan kuota khusus alasan keluarga mendesak (maks. 6 hari kerja) dengan bukti pendukung.',
                    'quota' => $quota,
                ];
            }

            return [
                'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                'message' => 'PNS/CPNS wajib memiliki masa kerja minimal 1 tahun terus-menerus untuk mengambil Cuti Tahunan (masa kerja saat ini: ' . $quota['masa_kerja_teks'] . ').',
                'warning' => '', 'quota' => $quota,
            ];
        }

        $sisaTersedia = (int) $quota['sisa_cuti_tahunan'];
        if ($hariKerja > $sisaTersedia) {
            return [
                'ok' => false, 'hari_kerja' => $hariKerja, 'hari_kalender' => $hariKalender,
                'message' => 'Jumlah hari kerja diajukan (' . $hariKerja . ' hari kerja) melebihi Sisa Cuti Tahunan tersedia tahun ' . $tahun . ' (' . $sisaTersedia . ' hari kerja).',
                'warning' => '', 'quota' => $quota,
            ];
        }

        return [
            'ok'            => true,
            'hari_kerja'    => $hariKerja,
            'hari_kalender' => $hariKalender,
            'message'       => '',
            'warning'       => '',
            'quota'         => $quota,
        ];
    }

    // ─────────────────────────────────────────────────────────────────────────
    // INTI PERHITUNGAN PER PEGAWAI
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @param array<string, mixed> $pegawai
     * @param array<string, array{tanggal:string, jenis:string, keterangan:string}> $nonWorkingMap
     * @param array<string, string> $cutiBersamaMap
     * @param list<array<string, mixed>> $penugasanRows
     * @param list<array<string, mixed>> $riwayatAllRows
     * @param array<string, mixed>|null $saldoRow
     * @param array<string, mixed> $prevData
     * @return array<string, mixed>
     */
    private function computeSingle(
        array $pegawai,
        int $tahun,
        array $nonWorkingMap,
        array $cutiBersamaMap,
        array $penugasanRows,
        array $riwayatAllRows,
        ?array $saldoRow,
        array $prevData
    ): array {
        $nip    = trim((string) ($pegawai['nip'] ?? ''));
        $nama   = trim((string) ($pegawai['nama'] ?? ''));
        $status = strtoupper(trim((string) ($pegawai['status_pegawai'] ?? 'PNS'))) ?: 'PNS';
        $isPppk = ($status === 'PPPK');
        $tmt    = trim((string) ($pegawai['tmt_awal'] ?? ''));

        $refDate = $this->resolveReferenceDate($tahun);
        [$mkTahun, $mkBulan, $mkHariTotal, $mkTeks] = $this->hitungMasaKerjaDetail($tmt, $refDate);

        // Syarat masa kerja minimal 1 tahun & 5 tahun terus-menerus
        // (Jika tmt_awal kosong di DB, dianggap memenuhi syarat 1 tahun agar tidak memblokir data lama)
        $hasTmt   = ($tmt !== '' && $tmt !== '0000-00-00' && strtotime($tmt) !== false);
        $syarat1  = ! $hasTmt || ($mkTahun >= 1);
        $syarat5  = ! $hasTmt || ($mkTahun >= 5);

        // 1. Pisahkan riwayat cuti tahun berjalan ($tahun)
        $rincianTahunan  = [];
        $terpakaiTahunan = 0;
        $ambilCutiBesar  = false;
        $cutiLainSummary = [];
        $cutiLainList    = [];

        $yStart = sprintf('%04d-01-01', $tahun);
        $yEnd   = sprintf('%04d-12-31', $tahun);

        foreach ($riwayatAllRows as $r) {
            if (($r['status'] ?? '') !== 'Cuti') {
                continue;
            }
            $m = (string) ($r['tanggal_mulai'] ?? '');
            $s = (string) ($r['tanggal_selesai'] ?? '');
            if ($m === '' || $s === '' || $m === '0000-00-00' || $s === '0000-00-00') {
                continue;
            }
            if ($m > $yEnd || $s < $yStart) {
                continue;
            }

            $clipM = max($m, $yStart);
            $clipS = min($s, $yEnd);
            $jenis = trim((string) ($r['jenis_cuti'] ?? '')) ?: 'Cuti Tahunan';
            $jLow  = strtolower($jenis);

            $hariKerja    = self::hitungHariKerjaEfektif($clipM, $clipS, $nonWorkingMap);
            $hariKalender = self::hitungHariKalender($clipM, $clipS);

            if ($jLow === 'cuti besar') {
                $ambilCutiBesar = true;
            }

            if ($jLow === 'cuti tahunan' || $jLow === 'cuti izin') {
                $terpakaiTahunan += $hariKerja;
                $rincianTahunan[] = [
                    'id'              => (int) ($r['id'] ?? 0),
                    'jenis_cuti'      => $jenis,
                    'tanggal_mulai'   => $m,
                    'tanggal_selesai' => $s,
                    'hari_kerja'      => $hariKerja,
                    'hari_kalender'   => $hariKalender,
                    'keterangan'      => (string) ($r['keterangan'] ?? ''),
                ];
            } elseif ($jLow !== 'tugas kedinasan lain') {
                if (! isset($cutiLainSummary[$jenis])) {
                    $cutiLainSummary[$jenis] = ['jumlah_pengajuan' => 0, 'hari_kalender' => 0, 'hari_kerja' => 0];
                }
                $cutiLainSummary[$jenis]['jumlah_pengajuan']++;
                $cutiLainSummary[$jenis]['hari_kalender'] += $hariKalender;
                $cutiLainSummary[$jenis]['hari_kerja']    += $hariKerja;
                $cutiLainList[] = [
                    'id'              => (int) ($r['id'] ?? 0),
                    'jenis_cuti'      => $jenis,
                    'tanggal_mulai'   => $m,
                    'tanggal_selesai' => $s,
                    'hari_kerja'      => $hariKerja,
                    'hari_kalender'   => $hariKalender,
                    'keterangan'      => (string) ($r['keterangan'] ?? ''),
                ];
            }
        }

        // 2. Hitung Hak Dasar Tahun Berjalan (N)
        $kuotaKhususPppk = 0;
        if (! $syarat1) {
            $hakDasar = 0;
            if ($isPppk) {
                $kuotaKhususPppk = 6; // PPPK < 1 tahun: maks. 6 hari kerja khusus alasan mendesak keluarga
            }
        } elseif (! $isPppk && $ambilCutiBesar) {
            $hakDasar = 0; // PNS yang mengambil Cuti Besar tahun berjalan tidak berhak Cuti Tahunan di tahun sama
        } else {
            $hakDasar = 12;
        }

        // 3. Plafon maksimal akumulasi (Hak Dasar + Carry-Over) berdasarkan status & masa kerja
        $ditangguhkanN1 = ! empty($saldoRow['ditangguhkan_n1']);
        if ($hakDasar === 0) {
            $plafonMaks = 0;
            $maxCarry   = 0;
        } elseif ($isPppk) {
            // Buku Saku Hal. 1: PPPK akumulasi maks 18 hari jika masa kerja/kontrak > 2 tahun, maks 24 hari jika > 3 tahun
            if ($mkTahun > 3 || ($mkTahun === 3 && $mkBulan > 0)) {
                $plafonMaks = 24;
                $maxCarry   = 12;
            } elseif ($mkTahun > 2 || ($mkTahun === 2 && $mkBulan > 0)) {
                $plafonMaks = 18;
                $maxCarry   = 6;
            } else {
                $plafonMaks = 12;
                $maxCarry   = 0;
            }
        } else {
            // PNS: default carry-over N-1 maks 6 hari (total 18); jika ditangguhkan atau tidak diambil >= 2 thn berturut-turut maks 24
            $plafonMaks = $ditangguhkanN1 ? 24 : 18;
            $maxCarry   = $ditangguhkanN1 ? 12 : 6;
        }

        // 4. Hitung Carry-Over (N-1 & N-2)
        $carryN1 = 0;
        $carryN2 = 0;

        if ($hakDasar > 0 && $maxCarry > 0) {
            $hasManualN1 = ($saldoRow !== null && $saldoRow['sisa_n1'] !== null && $saldoRow['sisa_n1'] !== '');
            $hasManualN2 = ($saldoRow !== null && $saldoRow['sisa_n2'] !== null && $saldoRow['sisa_n2'] !== '');

            if ($hasManualN1 || $hasManualN2) {
                $rawN1 = $hasManualN1 ? max(0, (int) $saldoRow['sisa_n1']) : 0;
                $rawN2 = $hasManualN2 ? max(0, (int) $saldoRow['sisa_n2']) : 0;

                if ($ditangguhkanN1 && ! $isPppk) {
                    $carryN1    = min(12, $rawN1);
                    $carryN2    = 0;
                    $plafonMaks = 24;
                } else {
                    $carryN1 = min(6, $rawN1);
                    // Sisa N-2 hanya berlaku jika plafon mendukung 24 hari (PNS, atau PPPK > 3 tahun)
                    if (! $isPppk || $plafonMaks >= 24) {
                        $carryN2 = min(6, $rawN2);
                        if ($carryN2 > 0) {
                            $plafonMaks = 24;
                        }
                    }
                }
            } elseif ($tahun > self::TRACKING_START_YEAR) {
                // Otomatis dari data riwayat tahun N-1 (mulai tahun 2027 ke atas, karena 2026 tercatat penuh di SIMPEG)
                [$sisaPrev1, $terpakaiPrev1] = $this->hitungSisaMurniTahun(
                    $pegawai,
                    $tahun - 1,
                    $prevData['prev_kalender'] ?? [],
                    $prevData['prev_cb'] ?? [],
                    $prevData['prev_penugasan'] ?? [],
                    $riwayatAllRows
                );

                if ($ditangguhkanN1 && ! $isPppk) {
                    $carryN1    = min(12, $sisaPrev1);
                    $plafonMaks = 24;
                } else {
                    $carryN1 = min(6, $sisaPrev1);
                }

                // Jika >= 2028 dan 2 tahun berturut-turut (N-2 & N-1) tidak diambil sama sekali
                if ($tahun > self::TRACKING_START_YEAR + 1 && $terpakaiPrev1 === 0 && (! $isPppk || $plafonMaks >= 24)) {
                    [$sisaPrev2, $terpakaiPrev2] = $this->hitungSisaMurniTahun(
                        $pegawai,
                        $tahun - 2,
                        $prevData['prev2_kalender'] ?? [],
                        $prevData['prev2_cb'] ?? [],
                        $prevData['prev2_penugasan'] ?? [],
                        $riwayatAllRows
                    );
                    if ($terpakaiPrev2 === 0 && $sisaPrev2 > 0) {
                        $carryN2    = min(6, $sisaPrev2);
                        $plafonMaks = 24;
                    }
                }
            }
        }

        $carryTotal = min(max(0, $plafonMaks - $hakDasar), $carryN1 + $carryN2);
        if ($carryN1 + $carryN2 > $carryTotal) {
            $carryN1 = min($carryN1, $carryTotal);
            $carryN2 = max(0, $carryTotal - $carryN1);
        }

        // 5. Deteksi Penugasan SDM (Kode & SDM) yang bertepatan dengan tanggal Cuti Bersama (Keppres)
        // Buku Saku Hal. 3 Bagian 7: hak cuti tahunan ditambah sejumlah hari cuti bersama yang tidak diberikan karena penugasan dinas
        $detailTugasCutiBersama = [];
        foreach ($cutiBersamaMap as $tglCb => $ketCb) {
            foreach ($penugasanRows as $ps) {
                $pm = (string) ($ps['tanggal_mulai_tugas'] ?? '');
                $psEnd = (string) ($ps['tanggal_selesai_tugas'] ?? '');
                if ($pm !== '' && $psEnd !== '' && $pm <= $tglCb && $psEnd >= $tglCb) {
                    if (! isset($detailTugasCutiBersama[$tglCb])) {
                        $detailTugasCutiBersama[$tglCb] = [
                            'tanggal'                 => $tglCb,
                            'keterangan_cuti_bersama' => $ketCb,
                            'kode_kegiatan'           => (string) ($ps['kode_kegiatan'] ?? '-'),
                            'nama_kegiatan'           => (string) ($ps['nama_kegiatan'] ?? ''),
                            'kategori_peran'          => (string) ($ps['kategori_peran'] ?? ''),
                            'file_spt'                => (string) ($ps['file_spt'] ?? ''),
                        ];
                    }
                    break; // 1 tanggal Cuti Bersama dihitung maks +1 hari pengganti
                }
            }
        }
        ksort($detailTugasCutiBersama);
        $tambahanCutiBersama = count($detailTugasCutiBersama);

        // 6. Penyesuaian manual Admin TU (opsional)
        $penyesuaianHari = $saldoRow !== null ? (int) ($saldoRow['penyesuaian_hari'] ?? 0) : 0;
        $catatanSaldo    = $saldoRow !== null ? (string) ($saldoRow['catatan'] ?? '') : '';

        // 7. Total Hak & Sisa Cuti Tahunan
        if (! $syarat1 && $isPppk) {
            // PPPK masa kerja < 1 tahun: hak reguler 0, kuota khusus mendesak keluarga 6 hari
            $totalHakTahunan = $tambahanCutiBersama + max(0, $penyesuaianHari);
            $sisaTahunan     = max(0, $totalHakTahunan - $terpakaiTahunan);
            $sisaKhususPppk  = max(0, $kuotaKhususPppk - $terpakaiTahunan);
        } elseif (! $isPppk && $ambilCutiBesar) {
            // PNS yang mengambil Cuti Besar: hak dasar & carry-over tahun berjalan gugur (0)
            $totalHakTahunan = 0;
            $sisaTahunan     = 0;
            $sisaKhususPppk  = 0;
        } else {
            $totalHakTahunan = max(0, $hakDasar + $carryTotal + $tambahanCutiBersama + $penyesuaianHari);
            $sisaTahunan     = max(0, $totalHakTahunan - $terpakaiTahunan);
            $sisaKhususPppk  = 0;
        }

        return [
            'tahun'                      => $tahun,
            'nip'                        => $nip,
            'nama'                       => $nama,
            'jabatan'                    => (string) ($pegawai['jabatan'] ?? ''),
            'golongan'                   => (string) ($pegawai['golongan'] ?? ''),
            'status_pegawai'             => $status,
            'tmt_awal'                   => $tmt,
            'masa_kerja_tahun'           => $mkTahun,
            'masa_kerja_bulan'           => $mkBulan,
            'masa_kerja_teks'            => $mkTeks,
            'memenuhi_syarat_1_tahun'    => $syarat1,
            'memenuhi_syarat_5_tahun'    => $syarat5,
            'kuota_khusus_pppk_mendesak' => $kuotaKhususPppk,
            'sisa_khusus_pppk'           => $sisaKhususPppk,
            'ambil_cuti_besar'           => $ambilCutiBesar,
            'hak_dasar'                  => $hakDasar,
            'carry_n1'                   => $carryN1,
            'carry_n2'                   => $carryN2,
            'carry_over_total'           => $carryTotal,
            'ditangguhkan_n1'            => $ditangguhkanN1,
            'plafon_maks_akumulasi'      => $plafonMaks,
            'tambahan_cuti_bersama'      => $tambahanCutiBersama,
            'detail_tugas_cuti_bersama'  => array_values($detailTugasCutiBersama),
            'penyesuaian_hari'           => $penyesuaianHari,
            'catatan_saldo'              => $catatanSaldo,
            'saldo_manual_row'           => $saldoRow,
            'total_hak_cuti_tahunan'     => $totalHakTahunan,
            'terpakai_cuti_tahunan'      => $terpakaiTahunan,
            'sisa_cuti_tahunan'          => $sisaTahunan,
            'rincian_cuti_tahunan'       => $rincianTahunan,
            'cuti_lainnya_summary'       => $cutiLainSummary,
            'cuti_lainnya_list'          => $cutiLainList,
        ];
    }

    /**
     * Hitung sisa murni tahun sebelumnya (untuk carry-over otomatis tahun >= 2027).
     *
     * @param array<string, mixed> $pegawai
     * @param array<string, array{tanggal:string, jenis:string, keterangan:string}> $nonWorkingMap
     * @param array<string, string> $cutiBersamaMap
     * @param list<array<string, mixed>> $penugasanRows
     * @param list<array<string, mixed>> $riwayatAllRows
     * @return array{0:int, 1:int} [sisaMurni, terpakaiTahunTersebut]
     */
    private function hitungSisaMurniTahun(
        array $pegawai,
        int $tahun,
        array $nonWorkingMap,
        array $cutiBersamaMap,
        array $penugasanRows,
        array $riwayatAllRows
    ): array {
        $tmt    = trim((string) ($pegawai['tmt_awal'] ?? ''));
        $status = strtoupper(trim((string) ($pegawai['status_pegawai'] ?? 'PNS'))) ?: 'PNS';
        $hasTmt = ($tmt !== '' && $tmt !== '0000-00-00' && strtotime($tmt) !== false);

        [$mkTahun] = $this->hitungMasaKerjaDetail($tmt, sprintf('%04d-12-31', $tahun));
        if ($hasTmt && $mkTahun < 1) {
            return [0, 0];
        }

        $yStart          = sprintf('%04d-01-01', $tahun);
        $yEnd            = sprintf('%04d-12-31', $tahun);
        $terpakai        = 0;
        $ambilCutiBesar  = false;

        foreach ($riwayatAllRows as $r) {
            if (($r['status'] ?? '') !== 'Cuti') {
                continue;
            }
            $m = (string) ($r['tanggal_mulai'] ?? '');
            $s = (string) ($r['tanggal_selesai'] ?? '');
            if ($m === '' || $s === '' || $m === '0000-00-00' || $s === '0000-00-00' || $m > $yEnd || $s < $yStart) {
                continue;
            }
            $jLow = strtolower(trim((string) ($r['jenis_cuti'] ?? '')) ?: 'cuti tahunan');
            if ($jLow === 'cuti besar') {
                $ambilCutiBesar = true;
            }
            if ($jLow === 'cuti tahunan' || $jLow === 'cuti izin') {
                $terpakai += self::hitungHariKerjaEfektif(max($m, $yStart), min($s, $yEnd), $nonWorkingMap);
            }
        }

        if ($status !== 'PPPK' && $ambilCutiBesar) {
            return [0, $terpakai];
        }

        $cbDays = 0;
        foreach ($cutiBersamaMap as $tglCb => $_) {
            foreach ($penugasanRows as $ps) {
                $pm    = (string) ($ps['tanggal_mulai_tugas'] ?? '');
                $psEnd = (string) ($ps['tanggal_selesai_tugas'] ?? '');
                if ($pm !== '' && $psEnd !== '' && $pm <= $tglCb && $psEnd >= $tglCb) {
                    $cbDays++;
                    break;
                }
            }
        }

        $hakMurni = 12 + $cbDays;
        return [max(0, $hakMurni - $terpakai), $terpakai];
    }

    private function resolveReferenceDate(int $tahun): string
    {
        if ($this->referenceDateOverride !== null && strtotime($this->referenceDateOverride) !== false) {
            return date('Y-m-d', strtotime($this->referenceDateOverride));
        }
        $curYear = (int) date('Y');
        if ($tahun === $curYear) {
            return date('Y-m-d');
        }
        if ($tahun < $curYear) {
            return sprintf('%04d-12-31', $tahun);
        }
        return sprintf('%04d-01-01', $tahun);
    }

    /**
     * @return array{0:int, 1:int, 2:int, 3:string} [tahun, bulan, totalHari, teks]
     */
    private function hitungMasaKerjaDetail(string $tmtAwal, string $refYmd): array
    {
        if ($tmtAwal === '' || $tmtAwal === '0000-00-00' || strtotime($tmtAwal) === false) {
            return [0, 0, 0, '-'];
        }
        try {
            $start = new \DateTime($tmtAwal);
            $end   = new \DateTime($refYmd);
            if ($start > $end) {
                return [0, 0, 0, '0 tahun 0 bulan'];
            }
            $diff = $start->diff($end);
            return [(int) $diff->y, (int) $diff->m, (int) $diff->days, $diff->y . ' tahun ' . $diff->m . ' bulan'];
        } catch (\Throwable $e) {
            return [0, 0, 0, '-'];
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // DATA LOADERS (BATCH & FALLBACK AMAN)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @return list<array<string, mixed>>
     */
    private function loadKalenderTahun(int $tahun): array
    {
        if ($this->injectedKalenderByYear !== null) {
            return $this->injectedKalenderByYear[$tahun] ?? ($tahun === 2026 ? CutiSaldoModel::getDefaultKalender2026() : []);
        }

        try {
            $model = new CutiSaldoModel();
            return $model->getKalenderTahun($tahun);
        } catch (\Throwable $e) {
            return $tahun === 2026 ? CutiSaldoModel::getDefaultKalender2026() : [];
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function loadSaldoTahun(int $tahun): array
    {
        if ($this->injectedSaldoByYear !== null) {
            return $this->injectedSaldoByYear[$tahun] ?? [];
        }

        try {
            $model = new CutiSaldoModel();
            return $model->getSaldoMapTahun($tahun);
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadAllPegawai(): array
    {
        try {
            $db = \Config\Database::connect();
            return $db->table('pegawai')
                ->select('id, nip, nama, status_pegawai, golongan, jabatan, tmt_awal, no_urut_rekap')
                ->orderBy('COALESCE(no_urut_rekap, 9999)', 'ASC', false)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadPenugasanTahun(int $tahun, ?string $nipFilter = null): array
    {
        if ($this->injectedPenugasanByYear !== null) {
            $rows = $this->injectedPenugasanByYear[$tahun] ?? [];
            if ($nipFilter !== null && $nipFilter !== '') {
                return array_values(array_filter($rows, static fn (array $r): bool => (string) ($r['nip'] ?? '') === $nipFilter));
            }
            return $rows;
        }

        try {
            $db = \Config\Database::connect();
            $yStart = sprintf('%04d-01-01', $tahun);
            $yEnd   = sprintf('%04d-12-31', $tahun);

            $builder = $db->table('penugasan_sdm ps')
                ->select('ps.nip, ps.kategori_peran, ps.tanggal_mulai_tugas, ps.tanggal_selesai_tugas, k.kode_kegiatan, k.nama_kegiatan, k.file_spt')
                ->join('kegiatan k', 'k.id_kegiatan = ps.id_kegiatan', 'inner')
                ->where('ps.tanggal_mulai_tugas <=', $yEnd)
                ->where('ps.tanggal_selesai_tugas >=', $yStart);

            if ($nipFilter !== null && $nipFilter !== '') {
                $builder->where('ps.nip', $nipFilter);
            }

            return $builder->get()->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadRiwayatCutiAll(?string $nipFilter = null): array
    {
        if ($this->injectedRiwayatAll !== null) {
            if ($nipFilter !== null && $nipFilter !== '') {
                return array_values(array_filter($this->injectedRiwayatAll, static fn (array $r): bool => (string) ($r['nip'] ?? '') === $nipFilter));
            }
            return $this->injectedRiwayatAll;
        }

        try {
            $db      = \Config\Database::connect();
            $builder = $db->table('riwayat_status')
                ->where('status', 'Cuti')
                ->where('tanggal_mulai IS NOT NULL')
                ->where('tanggal_mulai !=', '0000-00-00')
                ->where('tanggal_selesai IS NOT NULL')
                ->where('tanggal_selesai !=', '0000-00-00');

            if ($nipFilter !== null && $nipFilter !== '') {
                $builder->where('nip', $nipFilter);
            }

            return $builder->orderBy('tanggal_mulai', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return array<string, list<array<string, mixed>>>
     */
    private function groupByNip(array $rows): array
    {
        $map = [];
        foreach ($rows as $r) {
            $nip = (string) ($r['nip'] ?? '');
            if ($nip !== '') {
                $map[$nip][] = $r;
            }
        }
        return $map;
    }
}
