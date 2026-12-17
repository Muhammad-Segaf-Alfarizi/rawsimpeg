<?php

namespace App\Controllers;

use App\Models\AbkModel;
use App\Models\PegawaiModel;

require_once APPPATH . 'Helpers/abk_ptp_helper.php';
require_once APPPATH . 'Helpers/abk_non_ptp_helper.php';

class Abk extends BaseController
{
    protected AbkModel $abkModel;
    protected PegawaiModel $pegawaiModel;

    public function __construct()
    {
        $this->abkModel     = new AbkModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->abkModel->ensureSchema();
    }

    public function index(string $nip)
    {
        if ($redirect = $this->guardEmployeeViewAccess($nip, 'abk')) {
            return $redirect;
        }

        $pegawai    = $this->pegawaiModel->findByNip($nip);
        $abkList    = $this->abkModel->getByNip($nip);
        $canEdit    = $this->canModifyEmployeeData($nip);
        $ptpProfile = resolveAbkPtpProfile($nip, $pegawai);
        $role       = (string) session()->get('role');
        $isReviewer = in_array($role, ['super_admin', 'admin', 'kepala'], true);

        // Jika pegawai adalah JF PTP, tampilkan halaman Tabel ABK JF PTP berbasis Jam Kerja Efektif
        if ($ptpProfile !== null) {
            $sptSummary    = $this->getSptReferenceForNip($nip);
            $templateItems = getAbkPtpTemplateItems($ptpProfile, $sptSummary);
            $mergedRows    = $this->mergeTemplateWithSavedRows(
                $templateItems,
                $abkList,
                'D. Keterlibatan di Tim Pendukung Internal — Tugas Tambahan'
            );
            $ptpMap = $isReviewer ? getAbkPtpPegawaiMap() : [];

            return view('abk/ptp', [
                'mode'                  => 'ptp',
                'nip'                   => $nip,
                'pegawai'               => $pegawai,
                'ptpProfile'            => $ptpProfile,
                'profile'               => $ptpProfile,
                'rows'                  => $mergedRows,
                'hasSavedData'          => ! empty($abkList),
                'extraTemplates'        => getAbkPtpExtraTemplates(),
                'ptpNavList'            => $ptpMap,
                'navList'               => $ptpMap,
                'navLabel'              => 'Pindah Cepat Pegawai JF PTP (' . count(getAbkPtpPegawaiMap()) . ' Orang)',
                'saveUrl'               => base_url('abk/simpan-ptp/' . urlencode($nip)),
                'allowEditTemplateText' => false,
                'defaultTambahanKat'    => 'D. Keterlibatan di Tim Pendukung Internal — Tugas Tambahan',
                'can_edit'              => $canEdit,
                'back_url'              => 'pegawai/profil/' . urlencode($nip),
                'page_title'            => 'ABK JF PTP — ' . ($pegawai['nama'] ?? $ptpProfile['nama'] ?? $nip),
                'title_icon'            => 'fas fa-briefcase',
            ]);
        }

        // Untuk pegawai Non-PTP, tampilkan tabel terpadu dengan seluruh uraian tugas (termasuk nilai 0)
        $nonPtpProfile = resolveAbkNonPtpProfile($nip, $pegawai);
        $templateItems = getAbkNonPtpTemplateItems($nip);
        $mergedRows    = $this->mergeTemplateWithSavedRows($templateItems, $abkList, 'Tugas Tambahan');
        $nonPtpMap     = $isReviewer ? getAbkNonPtpPegawaiMap() : [];

        return view('abk/ptp', [
            'mode'                  => 'non_ptp',
            'nip'                   => $nip,
            'pegawai'               => $pegawai,
            'ptpProfile'            => $nonPtpProfile,
            'profile'               => $nonPtpProfile,
            'rows'                  => $mergedRows,
            'hasSavedData'          => ! empty($abkList),
            'extraTemplates'        => getAbkNonPtpExtraTemplates(),
            'ptpNavList'            => [],
            'navList'               => $nonPtpMap,
            'navLabel'              => 'Pindah Cepat Pegawai Non-PTP (' . count(getAbkNonPtpPegawaiMap()) . ' Orang)',
            'saveUrl'               => base_url('abk/simpan-tabel/' . urlencode($nip)),
            'allowEditTemplateText' => true,
            'defaultTambahanKat'    => 'Tugas Tambahan',
            'can_edit'              => $canEdit,
            'back_url'              => 'pegawai/profil/' . urlencode($nip),
            'page_title'            => 'ABK Pegawai — ' . ($pegawai['nama'] ?? $nonPtpProfile['nama'] ?? $nip),
            'title_icon'            => 'fas fa-briefcase',
        ]);
    }

    /**
     * Simpan massal (bulk save) seluruh baris Tabel ABK JF PTP.
     */
    public function simpanPtp(string $nip)
    {
        return $this->saveAbkTable($nip, true);
    }

    /**
     * Simpan massal (bulk save) seluruh baris Tabel ABK Pegawai Non-PTP.
     */
    public function simpanTabel(string $nip)
    {
        return $this->saveAbkTable($nip, false);
    }

    /**
     * Shared handler penyimpanan massal tabel ABK (PTP maupun Non-PTP) berbasis Menit Efektif.
     */
    private function saveAbkTable(string $nip, bool $isPtp)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'abk')) {
            return $redirect;
        }

        $items = $this->request->getPost('items');
        if (! is_array($items)) {
            return redirect()->to('/abk/' . urlencode($nip))->with('error', 'Data tabel ABK tidak valid.');
        }

        $existingRows = $this->abkModel->getByNip($nip);
        $existingIds  = [];
        foreach ($existingRows as $er) {
            $existingIds[(int) $er['id_abk']] = $er;
        }

        $keptIds   = [];
        $db        = \Config\Database::connect();
        $validCols = array_flip(array_map('strtolower', $db->getFieldNames('abk')));
        $db->transStart();

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $uraianTugas = trim((string) ($item['uraian_tugas'] ?? ''));
            if ($uraianTugas === '') {
                continue;
            }

            $idAbk       = (int) ($item['id_abk'] ?? 0);
            $kodeButir   = trim((string) ($item['kode_butir'] ?? '')) ?: 'CUSTOM';
            $defaultKat  = $isPtp ? 'D. Keterlibatan di Tim Pendukung Internal' : 'Tugas Tambahan';
            $kategori    = trim((string) ($item['kategori_tugas'] ?? '')) ?: $defaultKat;
            $satuanRaw   = trim((string) ($item['satuan_hasil'] ?? ''));
            $satuanHasil = $satuanRaw !== '' ? $satuanRaw : ($isPtp ? 'Kegiatan' : '');
            $keterangan  = trim((string) ($item['keterangan'] ?? ''));

            $rawVol = str_replace(',', '.', trim((string) ($item['volume'] ?? '0')));
            $volume = is_numeric($rawVol) ? max(0, round((float) $rawVol, 2)) : 0.0;

            if (isset($item['norma_menit'])) {
                $rawMenit = str_replace(',', '.', trim((string) $item['norma_menit']));
                $menit    = is_numeric($rawMenit) ? max(0, round((float) $rawMenit, 2)) : 0.0;
            } else {
                $rawNorma = str_replace(',', '.', trim((string) ($item['norma_jam'] ?? '0')));
                $menit    = is_numeric($rawNorma) ? max(0, round(((float) $rawNorma) * 60, 2)) : 0.0;
            }
            $normaJam = round($menit / 60, 4);

            $rawPayload = [
                'nip'                => $nip,
                'kode_butir'         => $kodeButir,
                'kategori_tugas'     => $kategori,
                'uraian_tugas'       => $uraianTugas,
                'nama_kegiatan'      => $uraianTugas,
                'satuan_hasil'       => $satuanHasil,
                'satuan'             => $satuanHasil,
                'volume'             => $volume,
                'volume_kerja'       => (int) round($volume),
                'norma_jam'          => $normaJam,
                'waktu_penyelesaian' => $menit,
                'norma_waktu'        => $menit,
                'keterangan'         => $keterangan,
            ];
            $payload = array_filter(
                $rawPayload,
                static fn ($col) => isset($validCols[strtolower((string) $col)]),
                ARRAY_FILTER_USE_KEY
            );

            if ($idAbk > 0 && isset($existingIds[$idAbk])) {
                $this->abkModel->update($idAbk, $payload);
                $keptIds[$idAbk] = true;
            } else {
                // Simpan baris template atau baris tambahan yang diisi (atau semua baris template agar konsisten)
                if ($kodeButir !== 'CUSTOM' || $volume > 0 || $menit > 0 || $keterangan !== '') {
                    $this->abkModel->insert($payload);
                }
            }
        }

        // Hapus baris lama milik NIP ini yang dihapus pengguna dari tabel
        foreach ($existingIds as $oldId => $oldRow) {
            if (! isset($keptIds[$oldId])) {
                if (! empty($oldRow['file'])) {
                    try {
                        $this->createGDrive()->delete((string) $oldRow['file']);
                    } catch (\Throwable $e) {
                        log_message('error', 'Gagal hapus lampiran ABK lama: ' . $e->getMessage());
                    }
                }
                $this->abkModel->delete($oldId);
            }
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('/abk/' . urlencode($nip))->with('error', 'Gagal menyimpan perubahan Tabel ABK.');
        }

        $msg = $isPtp
            ? 'Data Tabel ABK JF PTP berhasil disimpan.'
            : 'Data Tabel ABK berhasil disimpan.';

        return redirect()->to('/abk/' . urlencode($nip))->with('success', $msg);
    }

    public function simpan(string $nip)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'abk')) {
            return $redirect;
        }

        $uraianTugas = trim((string) ($this->request->getPost('uraian_tugas') ?? $this->request->getPost('nama_kegiatan') ?? ''));
        $satuanHasil = trim((string) ($this->request->getPost('satuan_hasil') ?? $this->request->getPost('satuan') ?? ''));
        $waktuMenit  = $this->request->getPost('waktu_penyelesaian') ?? $this->request->getPost('norma_waktu');
        $volumeKerja = $this->request->getPost('volume_kerja') ?? $this->request->getPost('volume');

        if ($uraianTugas === '' || $satuanHasil === '' || ! is_numeric($waktuMenit) || ! is_numeric($volumeKerja)) {
            return redirect()->to('/abk/' . urlencode($nip))->with('error', 'Uraian tugas pokok, satuan hasil, waktu (menit), dan volume kerja wajib diisi.');
        }

        $fileUrl  = $this->uploadEmployeeAttachment($this->pegawaiModel, $nip, 'file', 'abk');
        $menitVal = (float) $waktuMenit;

        $this->abkModel->save([
            'nip'                => $nip,
            'uraian_tugas'       => $uraianTugas,
            'nama_kegiatan'      => $uraianTugas,
            'satuan_hasil'       => $satuanHasil,
            'satuan'             => $satuanHasil,
            'waktu_penyelesaian' => $menitVal,
            'norma_waktu'        => $menitVal,
            'norma_jam'          => round($menitVal / 60, 4),
            'volume_kerja'       => (int) $volumeKerja,
            'volume'             => (float) $volumeKerja,
            'keterangan'         => $this->request->getPost('keterangan') ?? '',
            'file'               => $fileUrl,
        ]);

        return redirect()->to('/abk/' . urlencode($nip))->with('success', 'Data ABK berhasil ditambahkan.');
    }

    public function update(string $nip)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'abk')) {
            return $redirect;
        }

        $id  = (int) $this->request->getPost('id_abk');
        $row = $this->findOwnedRecord($this->abkModel, $id, $nip);
        if (! $row) {
            return redirect()->to('/abk/' . urlencode($nip))->with('error', 'Data ABK tidak ditemukan.');
        }

        $uraianTugas = trim((string) ($this->request->getPost('uraian_tugas') ?? $this->request->getPost('nama_kegiatan') ?? ''));
        $satuanHasil = trim((string) ($this->request->getPost('satuan_hasil') ?? $this->request->getPost('satuan') ?? ''));
        $waktuMenit  = $this->request->getPost('waktu_penyelesaian') ?? $this->request->getPost('norma_waktu');
        $volumeKerja = $this->request->getPost('volume_kerja') ?? $this->request->getPost('volume');

        $fileUrl  = $this->uploadEmployeeAttachment($this->pegawaiModel, $nip, 'file', 'abk', $row['file'] ?? null);
        $menitVal = (float) $waktuMenit;

        $this->abkModel->update($id, [
            'uraian_tugas'       => $uraianTugas,
            'nama_kegiatan'      => $uraianTugas,
            'satuan_hasil'       => $satuanHasil,
            'satuan'             => $satuanHasil,
            'waktu_penyelesaian' => $menitVal,
            'norma_waktu'        => $menitVal,
            'norma_jam'          => round($menitVal / 60, 4),
            'volume_kerja'       => (int) $volumeKerja,
            'volume'             => (float) $volumeKerja,
            'keterangan'         => $this->request->getPost('keterangan') ?? ($row['keterangan'] ?? ''),
            'file'               => $fileUrl,
        ]);

        return redirect()->to('/abk/' . urlencode($nip))->with('success', 'Data ABK berhasil diperbarui.');
    }

    public function hapus(string $nip, int $id)
    {
        if ($redirect = $this->guardEmployeeModifyAccess($nip, 'abk')) {
            return $redirect;
        }

        $row = $this->findOwnedRecord($this->abkModel, $id, $nip);
        if (! $row) {
            return redirect()->to('/abk/' . urlencode($nip))->with('error', 'Data ABK tidak ditemukan.');
        }

        if (! empty($row['file'])) {
            $this->createGDrive()->delete($row['file']);
        }

        $this->abkModel->delete($id);
        return redirect()->to('/abk/' . urlencode($nip))->with('success', 'Data ABK berhasil dihapus.');
    }

    /**
     * Ambil ringkasan penugasan SPT tahun 2026 milik pegawai untuk referensi pengisian Bagian B.
     *
     * @return array{fasil: int, modul: int, pimpinan_panitia: int}
     */
    private function getSptReferenceForNip(string $nip): array
    {
        $summary = ['fasil' => 0, 'modul' => 0, 'pimpinan_panitia' => 0];
        try {
            $db = \Config\Database::connect();
            if (! $db->tableExists('penugasan_sdm') || ! $db->tableExists('kegiatan')) {
                return $summary;
            }

            $rows = $db->table('penugasan_sdm ps')
                ->select('ps.kategori_peran, ps.peran_detail, k.kode_kegiatan')
                ->join('kegiatan k', 'k.id_kegiatan = ps.id_kegiatan', 'inner')
                ->where('ps.nip', $nip)
                ->get()
                ->getResultArray();

            foreach ($rows as $r) {
                $kat   = (string) ($r['kategori_peran'] ?? '');
                $det   = (string) ($r['peran_detail'] ?? '');
                $kode  = (string) ($r['kode_kegiatan'] ?? '');

                if ($kat === 'Fasilitator') {
                    $summary['fasil']++;
                }
                if (in_array($kode, ['28', '29', '30', '31'], true) && stripos($kat, 'Peserta') !== false) {
                    $summary['modul']++;
                }
                if (preg_match('/\b(PJ|Ketua|Sekretaris)\b/i', $det)) {
                    $summary['pimpinan_panitia']++;
                }
            }
        } catch (\Throwable $e) {
            log_message('debug', 'Referensi SPT ABK dilewati: ' . $e->getMessage());
        }

        return $summary;
    }

    /**
     * Gabungkan template uraian tugas (PTP maupun Non-PTP) dengan data yang tersimpan di tabel `abk`.
     */
    private function mergeTemplateWithSavedRows(
        array $templateItems,
        array $savedRows,
        string $defaultCustomKategori = 'D. Keterlibatan di Tim Pendukung Internal — Tugas Tambahan'
    ): array {
        $byKode   = [];
        $byUraian = [];
        $usedIds  = [];

        foreach ($savedRows as $sr) {
            $kode = trim((string) ($sr['kode_butir'] ?? ''));
            $urai = strtolower(trim((string) ($sr['uraian_tugas'] ?: ($sr['nama_kegiatan'] ?? ''))));

            if ($kode !== '' && $kode !== 'CUSTOM' && ! isset($byKode[$kode])) {
                $byKode[$kode] = $sr;
            }
            if ($urai !== '' && ! isset($byUraian[$urai])) {
                $byUraian[$urai] = $sr;
            }
        }

        $merged = [];
        foreach ($templateItems as $tpl) {
            $kode    = (string) ($tpl['kode_butir'] ?? '');
            $uraiKey = strtolower(trim((string) ($tpl['uraian_tugas'] ?? '')));
            $match   = null;

            if ($kode !== '' && isset($byKode[$kode]) && ! isset($usedIds[(int) $byKode[$kode]['id_abk']])) {
                $match = $byKode[$kode];
            } elseif ($uraiKey !== '' && isset($byUraian[$uraiKey]) && ! isset($usedIds[(int) $byUraian[$uraiKey]['id_abk']])) {
                $match = $byUraian[$uraiKey];
            }

            if ($match !== null) {
                $usedIds[(int) $match['id_abk']] = true;
                $vol        = (float) ($match['volume'] ?? $match['volume_kerja'] ?? 0);
                $savedMenit = (float) ($match['waktu_penyelesaian'] ?? $match['norma_waktu'] ?? 0);
                $normaMenit = $savedMenit > 0
                    ? round($savedMenit, 2)
                    : round(((float) ($match['norma_jam'] ?? 0)) * 60, 2);

                $merged[] = [
                    'id_abk'         => (int) $match['id_abk'],
                    'kode_butir'     => $kode,
                    'kategori_tugas' => $tpl['kategori'],
                    'uraian_tugas'   => (string) ($match['uraian_tugas'] ?: $tpl['uraian_tugas']),
                    'satuan_hasil'   => (string) (($match['satuan_hasil'] ?? '') !== '' ? $match['satuan_hasil'] : (($match['satuan'] ?? '') !== '' ? $match['satuan'] : ($tpl['satuan_hasil'] ?? ''))),
                    'volume'         => $vol,
                    'norma_menit'    => $normaMenit,
                    'norma_jam'      => round($normaMenit / 60, 4),
                    'keterangan'     => (string) ($match['keterangan'] ?? ''),
                    'hint'           => (string) ($tpl['hint'] ?? ''),
                    'is_berkas'      => ! empty($tpl['is_berkas']),
                    'is_custom'      => false,
                ];
            } else {
                $defaultNorma = (float) ($tpl['default_norma_menit'] ?? 0.0);
                $merged[] = [
                    'id_abk'         => 0,
                    'kode_butir'     => $kode,
                    'kategori_tugas' => $tpl['kategori'],
                    'uraian_tugas'   => $tpl['uraian_tugas'],
                    'satuan_hasil'   => $tpl['satuan_hasil'] ?? '',
                    'volume'         => 0.0,
                    'norma_menit'    => $defaultNorma,
                    'norma_jam'      => round($defaultNorma / 60, 4),
                    'keterangan'     => '',
                    'hint'           => (string) ($tpl['hint'] ?? ''),
                    'is_berkas'      => ! empty($tpl['is_berkas']),
                    'is_custom'      => false,
                ];
            }
        }

        // Sertakan juga baris tambahan (custom) yang sudah tersimpan di DB milik NIP ini
        foreach ($savedRows as $sr) {
            $id = (int) ($sr['id_abk'] ?? 0);
            if (isset($usedIds[$id])) {
                continue;
            }
            $vol        = (float) ($sr['volume'] ?? $sr['volume_kerja'] ?? 0);
            $savedMenit = (float) ($sr['waktu_penyelesaian'] ?? $sr['norma_waktu'] ?? 0);
            $normaMenit = $savedMenit > 0
                ? round($savedMenit, 2)
                : round(((float) ($sr['norma_jam'] ?? 0)) * 60, 2);
            $ketOld     = trim((string) ($sr['keterangan'] ?? ''));
            $kodeOld    = trim((string) ($sr['kode_butir'] ?? ''));

            // Lewati baris placeholder template lama yang belum pernah diisi (0 volume & tanpa catatan)
            if ($kodeOld !== '' && $kodeOld !== 'CUSTOM' && $vol <= 0 && $normaMenit <= 0 && $ketOld === '') {
                continue;
            }

            $merged[] = [
                'id_abk'         => $id,
                'kode_butir'     => 'CUSTOM',
                'kategori_tugas' => (string) ($sr['kategori_tugas'] ?: $defaultCustomKategori),
                'uraian_tugas'   => (string) ($sr['uraian_tugas'] ?: ($sr['nama_kegiatan'] ?? '')),
                'satuan_hasil'   => (string) ($sr['satuan_hasil'] ?: ($sr['satuan'] ?: 'Kegiatan')),
                'volume'         => $vol,
                'norma_menit'    => $normaMenit,
                'norma_jam'      => round($normaMenit / 60, 4),
                'keterangan'     => $ketOld,
                'hint'           => 'Uraian tugas tambahan.',
                'is_berkas'      => false,
                'is_custom'      => true,
            ];
        }

        // Kelompokkan secara stabil berdasarkan kategori pertama muncul agar header kategori tidak terduplikasi
        $grouped = [];
        foreach ($merged as $item) {
            $grouped[$item['kategori_tugas']][] = $item;
        }
        $ordered = [];
        foreach ($grouped as $itemsInCat) {
            foreach ($itemsInCat as $it) {
                $ordered[] = $it;
            }
        }

        return $ordered;
    }
}
