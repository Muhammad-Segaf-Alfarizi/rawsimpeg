<?php

namespace App\Controllers;

use App\Libraries\CutiQuotaCalculator;
use App\Libraries\GDriveLibrary;
use App\Models\CutiSaldoModel;
use App\Models\KegiatanModel;
use App\Models\PenugasanModel;
use App\Models\PegawaiModel;
use App\Models\RiwayatStatusModel;

require_once APPPATH . 'Helpers/penugasan_helper.php';

class Penugasan extends BaseController
{
    protected KegiatanModel $kegiatanModel;
    protected PenugasanModel $penugasanModel;
    protected PegawaiModel $pegawaiModel;
    protected RiwayatStatusModel $riwayatModel;

    public function __construct()
    {
        $this->kegiatanModel  = new KegiatanModel();
        $this->penugasanModel = new PenugasanModel();
        $this->pegawaiModel   = new PegawaiModel();
        $this->riwayatModel   = new RiwayatStatusModel();
        $this->kegiatanModel->ensureSchema();
    }

    /**
     * Tentukan tahun aktif dari parameter `?tahun=YYYY` (default tahun berjalan)
     * beserta daftar tahun yang sudah berjalan untuk tombol pemilih tahun.
     *
     * @return array{tahunAktif: int, availableYears: int[]}
     */
    private function resolveTahunFilter(): array
    {
        $availableYears = $this->kegiatanModel->getAvailableYears();
        $currentYear    = (int) date('Y');
        $raw            = trim((string) $this->request->getGet('tahun'));

        if ($raw !== '' && ctype_digit($raw)) {
            $parsed = (int) $raw;
            if ($parsed >= 2000 && $parsed <= 2100) {
                if (! in_array($parsed, $availableYears, true)) {
                    $availableYears[] = $parsed;
                    sort($availableYears);
                }

                return [
                    'tahunAktif'     => $parsed,
                    'availableYears' => $availableYears,
                ];
            }
        }

        if (! in_array($currentYear, $availableYears, true)) {
            $availableYears[] = $currentYear;
            sort($availableYears);
        }

        return [
            'tahunAktif'     => $currentYear,
            'availableYears' => $availableYears,
        ];
    }

    // ─── 1. HALAMAN KODE DAN SDM (/kegiatan) ────────────────────────────────────
    public function index()
    {
        $role = (string) session()->get('role');
        ['tahunAktif' => $tahunAktif, 'availableYears' => $availableYears] = $this->resolveTahunFilter();

        $kegiatanList = $this->kegiatanModel->getAllWithPenugasan($tahunAktif);
        $pegawaiList  = $this->pegawaiModel->orderBy('COALESCE(no_urut_rekap, 9999)', 'ASC', false)->orderBy('id', 'ASC')->findAll();
        $cutiList     = $this->riwayatModel->getDaftarCuti(null, null, $tahunAktif);

        return view('penugasan/kode_sdm', [
            'page_title'      => 'Kode dan SDM Kegiatan BGTK ' . $tahunAktif,
            'title_icon'      => 'fas fa-clipboard-list',
            'active_tab'      => 'kode_sdm',
            'tahunAktif'      => $tahunAktif,
            'availableYears'  => $availableYears,
            'kegiatanList'    => $kegiatanList,
            'pegawaiList'     => $pegawaiList,
            'cutiList'        => $cutiList,
            'aliasMap'        => getAliasPegawai(),
            'zonaMap'         => getZonaMapping(),
            'kabKotaMap'      => getAllKabKota(),
            'timKerjaOptions' => getTimKerjaOptions(),
            'role'            => $role,
            'back_url'        => $this->getDashboardUrl($role),
        ]);
    }

    // ─── 2. HALAMAN JADWAL MATRIKS KALENDER (/jadwal-penugasan) ─────────────────
    public function jadwal()
    {
        $role        = (string) session()->get('role');
        ['tahunAktif' => $tahunAktif, 'availableYears' => $availableYears] = $this->resolveTahunFilter();
        $bulanParam  = $this->request->getGet('bulan');
        $nipFilter   = trim((string) $this->request->getGet('nip'));
        $kodeFilter  = trim((string) $this->request->getGet('kode'));

        $bulanFilter = ($bulanParam !== null && $bulanParam !== '' && $bulanParam !== 'all')
            ? (int) $bulanParam
            : null;

        $this->kegiatanModel->syncAutoDoneStatuses();
        $jadwalData   = $this->penugasanModel->getJadwalMatriks($bulanFilter, $nipFilter ?: null, $kodeFilter ?: null, $tahunAktif);
        $kegiatanList = $this->kegiatanModel->where('tahun', $tahunAktif)->orderBy('CAST(kode_kegiatan AS UNSIGNED)', 'ASC')->findAll();
        $pegawaiAll   = $this->pegawaiModel->orderBy('COALESCE(no_urut_rekap, 9999)', 'ASC', false)->orderBy('id', 'ASC')->findAll();
        $cutiList     = $this->riwayatModel->getDaftarCuti(null, null, $tahunAktif);
        $cutiCalc     = new CutiQuotaCalculator();
        $cutiQuotaMap = $cutiCalc->hitungSemuaPegawai($tahunAktif, $pegawaiAll);
        $nwCur        = $cutiCalc->getNonWorkingDateMap($tahunAktif);
        $nwNext       = $cutiCalc->getNonWorkingDateMap($tahunAktif + 1);
        $nonWorking   = array_values(array_unique(array_merge(array_keys($nwCur), array_keys($nwNext))));

        return view('penugasan/jadwal', [
            'page_title'       => 'Matriks Jadwal Penugasan SDM ' . $tahunAktif,
            'title_icon'       => 'fas fa-calendar-check',
            'active_tab'       => 'jadwal',
            'tahunAktif'       => $tahunAktif,
            'availableYears'   => $availableYears,
            'jadwalData'       => $jadwalData,
            'kegiatanList'     => $kegiatanList,
            'pegawaiAll'       => $pegawaiAll,
            'cutiList'         => $cutiList,
            'cutiQuotaMap'     => $cutiQuotaMap,
            'nonWorkingDates'  => $nonWorking,
            'jenisCutiOptions' => RiwayatStatusModel::JENIS_CUTI_OPTIONS,
            'kabKotaMap'       => getAllKabKota(),
            'aliasMap'         => getAliasPegawai(),
            'bulanFilter'      => $bulanFilter,
            'nipFilter'        => $nipFilter,
            'kodeFilter'       => $kodeFilter,
            'role'             => $role,
            'back_url'         => $this->getDashboardUrl($role),
        ]);
    }

    // ─── 3. HALAMAN REKAP PENUGASAN 4-LEVEL HEADER (/rekap-penugasan) ───────────
    public function rekap()
    {
        $role = (string) session()->get('role');
        ['tahunAktif' => $tahunAktif, 'availableYears' => $availableYears] = $this->resolveTahunFilter();

        $this->kegiatanModel->syncAutoDoneStatuses();
        $matriks      = $this->penugasanModel->getMatriksRekap($tahunAktif);
        $kegiatanList = $this->kegiatanModel->where('tahun', $tahunAktif)->orderBy('CAST(kode_kegiatan AS UNSIGNED)', 'ASC')->findAll();
        $cutiList     = $this->riwayatModel->getDaftarCuti(null, null, $tahunAktif);
        $cutiQuotaMap = (new CutiQuotaCalculator())->hitungSemuaPegawai($tahunAktif);

        return view('penugasan/rekap', [
            'page_title'     => 'Rekapitulasi Penugasan SDM BGTK ' . $tahunAktif,
            'title_icon'     => 'fas fa-chart-bar',
            'active_tab'     => 'rekap',
            'tahunAktif'     => $tahunAktif,
            'availableYears' => $availableYears,
            'matriks'        => $matriks,
            'kegiatanList'   => $kegiatanList,
            'cutiList'       => $cutiList,
            'cutiQuotaMap'   => $cutiQuotaMap,
            'kabKotaMap'     => getAllKabKota(),
            'role'           => $role,
            'back_url'       => $this->getDashboardUrl($role),
        ]);
    }

    // ─── 4. HALAMAN REKAP & PERHITUNGAN SISA CUTI ASN (/rekap-cuti) ─────────────
    public function rekapCuti()
    {
        $role = (string) session()->get('role');
        ['tahunAktif' => $tahunAktif, 'availableYears' => $availableYears] = $this->resolveTahunFilter();

        $this->kegiatanModel->syncAutoDoneStatuses();
        $pegawaiAll   = $this->pegawaiModel->orderBy('COALESCE(no_urut_rekap, 9999)', 'ASC', false)->orderBy('id', 'ASC')->findAll();
        $saldoModel   = new CutiSaldoModel();
        $kalenderList = $saldoModel->getKalenderTahun($tahunAktif);
        $calculator   = new CutiQuotaCalculator();
        $cutiQuotaMap = $calculator->hitungSemuaPegawai($tahunAktif, $pegawaiAll);

        $totalPegawai          = count($cutiQuotaMap);
        $pegawaiDapatPengganti = 0;
        $totalTambahanCb       = 0;
        $totalTerpakaiTahunan  = 0;
        $totalSisaTahunan      = 0;
        $totalHakTahunan       = 0;

        foreach ($cutiQuotaMap as $q) {
            if ((int) ($q['tambahan_cuti_bersama'] ?? 0) > 0) {
                $pegawaiDapatPengganti++;
                $totalTambahanCb += (int) $q['tambahan_cuti_bersama'];
            }
            $totalHakTahunan      += (int) ($q['total_hak_cuti_tahunan'] ?? 0);
            $totalTerpakaiTahunan += (int) ($q['terpakai_cuti_tahunan'] ?? 0);
            $totalSisaTahunan     += (int) ($q['sisa_cuti_tahunan'] ?? 0);
        }

        return view('penugasan/rekap_cuti', [
            'page_title'     => 'Rekapitulasi & Sisa Cuti ASN BGTK ' . $tahunAktif,
            'title_icon'     => 'fas fa-umbrella-beach',
            'active_tab'     => 'rekap_cuti',
            'tahunAktif'     => $tahunAktif,
            'availableYears' => $availableYears,
            'pegawaiAll'     => $pegawaiAll,
            'cutiQuotaMap'   => $cutiQuotaMap,
            'kalenderList'   => $kalenderList,
            'summaryStats'   => [
                'total_pegawai'           => $totalPegawai,
                'pegawai_dapat_pengganti' => $pegawaiDapatPengganti,
                'total_tambahan_cb'       => $totalTambahanCb,
                'total_hak_tahunan'       => $totalHakTahunan,
                'total_terpakai_tahunan'  => $totalTerpakaiTahunan,
                'total_sisa_tahunan'      => $totalSisaTahunan,
                'rata_sisa_tahunan'       => $totalPegawai > 0 ? round($totalSisaTahunan / $totalPegawai, 1) : 0,
            ],
            'role'           => $role,
            'back_url'       => $this->getDashboardUrl($role),
        ]);
    }

    public function simpanSaldoCuti()
    {
        $nip   = trim((string) $this->request->getPost('nip'));
        $tahun = (int) $this->request->getPost('tahun');

        if ($nip === '' || $tahun < 2000 || $tahun > 2100) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'NIP pegawai dan tahun saldo wajib diisi dengan benar.',
            ]);
        }

        $peg = $this->pegawaiModel->where('nip', $nip)->first();
        if (! $peg) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data pegawai tidak ditemukan.',
            ]);
        }

        $sisaN1Raw = $this->request->getPost('sisa_n1');
        $sisaN2Raw = $this->request->getPost('sisa_n2');

        $saldoModel = new CutiSaldoModel();
        $ok = $saldoModel->upsertSaldo([
            'nip'              => $peg['nip'],
            'tahun'            => $tahun,
            'sisa_n1'          => ($sisaN1Raw === null || trim((string) $sisaN1Raw) === '') ? null : (int) $sisaN1Raw,
            'sisa_n2'          => ($sisaN2Raw === null || trim((string) $sisaN2Raw) === '') ? null : (int) $sisaN2Raw,
            'ditangguhkan_n1'  => ! empty($this->request->getPost('ditangguhkan_n1')) ? 1 : 0,
            'penyesuaian_hari' => (int) ($this->request->getPost('penyesuaian_hari') ?? 0),
            'catatan'          => trim((string) ($this->request->getPost('catatan') ?? '')),
            'updated_by'       => (string) (session()->get('nip') ?? ''),
        ]);

        if (! $ok) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan penyesuaian saldo cuti pegawai.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => "Saldo carry-over & penyesuaian cuti {$peg['nama']} ({$tahun}) berhasil disimpan.",
        ]);
    }

    public function simpanHariLibur()
    {
        $tanggal    = trim((string) $this->request->getPost('tanggal'));
        $jenis      = trim((string) $this->request->getPost('jenis'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        if ($tanggal === '' || strtotime($tanggal) === false) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tanggal libur atau cuti bersama wajib diisi dengan format valid.',
            ]);
        }

        $saldoModel = new CutiSaldoModel();
        $ok = $saldoModel->simpanTanggalLibur($tanggal, $jenis, $keterangan);

        if (! $ok) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menyimpan tanggal ke kalender libur/cuti bersama.',
            ]);
        }

        $labelJenis = ($jenis === 'cuti_bersama') ? 'Cuti Bersama ASN' : 'Hari Libur Nasional';
        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => "{$labelJenis} ({$tanggal}) berhasil disimpan.",
        ]);
    }

    public function hapusHariLibur(int $id)
    {
        $saldoModel = new CutiSaldoModel();
        if (! $saldoModel->hapusTanggalLibur($id)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gagal menghapus tanggal dari kalender.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => 'Tanggal berhasil dihapus dari kalender.',
        ]);
    }

    public function tarikLiburApi()
    {
        $tahun = (int) ($this->request->getPost('tahun') ?: date('Y'));
        if ($tahun < 2020 || $tahun > 2100) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tahun penarikan kalender libur tidak valid.',
            ]);
        }

        $saldoModel = new CutiSaldoModel();
        $res        = $saldoModel->sinkronLiburNasionalDariApi($tahun, false);

        if (empty($res['ok'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $res['message'] ?? 'Gagal menarik data libur nasional dari API.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'ok',
            'message' => $res['message'],
            'detail'  => $res,
        ]);
    }

    // ─── CRUD MASTER KEGIATAN ───────────────────────────────────────────────────
    public function simpan()
    {
        $tahunPost   = (int) $this->request->getPost('tahun');
        $kode        = trim((string) $this->request->getPost('kode_kegiatan'));
        $nama        = trim((string) $this->request->getPost('nama_kegiatan'));
        $timKerja    = trim((string) $this->request->getPost('tim_kerja')) ?: 'Tim Kerja 1 : Peningkatan Kompetensi';
        $warnaHex    = trim((string) $this->request->getPost('warna_hex')) ?: '#E5B8B7';
        $kuota       = trim((string) $this->request->getPost('kuota_keterangan'));
        $tglMulai    = $this->request->getPost('tanggal_mulai') ?: null;
        $tglSelesai  = $this->request->getPost('tanggal_selesai') ?: null;
        $rentangTeks = trim((string) $this->request->getPost('rentang_tanggal_teks'));
        $tempat      = trim((string) $this->request->getPost('tempat_lokus'));
        $status      = trim((string) $this->request->getPost('status_kegiatan')) ?: 'TERJADWAL';
        $catatanKet  = trim((string) $this->request->getPost('catatan_ket')) ?: $status;

        $tahun = ($tahunPost >= 2000 && $tahunPost <= 2100)
            ? $tahunPost
            : (($tglMulai && strtotime($tglMulai)) ? (int) date('Y', strtotime($tglMulai)) : (int) date('Y'));

        $endDate = $tglSelesai ?: $tglMulai;
        if ($endDate && $endDate !== '0000-00-00' && $endDate < date('Y-m-d')) {
            $status = 'DONE';
            if (in_array(strtoupper($catatanKet), ['', 'TERJADWAL', 'DARING'], true)) {
                $catatanKet = 'DONE';
            }
        }

        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode Kegiatan dan Nama Kegiatan wajib diisi.');
        }

        $existing = $this->kegiatanModel
            ->where('tahun', $tahun)
            ->where('kode_kegiatan', $kode)
            ->first();
        if ($existing) {
            return redirect()->back()->with('error', "Kode Kegiatan {$kode} untuk tahun {$tahun} sudah terdaftar.");
        }

        $sptRes = $this->processSptUpload($kode, $nama);
        if (! $sptRes['ok']) {
            return redirect()->back()->with('error', $sptRes['error']);
        }

        $this->kegiatanModel->insert([
            'tahun'                => $tahun,
            'kode_kegiatan'        => $kode,
            'nama_kegiatan'        => $nama,
            'tim_kerja'            => $timKerja,
            'warna_hex'            => $warnaHex,
            'kuota_keterangan'     => $kuota,
            'tanggal_mulai'        => $tglMulai,
            'tanggal_selesai'      => $tglSelesai,
            'rentang_tanggal_teks' => $rentangTeks ?: ($tglMulai && $tglSelesai ? "{$tglMulai} s.d. {$tglSelesai}" : '-'),
            'tempat_lokus'         => $tempat,
            'status_kegiatan'      => $status,
            'catatan_ket'          => $catatanKet,
            'file_spt'             => $sptRes['url'],
        ]);

        $msg = "Kegiatan Kode {$kode} ({$nama}) tahun {$tahun} berhasil ditambahkan.";
        if ($sptRes['uploaded']) {
            $msg .= ' File SPT berhasil diunggah ke folder SPT Kegiatan di Google Drive.';
        }

        return redirect()->to(base_url('kegiatan?tahun=' . $tahun))->with('success', $msg);
    }

    public function update()
    {
        $idKegiatan   = (int) $this->request->getPost('id_kegiatan');
        $tahunPost    = (int) $this->request->getPost('tahun');
        $kode         = trim((string) $this->request->getPost('kode_kegiatan'));
        $nama         = trim((string) $this->request->getPost('nama_kegiatan'));
        $timKerja     = trim((string) $this->request->getPost('tim_kerja')) ?: 'Tim Kerja 1 : Peningkatan Kompetensi';
        $warnaHex     = trim((string) $this->request->getPost('warna_hex')) ?: '#E5B8B7';
        $kuota        = trim((string) $this->request->getPost('kuota_keterangan'));
        $tglMulai     = $this->request->getPost('tanggal_mulai') ?: null;
        $tglSelesai   = $this->request->getPost('tanggal_selesai') ?: null;
        $rentangTeks  = trim((string) $this->request->getPost('rentang_tanggal_teks'));
        $tempat       = trim((string) $this->request->getPost('tempat_lokus'));
        $status       = trim((string) $this->request->getPost('status_kegiatan')) ?: 'TERJADWAL';
        $catatanKet   = trim((string) $this->request->getPost('catatan_ket')) ?: $status;
        $syncSdmDates = $this->request->getPost('sync_sdm_dates') !== '0';
        $hapusFileSpt = $this->request->getPost('hapus_file_spt') === '1';

        $endDate = $tglSelesai ?: $tglMulai;
        if ($endDate && $endDate !== '0000-00-00' && $endDate < date('Y-m-d')) {
            $status = 'DONE';
            if (in_array(strtoupper($catatanKet), ['', 'TERJADWAL', 'DARING'], true)) {
                $catatanKet = 'DONE';
            }
        }

        if (!$idKegiatan || $kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Data kegiatan tidak lengkap.');
        }

        $oldKeg = $this->kegiatanModel->find($idKegiatan);
        if (!$oldKeg) {
            return redirect()->back()->with('error', 'Data kegiatan tidak ditemukan.');
        }

        $tahun = ($tahunPost >= 2000 && $tahunPost <= 2100)
            ? $tahunPost
            : (int) ($oldKeg['tahun'] ?? date('Y'));

        $dupKode = $this->kegiatanModel
            ->where('tahun', $tahun)
            ->where('kode_kegiatan', $kode)
            ->where('id_kegiatan !=', $idKegiatan)
            ->first();
        if ($dupKode) {
            return redirect()->back()->with('error', "Kode Kegiatan {$kode} untuk tahun {$tahun} sudah digunakan oleh kegiatan lain.");
        }

        $oldFileSpt = !empty($oldKeg['file_spt']) ? (string) $oldKeg['file_spt'] : null;
        $sptRes     = $this->processSptUpload($kode, $nama, $oldFileSpt, $hapusFileSpt);
        if (! $sptRes['ok']) {
            return redirect()->back()->with('error', $sptRes['error']);
        }

        // Jika SPT lama tetap dipakai tetapi Kode atau Nama Kegiatan berubah, selaraskan nama file di Google Drive
        if (
            ! $sptRes['uploaded']
            && ! $sptRes['removed']
            && ! empty($sptRes['url'])
            && (((string) ($oldKeg['kode_kegiatan'] ?? '')) !== $kode || ((string) ($oldKeg['nama_kegiatan'] ?? '')) !== $nama)
        ) {
            try {
                $this->createGDrive()->renameSptFile($sptRes['url'], $kode, $nama);
            } catch (\Throwable $e) {
                log_message('error', 'Sinkronisasi nama SPT GDrive gagal: ' . $e->getMessage());
            }
        }

        // Jika tanggal_mulai / tanggal_selesai diubah dan teks rentang masih sama dengan yang lama, perbarui otomatis
        if ($tglMulai && $tglSelesai) {
            $datesChanged = ($oldKeg['tanggal_mulai'] ?? null) !== $tglMulai
                || ($oldKeg['tanggal_selesai'] ?? null) !== $tglSelesai;

            if ($rentangTeks === '' || ($datesChanged && $rentangTeks === trim((string) ($oldKeg['rentang_tanggal_teks'] ?? '')))) {
                $rentangTeks = formatRentangTanggalIndo($tglMulai, $tglSelesai);
            }
        }

        $this->kegiatanModel->update($idKegiatan, [
            'tahun'                => $tahun,
            'kode_kegiatan'        => $kode,
            'nama_kegiatan'        => $nama,
            'tim_kerja'            => $timKerja,
            'warna_hex'            => $warnaHex,
            'kuota_keterangan'     => $kuota,
            'tanggal_mulai'        => $tglMulai,
            'tanggal_selesai'      => $tglSelesai,
            'rentang_tanggal_teks' => $rentangTeks ?: ($tglMulai && $tglSelesai ? formatRentangTanggalIndo($tglMulai, $tglSelesai) : '-'),
            'tempat_lokus'         => $tempat,
            'status_kegiatan'      => $status,
            'catatan_ket'          => $catatanKet,
            'file_spt'             => $sptRes['url'],
        ]);

        // Sinkronkan tanggal mulai, tanggal selesai, dan jumlah hari ke seluruh penugasan SDM pada kegiatan ini
        $syncedCount = 0;
        if ($tglMulai && $tglSelesai && $syncSdmDates) {
            $jumlahHari = hitungHariPenuh($tglMulai, $tglSelesai);
            $this->penugasanModel
                ->where('id_kegiatan', $idKegiatan)
                ->set([
                    'tanggal_mulai_tugas'   => $tglMulai,
                    'tanggal_selesai_tugas' => $tglSelesai,
                    'jumlah_hari'           => $jumlahHari,
                ])
                ->update();
            $syncedCount = $this->penugasanModel->where('id_kegiatan', $idKegiatan)->countAllResults();
        }

        $msg = "Kegiatan Kode {$kode} berhasil diperbarui.";
        if ($sptRes['uploaded']) {
            $msg .= ' File SPT berhasil diunggah ke Google Drive.';
        } elseif ($sptRes['removed']) {
            $msg .= ' Lampiran SPT telah dihapus.';
        }
        if ($syncedCount > 0 && $tglMulai && $tglSelesai) {
            $jmlHr = hitungHariPenuh($tglMulai, $tglSelesai);
            $msg .= " Tanggal tugas & jumlah hari ({$jmlHr} hari) untuk {$syncedCount} pegawai telah disinkronkan.";
        }

        return redirect()->to(base_url('kegiatan?tahun=' . $tahun))->with('success', $msg);
    }

    public function hapus(int $idKegiatan)
    {
        $keg = $this->kegiatanModel->find($idKegiatan);
        if (!$keg) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan.');
        }

        $tahunKeg = (int) ($keg['tahun'] ?? date('Y'));

        if (!empty($keg['file_spt'])) {
            try {
                $this->createGDrive()->delete((string) $keg['file_spt']);
            } catch (\Throwable $e) {
                log_message('error', 'Gagal menghapus SPT GDrive saat hapus kegiatan: ' . $e->getMessage());
            }
        }

        $this->penugasanModel->where('id_kegiatan', $idKegiatan)->delete();
        $this->kegiatanModel->delete($idKegiatan);

        return redirect()->to(base_url('kegiatan?tahun=' . $tahunKeg))->with('success', "Kegiatan Kode {$keg['kode_kegiatan']} beserta seluruh penugasannya berhasil dihapus.");
    }

    /**
     * Proses upload/penggantian/penghapusan file SPT kegiatan (opsional) ke folder SPT Kegiatan di Google Drive.
     *
     * @return array{ok: bool, url: ?string, uploaded: bool, removed: bool, error: ?string}
     */
    private function processSptUpload(string $kode, string $nama, ?string $existingUrl = null, bool $removeExisting = false): array
    {
        $file = $this->request->getFile('file_spt');

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
                return [
                    'ok'       => false,
                    'url'      => $existingUrl,
                    'uploaded' => false,
                    'removed'  => false,
                    'error'    => 'Ukuran file SPT melebihi batas unggahan server.',
                ];
            }

            $allowedExts = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            if (! GDriveLibrary::validateFile($file, 15, $allowedExts)) {
                return [
                    'ok'       => false,
                    'url'      => $existingUrl,
                    'uploaded' => false,
                    'removed'  => false,
                    'error'    => 'File SPT tidak valid. Gunakan format PDF, DOC/DOCX, JPG, atau PNG (maksimal 15 MB).',
                ];
            }

            try {
                $gdrive   = $this->createGDrive();
                $folderId = $gdrive->getOrCreateSptFolder('SPT Kegiatan');
                $ext      = GDriveLibrary::safeExtension($file);
                $fileName = GDriveLibrary::buildSptFileName($kode, $nama, $ext);
                $newUrl   = $gdrive->upload($file->getTempName(), $fileName, (string) $file->getMimeType(), $folderId);

                if (! $newUrl) {
                    return [
                        'ok'       => false,
                        'url'      => $existingUrl,
                        'uploaded' => false,
                        'removed'  => false,
                        'error'    => 'Gagal mengunggah file SPT ke Google Drive. Silakan periksa koneksi atau coba lagi.',
                    ];
                }

                if (! empty($existingUrl)) {
                    $gdrive->delete($existingUrl);
                }

                return [
                    'ok'       => true,
                    'url'      => $newUrl,
                    'uploaded' => true,
                    'removed'  => false,
                    'error'    => null,
                ];
            } catch (\Throwable $e) {
                log_message('error', 'Upload SPT GDrive gagal: ' . $e->getMessage());
                return [
                    'ok'       => false,
                    'url'      => $existingUrl,
                    'uploaded' => false,
                    'removed'  => false,
                    'error'    => 'Gagal menyiapkan folder atau mengunggah SPT ke Google Drive: ' . $e->getMessage(),
                ];
            }
        }

        if ($removeExisting && ! empty($existingUrl)) {
            try {
                $this->createGDrive()->delete($existingUrl);
            } catch (\Throwable $e) {
                log_message('error', 'Gagal menghapus SPT lama di GDrive: ' . $e->getMessage());
            }

            return [
                'ok'       => true,
                'url'      => null,
                'uploaded' => false,
                'removed'  => true,
                'error'    => null,
            ];
        }

        return [
            'ok'       => true,
            'url'      => $existingUrl,
            'uploaded' => false,
            'removed'  => false,
            'error'    => null,
        ];
    }

    // ─── CRUD PENUGASAN SDM ─────────────────────────────────────────────────────
    public function rincianKegiatan(int $idKegiatan)
    {
        $keg = $this->kegiatanModel->find($idKegiatan);
        if (!$keg) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kegiatan tidak ditemukan']);
        }

        $db = \Config\Database::connect();
        $list = $db->table('penugasan_sdm ps')
            ->select('ps.*, p.no_urut_rekap')
            ->join('pegawai p', 'p.nip = ps.nip', 'left')
            ->where('ps.id_kegiatan', $idKegiatan)
            ->orderBy('ps.tahap', 'ASC')
            ->orderBy('ps.kategori_peran', 'ASC')
            ->orderBy('ps.kab_kota_lokus', 'ASC')
            ->orderBy('p.no_urut_rekap', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status'    => 'ok',
            'kegiatan'  => $keg,
            'penugasan' => $list,
            'cuti_list' => $this->riwayatModel->getDaftarCuti(),
        ]);
    }

    public function simpanPenugasan()
    {
        $idKegiatan   = (int) $this->request->getPost('id_kegiatan');
        $nip          = trim((string) $this->request->getPost('nip'));
        $katPeran     = trim((string) $this->request->getPost('kategori_peran')) ?: 'Dinas Luar';
        $peranDetail  = trim((string) $this->request->getPost('peran_detail')) ?: $katPeran;
        $kabKota      = trim((string) $this->request->getPost('kab_kota_lokus'));
        $detailLokus  = trim((string) $this->request->getPost('detail_lokus'));
        $tahap        = trim((string) $this->request->getPost('tahap')) ?: null;
        $tglMulai     = $this->request->getPost('tanggal_mulai_tugas') ?: null;
        $tglSelesai   = $this->request->getPost('tanggal_selesai_tugas') ?: null;
        $redirectBack = $this->request->getPost('redirect_to') ?: 'kegiatan';

        if (!$idKegiatan || $nip === '') {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Kegiatan dan Pegawai wajib dipilih.']);
            }
            return redirect()->back()->with('error', 'Kegiatan dan Pegawai wajib dipilih.');
        }

        $keg = $this->kegiatanModel->find($idKegiatan);
        $peg = $this->pegawaiModel->where('nip', $nip)->first();
        if (!$keg || !$peg) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data kegiatan atau pegawai tidak valid.']);
            }
            return redirect()->back()->with('error', 'Data kegiatan atau pegawai tidak valid.');
        }

        if (!$tglMulai) $tglMulai = $keg['tanggal_mulai'];
        if (!$tglSelesai) $tglSelesai = $keg['tanggal_selesai'] ?: $tglMulai;

        // Validasi Cuti: Pegawai yang sedang cuti tidak dapat ditugaskan pada kegiatan Kode & SDM
        $cutiBentrok = $this->riwayatModel->cekBentrokCuti($peg['nip'], $tglMulai, $tglSelesai);
        if ($cutiBentrok) {
            $jenis = $cutiBentrok['jenis_cuti'] ?: 'Cuti';
            $ket   = ! empty($cutiBentrok['keterangan']) ? " ({$cutiBentrok['keterangan']})" : '';
            $msg   = "Pegawai {$peg['nama']} sedang {$jenis}{$ket} pada tanggal {$cutiBentrok['tanggal_mulai']} s.d. {$cutiBentrok['tanggal_selesai']} sehingga tidak dapat ditugaskan pada kegiatan ini.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
            }
            return redirect()->back()->with('error', $msg);
        }

        $jumlahHari = hitungHariPenuh($tglMulai, $tglSelesai);

        $zona = ($katPeran === 'Dinas Luar')
            ? detectZona($kabKota ?: $detailLokus)
            : 'NON_ZONA';

        if ($detailLokus === '') {
            $detailLokus = $keg['tempat_lokus'] ?: ($kabKota ?: '-');
        }
        if ($kabKota === '' && $katPeran !== 'Dinas Luar') {
            $kabKota = 'Kota Bandar Lampung';
        }

        $insertId = $this->penugasanModel->insert([
            'id_kegiatan'           => $idKegiatan,
            'nip'                   => $peg['nip'],
            'nama_pegawai'          => $peg['nama'],
            'peran_detail'          => $peranDetail,
            'kategori_peran'        => $katPeran,
            'kab_kota_lokus'        => $kabKota,
            'detail_lokus'          => $detailLokus,
            'zona'                  => $zona,
            'tahap'                 => $tahap,
            'tanggal_mulai_tugas'   => $tglMulai,
            'tanggal_selesai_tugas' => $tglSelesai,
            'jumlah_hari'           => $jumlahHari,
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'       => 'ok',
                'id_penugasan' => $insertId,
                'message'      => "Penugasan {$peg['nama']} pada Kode {$keg['kode_kegiatan']} ({$jumlahHari} hari) berhasil ditambahkan.",
            ]);
        }

        return redirect()->to(base_url($redirectBack))->with('success', "Penugasan {$peg['nama']} pada Kode {$keg['kode_kegiatan']} berhasil ditambahkan.");
    }

    public function updatePenugasan()
    {
        $idPenugasan = (int) $this->request->getPost('id_penugasan');
        $existing    = $this->penugasanModel->find($idPenugasan);
        if (!$existing) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data penugasan tidak ditemukan.']);
            }
            return redirect()->back()->with('error', 'Data penugasan tidak ditemukan.');
        }

        $idKegiatan  = (int) ($this->request->getPost('id_kegiatan') ?: $existing['id_kegiatan']);
        $katPeran    = trim((string) $this->request->getPost('kategori_peran')) ?: $existing['kategori_peran'];
        $peranDetail = trim((string) $this->request->getPost('peran_detail')) ?: $katPeran;
        $kabKota     = trim((string) $this->request->getPost('kab_kota_lokus'));
        $detailLokus = trim((string) $this->request->getPost('detail_lokus'));
        $tahap       = trim((string) $this->request->getPost('tahap')) ?: null;
        $tglMulai    = $this->request->getPost('tanggal_mulai_tugas') ?: $existing['tanggal_mulai_tugas'];
        $tglSelesai  = $this->request->getPost('tanggal_selesai_tugas') ?: $existing['tanggal_selesai_tugas'];

        // Validasi Cuti: Pegawai yang sedang cuti tidak dapat ditugaskan pada tanggal tersebut
        $cutiBentrok = $this->riwayatModel->cekBentrokCuti($existing['nip'], $tglMulai, $tglSelesai);
        if ($cutiBentrok) {
            $jenis = $cutiBentrok['jenis_cuti'] ?: 'Cuti';
            $ket   = ! empty($cutiBentrok['keterangan']) ? " ({$cutiBentrok['keterangan']})" : '';
            $msg   = "Pegawai {$existing['nama_pegawai']} sedang {$jenis}{$ket} pada tanggal {$cutiBentrok['tanggal_mulai']} s.d. {$cutiBentrok['tanggal_selesai']} sehingga tidak dapat ditugaskan pada tanggal tersebut.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
            }
            return redirect()->back()->with('error', $msg);
        }

        $jumlahHari  = hitungHariPenuh($tglMulai, $tglSelesai);

        $zona = ($katPeran === 'Dinas Luar')
            ? detectZona($kabKota ?: $detailLokus)
            : 'NON_ZONA';

        $this->penugasanModel->update($idPenugasan, [
            'id_kegiatan'           => $idKegiatan,
            'peran_detail'          => $peranDetail,
            'kategori_peran'        => $katPeran,
            'kab_kota_lokus'        => $kabKota,
            'detail_lokus'          => $detailLokus,
            'zona'                  => $zona,
            'tahap'                 => $tahap,
            'tanggal_mulai_tugas'   => $tglMulai,
            'tanggal_selesai_tugas' => $tglSelesai,
            'jumlah_hari'           => $jumlahHari,
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'ok',
                'message' => 'Data penugasan berhasil diperbarui.',
            ]);
        }

        $redirectBack = $this->request->getPost('redirect_to') ?: 'kegiatan';
        return redirect()->to(base_url($redirectBack))->with('success', 'Data penugasan berhasil diperbarui.');
    }

    public function hapusPenugasan(int $idPenugasan)
    {
        $row = $this->penugasanModel->find($idPenugasan);
        if (!$row) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data penugasan tidak ditemukan.']);
            }
            return redirect()->back()->with('error', 'Data penugasan tidak ditemukan.');
        }

        $this->penugasanModel->delete($idPenugasan);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'ok',
                'message' => "Penugasan {$row['nama_pegawai']} berhasil dihapus.",
            ]);
        }

        return redirect()->back()->with('success', "Penugasan {$row['nama_pegawai']} berhasil dihapus.");
    }

    // ─── BULK ASSIGNMENT (PLOT SELURUH PEGAWAI) ─────────────────────────────────
    public function plotBulk()
    {
        $idKegiatan  = (int) $this->request->getPost('id_kegiatan');
        $mode        = trim((string) $this->request->getPost('mode')) ?: 'peserta_selain_panitia';
        $kabKota     = trim((string) $this->request->getPost('kab_kota_lokus')) ?: 'Kota Bandar Lampung';
        $detailLokus = trim((string) $this->request->getPost('detail_lokus'));
        $tglMulai    = $this->request->getPost('tanggal_mulai_tugas');
        $tglSelesai  = $this->request->getPost('tanggal_selesai_tugas');

        $keg = $this->kegiatanModel->find($idKegiatan);
        if (!$keg) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kegiatan tidak ditemukan.']);
        }

        if (!$tglMulai) $tglMulai = $keg['tanggal_mulai'] ?: date('Y-m-d');
        if (!$tglSelesai) $tglSelesai = $keg['tanggal_selesai'] ?: $tglMulai;
        $jumlahHari = hitungHariPenuh($tglMulai, $tglSelesai);
        if ($detailLokus === '') {
            $detailLokus = $keg['tempat_lokus'] ?: $kabKota;
        }

        // Ambil NIP yang sudah terdaftar di kegiatan ini (atau di kegiatan kembar tanggal sama seperti Kode 2 & 3)
        $existingRows = $this->penugasanModel->where('id_kegiatan', $idKegiatan)->findAll();
        $existingNips = array_column($existingRows, 'nip');

        // Khusus Kode 3 (Peserta Rakor) pada tahun yang sama, kecualikan juga yang sudah jadi Panitia di Kode 2
        if ($keg['kode_kegiatan'] === '3') {
            $keg2 = $this->kegiatanModel
                ->where('tahun', (int) ($keg['tahun'] ?? date('Y')))
                ->where('kode_kegiatan', '2')
                ->first();
            if ($keg2) {
                $panKeg2 = $this->penugasanModel->where('id_kegiatan', $keg2['id_kegiatan'])->findAll();
                $existingNips = array_unique(array_merge($existingNips, array_column($panKeg2, 'nip')));
            }
        }

        // Ambil peta pegawai yang sedang cuti pada rentang tanggal kegiatan ini
        $cutiMap     = $this->riwayatModel->getMapCutiBentrok($tglMulai, $tglSelesai);
        $skippedCuti = 0;

        $allPegawai = $this->pegawaiModel->orderBy('no_urut_rekap', 'ASC')->findAll();
        $inserted = 0;

        foreach ($allPegawai as $peg) {
            if (in_array($peg['nip'], $existingNips, true)) {
                continue;
            }
            if (isset($cutiMap[$peg['nip']])) {
                $skippedCuti++;
                continue;
            }

            if ($mode === 'seluruh_dinas_luar') {
                $katPeran = 'Dinas Luar';
                $peranDet = 'Petugas Monev / Dinas Luar';
                $zona     = ($keg['kode_kegiatan'] === '38') ? 'K38_ALL' : detectZona($kabKota);
            } elseif ($mode === 'seluruh_peserta_upt') {
                $katPeran = 'Peserta UPT';
                $peranDet = 'Peserta UPT';
                $zona     = 'NON_ZONA';
            } else {
                $katPeran = 'Peserta Hotel';
                $peranDet = 'Peserta';
                $zona     = 'NON_ZONA';
            }

            $this->penugasanModel->insert([
                'id_kegiatan'           => $idKegiatan,
                'nip'                   => $peg['nip'],
                'nama_pegawai'          => $peg['nama'],
                'peran_detail'          => $peranDet,
                'kategori_peran'        => $katPeran,
                'kab_kota_lokus'        => $kabKota,
                'detail_lokus'          => $detailLokus,
                'zona'                  => $zona,
                'tahap'                 => null,
                'tanggal_mulai_tugas'   => $tglMulai,
                'tanggal_selesai_tugas' => $tglSelesai,
                'jumlah_hari'           => $jumlahHari,
            ]);
            $inserted++;
        }

        $msg = "Berhasil mem-plot {$inserted} pegawai ke Kode {$keg['kode_kegiatan']} ({$keg['nama_kegiatan']}).";
        if ($skippedCuti > 0) {
            $msg .= " ({$skippedCuti} pegawai dilewati karena sedang cuti / tugas kedinasan lain).";
        }

        return $this->response->setJSON([
            'status'       => 'ok',
            'inserted'     => $inserted,
            'skipped_cuti' => $skippedCuti,
            'message'      => $msg,
        ]);
    }

    // ─── CRUD CUTI & TUGAS KEDINASAN LAIN (DARI HALAMAN JADWAL PENUGASAN) ──────
    private function getRequestTahunFilter(): ?int
    {
        $raw = trim((string) ($this->request->getGetPost('tahun') ?? ''));
        if ($raw !== '' && ctype_digit($raw)) {
            $y = (int) $raw;
            if ($y >= 2000 && $y <= 2100) {
                return $y;
            }
        }

        return null;
    }

    public function listCuti()
    {
        return $this->response->setJSON([
            'status'    => 'ok',
            'cuti_list' => $this->riwayatModel->getDaftarCuti(null, null, $this->getRequestTahunFilter()),
        ]);
    }

    public function simpanCuti()
    {
        $idCuti     = (int) $this->request->getPost('id_cuti');
        $nip        = trim((string) $this->request->getPost('nip'));
        $jenisCuti  = trim((string) $this->request->getPost('jenis_cuti'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));
        $tglMulai   = trim((string) $this->request->getPost('tanggal_mulai'));
        $tglSelesai = trim((string) $this->request->getPost('tanggal_selesai'));

        if ($nip === '' || $jenisCuti === '' || $tglMulai === '' || $tglSelesai === '') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pegawai, Jenis Cuti, Tanggal Mulai, dan Tanggal Akhir Cuti wajib diisi.',
            ]);
        }

        if (! in_array($jenisCuti, RiwayatStatusModel::JENIS_CUTI_OPTIONS, true)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pilihan jenis cuti tidak valid.',
            ]);
        }

        if (strtotime($tglSelesai) < strtotime($tglMulai)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tanggal akhir cuti tidak boleh lebih awal dari tanggal mulai cuti.',
            ]);
        }

        $peg = $this->pegawaiModel->where('nip', $nip)->first();
        if (! $peg) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Data pegawai tidak ditemukan.',
            ]);
        }

        $validasi = (new CutiQuotaCalculator())->validasiPengajuanCuti(
            $peg,
            $jenisCuti,
            $tglMulai,
            $tglSelesai,
            $idCuti > 0 ? $idCuti : null
        );
        if (! $validasi['ok']) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => $validasi['message'],
            ]);
        }

        $this->riwayatModel->ensureSchema();

        $payload = [
            'nip'             => $peg['nip'],
            'status'          => 'Cuti',
            'jenis_cuti'      => $jenisCuti,
            'keterangan'      => $keterangan,
            'tanggal_mulai'   => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'set_by'          => (string) session()->get('nip'),
        ];

        if ($idCuti > 0) {
            $existing = $this->riwayatModel->find($idCuti);
            if (! $existing) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Data cuti tidak ditemukan.']);
            }
            $this->riwayatModel->update($idCuti, $payload);
            $msg = "Data {$jenisCuti} untuk {$peg['nama']} ({$tglMulai} s.d. {$tglSelesai}) berhasil diperbarui.";
        } else {
            $idCuti = (int) $this->riwayatModel->insert($payload);
            $msg = "Data {$jenisCuti} untuk {$peg['nama']} ({$tglMulai} s.d. {$tglSelesai}) berhasil disimpan.";
        }

        if (! empty($validasi['warning'])) {
            $msg .= ' ' . $validasi['warning'];
        }

        return $this->response->setJSON([
            'status'        => 'ok',
            'id_cuti'       => $idCuti,
            'message'       => $msg,
            'warning'       => $validasi['warning'] ?? '',
            'hari_kerja'    => (int) ($validasi['hari_kerja'] ?? 0),
            'hari_kalender' => (int) ($validasi['hari_kalender'] ?? 0),
            'cuti_list'     => $this->riwayatModel->getDaftarCuti(null, null, $this->getRequestTahunFilter()),
        ]);
    }

    public function hapusCuti(int $id)
    {
        $row = $this->riwayatModel->find($id);
        if (! $row) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data cuti tidak ditemukan.']);
        }

        $this->riwayatModel->delete($id);

        return $this->response->setJSON([
            'status'    => 'ok',
            'message'   => 'Data cuti berhasil dihapus.',
            'cuti_list' => $this->riwayatModel->getDaftarCuti(null, null, $this->getRequestTahunFilter()),
        ]);
    }

    // ─── DETAIL / AUDIT TRAIL PER PEGAWAI (JSON UNTUK MODAL REKAP & JADWAL) ─────
    public function detailPegawai($nip)
    {
        $nip         = urldecode((string) $nip);
        $role        = (string) (session()->get('role') ?? '');
        $sessionNip  = (string) (session()->get('nip') ?? '');
        $tahunFilter = $this->getRequestTahunFilter();

        $peg = $this->pegawaiModel->where('nip', $nip)->orWhere('nama', $nip)->first();
        if (! $peg) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data pegawai tidak ditemukan.',
            ]);
        }

        $targetNip      = (string) $peg['nip'];
        $canViewPrivate = in_array($role, ['super_admin', 'admin', 'kepala'], true)
            || ($sessionNip !== '' && $sessionNip === $targetNip);

        $rincian     = $this->penugasanModel->getDetailByPegawai($targetNip, $tahunFilter);
        $cutiPegawai = $canViewPrivate ? $this->riwayatModel->getDaftarCuti(null, $targetNip, $tahunFilter) : [];

        // Ringkasan kode per kategori (contoh: Zona 2: K4(4h), K8(3h)...)
        $ringkasanKategori = [
            'Dinas Luar - Zona 1' => [],
            'Dinas Luar - Zona 2' => [],
            'Dinas Luar - Zona 3' => [],
            'Dinas Luar - Zona 4' => [],
            'Panitia Hotel'       => [],
            'Panitia UPT'         => [],
            'Fasilitator'         => [],
            'Peserta Hotel'       => [],
            'Peserta UPT'         => [],
        ];

        foreach ($rincian as $r) {
            $badge = "K{$r['kode_kegiatan']} ({$r['jumlah_hari']}h)";
            if ($r['kategori_peran'] === 'Dinas Luar') {
                $zKey = match ($r['zona']) {
                    'Z1' => 'Dinas Luar - Zona 1',
                    'Z2' => 'Dinas Luar - Zona 2',
                    'Z3' => 'Dinas Luar - Zona 3',
                    'Z4' => 'Dinas Luar - Zona 4',
                    default => 'Dinas Luar - Zona 1',
                };
                $ringkasanKategori[$zKey][] = $badge;
            } else {
                $ringkasanKategori[$r['kategori_peran']][] = $badge;
            }
        }

        return $this->response->setJSON([
            'status'    => 'ok',
            'pegawai'   => [
                'nip'     => $peg['nip'],
                'nama'    => $peg['nama'],
                'jabatan' => $peg['jabatan'] ?? '-',
            ],
            'rincian'   => $rincian,
            'cuti'      => $cutiPegawai,
            'ringkasan' => array_filter($ringkasanKategori),
        ]);
    }

    private function getDashboardUrl(string $role): string
    {
        return match ($role) {
            'super_admin' => 'dashboard/super-admin',
            'admin'       => 'dashboard/admin',
            'kepala'      => 'dashboard/kepala',
            default       => 'pegawai/profil/' . session()->get('nip'),
        };
    }
}
