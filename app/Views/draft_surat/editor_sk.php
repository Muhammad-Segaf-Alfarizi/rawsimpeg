<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isSuperAdmin = (($role ?? session()->get('role')) === 'super_admin');
?>

<style>
    .sk-toolbar {
        position: sticky;
        top: 68px;
        z-index: 820;
        background: var(--bg-card);
        border: 1px solid rgba(245, 158, 11, 0.45);
        border-radius: var(--radius);
        padding: 12px 16px;
        margin-bottom: 16px;
        box-shadow: var(--shadow);
    }
    .sk-section-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        margin-bottom: 14px;
        overflow: hidden;
    }
    .sk-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        background: rgba(245, 158, 11, 0.08);
        border-bottom: 1px solid var(--border);
        cursor: pointer;
        user-select: none;
    }
    .sk-section-header:hover {
        background: rgba(245, 158, 11, 0.14);
    }
    .sk-section-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .sk-section-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #f59e0b;
        color: #0f172a;
        font-size: 11.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sk-section-body {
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
        border-color: #f59e0b !important;
        box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.2) !important;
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
        border-color: #f59e0b;
        color: #fbbf24;
        background: rgba(245, 158, 11, 0.12);
    }
    .spt-chip-btn.active {
        border-color: #f59e0b;
        background: #f59e0b;
        color: #0f172a;
        font-weight: 700;
    }
    .spt-chip-btn.active:hover {
        background: #d97706;
        color: #0f172a;
    }
    [data-theme="light"] .spt-chip-btn:hover {
        color: #b45309;
    }
    [data-theme="light"] .spt-chip-btn.active,
    [data-theme="light"] .spt-chip-btn.active:hover {
        color: #0f172a;
    }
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
    .konsiderans-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 8px;
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 8px 10px;
    }
    .konsiderans-letter {
        min-width: 24px;
        height: 24px;
        border-radius: 6px;
        background: rgba(245, 158, 11, 0.16);
        color: #fbbf24;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }
    [data-theme="light"] .konsiderans-letter {
        color: #b45309;
    }
    .lampiran-box {
        background: rgba(245, 158, 11, 0.04);
        border: 1px solid var(--border);
        border-left: 4px solid #f59e0b;
        border-radius: var(--radius-sm);
        padding: 12px;
        margin-bottom: 14px;
    }
    .subseksi-box {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-left: 3px solid var(--accent);
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 10px;
    }
    .emp-mini-input {
        width: 100%;
        background: var(--bg-secondary);
        color: var(--text-primary);
        border: 1px solid var(--border);
        border-radius: 5px;
        padding: 4px 7px;
        font-size: 12px;
    }
    .emp-mini-input:focus {
        outline: none;
        border-color: #f59e0b;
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
        margin-bottom: 20px;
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
        margin: 0 0 4pt 0;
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
        padding: 1.5pt 4pt 3pt 0;
        vertical-align: top;
    }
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
        background: rgba(245, 158, 11, 0.1);
    }
</style>

<!-- ── STICKY TOP ACTION BAR ── -->
<div class="sk-toolbar">
    <div class="row align-items-center">
        <div class="col-xl-6 col-lg-12 mb-2 mb-xl-0">
            <div class="d-flex align-items-center" style="gap:10px;">
                <a href="<?= base_url('draft-surat') ?>" class="btn btn-sm btn-outline-secondary" title="Kembali ke Daftar Draft">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <span class="badge badge-warning text-dark px-2 py-1 font-weight-bold" style="font-size:12px;">
                    <i class="fas fa-gavel mr-1"></i>DRAFT SK
                </span>
                <div class="flex-grow-1">
                    <input type="text" id="inputJudulDraft" class="form-control form-control-sm spt-input font-weight-bold"
                           value="<?= esc($judulDraft) ?>"
                           placeholder="Judul Arsip Draft SK (misal: SK OJT 1 PKGSD-MBI / SK Tim Diseminasi BK)">
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-12">
            <div class="d-flex flex-wrap justify-content-xl-end align-items-center" style="gap:7px;">
                <?php if (empty($idDraft)): ?>
                    <a href="<?= base_url('draft-surat/buat') ?>" class="btn btn-sm btn-outline-info font-weight-bold">
                        <i class="fas fa-exchange-alt mr-1"></i> Beralih ke SPT
                    </a>
                <?php endif; ?>
                <button type="button" onclick="submitSimpanDraft('stay')" class="btn btn-sm btn-primary font-weight-bold px-3">
                    <i class="fas fa-save mr-1"></i> Simpan Draft
                </button>
                <button type="button" onclick="submitDownloadLangsung()" class="btn btn-sm btn-info font-weight-bold px-3" title="Unduh langsung file Word (.docx) SK">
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
    <input type="hidden" name="jenis_dokumen" value="sk">
    <input type="hidden" name="judul_draft" id="hiddenJudulDraft" value="">
    <input type="hidden" name="payload_json" id="hiddenPayloadJson" value="">
    <input type="hidden" name="after_action" id="hiddenAfterAction" value="stay">
</form>

<form id="formDownloadLangsung" action="<?= base_url('draft-surat/download-preview') ?>" method="post" class="d-none">
    <?= csrf_field() ?>
    <input type="hidden" name="id_draft" value="<?= (int) ($idDraft ?? 0) ?>">
    <input type="hidden" name="jenis_dokumen" value="sk">
    <input type="hidden" name="judul_draft" id="dlJudulDraft" value="">
    <input type="hidden" name="payload_json" id="dlPayloadJson" value="">
</form>

<!-- ── LAYOUT 2 KOLOM: EDITOR KIRI + LIVE A4 PREVIEW KANAN ── -->
<div class="row">
    <!-- KOLOM KIRI: FORM PENYUSUN SK -->
    <div class="col-xl-6 col-lg-6 mb-4">

        <!-- BAGIAN 1: KOP, MARGIN, NOMOR & JUDUL SK (TENTANG) -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec1', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">1</span>
                    Kepala Naskah (Kop), Margin, Nomor &amp; Judul SK (TENTANG)
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec1">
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
                                   class="form-control form-control-sm spt-input" style="width:62px; height:25px; padding:2px 5px;">
                            <span class="small text-muted" style="font-size:11px;">cm</span>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2" style="font-size:11px;" onclick="hapusGambarTtd()" title="Hapus TTD">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- PENGATURAN BATAS MARGIN KERTAS A4 (CM) -->
                <div class="p-2 mb-3 rounded" style="background:rgba(245, 158, 11, 0.05); border:1px solid var(--border);">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="spt-label mb-0"><i class="fas fa-ruler-combined text-warning mr-1"></i>Batas Margin Kertas A4 (cm)</label>
                        <button type="button" class="spt-chip-btn" onclick="resetMarginDefault()">Reset Default</button>
                    </div>
                    <div class="row">
                        <div class="col-6 col-sm-3 mb-1 mb-sm-0">
                            <small class="text-muted d-block" style="font-size:10.5px;">Atas (cm)</small>
                            <input type="number" id="inpMarginTop" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-6 col-sm-3 mb-1 mb-sm-0">
                            <small class="text-muted d-block" style="font-size:10.5px;">Bawah (cm)</small>
                            <input type="number" id="inpMarginBottom" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block" style="font-size:10.5px;">Kiri (cm)</small>
                            <input type="number" id="inpMarginLeft" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                        <div class="col-6 col-sm-3">
                            <small class="text-muted d-block" style="font-size:10.5px;">Kanan (cm)</small>
                            <input type="number" id="inpMarginRight" step="0.1" min="0.5" max="5.0" class="form-control form-control-sm spt-input">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-7 form-group mb-2">
                        <label class="spt-label">Pejabat Pembentuk Keputusan</label>
                        <input type="text" id="inpJabatanPembentuk" class="form-control form-control-sm spt-input"
                               placeholder="KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG">
                    </div>
                    <div class="col-md-5 form-group mb-2">
                        <label class="spt-label">Nomor SK</label>
                        <input type="text" id="inpNomorSurat" class="form-control form-control-sm spt-input"
                               placeholder="Contoh: 0459/B7.12/GT.03.00/<?= date('Y') ?>">
                    </div>
                </div>

                <div class="form-group mb-0">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-1" style="gap:6px;">
                        <label class="spt-label mb-0">Judul Penetapan SK (di bawah kata <strong>TENTANG</strong> — otomatis huruf kapital)</label>
                        <button type="button" class="spt-chip-btn" onclick="sinkronJudulKeDiktum()">
                            <i class="fas fa-sync-alt mr-1"></i>Sinkronkan ke Menimbang &amp; Diktum Pertama
                        </button>
                    </div>
                    <textarea id="inpJudulTentang" rows="3" class="form-control form-control-sm spt-input font-weight-bold"
                              placeholder="PENETAPAN TIM PANITIA, FASILITATOR DAN PESERTA&#10;KEGIATAN ...&#10;TAHUN <?= date('Y') ?>"></textarea>
                </div>
            </div>
        </div>

        <!-- BAGIAN 2: KONSIDERANS MENIMBANG -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec2', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">2</span>
                    Konsiderans "Menimbang:" (Latar Belakang Penetapan)
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec2">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                    <div class="d-flex flex-wrap align-items-center" style="gap:5px;">
                        <button type="button" class="spt-chip-btn" onclick="tambahPresetMenimbang('upt')">
                            <i class="fas fa-plus"></i> Poin Tupoksi UPT BGTK
                        </button>
                        <button type="button" class="spt-chip-btn" onclick="tambahPresetMenimbang('penutup')">
                            <i class="fas fa-magic"></i> Poin Penutup Menimbang Otomatis
                        </button>
                        <span class="small text-muted ml-1" style="font-size:11px;">Penomoran:</span>
                        <button type="button" id="btnNumMenimbangHuruf" class="spt-chip-btn active" onclick="setPenomoranKonsiderans('menimbang', 'huruf')">a, b, c</button>
                        <button type="button" id="btnNumMenimbangAngka" class="spt-chip-btn" onclick="setPenomoranKonsiderans('menimbang', 'angka')">1, 2, 3</button>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-warning py-1 px-2 font-weight-bold" style="font-size:11.5px;" onclick="tambahBarisMenimbang('')">
                        <i class="fas fa-plus mr-1"></i>Tambah Poin
                    </button>
                </div>
                <div id="wrapMenimbangList"></div>
            </div>
        </div>

        <!-- BAGIAN 3: KONSIDERANS MENGINGAT + BANK REGULASI -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec3', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">3</span>
                    Konsiderans "Mengingat:" (Landasan Hukum &amp; DIPA/DPA)
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                    <div class="d-flex flex-wrap align-items-center" style="gap:6px;">
                        <button type="button" class="btn btn-xs btn-warning text-dark font-weight-bold py-1 px-2" style="font-size:11.5px;" onclick="bukaModalBankRegulasi()">
                            <i class="fas fa-book-open mr-1"></i>Pilih dari Bank Regulasi BGTK
                        </button>
                        <span class="small text-muted" style="font-size:11px;">Penomoran:</span>
                        <button type="button" id="btnNumMengingatHuruf" class="spt-chip-btn active" onclick="setPenomoranKonsiderans('mengingat', 'huruf')">a, b, c</button>
                        <button type="button" id="btnNumMengingatAngka" class="spt-chip-btn" onclick="setPenomoranKonsiderans('mengingat', 'angka')">1, 2, 3</button>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-info py-1 px-2 font-weight-bold" style="font-size:11.5px;" onclick="tambahBarisMengingat('')">
                        <i class="fas fa-plus mr-1"></i>Tambah Manual
                    </button>
                </div>
                <div id="wrapMengingatList"></div>
            </div>
        </div>

        <!-- BAGIAN 4: BATANG TUBUH MEMUTUSKAN (MENETAPKAN & DIKTUM) -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec4', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">4</span>
                    Batang Tubuh "MEMUTUSKAN" (Menetapkan &amp; Diktum)
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec4">
                <div class="form-group mb-2">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-1" style="gap:6px;">
                        <label class="spt-label mb-0">Kalimat "Menetapkan :"</label>
                        <div class="d-flex" style="gap:5px;">
                            <button type="button" class="spt-chip-btn" onclick="setMenetapkanMode('ringkas')">Standar Ringkas</button>
                            <button type="button" class="spt-chip-btn" onclick="setMenetapkanMode('lengkap')">Sertakan TENTANG ...</button>
                        </div>
                    </div>
                    <textarea id="inpMenetapkanTeks" rows="2" class="form-control form-control-sm spt-input font-weight-bold"></textarea>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 pt-1" style="gap:8px;">
                    <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
                        <span class="small text-muted">Label Diktum:</span>
                        <button type="button" class="spt-chip-btn" onclick="konversiLabelDiktum('Pertama')">Pertama, Kedua...</button>
                        <button type="button" class="spt-chip-btn" onclick="konversiLabelDiktum('KESATU')">KESATU, KEDUA...</button>
                        <div class="custom-control custom-checkbox ml-1">
                            <input type="checkbox" class="custom-control-input" id="chkBoldLabelDiktum">
                            <label class="custom-control-label small" for="chkBoldLabelDiktum">Tebalkan Label</label>
                        </div>
                    </div>
                    <button type="button" class="btn btn-xs btn-outline-warning py-1 px-2 font-weight-bold" style="font-size:11.5px;" onclick="tambahDiktumBaru()">
                        <i class="fas fa-plus mr-1"></i>Tambah Diktum
                    </button>
                </div>

                <div class="d-flex flex-wrap mb-2" style="gap:5px;">
                    <button type="button" class="spt-chip-btn" onclick="setPresetBiayaDiktum('dipa')">
                        <i class="fas fa-coins"></i> Biaya DIPA BGTK Lampung
                    </button>
                    <button type="button" class="spt-chip-btn" onclick="setPresetBiayaDiktum('dpa')">
                        <i class="fas fa-coins"></i> Biaya DPA Kab/Kota
                    </button>
                    <small class="text-muted ml-1" style="font-size:11px;">Tip: apit dengan <code>**...**</code> untuk teks tebal; awali baris baru dengan <code>1.</code>, <code>2.</code> (atau klik <code>+1.</code>) untuk sub-poin bernomor otomatis.</small>
                </div>

                <div id="wrapDiktumList"></div>
            </div>
        </div>

        <!-- BAGIAN 5: MULTI-LAMPIRAN SK -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec5', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">5</span>
                    Multi-Lampiran SK (Struktur Program, Jadwal &amp; Daftar Tim/Peserta)
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec5">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:8px;">
                    <button type="button" class="btn btn-sm btn-info font-weight-bold" onclick="bukaModalTarikKegiatan()">
                        <i class="fas fa-cloud-download-alt mr-1"></i> Tarik SDM dari Kegiatan (Kode &amp; SDM)
                    </button>
                    <button type="button" class="btn btn-sm btn-warning text-dark font-weight-bold" onclick="tambahLampiranBaru()">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Lampiran Baru
                    </button>
                </div>
                <div id="wrapLampiranList"></div>
            </div>
        </div>

        <!-- BAGIAN 6: KAKI PENETAPAN SK & TEMBUSAN -->
        <div class="sk-section-card">
            <div class="sk-section-header" onclick="toggleSectionBody('skSec6', this)">
                <div class="sk-section-title">
                    <span class="sk-section-num">6</span>
                    Kaki Penetapan SK, Penandatangan &amp; Tembusan
                </div>
                <i class="fas fa-chevron-up text-muted"></i>
            </div>
            <div class="sk-section-body" id="skSec6">
                <div class="row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Ditetapkan di</label>
                        <input type="text" id="inpTempatPenetapan" class="form-control form-control-sm spt-input" placeholder="Bandar Lampung">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Pilih dari Kalender</label>
                        <input type="date" id="pickerTanggalSk" class="form-control form-control-sm spt-input">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Pada tanggal (kosongkan jika belum)</label>
                        <input type="text" id="inpTanggalSurat" class="form-control form-control-sm spt-input" placeholder="Contoh: 18 Juli <?= date('Y') ?>">
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label class="spt-label">Preset Cepat Pejabat Penandatangan</label>
                    <select id="selPresetPejabat" class="form-control form-control-sm spt-input">
                        <option value="">-- Pilih Preset Pejabat BGTK Lampung --</option>
                        <?php foreach ($pejabatOptions as $idx => $pj): ?>
                            <option value="<?= $idx ?>"><?= esc($pj['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Jabatan Penandatangan</label>
                        <input type="text" id="inpJabatanTtd" class="form-control form-control-sm spt-input" placeholder="Kepala,">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">Nama Pejabat</label>
                        <input type="text" id="inpNamaTtd" class="form-control form-control-sm spt-input" placeholder="Hendra Apriawan, S.T.">
                    </div>
                    <div class="col-md-4 form-group mb-2">
                        <label class="spt-label">NIP Pejabat (Opsional)</label>
                        <input type="text" id="inpNipTtd" class="form-control form-control-sm spt-input" placeholder="Kosongkan jika tanpa NIP">
                    </div>
                </div>

                <hr style="border-color:var(--border);">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="spt-label mb-0">Daftar Tembusan</label>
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

<!-- ── MODAL BANK REGULASI MENGINGAT ── -->
<div class="modal fade" id="modalBankRegulasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:var(--bg-card); color:var(--text-primary); border:1px solid var(--border-accent);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h6 class="modal-title font-weight-bold">
                    <i class="fas fa-book-open text-warning mr-2"></i>Bank Regulasi Konsiderans "Mengingat:" BGTK Lampung
                </h6>
                <button type="button" class="close" data-dismiss="modal" style="color:var(--text-primary);"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">Klik tombol <strong>+ Tambahkan</strong> pada regulasi yang ingin dimasukkan ke daftar <em>Mengingat:</em>.</p>
                <div class="pegawai-pick-list" id="listBankRegulasi" style="max-height:400px;"></div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Selesai</button>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL TARIK SDM DARI KEGIATAN (KODE & SDM) ── -->
<div class="modal fade" id="modalTarikKegiatanSk" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:var(--bg-card); color:var(--text-primary); border:1px solid var(--border-accent);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h6 class="modal-title font-weight-bold">
                    <i class="fas fa-cloud-download-alt text-info mr-2"></i>Tarik SDM dari Daftar Kegiatan (Kode &amp; SDM)
                </h6>
                <button type="button" class="close" data-dismiss="modal" style="color:var(--text-primary);"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="spt-label">Pilih Kegiatan</label>
                    <select id="selTarikIdKegiatan" class="form-control form-control-sm spt-input">
                        <option value="">-- Pilih Kode &amp; Nama Kegiatan --</option>
                        <?php foreach ($kegiatanRefList as $kr): ?>
                            <option value="<?= (int) $kr['id_kegiatan'] ?>">
                                [<?= (int) ($kr['tahun'] ?? date('Y')) ?>] Kode <?= esc($kr['kode_kegiatan']) ?> — <?= esc($kr['nama_kegiatan']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="spt-label">Masukkan Tabel SDM ke Lampiran</label>
                    <select id="selTargetLampiranImport" class="form-control form-control-sm spt-input"></select>
                </div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="chkSyncJudulDariKegiatan" checked>
                    <label class="custom-control-label small" for="chkSyncJudulDariKegiatan">
                        Sekaligus sesuaikan Judul SK (<code>TENTANG</code>) dan tanggal/lokasi pada Diktum Kedua
                    </label>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-info font-weight-bold px-3" id="btnKonfirmasiTarikKeg" onclick="jalankanTarikKegiatanSk()">
                    <i class="fas fa-download mr-1"></i> Tarik Data SDM
                </button>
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
                               placeholder="Cari nama, NIP, atau jabatan..." oninput="filterModalPegawai()">
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <input type="text" id="batchKolom4Modal" class="form-control form-control-sm spt-input"
                               placeholder="Set Kolom 4: Peran / Lokus (opsional)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" id="batchKolom5Modal" class="form-control form-control-sm spt-input"
                               placeholder="Set Kolom 5 (opsional)">
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">Centang pegawai yang ingin dimasukkan ke sub-tabel terpilih.</small>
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
                    <i class="fas fa-plus-circle mr-1"></i> Tambahkan ke Tabel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL PASTE MASSAL DARI EXCEL / SPREADSHEET ── -->
<div class="modal fade" id="modalPasteExcel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content" style="background:var(--bg-card); color:var(--text-primary); border:1px solid var(--border-accent);">
            <div class="modal-header" style="border-bottom:1px solid var(--border);">
                <h6 class="modal-title font-weight-bold">
                    <i class="fas fa-paste text-success mr-2"></i>Tempel Massal Data Peserta / Fasilitator dari Excel
                </h6>
                <button type="button" class="close" data-dismiss="modal" style="color:var(--text-primary);"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted mb-2">
                    Salin (<em>Copy</em>) baris dari Excel / Google Sheets lalu tempel (<em>Paste</em>) di bawah ini. Setiap kolom yang dipisahkan <code>Tab</code> akan otomatis dipetakan ke <strong>Nama | Kolom 3 (Instansi/Sekolah) | Kolom 4 (Kabupaten/Kelas/Peran) | Kolom 5</strong>. Nomor urut di kolom pertama Excel otomatis diabaikan jika berupa angka.
                </p>
                <textarea id="txtPasteExcelRows" rows="8" class="form-control form-control-sm spt-input"
                          placeholder="Contoh hasil copy dari Excel:&#10;1	KOMANG AYU ASTRIYANTI, S.PD.	SDN 2 SINAR PASMAH	LAMPUNG SELATAN&#10;2	NURUL ISTIQOMAH, S.PD.	SDN 1 TITIWANGI	LAMPUNG SELATAN"></textarea>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);">
                <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-success font-weight-bold px-3" onclick="prosesPasteExcel()">
                    <i class="fas fa-check mr-1"></i> Masukkan Baris ke Tabel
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
    const BANK_MENGINGAT  = <?= json_encode($bankMengingat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    const KOP_IMG_URL     = <?= json_encode(base_url('assets/img/kop_bgtk_lampung.png')) ?>;
    const TARIK_SK_URL    = <?= json_encode(base_url('draft-surat/tarik-kegiatan-sk')) ?>;

    let state = <?= json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
    let currentZoom = 0.62;
    let activeTargetLampIdx = 0;
    let activeTargetSeksiIdx = 0;

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function escNl(str) {
        return esc(str).replace(/\r\n|\r|\n/g, '<br>');
    }

    function formatInlineBoldHtml(str) {
        const safe = esc(str);
        return safe.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>').replace(/\r\n|\r|\n/g, '<br>');
    }

    function clampNum(val, min, max, def) {
        const n = parseFloat(val);
        if (isNaN(n)) return def;
        return Math.min(max, Math.max(min, n));
    }

    function indexToAlpha(idx) {
        idx = Math.max(0, idx);
        let letters = '';
        do {
            letters = String.fromCharCode(97 + (idx % 26)) + letters;
            idx = Math.floor(idx / 26) - 1;
        } while (idx >= 0);
        return letters;
    }

    function toRoman(num) {
        const map = [[10,'X'],[9,'IX'],[5,'V'],[4,'IV'],[1,'I']];
        let n = Math.max(1, num), out = '';
        for (const [v, s] of map) {
            while (n >= v) { out += s; n -= v; }
        }
        return out;
    }

    function ensureDefaults() {
        state.jenis_dokumen = 'sk';
        state.font_family   = (String(state.font_family || '').toLowerCase().includes('bookman')) ? 'Bookman Old Style' : 'Arial';
        state.margin_top    = clampNum(state.margin_top, 0.5, 5.0, 1.4);
        state.margin_bottom = clampNum(state.margin_bottom, 0.5, 5.0, 2.0);
        state.margin_left   = clampNum(state.margin_left, 0.5, 5.0, 2.2);
        state.margin_right  = clampNum(state.margin_right, 0.5, 5.0, 2.0);
        if (typeof state.pakai_kop === 'undefined') state.pakai_kop = true;
        if (typeof state.ttd_data_uri !== 'string') state.ttd_data_uri = '';
        state.ttd_height_cm = clampNum(state.ttd_height_cm, 1.0, 4.0, 1.8);
        state.penomoran_menimbang = (state.penomoran_menimbang === 'angka') ? 'angka' : 'huruf';
        state.penomoran_mengingat = (state.penomoran_mengingat === 'angka') ? 'angka' : 'huruf';
        if (!Array.isArray(state.menimbang_list)) state.menimbang_list = [];
        if (!Array.isArray(state.mengingat_list)) state.mengingat_list = [];
        if (!Array.isArray(state.diktum_list)) state.diktum_list = [];
        if (!Array.isArray(state.tembusan_list)) state.tembusan_list = ['Kepala Subbagian Umum Balai GTK Provinsi Lampung'];
        if (!Array.isArray(state.lampiran_list)) state.lampiran_list = [];
    }

    ensureDefaults();

    // ── SINKRONISASI FORM STATIS <-> STATE ──
    function hydrateStaticInputs() {
        document.getElementById('chkPakaiKop').checked          = !!state.pakai_kop;
        document.getElementById('selFontFamily').value          = state.font_family;
        document.getElementById('inpMarginTop').value           = state.margin_top;
        document.getElementById('inpMarginBottom').value        = state.margin_bottom;
        document.getElementById('inpMarginLeft').value          = state.margin_left;
        document.getElementById('inpMarginRight').value         = state.margin_right;
        document.getElementById('inpJabatanPembentuk').value    = state.jabatan_pembentuk || 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG';
        document.getElementById('inpNomorSurat').value          = state.nomor_surat || '';
        document.getElementById('inpJudulTentang').value        = state.judul_tentang || '';
        document.getElementById('inpMenetapkanTeks').value      = state.menetapkan_teks || 'KEPUTUSAN KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG';
        document.getElementById('chkBoldLabelDiktum').checked   = !!state.bold_label_diktum;
        document.getElementById('inpTempatPenetapan').value     = state.tempat_penetapan || 'Bandar Lampung';
        document.getElementById('inpTanggalSurat').value        = state.tanggal_surat_teks || '';
        document.getElementById('inpJabatanTtd').value          = state.jabatan_penandatangan || 'Kepala,';
        document.getElementById('inpNamaTtd').value             = state.nama_penandatangan || 'Hendra Apriawan, S.T.';
        document.getElementById('inpNipTtd').value              = state.nip_penandatangan || '';
        syncKonsideransNumberingButtons();

        if (IS_SUPER_ADMIN) {
            const ctrl = document.getElementById('ttdActiveControls');
            const img  = document.getElementById('ttdThumbPreview');
            const hInp = document.getElementById('inpTtdHeightCm');
            if (ctrl && img && hInp) {
                hInp.value = state.ttd_height_cm;
                if (state.ttd_data_uri) {
                    img.src = state.ttd_data_uri;
                    ctrl.style.display = 'inline-flex';
                } else {
                    img.src = '';
                    ctrl.style.display = 'none';
                }
            }
        }
    }

    function bindStaticListeners() {
        document.getElementById('chkPakaiKop').addEventListener('change', function () {
            state.pakai_kop = this.checked;
            renderPreview();
        });
        document.getElementById('selFontFamily').addEventListener('change', function () {
            state.font_family = this.value;
            renderPreview();
        });
        ['Top', 'Bottom', 'Left', 'Right'].forEach(side => {
            const key = 'margin_' + side.toLowerCase();
            document.getElementById('inpMargin' + side).addEventListener('input', function () {
                state[key] = clampNum(this.value, 0.5, 5.0, state[key]);
                renderPreview();
            });
        });
        document.getElementById('inpJabatanPembentuk').addEventListener('input', function () {
            state.jabatan_pembentuk = this.value;
            renderPreview();
        });
        document.getElementById('inpNomorSurat').addEventListener('input', function () {
            state.nomor_surat = this.value;
            renderPreview();
        });
        document.getElementById('inpJudulTentang').addEventListener('input', function () {
            state.judul_tentang = this.value;
            renderPreview();
        });
        document.getElementById('inpMenetapkanTeks').addEventListener('input', function () {
            state.menetapkan_teks = this.value;
            renderPreview();
        });
        document.getElementById('chkBoldLabelDiktum').addEventListener('change', function () {
            state.bold_label_diktum = this.checked;
            renderPreview();
        });
        document.getElementById('inpTempatPenetapan').addEventListener('input', function () {
            state.tempat_penetapan = this.value;
            renderPreview();
        });
        document.getElementById('inpTanggalSurat').addEventListener('input', function () {
            state.tanggal_surat_teks = this.value;
            renderPreview();
        });
        document.getElementById('pickerTanggalSk').addEventListener('change', function () {
            if (!this.value) return;
            const d = new Date(this.value + 'T00:00:00');
            if (isNaN(d)) return;
            const bln = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            state.tanggal_surat_teks = `${d.getDate()} ${bln[d.getMonth()]} ${d.getFullYear()}`;
            document.getElementById('inpTanggalSurat').value = state.tanggal_surat_teks;
            renderPreview();
        });
        document.getElementById('selPresetPejabat').addEventListener('change', function () {
            const pj = PEJABAT_PRESETS[this.value];
            if (!pj) return;
            state.jabatan_penandatangan = pj.jabatan;
            state.nama_penandatangan    = pj.nama;
            state.nip_penandatangan     = pj.nip;
            document.getElementById('inpJabatanTtd').value = pj.jabatan;
            document.getElementById('inpNamaTtd').value    = pj.nama;
            document.getElementById('inpNipTtd').value     = pj.nip;
            renderPreview();
        });
        document.getElementById('inpJabatanTtd').addEventListener('input', function () {
            state.jabatan_penandatangan = this.value;
            renderPreview();
        });
        document.getElementById('inpNamaTtd').addEventListener('input', function () {
            state.nama_penandatangan = this.value;
            renderPreview();
        });
        document.getElementById('inpNipTtd').addEventListener('input', function () {
            state.nip_penandatangan = this.value;
            renderPreview();
        });

        if (IS_SUPER_ADMIN) {
            const fInp = document.getElementById('fileUploadTtd');
            const hInp = document.getElementById('inpTtdHeightCm');
            if (fInp) {
                fInp.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    if (file.size > 2.5 * 1024 * 1024) {
                        alert('Ukuran gambar tanda tangan maksimal 2,5 MB.');
                        this.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        state.ttd_data_uri = String(ev.target.result || '');
                        hydrateStaticInputs();
                        renderPreview();
                    };
                    reader.readAsDataURL(file);
                });
            }
            if (hInp) {
                hInp.addEventListener('input', function () {
                    state.ttd_height_cm = clampNum(this.value, 1.0, 4.0, 1.8);
                    renderPreview();
                });
            }
        }
    }

    window.hapusGambarTtd = function () {
        state.ttd_data_uri = '';
        const f = document.getElementById('fileUploadTtd');
        if (f) f.value = '';
        hydrateStaticInputs();
        renderPreview();
    };

    window.resetMarginDefault = function () {
        state.margin_top    = 1.4;
        state.margin_bottom = 2.0;
        state.margin_left   = 2.2;
        state.margin_right  = 2.0;
        hydrateStaticInputs();
        renderPreview();
    };

    window.toggleSectionBody = function (id, hdr) {
        const el = document.getElementById(id);
        if (!el) return;
        const hidden = el.style.display === 'none';
        el.style.display = hidden ? '' : 'none';
        const ic = hdr.querySelector('i.fas');
        if (ic) ic.className = 'fas ' + (hidden ? 'fa-chevron-up' : 'fa-chevron-down') + ' text-muted';
    };

    // ── MENIMBANG & MENGINGAT ──
    function toTitleCaseWords(str) {
        return String(str || '').toLowerCase().replace(/\b\w/g, ch => ch.toUpperCase());
    }

    function formatKonsideransMarker(idx, mode) {
        return mode === 'angka' ? String(idx + 1) : indexToAlpha(idx);
    }

    function formatDaftarRujukanMenimbang(count) {
        const mode = state.penomoran_menimbang === 'angka' ? 'angka' : 'huruf';
        const markers = [];
        for (let i = 0; i < count; i++) markers.push(formatKonsideransMarker(i, mode));
        const listStr = markers.length > 1
            ? (markers.slice(0, -1).join(', ') + ' dan ' + markers[markers.length - 1])
            : (markers[0] || (mode === 'angka' ? '1' : 'a'));
        return `${mode} ${listStr}`;
    }

    function syncKonsideransNumberingButtons() {
        const mMode = state.penomoran_menimbang === 'angka' ? 'angka' : 'huruf';
        const gMode = state.penomoran_mengingat === 'angka' ? 'angka' : 'huruf';
        document.getElementById('btnNumMenimbangHuruf')?.classList.toggle('active', mMode === 'huruf');
        document.getElementById('btnNumMenimbangAngka')?.classList.toggle('active', mMode === 'angka');
        document.getElementById('btnNumMengingatHuruf')?.classList.toggle('active', gMode === 'huruf');
        document.getElementById('btnNumMengingatAngka')?.classList.toggle('active', gMode === 'angka');
    }

    window.setPenomoranKonsiderans = function (bagian, mode) {
        const norm = mode === 'angka' ? 'angka' : 'huruf';
        if (bagian === 'menimbang') {
            state.penomoran_menimbang = norm;
            renderMenimbangForm();
        } else {
            state.penomoran_mengingat = norm;
            renderMengingatForm();
        }
        syncKonsideransNumberingButtons();
        renderPreview();
    };

    window.sinkronJudulKeDiktum = function () {
        const judulClean = String(state.judul_tentang || '').replace(/\s+/g, ' ').trim();
        if (!judulClean) return;
        const judulTitle = toTitleCaseWords(judulClean);
        const objek = judulTitle.replace(/^Penetapan\s+/i, '');

        if (state.menimbang_list.length >= 2) {
            const rujukan = formatDaftarRujukanMenimbang(state.menimbang_list.length - 1);
            state.menimbang_list[state.menimbang_list.length - 1] =
                `bahwa berdasarkan pertimbangan sebagaimana dimaksud pada ${rujukan}, perlu menetapkan Keputusan Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung tentang ${judulTitle}.`;
        }

        if (state.diktum_list.length > 0) {
            state.diktum_list[0].isi = `Menetapkan **${objek}** seperti yang tercantum namanya pada lampiran Keputusan ini;`;
        }

        renderMenimbangForm();
        renderDiktumForm();
        renderPreview();
    };

    function renderMenimbangForm() {
        const wrap = document.getElementById('wrapMenimbangList');
        const mode = state.penomoran_menimbang === 'angka' ? 'angka' : 'huruf';
        if (!state.menimbang_list.length) {
            wrap.innerHTML = '<div class="small text-muted">Belum ada poin Menimbang. Klik <strong>Tambah Poin</strong>.</div>';
            return;
        }
        wrap.innerHTML = state.menimbang_list.map((txt, idx) => `
            <div class="konsiderans-row">
                <span class="konsiderans-letter">${formatKonsideransMarker(idx, mode)}.</span>
                <textarea rows="2" class="form-control form-control-sm spt-input flex-grow-1"
                          oninput="updateMenimbang(${idx}, this.value)">${esc(txt)}</textarea>
                <div class="d-flex flex-column" style="gap:3px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserItemList('menimbang_list', ${idx}, -1)" ${idx === 0 ? 'disabled' : ''}><i class="fas fa-arrow-up" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserItemList('menimbang_list', ${idx}, 1)" ${idx === state.menimbang_list.length - 1 ? 'disabled' : ''}><i class="fas fa-arrow-down" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusItemList('menimbang_list', ${idx})"><i class="fas fa-times" style="font-size:10px;"></i></button>
                </div>
            </div>
        `).join('');
    }

    window.updateMenimbang = function (idx, val) {
        state.menimbang_list[idx] = val;
        renderPreview();
    };

    window.tambahBarisMenimbang = function (teks = '') {
        state.menimbang_list.push(teks || 'bahwa ...;');
        renderMenimbangForm();
        renderPreview();
    };

    window.tambahPresetMenimbang = function (tipe) {
        if (tipe === 'upt') {
            state.menimbang_list.push('bahwa Balai Guru dan Tenaga Kependidikan Provinsi Lampung ditetapkan sebagai Unit Pelaksana Teknis (UPT) yang melaksanakan pengembangan dan pemberdayaan bagi guru, kepala sekolah, pendidik lainnya, dan tenaga kependidikan;');
        } else {
            const rujukan = formatDaftarRujukanMenimbang(state.menimbang_list.length);
            const judulClean = toTitleCaseWords(String(state.judul_tentang || 'Penetapan Tim Kegiatan').replace(/\s+/g, ' ').trim());
            state.menimbang_list.push(`bahwa berdasarkan pertimbangan sebagaimana dimaksud pada ${rujukan}, perlu menetapkan Keputusan Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung tentang ${judulClean}.`);
        }
        renderMenimbangForm();
        renderPreview();
    };

    function renderMengingatForm() {
        const wrap = document.getElementById('wrapMengingatList');
        const mode = state.penomoran_mengingat === 'angka' ? 'angka' : 'huruf';
        if (!state.mengingat_list.length) {
            wrap.innerHTML = '<div class="small text-muted">Belum ada poin Mengingat. Klik <strong>Pilih dari Bank Regulasi BGTK</strong>.</div>';
            return;
        }
        wrap.innerHTML = state.mengingat_list.map((txt, idx) => `
            <div class="konsiderans-row">
                <span class="konsiderans-letter">${formatKonsideransMarker(idx, mode)}.</span>
                <textarea rows="2" class="form-control form-control-sm spt-input flex-grow-1"
                          oninput="updateMengingat(${idx}, this.value)">${esc(txt)}</textarea>
                <div class="d-flex flex-column" style="gap:3px;">
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserItemList('mengingat_list', ${idx}, -1)" ${idx === 0 ? 'disabled' : ''}><i class="fas fa-arrow-up" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserItemList('mengingat_list', ${idx}, 1)" ${idx === state.mengingat_list.length - 1 ? 'disabled' : ''}><i class="fas fa-arrow-down" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusItemList('mengingat_list', ${idx})"><i class="fas fa-times" style="font-size:10px;"></i></button>
                </div>
            </div>
        `).join('');
    }

    window.updateMengingat = function (idx, val) {
        state.mengingat_list[idx] = val;
        renderPreview();
    };

    window.tambahBarisMengingat = function (teks = '') {
        state.mengingat_list.push(teks || 'Peraturan ...;');
        renderMengingatForm();
        renderPreview();
    };

    window.bukaModalBankRegulasi = function () {
        renderIsiBankRegulasi();
        $('#modalBankRegulasi').modal('show');
    };

    function renderIsiBankRegulasi() {
        const box = document.getElementById('listBankRegulasi');
        box.innerHTML = BANK_MENGINGAT.map((item, idx) => {
            const exists = state.mengingat_list.some(x => x.trim().toLowerCase() === item.teks.trim().toLowerCase());
            return `
                <div class="d-flex justify-content-between align-items-start p-2" style="border-bottom:1px solid var(--border); gap:10px;">
                    <div>
                        <div class="font-weight-bold small" style="color:#fbbf24;">${esc(item.kode)}</div>
                        <div class="small" style="color:var(--text-secondary); font-size:11.5px;">${esc(item.teks)}</div>
                    </div>
                    <button type="button" class="btn btn-xs ${exists ? 'btn-secondary' : 'btn-warning text-dark'} font-weight-bold px-2 py-1 flex-shrink-0"
                            onclick="pilihRegulasiBank(${idx})" ${exists ? 'disabled' : ''}>
                        ${exists ? 'Sudah Ada' : '+ Tambahkan'}
                    </button>
                </div>
            `;
        }).join('');
    }

    window.pilihRegulasiBank = function (idx) {
        const item = BANK_MENGINGAT[idx];
        if (!item) return;
        // Jika baris terakhir adalah DIPA/DPA, sisipkan sebelum DIPA agar DIPA tetap di urutan terakhir
        const lastIdx = state.mengingat_list.length - 1;
        if (lastIdx >= 0 && /^(DIPA|DPA)\b/i.test(state.mengingat_list[lastIdx].trim()) && !/^(DIPA|DPA)\b/i.test(item.teks.trim())) {
            state.mengingat_list.splice(lastIdx, 0, item.teks);
        } else {
            state.mengingat_list.push(item.teks);
        }
        renderMengingatForm();
        renderIsiBankRegulasi();
        renderPreview();
    };

    window.geserItemList = function (key, idx, dir) {
        const arr = state[key];
        const target = idx + dir;
        if (!Array.isArray(arr) || target < 0 || target >= arr.length) return;
        [arr[idx], arr[target]] = [arr[target], arr[idx]];
        if (key === 'menimbang_list') renderMenimbangForm();
        if (key === 'mengingat_list') renderMengingatForm();
        if (key === 'tembusan_list') renderTembusanForm();
        renderPreview();
    };

    window.hapusItemList = function (key, idx) {
        state[key].splice(idx, 1);
        if (key === 'menimbang_list') renderMenimbangForm();
        if (key === 'mengingat_list') renderMengingatForm();
        if (key === 'tembusan_list') renderTembusanForm();
        renderPreview();
    };

    // ── DIKTUM MEMUTUSKAN ──
    const LABEL_PERTAMA = ['Pertama', 'Kedua', 'Ketiga', 'Keempat', 'Kelima', 'Keenam', 'Ketujuh', 'Kedelapan'];
    const LABEL_KESATU  = ['KESATU', 'KEDUA', 'KETIGA', 'KEEMPAT', 'KELIMA', 'KEENAM', 'KETUJUH', 'KEDELAPAN'];

    window.setMenetapkanMode = function (mode) {
        const base = 'KEPUTUSAN ' + (state.jabatan_pembentuk || 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG').trim().toUpperCase();
        if (mode === 'lengkap') {
            const j = String(state.judul_tentang || '').replace(/\s+/g, ' ').trim().toUpperCase();
            state.menetapkan_teks = j ? `${base} TENTANG ${j}.` : base;
        } else {
            state.menetapkan_teks = base;
        }
        document.getElementById('inpMenetapkanTeks').value = state.menetapkan_teks;
        renderPreview();
    };

    window.konversiLabelDiktum = function (gaya) {
        const list = gaya === 'KESATU' ? LABEL_KESATU : LABEL_PERTAMA;
        state.diktum_list.forEach((d, idx) => {
            if (list[idx]) d.label = list[idx];
        });
        renderDiktumForm();
        renderPreview();
    };

    window.setPresetBiayaDiktum = function (jenis) {
        const yr = new Date().getFullYear();
        const teks = jenis === 'dpa'
            ? `Semua biaya yang timbul akibat dikeluarkannya keputusan ini dibebankan kepada DPA Dinas Pendidikan dan Kebudayaan Kabupaten/Kota ... Tahun Anggaran ${yr} yang relevan;`
            : `Semua biaya yang timbul akibat dikeluarkannya keputusan ini dibebankan kepada DIPA Balai Guru dan Tenaga Kependidikan (BGTK) Provinsi Lampung Tahun Anggaran ${yr} yang relevan;`;

        const idxBiaya = state.diktum_list.findIndex(d => /biaya|dibebankan|DIPA|DPA/i.test(d.isi || ''));
        if (idxBiaya >= 0) {
            state.diktum_list[idxBiaya].isi = teks;
        } else if (state.diktum_list[2]) {
            state.diktum_list[2].isi = teks;
        } else {
            state.diktum_list.push({ label: LABEL_PERTAMA[state.diktum_list.length] || 'Ketiga', isi: teks });
        }
        renderDiktumForm();
        renderPreview();
    };

    window.tambahDiktumBaru = function () {
        const isUpper = state.diktum_list[0] && state.diktum_list[0].label === state.diktum_list[0].label.toUpperCase();
        const pool = isUpper ? LABEL_KESATU : LABEL_PERTAMA;
        const lbl = pool[state.diktum_list.length] || ('Ke-' + (state.diktum_list.length + 1));
        state.diktum_list.push({ label: lbl, isi: '' });
        renderDiktumForm();
        renderPreview();
    };

    function renderDiktumForm() {
        const wrap = document.getElementById('wrapDiktumList');
        wrap.innerHTML = state.diktum_list.map((d, idx) => {
            const lineCnt = String(d.isi || '').split(/\r\n|\r|\n/).length;
            const rowsAttr = Math.min(8, Math.max(2, lineCnt));
            return `
            <div class="konsiderans-row">
                <div style="width:110px; flex-shrink:0;">
                    <input type="text" class="emp-mini-input font-weight-bold" value="${esc(d.label)}"
                           oninput="updateDiktumField(${idx}, 'label', this.value)" placeholder="Pertama">
                </div>
                <textarea id="txtDiktumIsi_${idx}" rows="${rowsAttr}" class="form-control form-control-sm spt-input flex-grow-1"
                          oninput="updateDiktumField(${idx}, 'isi', this.value)"
                          placeholder="Isi diktum (tekan Enter lalu awali 1., 2., dst. atau a., b. untuk sub-poin bernomor)...">${esc(d.isi)}</textarea>
                <div class="d-flex flex-column" style="gap:3px;">
                    <button type="button" class="btn btn-xs btn-outline-info py-0 px-1" onclick="tambahSubPoinDiktum(${idx})" title="Tambah baris sub-poin bernomor (1., 2., dst.)" style="font-size:10px; line-height:1.25;">+1.</button>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserDiktum(${idx}, -1)" ${idx === 0 ? 'disabled' : ''}><i class="fas fa-arrow-up" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserDiktum(${idx}, 1)" ${idx === state.diktum_list.length - 1 ? 'disabled' : ''}><i class="fas fa-arrow-down" style="font-size:10px;"></i></button>
                    <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusDiktum(${idx})"><i class="fas fa-times" style="font-size:10px;"></i></button>
                </div>
            </div>
            `;
        }).join('');
    }

    window.tambahSubPoinDiktum = function (idx) {
        const d = state.diktum_list[idx];
        if (!d) return;
        const raw = String(d.isi || '').replace(/\s+$/, '');
        let maxNum = 0;
        raw.split(/\r\n|\r|\n/).forEach(line => {
            const m = line.match(/^\s*(\d+)[.)]\s+/);
            if (m) maxNum = Math.max(maxNum, parseInt(m[1], 10));
        });
        const nextPrefix = (maxNum + 1) + '. ';
        d.isi = raw ? (raw + '\n' + nextPrefix) : nextPrefix;
        renderDiktumForm();
        renderPreview();
        const ta = document.getElementById('txtDiktumIsi_' + idx);
        if (ta) {
            ta.focus();
            if (typeof ta.setSelectionRange === 'function') {
                ta.setSelectionRange(ta.value.length, ta.value.length);
            }
        }
    };

    window.updateDiktumField = function (idx, field, val) {
        if (!state.diktum_list[idx]) return;
        state.diktum_list[idx][field] = val;
        renderPreview();
    };

    window.geserDiktum = function (idx, dir) {
        const t = idx + dir;
        if (t < 0 || t >= state.diktum_list.length) return;
        [state.diktum_list[idx], state.diktum_list[t]] = [state.diktum_list[t], state.diktum_list[idx]];
        renderDiktumForm();
        renderPreview();
    };

    window.hapusDiktum = function (idx) {
        state.diktum_list.splice(idx, 1);
        renderDiktumForm();
        renderPreview();
    };

    // ── TEMBUSAN ──
    function renderTembusanForm() {
        const wrap = document.getElementById('wrapTembusanList');
        if (!state.tembusan_list.length) {
            wrap.innerHTML = '<div class="small text-muted">Tanpa tembusan.</div>';
            return;
        }
        wrap.innerHTML = state.tembusan_list.map((t, idx) => `
            <div class="d-flex align-items-center mb-1" style="gap:6px;">
                <input type="text" class="form-control form-control-sm spt-input" value="${esc(t)}"
                       oninput="updateTembusan(${idx}, this.value)">
                <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2" onclick="hapusItemList('tembusan_list', ${idx})">
                    <i class="fas fa-trash" style="font-size:11px;"></i>
                </button>
            </div>
        `).join('');
    }

    window.updateTembusan = function (idx, val) {
        state.tembusan_list[idx] = val;
        renderPreview();
    };

    window.tambahBarisTembusan = function () {
        state.tembusan_list.push('');
        renderTembusanForm();
        renderPreview();
    };

    // ── MULTI-LAMPIRAN SK ──
    window.tambahLampiranBaru = function () {
        const nextNum = state.lampiran_list.length + 1;
        state.lampiran_list.push({
            label_lampiran: 'Lampiran ' + toRoman(nextNum),
            judul_lampiran: '',
            seksi_list: [
                {
                    tipe: 'sdm',
                    judul_seksi: 'A. DAFTAR TIM / PESERTA',
                    jumlah_kolom: 4,
                    tampil_nip_golongan: true,
                    merge_kolom4: false,
                    header_1: 'NO',
                    header_2: 'NAMA/NIP/GOLONGAN',
                    header_3: 'JABATAN',
                    header_4: 'KETERANGAN',
                    header_5: 'LOKASI',
                    items: []
                }
            ]
        });
        renderLampiranForm();
        renderPreview();
    };

    window.hapusLampiran = function (lIdx) {
        if (!confirm(`Hapus ${state.lampiran_list[lIdx]?.label_lampiran || 'Lampiran ini'} beserta seluruh tabel di dalamnya?`)) return;
        state.lampiran_list.splice(lIdx, 1);
        renderLampiranForm();
        renderPreview();
    };

    window.geserLampiran = function (lIdx, dir) {
        const t = lIdx + dir;
        if (t < 0 || t >= state.lampiran_list.length) return;
        [state.lampiran_list[lIdx], state.lampiran_list[t]] = [state.lampiran_list[t], state.lampiran_list[lIdx]];
        renderLampiranForm();
        renderPreview();
    };

    window.tambahSubSeksi = function (lIdx, tipe) {
        const lamp = state.lampiran_list[lIdx];
        if (!lamp) return;
        if (!Array.isArray(lamp.seksi_list)) lamp.seksi_list = [];
        const letter = String.fromCharCode(65 + (lamp.seksi_list.length % 26));

        if (tipe === 'struktur_program') {
            lamp.seksi_list.push({
                tipe: 'struktur_program',
                judul_seksi: `${letter}. Struktur Program :`,
                mode_jp: '1_jp',
                header_1: 'No.',
                header_2: 'Materi',
                header_3: 'JP',
                header_4: 'Luring (JP)',
                header_5: 'Total (JP)',
                rows: [
                    { no: '1', materi: 'Materi 1', jp1: '2', jp2: '0', is_group: false }
                ]
            });
        } else if (tipe === 'jadwal') {
            lamp.seksi_list.push({
                tipe: 'jadwal',
                judul_seksi: `${letter}. Jadwal Kegiatan :`,
                jumlah_kolom: 3,
                header_1: 'No',
                header_2: 'Waktu',
                header_3: 'Materi / Kegiatan',
                header_4: 'Narasumber',
                rows: [
                    { kol1: '1', kol2: '08.00 - 09.30', kol3: 'Pembukaan & Orientasi', kol4: '', is_banner: false }
                ]
            });
        } else if (tipe === 'gambar') {
            lamp.seksi_list.push({
                tipe: 'gambar',
                judul_seksi: '',
                gambar_data_uri: '',
                lebar_cm: Number(Math.max(6, Math.min(17.5, 21 - state.margin_left - state.margin_right)).toFixed(1)),
                perataan: 'center',
                keterangan: ''
            });
        } else {
            lamp.seksi_list.push({
                tipe: 'sdm',
                judul_seksi: `${letter}. DAFTAR TIM / PESERTA`,
                jumlah_kolom: 4,
                tampil_nip_golongan: false,
                merge_kolom4: false,
                header_1: 'NO',
                header_2: 'NAMA',
                header_3: 'INSTANSI / JABATAN',
                header_4: 'KETERANGAN',
                header_5: 'KELAS / LOKASI',
                items: []
            });
        }
        renderLampiranForm();
        renderPreview();
    };

    window.hapusSubSeksi = function (lIdx, sIdx) {
        state.lampiran_list[lIdx].seksi_list.splice(sIdx, 1);
        renderLampiranForm();
        renderPreview();
    };

    window.geserSubSeksi = function (lIdx, sIdx, dir) {
        const arr = state.lampiran_list[lIdx].seksi_list;
        const t = sIdx + dir;
        if (t < 0 || t >= arr.length) return;
        [arr[sIdx], arr[t]] = [arr[t], arr[sIdx]];
        renderLampiranForm();
        renderPreview();
    };

    // Baris di dalam Sub-Seksi
    window.tambahBarisManualSdm = function (lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx].seksi_list[sIdx];
        if (!Array.isArray(sec.items)) sec.items = [];
        sec.items.push({ nama: '', nip: '', golongan: '', kolom3: '', kolom4: '', kolom5: '' });
        renderLampiranForm();
        renderPreview();
    };

    window.hapusBarisSdm = function (lIdx, sIdx, iIdx) {
        state.lampiran_list[lIdx].seksi_list[sIdx].items.splice(iIdx, 1);
        renderLampiranForm();
        renderPreview();
    };

    window.tambahBarisStruktur = function (lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx].seksi_list[sIdx];
        if (!Array.isArray(sec.rows)) sec.rows = [];
        sec.rows.push({ no: String(sec.rows.length + 1), materi: '', jp1: '1', jp2: '0', is_group: false });
        renderLampiranForm();
        renderPreview();
    };

    window.hapusBarisStruktur = function (lIdx, sIdx, rIdx) {
        state.lampiran_list[lIdx].seksi_list[sIdx].rows.splice(rIdx, 1);
        renderLampiranForm();
        renderPreview();
    };

    window.tambahBarisJadwal = function (lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx].seksi_list[sIdx];
        if (!Array.isArray(sec.rows)) sec.rows = [];
        sec.rows.push({ kol1: '', kol2: '', kol3: '', kol4: '', is_banner: false });
        renderLampiranForm();
        renderPreview();
    };

    window.hapusBarisJadwal = function (lIdx, sIdx, rIdx) {
        state.lampiran_list[lIdx].seksi_list[sIdx].rows.splice(rIdx, 1);
        renderLampiranForm();
        renderPreview();
    };

    window.updateLampiranField = function (lIdx, field, val) {
        const lamp = state.lampiran_list[lIdx];
        if (!lamp) return;
        lamp[field] = val;
        renderPreview();
    };

    window.updateSubSeksiField = function (lIdx, sIdx, field, val, reRenderForm) {
        const sec = state.lampiran_list[lIdx]?.seksi_list?.[sIdx];
        if (!sec) return;
        sec[field] = val;
        if (field === 'mode_jp') {
            if (val === '2_jp' && sec.header_3 === 'JP') sec.header_3 = 'Daring (JP)';
            if (val === '1_jp' && sec.header_3 === 'Daring (JP)') sec.header_3 = 'JP';
        }
        if (reRenderForm) renderLampiranForm();
        renderPreview();
    };

    window.updateSubSeksiRowField = function (lIdx, sIdx, listKey, rowIdx, field, val) {
        const row = state.lampiran_list[lIdx]?.seksi_list?.[sIdx]?.[listKey]?.[rowIdx];
        if (!row) return;
        row[field] = val;
        renderPreview();
    };

    window.kosongkanBarisSdm = function (lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx]?.seksi_list?.[sIdx];
        if (!sec || !Array.isArray(sec.items)) return;
        if (!confirm(`Kosongkan seluruh ${sec.items.length} baris pada seksi ini?`)) return;
        sec.items = [];
        renderLampiranForm();
        renderPreview();
    };

    function processImageFileToLampiran(file, lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx]?.seksi_list?.[sIdx];
        if (!sec || !file) return;
        if (!/^image\/(png|jpe?g|webp)$/i.test(file.type)) {
            alert('Format file harus berupa gambar PNG, JPG, atau WEBP.');
            return;
        }
        if (file.size > 6 * 1024 * 1024) {
            alert('Ukuran file gambar maksimal 6 MB.');
            return;
        }
        const reader = new FileReader();
        reader.onload = function (ev) {
            const rawDataUrl = String(ev.target?.result || '');
            const img = new Image();
            img.onload = function () {
                const natW = img.naturalWidth || img.width || 0;
                const natH = img.naturalHeight || img.height || 0;
                const maxDim = 1800;
                const isNativeSafe = /^image\/(png|jpeg)$/i.test(file.type);
                if (isNativeSafe && file.size <= 900 * 1024 && natW <= maxDim && natH <= maxDim) {
                    sec.gambar_data_uri = rawDataUrl;
                    renderLampiranForm();
                    renderPreview();
                    return;
                }
                let w = natW || 800;
                let h = natH || 600;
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
                let outUri = canvas.toDataURL('image/png');
                if (outUri.length > 2.2 * 1024 * 1024) {
                    ctx.globalCompositeOperation = 'destination-over';
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                    outUri = canvas.toDataURL('image/jpeg', 0.90);
                }
                sec.gambar_data_uri = outUri;
                renderLampiranForm();
                renderPreview();
            };
            img.onerror = function () {
                alert('Gagal membaca file gambar lampiran.');
            };
            img.src = rawDataUrl;
        };
        reader.readAsDataURL(file);
    }

    window.uploadGambarLampiran = function (lIdx, sIdx, inputEl) {
        const file = inputEl?.files?.[0];
        if (!file) return;
        processImageFileToLampiran(file, lIdx, sIdx);
        inputEl.value = '';
    };

    window.handlePasteGambarLampiran = function (ev, lIdx, sIdx) {
        const items = ev.clipboardData?.items || [];
        for (const item of items) {
            if (item.kind === 'file' && /^image\//i.test(item.type)) {
                const file = item.getAsFile();
                if (file) {
                    ev.preventDefault();
                    processImageFileToLampiran(file, lIdx, sIdx);
                    return;
                }
            }
        }
    };

    window.hapusGambarLampiran = function (lIdx, sIdx) {
        const sec = state.lampiran_list[lIdx]?.seksi_list?.[sIdx];
        if (!sec) return;
        sec.gambar_data_uri = '';
        renderLampiranForm();
        renderPreview();
    };

    window.setLebarGambarPersen = function (lIdx, sIdx, ratio) {
        const sec = state.lampiran_list[lIdx]?.seksi_list?.[sIdx];
        if (!sec) return;
        const maxAreaCm = Math.max(6.0, 21.0 - state.margin_left - state.margin_right);
        sec.lebar_cm = Number(Math.max(3.0, maxAreaCm * ratio).toFixed(1));
        renderLampiranForm();
        renderPreview();
    };

    function renderSubSeksiEditorHtml(lIdx, sIdx, sec) {
        const tipe = sec.tipe || 'sdm';

        if (tipe === 'gambar') {
            const maxAreaCm = Math.max(6.0, 21.0 - state.margin_left - state.margin_right);
            const lebarCm = clampNum(sec.lebar_cm, 3.0, maxAreaCm, Number(Math.min(16.0, maxAreaCm).toFixed(1)));
            const align = sec.perataan || 'center';
            const inputFileId = `fileLampImg_${lIdx}_${sIdx}`;
            return `
                <div class="subseksi-box">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                        <div class="d-flex align-items-center flex-grow-1" style="gap:6px;">
                            <span class="badge badge-warning text-dark">Gambar / Bagan</span>
                            <input type="text" class="emp-mini-input font-weight-bold" style="max-width:290px;"
                                   value="${esc(sec.judul_seksi || '')}" placeholder="Subjudul di atas gambar (opsional)"
                                   oninput="updateSubSeksiField(${lIdx},${sIdx},'judul_seksi',this.value)">
                        </div>
                        <div class="d-flex align-items-center" style="gap:4px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},-1)"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},1)"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusSubSeksi(${lIdx},${sIdx})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>

                    <div class="p-2 mb-2 rounded" tabindex="0"
                         style="border:1.5px dashed rgba(245,158,11,0.45); background:rgba(245,158,11,0.04); outline:none;"
                         onpaste="handlePasteGambarLampiran(event,${lIdx},${sIdx})">
                        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:8px;">
                            <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
                                <label for="${inputFileId}" class="btn btn-xs btn-warning text-dark font-weight-bold mb-0 py-1 px-2" style="cursor:pointer;">
                                    <i class="fas fa-upload mr-1"></i>${sec.gambar_data_uri ? 'Ganti Gambar Bagan' : 'Upload Gambar / Bagan'}
                                </label>
                                <input type="file" id="${inputFileId}" accept="image/png,image/jpeg,image/webp" class="d-none"
                                       onchange="uploadGambarLampiran(${lIdx},${sIdx},this)">
                                <small class="text-muted" style="font-size:11px;">atau klik kotak ini lalu tekan <code>Ctrl+V</code> untuk tempel screenshot bagan</small>
                            </div>
                            ${sec.gambar_data_uri ? `
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2" onclick="hapusGambarLampiran(${lIdx},${sIdx})">
                                <i class="fas fa-times mr-1"></i>Hapus Gambar
                            </button>
                            ` : ''}
                        </div>
                        ${sec.gambar_data_uri ? `
                        <div class="mt-2 p-2 rounded text-center" style="background:#ffffff; border:1px solid var(--border);">
                            <img src="${esc(sec.gambar_data_uri)}" alt="Preview Bagan" style="max-height:160px; max-width:100%; object-fit:contain;">
                        </div>
                        ` : ''}
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-7 mb-2 mb-md-0">
                            <div class="d-flex flex-wrap align-items-center" style="gap:5px;">
                                <span class="small text-muted" style="font-size:11px;">Lebar (cm):</span>
                                <input type="number" class="emp-mini-input" style="width:72px;" step="0.5" min="3" max="${maxAreaCm.toFixed(1)}"
                                       value="${lebarCm}"
                                       oninput="updateSubSeksiField(${lIdx},${sIdx},'lebar_cm',Number(this.value))">
                                <button type="button" class="spt-chip-btn" onclick="setLebarGambarPersen(${lIdx},${sIdx},0.5)">50%</button>
                                <button type="button" class="spt-chip-btn" onclick="setLebarGambarPersen(${lIdx},${sIdx},0.75)">75%</button>
                                <button type="button" class="spt-chip-btn" onclick="setLebarGambarPersen(${lIdx},${sIdx},1)">Penuh</button>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="d-flex align-items-center" style="gap:6px;">
                                <span class="small text-muted" style="font-size:11px;">Posisi:</span>
                                <select class="emp-mini-input" onchange="updateSubSeksiField(${lIdx},${sIdx},'perataan',this.value)">
                                    <option value="center" ${align === 'center' ? 'selected' : ''}>Tengah (Center)</option>
                                    <option value="left" ${align === 'left' ? 'selected' : ''}>Rata Kiri</option>
                                    <option value="right" ${align === 'right' ? 'selected' : ''}>Rata Kanan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2">
                        <input type="text" class="emp-mini-input" value="${esc(sec.keterangan || '')}"
                               placeholder="Keterangan di bawah gambar (opsional)"
                               oninput="updateSubSeksiField(${lIdx},${sIdx},'keterangan',this.value)">
                    </div>
                </div>
            `;
        }

        if (tipe === 'struktur_program') {
            const is2Jp = sec.mode_jp === '2_jp';
            const rows = Array.isArray(sec.rows) ? sec.rows : [];
            return `
                <div class="subseksi-box">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                        <div class="d-flex align-items-center flex-grow-1" style="gap:6px;">
                            <span class="badge badge-info">Struktur Program (JP)</span>
                            <input type="text" class="emp-mini-input font-weight-bold" style="max-width:260px;"
                                   value="${esc(sec.judul_seksi || '')}" placeholder="Judul seksi (mis. A. Struktur Program :)"
                                   oninput="updateSubSeksiField(${lIdx},${sIdx},'judul_seksi',this.value)">
                        </div>
                        <div class="d-flex align-items-center" style="gap:4px;">
                            <select class="emp-mini-input" style="width:auto;"
                                    onchange="updateSubSeksiField(${lIdx},${sIdx},'mode_jp',this.value,true)">
                                <option value="1_jp" ${!is2Jp ? 'selected' : ''}>1 Kolom JP</option>
                                <option value="2_jp" ${is2Jp ? 'selected' : ''}>Daring + Luring + Total JP</option>
                            </select>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},-1)"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},1)"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusSubSeksi(${lIdx},${sIdx})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="row no-gutters mb-2" style="gap:4px;">
                        <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_1 || 'No.')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_1',this.value)" placeholder="Header 1"></div>
                        <div class="col-5"><input type="text" class="emp-mini-input" value="${esc(sec.header_2 || 'Materi')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_2',this.value)" placeholder="Header Materi"></div>
                        <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_3 || (is2Jp ? 'Daring (JP)' : 'JP'))}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_3',this.value)" placeholder="Header JP 1"></div>
                        ${is2Jp ? `
                        <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_4 || 'Luring (JP)')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_4',this.value)" placeholder="Header JP 2"></div>
                        <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_5 || 'Total (JP)')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_5',this.value)" placeholder="Header Total"></div>
                        ` : ''}
                    </div>
                    ${rows.map((r, rIdx) => `
                        <div class="d-flex align-items-center mb-1" style="gap:4px;">
                            <input type="text" class="emp-mini-input" style="width:54px;" value="${esc(r.no || '')}" placeholder="No"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'no',this.value)">
                            <input type="text" class="emp-mini-input flex-grow-1" value="${esc(r.materi || '')}" placeholder="Nama Materi / Subjudul Grup"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'materi',this.value)">
                            <input type="text" class="emp-mini-input text-center" style="width:64px;" value="${esc(r.jp1 ?? '')}" placeholder="JP"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'jp1',this.value)">
                            ${is2Jp ? `
                            <input type="text" class="emp-mini-input text-center" style="width:64px;" value="${esc(r.jp2 ?? '')}" placeholder="JP 2"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'jp2',this.value)">
                            ` : ''}
                            <label class="small text-muted mb-0 d-inline-flex align-items-center" style="gap:3px; font-size:10.5px; white-space:nowrap;" title="Centang jika baris ini adalah subjudul kelompok (tebal & tidak dijumlahkan)">
                                <input type="checkbox" ${r.is_group ? 'checked' : ''}
                                       onchange="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'is_group',this.checked)"> Grup
                            </label>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusBarisStruktur(${lIdx},${sIdx},${rIdx})"><i class="fas fa-times"></i></button>
                        </div>
                    `).join('')}
                    <button type="button" class="spt-chip-btn mt-1" onclick="tambahBarisStruktur(${lIdx},${sIdx})">
                        <i class="fas fa-plus"></i> Tambah Baris Materi
                    </button>
                </div>
            `;
        }

        if (tipe === 'jadwal') {
            const jmlKol = Number(sec.jumlah_kolom || 3) === 4 ? 4 : 3;
            const rows = Array.isArray(sec.rows) ? sec.rows : [];
            return `
                <div class="subseksi-box">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                        <div class="d-flex align-items-center flex-grow-1" style="gap:6px;">
                            <span class="badge badge-success">Jadwal / Rundown</span>
                            <input type="text" class="emp-mini-input font-weight-bold" style="max-width:260px;"
                                   value="${esc(sec.judul_seksi || '')}" placeholder="Judul seksi (mis. B. Jadwal Kegiatan :)"
                                   oninput="updateSubSeksiField(${lIdx},${sIdx},'judul_seksi',this.value)">
                        </div>
                        <div class="d-flex align-items-center" style="gap:4px;">
                            <select class="emp-mini-input" style="width:auto;"
                                    onchange="updateSubSeksiField(${lIdx},${sIdx},'jumlah_kolom',Number(this.value),true)">
                                <option value="3" ${jmlKol === 3 ? 'selected' : ''}>3 Kolom</option>
                                <option value="4" ${jmlKol === 4 ? 'selected' : ''}>4 Kolom</option>
                            </select>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},-1)"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},1)"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusSubSeksi(${lIdx},${sIdx})"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="row no-gutters mb-2" style="gap:4px;">
                        <div class="col-2"><input type="text" class="emp-mini-input" value="${esc(sec.header_1 || 'No')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_1',this.value)"></div>
                        <div class="col-3"><input type="text" class="emp-mini-input" value="${esc(sec.header_2 || 'Waktu')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_2',this.value)"></div>
                        <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_3 || 'Materi')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_3',this.value)"></div>
                        ${jmlKol === 4 ? `<div class="col-3"><input type="text" class="emp-mini-input" value="${esc(sec.header_4 || 'Narasumber')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_4',this.value)"></div>` : ''}
                    </div>
                    ${rows.map((r, rIdx) => `
                        <div class="d-flex align-items-center mb-1" style="gap:4px;">
                            <input type="text" class="emp-mini-input" style="width:54px;" value="${esc(r.kol1 || '')}" placeholder="No"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'kol1',this.value)">
                            <input type="text" class="emp-mini-input" style="width:110px;" value="${esc(r.kol2 || '')}" placeholder="08.00-09.30"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'kol2',this.value)">
                            <input type="text" class="emp-mini-input flex-grow-1" value="${esc(r.kol3 || '')}" placeholder="Materi / Kegiatan / Banner"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'kol3',this.value)">
                            ${jmlKol === 4 ? `
                            <input type="text" class="emp-mini-input" style="width:120px;" value="${esc(r.kol4 || '')}" placeholder="Narasumber"
                                   oninput="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'kol4',this.value)">
                            ` : ''}
                            <label class="small text-muted mb-0 d-inline-flex align-items-center" style="gap:3px; font-size:10.5px; white-space:nowrap;" title="Centang untuk baris penuh 1 lebar tabel (misal: Hari ke-1 / ISHOMA)">
                                <input type="checkbox" ${r.is_banner ? 'checked' : ''}
                                       onchange="updateSubSeksiRowField(${lIdx},${sIdx},'rows',${rIdx},'is_banner',this.checked)"> Span
                            </label>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusBarisJadwal(${lIdx},${sIdx},${rIdx})"><i class="fas fa-times"></i></button>
                        </div>
                    `).join('')}
                    <button type="button" class="spt-chip-btn mt-1" onclick="tambahBarisJadwal(${lIdx},${sIdx})">
                        <i class="fas fa-plus"></i> Tambah Baris Jadwal
                    </button>
                </div>
            `;
        }

        // Default: Tabel SDM / Peserta
        const jmlKol = Math.min(5, Math.max(2, Number(sec.jumlah_kolom || 4)));
        const showNip = !!sec.tampil_nip_golongan;
        const merge4  = !!sec.merge_kolom4;
        const items   = Array.isArray(sec.items) ? sec.items : [];

        return `
            <div class="subseksi-box">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:6px;">
                    <div class="d-flex align-items-center flex-grow-1" style="gap:6px;">
                        <span class="badge badge-primary">Tabel SDM (${items.length})</span>
                        <input type="text" class="emp-mini-input font-weight-bold" style="max-width:270px;"
                               value="${esc(sec.judul_seksi || '')}" placeholder="Judul seksi (mis. A. TIM PANITIA / C. PESERTA)"
                               oninput="updateSubSeksiField(${lIdx},${sIdx},'judul_seksi',this.value)">
                    </div>
                    <div class="d-flex align-items-center" style="gap:4px;">
                        <select class="emp-mini-input" style="width:auto;"
                                onchange="updateSubSeksiField(${lIdx},${sIdx},'jumlah_kolom',Number(this.value),true)">
                            ${[2,3,4,5].map(n => `<option value="${n}" ${jmlKol === n ? 'selected' : ''}>${n} Kolom</option>`).join('')}
                        </select>
                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},-1)"><i class="fas fa-arrow-up"></i></button>
                        <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1" onclick="geserSubSeksi(${lIdx},${sIdx},1)"><i class="fas fa-arrow-down"></i></button>
                        <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusSubSeksi(${lIdx},${sIdx})"><i class="fas fa-trash"></i></button>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center mb-2" style="gap:12px;">
                    <label class="small mb-0 d-inline-flex align-items-center" style="gap:5px; cursor:pointer;">
                        <input type="checkbox" ${showNip ? 'checked' : ''}
                               onchange="updateSubSeksiField(${lIdx},${sIdx},'tampil_nip_golongan',this.checked,true)">
                        Tampilkan NIP &amp; Golongan
                    </label>
                    ${jmlKol >= 4 ? `
                    <label class="small mb-0 d-inline-flex align-items-center" style="gap:5px; cursor:pointer;">
                        <input type="checkbox" ${merge4 ? 'checked' : ''}
                               onchange="updateSubSeksiField(${lIdx},${sIdx},'merge_kolom4',this.checked)">
                        Gabungkan (Merge) Kolom 4 yang Sama
                    </label>
                    ` : ''}
                </div>

                <div class="row no-gutters mb-2" style="gap:4px;">
                    <div style="width:48px;"><input type="text" class="emp-mini-input text-center" value="${esc(sec.header_1 || 'NO')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_1',this.value)"></div>
                    <div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_2 || 'NAMA')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_2',this.value)"></div>
                    ${jmlKol >= 3 ? `<div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_3 || 'JABATAN')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_3',this.value)"></div>` : ''}
                    ${jmlKol >= 4 ? `<div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_4 || 'KETERANGAN')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_4',this.value)"></div>` : ''}
                    ${jmlKol >= 5 ? `<div class="col"><input type="text" class="emp-mini-input" value="${esc(sec.header_5 || 'LOKASI')}" oninput="updateSubSeksiField(${lIdx},${sIdx},'header_5',this.value)"></div>` : ''}
                </div>

                <div class="d-flex flex-wrap mb-2" style="gap:5px;">
                    <button type="button" class="btn btn-xs btn-primary font-weight-bold py-1 px-2" style="font-size:11px;" onclick="bukaModalPilihPegawai(${lIdx},${sIdx})">
                        <i class="fas fa-user-plus mr-1"></i>Pilih Pegawai BGTK
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-light py-1 px-2" style="font-size:11px; border-color:var(--border); color:var(--text-primary);" onclick="tambahBarisManualSdm(${lIdx},${sIdx})">
                        <i class="fas fa-plus mr-1"></i>Baris Manual
                    </button>
                    <button type="button" class="btn btn-xs btn-outline-success py-1 px-2 font-weight-bold" style="font-size:11px;" onclick="bukaModalPasteExcel(${lIdx},${sIdx})">
                        <i class="fas fa-paste mr-1"></i>Paste dari Excel
                    </button>
                    ${items.length > 0 ? `
                    <button type="button" class="btn btn-xs btn-outline-danger py-1 px-2 ml-auto" style="font-size:11px;"
                            onclick="kosongkanBarisSdm(${lIdx},${sIdx})">
                        Kosongkan
                    </button>
                    ` : ''}
                </div>

                <div style="max-height:270px; overflow-y:auto;">
                    ${items.map((it, iIdx) => `
                        <div class="p-1 mb-1 rounded" style="background:rgba(255,255,255,0.02); border:1px solid var(--border);">
                            <div class="d-flex align-items-center" style="gap:4px;">
                                <span class="small text-muted text-center" style="width:22px; font-size:11px;">${iIdx + 1}</span>
                                <input type="text" class="emp-mini-input" value="${esc(it.nama || '')}" placeholder="Nama Lengkap"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'nama',this.value)">
                                ${jmlKol >= 3 ? `
                                <input type="text" class="emp-mini-input" value="${esc(it.kolom3 ?? it.jabatan ?? '')}" placeholder="${esc(sec.header_3 || 'Kolom 3')}"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'kolom3',this.value)">
                                ` : ''}
                                ${jmlKol >= 4 ? `
                                <input type="text" class="emp-mini-input" value="${esc(it.kolom4 ?? it.peran ?? '')}" placeholder="${esc(sec.header_4 || 'Kolom 4')}"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'kolom4',this.value)">
                                ` : ''}
                                ${jmlKol >= 5 ? `
                                <input type="text" class="emp-mini-input" value="${esc(it.kolom5 ?? '')}" placeholder="${esc(sec.header_5 || 'Kolom 5')}"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'kolom5',this.value)">
                                ` : ''}
                                <button type="button" class="btn btn-xs btn-outline-danger py-0 px-1" onclick="hapusBarisSdm(${lIdx},${sIdx},${iIdx})"><i class="fas fa-times"></i></button>
                            </div>
                            ${showNip ? `
                            <div class="d-flex align-items-center mt-1 pl-4" style="gap:4px;">
                                <input type="text" class="emp-mini-input" value="${esc(it.nip || '')}" placeholder="NIP (opsional)"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'nip',this.value)">
                                <input type="text" class="emp-mini-input" value="${esc(it.golongan || '')}" placeholder="Pangkat / Golongan (opsional)"
                                       oninput="updateSubSeksiRowField(${lIdx},${sIdx},'items',${iIdx},'golongan',this.value)">
                            </div>
                            ` : ''}
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    function renderLampiranForm() {
        const wrap = document.getElementById('wrapLampiranList');
        if (!state.lampiran_list.length) {
            wrap.innerHTML = '<div class="small text-muted">Belum ada Lampiran SK. Klik <strong>Tambah Lampiran Baru</strong> jika SK ini memiliki lampiran.</div>';
            return;
        }
        wrap.innerHTML = state.lampiran_list.map((lamp, lIdx) => {
            const seksiList = Array.isArray(lamp.seksi_list) ? lamp.seksi_list : [];
            const labelVal = lamp.label_lampiran ?? ('Lampiran ' + toRoman(lIdx + 1));
            return `
                <div class="lampiran-box">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap:8px;">
                        <div class="d-flex align-items-center flex-grow-1" style="gap:6px; min-width:240px;">
                            <span class="badge badge-warning text-dark font-weight-bold flex-shrink-0">Halaman Lampiran #${lIdx + 1}</span>
                            <input type="text" class="emp-mini-input font-weight-bold flex-grow-1" style="min-width:180px; max-width:440px;"
                                   value="${esc(labelVal)}"
                                   oninput="updateLampiranField(${lIdx}, 'label_lampiran', this.value)"
                                   placeholder="Lampiran I / Lampiran Keputusan Kepala...">
                        </div>
                        <div class="d-flex align-items-center" style="gap:4px;">
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" onclick="geserLampiran(${lIdx},-1)" ${lIdx === 0 ? 'disabled' : ''}><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2" onclick="geserLampiran(${lIdx},1)" ${lIdx === state.lampiran_list.length - 1 ? 'disabled' : ''}><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-xs btn-outline-danger py-0 px-2" onclick="hapusLampiran(${lIdx})"><i class="fas fa-trash"></i> Hapus Lampiran</button>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <label class="spt-label">Judul Tengah Lampiran (Opsional — otomatis huruf kapital)</label>
                        <textarea rows="2" class="form-control form-control-sm spt-input"
                                  placeholder="Kosongkan jika langsung sub-tabel, atau isi misal: TIM PENDAMPING, FASILITATOR DAN PESERTA..."
                                  oninput="updateLampiranField(${lIdx}, 'judul_lampiran', this.value)">${esc(lamp.judul_lampiran || '')}</textarea>
                    </div>

                    <div class="d-flex flex-wrap mb-2" style="gap:6px;">
                        <button type="button" class="spt-chip-btn" onclick="tambahSubSeksi(${lIdx}, 'sdm')">
                            <i class="fas fa-users text-primary"></i> + Sub-Tabel SDM / Peserta
                        </button>
                        <button type="button" class="spt-chip-btn" onclick="tambahSubSeksi(${lIdx}, 'struktur_program')">
                            <i class="fas fa-list-ol text-info"></i> + Sub-Tabel Struktur Program (JP)
                        </button>
                        <button type="button" class="spt-chip-btn" onclick="tambahSubSeksi(${lIdx}, 'jadwal')">
                            <i class="fas fa-clock text-success"></i> + Sub-Tabel Jadwal / Rundown
                        </button>
                        <button type="button" class="spt-chip-btn" onclick="tambahSubSeksi(${lIdx}, 'gambar')">
                            <i class="fas fa-image text-warning"></i> + Gambar / Bagan
                        </button>
                    </div>

                    ${seksiList.map((sec, sIdx) => renderSubSeksiEditorHtml(lIdx, sIdx, sec)).join('')}
                </div>
            `;
        }).join('');
    }

    // ── MODAL PILIH PEGAWAI BGTK ──
    window.bukaModalPilihPegawai = function (lIdx, sIdx) {
        activeTargetLampIdx = lIdx;
        activeTargetSeksiIdx = sIdx;
        document.getElementById('cariPegawaiModal').value = '';
        document.getElementById('batchKolom4Modal').value = '';
        document.getElementById('batchKolom5Modal').value = '';
        renderListModalPegawai('');
        $('#modalPilihPegawai').modal('show');
    };

    function renderListModalPegawai(q) {
        const kw = (q || '').trim().toLowerCase();
        const box = document.getElementById('listPegawaiModal');
        box.innerHTML = PEGAWAI_MASTER.map((p, idx) => {
            const hay = `${p.nama || ''} ${p.nip || ''} ${p.jabatan || ''}`.toLowerCase();
            const hide = kw && !hay.includes(kw);
            return `
                <label class="pegawai-pick-row" style="${hide ? 'display:none;' : ''}" data-visible="${hide ? '0' : '1'}">
                    <input type="checkbox" class="cb-pick-pegawai" value="${idx}">
                    <div class="flex-grow-1">
                        <div class="font-weight-bold" style="font-size:12.5px;">${esc(p.nama)}</div>
                        <div class="small text-muted" style="font-size:11px;">NIP ${esc(p.nip || '-')} &bull; ${esc(p.golongan || '-')} &bull; ${esc(p.jabatan || '-')}</div>
                    </div>
                </label>
            `;
        }).join('');
    }

    window.filterModalPegawai = function () {
        const kw = document.getElementById('cariPegawaiModal').value.trim().toLowerCase();
        document.querySelectorAll('#listPegawaiModal .pegawai-pick-row').forEach((row, idx) => {
            const p = PEGAWAI_MASTER[idx];
            const hay = `${p.nama || ''} ${p.nip || ''} ${p.jabatan || ''}`.toLowerCase();
            const show = !kw || hay.includes(kw);
            row.style.display = show ? 'flex' : 'none';
            row.dataset.visible = show ? '1' : '0';
        });
    };

    window.toggleCheckAllPegawai = function (checked) {
        document.querySelectorAll('#listPegawaiModal .pegawai-pick-row').forEach(row => {
            if (!checked || row.dataset.visible === '1') {
                const cb = row.querySelector('.cb-pick-pegawai');
                if (cb) cb.checked = checked;
            }
        });
    };

    window.konfirmasiTambahPegawaiTerpilih = function () {
        const sec = state.lampiran_list[activeTargetLampIdx]?.seksi_list[activeTargetSeksiIdx];
        if (!sec) return;
        if (!Array.isArray(sec.items)) sec.items = [];
        const k4 = document.getElementById('batchKolom4Modal').value.trim();
        const k5 = document.getElementById('batchKolom5Modal').value.trim();

        document.querySelectorAll('#listPegawaiModal .cb-pick-pegawai:checked').forEach(cb => {
            const p = PEGAWAI_MASTER[Number(cb.value)];
            if (!p) return;
            sec.items.push({
                nama: p.nama || '',
                nip: p.nip || '',
                golongan: p.golongan || '',
                kolom3: p.jabatan || 'BGTK Provinsi Lampung',
                kolom4: k4 || 'Anggota',
                kolom5: k5 || ''
            });
        });

        $('#modalPilihPegawai').modal('hide');
        renderLampiranForm();
        renderPreview();
    };

    // ── MODAL PASTE EXCEL ──
    window.bukaModalPasteExcel = function (lIdx, sIdx) {
        activeTargetLampIdx = lIdx;
        activeTargetSeksiIdx = sIdx;
        document.getElementById('txtPasteExcelRows').value = '';
        $('#modalPasteExcel').modal('show');
    };

    window.prosesPasteExcel = function () {
        const sec = state.lampiran_list[activeTargetLampIdx]?.seksi_list[activeTargetSeksiIdx];
        if (!sec) return;
        if (!Array.isArray(sec.items)) sec.items = [];

        const raw = document.getElementById('txtPasteExcelRows').value || '';
        const lines = raw.split(/\r\n|\r|\n/);
        lines.forEach(line => {
            const trimmed = line.trim();
            if (!trimmed) return;
            let cols = line.split('\t').map(x => x.trim());
            if (cols.length > 1 && /^\d+\.?$/.test(cols[0])) {
                cols.shift();
            }
            const nama = cols[0] || '';
            if (!nama) return;
            sec.items.push({
                nama: nama,
                nip: '',
                golongan: '',
                kolom3: cols[1] || '',
                kolom4: cols[2] || '',
                kolom5: cols[3] || ''
            });
        });

        $('#modalPasteExcel').modal('hide');
        renderLampiranForm();
        renderPreview();
    };

    // ── MODAL TARIK DARI KEGIATAN (KODE & SDM) ──
    window.bukaModalTarikKegiatan = function () {
        const selTarget = document.getElementById('selTargetLampiranImport');
        let opts = state.lampiran_list.map((l, idx) =>
            `<option value="${idx}" ${idx === state.lampiran_list.length - 1 ? 'selected' : ''}>Ganti isi ${esc(l.label_lampiran || ('Lampiran ' + (idx + 1)))}</option>`
        ).join('');
        opts += `<option value="new">+ Buat Lampiran Baru</option>`;
        selTarget.innerHTML = opts;
        $('#modalTarikKegiatanSk').modal('show');
    };

    window.jalankanTarikKegiatanSk = function () {
        const idKeg = document.getElementById('selTarikIdKegiatan').value;
        if (!idKeg) {
            alert('Silakan pilih kegiatan terlebih dahulu.');
            return;
        }
        const btn = document.getElementById('btnKonfirmasiTarikKeg');
        btn.disabled = true;

        fetch(TARIK_SK_URL + '/' + encodeURIComponent(idKeg))
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res.status !== 'ok') {
                    alert(res.message || 'Gagal menarik data kegiatan.');
                    return;
                }
                const keg = res.kegiatan || {};
                const seksiImported = Array.isArray(res.seksi_list) && res.seksi_list.length
                    ? res.seksi_list
                    : [{ tipe: 'sdm', judul_seksi: 'A. DAFTAR TIM', jumlah_kolom: 4, tampil_nip_golongan: true, merge_kolom4: false, header_1: 'NO', header_2: 'NAMA/NIP/GOLONGAN', header_3: 'JABATAN', header_4: 'KETERANGAN', items: [] }];

                document.getElementById('hiddenIdKegiatan').value = keg.id_kegiatan || 0;
                const targetVal = document.getElementById('selTargetLampiranImport').value;
                const judulLamp = `TIM PANITIA, FASILITATOR DAN PESERTA\n${(keg.nama_kegiatan || '').toUpperCase()} TAHUN ${keg.tahun || new Date().getFullYear()}`;

                if (targetVal === 'new' || !state.lampiran_list.length) {
                    state.lampiran_list.push({
                        label_lampiran: 'Lampiran ' + toRoman(state.lampiran_list.length + 1),
                        judul_lampiran: judulLamp,
                        seksi_list: seksiImported
                    });
                } else {
                    const idx = Number(targetVal);
                    if (state.lampiran_list[idx]) {
                        state.lampiran_list[idx].judul_lampiran = judulLamp;
                        state.lampiran_list[idx].seksi_list = seksiImported;
                    }
                }

                if (document.getElementById('chkSyncJudulDariKegiatan').checked && keg.nama_kegiatan) {
                    const yr = keg.tahun || new Date().getFullYear();
                    state.judul_tentang = `PENETAPAN TIM PANITIA, FASILITATOR DAN PESERTA\n${keg.nama_kegiatan.toUpperCase()}\nTAHUN ${yr}`;
                    document.getElementById('inpJudulTentang').value = state.judul_tentang;
                    if (!document.getElementById('inputJudulDraft').value.trim()) {
                        document.getElementById('inputJudulDraft').value = `SK Kode ${keg.kode_kegiatan} - ${keg.nama_kegiatan}`;
                    }
                    if (state.diktum_list[1]) {
                        const tglPart = keg.rentang_hari ? `pada hari ${keg.rentang_hari}` : `pada Tahun ${yr}`;
                        const lokPart = keg.tempat_lokus ? ` di ${keg.tempat_lokus}` : '';
                        state.diktum_list[1].isi = `Pelaksanaan kegiatan ${keg.nama_kegiatan} Tahun ${yr} akan dilaksanakan ${tglPart}${lokPart};`;
                    }
                    sinkronJudulKeDiktum();
                }

                $('#modalTarikKegiatanSk').modal('hide');
                renderLampiranForm();
                renderPreview();
            })
            .catch(() => {
                btn.disabled = false;
                alert('Gagal menghubungi server.');
            });
    };

    // ── RENDER LIVE PREVIEW A4 ──
    function getColPercents(jml) {
        switch (jml) {
            case 2:  return ['8.5%', '91.5%'];
            case 3:  return ['7.0%', '53.0%', '40.0%'];
            case 5:  return ['6.5%', '35.0%', '20.5%', '22.5%', '15.5%'];
            default: return ['7.0%', '38.0%', '26.0%', '29.0%'];
        }
    }

    function parseJp(v) {
        const s = String(v ?? '').replace(',', '.').trim();
        if (!s || s === '-' || isNaN(Number(s))) return null;
        return Number(s);
    }

    function fmtJp(n) {
        if (Math.abs(n - Math.round(n)) < 0.001) return String(Math.round(n));
        return String(Number(n.toFixed(2))).replace('.', ',');
    }

    function buildSignaturePreviewHtml(isMainDecision) {
        const tempat = (state.tempat_penetapan || 'Bandar Lampung').trim();
        const tgl    = (state.tanggal_surat_teks || '').trim();
        let jab      = (state.jabatan_penandatangan || 'Kepala,').trim() || 'Kepala,';
        if (!jab.endsWith(',')) jab += ',';
        const nama   = (state.nama_penandatangan || 'Hendra Apriawan, S.T.').trim();
        const nip    = (state.nip_penandatangan || '').trim();

        const ttdSpace = state.ttd_data_uri
            ? `<div style="margin:4pt 0;"><img src="${esc(state.ttd_data_uri)}" alt="TTD" style="height:${state.ttd_height_cm}cm; max-width:4.5cm; object-fit:contain;"></div>`
            : `<div style="height:44pt;"></div>`;

        let html = `<div style="margin-left:54%; margin-top:10pt;">`;
        if (isMainDecision) {
            html += `<p style="margin-bottom:2pt;">Ditetapkan di ${esc(tempat)}</p>`;
            html += `<p style="margin-bottom:6pt;">Pada tanggal :${tgl ? ' ' + esc(tgl) : ''}</p>`;
        }
        html += `<p style="margin-bottom:2pt;">${esc(jab)}</p>`;
        html += ttdSpace;
        html += `<p style="font-weight:bold; margin-bottom:${nip ? '1pt' : '8pt'};">${esc(nama)}</p>`;
        if (nip) {
            const nipTxt = /^NIP/i.test(nip) ? nip : ('NIP ' + nip);
            html += `<p style="margin-bottom:8pt;">${esc(nipTxt)}</p>`;
        }
        html += `</div>`;

        if (isMainDecision) {
            const temb = (state.tembusan_list || []).map(x => String(x || '').trim()).filter(Boolean);
            if (temb.length) {
                html += `<div style="margin-top:6pt;"><p style="margin-bottom:2pt;">Tembusan:</p>`;
                if (temb.length === 1) {
                    html += `<p>${esc(temb[0])}</p>`;
                } else {
                    temb.forEach((t, i) => { html += `<p style="margin-bottom:1pt;">${i + 1}. ${esc(t)}</p>`; });
                }
                html += `</div>`;
            }
        }
        return html;
    }

    function buildSubSeksiPreviewHtml(sec) {
        const tipe = sec.tipe || 'sdm';
        let out = '';
        if ((sec.judul_seksi || '').trim()) {
            out += `<p data-keep-next="1" style="font-weight:bold; margin:8pt 0 4pt 0;">${esc(sec.judul_seksi)}</p>`;
        }

        if (tipe === 'struktur_program') {
            const is2Jp = sec.mode_jp === '2_jp';
            const rows = (sec.rows || []).filter(r => (r.no || r.materi || r.jp1 || r.jp2));
            if (!is2Jp) {
                let sum = 0;
                const trs = (rows.length ? rows : [{ no: '1', materi: '-', jp1: '0' }]).map(r => {
                    const n = parseJp(r.jp1);
                    if (!r.is_group && n !== null) sum += n;
                    const st = r.is_group ? 'font-weight:bold;' : '';
                    return `<tr>
                        <td style="text-align:center;${st}">${esc(r.no || '')}</td>
                        <td style="text-align:left;${st}">${escNl(r.materi || '')}</td>
                        <td style="text-align:center;${st}">${esc(r.jp1 ?? '')}</td>
                    </tr>`;
                }).join('');
                out += `<table class="a4-table-bordered">
                    <colgroup><col style="width:8%"><col style="width:77%"><col style="width:15%"></colgroup>
                    <thead><tr><th>${esc(sec.header_1 || 'No.')}</th><th>${esc(sec.header_2 || 'Materi')}</th><th>${esc(sec.header_3 || 'JP')}</th></tr></thead>
                    <tbody>${trs}
                        <tr style="background:#D9D9D9; font-weight:bold;">
                            <td colspan="2" style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">Jumlah</td>
                            <td style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">${fmtJp(sum)}</td>
                        </tr>
                    </tbody></table>`;
                return out;
            }

            let s1 = 0, s2 = 0;
            const trs = (rows.length ? rows : [{ no: '1', materi: '-', jp1: '0', jp2: '0' }]).map(r => {
                const n1 = parseJp(r.jp1), n2 = parseJp(r.jp2);
                if (!r.is_group) { if (n1 !== null) s1 += n1; if (n2 !== null) s2 += n2; }
                const tot = (r.is_group && n1 === null && n2 === null) ? '' : fmtJp((n1 || 0) + (n2 || 0));
                const st = r.is_group ? 'font-weight:bold;' : '';
                return `<tr>
                    <td style="text-align:center;${st}">${esc(r.no || '')}</td>
                    <td style="text-align:left;${st}">${escNl(r.materi || '')}</td>
                    <td style="text-align:center;${st}">${esc(r.jp1 ?? '')}</td>
                    <td style="text-align:center;${st}">${esc(r.jp2 ?? '')}</td>
                    <td style="text-align:center;${st}">${tot}</td>
                </tr>`;
            }).join('');
            out += `<table class="a4-table-bordered">
                <colgroup><col style="width:7%"><col style="width:54%"><col style="width:13%"><col style="width:13%"><col style="width:13%"></colgroup>
                <thead><tr>
                    <th>${esc(sec.header_1 || 'No.')}</th><th>${esc(sec.header_2 || 'Materi')}</th>
                    <th>${esc(sec.header_3 || 'Daring (JP)')}</th><th>${esc(sec.header_4 || 'Luring (JP)')}</th><th>${esc(sec.header_5 || 'Total (JP)')}</th>
                </tr></thead>
                <tbody>${trs}
                    <tr>
                        <td colspan="2" style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">TOTAL</td>
                        <td style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">${fmtJp(s1)}</td>
                        <td style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">${fmtJp(s2)}</td>
                        <td style="text-align:center; font-weight:bold; background:#D9D9D9 !important;">${fmtJp(s1 + s2)}</td>
                    </tr>
                </tbody></table>`;
            return out;
        }

        if (tipe === 'jadwal') {
            const jmlKol = Number(sec.jumlah_kolom || 3) === 4 ? 4 : 3;
            const rows = (sec.rows || []).filter(r => (r.kol1 || r.kol2 || r.kol3 || r.kol4));
            const list = rows.length ? rows : [{ kol1: '1', kol2: '08.00 - 09.30', kol3: '-', kol4: '' }];
            const cg = jmlKol === 4
                ? '<colgroup><col style="width:16%"><col style="width:20%"><col style="width:42%"><col style="width:22%"></colgroup>'
                : '<colgroup><col style="width:8%"><col style="width:24%"><col style="width:68%"></colgroup>';
            const ths = `<th>${esc(sec.header_1 || 'No')}</th><th>${esc(sec.header_2 || 'Waktu')}</th><th>${esc(sec.header_3 || 'Materi')}</th>`
                + (jmlKol === 4 ? `<th>${esc(sec.header_4 || 'Narasumber')}</th>` : '');
            const trs = list.map(r => {
                if (r.is_banner) {
                    const bTxt = r.kol3 || r.kol1 || r.kol2;
                    return `<tr><td colspan="${jmlKol}" style="text-align:center; font-weight:bold; background:#EFEFEF !important;">${esc(bTxt)}</td></tr>`;
                }
                return `<tr>
                    <td style="text-align:center;">${esc(r.kol1 || '')}</td>
                    <td style="text-align:center;">${esc(r.kol2 || '')}</td>
                    <td style="text-align:left;">${escNl(r.kol3 || '')}</td>
                    ${jmlKol === 4 ? `<td style="text-align:center;">${escNl(r.kol4 || '')}</td>` : ''}
                </tr>`;
            }).join('');
            out += `<table class="a4-table-bordered">${cg}<thead><tr>${ths}</tr></thead><tbody>${trs}</tbody></table>`;
            return out;
        }

        if (tipe === 'gambar') {
            const align = ['left', 'center', 'right'].includes(sec.perataan) ? sec.perataan : 'center';
            const maxAreaCm = Math.max(6.0, 21.0 - state.margin_left - state.margin_right);
            const lebarCm = clampNum(sec.lebar_cm, 3.0, maxAreaCm, Math.min(16.0, maxAreaCm));
            const ket = String(sec.keterangan || '').trim();
            if (sec.gambar_data_uri) {
                out += `<div style="text-align:${align}; margin:6pt 0;"><img src="${esc(sec.gambar_data_uri)}" alt="Bagan Lampiran" style="width:${lebarCm}cm; max-width:100%; height:auto; display:inline-block;"></div>`;
            } else {
                out += `<div style="border:1.5pt dashed #94a3b8; padding:22pt 12pt; text-align:center; margin:8pt 0;"><em>[Area Gambar / Bagan — Unggah atau tempel gambar di panel kiri]</em></div>`;
            }
            if (ket) {
                out += `<p style="text-align:${align}; font-style:italic; margin:2pt 0 6pt 0;">${escNl(ket)}</p>`;
            }
            return out;
        }

        // Tabel SDM
        const jmlKol = Math.min(5, Math.max(2, Number(sec.jumlah_kolom || 4)));
        const showNip = !!sec.tampil_nip_golongan;
        const merge4  = !!sec.merge_kolom4;
        const widths  = getColPercents(jmlKol);
        const heads   = [
            sec.header_1 || 'NO',
            sec.header_2 || (showNip ? 'NAMA/NIP/GOLONGAN' : 'NAMA'),
            sec.header_3 || 'JABATAN',
            sec.header_4 || 'KETERANGAN',
            sec.header_5 || 'LOKASI'
        ].slice(0, jmlKol);

        const items = (sec.items || []).filter(it => (it.nama || '').trim() !== '');
        const rowsData = items.length ? items : [{ nama: '-', nip: '', golongan: '', kolom3: '-', kolom4: '-', kolom5: '-' }];

        const getC4 = it => String(it.kolom4 ?? it.peran ?? it.lokasi ?? '').trim();
        const getC5 = it => String(it.kolom5 ?? it.tanggal ?? '').trim();

        // Hitung rowspan untuk kolom 4 & 5 jika merge aktif
        const span4 = new Array(rowsData.length).fill(1);
        const span5 = new Array(rowsData.length).fill(1);
        if (merge4 && jmlKol >= 4) {
            for (let i = 0; i < rowsData.length; ) {
                const v = getC4(rowsData[i]);
                if (!v) { i++; continue; }
                let j = i + 1;
                while (j < rowsData.length && getC4(rowsData[j]) === v) {
                    span4[i]++;
                    span4[j] = 0;
                    j++;
                }
                i = j;
            }
        }
        if (merge4 && jmlKol >= 5) {
            for (let i = 0; i < rowsData.length; ) {
                const v4 = getC4(rowsData[i]), v5 = getC5(rowsData[i]);
                if (!v5) { i++; continue; }
                let j = i + 1;
                while (j < rowsData.length && getC5(rowsData[j]) === v5 && getC4(rowsData[j]) === v4) {
                    span5[i]++;
                    span5[j] = 0;
                    j++;
                }
                i = j;
            }
        }

        const trs = rowsData.map((it, idx) => {
            let idHtml = `<div>${esc(it.nama || '-')}</div>`;
            if (showNip) {
                const nip = (it.nip || '').trim();
                const gol = (it.golongan || '').trim();
                if (nip && nip !== '-') idHtml += `<div>${esc(/^NIP/i.test(nip) ? nip : ('NIP ' + nip))}</div>`;
                if (gol && gol !== '-') idHtml += `<div>${esc(gol)}</div>`;
            }
            const c3 = String(it.kolom3 ?? it.jabatan ?? it.instansi ?? '').trim();
            const c4 = getC4(it);
            const c5 = getC5(it);

            let tds = `<td style="text-align:center;">${idx + 1}</td><td style="text-align:left;">${idHtml}</td>`;
            if (jmlKol >= 3) tds += `<td style="text-align:center;">${escNl(c3)}</td>`;
            if (jmlKol >= 4 && span4[idx] > 0) {
                tds += `<td ${span4[idx] > 1 ? `rowspan="${span4[idx]}"` : ''} style="text-align:center;">${escNl(c4)}</td>`;
            }
            if (jmlKol >= 5 && span5[idx] > 0) {
                tds += `<td ${span5[idx] > 1 ? `rowspan="${span5[idx]}"` : ''} style="text-align:center;">${escNl(c5)}</td>`;
            }
            return `<tr>${tds}</tr>`;
        }).join('');

        out += `<table class="a4-table-bordered">
            <colgroup>${widths.map(w => `<col style="width:${w}">`).join('')}</colgroup>
            <thead><tr>${heads.map(h => `<th>${esc(h)}</th>`).join('')}</tr></thead>
            <tbody>${trs}</tbody>
        </table>`;
        return out;
    }

    function renderPreview() {
        const scrollBox = document.getElementById('previewScrollBox');
        const prevScroll = scrollBox ? scrollBox.scrollTop : 0;
        const fontClass = state.font_family === 'Bookman Old Style' ? 'font-bookman' : '';
        const padStyle  = `padding:${state.margin_top}cm ${state.margin_right}cm ${state.margin_bottom}cm ${state.margin_left}cm;`;

        const kopHtml = state.pakai_kop
            ? `<div style="margin-bottom:10pt; text-align:center;">
                   <img src="${esc(KOP_IMG_URL)}" alt="Kop BGTK Lampung" style="width:100%; aspect-ratio:723/103; height:auto; display:block;">
               </div>`
            : '';

        const jabPembentuk = (state.jabatan_pembentuk || 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG').trim().toUpperCase();
        const nomorRaw     = (state.nomor_surat || '').trim();
        let nomorTampil    = 'Nomor &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
        if (nomorRaw) {
            if (nomorRaw.startsWith('/')) nomorTampil = 'Nomor &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + esc(nomorRaw);
            else if (/^nomor/i.test(nomorRaw)) nomorTampil = esc(nomorRaw);
            else nomorTampil = 'Nomor ' + esc(nomorRaw);
        }

        const judulTentang = (state.judul_tentang || '').trim().toUpperCase();

        const buildKonsideransHtml = (heading, list, numberingMode) => {
            const clean = (list || []).map(x => String(x || '').trim()).filter(Boolean);
            if (!clean.length) return '';
            const rows = clean.map((txt, idx) => {
                const bodyTxt = txt.replace(/^(?:[a-z]{1,2}|\d+)\.\s+/i, '');
                return `<tr>
                    <td style="width:19%; font-weight:bold;">${idx === 0 ? esc(heading) : ''}</td>
                    <td style="width:5%; white-space:nowrap;">${formatKonsideransMarker(idx, numberingMode)}.</td>
                    <td style="text-align:justify;">${formatInlineBoldHtml(bodyTxt)}</td>
                </tr>`;
            }).join('');
            return `<table class="a4-table-borderless"><colgroup><col style="width:19%"><col style="width:5%"><col style="width:76%"></colgroup><tbody>${rows}</tbody></table>`;
        };

        const parseDiktumLines = raw => {
            const rawLines = String(raw || '').split(/\r\n|\r|\n/);
            const parsed = [];
            let minListLead = null;
            for (const rawLine of rawLines) {
                if (rawLine.trim() === '') continue;
                const m = rawLine.match(/^([ \t]*)(\d{1,2}[.)]|[a-zA-Z][.)]|[-•])\s+(.+)$/);
                if (m) {
                    const leadWidth = m[1].replace(/\t/g, '    ').length;
                    if (minListLead === null || leadWidth < minListLead) minListLead = leadWidth;
                    parsed.push({ isList: true, leadWidth, indent: 0, marker: m[2], text: m[3].trim() });
                } else {
                    parsed.push({ isList: false, leadWidth: 0, indent: 0, marker: '', text: rawLine.trim() });
                }
            }
            if (minListLead !== null) {
                for (const row of parsed) {
                    if (row.isList && (row.leadWidth - minListLead) >= 2) row.indent = 1;
                }
            }
            return parsed;
        };

        const formatDiktumIsiHtml = raw => {
            const items = parseDiktumLines(raw);
            if (!items.length) return '';
            if (items.length === 1 && !items[0].isList) {
                return `<div style="text-align:justify;">${formatInlineBoldHtml(items[0].text)}</div>`;
            }
            return items.map((p, i) => {
                const mb = (i === items.length - 1) ? '0' : '2.5pt';
                if (!p.isList) {
                    return `<div style="text-align:justify; margin-bottom:${mb};">${formatInlineBoldHtml(p.text)}</div>`;
                }
                const ml = p.indent > 0 ? '18pt' : '0';
                return `<div style="display:flex; align-items:flex-start; gap:4pt; margin-left:${ml}; margin-bottom:${mb};">
                    <span style="min-width:18pt; flex-shrink:0;">${esc(p.marker)}</span>
                    <div style="flex:1; text-align:justify;">${formatInlineBoldHtml(p.text)}</div>
                </div>`;
            }).join('');
        };

        const menetapkanTeks = (state.menetapkan_teks || 'KEPUTUSAN KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG').trim().toUpperCase();
        const boldLbl = !!state.bold_label_diktum;
        const diktumRows = (state.diktum_list || []).filter(d => (d.label || d.isi)).map(d => `
            <tr>
                <td style="width:19%; ${boldLbl ? 'font-weight:bold;' : ''}">${esc(d.label || '')}</td>
                <td style="width:3%; text-align:center;">:</td>
                <td style="text-align:justify; padding-bottom:6pt;">${formatDiktumIsiHtml(d.isi || '')}</td>
            </tr>
        `).join('');

        let pagesHtml = `
            <div class="a4-paper ${fontClass}" style="${padStyle}">
                ${kopHtml}
                <div style="text-align:center; margin-bottom:10pt;">
                    <p style="font-weight:bold; margin-bottom:1pt;">K E P U T U S A N</p>
                    <p style="font-weight:bold; margin-bottom:1pt;">${esc(jabPembentuk)}</p>
                    <p style="margin-bottom:10pt;">${nomorTampil}</p>
                    <p style="font-weight:bold; margin-bottom:1pt;">TENTANG</p>
                    <p style="font-weight:bold; margin-bottom:10pt;">${escNl(judulTentang)}</p>
                    <p style="font-weight:bold; margin-bottom:8pt;">${esc(jabPembentuk)}</p>
                </div>

                ${buildKonsideransHtml('Menimbang:', state.menimbang_list, state.penomoran_menimbang)}
                ${buildKonsideransHtml('Mengingat:', state.mengingat_list, state.penomoran_mengingat)}

                <p data-keep-next="1" style="text-align:center; font-weight:bold; margin:8pt 0 8pt 0;">M E M U T U S K A N</p>

                <table class="a4-table-borderless">
                    <colgroup><col style="width:19%"><col style="width:3%"><col style="width:78%"></colgroup>
                    <tbody>
                        <tr>
                            <td style="width:19%; font-weight:bold;">Menetapkan</td>
                            <td style="width:3%; text-align:center;">:</td>
                            <td style="font-weight:bold; text-align:justify; padding-bottom:6pt;">${escNl(menetapkanTeks)}</td>
                        </tr>
                        ${diktumRows}
                    </tbody>
                </table>

                ${buildSignaturePreviewHtml(true)}
            </div>
        `;

        // Halaman Lampiran SK
        (state.lampiran_list || []).forEach((lamp, lIdx) => {
            const lbl = (lamp.label_lampiran || ('Lampiran ' + toRoman(lIdx + 1))).trim();
            const jdl = (lamp.judul_lampiran || '').trim().toUpperCase();
            const tgl = (state.tanggal_surat_teks || '').trim();
            const noDisp = nomorRaw.startsWith('/') ? ('&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + esc(nomorRaw)) : esc(nomorRaw);

            const seksiHtml = (lamp.seksi_list || []).map(sec => buildSubSeksiPreviewHtml(sec)).join('');

            pagesHtml += `
                <div class="a4-paper ${fontClass}" style="${padStyle}">
                    <p data-keep-next="1" style="margin-bottom:2pt;">${esc(lbl)}</p>
                    <table class="a4-table-borderless" data-keep-next="1" style="margin-bottom:8pt;">
                        <colgroup><col style="width:13%"><col style="width:2.5%"><col style="width:84.5%"></colgroup>
                        <tbody>
                            <tr><td style="width:13%;">Nomor</td><td style="width:2.5%;">:</td><td>${noDisp}</td></tr>
                            <tr><td>Tanggal</td><td>:</td><td>${esc(tgl)}</td></tr>
                        </tbody>
                    </table>
                    ${jdl ? `<p data-keep-next="1" style="text-align:center; font-weight:bold; margin:6pt 0 10pt 0;">${escNl(jdl)}</p>` : ''}
                    ${seksiHtml}
                    ${buildSignaturePreviewHtml(false)}
                </div>
            `;
        });

        const container = document.getElementById('a4PreviewContainer');
        container.innerHTML = pagesHtml;
        if (typeof window.paginateA4Preview === 'function') {
            window.paginateA4Preview(container, { onImageLoad: () => renderPreview() });
        }
        applyZoom();
        if (scrollBox) scrollBox.scrollTop = prevScroll;
    }

    function applyZoom() {
        const holder = document.getElementById('a4ScaleHolder');
        if (!holder) return;
        holder.style.transform = `scale(${currentZoom})`;
        // Sesuaikan tinggi pembungkus agar scroll rapi saat di-zoom
        requestAnimationFrame(() => {
            const naturalH = holder.scrollHeight;
            holder.style.marginBottom = (naturalH * (currentZoom - 1)) + 'px';
        });
    }

    window.setPreviewZoom = function (z) {
        currentZoom = z;
        applyZoom();
    };

    // ── SUBMIT SIMPAN & DOWNLOAD ──
    function getJudulDraftFinal() {
        let j = document.getElementById('inputJudulDraft').value.trim();
        if (!j) {
            const firstLine = String(state.judul_tentang || '').split(/\r\n|\r|\n/)[0].trim();
            j = firstLine ? ('SK ' + firstLine) : 'Draft SK Kepala BGTK';
        }
        return j;
    }

    window.submitSimpanDraft = function (afterAction) {
        document.getElementById('hiddenJudulDraft').value  = getJudulDraftFinal();
        document.getElementById('hiddenPayloadJson').value = JSON.stringify(state);
        document.getElementById('hiddenAfterAction').value = afterAction || 'stay';
        document.getElementById('formSimpanDraft').submit();
    };

    window.submitDownloadLangsung = function () {
        document.getElementById('dlJudulDraft').value  = getJudulDraftFinal();
        document.getElementById('dlPayloadJson').value = JSON.stringify(state);
        document.getElementById('formDownloadLangsung').submit();
    };

    // Inisialisasi awal
    hydrateStaticInputs();
    bindStaticListeners();
    renderMenimbangForm();
    renderMengingatForm();
    renderDiktumForm();
    renderLampiranForm();
    renderTembusanForm();
    renderPreview();
})();
</script>
<?= $this->endSection() ?>
