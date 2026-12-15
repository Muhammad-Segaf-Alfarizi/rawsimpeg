<?php

namespace App\Controllers;

use App\Libraries\SkDocxGenerator;
use App\Libraries\SptDocxGenerator;
use App\Models\DraftSuratModel;
use App\Models\KegiatanModel;
use App\Models\PegawaiModel;
use App\Models\PenugasanModel;

class DraftSurat extends BaseController
{
    private DraftSuratModel $draftModel;
    private KegiatanModel $kegiatanModel;
    private PenugasanModel $penugasanModel;
    private PegawaiModel $pegawaiModel;

    public function __construct()
    {
        $this->draftModel     = new DraftSuratModel();
        $this->kegiatanModel  = new KegiatanModel();
        $this->penugasanModel = new PenugasanModel();
        $this->pegawaiModel   = new PegawaiModel();
        $this->draftModel->ensureSchema();
    }

    /**
     * Halaman daftar seluruh Draft Surat Tugas (SPT) & Surat Keputusan (SK).
     */
    public function index()
    {
        return view('draft_surat/index', [
            'page_title' => 'Draft Surat Tugas (SPT) & Surat Keputusan (SK)',
            'title_icon' => 'fas fa-file-word',
            'role'       => session()->get('role'),
            'draftList'  => $this->draftModel->getDaftarDraft(),
        ]);
    }

    /**
     * Halaman penyusun Draft SPT baru dari nol (mendukung ?preset=lokus|seksi|perorangan|lampiran).
     */
    public function buat()
    {
        if (strtolower(trim((string) ($this->request->getGet('jenis') ?? ''))) === 'sk') {
            return $this->buatSk();
        }

        $preset         = trim((string) ($this->request->getGet('preset') ?? ''));
        $initialPayload = $this->defaultPayload();
        $judulDraft     = '';

        if ($preset === 'seksi') {
            $initialPayload['model_format']              = 'tabel_seksi';
            $initialPayload['header_nama']               = 'Nama';
            $initialPayload['selalu_tampil_judul_seksi'] = true;
            $initialPayload['seksi']                     = [
                ['judul_seksi' => 'A. PANITIA',     'kolom_jabatan' => 'Jabatan', 'kolom_keterangan' => 'Keterangan', 'items' => []],
                ['judul_seksi' => 'B. FASILITATOR', 'kolom_jabatan' => 'Jabatan', 'kolom_keterangan' => 'Keterangan', 'items' => []],
                ['judul_seksi' => 'C. PESERTA',     'kolom_jabatan' => 'Jabatan', 'kolom_keterangan' => 'Keterangan', 'items' => []],
            ];
        } elseif ($preset === 'perorangan') {
            $initialPayload['model_format'] = 'perorangan';
        } elseif ($preset === 'lampiran') {
            $initialPayload['model_format']         = 'lampiran';
            $initialPayload['jenis_tabel_lampiran'] = 'tabel_seksi';
            $initialPayload['judul_lampiran']       = 'DAFTAR NAMA PANITIA DAN PESERTA KEGIATAN';
            $initialPayload['seksi']                = [
                ['judul_seksi' => 'A. PANITIA', 'kolom_jabatan' => 'Jabatan', 'kolom_keterangan' => 'Keterangan', 'items' => []],
                ['judul_seksi' => 'B. PESERTA', 'kolom_jabatan' => 'Jabatan', 'kolom_keterangan' => 'Keterangan', 'items' => []],
            ];
        }

        return $this->renderEditor(null, null, $judulDraft, $initialPayload);
    }

    /**
     * Halaman penyusun Draft Surat Keputusan (SK) baru dari nol (mendukung ?preset=pelatihan|tim).
     */
    public function buatSk()
    {
        $preset         = trim((string) ($this->request->getGet('preset') ?? 'pelatihan'));
        $initialPayload = $this->defaultSkPayload($preset);
        $judulDraft     = '';

        return $this->renderEditorSk(null, null, $judulDraft, $initialPayload);
    }

    /**
     * Halaman edit Draft SPT atau SK yang sudah tersimpan.
     */
    public function edit(int $idDraft)
    {
        $draft = $this->draftModel->find($idDraft);
        if (! $draft) {
            return redirect()->to('/draft-surat')->with('error', 'Draft surat tidak ditemukan.');
        }

        $decoded = json_decode((string) ($draft['payload_json'] ?? '{}'), true);
        $decoded = is_array($decoded) ? $decoded : [];
        $isSk    = $this->isSkDraft($draft, $decoded);

        if ($isSk) {
            $payload = array_merge($this->defaultSkPayload(), $decoded);
            $payload['jenis_dokumen'] = 'sk';

            return $this->renderEditorSk(
                (int) $draft['id_draft'],
                ! empty($draft['id_kegiatan']) ? (int) $draft['id_kegiatan'] : null,
                (string) ($draft['judul_draft'] ?? ''),
                $payload
            );
        }

        $payload = array_merge($this->defaultPayload(), $decoded);
        return $this->renderEditor(
            (int) $draft['id_draft'],
            ! empty($draft['id_kegiatan']) ? (int) $draft['id_kegiatan'] : null,
            (string) ($draft['judul_draft'] ?? ''),
            $payload
        );
    }

    /**
     * Endpoint AJAX: Tarik data kegiatan & seluruh SDM terplot menjadi struktur Draft SPT.
     */
    public function tarikKegiatan(int $idKegiatan)
    {
        $imported = $this->buildPayloadFromKegiatan($idKegiatan);
        if ($imported === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data kegiatan tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'status'      => 'ok',
            'judul_draft' => $imported['judul_draft'],
            'id_kegiatan' => $idKegiatan,
            'payload'     => $imported['payload'],
        ]);
    }

    /**
     * Endpoint AJAX: Tarik data kegiatan & SDM terplot untuk pengisian Lampiran & Diktum Draft SK.
     */
    public function tarikKegiatanSk(int $idKegiatan)
    {
        $imported = $this->buildSkSectionsFromKegiatan($idKegiatan);
        if ($imported === null) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data kegiatan tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'status'      => 'ok',
            'id_kegiatan' => $idKegiatan,
            'kegiatan'    => $imported['kegiatan'],
            'seksi_list'  => $imported['seksi_list'],
        ]);
    }

    /**
     * Simpan atau perbarui Draft SPT / SK (opsional langsung download Word jika tombol "Simpan & Word" diklik).
     */
    public function simpan()
    {
        $idDraft    = (int) ($this->request->getPost('id_draft') ?? 0);
        $idKegiatan = (int) ($this->request->getPost('id_kegiatan') ?? 0);
        $rawJson    = (string) ($this->request->getPost('payload_json') ?? '');
        $afterAct   = (string) ($this->request->getPost('after_action') ?? 'stay');

        $decoded = json_decode($rawJson, true);
        if (! is_array($decoded)) {
            return redirect()->back()->with('error', 'Format data draft surat tidak valid.');
        }

        $existingDraft = ($idDraft > 0) ? $this->draftModel->find($idDraft) : null;
        $isSk = (($decoded['jenis_dokumen'] ?? $this->request->getPost('jenis_dokumen') ?? ($existingDraft['jenis_dokumen'] ?? 'spt')) === 'sk');

        $baseDefaults = $isSk ? $this->defaultSkPayload() : $this->defaultPayload();
        $payload      = $this->sanitizePayloadForRole(array_merge($baseDefaults, $decoded), $existingDraft);
        $payload['jenis_dokumen'] = $isSk ? 'sk' : 'spt';

        $judulDraft = trim((string) ($this->request->getPost('judul_draft') ?? ''));
        if ($judulDraft === '') {
            if ($isSk) {
                $firstLineTentang = trim((string) strtok((string) ($payload['judul_tentang'] ?? ''), "\n"));
                $judulDraft = $firstLineTentang !== '' ? ('SK ' . $firstLineTentang) : 'Draft SK Kepala BGTK';
            } else {
                $judulDraft = trim((string) ($payload['subjudul_tabel'] ?? '')) ?: 'Draft Surat Tugas BGTK';
            }
        }

        $jumlahPetugas = $isSk ? $this->countSkEmployees($payload) : $this->countEmployees($payload);

        $record = [
            'id_kegiatan'    => $idKegiatan > 0 ? $idKegiatan : null,
            'jenis_dokumen'  => $isSk ? 'sk' : 'spt',
            'judul_draft'    => mb_substr($judulDraft, 0, 255),
            'nomor_surat'    => mb_substr(trim((string) ($payload['nomor_surat'] ?? '')), 0, 150) ?: null,
            'model_format'   => $isSk ? 'sk_keputusan' : (string) ($payload['model_format'] ?? 'tabel_lokus'),
            'gaya_isi'       => $isSk ? 'sk' : (string) ($payload['gaya_isi'] ?? 'blok'),
            'mode_srikandi'  => 0,
            'payload_json'   => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'jumlah_petugas' => $jumlahPetugas,
            'dibuat_oleh'    => mb_substr((string) (session()->get('nama') ?? session()->get('nip') ?? 'Admin'), 0, 120),
        ];

        $labelNaskah = $isSk ? 'Draft Surat Keputusan (SK)' : 'Draft Surat Tugas';
        if ($existingDraft) {
            $this->draftModel->update($idDraft, $record);
            $savedId = $idDraft;
            $msg = $labelNaskah . ' berhasil diperbarui.';
        } else {
            $this->draftModel->insert($record);
            $savedId = (int) $this->draftModel->getInsertID();
            $msg = $labelNaskah . ' baru berhasil disimpan.';
        }

        if ($afterAct === 'download') {
            return $this->streamDocxResponse($payload, $judulDraft);
        }

        return redirect()->to('/draft-surat/edit/' . $savedId)->with('success', $msg);
    }

    /**
     * Download langsung file Word (.docx) dari editor saat ini tanpa harus keluar halaman.
     */
    public function downloadPreview()
    {
        $idDraft    = (int) ($this->request->getPost('id_draft') ?? 0);
        $rawJson    = (string) ($this->request->getPost('payload_json') ?? '');
        $judulDraft = trim((string) ($this->request->getPost('judul_draft') ?? 'Draft_Naskah_BGTK'));

        $decoded = json_decode($rawJson, true);
        if (! is_array($decoded)) {
            return redirect()->back()->with('error', 'Gagal memproses data dokumen Word.');
        }

        $existingDraft = ($idDraft > 0) ? $this->draftModel->find($idDraft) : null;
        $isSk          = (($decoded['jenis_dokumen'] ?? ($existingDraft['jenis_dokumen'] ?? 'spt')) === 'sk');
        $baseDefaults  = $isSk ? $this->defaultSkPayload() : $this->defaultPayload();
        $payload       = $this->sanitizePayloadForRole(array_merge($baseDefaults, $decoded), $existingDraft);
        $payload['jenis_dokumen'] = $isSk ? 'sk' : 'spt';

        return $this->streamDocxResponse($payload, $judulDraft);
    }

    /**
     * Download file Word (.docx) dari Draft SPT atau SK yang sudah tersimpan.
     */
    public function download(int $idDraft)
    {
        $draft = $this->draftModel->find($idDraft);
        if (! $draft) {
            return redirect()->to('/draft-surat')->with('error', 'Draft surat tidak ditemukan.');
        }

        $decoded = json_decode((string) ($draft['payload_json'] ?? '{}'), true);
        $decoded = is_array($decoded) ? $decoded : [];
        $isSk    = $this->isSkDraft($draft, $decoded);

        $payload = array_merge($isSk ? $this->defaultSkPayload() : $this->defaultPayload(), $decoded);
        $payload['jenis_dokumen'] = $isSk ? 'sk' : 'spt';

        return $this->streamDocxResponse($payload, (string) ($draft['judul_draft'] ?? ($isSk ? 'Draft_SK_BGTK' : 'Draft_SPT_BGTK')));
    }

    /**
     * Duplikat draft SPT yang sudah ada.
     */
    public function duplikat(int $idDraft)
    {
        $draft = $this->draftModel->find($idDraft);
        if (! $draft) {
            return redirect()->to('/draft-surat')->with('error', 'Draft surat tidak ditemukan.');
        }

        unset($draft['id_draft'], $draft['created_at'], $draft['updated_at']);
        $draft['judul_draft'] = mb_substr($draft['judul_draft'] . ' (Salinan)', 0, 255);
        $draft['dibuat_oleh'] = mb_substr((string) (session()->get('nama') ?? session()->get('nip') ?? 'Admin'), 0, 120);

        $this->draftModel->insert($draft);
        $newId = (int) $this->draftModel->getInsertID();

        return redirect()->to('/draft-surat/edit/' . $newId)->with('success', 'Draft surat berhasil diduplikasi.');
    }

    /**
     * Hapus draft SPT.
     */
    public function hapus(int $idDraft)
    {
        if ($this->draftModel->find($idDraft)) {
            $this->draftModel->delete($idDraft);
            return redirect()->to('/draft-surat')->with('success', 'Draft surat berhasil dihapus.');
        }

        return redirect()->to('/draft-surat')->with('error', 'Draft surat tidak ditemukan.');
    }

    // ─────────────────────────────────────────────────────────────────────────────
    // INTERNAL HELPERS
    // ─────────────────────────────────────────────────────────────────────────────

    private function isSkDraft(?array $draftRow, array $decodedPayload): bool
    {
        if (($draftRow['jenis_dokumen'] ?? '') === 'sk' || ($draftRow['model_format'] ?? '') === 'sk_keputusan') {
            return true;
        }
        return ($decodedPayload['jenis_dokumen'] ?? '') === 'sk';
    }

    private function getMasterPegawaiList(): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT nip, nama, golongan, jabatan, status_pegawai, COALESCE(no_urut_rekap, 999) AS no_urut_rekap
            FROM pegawai
            ORDER BY COALESCE(no_urut_rekap, 999) ASC, id ASC
        ")->getResultArray();
    }

    private function getPejabatOptions(): array
    {
        return [
            [
                'label'   => 'Kepala BGTK — Hendra Apriawan, S.T. (Dengan Gelar, Tanpa NIP)',
                'jabatan' => 'Kepala,',
                'nama'    => 'Hendra Apriawan, S.T.',
                'nip'     => '',
            ],
            [
                'label'   => 'Kepala BGTK — Hendra Apriawan (Tanpa Gelar & Tanpa NIP)',
                'jabatan' => 'Kepala,',
                'nama'    => 'Hendra Apriawan',
                'nip'     => '',
            ],
            [
                'label'   => 'Kepala BGTK — Hendra Apriawan, S.T. (Dengan Gelar & NIP)',
                'jabatan' => 'Kepala,',
                'nama'    => 'Hendra Apriawan, S.T.',
                'nip'     => '198404092008011005',
            ],
            [
                'label'   => 'Plh. Kepala — Dr. Agus Supriyanto, S.T., M.T.',
                'jabatan' => 'Plh. Kepala,',
                'nama'    => 'Dr. Agus Supriyanto, S.T., M.T.',
                'nip'     => '197202232005011001',
            ],
        ];
    }

    private function renderEditor(?int $idDraft, ?int $idKegiatan, string $judulDraft, array $payload)
    {
        $pegawaiList    = $this->getMasterPegawaiList();
        $pejabatOptions = $this->getPejabatOptions();

        return view('draft_surat/editor', [
            'page_title'     => $idDraft ? 'Edit Draft Surat Tugas' : 'Buat Draft Surat Tugas Baru',
            'title_icon'     => 'fas fa-file-word',
            'role'           => session()->get('role'),
            'idDraft'        => $idDraft,
            'idKegiatan'     => $idKegiatan,
            'judulDraft'     => $judulDraft,
            'payload'        => $payload,
            'pegawaiList'    => $pegawaiList,
            'pejabatOptions' => $pejabatOptions,
        ]);
    }

    private function renderEditorSk(?int $idDraft, ?int $idKegiatan, string $judulDraft, array $payload)
    {
        $this->kegiatanModel->ensureSchema();
        $kegiatanRefList = $this->kegiatanModel
            ->select('id_kegiatan, tahun, kode_kegiatan, nama_kegiatan, tanggal_mulai, tanggal_selesai, tempat_lokus')
            ->orderBy('tahun', 'DESC')
            ->orderBy('CAST(kode_kegiatan AS UNSIGNED)', 'ASC')
            ->findAll();

        return view('draft_surat/editor_sk', [
            'page_title'      => $idDraft ? 'Edit Draft Surat Keputusan (SK)' : 'Buat Draft Surat Keputusan (SK) Baru',
            'title_icon'      => 'fas fa-gavel',
            'role'            => session()->get('role'),
            'idDraft'         => $idDraft,
            'idKegiatan'      => $idKegiatan,
            'judulDraft'      => $judulDraft,
            'payload'         => $payload,
            'pegawaiList'     => $this->getMasterPegawaiList(),
            'pejabatOptions'  => $this->getPejabatOptions(),
            'kegiatanRefList' => $kegiatanRefList,
            'bankMengingat'   => $this->getBankRegulasiMengingat(),
        ]);
    }

    private function streamDocxResponse(array $payload, string $judulDraft)
    {
        $isSk = (($payload['jenis_dokumen'] ?? 'spt') === 'sk');

        if ($isSk) {
            $generator = new SkDocxGenerator();
            $binary    = $generator->generate($payload);
            $prefix    = 'SK_';
            $fallback  = 'Draft_SK_BGTK';
        } else {
            $generator = new SptDocxGenerator();
            $binary    = $generator->generate($payload);
            $prefix    = 'SPT_';
            $fallback  = 'Draft_SPT_BGTK';
        }

        $nomorClean = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim((string) ($payload['nomor_surat'] ?? ''))) ?? '';
        $nomorClean = trim($nomorClean, '_');
        $judulClean = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim($judulDraft)) ?? $fallback;
        $judulClean = trim($judulClean, '_') ?: $fallback;
        $judulClean = mb_substr($judulClean, 0, 70);

        $fileName = $prefix
            . ($nomorClean !== '' && strpos($nomorClean, 'nomor_naskah') === false && ! preg_match('/^B7_12/i', $nomorClean) ? ($nomorClean . '_') : '')
            . $judulClean . '.docx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
            ->setHeader('Content-Length', (string) strlen($binary))
            ->setHeader('Cache-Control', 'private, max-age=0, must-revalidate')
            ->setBody($binary);
    }

    private function sanitizePayloadForRole(array $payload, ?array $existingDraft = null): array
    {
        $payload['mode_srikandi'] = false;

        $rawFont = trim((string) ($payload['font_family'] ?? 'Arial'));
        $payload['font_family'] = (stripos($rawFont, 'bookman') !== false) ? 'Bookman Old Style' : 'Arial';

        $clampMargin = static function ($val, float $def): float {
            if (! is_numeric($val)) {
                return $def;
            }
            return round(max(0.5, min(5.0, (float) $val)), 2);
        };
        $payload['margin_top']    = $clampMargin($payload['margin_top']    ?? 1.4, 1.4);
        $payload['margin_bottom'] = $clampMargin($payload['margin_bottom'] ?? 2.0, 2.0);
        $payload['margin_left']   = $clampMargin($payload['margin_left']   ?? 2.2, 2.2);
        $payload['margin_right']  = $clampMargin($payload['margin_right']  ?? 2.0, 2.0);

        $fallbackCols = ! empty($payload['tampil_kolom_tanggal']) ? 5 : 4;
        $jumlahKolom  = isset($payload['jumlah_kolom']) && is_numeric($payload['jumlah_kolom'])
            ? (int) $payload['jumlah_kolom']
            : $fallbackCols;
        $payload['jumlah_kolom'] = max(2, min(5, $jumlahKolom));
        $payload['tampil_kolom_tanggal'] = ($payload['jumlah_kolom'] >= 5);

        if (($payload['jenis_dokumen'] ?? 'spt') === 'sk') {
            $payload['penomoran_menimbang'] = (($payload['penomoran_menimbang'] ?? 'huruf') === 'angka') ? 'angka' : 'huruf';
            $payload['penomoran_mengingat'] = (($payload['penomoran_mengingat'] ?? 'huruf') === 'angka') ? 'angka' : 'huruf';

            if (isset($payload['lampiran_list']) && is_array($payload['lampiran_list'])) {
                foreach ($payload['lampiran_list'] as &$lamp) {
                    if (! is_array($lamp) || ! isset($lamp['seksi_list']) || ! is_array($lamp['seksi_list'])) {
                        continue;
                    }
                    foreach ($lamp['seksi_list'] as &$sec) {
                        if (! is_array($sec) || ($sec['tipe'] ?? '') !== 'gambar') {
                            continue;
                        }
                        $sec['lebar_cm'] = is_numeric($sec['lebar_cm'] ?? null)
                            ? round(max(3.0, min(18.0, (float) $sec['lebar_cm'])), 2)
                            : 16.0;
                        $align = strtolower(trim((string) ($sec['perataan'] ?? 'center')));
                        $sec['perataan'] = in_array($align, ['left', 'center', 'right'], true) ? $align : 'center';
                        $rawUri = trim((string) ($sec['gambar_data_uri'] ?? ''));
                        if ($rawUri !== '' && ! preg_match('#^data:image/(png|jpe?g|webp);base64,[A-Za-z0-9+/=\s]+$#i', $rawUri)) {
                            $sec['gambar_data_uri'] = '';
                        }
                    }
                    unset($sec);
                }
                unset($lamp);
            }
        } else {
            unset($payload['pakai_dasar'], $payload['dasar_list']);
        }

        // Hanya super_admin yang diizinkan mengunggah / mengubah gambar TTD
        if (session()->get('role') !== 'super_admin') {
            $prevTtd    = '';
            $prevHeight = 1.8;
            if ($existingDraft !== null) {
                $prevDecoded = json_decode((string) ($existingDraft['payload_json'] ?? '{}'), true);
                if (is_array($prevDecoded)) {
                    $prevTtd    = (string) ($prevDecoded['ttd_data_uri'] ?? '');
                    $prevHeight = is_numeric($prevDecoded['ttd_height_cm'] ?? null) ? (float) $prevDecoded['ttd_height_cm'] : 1.8;
                }
            }
            $payload['ttd_data_uri']  = $prevTtd;
            $payload['ttd_height_cm'] = $prevHeight;
        } else {
            $payload['ttd_height_cm'] = is_numeric($payload['ttd_height_cm'] ?? null)
                ? round(max(1.0, min(4.0, (float) $payload['ttd_height_cm'])), 2)
                : 1.8;
        }

        return $payload;
    }

    private function defaultPayload(): array
    {
        return [
            'font_family'               => 'Arial',
            'margin_top'                => 1.4,
            'margin_bottom'             => 2.0,
            'margin_left'               => 2.2,
            'margin_right'              => 2.0,
            'pakai_kop'                 => true,
            'mode_srikandi'             => false,
            'ttd_data_uri'              => '',
            'ttd_height_cm'             => 1.8,
            'nomor_surat'               => '/B7.12/GT.03.00/' . date('Y'),
            'gaya_pembuka'              => 'langsung',
            'kalimat_pembuka'           => 'Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung menugasi:',
            'model_format'              => 'tabel_lokus',
            'jumlah_kolom'              => 4,
            'subjudul_tabel'            => '',
            'merge_lokasi'              => true,
            'tampil_kolom_tanggal'      => false,
            'tampil_nip_golongan'       => true,
            'selalu_tampil_judul_seksi' => true,
            'header_no'                 => 'No',
            'header_nama'               => 'Nama/NIP/Golongan',
            'header_jabatan'            => 'Jabatan',
            'header_lokasi'             => 'Kab/Kota (Lokasi)',
            'header_tanggal'            => 'Tanggal Kegiatan',
            'header_keterangan'         => 'Keterangan',
            'header_kolom5'             => 'Keterangan 2',
            'teks_kepada_lampiran'      => 'Pegawai yang namanya tercantum dalam lampiran surat tugas ini,',
            'judul_lampiran'            => 'DAFTAR NAMA PETUGAS KEGIATAN',
            'jenis_tabel_lampiran'      => 'tabel_seksi',
            'seksi'                     => [
                [
                    'judul_seksi'      => 'A. DAFTAR PETUGAS',
                    'kolom_jabatan'    => 'Jabatan',
                    'kolom_keterangan' => 'Keterangan',
                    'items'            => [],
                ],
            ],
            'gaya_isi'                  => 'blok',
            'uraian_tugas'              => 'untuk melaksanakan kegiatan yang akan dilaksanakan pada:',
            'hari_tanggal'              => '',
            'pembukaan'                 => '',
            'pukul'                     => '08.00 WIB s.d. selesai',
            'tempat_kegiatan'           => '',
            'alamat_kegiatan'           => '',
            'kalimat_penutup'           => 'Surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab dan yang bersangkutan diharapkan membuat laporan.',
            'kota_penetapan'            => '',
            'tanggal_surat_teks'        => $this->formatTanggalIndo(date('Y-m-d')),
            'jabatan_penandatangan'     => 'Kepala,',
            'nama_penandatangan'        => 'Hendra Apriawan',
            'nip_penandatangan'         => '',
            'tembusan_list'             => [
                'Kepala Subbagian Umum Balai GTK Provinsi Lampung',
            ],
        ];
    }

    /**
     * Konversi otomatis data kegiatan + penugasan_sdm menjadi draft SPT siap cetak.
     */
    private function buildPayloadFromKegiatan(int $idKegiatan): ?array
    {
        $keg = $this->kegiatanModel->find($idKegiatan);
        if (! $keg) {
            return null;
        }

        $db = \Config\Database::connect();
        $rows = $db->query("
            SELECT
                ps.*,
                COALESCE(p.nama, ps.nama_pegawai) AS nama_resmi,
                COALESCE(p.golongan, '') AS golongan_resmi,
                COALESCE(p.jabatan, '') AS jabatan_resmi,
                COALESCE(p.no_urut_rekap, 999) AS no_urut_rekap
            FROM penugasan_sdm ps
            LEFT JOIN pegawai p ON p.nip = ps.nip
            WHERE ps.id_kegiatan = ?
            ORDER BY
                ps.kab_kota_lokus ASC,
                ps.detail_lokus ASC,
                COALESCE(p.no_urut_rekap, 999) ASC,
                ps.id_penugasan ASC
        ", [$idKegiatan])->getResultArray();

        $payload = $this->defaultPayload();

        // Cek apakah catatan_ket memiliki nomor ST (misal: ST No. 0906/B7.12/GT.03.00/2026)
        $catatan = trim((string) ($keg['catatan_ket'] ?? ''));
        if (preg_match('/(\d{3,4}\/B7\.12\/[A-Z0-9.]+\/\d{4})/i', $catatan, $mNo)) {
            $payload['nomor_surat'] = $mNo[1];
        }

        $namaKeg = trim((string) ($keg['nama_kegiatan'] ?? 'Kegiatan BGTK Provinsi Lampung'));
        $tgl1    = (string) ($keg['tanggal_mulai'] ?? '');
        $tgl2    = (string) ($keg['tanggal_selesai'] ?? '');
        $lokus   = trim((string) ($keg['tempat_lokus'] ?? ''));

        // Hitung distribusi kategori peran untuk menentukan format tabel terbaik
        $cntDinasLuar = 0;
        $distinctDates = [];
        foreach ($rows as $r) {
            if (($r['kategori_peran'] ?? '') === 'Dinas Luar') {
                $cntDinasLuar++;
            }
            $dKey = ($r['tanggal_mulai_tugas'] ?? '') . '_' . ($r['tanggal_selesai_tugas'] ?? '');
            $distinctDates[$dKey] = true;
        }

        $isDinasLuarMode = ($cntDinasLuar > 0 && $cntDinasLuar >= (count($rows) / 2));

        if ($isDinasLuarMode) {
            $payload['model_format']         = 'tabel_lokus';
            $payload['header_nama']          = 'Nama/NIP/Golongan';
            $payload['header_lokasi']        = 'Kab/Kota (Lokasi)';
            $payload['merge_lokasi']         = true;
            $payload['tampil_kolom_tanggal'] = (count($distinctDates) > 1);
            $payload['subjudul_tabel']       = 'DAFTAR PETUGAS BGTK PROVINSI LAMPUNG';

            $items = [];
            foreach ($rows as $r) {
                $kab = trim((string) ($r['kab_kota_lokus'] ?? ''));
                $det = trim((string) ($r['detail_lokus'] ?? ''));
                $kabFormatted = $this->formatNamaKabupaten($kab);

                if ($det !== '' && strcasecmp($det, $kab) !== 0 && stripos($det, 'Sasaran Monev:') === false) {
                    $lokasiCell = $kabFormatted !== '' ? ($kabFormatted . "\n(" . $det . ')') : $det;
                } else {
                    $lokasiCell = $kabFormatted !== '' ? $kabFormatted : $det;
                }

                $items[] = [
                    'nip'      => (string) ($r['nip'] ?? ''),
                    'nama'     => (string) ($r['nama_resmi'] ?? ''),
                    'golongan' => (string) ($r['golongan_resmi'] ?? ''),
                    'jabatan'  => (string) ($r['jabatan_resmi'] ?? ''),
                    'peran'    => (string) ($r['peran_detail'] ?? 'Petugas'),
                    'lokasi'   => $lokasiCell,
                    'tanggal'  => $this->formatRentangRingkas((string) ($r['tanggal_mulai_tugas'] ?? ''), (string) ($r['tanggal_selesai_tugas'] ?? '')),
                    'instansi' => 'BGTK Provinsi Lampung',
                ];
            }

            $payload['seksi'] = [[
                'judul_seksi'      => 'A. DAFTAR PETUGAS',
                'kolom_jabatan'    => 'Jabatan',
                'kolom_keterangan' => 'Keterangan',
                'items'            => $items,
            ]];

            if ($payload['tampil_kolom_tanggal']) {
                $payload['gaya_isi']         = 'blok';
                $payload['uraian_tugas']     = 'untuk melaksanakan kegiatan ' . $namaKeg . ' yang akan dilaksanakan pada:';
                $payload['hari_tanggal']     = '(terlampir pada tabel di atas)';
                $payload['tempat_kegiatan']  = 'Lokasi di masing-masing Kabupaten/Kota sebagaimana tersebut di atas';
            } else {
                $payload['gaya_isi']        = 'naratif';
                $rentangHari                = $this->formatRentangHariTanggalIndo($tgl1, $tgl2);
                $payload['uraian_tugas']    = 'untuk melaksanakan kegiatan ' . $namaKeg
                    . ($rentangHari !== '' ? (' yang dilaksanakan pada hari ' . $rentangHari) : '')
                    . ' di kabupaten/kota dan lokasi sebagaimana tersebut di atas.';
                $payload['hari_tanggal']    = $rentangHari;
                $payload['tempat_kegiatan'] = $lokus !== '' ? $lokus : 'Kabupaten/Kota lokasi penugasan';
            }
        } else {
            // Mode Kepanitiaan / Kegiatan Hotel / UPT (A. PANITIA, B. FASILITATOR, C. PESERTA)
            $payload['model_format'] = (count($rows) > 0 && count($rows) <= 2) ? 'perorangan' : 'tabel_seksi';
            $payload['header_nama']  = 'Nama';

            $groups = [
                'PANITIA'     => [],
                'FASILITATOR' => [],
                'PESERTA'     => [],
            ];

            // Urutkan berdasarkan no_urut_rekap
            usort($rows, static fn($a, $b) => ((int) $a['no_urut_rekap']) <=> ((int) $b['no_urut_rekap']));

            foreach ($rows as $r) {
                $kat = (string) ($r['kategori_peran'] ?? '');
                $peran = trim((string) ($r['peran_detail'] ?? ''));
                $item = [
                    'nip'      => (string) ($r['nip'] ?? ''),
                    'nama'     => (string) ($r['nama_resmi'] ?? ''),
                    'golongan' => (string) ($r['golongan_resmi'] ?? ''),
                    'jabatan'  => (string) ($r['jabatan_resmi'] ?? ''),
                    'peran'    => $this->bersihkanLabelPeran($peran, $kat),
                    'lokasi'   => trim((string) ($r['detail_lokus'] ?? $lokus)),
                    'tanggal'  => $this->formatRentangRingkas((string) ($r['tanggal_mulai_tugas'] ?? ''), (string) ($r['tanggal_selesai_tugas'] ?? '')),
                    'instansi' => 'BGTK Provinsi Lampung',
                ];

                if (in_array($kat, ['Panitia Hotel', 'Panitia UPT'], true)) {
                    $groups['PANITIA'][] = $item;
                } elseif ($kat === 'Fasilitator') {
                    $groups['FASILITATOR'][] = $item;
                } else {
                    $groups['PESERTA'][] = $item;
                }
            }

            $letters = ['A', 'B', 'C', 'D'];
            $lIdx = 0;
            $seksiBuilt = [];
            foreach ($groups as $gName => $gItems) {
                if (empty($gItems)) {
                    continue;
                }
                $prefix = $letters[$lIdx++] ?? '';
                $seksiBuilt[] = [
                    'judul_seksi'      => $prefix . '. ' . $gName,
                    'kolom_jabatan'    => 'Jabatan',
                    'kolom_keterangan' => 'Keterangan',
                    'items'            => $gItems,
                ];
            }

            if (empty($seksiBuilt)) {
                $seksiBuilt[] = [
                    'judul_seksi'      => 'A. DAFTAR PETUGAS',
                    'kolom_jabatan'    => 'Jabatan',
                    'kolom_keterangan' => 'Keterangan',
                    'items'            => [],
                ];
            }

            $payload['selalu_tampil_judul_seksi'] = (count($seksiBuilt) > 1);
            $payload['seksi']           = $seksiBuilt;
            $payload['gaya_isi']        = 'blok';
            $payload['uraian_tugas']    = 'untuk melaksanakan kegiatan ' . $namaKeg . ' yang akan dilaksanakan pada:';
            $payload['hari_tanggal']    = $this->formatRentangHariTanggalIndo($tgl1, $tgl2);
            $payload['tempat_kegiatan'] = $lokus;
        }

        // Tanggal surat default = H-1 dari tanggal mulai kegiatan (atau hari ini jika kosong)
        if ($tgl1 !== '' && strtotime($tgl1) !== false) {
            $tglSuratTs = strtotime($tgl1 . ' -1 day');
            $payload['tanggal_surat_teks'] = $this->formatTanggalIndo(date('Y-m-d', $tglSuratTs));
        }

        return [
            'judul_draft' => 'Kode ' . ($keg['kode_kegiatan'] ?? '') . ' - ' . $namaKeg,
            'payload'     => $payload,
        ];
    }

    private function bersihkanLabelPeran(string $peran, string $kategori): string
    {
        if (stripos($peran, 'PJ') !== false || stripos($peran, 'Penanggung') !== false) {
            return 'Penanggung Jawab';
        }
        if (stripos($peran, 'Ketua') !== false) {
            return 'Ketua';
        }
        if (stripos($peran, 'Sekretaris') !== false) {
            return 'Sekretaris';
        }
        if (in_array($kategori, ['Panitia Hotel', 'Panitia UPT'], true)) {
            return ($peran !== '' && stripos($peran, 'Panitia') === false) ? $peran : 'Panitia';
        }
        if ($kategori === 'Fasilitator') {
            return 'Fasilitator';
        }
        return 'Peserta';
    }

    private function formatNamaKabupaten(string $kab): string
    {
        if ($kab === '') {
            return '';
        }
        if (stripos($kab, 'Kota ') === 0 || stripos($kab, 'Kab.') === 0 || stripos($kab, 'Kabupaten') === 0 || stripos($kab, 'Provinsi') === 0) {
            return $kab;
        }
        return 'Kab. ' . $kab;
    }

    private function countEmployees(array $payload): int
    {
        $total = 0;
        foreach (($payload['seksi'] ?? []) as $sec) {
            foreach (($sec['items'] ?? []) as $it) {
                if (trim((string) ($it['nama'] ?? '')) !== '') {
                    $total++;
                }
            }
        }
        return $total;
    }

    private function countSkEmployees(array $payload): int
    {
        $total = 0;
        foreach (($payload['lampiran_list'] ?? []) as $lamp) {
            if (! is_array($lamp)) {
                continue;
            }
            foreach (($lamp['seksi_list'] ?? []) as $sec) {
                if (! is_array($sec) || (($sec['tipe'] ?? 'sdm') !== 'sdm')) {
                    continue;
                }
                foreach (($sec['items'] ?? []) as $it) {
                    if (is_array($it) && trim((string) ($it['nama'] ?? '')) !== '') {
                        $total++;
                    }
                }
            }
        }
        return $total;
    }

    /**
     * Bank regulasi standar konsiderans "Mengingat:" sesuai dokumen SK BGTK Provinsi Lampung.
     */
    private function getBankRegulasiMengingat(): array
    {
        $yr = date('Y');
        return [
            [
                'kode'  => 'UU 20/2003 (Sisdiknas)',
                'teks'  => 'Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional (Lembaran Negara Republik Indonesia Tahun 2003 Nomor 78, Tambahan Lembaran Negara Republik Indonesia Nomor 4301);',
            ],
            [
                'kode'  => 'UU 14/2005 (Guru dan Dosen)',
                'teks'  => 'Undang-Undang Nomor 14 Tahun 2005 tentang Guru dan Dosen (Lembaran Negara Republik Indonesia Tahun 2005 Nomor 157, Tambahan Lembaran Negara Republik Indonesia Nomor 4586);',
            ],
            [
                'kode'  => 'PP 74/2008 jo. PP 19/2017 (Guru)',
                'teks'  => 'Peraturan Pemerintah Nomor 74 Tahun 2008 tentang Guru (Lembaran Negara Tahun 2008 Nomor 194, Tambahan Lembaran Negara Republik Indonesia Nomor 4941) sebagaimana telah diubah dengan Peraturan Pemerintah Nomor 19 Tahun 2017 tentang Perubahan Atas Peraturan Pemerintah Nomor 74 Tahun 2008 tentang Guru (Lembaran Negara Tahun 2017 Nomor 107, Tambahan Lembaran Negara Republik Indonesia Nomor 6058);',
            ],
            [
                'kode'  => 'Perpres 6/2026 jo. 188/2024 (Kemendikdasmen)',
                'teks'  => 'Peraturan Presiden Nomor 6 Tahun 2026 tentang Perubahan Atas Peraturan Presiden Nomor 188 Tahun 2024 tentang Kementerian Pendidikan Dasar dan Menengah;',
            ],
            [
                'kode'  => 'Permendikbud 20/2018 (PPK)',
                'teks'  => 'Peraturan Menteri Pendidikan dan Kebudayaan Nomor 20 Tahun 2018 tentang Penguatan Pendidikan Karakter Pada Satuan Pendidikan Formal (Berita Negara Republik Indonesia Tahun 2018 Nomor 782);',
            ],
            [
                'kode'  => 'Permendikbudristek 48/2023 (Akomodasi Layak)',
                'teks'  => 'Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Nomor 48 Tahun 2023 tentang Akomodasi yang Layak untuk Peserta Didik Penyandang Disabilitas pada Satuan Pendidikan Anak Usia Dini Formal, Pendidikan Dasar, Pendidikan Menengah, dan Pendidikan Tinggi (Berita Negara Republik Indonesia Tahun 2023 Nomor 612);',
            ],
            [
                'kode'  => 'Permendikdasmen 1/2024 (OTK Kemendikdasmen)',
                'teks'  => 'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 1 Tahun 2024 tentang Organisasi dan Tata Kerja Kementerian Pendidikan Dasar dan Pendidikan Menengah (Berita Negara Republik Indonesia Tahun 2024 Nomor 1050);',
            ],
            [
                'kode'  => 'Permendikdasmen 5/2025 (OTK UPT BGTK)',
                'teks'  => 'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 5 Tahun 2025 tentang Organisasi dan Tata Kerja Unit Pelaksana Teknis Balai Guru dan Tenaga Kependidikan (Berita Negara Republik Indonesia Tahun 2025 Nomor 283);',
            ],
            [
                'kode'  => 'Permendikdasmen 11/2025 (Beban Kerja Guru)',
                'teks'  => 'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 11 Tahun 2025 tentang Pemenuhan Beban Kerja Guru (Berita Negara Republik Indonesia Tahun 2025 Nomor 463);',
            ],
            [
                'kode'  => 'Permendikdasmen 6/2026 (Budaya Sekolah Aman)',
                'teks'  => 'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 6 Tahun 2026 tentang Budaya Sekolah Aman dan Nyaman;',
            ],
            [
                'kode'  => 'Template Kepdirjen GTK (Petunjuk Teknis)',
                'teks'  => 'Keputusan Direktur Jenderal Guru, Tenaga Kependidikan, dan Pendidikan Guru Kementerian Pendidikan Dasar dan Menengah Nomor .../B/HK.03.01/2025 tentang Petunjuk Teknis ...;',
            ],
            [
                'kode'  => "DIPA BGTK Lampung TA {$yr}",
                'teks'  => "DIPA Balai Guru dan Tenaga Kependidikan Provinsi Lampung Tahun Anggaran {$yr}.",
            ],
            [
                'kode'  => "DPA Disdikbud Kab/Kota TA {$yr}",
                'teks'  => "DPA Dinas Pendidikan dan Kebudayaan Kabupaten/Kota ... Tahun Anggaran {$yr}.",
            ],
        ];
    }

    /**
     * Payload bawaan untuk pembuatan Draft Surat Keputusan (SK) Kepala BGTK Provinsi Lampung.
     */
    private function defaultSkPayload(string $preset = 'pelatihan'): array
    {
        $yr = date('Y');

        $lampiranPelatihan = [
            [
                'label_lampiran' => 'Lampiran I',
                'judul_lampiran' => '',
                'seksi_list'     => [
                    [
                        'tipe'        => 'struktur_program',
                        'judul_seksi' => 'A. Struktur Program :',
                        'mode_jp'     => '1_jp',
                        'header_1'    => 'No.',
                        'header_2'    => 'Materi',
                        'header_3'    => 'JP',
                        'header_4'    => 'Luring (JP)',
                        'header_5'    => 'Total (JP)',
                        'rows'        => [
                            ['no' => '1', 'materi' => 'Kebijakan Kemendikdasmen & Orientasi Program', 'jp1' => '1', 'jp2' => '0', 'is_group' => false],
                            ['no' => '2', 'materi' => 'Materi Pokok & Praktik Pembelajaran',          'jp1' => '2', 'jp2' => '0', 'is_group' => false],
                            ['no' => '3', 'materi' => 'Refleksi dan Rencana Tindak Lanjut',           'jp1' => '1', 'jp2' => '0', 'is_group' => false],
                        ],
                    ],
                    [
                        'tipe'         => 'jadwal',
                        'judul_seksi'  => 'B. Jadwal Kegiatan :',
                        'jumlah_kolom' => 3,
                        'header_1'     => 'No',
                        'header_2'     => 'Waktu',
                        'header_3'     => 'Materi',
                        'header_4'     => 'Narasumber',
                        'rows'         => [
                            ['kol1' => '1', 'kol2' => '08.00 - 08.45', 'kol3' => 'Pembukaan & Kebijakan Program', 'kol4' => '', 'is_banner' => false],
                            ['kol1' => '2', 'kol2' => '08.45 - 10.15', 'kol3' => 'Materi Pokok & Diskusi Kelompok', 'kol4' => '', 'is_banner' => false],
                            ['kol1' => '',  'kol2' => '10.15 - 10.30', 'kol3' => 'Coffee Break / Istirahat', 'kol4' => '', 'is_banner' => false],
                            ['kol1' => '3', 'kol2' => '10.30 - 12.00', 'kol3' => 'Refleksi dan Penyusunan RTL', 'kol4' => '', 'is_banner' => false],
                        ],
                    ],
                ],
            ],
            [
                'label_lampiran' => 'Lampiran II',
                'judul_lampiran' => "TIM PANITIA, FASILITATOR DAN PESERTA KEGIATAN\nTAHUN {$yr}",
                'seksi_list'     => [
                    [
                        'tipe'                => 'sdm',
                        'judul_seksi'         => 'A. TIM PANITIA / PENDAMPING BGTK LAMPUNG',
                        'jumlah_kolom'        => 4,
                        'tampil_nip_golongan' => true,
                        'merge_kolom4'        => true,
                        'header_1'            => 'NO',
                        'header_2'            => 'NAMA/NIP/GOLONGAN',
                        'header_3'            => 'JABATAN',
                        'header_4'            => 'KETERANGAN',
                        'header_5'            => 'LOKASI',
                        'items'               => [],
                    ],
                    [
                        'tipe'                => 'sdm',
                        'judul_seksi'         => 'B. FASILITATOR / NARASUMBER',
                        'jumlah_kolom'        => 4,
                        'tampil_nip_golongan' => false,
                        'merge_kolom4'        => false,
                        'header_1'            => 'NO',
                        'header_2'            => 'NAMA',
                        'header_3'            => 'INSTANSI',
                        'header_4'            => 'JABATAN DALAM KEGIATAN',
                        'header_5'            => 'KELAS',
                        'items'               => [],
                    ],
                    [
                        'tipe'                => 'sdm',
                        'judul_seksi'         => 'C. PESERTA',
                        'jumlah_kolom'        => 4,
                        'tampil_nip_golongan' => false,
                        'merge_kolom4'        => false,
                        'header_1'            => 'NO',
                        'header_2'            => 'NAMA PESERTA',
                        'header_3'            => 'ASAL SEKOLAH / INSTANSI',
                        'header_4'            => 'KABUPATEN / KELAS',
                        'header_5'            => 'KETERANGAN',
                        'items'               => [],
                    ],
                ],
            ],
        ];

        $lampiranTim = [
            [
                'label_lampiran' => 'Lampiran I',
                'judul_lampiran' => "SUSUNAN TIM KERJA / KEPANITIAAN KEGIATAN\nBALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG TAHUN {$yr}",
                'seksi_list'     => [
                    [
                        'tipe'                => 'sdm',
                        'judul_seksi'         => 'A. SUSUNAN TIM / PANITIA',
                        'jumlah_kolom'        => 4,
                        'tampil_nip_golongan' => true,
                        'merge_kolom4'        => false,
                        'header_1'            => 'NO',
                        'header_2'            => 'NAMA/NIP/GOLONGAN',
                        'header_3'            => 'JABATAN',
                        'header_4'            => 'JABATAN DALAM TIM',
                        'header_5'            => 'KETERANGAN',
                        'items'               => [],
                    ],
                ],
            ],
        ];

        $isTimPreset = ($preset === 'tim');

        return [
            'jenis_dokumen'         => 'sk',
            'font_family'           => 'Arial',
            'margin_top'            => 1.4,
            'margin_bottom'         => 2.0,
            'margin_left'           => 2.2,
            'margin_right'          => 2.0,
            'pakai_kop'             => true,
            'mode_srikandi'         => false,
            'ttd_data_uri'          => '',
            'ttd_height_cm'         => 1.8,
            'jabatan_pembentuk'     => 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG',
            'nomor_surat'           => '/B7.12/GT.03.00/' . $yr,
            'judul_tentang'         => $isTimPreset
                ? "PENETAPAN TIM PELAKSANA KEGIATAN ...\nBALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG\nTAHUN {$yr}"
                : "PENETAPAN TIM PANITIA, FASILITATOR DAN PESERTA\nKEGIATAN ...\nTAHUN {$yr}",
            'penomoran_menimbang'   => 'huruf',
            'penomoran_mengingat'   => 'huruf',
            'menimbang_list'        => [
                'bahwa dalam rangka meningkatkan kompetensi pendidik dan tenaga kependidikan di Provinsi Lampung, Balai Guru dan Tenaga Kependidikan Provinsi Lampung akan menyelenggarakan kegiatan ...;',
                'bahwa Balai Guru dan Tenaga Kependidikan Provinsi Lampung ditetapkan sebagai Unit Pelaksana Teknis (UPT) yang melaksanakan pengembangan dan pemberdayaan bagi guru, kepala sekolah, pendidik lainnya, dan tenaga kependidikan;',
                "bahwa berdasarkan pertimbangan sebagaimana dimaksud pada huruf a dan b, perlu menetapkan Keputusan Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung tentang Penetapan Tim Panitia, Fasilitator dan Peserta Kegiatan ... Tahun {$yr}.",
            ],
            'mengingat_list'        => [
                'Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional (Lembaran Negara Republik Indonesia Tahun 2003 Nomor 78, Tambahan Lembaran Negara Republik Indonesia Nomor 4301);',
                'Undang-Undang Nomor 14 Tahun 2005 tentang Guru dan Dosen (Lembaran Negara Republik Indonesia Tahun 2005 Nomor 157, Tambahan Lembaran Negara Republik Indonesia Nomor 4586);',
                'Peraturan Pemerintah Nomor 74 Tahun 2008 tentang Guru (Lembaran Negara Tahun 2008 Nomor 194, Tambahan Lembaran Negara Republik Indonesia Nomor 4941) sebagaimana telah diubah dengan Peraturan Pemerintah Nomor 19 Tahun 2017 tentang Perubahan Atas Peraturan Pemerintah Nomor 74 Tahun 2008 tentang Guru (Lembaran Negara Tahun 2017 Nomor 107, Tambahan Lembaran Negara Republik Indonesia Nomor 6058);',
                'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 1 Tahun 2024 tentang Organisasi dan Tata Kerja Kementerian Pendidikan Dasar dan Pendidikan Menengah (Berita Negara Republik Indonesia Tahun 2024 Nomor 1050);',
                'Peraturan Menteri Pendidikan Dasar dan Menengah Nomor 5 Tahun 2025 tentang Organisasi dan Tata Kerja Unit Pelaksana Teknis Balai Guru dan Tenaga Kependidikan (Berita Negara Republik Indonesia Tahun 2025 Nomor 283);',
                "DIPA Balai Guru dan Tenaga Kependidikan Provinsi Lampung Tahun Anggaran {$yr}.",
            ],
            'menetapkan_teks'       => 'KEPUTUSAN KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG',
            'bold_label_diktum'     => false,
            'diktum_list'           => [
                [
                    'label' => 'Pertama',
                    'isi'   => "Menetapkan **Tim Panitia, Fasilitator dan Peserta Kegiatan ... Tahun {$yr}** seperti yang tercantum namanya pada lampiran Keputusan ini;",
                ],
                [
                    'label' => 'Kedua',
                    'isi'   => "Pelaksanaan kegiatan sebagaimana dimaksud pada diktum Pertama akan dilaksanakan pada tanggal ... Tahun {$yr} di ...;",
                ],
                [
                    'label' => 'Ketiga',
                    'isi'   => "Semua biaya yang timbul akibat dikeluarkannya keputusan ini dibebankan kepada DIPA Balai Guru dan Tenaga Kependidikan (BGTK) Provinsi Lampung Tahun Anggaran {$yr} yang relevan;",
                ],
                [
                    'label' => 'Keempat',
                    'isi'   => 'Keputusan ini mulai berlaku sejak tanggal ditetapkan sampai dengan adanya keputusan baru dari Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung. Jika di kemudian hari ternyata terdapat kekeliruan dalam keputusan ini akan diadakan perbaikan sebagaimana mestinya.',
                ],
            ],
            'tempat_penetapan'      => 'Bandar Lampung',
            'tanggal_surat_teks'    => $this->formatTanggalIndo(date('Y-m-d')),
            'jabatan_penandatangan' => 'Kepala,',
            'nama_penandatangan'    => 'Hendra Apriawan, S.T.',
            'nip_penandatangan'     => '',
            'tembusan_list'         => [
                'Kepala Subbagian Umum Balai GTK Provinsi Lampung',
            ],
            'lampiran_list'         => $isTimPreset ? $lampiranTim : $lampiranPelatihan,
        ];
    }

    /**
     * Ekstrak data SDM kegiatan dari Kode & SDM menjadi seksi-seksi tabel Lampiran SK.
     */
    private function buildSkSectionsFromKegiatan(int $idKegiatan): ?array
    {
        $keg = $this->kegiatanModel->find($idKegiatan);
        if (! $keg) {
            return null;
        }

        $db = \Config\Database::connect();
        $rows = $db->query("
            SELECT
                ps.*,
                COALESCE(p.nama, ps.nama_pegawai) AS nama_resmi,
                COALESCE(p.golongan, '') AS golongan_resmi,
                COALESCE(p.jabatan, '') AS jabatan_resmi,
                COALESCE(p.no_urut_rekap, 999) AS no_urut_rekap
            FROM penugasan_sdm ps
            LEFT JOIN pegawai p ON p.nip = ps.nip
            WHERE ps.id_kegiatan = ?
            ORDER BY
                ps.kab_kota_lokus ASC,
                ps.detail_lokus ASC,
                COALESCE(p.no_urut_rekap, 999) ASC,
                ps.id_penugasan ASC
        ", [$idKegiatan])->getResultArray();

        $namaKeg     = trim((string) ($keg['nama_kegiatan'] ?? 'Kegiatan BGTK Provinsi Lampung'));
        $tgl1        = (string) ($keg['tanggal_mulai'] ?? '');
        $tgl2        = (string) ($keg['tanggal_selesai'] ?? '');
        $lokus       = trim((string) ($keg['tempat_lokus'] ?? ''));
        $rentangHari = $this->formatRentangHariTanggalIndo($tgl1, $tgl2);

        $cntDL = 0;
        foreach ($rows as $r) {
            if (($r['kategori_peran'] ?? '') === 'Dinas Luar') {
                $cntDL++;
            }
        }

        $seksiBuilt = [];
        if ($cntDL > 0 && $cntDL >= (count($rows) / 2)) {
            $items = [];
            foreach ($rows as $r) {
                $kab = $this->formatNamaKabupaten(trim((string) ($r['kab_kota_lokus'] ?? '')));
                $det = trim((string) ($r['detail_lokus'] ?? ''));
                $lokCell = ($det !== '' && strcasecmp($det, $kab) !== 0 && stripos($det, 'Sasaran Monev:') === false)
                    ? ($kab !== '' ? ($kab . "\n(" . $det . ')') : $det)
                    : ($kab !== '' ? $kab : $det);

                $items[] = [
                    'nip'      => (string) ($r['nip'] ?? ''),
                    'nama'     => (string) ($r['nama_resmi'] ?? ''),
                    'golongan' => (string) ($r['golongan_resmi'] ?? ''),
                    'kolom3'   => (string) ($r['jabatan_resmi'] ?? ''),
                    'kolom4'   => $lokCell,
                    'kolom5'   => $this->formatRentangRingkas((string) ($r['tanggal_mulai_tugas'] ?? ''), (string) ($r['tanggal_selesai_tugas'] ?? '')),
                ];
            }

            $seksiBuilt[] = [
                'tipe'                => 'sdm',
                'judul_seksi'         => 'A. TIM PETUGAS / PENDAMPING BGTK LAMPUNG',
                'jumlah_kolom'        => 4,
                'tampil_nip_golongan' => true,
                'merge_kolom4'        => true,
                'header_1'            => 'NO',
                'header_2'            => 'NAMA/NIP/GOLONGAN',
                'header_3'            => 'JABATAN',
                'header_4'            => 'KETERANGAN / LOKUS',
                'header_5'            => 'TANGGAL',
                'items'               => $items,
            ];
        } else {
            usort($rows, static fn($a, $b) => ((int) $a['no_urut_rekap']) <=> ((int) $b['no_urut_rekap']));
            $groups = ['PANITIA BGTK LAMPUNG' => [], 'FASILITATOR' => [], 'PESERTA' => []];
            foreach ($rows as $r) {
                $kat = (string) ($r['kategori_peran'] ?? '');
                $peran = $this->bersihkanLabelPeran(trim((string) ($r['peran_detail'] ?? '')), $kat);
                $it = [
                    'nip'      => (string) ($r['nip'] ?? ''),
                    'nama'     => (string) ($r['nama_resmi'] ?? ''),
                    'golongan' => (string) ($r['golongan_resmi'] ?? ''),
                    'kolom3'   => (string) ($r['jabatan_resmi'] ?? 'BGTK Provinsi Lampung'),
                    'kolom4'   => $peran,
                    'kolom5'   => trim((string) ($r['detail_lokus'] ?? $lokus)),
                ];
                if (in_array($kat, ['Panitia Hotel', 'Panitia UPT'], true)) {
                    $groups['PANITIA BGTK LAMPUNG'][] = $it;
                } elseif ($kat === 'Fasilitator') {
                    $it['kolom3'] = 'BGTK Provinsi Lampung';
                    $groups['FASILITATOR'][] = $it;
                } else {
                    $groups['PESERTA'][] = $it;
                }
            }

            $letters = ['A', 'B', 'C'];
            $idx = 0;
            foreach ($groups as $gLabel => $gItems) {
                if (empty($gItems)) {
                    continue;
                }
                $ltr = $letters[$idx++] ?? '';
                $isFasil = ($gLabel === 'FASILITATOR');
                $seksiBuilt[] = [
                    'tipe'                => 'sdm',
                    'judul_seksi'         => ($ltr !== '' ? ($ltr . '. ') : '') . $gLabel,
                    'jumlah_kolom'        => 4,
                    'tampil_nip_golongan' => ! $isFasil,
                    'merge_kolom4'        => false,
                    'header_1'            => 'NO',
                    'header_2'            => $isFasil ? 'NAMA' : 'NAMA/NIP/GOLONGAN',
                    'header_3'            => $isFasil ? 'INSTANSI' : 'JABATAN',
                    'header_4'            => 'JABATAN DALAM KEGIATAN',
                    'header_5'            => 'LOKASI',
                    'items'               => $gItems,
                ];
            }
        }

        return [
            'kegiatan' => [
                'id_kegiatan'   => (int) $keg['id_kegiatan'],
                'tahun'         => (int) ($keg['tahun'] ?? date('Y')),
                'kode_kegiatan' => (string) ($keg['kode_kegiatan'] ?? ''),
                'nama_kegiatan' => $namaKeg,
                'rentang_hari'  => $rentangHari,
                'tempat_lokus'  => $lokus,
            ],
            'seksi_list' => $seksiBuilt,
        ];
    }

    private function formatTanggalIndo(string $ymd): string
    {
        if ($ymd === '' || strtotime($ymd) === false) {
            return '';
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $ts = strtotime($ymd);
        return (int) date('j', $ts) . ' ' . ($bulan[(int) date('n', $ts)] ?? '') . ' ' . date('Y', $ts);
    }

    private function formatRentangRingkas(string $ymd1, string $ymd2): string
    {
        if ($ymd1 === '' || strtotime($ymd1) === false) {
            return '';
        }
        if ($ymd2 === '' || $ymd2 === $ymd1 || strtotime($ymd2) === false) {
            return $this->formatTanggalIndo($ymd1);
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $t1 = strtotime($ymd1);
        $t2 = strtotime($ymd2);
        if (date('Y-m', $t1) === date('Y-m', $t2)) {
            return (int) date('j', $t1) . ' - ' . (int) date('j', $t2) . ' ' . $bulan[(int) date('n', $t2)] . ' ' . date('Y', $t2);
        }
        return $this->formatTanggalIndo($ymd1) . ' - ' . $this->formatTanggalIndo($ymd2);
    }

    private function formatRentangHariTanggalIndo(string $ymd1, string $ymd2): string
    {
        if ($ymd1 === '' || strtotime($ymd1) === false) {
            return '';
        }
        $hariMap = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $t1 = strtotime($ymd1);
        $h1 = $hariMap[date('l', $t1)] ?? '';

        if ($ymd2 === '' || $ymd2 === $ymd1 || strtotime($ymd2) === false) {
            return $h1 . ', tanggal ' . $this->formatTanggalIndo($ymd1);
        }

        $t2 = strtotime($ymd2);
        $h2 = $hariMap[date('l', $t2)] ?? '';
        if (date('Y-m', $t1) === date('Y-m', $t2)) {
            $tglPart = (int) date('j', $t1) . ' s.d. ' . (int) date('j', $t2) . ' ' . $bulan[(int) date('n', $t2)] . ' ' . date('Y', $t2);
        } else {
            $tglPart = $this->formatTanggalIndo($ymd1) . ' s.d. ' . $this->formatTanggalIndo($ymd2);
        }

        return $h1 . ' s.d. ' . $h2 . ', tanggal ' . $tglPart;
    }
}
