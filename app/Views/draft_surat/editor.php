<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isSuperAdmin = (($role ?? session()->get('role')) === 'super_admin');
?>

<style>
    /* ── TOOLBAR STICKY PENYUSUN SPT ── */
    .spt-toolbar {
        position: sticky;
        top: 68px;
        z-index: 820;
        background: var(--bg-card);
        border: 1px solid var(--border-accent);
        border-radius: var(--radius);
        padding: 12px 16px;
        margin-bottom: 16px;
        box-shadow: var(--shadow);
    }

    /* ── PANEL EDITOR KIRI ── */
    .spt-section-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 14px;
        overflow: hidden;
    }
    .spt-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: rgba(99, 102, 241, 0.07);
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        user-select: none;
    }
    .spt-section-header:hover {
        background: rgba(99, 102, 241, 0.12);
    }
    .spt-section-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .spt-section-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--accent);
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .spt-section-body {
        padding: 15px 16px;
    }
    .spt-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 4px;
        display: block;
    }
    .spt-input {
        background: var(--bg-secondary) !important;
        color: var(--text-primary) !important;
        border: 1px solid var(--border) !important;
        border-radius: 7px !important;
        font-size: 12.5px !important;
    }
    .spt-input:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 0 2px var(--accent-glow) !important;
    }
    .spt-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        border: 1px solid var(--border);
        background: var(--bg-secondary);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .spt-chip-btn:hover {
        border-color: var(--accent);
        color: var(--accent-light);
        background: rgba(99, 102, 241, 0.12);
    }

    /* ── UPLOAD TTD BOX (SUPER ADMIN) ── */
    .ttd-upload-box {
        display: inline-flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        padding: 5px 10px;
        border-radius: 8px;
        background: rgba(16, 185, 129, 0.08);
        border: 1px dashed rgba(16, 185, 129, 0.35);
    }
    .ttd-thumb-mini {
        height: 26px;
        max-width: 70px;
        object-fit: contain;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 4px;
        padding: 1px 3px;
    }

    /* ── KARTU SEKSI & ITEM PEGAWAI ── */
    .seksi-box {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--border);
        border-left: 3px solid var(--accent);
        border-radius: var(--radius-sm);
        padding: 12px;
        margin-bottom: 12px;
    }
    [data-theme="light"] .seksi-box {
        background: #f8fafc;
    }
    .emp-item-card {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 9px 11px;
        margin-bottom: 8px;
        transition: border-color 0.15s ease;
    }
    .emp-item-card:hover {
        border-color: var(--border-accent);
    }
    .emp-mini-input {
        width: 100%;
        background: var(--bg-card);
        color: var(--text-primary);
        border: 1px solid var(--border);
        border-radius: 5px;
        padding: 4px 7px;
        font-size: 12px;
    }
    .emp-mini-input:focus {
        outline: none;
        border-color: var(--accent);
    }

    /* ── PANEL PRATINJAU KERTAS A4 (12 PT) ── */
    .preview-sticky-wrap {
        position: sticky;
        top: 142px;
    }
    .preview-frame-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .preview-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 14px;
        border-bottom: 1px solid var(--border);
        background: var(--bg-secondary);
        flex-wrap: wrap;
        gap: 8px;
    }
    .preview-canvas-scroll {
        background: #334155;
        padding: 18px 12px;
        max-height: calc(100vh - 210px);
        overflow: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    [data-theme="light"] .preview-canvas-scroll {
        background: #cbd5e1;
    }
    .a4-scale-holder {
        transform-origin: top center;
        transition: transform 0.15s ease;
    }
    .a4-paper {
        width: 210mm;
        min-height: 297mm;
        background: #ffffff !important;
        color: #000000 !important;
        padding: 1.4cm 2.0cm 2.0cm 2.2cm;
        box-shadow: 0 10px 32px rgba(0, 0, 0, 0.45);
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 12pt !important;
        line-height: 1.35 !important;
        margin-bottom: 18px;
        box-sizing: border-box;
    }
    .a4-paper * {
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 12pt !important;
        color: #000000 !important;
    }
    .a4-paper.font-bookman,
    .a4-paper.font-bookman * {
        font-family: "Bookman Old Style", "URW Bookman", Bookman, Georgia, serif !important;
    }
    .a4-paper p {
        margin: 0 0 5pt 0;
    }
    .a4-table-bordered {
        width: 100%;
        border-collapse: collapse;
        margin: 4pt 0 8pt 0;
        table-layout: fixed;
    }
    .a4-table-bordered th,
    .a4-table-bordered td {
        border: 1px solid #000000 !important;
        padding: 4pt 6pt;
        vertical-align: middle;
        word-wrap: break-word;
    }
    .a4-table-bordered thead th {
        background: #D9D9D9 !important;
        font-weight: bold !important;
        text-align: center;
    }
    .a4-table-borderless {
        width: 100%;
        border-collapse: collapse;
        margin: 2pt 0 6pt 0;
    }
    .a4-table-borderless td {
        border: none !important;
        padding: 1.5pt 3pt 1.5pt 0;
        vertical-align: top;
    }

    /* ── MODAL PILIH PEGAWAI ── */
    .pegawai-pick-list {
        max-height: 330px;
        overflow-y: auto;
        border: 1px solid var(--border);
        border-radius: 8px;
    }
    .pegawai-pick-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        margin: 0;
    }
    .pegawai-pick-row:hover {
        background: rgba(99, 102, 241, 0.1);
    }
</style>

<!-- ── STICKY TOP ACTION BAR ── -->
<div class="spt-toolbar">
    <div class="row align-items-center">
        <div class="col-xl-6 col-lg-12 mb-2 mb-xl-0">
            <div class="d-flex align-items-center" style="gap:10px;">
                <a href="<?= base_url('draft-surat') ?>" class="btn btn-sm btn-outline-secondary" title="Kembali ke Daftar Draft">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="flex-grow-1">
                    <input type="text" id="inputJudulDraft" class="form-control form-control-sm spt-input font-weight-bold"
                           value="<?= esc($judulDraft) ?>"
                           placeholder="Judul Arsip Draft SPT (misal: SPT Pemantauan / SPT Kegiatan BGTK)">
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-12">
            <div class="d-flex flex-wrap justify-content-xl-end align-items-center" style="gap:7px;">
                <button type="button" onclick="submitSimpanDraft('stay')" class="btn btn-sm btn-primary font-weight-bold px-3">
                    <i class="fas fa-save mr-1"></i> Simpan Draft
                </button>
                <button type="button" onclick="submitDownloadLangsung()" class="btn btn-sm btn-info font-weight-bold px-3" title="Unduh langsung file Word (.docx) dari pratinjau saat ini">
                    <i class="fas fa-download mr-1"></i> Download Word
                </button>
                <button type="button" onclick="submitSimpanDraft('download')" class="btn btn-sm btn-success font-weight-bold px-3" title="Simpan ke database sekaligus unduh file Word (.docx)">
                    <i class="fas fa-file-word mr-1"></i> Simpan &amp; Word (.docx)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- FORM TERSEMBUNYI UNTUK SIMPAN & DOWNLOAD -->
<form id="formSimpanDraft" action="<?= base_url('draft-surat/simpan') ?>" method="post" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="id_draft" id="hiddenIdDraft" value="<?= (int) ($idDraft ?? 0) ?>">
    <input type="hidden" name="id_kegiatan" id="hiddenIdKegiatan" value="<?= (int) ($idKegiatan ?? 0) ?>">
    <input type="hidden" name="judul_draft" id="hiddenJudulDraft" value="">
    <input type="hidden" name="payload_json" id="hiddenPayloadJson" value="">
    <input type="hidden" name="after_action" id="hiddenAfterAction" value="stay">
</form>

<form id="formDownloadLangsung" action="<?= base_url('draft-surat/download-preview') ?>" method="post" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="id_draft" value="<?= (int) ($idDraft ?? 0) ?>">
    <input type="hidden" name="judul_draft" id="dlJudulDraft" value="">
    <input type="hidden" name="payload_json" id="dlPayloadJson" value="">
</form>

<!-- ── LAYOUT 2 KOLOM: EDITOR KIRI + LIVE A4 PREVIEW KANAN ── -->
<div class="row">
    <!-- KOLOM KIRI: FORM PENYUSUN SPT -->
    <div class="col-xl-6 col-lg-6 mb-4">

        <!-- BAGIAN 1: KOP, MARGIN, NOMOR & PEMBUKA -->
        <div class="spt-section-card">
            <div class="spt-section-header" onclick="toggleSectionBody('secBody1', this)">
                <div class="spt-section-title">
                    <span class="spt-section-num">1</span>
                    Kepala Naskah (Kop), Margin, Nomor Surat &amp; Pembuka
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="spt-section-body" id="secBody1">
                <div class="d-flex flex-wrap align-items-center mb-3" style="gap:14px;">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="chkPakaiKop">
                        <label class="custom-control-label small font-weight-bold" for="chkPakaiKop">
                            Tampilkan Kop Resmi BGTK Lampung
                        </label>
                    </div>

                    <?php if ($isSuperAdmin): ?>
                    <div class="ttd-upload-box">
                        <label for="fileUploadTtd" class="btn btn-xs btn-success font-weight-bold mb-0 py-1 px-2" style="font-size:11.5px; cursor:pointer;">
                            <i class="fas fa-signature mr-1"></i>Upload TTD
                        </label>
                        <input type="file" id="fileUploadTtd" accept="image/png,image/jpeg,image/webp" class="d-none">
                        <div id="ttdActiveControls" class="align-items-center" style="display:none; gap:6px;">
                            <img id="ttdThumbPreview" src="" alt="TTD" class="ttd-thumb-mini">
                            <span class="small text-muted" style="font-size:11px;">Tinggi:</span>
                            <input type="number" id="inpTtdHeightCm" step="0.1" min="1.0" max="4.0"
                                   class="form-control form-control-sm spt-input" style="width:62px; height:25px; padding:2px 5px;"
                                   title="Tinggi gambar TTD (cm)">
                            <span class="small text-muted" style="font-size:11px;">cm</span>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:11px;" onclick="hapusGambarTtd()" title="Hapus gambar TTD">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Pengaturan Batas Margin Kertas A4 (cm) -->
                <div class="p-2 mb-3 rounded" style="background:rgba(99,102,241,0.05); border:1px solid var(--border);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="spt-label mb-0"><i class="fas fa-ruler-combined text-info mr-1"></i>Batas Margin Kertas A4 (cm)</span>
                        <button type="button" class="spt-chip-btn py-0" onclick="resetMarginDefault()">Reset Default</button>
                    </div>
                    <div class="row no-gutters" style="margin:0 -4px;">
                        <div class="col-3 px-1">
                            <label class="small text-muted mb-0" style="font-size:11px;">Atas</label>
                            <input type="number" id="inpMarginTop" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-3 px-1">
                            <label class="small text-muted mb-0" style="font-size:11px;">Bawah</label>
                            <input type="number" id="inpMarginBottom" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-3 px-1">
                            <label class="small text-muted mb-0" style="font-size:11px;">Kiri</label>
                            <input type="number" id="inpMarginLeft" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-3 px-1">
                            <label class="small text-muted mb-0" style="font-size:11px;">Kanan</label>
                            <input type="number" id="inpMarginRight" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label class="spt-label">Nomor Surat Tugas (tanpa kata "Nomor")</label>
                    <input type="text" id="inpNomorSurat" class="form-control form-control-sm spt-input"
                           placeholder="Contoh: 0960/B7.12/GT.03.00/2026">
                </div>

                <hr style="border-color:var(--border);">

                <!-- Gaya Kalimat Pembuka -->
                <div class="row">
                    <div class="col-md-5 form-group mb-2">
                        <label class="spt-label">Gaya Pembuka Penugasan</label>
                        <select id="selGayaPembuka" class="form-control form-control-sm spt-input">
                            <option value="langsung">Kalimat Langsung ("... menugasi:")</option>
                            <option value="menugaskan">MENUGASKAN: (Tengah) + Kepada :</option>
                        </select>
                    </div>
                    <div class="col-md-7 form-group mb-2" id="wrapKalimatPembuka">
                        <label class="spt-label">Kalimat Pembuka</label>
                        <input type="text" id="inpKalimatPembuka" class="form-control form-control-sm spt-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: MODEL FORMAT & DAFTAR PEGAWAI YANG DITUGASKAN -->
        <div class="spt-section-card">
            <div class="spt-section-header" onclick="toggleSectionBody('secBody2', this)">
                <div class="spt-section-title">
                    <span class="spt-section-num">2</span>
                    Format Tabel &amp; Daftar Pegawai Ditugaskan
                    <span id="badgeCountPetugas" class="badge badge-primary ml-1">0 org</span>
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="spt-section-body" id="secBody2">
                <div class="row">
                    <div class="col-md-8 form-group mb-2">
                        <label class="spt-label">Model Tata Letak Daftar Petugas</label>
                        <select id="selModelFormat" class="form-control form-control-sm spt-input font-weight-bold">
                            <option value="tabel_lokus">1. Tabel Dinas Luar / Lokasi (Mendukung Merge Lokasi)</option>
                            <option value="tabel_seksi">2. Tabel Multi-Seksi (A. PANITIA, B. FASILITATOR, C. PESERTA)</option>
                            <option value="perorangan">3. Biodata Perorangan Tanpa Garis Tabel (1 - 3 Pegawai)</option>
                            <option value="lampiran">4. Surat Tugas Ringkas + Halaman Lampiran Terpisah</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-2" id="wrapJumlahKolom">
                        <label class="spt-label">Jumlah Kolom Tabel</label>
                        <select id="selJumlahKolom" class="form-control form-control-sm spt-input font-weight-bold">
                            <option value="2">2 Kolom</option>
                            <option value="3">3 Kolom</option>
                            <option value="4">4 Kolom (Standar)</option>
                            <option value="5">5 Kolom</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-2" id="wrapSubjudulTabel">
                    <label class="spt-label">Subjudul Atas Tabel (Opsional)</label>
                    <input type="text" id="inpSubjudulTabel" class="form-control form-control-sm spt-input"
                           placeholder="Misal: DAFTAR PETUGAS BGTK PROVINSI LAMPUNG">
                </div>

                <!-- Opsi Khusus Lampiran -->
                <div id="wrapOpsiLampiran" class="p-2 mb-2 rounded" style="display:none; background:rgba(245,158,11,0.08); border:1px solid rgba(245,158,11,0.28);">
                    <div class="row">
                        <div class="col-md-7 form-group mb-2">
                            <label class="spt-label">Kalimat Penunjuk pada Halaman 1</label>
                            <input type="text" id="inpTeksKepadaLampiran" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-md-5 form-group mb-2">
                            <label class="spt-label">Bentuk Tabel di Halaman Lampiran</label>
                            <select id="selJenisTabelLampiran" class="form-control form-control-sm spt-input">
                                <option value="tabel_seksi">Tabel Multi-Seksi (Panitia/Peserta)</option>
                                <option value="tabel_lokus">Tabel Dinas Luar / Lokasi (Merge Kab/Kota)</option>
                            </select>
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="spt-label">Judul Tengah Halaman Lampiran</label>
                            <input type="text" id="inpJudulLampiran" class="form-control form-control-sm spt-input"
                                   placeholder="Contoh: DAFTAR NAMA PANITIA DAN PESERTA KEGIATAN...">
                        </div>
                    </div>
                </div>

                <!-- Switch Pengaturan Tabel -->
                <div id="wrapSwitchTabel" class="d-flex flex-wrap align-items-center mb-2 pt-1" style="gap:15px;">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="chkTampilNipGol">
                        <label class="custom-control-label small" for="chkTampilNipGol">Tampilkan NIP &amp; Golongan di Sel Nama</label>
                    </div>
                    <div class="custom-control custom-switch" id="swMergeLokasiWrap">
                        <input type="checkbox" class="custom-control-input" id="chkMergeLokasi">
                        <label class="custom-control-label small text-success font-weight-bold" for="chkMergeLokasi">Gabung (Merge) Lokasi Sama</label>
                    </div>
                    <div class="custom-control custom-switch" id="swJudulSeksiWrap">
                        <input type="checkbox" class="custom-control-input" id="chkSelaluJudulSeksi">
                        <label class="custom-control-label small" for="chkSelaluJudulSeksi">Tampilkan Subjudul Seksi (A. ...)</label>
                    </div>
                </div>

                <!-- Kustomisasi Label Header Kolom (2 s.d. 5 Kolom) -->
                <div id="wrapHeaderKolom" class="row mb-3">
                    <div class="col-md-2 col-4 mb-1" id="colHeaderNo">
                        <label class="spt-label">Kolom 1</label>
                        <input type="text" id="inpHeaderNo" class="form-control form-control-sm spt-input" placeholder="No">
                    </div>
                    <div class="col-md-4 col-8 mb-1" id="colHeaderNama">
                        <label class="spt-label">Kolom 2 (Nama)</label>
                        <input type="text" id="inpHeaderNama" class="form-control form-control-sm spt-input" placeholder="Nama/NIP/Golongan">
                    </div>
                    <div class="col-md-3 col-6 mb-1" id="colHeaderJabatan">
                        <label class="spt-label">Kolom 3</label>
                        <input type="text" id="inpHeaderJabatan" class="form-control form-control-sm spt-input" placeholder="Jabatan">
                    </div>
                    <div class="col-md-3 col-6 mb-1" id="colHeaderLokasi">
                        <label class="spt-label">Kolom 4 (Lokasi)</label>
                        <input type="text" id="inpHeaderLokasi" class="form-control form-control-sm spt-input" placeholder="Kab/Kota (Lokasi)">
                    </div>
                    <div class="col-md-3 col-6 mb-1" id="colHeaderKeterangan" style="display:none;">
                        <label class="spt-label">Kolom 4 (Ket.)</label>
                        <input type="text" id="inpHeaderKeterangan" class="form-control form-control-sm spt-input" placeholder="Keterangan">
                    </div>
                    <div class="col-md-4 col-6 mb-1" id="colHeaderTanggal" style="display:none;">
                        <label class="spt-label">Kolom 5</label>
                        <input type="text" id="inpHeaderTanggal" class="form-control form-control-sm spt-input" placeholder="Tanggal Kegiatan">
                    </div>
                    <div class="col-md-4 col-6 mb-1" id="colHeaderKolom5" style="display:none;">
                        <label class="spt-label">Kolom 5</label>
                        <input type="text" id="inpHeaderKolom5" class="form-control form-control-sm spt-input" placeholder="Keterangan 2">
                    </div>
                </div>

                <!-- Kontainer Seksi & Baris Pegawai -->
                <div id="seksiContainer"></div>

                <div class="d-flex flex-wrap justify-content-between align-items-center mt-2" style="gap:8px;">
                    <button type="button" id="btnTambahSeksi" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="tambahSeksiBaru()">
                        <i class="fas fa-layer-group mr-1"></i> + Tambah Seksi Baru (Misal: B. FASILITATOR / C. PESERTA)
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="kosongkanSemuaPetugas()">
                        <i class="fas fa-eraser mr-1"></i> Kosongkan Petugas
                    </button>
                </div>
            </div>
        </div>

        <!-- BAGIAN 3: URAIAN TUGAS, WAKTU, TEMPAT & PENUTUP -->
        <div class="spt-section-card">
            <div class="spt-section-header" onclick="toggleSectionBody('secBody3', this)">
                <div class="spt-section-title">
                    <span class="spt-section-num">3</span>
                    Uraian Tugas, Waktu, Tempat &amp; Kalimat Penutup
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="spt-section-body" id="secBody3">
                <div class="form-group mb-2">
                    <label class="spt-label">Gaya Penulisan Rincian Pelaksanaan</label>
                    <select id="selGayaIsi" class="form-control form-control-sm spt-input">
                        <option value="blok">Blok Titik Dua (hari, tanggal / pukul / tempat) — Standar Kegiatan &amp; Undangan</option>
                        <option value="naratif">Paragraf Naratif Menyatu — Standar Dinas Luar Multi-Kabupaten</option>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label class="spt-label" id="lblUraianTugas">Kalimat Pengantar Uraian Tugas</label>
                    <textarea id="inpUraianTugas" rows="3" class="form-control form-control-sm spt-input"
                              placeholder="untuk melaksanakan kegiatan ... yang akan dilaksanakan pada:"></textarea>
                </div>

                <!-- Pembantu Format Hari & Tanggal Indonesia -->
                <div class="p-2 mb-2 rounded" style="background:rgba(99,102,241,0.06); border:1px dashed var(--border-accent);">
                    <div class="d-flex flex-wrap align-items-end" style="gap:8px;">
                        <div>
                            <label class="spt-label mb-1"><i class="fas fa-calendar-alt text-info mr-1"></i>Bantu Format Tanggal Mulai</label>
                            <input type="date" id="helperTglMulai" class="form-control form-control-sm spt-input">
                        </div>
                        <div>
                            <label class="spt-label mb-1">Tanggal Selesai</label>
                            <input type="date" id="helperTglSelesai" class="form-control form-control-sm spt-input">
                        </div>
                        <button type="button" class="btn btn-sm btn-info" onclick="terapkanFormatHariTanggal()">
                            Isi Hari &amp; Tanggal
                        </button>
                    </div>
                </div>

                <div id="wrapBlokWaktuTempat">
                    <div class="row">
                        <div class="col-md-7 form-group mb-2">
                            <label class="spt-label">hari, tanggal</label>
                            <input type="text" id="inpHariTanggal" class="form-control form-control-sm spt-input"
                                   placeholder="Contoh: Kamis s.d. Sabtu, tanggal 12 s.d. 14 November 2026">
                        </div>
                        <div class="col-md-5 form-group mb-2">
                            <label class="spt-label">pukul (kosongkan jika tidak ditampilkan)</label>
                            <input type="text" id="inpPukul" class="form-control form-control-sm spt-input"
                                   placeholder="08.00 WIB s.d. selesai">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label class="spt-label">pembukaan (Opsional — isi khusus kegiatan hotel yang mencantumkan jadwal pembukaan)</label>
                        <input type="text" id="inpPembukaan" class="form-control form-control-sm spt-input"
                               placeholder="Kosongkan jika tidak perlu, atau isi misal: Rabu, 2 Desember 2026, pukul 14.00 WIB">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-2">
                            <label class="spt-label">tempat (Nama Tempat / Instansi / Hotel)</label>
                            <input type="text" id="inpTempatKegiatan" class="form-control form-control-sm spt-input"
                                   placeholder="Contoh: Hotel Swiss-Belhotel Lampung">
                        </div>
                        <div class="col-md-6 form-group mb-2">
                            <label class="spt-label">Alamat Detail Tempat (Baris kedua tempat, opsional)</label>
                            <input type="text" id="inpAlamatKegiatan" class="form-control form-control-sm spt-input"
                                   placeholder="Contoh: Jl. Rasuna Said No. 18, Telukbetung, Bandar Lampung">
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="spt-label">Kalimat Penutup Surat Tugas</label>
                        <button type="button" class="spt-chip-btn mb-1" onclick="resetKalimatPenutup()">Reset Baku BGTK</button>
                    </div>
                    <textarea id="inpKalimatPenutup" rows="2" class="form-control form-control-sm spt-input"></textarea>
                </div>
            </div>
        </div>

        <!-- BAGIAN 4: PENANDATANGAN & TEMBUSAN -->
        <div class="spt-section-card">
            <div class="spt-section-header" onclick="toggleSectionBody('secBody4', this)">
                <div class="spt-section-title">
                    <span class="spt-section-num">4</span>
                    Pejabat Penandatangan &amp; Tembusan
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="spt-section-body" id="secBody4">
                <div class="form-group mb-2">
                    <label class="spt-label">Pilih Cepat Preset Pejabat Penandatangan</label>
                    <select id="selPresetPejabat" class="form-control form-control-sm spt-input" onchange="pilihPresetPejabat(this.value)">
                        <option value="">-- Pilih Preset Pejabat (Atau Ketik Manual di Bawah) --</option>
                        <?php foreach ($pejabatOptions as $pIdx => $pj): ?>
                            <option value="<?= $pIdx ?>"><?= esc($pj['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-5 form-group mb-2">
                        <label class="spt-label">Kota Penetapan (Opsional)</label>
                        <input type="text" id="inpKotaPenetapan" class="form-control form-control-sm spt-input"
                               placeholder="Kosongkan atau Bandar Lampung">
                    </div>
                    <div class="col-md-7 form-group mb-2">
                        <label class="spt-label">Tanggal Penetapan Surat</label>
                        <div class="input-group input-group-sm">
                            <input type="text" id="inpTanggalSurat" class="form-control spt-input"
                                   placeholder="Contoh: 28 November 2026">
                            <div class="input-group-append">
                                <input type="date" id="pickerTglSurat" class="form-control form-control-sm spt-input" style="max-width:40px; padding:0 4px;" title="Pilih dari kalender" onchange="isiTanggalSuratDariKalender(this.value)">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Jabatan Penandatangan</label>
                        <input type="text" id="inpJabatanTtd" class="form-control form-control-sm spt-input" placeholder="Kepala,">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Nama Pejabat</label>
                        <input type="text" id="inpNamaTtd" class="form-control form-control-sm spt-input" placeholder="Hendra Apriawan">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">NIP Pejabat (Opsional)</label>
                        <input type="text" id="inpNipTtd" class="form-control form-control-sm spt-input" placeholder="Kosongkan jika tanpa NIP">
                    </div>
                </div>

                <hr style="border-color:var(--border);">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="spt-label mb-0">Daftar Tembusan (Kiri Bawah — kosongkan semua jika tanpa tembusan)</label>
                    <button type="button" class="btn btn-xs btn-outline-info py-0 px-2" style="font-size:11.5px;" onclick="tambahBarisTembusan()">
                        <i class="fas fa-plus mr-1"></i>Tambah Tembusan
                    </button>
                </div>
                <div id="wrapTembusanList"></div>
            </div>
        </div>

    </div>

    <!-- KOLOM KANAN: PRATINJAU KERTAS A4 REAL-TIME -->
    <div class="col-xl-6 col-lg-6">
        <div class="preview-sticky-wrap">
            <div class="preview-frame-card">
                <div class="preview-topbar">
                    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
                        <span class="badge badge-success px-2 py-1"><i class="fas fa-eye mr-1"></i>Live Preview A4</span>
                        <span id="badgePageCount" class="badge badge-secondary px-2 py-1" style="font-size:11.5px;">1 Halaman</span>
                        <select id="selFontFamily" class="form-control form-control-sm spt-input font-weight-bold"
                                style="width:auto; height:28px; padding:2px 8px; font-size:12px !important;"
                                title="Pilih jenis huruf dokumen (12 pt)">
                            <option value="Arial">Arial (12 pt)</option>
                            <option value="Bookman Old Style">Bookman Old Style (12 pt)</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center" style="gap:6px;">
                        <small class="text-muted">Zoom:</small>
                        <button type="button" class="spt-chip-btn" onclick="setPreviewZoom(0.62)">Fit</button>
                        <button type="button" class="spt-chip-btn" onclick="setPreviewZoom(0.75)">75%</button>
                        <button type="button" class="spt-chip-btn" onclick="setPreviewZoom(1)">100%</button>
                    </div>
                </div>
                <div class="preview-canvas-scroll" id="previewScrollBox">
                    <div class="a4-scale-holder" id="a4ScaleHolder">
                        <div id="a4PreviewContainer"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL MULTI-PILIH PEGAWAI BGTK ── -->
<div class="modal fade" id="modalPilihPegawai" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:var(--bg-card); color:var(--text-primary); border:1px solid var(--border-accent);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h6 class="modal-title font-weight-bold">
                    <i class="fas fa-user-check text-primary mr-2"></i>Pilih Pegawai BGTK Provinsi Lampung
                </h6>
                <button type="button" class="close" data-dismiss="modal" style="color:var(--text-primary);"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <input type="text" id="cariPegawaiModal" class="form-control form-control-sm spt-input"
                               placeholder="Cari nama, NIP, atau jabatan pegawai..." oninput="filterModalPegawai()">
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <input type="text" id="batchLokasiOrPeran" class="form-control form-control-sm spt-input"
                               placeholder="Set Kolom 4: Lokasi / Peran (opsional)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" id="batchTanggalModal" class="form-control form-control-sm spt-input"
                               placeholder="Set Kolom 5 (opsional)">
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">Centang satu atau beberapa pegawai sekaligus, lalu klik <strong>Tambahkan ke Daftar</strong>.</small>
                    <div>
                        <button type="button" class="spt-chip-btn" onclick="toggleCheckAllPegawai(true)">Pilih Semua Tampil</button>
                        <button type="button" class="spt-chip-btn" onclick="toggleCheckAllPegawai(false)">Reset Centang</button>
                    </div>
                </div>
                <div class="pegawai-pick-list" id="listPegawaiModal"></div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-primary font-weight-bold px-3" onclick="konfirmasiTambahPegawaiTerpilih()">
                    <i class="fas fa-plus-circle mr-1"></i> Tambahkan ke Daftar
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('draft_surat/_partials/a4_paginator') ?>
<script>
(function () {
    const IS_SUPER_ADMIN  = <?= $isSuperAdmin ? 'true' : 'false' ?>;
    const PEGAWAI_MASTER  = <?= json_encode($pegawaiList, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    const PEJABAT_PRESETS = <?= json_encode($pejabatOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    const KOP_IMG_URL     = <?= json_encode(base_url('assets/img/kop_bgtk_lampung.png')) ?>;
    const DEFAULT_PENUTUP = 'Surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab dan yang bersangkutan diharapkan membuat laporan.';

    let state = <?= json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    let activeModalSeksiIdx = 0;
    let currentZoom = 0.65;

    function clampNum(val, min, max, def) {
        const n = parseFloat(val);
        if (isNaN(n)) return def;
        return Math.min(max, Math.max(min, n));
    }

    function getJumlahKolom() {
        if (typeof state.jumlah_kolom !== 'undefined' && state.jumlah_kolom !== null) {
            return Math.min(5, Math.max(2, parseInt(state.jumlah_kolom, 10) || 4));
        }
        return state.tampil_kolom_tanggal ? 5 : 4;
    }

    function getColWidthPercents(jmlKolom) {
        switch (jmlKolom) {
            case 2:  return ['8.5%', '91.5%'];
            case 3:  return ['7.0%', '53.0%', '40.0%'];
            case 5:  return ['6.5%', '35.0%', '20.5%', '22.5%', '15.5%'];
            default: return ['7.0%', '40.0%', '26.0%', '27.0%'];
        }
    }

    function ensureStateDefaults() {
        state.mode_srikandi = false;
        if (!state.font_family) {
            state.font_family = 'Arial';
        } else if (String(state.font_family).toLowerCase().includes('bookman')) {
            state.font_family = 'Bookman Old Style';
        } else {
            state.font_family = 'Arial';
        }

        state.margin_top    = clampNum(state.margin_top,    0.5, 5.0, 1.4);
        state.margin_bottom = clampNum(state.margin_bottom, 0.5, 5.0, 2.0);
        state.margin_left   = clampNum(state.margin_left,   0.5, 5.0, 2.2);
        state.margin_right  = clampNum(state.margin_right,  0.5, 5.0, 2.0);

        state.jumlah_kolom = getJumlahKolom();
        state.tampil_kolom_tanggal = (state.jumlah_kolom >= 5);

        if (typeof state.ttd_data_uri !== 'string') state.ttd_data_uri = '';
        state.ttd_height_cm = clampNum(state.ttd_height_cm, 1.0, 4.0, 1.8);
        delete state.pakai_dasar;
        delete state.dasar_list;

        if (!Array.isArray(state.tembusan_list)) {
            state.tembusan_list = ['Kepala Subbagian Umum Balai GTK Provinsi Lampung'];
        }
        if (!Array.isArray(state.seksi) || state.seksi.length === 0) {
            state.seksi = [{
                judul_seksi: 'A. DAFTAR PETUGAS',
                kolom_jabatan: 'Jabatan',
                kolom_keterangan: 'Keterangan',
                items: []
            }];
        }
        if (typeof state.tampil_nip_golongan === 'undefined') {
            state.tampil_nip_golongan = true;
        }
        if (typeof state.selalu_tampil_judul_seksi === 'undefined') {
            state.selalu_tampil_judul_seksi = true;
        }
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function nl2brEsc(str) {
        return escHtml(str).replace(/\r\n|\r|\n/g, '<br>');
    }

    function syncTtdControls() {
        if (!IS_SUPER_ADMIN) return;
        const wrap = document.getElementById('ttdActiveControls');
        const thumb = document.getElementById('ttdThumbPreview');
        const inpH = document.getElementById('inpTtdHeightCm');
        if (!wrap || !thumb || !inpH) return;

        if (state.ttd_data_uri) {
            wrap.style.display = 'inline-flex';
            thumb.src = state.ttd_data_uri;
            inpH.value = state.ttd_height_cm;
        } else {
            wrap.style.display = 'none';
            thumb.src = '';
        }
    }

    // ── SINKRONISASI STATE -> INPUT FORM ──
    function syncFormFromState() {
        ensureStateDefaults();

        document.getElementById('selFontFamily').value = state.font_family;
        document.getElementById('inpMarginTop').value = state.margin_top;
        document.getElementById('inpMarginBottom').value = state.margin_bottom;
        document.getElementById('inpMarginLeft').value = state.margin_left;
        document.getElementById('inpMarginRight').value = state.margin_right;

        document.getElementById('chkPakaiKop').checked = !!state.pakai_kop;
        document.getElementById('inpNomorSurat').value = state.nomor_surat || '';
        document.getElementById('selGayaPembuka').value = state.gaya_pembuka || 'langsung';
        document.getElementById('inpKalimatPembuka').value = state.kalimat_pembuka || 'Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung menugasi:';

        document.getElementById('selModelFormat').value = state.model_format || 'tabel_lokus';
        document.getElementById('selJumlahKolom').value = String(state.jumlah_kolom);
        document.getElementById('inpSubjudulTabel').value = state.subjudul_tabel || '';
        document.getElementById('inpTeksKepadaLampiran').value = state.teks_kepada_lampiran || 'Pegawai yang namanya tercantum dalam lampiran surat tugas ini,';
        document.getElementById('selJenisTabelLampiran').value = state.jenis_tabel_lampiran || 'tabel_seksi';
        document.getElementById('inpJudulLampiran').value = state.judul_lampiran || '';

        document.getElementById('chkTampilNipGol').checked = state.tampil_nip_golongan !== false;
        document.getElementById('chkMergeLokasi').checked = state.merge_lokasi !== false;
        document.getElementById('chkSelaluJudulSeksi').checked = state.selalu_tampil_judul_seksi !== false;

        document.getElementById('inpHeaderNo').value = state.header_no || 'No';
        document.getElementById('inpHeaderNama').value = state.header_nama || 'Nama/NIP/Golongan';
        document.getElementById('inpHeaderJabatan').value = state.header_jabatan || 'Jabatan';
        document.getElementById('inpHeaderLokasi').value = state.header_lokasi || 'Kab/Kota (Lokasi)';
        document.getElementById('inpHeaderTanggal').value = state.header_tanggal || 'Tanggal Kegiatan';
        document.getElementById('inpHeaderKeterangan').value = state.header_keterangan || 'Keterangan';
        document.getElementById('inpHeaderKolom5').value = state.header_kolom5 || 'Keterangan 2';

        document.getElementById('selGayaIsi').value = state.gaya_isi || 'blok';
        document.getElementById('inpUraianTugas').value = state.uraian_tugas || '';
        document.getElementById('inpHariTanggal').value = state.hari_tanggal || '';
        document.getElementById('inpPukul').value = state.pukul || '';
        document.getElementById('inpPembukaan').value = state.pembukaan || '';
        document.getElementById('inpTempatKegiatan').value = state.tempat_kegiatan || '';
        document.getElementById('inpAlamatKegiatan').value = state.alamat_kegiatan || '';
        document.getElementById('inpKalimatPenutup').value = state.kalimat_penutup || DEFAULT_PENUTUP;

        document.getElementById('inpKotaPenetapan').value = state.kota_penetapan || '';
        document.getElementById('inpTanggalSurat').value = state.tanggal_surat_teks || '';
        document.getElementById('inpJabatanTtd').value = state.jabatan_penandatangan || 'Kepala,';
        document.getElementById('inpNamaTtd').value = state.nama_penandatangan || 'Hendra Apriawan';
        document.getElementById('inpNipTtd').value = state.nip_penandatangan || '';

        syncTtdControls();
        renderTembusanEditor();
        renderSeksiEditor();
        updateContextualControls();
        renderA4Preview();
    }

    function updateContextualControls() {
        document.getElementById('wrapKalimatPembuka').style.display = (state.gaya_pembuka === 'menugaskan') ? 'none' : 'block';

        const fmt = state.model_format || 'tabel_lokus';
        const effectiveTableFmt = (fmt === 'lampiran') ? (state.jenis_tabel_lampiran || 'tabel_seksi') : fmt;
        const jmlKol = getJumlahKolom();

        document.getElementById('wrapOpsiLampiran').style.display = (fmt === 'lampiran') ? 'block' : 'none';
        document.getElementById('wrapSubjudulTabel').style.display = (fmt === 'tabel_lokus') ? 'block' : 'none';

        const isPerorangan = (fmt === 'perorangan');
        document.getElementById('wrapJumlahKolom').style.display = isPerorangan ? 'none' : 'block';
        document.getElementById('wrapSwitchTabel').style.display = isPerorangan ? 'none' : 'flex';
        document.getElementById('wrapHeaderKolom').style.display = isPerorangan ? 'none' : 'flex';

        const isLokus = (effectiveTableFmt === 'tabel_lokus');
        const isSeksi = (effectiveTableFmt === 'tabel_seksi');

        document.getElementById('swMergeLokasiWrap').style.display = (isLokus && jmlKol >= 4) ? 'block' : 'none';
        document.getElementById('swJudulSeksiWrap').style.display = isSeksi ? 'block' : 'none';

        document.getElementById('colHeaderJabatan').style.display    = (jmlKol >= 3) ? 'block' : 'none';
        document.getElementById('colHeaderLokasi').style.display     = (isLokus && jmlKol >= 4) ? 'block' : 'none';
        document.getElementById('colHeaderKeterangan').style.display = (isSeksi && jmlKol >= 4) ? 'block' : 'none';
        document.getElementById('colHeaderTanggal').style.display    = (isLokus && jmlKol >= 5) ? 'block' : 'none';
        document.getElementById('colHeaderKolom5').style.display     = (isSeksi && jmlKol >= 5) ? 'block' : 'none';

        document.getElementById('btnTambahSeksi').style.display = isSeksi ? 'inline-block' : 'none';

        const isNaratif = (state.gaya_isi === 'naratif');
        document.getElementById('wrapBlokWaktuTempat').style.display = isNaratif ? 'none' : 'block';
        document.getElementById('lblUraianTugas').textContent = isNaratif
            ? 'Paragraf Naratif Uraian Tugas, Waktu & Lokasi'
            : 'Kalimat Pengantar Uraian Tugas (sebelum hari, tanggal / pukul / tempat)';
    }

    // ── EDITOR LIST TEMBUSAN ──
    function renderTembusanEditor() {
        const box = document.getElementById('wrapTembusanList');
        if (!state.tembusan_list || state.tembusan_list.length === 0) {
            box.innerHTML = '<div class="small text-muted font-italic">Tanpa tembusan. Klik "+ Tambah Tembusan" bila diperlukan.</div>';
            return;
        }
        box.innerHTML = state.tembusan_list.map((val, idx) => `
            <div class="d-flex align-items-center mb-1" style="gap:6px;">
                <span class="small text-muted" style="min-width:18px;">${idx + 1}.</span>
                <input type="text" class="form-control form-control-sm spt-input"
                       value="${escHtml(val)}"
                       oninput="window._sptUpdateTembusan(${idx}, this.value)">
                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" onclick="window._sptHapusTembusan(${idx})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `).join('');
    }

    // ── EDITOR SEKSI & DAFTAR PEGAWAI ──
    function countAllEmployees() {
        let total = 0;
        (state.seksi || []).forEach(s => {
            (s.items || []).forEach(it => {
                if (String(it.nama || '').trim() !== '') total++;
            });
        });
        return total;
    }

    function renderSeksiEditor() {
        const container = document.getElementById('seksiContainer');
        const fmt = state.model_format || 'tabel_lokus';
        const effectiveTableFmt = (fmt === 'lampiran') ? (state.jenis_tabel_lampiran || 'tabel_seksi') : fmt;
        const isLokus = (effectiveTableFmt === 'tabel_lokus');
        const isPerorangan = (fmt === 'perorangan');
        const isSeksi = (effectiveTableFmt === 'tabel_seksi');
        const jmlKol = getJumlahKolom();

        document.getElementById('badgeCountPetugas').textContent = countAllEmployees() + ' org';

        let html = '';
        (state.seksi || []).forEach((sec, sIdx) => {
            const items = sec.items || [];
            html += `<div class="seksi-box">`;

            if (isSeksi) {
                const showJudulInput = state.selalu_tampil_judul_seksi !== false;
                if (showJudulInput || state.seksi.length > 1) {
                    html += `
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:8px;">
                        ${showJudulInput ? `
                            <div class="flex-grow-1">
                                <input type="text" class="form-control form-control-sm spt-input font-weight-bold"
                                       value="${escHtml(sec.judul_seksi || '')}"
                                       placeholder="Judul Seksi (contoh: A. PANITIA / B. FASILITATOR / C. PESERTA)"
                                       oninput="window._sptUpdateJudulSeksi(${sIdx}, this.value)">
                            </div>
                        ` : `<span class="small font-weight-bold text-muted">Tabel Seksi #${sIdx + 1} (Subjudul disembunyikan)</span>`}
                        ${state.seksi.length > 1 ? `
                            <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2" onclick="window._sptHapusSeksi(${sIdx})" title="Hapus Seksi Ini">
                                <i class="fas fa-trash-alt"></i> Hapus Seksi
                            </button>` : ''}
                    </div>`;
                }
            }

            html += `
                <div class="d-flex flex-wrap align-items-center mb-2" style="gap:6px;">
                    <button type="button" class="btn btn-xs btn-primary font-weight-bold py-1 px-2" style="font-size:11.5px;"
                            onclick="window.bukaModalPilihPegawai(${sIdx})">
                        <i class="fas fa-user-plus mr-1"></i>+ Pilih Pegawai BGTK
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-info py-1 px-2" style="font-size:11.5px;"
                            onclick="window.tambahPegawaiManual(${sIdx})">
                        <i class="fas fa-pen mr-1"></i>+ Baris Manual / Eksternal
                    </button>
                    ${isLokus && jmlKol >= 4 && items.length > 1 ? `
                        <button type="button" class="btn btn-xs btn-outline-success py-1 px-2" style="font-size:11.5px;"
                                onclick="window.urutkanPerLokasi(${sIdx})" title="Kelompokkan lokasi yang sama agar ter-merge rapi">
                            <i class="fas fa-sort-alpha-down mr-1"></i>Urutkan per Lokasi
                        </button>` : ''}
                    <span class="small text-muted ml-auto">${items.length} baris</span>
                </div>
            `;

            if (items.length === 0) {
                html += `<div class="text-center py-3 small text-muted border rounded" style="border-style:dashed !important;">
                    Belum ada petugas pada kelompok ini. Klik <strong>+ Pilih Pegawai BGTK</strong> atau <strong>+ Baris Manual / Eksternal</strong>.
                </div>`;
            } else {
                items.forEach((emp, iIdx) => {
                    let extraInputs = '';
                    if (isPerorangan) {
                        extraInputs = `
                            <div class="col-md-6 px-1 mb-1">
                                <input type="text" class="emp-mini-input" value="${escHtml(emp.jabatan || '')}"
                                       placeholder="Jabatan"
                                       oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'jabatan', this.value)">
                            </div>
                            <div class="col-md-6 px-1 mb-1">
                                <input type="text" class="emp-mini-input" value="${escHtml(emp.instansi || 'BGTK Provinsi Lampung')}"
                                       placeholder="Unit Kerja / Instansi"
                                       oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'instansi', this.value)">
                            </div>`;
                    } else {
                        if (jmlKol >= 3) {
                            const jabColClass = (jmlKol === 3) ? 'col-md-12' : (jmlKol === 4 ? 'col-md-6' : 'col-md-4');
                            extraInputs += `
                                <div class="${jabColClass} px-1 mb-1">
                                    <input type="text" class="emp-mini-input" value="${escHtml(emp.jabatan || '')}"
                                           placeholder="${escHtml(state.header_jabatan || 'Jabatan')}"
                                           oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'jabatan', this.value)">
                                </div>`;
                        }
                        if (jmlKol >= 4) {
                            const col4Class = (jmlKol === 4) ? 'col-md-6' : 'col-md-4';
                            if (isLokus) {
                                extraInputs += `
                                    <div class="${col4Class} px-1 mb-1">
                                        <input type="text" class="emp-mini-input" value="${escHtml((emp.lokasi || '').replace(/\n/g, ' | '))}"
                                               placeholder="${escHtml(state.header_lokasi || 'Kab/Kota | (Lokus)')}"
                                               title="Gunakan tanda | untuk pindah baris di dalam sel Lokasi"
                                               oninput="window._sptEditEmpLokasi(${sIdx}, ${iIdx}, this.value)">
                                    </div>`;
                            } else {
                                extraInputs += `
                                    <div class="${col4Class} px-1 mb-1">
                                        <input type="text" class="emp-mini-input" value="${escHtml(emp.peran || '')}"
                                               placeholder="${escHtml(state.header_keterangan || 'Keterangan / Peran')}"
                                               oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'peran', this.value)">
                                    </div>`;
                            }
                        }
                        if (jmlKol >= 5) {
                            if (isLokus) {
                                extraInputs += `
                                    <div class="col-md-4 px-1 mb-1">
                                        <input type="text" class="emp-mini-input" value="${escHtml(emp.tanggal || emp.kolom5 || '')}"
                                               placeholder="${escHtml(state.header_tanggal || 'Tanggal Kegiatan')}"
                                               oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'tanggal', this.value)">
                                    </div>`;
                            } else {
                                extraInputs += `
                                    <div class="col-md-4 px-1 mb-1">
                                        <input type="text" class="emp-mini-input" value="${escHtml(emp.kolom5 || emp.tanggal || '')}"
                                               placeholder="${escHtml(state.header_kolom5 || 'Keterangan 2')}"
                                               oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'kolom5', this.value)">
                                    </div>`;
                            }
                        }
                    }

                    html += `
                    <div class="emp-item-card">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge badge-dark" style="font-size:11px; border:1px solid var(--border);">#${iIdx + 1}</span>
                            <div class="d-flex" style="gap:4px;">
                                <button type="button" class="spt-chip-btn py-0 px-2" onclick="window._sptMoveEmp(${sIdx}, ${iIdx}, -1)" ${iIdx === 0 ? 'disabled' : ''} title="Naikkan">&uarr;</button>
                                <button type="button" class="spt-chip-btn py-0 px-2" onclick="window._sptMoveEmp(${sIdx}, ${iIdx}, 1)" ${iIdx === items.length - 1 ? 'disabled' : ''} title="Turunkan">&darr;</button>
                                <button type="button" class="spt-chip-btn text-danger py-0 px-2" onclick="window._sptRemoveEmp(${sIdx}, ${iIdx})" title="Hapus baris">&times;</button>
                            </div>
                        </div>
                        <div class="row no-gutters" style="margin:0 -3px;">
                            <div class="col-md-5 px-1 mb-1">
                                <input type="text" class="emp-mini-input font-weight-bold" value="${escHtml(emp.nama || '')}"
                                       placeholder="Nama Lengkap & Gelar"
                                       oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'nama', this.value)">
                            </div>
                            <div class="col-md-4 px-1 mb-1">
                                <input type="text" class="emp-mini-input" value="${escHtml(emp.nip || '')}"
                                       placeholder="NIP (opsional)"
                                       oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'nip', this.value)">
                            </div>
                            <div class="col-md-3 px-1 mb-1">
                                <input type="text" class="emp-mini-input" value="${escHtml(emp.golongan || '')}"
                                       placeholder="Pangkat/Gol"
                                       oninput="window._sptEditEmp(${sIdx}, ${iIdx}, 'golongan', this.value)">
                            </div>
                            ${extraInputs}
                        </div>
                    </div>`;
                });
            }

            html += `</div>`;
        });

        container.innerHTML = html;
    }

    // ── RENDER LIVE A4 PREVIEW (IDENTIK 1:1 DENGAN SptDocxGenerator.php) ──
    function flattenEmployees() {
        const out = [];
        (state.seksi || []).forEach(sec => {
            (sec.items || []).forEach(it => {
                if (String(it.nama || '').trim() !== '') {
                    out.push(it);
                }
            });
        });
        return out;
    }

    function buildIdentityCellHtml(emp) {
        const lines = [escHtml(emp.nama || '-')];
        if (state.tampil_nip_golongan !== false) {
            const nip = String(emp.nip || '').trim();
            const gol = String(emp.golongan || '').trim();
            if (nip !== '' && nip !== '-') {
                lines.push(escHtml(/^nip/i.test(nip) ? nip : ('NIP ' + nip)));
            }
            if (gol !== '' && gol !== '-') {
                lines.push(escHtml(gol));
            }
        }
        return lines.join('<br>');
    }

    function buildLokusTableHtml(employees) {
        const list = employees.length > 0 ? employees : [{ nama: '-', nip: '', golongan: '', jabatan: '-', lokasi: '-', tanggal: '', kolom5: '-' }];
        const jmlKol = getJumlahKolom();
        const widths = getColWidthPercents(jmlKol);
        const mergeLok = state.merge_lokasi !== false;

        const allHeads = [
            escHtml(state.header_no || 'No'),
            escHtml(state.header_nama || 'Nama/NIP/Golongan'),
            escHtml(state.header_jabatan || 'Jabatan'),
            escHtml(state.header_lokasi || 'Kab/Kota (Lokasi)'),
            escHtml(state.header_tanggal || state.header_kolom5 || 'Tanggal Kegiatan')
        ].slice(0, jmlKol);

        const getCol5 = (it) => {
            const t = String(it.tanggal || '').trim();
            return t !== '' ? t : String(it.kolom5 || '').trim();
        };

        const n = list.length;
        const lokSpan = new Array(n).fill(1);
        const kol5Span = new Array(n).fill(1);

        if (mergeLok && jmlKol >= 4) {
            for (let i = 0; i < n; i++) {
                if (lokSpan[i] === 0) continue;
                const curL = String(list[i].lokasi || '').trim();
                if (curL === '') continue;
                let span = 1;
                while (i + span < n && String(list[i + span].lokasi || '').trim() === curL) {
                    lokSpan[i + span] = 0;
                    span++;
                }
                lokSpan[i] = span;
            }
            if (jmlKol >= 5) {
                for (let i = 0; i < n; i++) {
                    if (kol5Span[i] === 0) continue;
                    const curL = String(list[i].lokasi || '').trim();
                    const curT = getCol5(list[i]);
                    if (curT === '') continue;
                    let span = 1;
                    while (
                        i + span < n &&
                        getCol5(list[i + span]) === curT &&
                        String(list[i + span].lokasi || '').trim() === curL
                    ) {
                        kol5Span[i + span] = 0;
                        span++;
                    }
                    kol5Span[i] = span;
                }
            }
        }

        let html = `<table class="a4-table-bordered"><thead><tr>`;
        allHeads.forEach((h, idx) => {
            html += `<th style="width:${widths[idx]};">${h}</th>`;
        });
        html += `</tr></thead><tbody>`;

        for (let i = 0; i < n; i++) {
            const emp = list[i];
            html += `<tr>`;
            html += `<td style="text-align:center;">${i + 1}</td>`;
            html += `<td style="text-align:left;">${buildIdentityCellHtml(emp)}</td>`;
            if (jmlKol >= 3) {
                html += `<td style="text-align:left;">${nl2brEsc(emp.jabatan || '')}</td>`;
            }
            if (jmlKol >= 4 && lokSpan[i] > 0) {
                html += `<td rowspan="${lokSpan[i]}" style="text-align:center;">${nl2brEsc(emp.lokasi || '')}</td>`;
            }
            if (jmlKol >= 5 && kol5Span[i] > 0) {
                html += `<td rowspan="${kol5Span[i]}" style="text-align:center;">${nl2brEsc(getCol5(emp))}</td>`;
            }
            html += `</tr>`;
        }

        html += `</tbody></table>`;
        return html;
    }

    function buildSeksiTablesHtml() {
        const jmlKol = getJumlahKolom();
        const widths = getColWidthPercents(jmlKol);
        const hNo   = escHtml(state.header_no || 'No');
        const hNama = escHtml(state.header_nama || 'Nama');
        const hJab  = escHtml(state.header_jabatan || 'Jabatan');
        const hKet  = escHtml(state.header_keterangan || 'Keterangan');
        const hKol5 = escHtml(state.header_kolom5 || state.header_tanggal || 'Keterangan 2');
        const heads = [hNo, hNama, hJab, hKet, hKol5].slice(0, jmlKol);
        const showJudulSeksi = state.selalu_tampil_judul_seksi !== false;

        const validSeksi = (state.seksi || []).map(s => ({
            judul_seksi: String(s.judul_seksi || '').trim(),
            items: (s.items || []).filter(it => String(it.nama || '').trim() !== '')
        }));

        const filledSeksi = validSeksi.filter(s => s.items.length > 0);
        let html = '';

        if (filledSeksi.length === 0) {
            const firstJudul = (validSeksi[0] && validSeksi[0].judul_seksi) ? validSeksi[0].judul_seksi : '';
            if (showJudulSeksi && firstJudul !== '') {
                html += `<p data-keep-next="1" style="font-weight:bold; margin:4pt 0 4pt 0;">${escHtml(firstJudul)}</p>`;
            }
            html += `<table class="a4-table-bordered"><thead><tr>`;
            heads.forEach((h, idx) => { html += `<th style="width:${widths[idx]};">${h}</th>`; });
            html += `</tr></thead><tbody><tr>`;
            for (let c = 0; c < jmlKol; c++) {
                html += `<td style="text-align:${c === 1 || c === 2 ? 'left' : 'center'};">${c === 0 ? '1' : '-'}</td>`;
            }
            html += `</tr></tbody></table>`;
            return html;
        }

        filledSeksi.forEach((sec, idx) => {
            if (showJudulSeksi && sec.judul_seksi !== '') {
                html += `<p data-keep-next="1" style="font-weight:bold; margin:${idx === 0 ? '4pt' : '10pt'} 0 4pt 0;">${escHtml(sec.judul_seksi)}</p>`;
            }

            html += `<table class="a4-table-bordered"><thead><tr>`;
            heads.forEach((h, cIdx) => { html += `<th style="width:${widths[cIdx]};">${h}</th>`; });
            html += `</tr></thead><tbody>`;

            sec.items.forEach((emp, i) => {
                const jab  = String(emp.jabatan || emp.instansi || '').trim();
                const ket  = String(emp.peran || emp.lokasi || '').trim();
                const kol5 = String(emp.kolom5 || emp.tanggal || '').trim();
                html += `<tr>`;
                html += `<td style="text-align:center;">${i + 1}</td>`;
                html += `<td style="text-align:left;">${buildIdentityCellHtml(emp)}</td>`;
                if (jmlKol >= 3) html += `<td style="text-align:left;">${nl2brEsc(jab)}</td>`;
                if (jmlKol >= 4) html += `<td style="text-align:center;">${nl2brEsc(ket)}</td>`;
                if (jmlKol >= 5) html += `<td style="text-align:center;">${nl2brEsc(kol5)}</td>`;
                html += `</tr>`;
            });
            html += `</tbody></table>`;
        });

        return html;
    }

    function buildPeroranganHtml(employees) {
        const list = employees.length > 0 ? employees : [{ nama: '-', nip: '-', golongan: '-', jabatan: '-', instansi: 'BGTK Provinsi Lampung' }];
        const multi = list.length > 1;
        const cg = multi
            ? '<colgroup><col style="width:26pt"><col style="width:118pt"><col style="width:14pt"><col></colgroup>'
            : '<colgroup><col style="width:118pt"><col style="width:14pt"><col></colgroup>';
        let html = `<table class="a4-table-borderless">${cg}<tbody>`;
        list.forEach((emp, idx) => {
            const fields = [
                ['nama', emp.nama || '-', true],
                ['NIP', emp.nip || '-', false],
                ['pangkat/golongan', emp.golongan || '-', false],
                ['jabatan', emp.jabatan || '-', false],
                ['unit kerja', emp.instansi || 'BGTK Provinsi Lampung', false]
            ];
            fields.forEach((f, fIdx) => {
                const padB = (fIdx === fields.length - 1) ? '7pt' : '1.5pt';
                html += `<tr>`;
                if (multi) {
                    html += `<td style="width:26pt; padding-bottom:${padB};">${fIdx === 0 ? (idx + 1) + '.' : ''}</td>`;
                }
                html += `<td style="width:118pt; padding-bottom:${padB};">${escHtml(f[0])}</td>`;
                html += `<td style="width:14pt; text-align:center; padding-bottom:${padB};">:</td>`;
                html += `<td style="padding-bottom:${padB}; ${f[2] ? 'font-weight:bold;' : ''}">${escHtml(String(f[1]).trim() || '-')}</td>`;
                html += `</tr>`;
            });
        });
        html += `</tbody></table>`;
        return html;
    }

    function buildSignatureBlockHtml(includeTembusan) {
        const kota = String(state.kota_penetapan || '').trim();
        const tgl  = String(state.tanggal_surat_teks || '').trim();
        let jab    = String(state.jabatan_penandatangan || 'Kepala,').trim() || 'Kepala,';
        const nama = String(state.nama_penandatangan || 'Hendra Apriawan').trim() || 'Hendra Apriawan';
        const nip  = String(state.nip_penandatangan || '').trim();

        if (!jab.endsWith(',')) jab += ',';

        const barisTanggal = (kota && tgl) ? (kota + ', ' + tgl) : (tgl || kota);
        const ttdUri = String(state.ttd_data_uri || '').trim();
        const ttdH   = clampNum(state.ttd_height_cm, 1.0, 4.0, 1.8);

        let html = `<div style="margin-left:56.7%; margin-top:8pt;">`;
        if (barisTanggal) {
            html += `<p style="margin-bottom:2pt;">${escHtml(barisTanggal)}</p>`;
        }
        html += `<p style="margin-bottom:4pt;">${escHtml(jab)}</p>`;
        if (ttdUri !== '') {
            html += `<div style="padding:2pt 0 4pt 0;"><img src="${escHtml(ttdUri)}" alt="TTD" style="height:${ttdH}cm; max-width:4.5cm; width:auto; object-fit:contain; display:block;"></div>`;
        } else {
            html += `<div style="height:42pt;"></div>`;
        }
        html += `<p style="font-weight:bold; margin-bottom:${nip ? '1pt' : '8pt'};">${escHtml(nama)}</p>`;
        if (nip) {
            const nipTxt = /^nip/i.test(nip) ? nip : ('NIP ' + nip);
            html += `<p style="margin-bottom:8pt;">${escHtml(nipTxt)}</p>`;
        }
        html += `</div>`;

        if (includeTembusan) {
            const tList = (state.tembusan_list || []).map(t => String(t || '').trim()).filter(Boolean);
            if (tList.length > 0) {
                html += `<div style="margin-top:6pt;">`;
                html += `<p style="margin-bottom:2pt;">Tembusan:</p>`;
                if (tList.length === 1) {
                    html += `<p style="margin-bottom:0;">${escHtml(tList[0])}</p>`;
                } else {
                    tList.forEach((t, idx) => {
                        html += `<p style="margin-bottom:1pt;">${idx + 1}. ${escHtml(t)}</p>`;
                    });
                }
                html += `</div>`;
            }
        }
        return html;
    }

    function renderA4Preview() {
        const scrollBox = document.getElementById('previewScrollBox');
        const prevScroll = scrollBox ? scrollBox.scrollTop : 0;
        const fmt = state.model_format || 'tabel_lokus';
        const allEmployees = flattenEmployees();
        const isBookman = String(state.font_family || 'Arial').toLowerCase().includes('bookman');
        const paperClass = isBookman ? 'a4-paper font-bookman' : 'a4-paper';

        const mTop    = clampNum(state.margin_top,    0.5, 5.0, 1.4);
        const mBottom = clampNum(state.margin_bottom, 0.5, 5.0, 2.0);
        const mLeft   = clampNum(state.margin_left,   0.5, 5.0, 2.2);
        const mRight  = clampNum(state.margin_right,  0.5, 5.0, 2.0);
        const paperStyle = `padding:${mTop}cm ${mRight}cm ${mBottom}cm ${mLeft}cm;`;

        let page1 = `<div class="${paperClass}" style="${paperStyle}">`;

        // 1. Kop Surat
        if (state.pakai_kop) {
            page1 += `<div style="margin-bottom:8pt;"><img src="${escHtml(KOP_IMG_URL)}" alt="Kop BGTK Provinsi Lampung" style="width:100%; aspect-ratio:723/103; height:auto; display:block;"></div>`;
        }

        // 2. Judul & Nomor
        const nomorRaw = String(state.nomor_surat || '').trim();
        let nomorTampil = '';
        if (nomorRaw === '') {
            nomorTampil = 'Nomor &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        } else if (/^nomor/i.test(nomorRaw)) {
            nomorTampil = escHtml(nomorRaw);
        } else {
            nomorTampil = 'Nomor ' + escHtml(nomorRaw);
        }

        page1 += `<p style="text-align:center; font-weight:bold; margin-top:4pt; margin-bottom:1pt;">SURAT TUGAS</p>`;
        page1 += `<p style="text-align:center; margin-bottom:11pt;">${nomorTampil}</p>`;

        // 3. Pembuka
        if (state.gaya_pembuka === 'menugaskan') {
            page1 += `<p data-keep-next="1" style="text-align:center; font-weight:bold; margin:4pt 0 8pt 0;">MENUGASKAN:</p>`;
            page1 += `<p data-keep-next="1" style="margin-bottom:6pt;">Kepada :</p>`;
        } else {
            const pembuka = String(state.kalimat_pembuka || 'Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung menugasi:').trim();
            page1 += `<p data-keep-next="1" style="text-align:justify; margin-bottom:7pt;">${nl2brEsc(pembuka)}</p>`;
        }

        // 5. Daftar Pegawai
        if (fmt === 'lampiran') {
            const teksTerlampir = String(state.teks_kepada_lampiran || 'Pegawai yang namanya tercantum dalam lampiran surat tugas ini,').trim();
            page1 += `<p style="text-align:justify; margin-bottom:8pt;">${nl2brEsc(teksTerlampir)}</p>`;
        } else if (fmt === 'perorangan') {
            page1 += buildPeroranganHtml(allEmployees);
        } else if (fmt === 'tabel_seksi') {
            page1 += buildSeksiTablesHtml();
        } else {
            const sub = String(state.subjudul_tabel || '').trim();
            if (sub !== '') {
                page1 += `<p data-keep-next="1" style="font-weight:bold; margin:4pt 0 4pt 0;">${escHtml(sub)}</p>`;
            }
            page1 += buildLokusTableHtml(allEmployees);
        }

        // 6. Uraian Tugas, Waktu & Tempat
        const uraian = String(state.uraian_tugas || '').trim();
        const hariTgl = String(state.hari_tanggal || '').trim();
        const pembukaan = String(state.pembukaan || '').trim();
        const pukul = String(state.pukul || '').trim();
        const tempat = String(state.tempat_kegiatan || '').trim();
        const alamat = String(state.alamat_kegiatan || '').trim();

        if (state.gaya_isi === 'naratif') {
            const narasi = uraian || ('untuk melaksanakan tugas pada ' + (hariTgl || 'jadwal sebagaimana tersebut di atas') + (tempat ? ' di ' + tempat : '') + '.');
            page1 += `<p style="text-align:justify; margin-top:4pt; margin-bottom:6pt;">${nl2brEsc(narasi)}</p>`;
        } else {
            const pengantar = uraian || 'untuk melaksanakan kegiatan yang akan dilaksanakan pada:';
            page1 += `<p data-keep-next="1" style="text-align:justify; margin-top:4pt; margin-bottom:5pt;">${nl2brEsc(pengantar)}</p>`;

            const detailRows = [];
            if (hariTgl) detailRows.push(['hari, tanggal', nl2brEsc(hariTgl)]);
            if (pembukaan) detailRows.push(['pembukaan', nl2brEsc(pembukaan)]);
            if (pukul) detailRows.push(['pukul', nl2brEsc(pukul)]);
            const tempatFull = (tempat && alamat) ? (nl2brEsc(tempat) + '<br>' + nl2brEsc(alamat)) : nl2brEsc(tempat || alamat);
            if (tempatFull) detailRows.push(['tempat', tempatFull]);

            if (detailRows.length > 0) {
                page1 += `<table class="a4-table-borderless" style="margin-bottom:6pt;"><colgroup><col style="width:22pt"><col style="width:95pt"><col style="width:12pt"><col></colgroup><tbody>`;
                detailRows.forEach(r => {
                    page1 += `<tr>
                        <td style="width:22pt;"></td>
                        <td style="width:95pt;">${escHtml(r[0])}</td>
                        <td style="width:12pt; text-align:center;">:</td>
                        <td>${r[1]}</td>
                    </tr>`;
                });
                page1 += `</tbody></table>`;
            }
        }

        // 7. Penutup
        const penutup = String(state.kalimat_penutup || '').trim();
        if (penutup !== '') {
            page1 += `<p style="text-align:justify; margin-top:6pt; margin-bottom:10pt;">${nl2brEsc(penutup)}</p>`;
        }

        // 8. Blok Tanda Tangan & Tembusan
        page1 += buildSignatureBlockHtml(true);
        page1 += `</div>`;

        // 9. Halaman Kedua (Jika Format Lampiran)
        let page2 = '';
        if (fmt === 'lampiran') {
            const nomorLamp = nomorRaw;
            const tglLamp = String(state.tanggal_surat_teks || '').trim();
            const judulLamp = String(state.judul_lampiran || state.subjudul_tabel || '').trim();

            page2 += `<div class="${paperClass}" style="${paperStyle}">`;
            page2 += `<p data-keep-next="1" style="margin-bottom:2pt;">Lampiran Surat Tugas Kepala BGTK Provinsi Lampung</p>`;
            page2 += `<table class="a4-table-borderless" data-keep-next="1" style="margin-bottom:10pt;"><colgroup><col style="width:60pt"><col style="width:12pt"><col></colgroup><tbody>
                <tr><td style="width:60pt;">Nomor</td><td style="width:12pt; text-align:center;">:</td><td>${escHtml(nomorLamp)}</td></tr>
                <tr><td>Tanggal</td><td style="text-align:center;">:</td><td>${escHtml(tglLamp)}</td></tr>
            </tbody></table>`;

            if (judulLamp !== '') {
                page2 += `<p data-keep-next="1" style="text-align:center; font-weight:bold; margin:6pt 0 10pt 0;">${nl2brEsc(judulLamp)}</p>`;
            }

            if ((state.jenis_tabel_lampiran || 'tabel_seksi') === 'tabel_lokus') {
                page2 += buildLokusTableHtml(allEmployees);
            } else {
                page2 += buildSeksiTablesHtml();
            }

            page2 += `<div style="margin-top:10pt;">${buildSignatureBlockHtml(false)}</div>`;
            page2 += `</div>`;
        }

        const container = document.getElementById('a4PreviewContainer');
        container.innerHTML = page1 + page2;
        if (typeof window.paginateA4Preview === 'function') {
            window.paginateA4Preview(container, { onImageLoad: () => renderA4Preview() });
        }
        if (typeof window.setPreviewZoom === 'function') {
            window.setPreviewZoom(currentZoom);
        }
        if (scrollBox) scrollBox.scrollTop = prevScroll;
    }

    // ── EVENT BINDING INPUT UTAMA ──
    function bindInputEvents() {
        const bindCheck = (id, key, refreshControls) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('change', function () {
                state[key] = this.checked;
                if (refreshControls) {
                    updateContextualControls();
                    renderSeksiEditor();
                }
                renderA4Preview();
            });
        };
        const bindText = (id, key, refreshControls) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', function () {
                state[key] = this.value;
                if (refreshControls) updateContextualControls();
                renderA4Preview();
            });
        };

        // Font selector di samping Live Preview A4
        document.getElementById('selFontFamily').addEventListener('change', function () {
            state.font_family = this.value;
            renderA4Preview();
        });

        // Margin atas, bawah, kiri, kanan
        const bindMargin = (id, key, defVal) => {
            const el = document.getElementById(id);
            el.addEventListener('input', function () {
                state[key] = clampNum(this.value, 0.5, 5.0, defVal);
                renderA4Preview();
            });
            el.addEventListener('change', function () {
                state[key] = clampNum(this.value, 0.5, 5.0, defVal);
                this.value = state[key];
                renderA4Preview();
            });
        };
        bindMargin('inpMarginTop',    'margin_top',    1.4);
        bindMargin('inpMarginBottom', 'margin_bottom', 2.0);
        bindMargin('inpMarginLeft',   'margin_left',   2.2);
        bindMargin('inpMarginRight',  'margin_right',  2.0);

        // Upload Gambar TTD (khusus Super Admin)
        if (IS_SUPER_ADMIN) {
            const fileTtd = document.getElementById('fileUploadTtd');
            if (fileTtd) {
                fileTtd.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    if (!/^image\/(png|jpe?g|webp)$/i.test(file.type)) {
                        alert('Format file tanda tangan harus berupa gambar PNG, JPG, atau WEBP.');
                        this.value = '';
                        return;
                    }
                    if (file.size > 4 * 1024 * 1024) {
                        alert('Ukuran file gambar tanda tangan maksimal 4 MB.');
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        const img = new Image();
                        img.onload = function () {
                            const maxDim = 650;
                            let w = img.naturalWidth || img.width;
                            let h = img.naturalHeight || img.height;
                            if (w > maxDim || h > maxDim) {
                                const ratio = Math.min(maxDim / w, maxDim / h);
                                w = Math.max(1, Math.round(w * ratio));
                                h = Math.max(1, Math.round(h * ratio));
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.clearRect(0, 0, w, h);
                            ctx.drawImage(img, 0, 0, w, h);
                            state.ttd_data_uri = canvas.toDataURL('image/png');
                            syncTtdControls();
                            renderA4Preview();
                        };
                        img.onerror = function () {
                            alert('Gagal membaca file gambar tanda tangan.');
                        };
                        img.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                    this.value = '';
                });
            }

            const inpTtdH = document.getElementById('inpTtdHeightCm');
            if (inpTtdH) {
                inpTtdH.addEventListener('input', function () {
                    state.ttd_height_cm = clampNum(this.value, 1.0, 4.0, 1.8);
                    renderA4Preview();
                });
                inpTtdH.addEventListener('change', function () {
                    state.ttd_height_cm = clampNum(this.value, 1.0, 4.0, 1.8);
                    this.value = state.ttd_height_cm;
                    renderA4Preview();
                });
            }
        }

        bindCheck('chkPakaiKop', 'pakai_kop', false);
        bindText('inpNomorSurat', 'nomor_surat', false);
        bindText('selGayaPembuka', 'gaya_pembuka', true);
        bindText('inpKalimatPembuka', 'kalimat_pembuka', false);

        document.getElementById('selModelFormat').addEventListener('change', function () {
            state.model_format = this.value;
            if (this.value === 'tabel_lokus' && state.header_nama === 'Nama') {
                state.header_nama = 'Nama/NIP/Golongan';
                document.getElementById('inpHeaderNama').value = state.header_nama;
            }
            updateContextualControls();
            renderSeksiEditor();
            renderA4Preview();
        });

        document.getElementById('selJumlahKolom').addEventListener('change', function () {
            state.jumlah_kolom = Math.min(5, Math.max(2, parseInt(this.value, 10) || 4));
            state.tampil_kolom_tanggal = (state.jumlah_kolom >= 5);
            updateContextualControls();
            renderSeksiEditor();
            renderA4Preview();
        });

        bindText('inpSubjudulTabel', 'subjudul_tabel', false);
        bindText('inpTeksKepadaLampiran', 'teks_kepada_lampiran', false);
        document.getElementById('selJenisTabelLampiran').addEventListener('change', function () {
            state.jenis_tabel_lampiran = this.value;
            updateContextualControls();
            renderSeksiEditor();
            renderA4Preview();
        });
        bindText('inpJudulLampiran', 'judul_lampiran', false);

        bindCheck('chkTampilNipGol', 'tampil_nip_golongan', false);
        bindCheck('chkMergeLokasi', 'merge_lokasi', false);
        bindCheck('chkSelaluJudulSeksi', 'selalu_tampil_judul_seksi', true);

        bindText('inpHeaderNo', 'header_no', false);
        bindText('inpHeaderNama', 'header_nama', false);
        bindText('inpHeaderJabatan', 'header_jabatan', true);
        bindText('inpHeaderLokasi', 'header_lokasi', true);
        bindText('inpHeaderTanggal', 'header_tanggal', true);
        bindText('inpHeaderKeterangan', 'header_keterangan', true);
        bindText('inpHeaderKolom5', 'header_kolom5', true);

        bindText('selGayaIsi', 'gaya_isi', true);
        bindText('inpUraianTugas', 'uraian_tugas', false);
        bindText('inpHariTanggal', 'hari_tanggal', false);
        bindText('inpPukul', 'pukul', false);
        bindText('inpPembukaan', 'pembukaan', false);
        bindText('inpTempatKegiatan', 'tempat_kegiatan', false);
        bindText('inpAlamatKegiatan', 'alamat_kegiatan', false);
        bindText('inpKalimatPenutup', 'kalimat_penutup', false);

        bindText('inpKotaPenetapan', 'kota_penetapan', false);
        bindText('inpTanggalSurat', 'tanggal_surat_teks', false);
        bindText('inpJabatanTtd', 'jabatan_penandatangan', false);
        bindText('inpNamaTtd', 'nama_penandatangan', false);
        bindText('inpNipTtd', 'nip_penandatangan', false);
    }

    // ── FUNGSI GLOBAL UNTUK HANDLER INLINE ──
    window.toggleSectionBody = function (bodyId, headerEl) {
        const body = document.getElementById(bodyId);
        const icon = headerEl.querySelector('i.fas');
        const hidden = body.style.display === 'none';
        body.style.display = hidden ? 'block' : 'none';
        if (icon) {
            icon.className = hidden ? 'fas fa-chevron-up text-muted' : 'fas fa-chevron-down text-muted';
        }
    };

    window.resetMarginDefault = function () {
        state.margin_top    = 1.4;
        state.margin_bottom = 2.0;
        state.margin_left   = 2.2;
        state.margin_right  = 2.0;
        document.getElementById('inpMarginTop').value    = state.margin_top;
        document.getElementById('inpMarginBottom').value = state.margin_bottom;
        document.getElementById('inpMarginLeft').value   = state.margin_left;
        document.getElementById('inpMarginRight').value  = state.margin_right;
        renderA4Preview();
    };

    window.hapusGambarTtd = function () {
        if (!IS_SUPER_ADMIN) return;
        state.ttd_data_uri = '';
        syncTtdControls();
        renderA4Preview();
    };

    window.tambahBarisTembusan = function () {
        state.tembusan_list.push('Yang bersangkutan');
        renderTembusanEditor();
        renderA4Preview();
    };
    window._sptUpdateTembusan = function (idx, val) {
        state.tembusan_list[idx] = val;
        renderA4Preview();
    };
    window._sptHapusTembusan = function (idx) {
        state.tembusan_list.splice(idx, 1);
        renderTembusanEditor();
        renderA4Preview();
    };

    window.tambahSeksiBaru = function () {
        const letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        const nextLetter = letters[state.seksi.length] || '';
        state.seksi.push({
            judul_seksi: (nextLetter ? nextLetter + '. ' : '') + 'PESERTA',
            kolom_jabatan: 'Jabatan',
            kolom_keterangan: 'Keterangan',
            items: []
        });
        state.selalu_tampil_judul_seksi = true;
        document.getElementById('chkSelaluJudulSeksi').checked = true;
        renderSeksiEditor();
        renderA4Preview();
    };

    window._sptUpdateJudulSeksi = function (sIdx, val) {
        state.seksi[sIdx].judul_seksi = val;
        renderA4Preview();
    };

    window._sptHapusSeksi = function (sIdx) {
        if (state.seksi.length <= 1) return;
        if (!confirm('Hapus seksi beserta daftar petugas di dalamnya?')) return;
        state.seksi.splice(sIdx, 1);
        renderSeksiEditor();
        renderA4Preview();
    };

    window.tambahPegawaiManual = function (sIdx) {
        state.seksi[sIdx].items.push({
            nip: '',
            nama: '',
            golongan: '',
            jabatan: '',
            peran: 'Peserta',
            lokasi: '',
            tanggal: '',
            kolom5: '',
            instansi: 'BGTK Provinsi Lampung'
        });
        renderSeksiEditor();
        renderA4Preview();
    };

    window._sptEditEmp = function (sIdx, iIdx, field, val) {
        state.seksi[sIdx].items[iIdx][field] = val;
        document.getElementById('badgeCountPetugas').textContent = countAllEmployees() + ' org';
        renderA4Preview();
    };

    window._sptEditEmpLokasi = function (sIdx, iIdx, rawVal) {
        state.seksi[sIdx].items[iIdx].lokasi = String(rawVal || '').replace(/\s*\|\s*/g, '\n');
        renderA4Preview();
    };

    window._sptMoveEmp = function (sIdx, iIdx, dir) {
        const arr = state.seksi[sIdx].items;
        const target = iIdx + dir;
        if (target < 0 || target >= arr.length) return;
        const tmp = arr[iIdx];
        arr[iIdx] = arr[target];
        arr[target] = tmp;
        renderSeksiEditor();
        renderA4Preview();
    };

    window._sptRemoveEmp = function (sIdx, iIdx) {
        state.seksi[sIdx].items.splice(iIdx, 1);
        renderSeksiEditor();
        renderA4Preview();
    };

    window.urutkanPerLokasi = function (sIdx) {
        state.seksi[sIdx].items.sort((a, b) => {
            const la = String(a.lokasi || '').toLowerCase();
            const lb = String(b.lokasi || '').toLowerCase();
            return la.localeCompare(lb, 'id');
        });
        renderSeksiEditor();
        renderA4Preview();
    };

    window.kosongkanSemuaPetugas = function () {
        if (countAllEmployees() === 0) return;
        if (!confirm('Kosongkan seluruh daftar pegawai yang ditugaskan?')) return;
        state.seksi = [{
            judul_seksi: 'A. DAFTAR PETUGAS',
            kolom_jabatan: 'Jabatan',
            kolom_keterangan: 'Keterangan',
            items: []
        }];
        renderSeksiEditor();
        renderA4Preview();
    };

    // ── MODAL MULTI-PILIH PEGAWAI BGTK ──
    window.bukaModalPilihPegawai = function (sIdx) {
        activeModalSeksiIdx = sIdx;
        document.getElementById('cariPegawaiModal').value = '';
        document.getElementById('batchLokasiOrPeran').value = '';
        document.getElementById('batchTanggalModal').value = '';
        renderDaftarModalPegawai('');
        $('#modalPilihPegawai').modal('show');
    };

    function renderDaftarModalPegawai(keyword) {
        const q = String(keyword || '').toLowerCase().trim();
        const box = document.getElementById('listPegawaiModal');
        const filtered = PEGAWAI_MASTER.filter(p => {
            if (!q) return true;
            return String(p.nama || '').toLowerCase().includes(q)
                || String(p.nip || '').toLowerCase().includes(q)
                || String(p.jabatan || '').toLowerCase().includes(q);
        });

        if (filtered.length === 0) {
            box.innerHTML = '<div class="p-3 text-center small text-muted">Tidak ditemukan pegawai dengan kata kunci tersebut.</div>';
            return;
        }

        box.innerHTML = filtered.map((p) => `
            <label class="pegawai-pick-row">
                <input type="checkbox" class="chk-pick-pegawai" value="${escHtml(p.nip)}"
                       data-nama="${escHtml(p.nama || '')}"
                       data-nip="${escHtml(p.nip || '')}"
                       data-golongan="${escHtml(p.golongan || '')}"
                       data-jabatan="${escHtml(p.jabatan || '')}">
                <div class="flex-grow-1" style="line-height:1.3;">
                    <div class="font-weight-bold" style="font-size:12.5px;">${escHtml(p.nama)}</div>
                    <small class="text-muted">NIP ${escHtml(p.nip || '-')} &bull; ${escHtml(p.golongan || '-')} &bull; ${escHtml(p.jabatan || '-')}</small>
                </div>
            </label>
        `).join('');
    }

    window.filterModalPegawai = function () {
        renderDaftarModalPegawai(document.getElementById('cariPegawaiModal').value);
    };

    window.toggleCheckAllPegawai = function (checked) {
        document.querySelectorAll('#listPegawaiModal .chk-pick-pegawai').forEach(cb => {
            cb.checked = checked;
        });
    };

    window.konfirmasiTambahPegawaiTerpilih = function () {
        const checked = document.querySelectorAll('#listPegawaiModal .chk-pick-pegawai:checked');
        if (checked.length === 0) {
            alert('Pilih minimal satu pegawai terlebih dahulu.');
            return;
        }
        const batchLokPeran = document.getElementById('batchLokasiOrPeran').value.trim();
        const batchKol5 = document.getElementById('batchTanggalModal').value.trim();

        const targetItems = state.seksi[activeModalSeksiIdx].items;
        checked.forEach(cb => {
            targetItems.push({
                nip: cb.getAttribute('data-nip') || '',
                nama: cb.getAttribute('data-nama') || '',
                golongan: cb.getAttribute('data-golongan') || '',
                jabatan: cb.getAttribute('data-jabatan') || '',
                peran: batchLokPeran || 'Petugas',
                lokasi: batchLokPeran.replace(/\s*\|\s*/g, '\n'),
                tanggal: batchKol5,
                kolom5: batchKol5,
                instansi: 'BGTK Provinsi Lampung'
            });
        });

        $('#modalPilihPegawai').modal('hide');
        renderSeksiEditor();
        renderA4Preview();
    };

    // ── HELPER FORMAT TANGGAL INDONESIA ──
    const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const NAMA_BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    function parseYmdLocal(ymd) {
        const parts = String(ymd || '').split('-');
        if (parts.length !== 3) return null;
        return new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
    }

    function fmtTglIndo(dt) {
        return dt.getDate() + ' ' + NAMA_BULAN[dt.getMonth()] + ' ' + dt.getFullYear();
    }

    window.terapkanFormatHariTanggal = function () {
        const d1 = parseYmdLocal(document.getElementById('helperTglMulai').value);
        const d2 = parseYmdLocal(document.getElementById('helperTglSelesai').value);
        if (!d1) {
            alert('Pilih Tanggal Mulai terlebih dahulu.');
            return;
        }
        let hasil = '';
        if (!d2 || d1.getTime() === d2.getTime()) {
            hasil = NAMA_HARI[d1.getDay()] + ', tanggal ' + fmtTglIndo(d1);
        } else {
            const hPart = NAMA_HARI[d1.getDay()] + ' s.d. ' + NAMA_HARI[d2.getDay()];
            let tPart = '';
            if (d1.getFullYear() === d2.getFullYear() && d1.getMonth() === d2.getMonth()) {
                tPart = d1.getDate() + ' s.d. ' + d2.getDate() + ' ' + NAMA_BULAN[d2.getMonth()] + ' ' + d2.getFullYear();
            } else {
                tPart = fmtTglIndo(d1) + ' s.d. ' + fmtTglIndo(d2);
            }
            hasil = hPart + ', tanggal ' + tPart;
        }
        state.hari_tanggal = hasil;
        document.getElementById('inpHariTanggal').value = hasil;
        renderA4Preview();
    };

    window.isiTanggalSuratDariKalender = function (ymd) {
        const dt = parseYmdLocal(ymd);
        if (!dt) return;
        state.tanggal_surat_teks = fmtTglIndo(dt);
        document.getElementById('inpTanggalSurat').value = state.tanggal_surat_teks;
        renderA4Preview();
    };

    window.resetKalimatPenutup = function () {
        state.kalimat_penutup = DEFAULT_PENUTUP;
        document.getElementById('inpKalimatPenutup').value = DEFAULT_PENUTUP;
        renderA4Preview();
    };

    window.pilihPresetPejabat = function (idxStr) {
        if (idxStr === '') return;
        const p = PEJABAT_PRESETS[parseInt(idxStr, 10)];
        if (!p) return;
        state.jabatan_penandatangan = p.jabatan;
        state.nama_penandatangan = p.nama;
        state.nip_penandatangan = p.nip;
        document.getElementById('inpJabatanTtd').value = p.jabatan;
        document.getElementById('inpNamaTtd').value = p.nama;
        document.getElementById('inpNipTtd').value = p.nip;
        renderA4Preview();
    };

    // ── ZOOM PRATINJAU A4 RESPONSIF ──
    window.setPreviewZoom = function (z) {
        currentZoom = z;
        const holder = document.getElementById('a4ScaleHolder');
        holder.style.transform = 'scale(' + z + ')';
        requestAnimationFrame(() => {
            const inner = document.getElementById('a4PreviewContainer');
            holder.style.height = Math.ceil(inner.offsetHeight * z) + 'px';
        });
    };

    function autoFitPreviewZoom() {
        const box = document.getElementById('previewScrollBox');
        if (!box) return;
        const availW = box.clientWidth - 28;
        const a4Px = 794; // 210mm @ 96dpi
        const ratio = Math.min(1, Math.max(0.45, +(availW / a4Px).toFixed(2)));
        window.setPreviewZoom(ratio);
    }

    // ── SUBMIT SIMPAN & DOWNLOAD WORD (.DOCX) ──
    window.submitSimpanDraft = function (afterAction) {
        const judul = document.getElementById('inputJudulDraft').value.trim() || 'Draft Surat Tugas BGTK';
        document.getElementById('hiddenJudulDraft').value = judul;
        document.getElementById('hiddenPayloadJson').value = JSON.stringify(state);
        document.getElementById('hiddenAfterAction').value = afterAction || 'stay';
        document.getElementById('formSimpanDraft').submit();
    };

    window.submitDownloadLangsung = function () {
        const judul = document.getElementById('inputJudulDraft').value.trim() || 'Draft_SPT_BGTK';
        document.getElementById('dlJudulDraft').value = judul;
        document.getElementById('dlPayloadJson').value = JSON.stringify(state);
        document.getElementById('formDownloadLangsung').submit();
    };

    // Inisialisasi saat halaman siap
    bindInputEvents();
    syncFormFromState();
    autoFitPreviewZoom();
    window.addEventListener('resize', autoFitPreviewZoom);
})();
</script>
<?= $this->endSection() ?>
