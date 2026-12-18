<?php

namespace App\Controllers;

use App\Libraries\CutiQuotaCalculator;
use App\Libraries\SuratCutiDocxGenerator;
use App\Models\PegawaiModel;

require_once APPPATH . 'Helpers/abk_ptp_helper.php';

class SuratCuti extends BaseController
{
    private const NIP_KEPALA_BGTK   = '198404092008011005';
    private const NIP_KASUBBAG_UMUM = '197202232005011001';

    protected PegawaiModel $pegawaiModel;
    protected ?CutiQuotaCalculator $cutiCalculator = null;

    public function __construct()
    {
        $this->pegawaiModel   = new PegawaiModel();
        $this->cutiCalculator = new CutiQuotaCalculator();
    }

    protected function getCutiCalculator(): CutiQuotaCalculator
    {
        if ($this->cutiCalculator === null) {
            $this->cutiCalculator = new CutiQuotaCalculator();
        }
        return $this->cutiCalculator;
    }

    /**
     * Halaman form & Live Preview 3 Halaman A4 Surat Cuti Tahunan.
     */
    public function index(?string $nip = null)
    {
        if ($redirect = $this->guardSuperAdminAccess('Fitur Surat Cuti ASN')) {
            return $redirect;
        }

        $role       = (string) session()->get('role');
        $nipSession = trim((string) session()->get('nip'));

        if ($nip === null || trim($nip) === '') {
            if ($role === 'super_admin') {
                $ownRow = $nipSession !== '' ? $this->pegawaiModel->findByNip($nipSession) : null;
                if ($ownRow) {
                    return redirect()->to('/surat-cuti/' . urlencode($nipSession));
                }
                $firstRow = $this->pegawaiModel
                    ->orderBy('COALESCE(no_urut_rekap, 999)', 'ASC', false)
                    ->orderBy('nama', 'ASC')
                    ->first();
                if ($firstRow && ! empty($firstRow['nip'])) {
                    return redirect()->to('/surat-cuti/' . urlencode((string) $firstRow['nip']));
                }
            }

            if ($nipSession !== '') {
                return redirect()->to('/surat-cuti/' . urlencode($nipSession));
            }

            return redirect()->to('/login');
        }

        $nip = trim($nip);
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'surat-cuti')) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->findByNip($nip);
        if (! $pegawai) {
            return redirect()->to('/dashboard/super-admin')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $resolved = $this->resolvePejabatDanAtasan($nip, $pegawai);

        $pegawaiNavList = [];
        if ($role === 'super_admin') {
            $pegawaiNavList = $this->pegawaiModel
                ->select('nip, nama, golongan, jabatan')
                ->orderBy('COALESCE(no_urut_rekap, 999)', 'ASC', false)
                ->orderBy('nama', 'ASC')
                ->findAll();
        }

        $masaKerjaDefault = $this->hitungMasaKerja($pegawai['tmt_awal'] ?? null, date('Y-m-d'));
        $tahunAktif       = (int) date('Y');
        $calc             = $this->getCutiCalculator();
        $cutiInfo         = $calc->hitungUntukPegawai($pegawai, $tahunAktif);
        $nonWorkingMap    = $calc->getNonWorkingDateMap($tahunAktif) + $calc->getNonWorkingDateMap($tahunAktif + 1);
        $nonWorkingDates  = [];
        foreach ($nonWorkingMap as $tgl => $info) {
            $nonWorkingDates[$tgl] = ($info['jenis'] === 'cuti_bersama' ? 'Cuti Bersama: ' : 'Libur Nasional: ') . ($info['keterangan'] ?: $tgl);
        }

        $rawJenisGet  = trim((string) ($this->request->getGet('jenis') ?? ''));
        $selectedMeta = SuratCutiDocxGenerator::resolveJenisCutiMeta($rawJenisGet);
        $isPppkPeg    = strtoupper(trim((string) ($pegawai['status_pegawai'] ?? 'PNS'))) === 'PPPK';
        if ($isPppkPeg && ! empty($selectedMeta['pns_only'])) {
            $selectedMeta = SuratCutiDocxGenerator::JENIS_CUTI_MAP['cuti_tahunan'];
        }

        return view('surat_cuti/index', [
            'nip'              => $nip,
            'pegawai'          => $pegawai,
            'isPtp'            => $resolved['is_ptp'],
            'atasan'           => $resolved['atasan'],
            'pejabat'          => $resolved['pejabat'],
            'masaKerjaDefault' => $masaKerjaDefault,
            'cutiInfo'         => $cutiInfo,
            'nonWorkingDates'  => $nonWorkingDates,
            'jenisCutiMap'     => SuratCutiDocxGenerator::JENIS_CUTI_MAP,
            'selectedJenis'    => (string) $selectedMeta['slug'],
            'pegawaiNavList'   => $pegawaiNavList,
            'role'             => $role,
            'back_url'         => 'pegawai/profil/' . urlencode($nip),
            'page_title'       => 'Surat Cuti ASN — ' . ($pegawai['nama'] ?? $nip),
            'title_icon'       => 'fas fa-calendar-minus',
        ]);
    }

    /**
     * Proses pembuatan & pengunduhan langsung file Word (.docx) Paket Cuti Tahunan (3 Halaman).
     */
    public function download(string $nip)
    {
        if ($redirect = $this->guardSuperAdminAccess('Fitur Surat Cuti ASN')) {
            return $redirect;
        }

        $nip = trim($nip);
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'surat-cuti')) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->findByNip($nip);
        if (! $pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $rawJenis = trim((string) ($this->request->getPost('jenis_cuti') ?? 'cuti_tahunan'));
        if ($rawJenis === '') {
            $rawJenis = 'cuti_tahunan';
        }
        $meta = SuratCutiDocxGenerator::findJenisCutiMeta($rawJenis);
        if ($meta === null) {
            return redirect()->back()->withInput()->with('error', 'Pilihan jenis cuti tidak valid.');
        }

        $tglMulai   = trim((string) $this->request->getPost('tanggal_mulai'));
        $tglSelesai = trim((string) $this->request->getPost('tanggal_selesai'));

        if ($tglMulai === '' || strtotime($tglMulai) === false || $tglSelesai === '' || strtotime($tglSelesai) === false) {
            return redirect()->back()->withInput()->with('error', 'Silakan pilih tanggal mulai dan tanggal selesai cuti dengan benar.');
        }

        if (strtotime($tglSelesai) < strtotime($tglMulai)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai cuti tidak boleh lebih awal dari tanggal mulai cuti.');
        }

        $lamaHariInput = (int) $this->request->getPost('lama_hari');
        $isHariKerja   = ! empty($meta['is_hari_kerja']);
        $calc          = $this->getCutiCalculator();
        $validasi      = $calc->validasiPengajuanCuti(
            $pegawai,
            (string) $meta['validator_label'],
            $tglMulai,
            $tglSelesai,
            null,
            ($isHariKerja && $lamaHariInput >= 1) ? $lamaHariInput : null,
            (! $isHariKerja && $lamaHariInput >= 1) ? $lamaHariInput : null
        );
        if (! $validasi['ok']) {
            return redirect()->back()->withInput()->with('error', $validasi['message']);
        }

        $defaultHari = $isHariKerja
            ? max(1, (int) $validasi['hari_kerja'])
            : max(1, (int) $validasi['hari_kalender']);
        $lamaHari = $lamaHariInput >= 1 ? $lamaHariInput : $defaultHari;
        $quota    = $validasi['quota'] ?? [];

        $tglSurat = trim((string) $this->request->getPost('tanggal_surat'));
        if ($tglSurat === '' || strtotime($tglSurat) === false) {
            $tglSurat = date('Y-m-d');
        }

        $alasanCuti = trim((string) $this->request->getPost('alasan_cuti'));
        $alasanCuti = preg_replace('/\s+/u', ' ', $alasanCuti) ?? $alasanCuti;
        $alasanCuti = mb_substr($alasanCuti, 0, 250);

        $alamatCuti = trim((string) $this->request->getPost('alamat_cuti'));
        $alamatCuti = preg_replace('/\s+/u', ' ', $alamatCuti) ?? $alamatCuti;
        $alamatCuti = mb_substr($alamatCuti, 0, 200);

        $noTelp = trim((string) $this->request->getPost('no_telp'));
        $noTelp = mb_substr($noTelp, 0, 40);

        $masaKerja = trim((string) $this->request->getPost('masa_kerja'));
        if ($masaKerja === '') {
            $masaKerja = $this->hitungMasaKerja($pegawai['tmt_awal'] ?? null, $tglSurat);
        }
        $masaKerja = mb_substr($masaKerja, 0, 60);

        $sisaCuti = trim((string) $this->request->getPost('sisa_cuti'));
        $sisaCuti = preg_replace('/[^0-9]/', '', $sisaCuti) ?? '';

        $nomorSurat = trim((string) $this->request->getPost('nomor_surat'));
        $nomorSurat = preg_replace('/\s+/u', ' ', $nomorSurat) ?? $nomorSurat;
        $nomorSurat = mb_substr($nomorSurat, 0, 120);

        $lampiran = trim((string) $this->request->getPost('lampiran'));
        $lampiran = mb_substr($lampiran, 0, 60);

        $resolved   = $this->resolvePejabatDanAtasan($nip, $pegawai);
        $atasan     = $resolved['atasan'];
        $pejabat    = $resolved['pejabat'];
        $tsMulai    = (int) strtotime($tglMulai);

        $tahunCutiInt = (int) date('Y', $tsMulai);
        $payload = [
            'jenis_cuti'           => (string) $meta['slug'],
            'tahun_cuti'           => (string) $tahunCutiInt,
            'tahun_n1'             => (string) ($tahunCutiInt - 1),
            'tahun_n2'             => (string) ($tahunCutiInt - 2),
            'carry_n1'             => (int) ($quota['carry_n1'] ?? 0),
            'carry_n2'             => (int) ($quota['carry_n2'] ?? 0),
            'ditangguhkan_n1'      => ! empty($quota['ditangguhkan_n1']),
            'nomor_surat'          => $nomorSurat,
            'lampiran'             => $lampiran,
            'tanggal_surat_indo'   => $this->formatTanggalIndo($tglSurat),
            'status_pegawai'       => (string) ($pegawai['status_pegawai'] ?? 'PNS'),
            'pegawai_nama'         => (string) ($pegawai['nama'] ?? ''),
            'pegawai_nip'          => (string) ($pegawai['nip'] ?? $nip),
            'pegawai_golongan'     => (string) ($pegawai['golongan'] ?? '-'),
            'pegawai_jabatan'      => (string) ($pegawai['jabatan'] ?? '-'),
            'masa_kerja'           => $masaKerja,
            'lama_hari'            => $lamaHari,
            'terbilang_hari'       => $this->terbilangIndo($lamaHari),
            'rentang_tanggal_indo' => $this->formatRentangTanggalIndo($tglMulai, $tglSelesai),
            'tanggal_mulai_indo'   => $this->formatTanggalIndo($tglMulai),
            'tanggal_selesai_indo' => $this->formatTanggalIndo($tglSelesai),
            'alasan_cuti'          => $alasanCuti,
            'alamat_cuti'          => $alamatCuti,
            'no_telp'              => $noTelp,
            'sisa_cuti'            => $sisaCuti,
            'atasan_nama'          => $atasan['nama'],
            'atasan_nip'           => $atasan['nip'],
            'pejabat_nama'         => $pejabat['nama'],
            'pejabat_nip'          => $pejabat['nip'],
        ];

        $generator = new SuratCutiDocxGenerator();
        $binary    = $generator->generate($payload);

        $namaClean = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim((string) ($pegawai['nama'] ?? $nip))) ?? 'Pegawai';
        $namaClean = trim($namaClean, '_') ?: 'Pegawai';
        $namaClean = mb_substr($namaClean, 0, 50);

        $fileName = (string) $meta['file_prefix'] . $namaClean . '_' . date('Y-m-d', $tsMulai) . '.docx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($binary);
    }

    /**
     * Tentukan Atasan Langsung otomatis (JF PTP / Kasubbag -> Kepala BGTK; Selain PTP -> Kasubbag Umum)
     * serta Pejabat Yang Berwenang Memberikan Cuti (Kepala BGTK).
     *
     * @param array<string, mixed> $pegawai
     * @return array{
     *   is_ptp:bool,
     *   atasan:array{nama:string, nip:string, jabatan:string},
     *   pejabat:array{nama:string, nip:string, jabatan:string}
     * }
     */
    private function resolvePejabatDanAtasan(string $nip, array $pegawai): array
    {
        $jabatan    = trim((string) ($pegawai['jabatan'] ?? ''));
        $ptpProfile = resolveAbkPtpProfile($nip, $pegawai);
        $isPtp      = ($ptpProfile !== null)
            || (stripos($jabatan, 'Pengembang Teknologi Pembelajaran') !== false);

        $isKasubbagSelf = ($nip === self::NIP_KASUBBAG_UMUM) || (stripos($jabatan, 'Kasubbag') !== false);
        $useKepala      = $isPtp || $isKasubbagSelf;

        $kepalaRow = $this->pegawaiModel->findByNip(self::NIP_KEPALA_BGTK);
        $pejabat   = [
            'nama'    => trim((string) ($kepalaRow['nama'] ?? '')) ?: 'Hendra Apriawan, S.T.',
            'nip'     => trim((string) ($kepalaRow['nip'] ?? '')) ?: self::NIP_KEPALA_BGTK,
            'jabatan' => 'Kepala BGTK Provinsi Lampung',
        ];

        if ($useKepala) {
            $atasan = $pejabat;
        } else {
            $kasubbagRow = $this->pegawaiModel->findByNip(self::NIP_KASUBBAG_UMUM);
            $atasan      = [
                'nama'    => trim((string) ($kasubbagRow['nama'] ?? '')) ?: 'Dr. Agus Supriyanto, S.T., M.T.',
                'nip'     => trim((string) ($kasubbagRow['nip'] ?? '')) ?: self::NIP_KASUBBAG_UMUM,
                'jabatan' => 'Kasubbag Umum BGTK Provinsi Lampung',
            ];
        }

        return [
            'is_ptp'  => $isPtp,
            'atasan'  => $atasan,
            'pejabat' => $pejabat,
        ];
    }

    private function hitungMasaKerja(?string $tmtAwal, ?string $refYmd = null): string
    {
        if (empty($tmtAwal) || $tmtAwal === '0000-00-00' || strtotime($tmtAwal) === false) {
            return '';
        }

        try {
            $start = new \DateTime($tmtAwal);
            $end   = new \DateTime($refYmd && strtotime($refYmd) !== false ? $refYmd : date('Y-m-d'));
            if ($start > $end) {
                return '0 tahun 0 bulan';
            }
            $diff = $start->diff($end);
            return $diff->y . ' tahun ' . $diff->m . ' bulan';
        } catch (\Throwable $e) {
            return '';
        }
    }

    private function hitungHariKerja(string $ymd1, string $ymd2): int
    {
        $ts1 = strtotime($ymd1);
        $ts2 = strtotime($ymd2);
        if ($ts1 === false || $ts2 === false || $ts2 < $ts1) {
            return 1;
        }
        $y1            = (int) date('Y', $ts1);
        $y2            = (int) date('Y', $ts2);
        $calc          = $this->getCutiCalculator();
        $nonWorkingMap = $calc->getNonWorkingDateMap($y1);
        if ($y2 !== $y1) {
            $nonWorkingMap = array_merge($nonWorkingMap, $calc->getNonWorkingDateMap($y2));
        }

        $efektif = CutiQuotaCalculator::hitungHariKerjaEfektif($ymd1, $ymd2, $nonWorkingMap);
        return $efektif > 0 ? $efektif : 0;
    }

    private function terbilangIndo(int $n): string
    {
        $words = $this->terbilangRecursive(max(0, $n));
        return ucwords(trim($words));
    }

    private function terbilangRecursive(int $n): string
    {
        $dasar = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas',
        ];
        if ($n < 12) {
            return $dasar[$n];
        }
        if ($n < 20) {
            return $dasar[$n - 10] . ' belas';
        }
        if ($n < 100) {
            $puluh = intdiv($n, 10);
            $sisa  = $n % 10;
            return $dasar[$puluh] . ' puluh' . ($sisa > 0 ? ' ' . $dasar[$sisa] : '');
        }
        if ($n < 200) {
            $sisa = $n - 100;
            return 'seratus' . ($sisa > 0 ? ' ' . $this->terbilangRecursive($sisa) : '');
        }
        if ($n < 1000) {
            $ratus = intdiv($n, 100);
            $sisa  = $n % 100;
            return $dasar[$ratus] . ' ratus' . ($sisa > 0 ? ' ' . $this->terbilangRecursive($sisa) : '');
        }
        if ($n < 2000) {
            $sisa = $n - 1000;
            return 'seribu' . ($sisa > 0 ? ' ' . $this->terbilangRecursive($sisa) : '');
        }
        if ($n < 1000000) {
            $ribu = intdiv($n, 1000);
            $sisa = $n % 1000;
            return $this->terbilangRecursive($ribu) . ' ribu' . ($sisa > 0 ? ' ' . $this->terbilangRecursive($sisa) : '');
        }
        return (string) $n;
    }

    private function formatTanggalIndo(string $ymd): string
    {
        $ts = strtotime($ymd);
        if ($ts === false) {
            return '';
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        return (int) date('j', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? '') . ' ' . date('Y', $ts);
    }

    private function formatRentangTanggalIndo(string $ymd1, string $ymd2): string
    {
        $t1 = strtotime($ymd1);
        $t2 = strtotime($ymd2);
        if ($t1 === false) {
            return '';
        }
        if ($t2 === false || $ymd1 === $ymd2) {
            return $this->formatTanggalIndo($ymd1);
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        if (date('Y-m', $t1) === date('Y-m', $t2)) {
            return (int) date('j', $t1) . ' s.d ' . (int) date('j', $t2) . ' ' . ($bulan[(int) date('n', $t2)] ?? '') . ' ' . date('Y', $t2);
        }
        if (date('Y', $t1) === date('Y', $t2)) {
            return (int) date('j', $t1) . ' ' . ($bulan[(int) date('n', $t1)] ?? '') . ' s.d ' . $this->formatTanggalIndo($ymd2);
        }
        return $this->formatTanggalIndo($ymd1) . ' s.d ' . $this->formatTanggalIndo($ymd2);
    }
}
