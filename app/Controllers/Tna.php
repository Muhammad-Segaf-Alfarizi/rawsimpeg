<?php

namespace App\Controllers;

use App\Models\TnaModel;
use App\Models\TnaMatriksModel;
use App\Models\PegawaiModel;

class Tna extends BaseController
{
    protected TnaModel $tnaModel;
    protected TnaMatriksModel $tnaMatriksModel;
    protected PegawaiModel $pegawaiModel;

    public function __construct()
    {
        helper('tna_matriks');
        $this->tnaModel        = new TnaModel();
        $this->tnaMatriksModel = new TnaMatriksModel();
        $this->pegawaiModel    = new PegawaiModel();
    }

    // ─── INDEX ─────────────────────────────────────────────────────────────────
    public function index(string $nip)
    {
        if ($redirect = $this->guardEmployeeViewAccess($nip, 'tna')) {
            return $redirect;
        }
        $role       = (string) session()->get('role');
        $isReviewer = in_array($role, ['super_admin', 'admin', 'kepala'], true);
        $pegawai    = $this->pegawaiModel->findByNip($nip);

        // URL kembali berdasarkan role
        $backUrl = match($role) {
            'super_admin' => 'dashboard/super-admin',
            'admin'       => 'dashboard/admin',
            default       => 'pegawai/profil/' . urlencode($nip),
        };

        $matriksProfile = resolveTnaMatriksProfile($nip, $pegawai);
        $matriksRow     = $this->tnaMatriksModel->getByNip($nip);
        $aspekList      = getTnaMatriksAspekList();

        $rawScores = [];
        for ($i = 1; $i <= 8; $i++) {
            $rawScores[$i] = $matriksRow['aspek_' . $i . '_nilai'] ?? null;
        }
        $hasilMatriks = hitungHasilTnaMatriks($rawScores);

        // Dropdown pindah cepat pegawai untuk admin / super_admin / kepala
        $navList = [];
        if ($isReviewer) {
            $jabatans   = getTnaMatriksJabatanList();
            $pegawaiMap = getTnaMatriksPegawaiMap();
            foreach ($pegawaiMap as $pNip => $pEntry) {
                $jabNama = $jabatans[$pEntry['no_jab']]['jabatan_nama'] ?? '';
                $navList[] = [
                    'nip'          => $pNip,
                    'nama'         => $pEntry['nama'],
                    'bagian'       => $pEntry['bagian'],
                    'jabatan_nama' => $jabNama,
                ];
            }
            $allDb = $this->pegawaiModel->orderBy('no_urut_rekap', 'ASC')->orderBy('nama', 'ASC')->findAll();
            foreach ($allDb as $dbRow) {
                $dbNip = (string) ($dbRow['nip'] ?? '');
                if ($dbNip !== '' && ! isset($pegawaiMap[$dbNip])) {
                    $navList[] = [
                        'nip'          => $dbNip,
                        'nama'         => (string) ($dbRow['nama'] ?? $dbNip),
                        'bagian'       => 'Pegawai Tambahan (Luar Daftar 54 Awal)',
                        'jabatan_nama' => (string) ($dbRow['jabatan'] ?? '-'),
                    ];
                }
            }
        }

        return view('tna/index', [
            'nip'               => $nip,
            'pegawai'           => $pegawai,
            'tnaList'           => $this->tnaModel->getByNip($nip),
            'matriksProfile'    => $matriksProfile,
            'matriksRow'        => $matriksRow,
            'aspekList'         => $aspekList,
            'hasilMatriks'      => $hasilMatriks,
            'navList'           => $navList,
            'is_reviewer'       => $isReviewer,
            'can_edit'          => $this->canModifyEmployeeData($nip),
            'can_nilai_matriks' => in_array($role, ['super_admin', 'admin'], true),
            'back_url'          => $backUrl,
            'page_title'        => 'TNA — ' . ($pegawai['nama'] ?? $nip),
            'title_icon'        => 'fas fa-brain',
        ]);
    }

    // ─── SIMPAN MATRIKS KOMPETENSI TNA ─────────────────────────────────────────
    public function simpanMatriks(string $nip)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'tna')) {
            return $redirect;
        }

        $pegawai = $this->pegawaiModel->findByNip($nip);
        if (! $pegawai) {
            return redirect()->to('/tna/' . urlencode($nip))
                ->with('error', 'Data pegawai dengan NIP tersebut tidak ditemukan.');
        }

        $role            = (string) session()->get('role');
        $canNilaiMatriks = in_array($role, ['super_admin', 'admin'], true);
        $existingMatriks = $this->tnaMatriksModel->getByNip($nip);
        $profile         = resolveTnaMatriksProfile($nip, $pegawai);
        $rawScores       = [];
        $aktuals         = [];

        for ($i = 1; $i <= 8; $i++) {
            $aktuals[$i] = trim((string) $this->request->getPost('aspek_' . $i . '_aktual'));
            // Opsi A: Hanya admin & super_admin yang boleh mengubah Nilai (1..3); pegawai/kepala mempertahankan nilai tersimpan.
            $rawScores[$i] = $canNilaiMatriks
                ? $this->request->getPost('aspek_' . $i . '_nilai')
                : ($existingMatriks['aspek_' . $i . '_nilai'] ?? null);
        }

        // Skor divalidasi & dibatasi 1..3 (maksimal 3) sesuai sheet SU - MATRIK KOMPETENSI
        $hasil       = hitungHasilTnaMatriks($rawScores);
        $rekomendasi = $canNilaiMatriks
            ? trim((string) $this->request->getPost('rekomendasi_tna'))
            : trim((string) ($existingMatriks['rekomendasi_tna'] ?? ''));

        $payload = [
            'no_jab'            => (int) ($profile['no_jab'] ?? 0),
            'nama_jabatan'      => (string) ($profile['jabatan_nama'] ?? ''),
            'bagian'            => (string) ($profile['bagian'] ?? ''),
            'aspek_dinilai'     => $hasil['aspek_dinilai'],
            'jumlah_nilai'      => $hasil['jumlah_nilai'],
            'status_kompetensi' => $hasil['status'],
            'rekomendasi_tna'   => ($rekomendasi !== '') ? $rekomendasi : null,
            'updated_by'        => (string) (session()->get('nip') ?: session()->get('username') ?: ''),
        ];

        for ($i = 1; $i <= 8; $i++) {
            $payload['aspek_' . $i . '_aktual'] = ($aktuals[$i] !== '') ? $aktuals[$i] : null;
            $payload['aspek_' . $i . '_nilai']  = $hasil['scores'][$i];
        }

        $this->tnaMatriksModel->upsertByNip($nip, $payload);

        if ($canNilaiMatriks) {
            $msg = 'Matriks Kompetensi TNA berhasil disimpan.';
            if ($hasil['jumlah_nilai'] !== null) {
                $msg .= ' Jumlah Nilai: ' . $hasil['jumlah_nilai'] . ' (' . $hasil['status'] . ').';
            }
        } else {
            $msg = 'Kondisi Kompetensi Aktual berhasil disimpan. Penilaian (1–3) dan Rekomendasi TNA akan diisi/diverifikasi oleh Admin / Subbag Umum.';
        }

        return redirect()->to('/tna/' . urlencode($nip))
            ->with('success', $msg);
    }

    // ─── REKAP MATRIKS TNA (SEMUA PEGAWAI) ────────────────────────────────────
    public function rekap()
    {
        $role = (string) session()->get('role');
        if (! in_array($role, ['super_admin', 'admin', 'kepala'], true)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman Rekap Matriks TNA.');
        }

        $pegawaiMap   = getTnaMatriksPegawaiMap();
        $jabatans     = getTnaMatriksJabatanList();
        $aspekList    = getTnaMatriksAspekList();
        $matriksByNip = $this->tnaMatriksModel->getAllIndexedByNip();

        $allDbByNip = [];
        foreach ($this->pegawaiModel->findAll() as $dbRow) {
            if (! empty($dbRow['nip'])) {
                $allDbByNip[$dbRow['nip']] = $dbRow;
            }
        }

        $rows = [];
        foreach ($pegawaiMap as $nip => $entry) {
            $jabDef  = $jabatans[$entry['no_jab']] ?? [];
            $dbRow   = $allDbByNip[$nip] ?? null;
            $mRow    = $matriksByNip[$nip] ?? null;
            $scores  = [];
            for ($i = 1; $i <= 8; $i++) {
                $scores[$i] = $mRow['aspek_' . $i . '_nilai'] ?? null;
            }
            $hasil = hitungHasilTnaMatriks($scores);

            $rows[] = [
                'nip'             => $nip,
                'nama'            => $dbRow['nama'] ?? $entry['nama'],
                'golongan'        => $dbRow['golongan'] ?? $entry['gol_excel'],
                'bagian'          => $entry['bagian'],
                'no_jab'          => $entry['no_jab'],
                'jabatan_nama'    => $jabDef['jabatan_nama'] ?? '-',
                'kelas_jabatan'   => $jabDef['kelas_jabatan'] ?? '-',
                'scores'          => $hasil['scores'],
                'aspek_dinilai'   => $hasil['aspek_dinilai'],
                'jumlah_nilai'    => $hasil['jumlah_nilai'],
                'status'          => $hasil['status'],
                'rekomendasi_tna' => $mRow['rekomendasi_tna'] ?? '',
                'updated_at'      => $mRow['updated_at'] ?? null,
                'in_matriks'      => true,
            ];
        }

        // Pegawai baru di luar 54 daftar Excel awal (jika ada di DB)
        foreach ($allDbByNip as $nip => $dbRow) {
            if (isset($pegawaiMap[$nip])) {
                continue;
            }
            $profile = resolveTnaMatriksProfile($nip, $dbRow);
            $mRow    = $matriksByNip[$nip] ?? null;
            $scores  = [];
            for ($i = 1; $i <= 8; $i++) {
                $scores[$i] = $mRow['aspek_' . $i . '_nilai'] ?? null;
            }
            $hasil = hitungHasilTnaMatriks($scores);

            $rows[] = [
                'nip'             => $nip,
                'nama'            => $dbRow['nama'] ?? $nip,
                'golongan'        => $dbRow['golongan'] ?? '-',
                'bagian'          => 'Pegawai Tambahan (Luar Daftar 54 Awal)',
                'no_jab'          => (int) ($profile['no_jab'] ?? 0),
                'jabatan_nama'    => $profile['jabatan_nama'] ?? ($dbRow['jabatan'] ?? '-'),
                'kelas_jabatan'   => $profile['kelas_jabatan'] ?? '-',
                'scores'          => $hasil['scores'],
                'aspek_dinilai'   => $hasil['aspek_dinilai'],
                'jumlah_nilai'    => $hasil['jumlah_nilai'],
                'status'          => $hasil['status'],
                'rekomendasi_tna' => $mRow['rekomendasi_tna'] ?? '',
                'updated_at'      => $mRow['updated_at'] ?? null,
                'in_matriks'      => false,
            ];
        }

        $stats = [
            'total_pegawai'     => count($rows),
            'total_excel'       => count($pegawaiMap),
            'sudah_dinilai'     => 0,
            'lengkap_8_aspek'   => 0,
            'belum_dinilai'     => 0,
            'kompeten'          => 0,
            'tidak_kompeten'    => 0,
            'butuh_rekomendasi' => 0,
            'bagian'            => [],
        ];

        foreach ($rows as $r) {
            $b = $r['bagian'];
            if (! isset($stats['bagian'][$b])) {
                $stats['bagian'][$b] = ['total' => 0, 'sudah' => 0, 'kompeten' => 0, 'tidak_kompeten' => 0];
            }
            $stats['bagian'][$b]['total']++;

            if ($r['aspek_dinilai'] > 0) {
                $stats['sudah_dinilai']++;
                $stats['bagian'][$b]['sudah']++;
            } else {
                $stats['belum_dinilai']++;
            }
            if ($r['aspek_dinilai'] === 8) {
                $stats['lengkap_8_aspek']++;
            }
            if ($r['status'] === 'KOMPETEN') {
                $stats['kompeten']++;
                $stats['bagian'][$b]['kompeten']++;
            } elseif ($r['status'] === 'TIDAK KOMPETEN') {
                $stats['tidak_kompeten']++;
                $stats['bagian'][$b]['tidak_kompeten']++;
            }
            if (trim((string) $r['rekomendasi_tna']) !== '') {
                $stats['butuh_rekomendasi']++;
            }
        }

        $backUrl = match ($role) {
            'super_admin' => 'dashboard/super-admin',
            'admin'       => 'dashboard/admin',
            default       => 'pegawai/profil/' . urlencode((string) session()->get('nip')),
        };

        return view('tna/rekap', [
            'rows'       => $rows,
            'stats'      => $stats,
            'aspekList'  => $aspekList,
            'back_url'   => $backUrl,
            'page_title' => 'Rekap Matriks Kompetensi TNA',
            'title_icon' => 'fas fa-th-list',
        ]);
    }

    // ─── SIMPAN (TAMBAH) ───────────────────────────────────────────────────────
    public function simpan(string $nip)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'tna')) {
            return $redirect;
        }

        $rules = [
            'kompetensi_dibutuhkan' => 'required',
            'kondisi_saat_ini'      => 'required',
            'usulan_pelatihan'      => 'required',
            'prioritas'             => 'required|in_list[Tinggi,Sedang,Rendah]',
            'status_pelaksanaan'    => 'required|in_list[Belum,Sedang Berjalan,Selesai]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/tna/' . urlencode($nip))
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $role    = session()->get('role');
        $fileUrl = $this->uploadEmployeeAttachment($this->pegawaiModel, $nip, 'dokumen_pendukung', 'TNA');

        // Pegawai → menunggu, Kepala/Admin/Super Admin → langsung Disetujui
        $statusPersetujuan = ($role === 'pegawai') ? 'Menunggu Persetujuan' : 'Disetujui';

        $this->tnaModel->save([
            'nip'                    => $nip,
            'kompetensi_dibutuhkan'  => $this->request->getPost('kompetensi_dibutuhkan'),
            'kondisi_saat_ini'       => $this->request->getPost('kondisi_saat_ini'),
            'kategori_kesenjangan'   => $this->request->getPost('kategori_kesenjangan') ?? '',
            'usulan_pelatihan'       => $this->request->getPost('usulan_pelatihan'),
            'materi_pelatihan'       => $this->request->getPost('materi_pelatihan') ?? '',
            'indikator_keberhasilan' => $this->request->getPost('indikator_keberhasilan') ?? '',
            'metode_pelaksanaan'     => $this->request->getPost('metode_pelaksanaan') ?? '',
            'penyelenggara'          => $this->request->getPost('penyelenggara') ?? '',
            'jadwal_pelaksanaan'     => $this->request->getPost('jadwal_pelaksanaan') ?? '',
            'evaluasi_pasca'         => $this->request->getPost('evaluasi_pasca') ?? '',
            'catatan_rekomendasi'    => $this->request->getPost('catatan_rekomendasi') ?? '',
            'prioritas'              => $this->request->getPost('prioritas'),
            'status_pelaksanaan'     => $this->request->getPost('status_pelaksanaan'),
            'status_persetujuan'     => $statusPersetujuan,
            'dokumen_pendukung'      => $fileUrl,
        ]);

        $msg = ($role === 'pegawai')
            ? 'Usulan TNA berhasil diajukan dan menunggu persetujuan.'
            : 'Data TNA berhasil ditambahkan.';

        return redirect()->to('/tna/' . urlencode($nip))->with('success', $msg);
    }

    // ─── UPDATE (EDIT) ─────────────────────────────────────────────────────────
    public function update(string $nip)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'tna')) {
            return $redirect;
        }

        $id  = (int) $this->request->getPost('id_tna');
        $row = $this->findOwnedRecord($this->tnaModel, $id, $nip);

        if (! $row) {
            return redirect()->to('/tna/' . urlencode($nip))->with('error', 'Data tidak ditemukan.');
        }

        $role    = session()->get('role');
        $fileUrl = $this->uploadEmployeeAttachment($this->pegawaiModel, $nip, 'dokumen_pendukung', 'TNA', $row['dokumen_pendukung'] ?? null);

        // Reset ke Menunggu Persetujuan jika pegawai edit
        $statusPersetujuan = ($role === 'pegawai') ? 'Menunggu Persetujuan' : ($row['status_persetujuan'] ?? 'Disetujui');

        $this->tnaModel->update($id, [
            'kompetensi_dibutuhkan'  => $this->request->getPost('kompetensi_dibutuhkan'),
            'kondisi_saat_ini'       => $this->request->getPost('kondisi_saat_ini'),
            'kategori_kesenjangan'   => $this->request->getPost('kategori_kesenjangan') ?? '',
            'usulan_pelatihan'       => $this->request->getPost('usulan_pelatihan'),
            'materi_pelatihan'       => $this->request->getPost('materi_pelatihan') ?? '',
            'indikator_keberhasilan' => $this->request->getPost('indikator_keberhasilan') ?? '',
            'metode_pelaksanaan'     => $this->request->getPost('metode_pelaksanaan') ?? '',
            'penyelenggara'          => $this->request->getPost('penyelenggara') ?? '',
            'jadwal_pelaksanaan'     => $this->request->getPost('jadwal_pelaksanaan') ?? '',
            'evaluasi_pasca'         => $this->request->getPost('evaluasi_pasca') ?? '',
            'catatan_rekomendasi'    => $this->request->getPost('catatan_rekomendasi') ?? '',
            'prioritas'              => $this->request->getPost('prioritas'),
            'status_pelaksanaan'     => $this->request->getPost('status_pelaksanaan'),
            'status_persetujuan'     => $statusPersetujuan,
            'dokumen_pendukung'      => $fileUrl,
        ]);

        return redirect()->to('/tna/' . urlencode($nip))->with('success', 'Data TNA berhasil diperbarui.');
    }

    // ─── HAPUS ─────────────────────────────────────────────────────────────────
    public function hapus(string $nip, int $id)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'tna')) {
            return $redirect;
        }

        $row = $this->findOwnedRecord($this->tnaModel, $id, $nip);
        if (! $row) {
            return redirect()->to('/tna/' . urlencode($nip))->with('error', 'Data tidak ditemukan.');
        }

        if (! empty($row['dokumen_pendukung'])) {
            $this->createGDrive()->delete($row['dokumen_pendukung']);
        }

        $this->tnaModel->delete($id);
        return redirect()->to('/tna/' . urlencode($nip))->with('success', 'Data TNA berhasil dihapus.');
    }

    // ─── PERSETUJUAN (hanya Super Admin & Admin) ───────────────────────────────
    public function persetujuan(string $nip, int $id)
    {
        $role = session()->get('role');
        if (! in_array($role, ['super_admin', 'admin'])) {
            return redirect()->to('/tna/' . urlencode($nip))->with('error', 'Akses ditolak.');
        }

        if (! $this->findOwnedRecord($this->tnaModel, $id, $nip)) {
            return redirect()->to('/tna/' . urlencode($nip))->with('error', 'Data tidak ditemukan.');
        }

        $aksi = $this->request->getPost('aksi'); // 'Disetujui' atau 'Ditolak'
        if (! in_array($aksi, ['Disetujui', 'Ditolak'])) {
            return redirect()->to('/tna/' . urlencode($nip))->with('error', 'Aksi tidak valid.');
        }

        $this->tnaModel->update($id, ['status_persetujuan' => $aksi]);

        return redirect()->to('/tna/' . urlencode($nip))
            ->with('success', 'Status persetujuan diubah menjadi: ' . $aksi);
    }
}

