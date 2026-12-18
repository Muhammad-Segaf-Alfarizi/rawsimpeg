<?php

namespace App\Controllers;

use App\Libraries\SuratKehadiranDocxGenerator;
use App\Models\PegawaiModel;

require_once APPPATH . 'Helpers/abk_ptp_helper.php';

class SuratKehadiran extends BaseController
{
    private const NIP_KEPALA_BGTK   = '198404092008011005';
    private const NIP_KASUBBAG_UMUM = '197202232005011001';

    protected PegawaiModel $pegawaiModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
    }

    /**
     * Halaman form pembuatan Surat Pernyataan Terlambat Hadir / Lupa Mengisi Daftar Hadir.
     */
    public function index(?string $nip = null)
    {
        if ($redirect = $this->guardSuperAdminAccess('Fitur Surat Pernyataan Kehadiran')) {
            return $redirect;
        }

        $role       = (string) session()->get('role');
        $nipSession = trim((string) session()->get('nip'));

        if ($nip === null || trim($nip) === '') {
            if ($role === 'super_admin') {
                $ownRow = $nipSession !== '' ? $this->pegawaiModel->findByNip($nipSession) : null;
                if ($ownRow) {
                    return redirect()->to('/surat-kehadiran/' . urlencode($nipSession));
                }
                $firstRow = $this->pegawaiModel
                    ->orderBy('COALESCE(no_urut_rekap, 999)', 'ASC', false)
                    ->orderBy('nama', 'ASC')
                    ->first();
                if ($firstRow && ! empty($firstRow['nip'])) {
                    return redirect()->to('/surat-kehadiran/' . urlencode((string) $firstRow['nip']));
                }
            }

            if ($nipSession !== '') {
                return redirect()->to('/surat-kehadiran/' . urlencode($nipSession));
            }

            return redirect()->to('/login');
        }

        $nip = trim($nip);
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'surat-kehadiran')) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->findByNip($nip);
        if (! $pegawai) {
            return redirect()->to('/dashboard/super-admin')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $resolved = $this->resolveTemplateAndAtasan($nip, $pegawai);

        $pegawaiNavList = [];
        if ($role === 'super_admin') {
            $pegawaiNavList = $this->pegawaiModel
                ->select('nip, nama, golongan, jabatan')
                ->orderBy('COALESCE(no_urut_rekap, 999)', 'ASC', false)
                ->orderBy('nama', 'ASC')
                ->findAll();
        }

        return view('surat_kehadiran/index', [
            'nip'            => $nip,
            'pegawai'        => $pegawai,
            'isPtp'          => $resolved['is_ptp'],
            'atasan'         => $resolved['atasan'],
            'pegawaiNavList' => $pegawaiNavList,
            'role'           => $role,
            'back_url'       => 'pegawai/profil/' . urlencode($nip),
            'page_title'     => 'Surat Terlambat & Lupa Daftar Hadir — ' . ($pegawai['nama'] ?? $nip),
            'title_icon'     => 'fas fa-file-word',
        ]);
    }

    /**
     * Proses pembuatan & pengunduhan langsung file Word (.docx).
     */
    public function download(string $nip)
    {
        if ($redirect = $this->guardSuperAdminAccess('Fitur Surat Pernyataan Kehadiran')) {
            return $redirect;
        }

        $nip = trim($nip);
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'surat-kehadiran')) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->findByNip($nip);
        if (! $pegawai) {
            return redirect()->back()->with('error', 'Data pegawai tidak ditemukan.');
        }

        $jenisSurat = trim((string) $this->request->getPost('jenis_surat'));
        $jenisSurat = ($jenisSurat === 'lupa_absen') ? 'lupa_absen' : 'terlambat';

        $tglKejadian = trim((string) $this->request->getPost('tanggal_kejadian'));
        if ($tglKejadian === '' || strtotime($tglKejadian) === false) {
            return redirect()->back()->withInput()->with('error', ' Silakan pilih tanggal kejadian terlebih dahulu.');
        }

        $pukulRaw = trim((string) $this->request->getPost('pukul'));
        if ($pukulRaw === '') {
            return redirect()->back()->withInput()->with('error', 'Silakan masukkan jam/pukul kejadian terlebih dahulu.');
        }
        $pukulWib = $this->normalizePukulWib($pukulRaw);

        $alasan = trim((string) $this->request->getPost('alasan'));
        $alasan = preg_replace('/\s+/u', ' ', $alasan) ?? $alasan;

        $nomorSurat = trim((string) $this->request->getPost('nomor_surat'));
        $nomorSurat = preg_replace('/\s+/u', ' ', $nomorSurat) ?? $nomorSurat;
        $nomorSurat = mb_substr($nomorSurat, 0, 120);

        $tglSurat = trim((string) $this->request->getPost('tanggal_surat'));
        if ($tglSurat === '' || strtotime($tglSurat) === false) {
            $tglSurat = date('Y-m-d');
        }

        $resolved = $this->resolveTemplateAndAtasan($nip, $pegawai);
        $isPtp    = $resolved['is_ptp'];
        $atasan   = $resolved['atasan'];

        $tsKejadian = (int) strtotime($tglKejadian);
        $payload    = [
            'jenis_surat'           => $jenisSurat,
            'kategori_pegawai'      => $isPtp ? 'ptp' : 'pelaksana',
            'tahun_surat'           => date('Y', $tsKejadian),
            'nomor_surat'           => $nomorSurat,
            'atasan_nama'           => $atasan['nama'],
            'atasan_nip'            => $atasan['nip'],
            'atasan_pangkat'        => $atasan['pangkat'],
            'atasan_jabatan'        => $atasan['jabatan'],
            'atasan_label_ttd'      => $atasan['label_ttd'],
            'pegawai_nama'          => (string) ($pegawai['nama'] ?? ''),
            'pegawai_nip'           => (string) ($pegawai['nip'] ?? $nip),
            'pegawai_golongan'      => (string) ($pegawai['golongan'] ?? '-'),
            'pegawai_jabatan'       => (string) ($pegawai['jabatan'] ?? '-'),
            'hari'                  => $this->formatHariIndo($tglKejadian),
            'tanggal_kejadian_indo' => $this->formatTanggalIndo($tglKejadian),
            'pukul_wib'             => $pukulWib,
            'alasan'                => $alasan,
            'tanggal_surat_indo'    => $this->formatTanggalIndo($tglSurat),
        ];

        $generator = new SuratKehadiranDocxGenerator();
        $binary    = $generator->generate($payload);

        $namaClean = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim((string) ($pegawai['nama'] ?? $nip))) ?? 'Pegawai';
        $namaClean = trim($namaClean, '_') ?: 'Pegawai';
        $namaClean = mb_substr($namaClean, 0, 50);

        $prefix = ($jenisSurat === 'lupa_absen')
            ? 'Surat_Lupa_Daftar_Hadir_'
            : 'Surat_Terlambat_Hadir_';

        $fileName = $prefix . $namaClean . '_' . date('Y-m-d', $tsKejadian) . '.docx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($binary);
    }

    /**
     * Deteksi otomatis apakah pegawai menggunakan template JF PTP (Atasan: Kepala BGTK)
     * atau template Selain PTP / Pelaksana (Atasan: Kasubbag Umum).
     *
     * @param array<string, mixed> $pegawai
     * @return array{is_ptp:bool, atasan:array{nama:string, nip:string, pangkat:string, jabatan:string, label_ttd:string}}
     */
    private function resolveTemplateAndAtasan(string $nip, array $pegawai): array
    {
        $jabatan    = trim((string) ($pegawai['jabatan'] ?? ''));
        $ptpProfile = resolveAbkPtpProfile($nip, $pegawai);
        $isPtp      = ($ptpProfile !== null)
            || (stripos($jabatan, 'Pengembang Teknologi Pembelajaran') !== false);

        // Jika yang membuat surat adalah JF PTP, Kasubbag Umum, atau Kepala BGTK sendiri, Atasan Langsung = Kepala BGTK
        // (Untuk Kepala BGTK, baik bagian "Mengetahui, Kepala" maupun "Hormat Saya" sama-sama ditandatangani oleh beliau)
        $isKasubbagSelf = ($nip === self::NIP_KASUBBAG_UMUM) || (stripos($jabatan, 'Kasubbag') !== false);
        $isKepalaSelf   = ($nip === self::NIP_KEPALA_BGTK) || (preg_match('/^Kepala(?:\s+(?:BGTK|Balai|UPT).*)?$/i', $jabatan) === 1);
        $useKepala      = $isPtp || $isKasubbagSelf || $isKepalaSelf;

        if ($useKepala) {
            $kepalaRow = $isKepalaSelf ? $pegawai : $this->pegawaiModel->findByNip(self::NIP_KEPALA_BGTK);
            $atasan    = [
                'nama'      => trim((string) ($kepalaRow['nama'] ?? '')) ?: 'Hendra Apriawan, S.T.',
                'nip'       => trim((string) ($kepalaRow['nip'] ?? '')) ?: self::NIP_KEPALA_BGTK,
                'pangkat'   => trim((string) ($kepalaRow['golongan'] ?? '')) ?: 'Penata Tk.I/ III.d',
                'jabatan'   => 'Kepala BGTK Provinsi Lampung',
                'label_ttd' => 'Kepala,',
            ];
        } else {
            $kasubbagRow = $this->pegawaiModel->findByNip(self::NIP_KASUBBAG_UMUM);
            $atasan      = [
                'nama'      => trim((string) ($kasubbagRow['nama'] ?? '')) ?: 'Dr. Agus Supriyanto, S.T., M.T.',
                'nip'       => trim((string) ($kasubbagRow['nip'] ?? '')) ?: self::NIP_KASUBBAG_UMUM,
                'pangkat'   => trim((string) ($kasubbagRow['golongan'] ?? '')) ?: 'Pembina / IV.a',
                'jabatan'   => 'Kasubbag Umum BGTK Provinsi Lampung',
                'label_ttd' => 'Kasubbag Umum,',
            ];
        }

        return [
            'is_ptp' => $isPtp,
            'atasan' => $atasan,
        ];
    }

    private function normalizePukulWib(string $raw): string
    {
        $clean = preg_replace('/\s*WIB\s*$/iu', '', trim($raw)) ?? trim($raw);
        if (preg_match('/^(\d{1,2})[:.](\d{2})/', $clean, $m)) {
            $hh = str_pad((string) min(23, max(0, (int) $m[1])), 2, '0', STR_PAD_LEFT);
            $mm = str_pad((string) min(59, max(0, (int) $m[2])), 2, '0', STR_PAD_LEFT);
            return $hh . '.' . $mm;
        }
        return str_replace(':', '.', $clean);
    }

    private function formatHariIndo(string $ymd): string
    {
        $map = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $ts = strtotime($ymd);
        return $ts !== false ? ($map[date('l', $ts)] ?? '') : '';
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
}
