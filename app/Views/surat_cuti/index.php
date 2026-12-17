<?php $this->extend('layouts/main') ?>
<?php $this->section('content') ?>

<?php
$oldTglMulai   = old('tanggal_mulai') ?: date('Y-m-d');
$oldTglSelesai = old('tanggal_selesai') ?: date('Y-m-d');
$oldLamaHari   = old('lama_hari') ?: '1';
$oldAlasan     = (string) (old('alasan_cuti') ?? '');
$oldAlamat     = (string) (old('alamat_cuti') ?? '');
$oldTelp       = (string) (old('no_telp') ?? '');
$oldMasaKerja  = old('masa_kerja') !== null ? (string) old('masa_kerja') : (string) ($masaKerjaDefault ?? '');
$cutiInfo        = $cutiInfo ?? null;
$nonWorkingDates = $nonWorkingDates ?? [];
$jenisCutiMap    = $jenisCutiMap ?? \App\Libraries\SuratCutiDocxGenerator::JENIS_CUTI_MAP;
$qTahun          = (int) ($cutiInfo['tahun'] ?? date('Y'));
$qHakDasar       = (int) ($cutiInfo['hak_dasar'] ?? 12);
$qCarryN1        = (int) ($cutiInfo['carry_n1'] ?? 0);
$qCarryN2        = (int) ($cutiInfo['carry_n2'] ?? 0);
$qCarryTot       = (int) ($cutiInfo['carry_over_total'] ?? 0);
$qDitangguh      = ! empty($cutiInfo['ditangguhkan_n1']);
$qCbTambah       = (int) ($cutiInfo['tambahan_cuti_bersama'] ?? 0);
$qCbDetail       = $cutiInfo['detail_tugas_cuti_bersama'] ?? [];
$qTotalHak       = (int) ($cutiInfo['total_hak_cuti_tahunan'] ?? 12);
$qTerpakai       = (int) ($cutiInfo['terpakai_cuti_tahunan'] ?? 0);
$qSisaTahunan    = (int) ($cutiInfo['sisa_cuti_tahunan'] ?? 12);
$qKhususPppk     = (int) ($cutiInfo['kuota_khusus_pppk_mendesak'] ?? 0);
$qSisaKhusus     = (int) ($cutiInfo['sisa_khusus_pppk'] ?? 0);
$qAmbilCutiBsr   = ! empty($cutiInfo['ambil_cuti_besar']);
$qSyarat1Thn     = $cutiInfo !== null ? ! empty($cutiInfo['memenuhi_syarat_1_tahun']) : true;
$qSyarat5Thn     = $cutiInfo !== null ? ! empty($cutiInfo['memenuhi_syarat_5_tahun']) : true;
$qMasaKerjaTeks  = (string) ($cutiInfo['masa_kerja_teks'] ?? ($masaKerjaDefault ?? '-'));
$qSisaEfektif    = $qKhususPppk > 0 ? $qSisaKhusus : $qSisaTahunan;

$oldSisaCuti   = old('sisa_cuti') !== null
    ? (string) old('sisa_cuti')
    : ($cutiInfo !== null ? (string) $qSisaEfektif : '');
$oldNomorSurat = (string) (old('nomor_surat') ?? '');
$oldLampiran   = (string) (old('lampiran') ?? '');
$oldTglSurat   = old('tanggal_surat') ?: date('Y-m-d');

$pegNama       = (string) ($pegawai['nama'] ?? '-');
$pegNip        = (string) ($pegawai['nip'] ?? $nip);
$pegGolongan   = (string) ($pegawai['golongan'] ?? '-');
$pegJabatan    = (string) ($pegawai['jabatan'] ?? '-');
$statusPegawai = strtoupper(trim((string) ($pegawai['status_pegawai'] ?? 'PNS')));
$isPppkPegawai = ($statusPegawai === 'PPPK');
$sebutanPeg    = $isPppkPegawai
    ? 'Pegawai Pemerintah dengan Perjanjian Kerja'
    : 'Pegawai Negeri Sipil';
$unitKerja     = 'Balai Guru dan Tenaga Kependidikan Provinsi Lampung';

$oldJenisRaw   = (string) (old('jenis_cuti') ?: ($selectedJenis ?? 'cuti_tahunan'));
$oldJenisMeta  = \App\Libraries\SuratCutiDocxGenerator::resolveJenisCutiMeta($oldJenisRaw);
if ($isPppkPegawai && ! empty($oldJenisMeta['pns_only'])) {
    $oldJenisMeta = $jenisCutiMap['cuti_tahunan'];
}
$oldJenisSlug  = (string) $oldJenisMeta['slug'];
?>

<style>
    .sc-layout-grid {
        display: grid;
        grid-template-columns: minmax(340px, 430px) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 992px) {
        .sc-layout-grid {
            grid-template-columns: 1fr;
        }
    }

    .sc-preview-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 16px;
        background: var(--bg-secondary);
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 8px;
    }
    [data-theme="light"] .sc-preview-topbar {
        background: #f8fafc;
    }
    .sc-zoom-bar {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-wrap: wrap;
    }
    .sc-zoom-btn {
        background: var(--bg-card);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        border-radius: 6px;
        padding: 3px 9px;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .sc-zoom-btn:hover,
    .sc-zoom-btn.active {
        border-color: var(--accent);
        color: var(--accent-light);
        background: rgba(99,102,241,0.12);
    }

    .sc-preview-canvas {
        background: #334155;
        padding: 20px 16px;
        max-height: calc(100vh - 150px);
        overflow: auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }
    [data-theme="light"] .sc-preview-canvas {
        background: #cbd5e1;
    }

    .sc-a4-viewport {
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }
    .sc-a4-scale {
        transform-origin: top left;
    }

    /* Lembar A4 Halaman 1 & 2 (12 pt) */
    .sc-a4-sheet {
        width: 210mm;
        min-height: 297mm;
        background: #ffffff !important;
        color: #000000 !important;
        padding: 1.0cm 1.8cm 1.5cm 2.0cm;
        box-sizing: border-box;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.42);
        font-family: "Times New Roman", Times, Georgia, serif !important;
        font-size: 12pt !important;
        line-height: 1.3 !important;
        position: relative;
    }
    .sc-a4-sheet,
    .sc-a4-sheet * {
        font-family: "Times New Roman", Times, Georgia, serif !important;
        font-size: 12pt !important;
        color: #000000 !important;
    }
    /* Lembar A4 Halaman 3 Formulir (10.5 pt, margin 0.9cm 1.5cm) */
    .sc-a4-sheet.sc-sheet-form {
        padding: 0.9cm 1.5cm 0.9cm 1.5cm;
        font-size: 10.5pt !important;
        line-height: 1.2 !important;
    }
    .sc-a4-sheet.sc-sheet-form,
    .sc-a4-sheet.sc-sheet-form * {
        font-size: 10.5pt !important;
    }

    .sc-a4-sheet p {
        margin: 0;
    }
    .sc-page-badge {
        position: absolute;
        right: 10mm;
        bottom: 4.5mm;
        font-family: Arial, Helvetica, sans-serif !important;
        font-size: 8.5pt !important;
        line-height: 1 !important;
        color: #94a3b8 !important;
        pointer-events: none;
        user-select: none;
    }

    .sc-tbl-noborder {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .sc-tbl-noborder td {
        border: none !important;
        padding: 1pt 2pt 1pt 0;
        vertical-align: top;
        line-height: 1.25 !important;
        word-wrap: break-word;
    }

    .sc-tbl-bordered {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
    }
    .sc-tbl-bordered td {
        border: 1px solid #000000 !important;
        padding: 2pt 5pt;
        vertical-align: top;
        line-height: 1.18 !important;
        word-wrap: break-word;
    }
    .sc-tbl-catatan td {
        border: 1px solid #000000 !important;
        padding: 5pt 7pt;
        vertical-align: top;
        line-height: 1.25 !important;
    }
    .sc-tbl-approval td.sc-open-cell {
        border-top: 1px solid #000000 !important;
        border-right: 1px solid #000000 !important;
        border-left: none !important;
        border-bottom: none !important;
    }

    .sc-form-divider {
        border: none;
        border-top: 1px solid var(--border);
        margin: 14px 0 12px;
    }
    .sc-quota-card {
        background: rgba(20, 184, 166, 0.08);
        border: 1px solid rgba(20, 184, 166, 0.30);
        border-radius: var(--radius-sm);
        padding: 12px 14px;
        margin-bottom: 16px;
    }
    .sc-quota-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        margin-top: 8px;
    }
    .sc-quota-cell {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 6px 6px;
        text-align: center;
    }
    .sc-quota-cell .qv { font-size: 14px; font-weight: 800; color: var(--text-primary); line-height: 1.15; }
    .sc-quota-cell .ql { font-size: 9.5px; color: var(--text-muted); margin-top: 2px; text-transform: uppercase; letter-spacing: 0.3px; }
    .sc-sisa-chips { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
    .sc-sisa-chip {
        background: var(--bg-secondary);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        border-radius: 999px;
        padding: 2px 9px;
        font-size: 10.5px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
    }
    .sc-sisa-chip:hover { border-color: var(--accent); color: var(--accent-light); }
</style>

<?php if (! empty($pegawaiNavList)): ?>
<div class="card-dark" style="margin-bottom:18px;">
    <div class="card-body-dark" style="padding:14px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span class="badge-custom badge-primary"><i class="fas fa-users-cog"></i> Mode Super Admin</span>
            <span style="font-size:13px;color:var(--text-secondary);">Pilih pegawai untuk dibuatkan paket Surat Cuti (3 Halaman):</span>
        </div>
        <div style="min-width:280px;flex:0 1 380px;">
            <select class="form-control-dark" onchange="if(this.value){ var j=document.getElementById('inpJenisCuti'); window.location.href='<?= base_url('surat-cuti') ?>/' + encodeURIComponent(this.value) + (j && j.value ? ('?jenis=' + encodeURIComponent(j.value)) : ''); }" style="padding:8px 12px;font-size:13px;">
                <?php foreach ($pegawaiNavList as $pItem): ?>
                <option value="<?= esc($pItem['nip'], 'attr') ?>" <?= ($pItem['nip'] === $nip) ? 'selected' : '' ?>>
                    <?= esc($pItem['nama']) ?> — <?= esc($pItem['jabatan'] ?: $pItem['nip']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="sc-layout-grid">
    <!-- KOLOM KIRI: FORM INPUT SURAT CUTI ASN -->
    <div class="card-dark">
        <div class="card-header-dark">
            <h6><i class="fas fa-calendar-minus header-icon"></i> Buat Paket Surat Cuti ASN</h6>
            <span class="badge-custom badge-success" id="badgeJenisCutiAktif"><i class="fas fa-check-circle"></i> <?= esc($oldJenisMeta['label']) ?></span>
        </div>

        <div class="card-body-dark">
            <!-- Ringkasan Pegawai, Atasan Langsung & Pejabat Berwenang -->
            <div style="background:var(--bg-secondary);border:1px solid var(--border);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;">
                <div style="margin-bottom:8px;">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:2px;">Data Pegawai (<?= esc($statusPegawai) ?>)</div>
                    <div style="font-size:14px;font-weight:700;color:var(--text-primary);"><?= esc($pegNama) ?></div>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:1px;">NIP: <span style="font-family:monospace;"><?= esc($pegNip) ?></span> &middot; <?= esc($pegJabatan) ?></div>
                </div>
                <div style="border-top:1px solid var(--border);padding-top:8px;display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);">Atasan Langsung</div>
                        <div style="font-size:12px;font-weight:700;color:var(--accent-light);"><?= esc($atasan['nama']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);"><?= $isPtp ? 'Kepala BGTK (JF PTP)' : 'Kasubbag Umum' ?></div>
                    </div>
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--text-muted);">Pejabat Berwenang</div>
                        <div style="font-size:12px;font-weight:700;color:var(--text-primary);"><?= esc($pejabat['nama']) ?></div>
                        <div style="font-size:11px;color:var(--text-muted);">Kepala BGTK</div>
                    </div>
                </div>
            </div>

            <?php if ($cutiInfo !== null): ?>
            <!-- Ringkasan Perhitungan Hak & Sisa Cuti Tahunan Otomatis -->
            <div class="sc-quota-card" id="cardKuotaTahunan">
                <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#14b8a6;">
                        <i class="fas fa-umbrella-beach"></i> Kuota Cuti Tahunan <?= $qTahun ?>
                    </div>
                    <span class="badge-custom <?= $qSisaEfektif <= 0 ? 'badge-danger' : ($qSisaEfektif <= 3 ? 'badge-warning' : 'badge-success') ?>" style="font-size:11px;">
                        Sisa Tersedia: <?= $qSisaEfektif ?> hari kerja
                    </span>
                </div>
                <div class="sc-quota-grid">
                    <div class="sc-quota-cell">
                        <div class="qv"><?= $qHakDasar ?></div>
                        <div class="ql">Hak Dasar</div>
                    </div>
                    <div class="sc-quota-cell">
                        <div class="qv" style="color:<?= $qCarryTot > 0 ? 'var(--accent-light)' : 'var(--text-muted)' ?>;"><?= $qCarryTot > 0 ? '+' . $qCarryTot : '0' ?></div>
                        <div class="ql">Carry-Over</div>
                    </div>
                    <div class="sc-quota-cell">
                        <div class="qv" style="color:<?= $qCbTambah > 0 ? '#14b8a6' : 'var(--text-muted)' ?>;"><?= $qCbTambah > 0 ? '+' . $qCbTambah : '0' ?></div>
                        <div class="ql">+ Cuti Bersama</div>
                    </div>
                    <div class="sc-quota-cell">
                        <div class="qv" style="color:<?= $qTerpakai > 0 ? 'var(--warning)' : 'var(--text-muted)' ?>;"><?= $qTerpakai ?></div>
                        <div class="ql">Terpakai</div>
                    </div>
                </div>
                <?php if ($qCbTambah > 0 && ! empty($qCbDetail)): ?>
                <div style="margin-top:8px;font-size:11px;color:var(--text-secondary);line-height:1.45;">
                    <strong style="color:#14b8a6;"><i class="fas fa-briefcase"></i> Pengganti Cuti Bersama (Kode &amp; SDM):</strong>
                    <?php foreach ($qCbDetail as $idxCb => $cbItem): ?>
                        <?= $idxCb > 0 ? ', ' : '' ?>Kode <?= esc($cbItem['kode_kegiatan']) ?> (<?= esc($cbItem['tanggal']) ?>)
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                <div id="infoDampakKuotaTahunan" style="display:none;margin-top:7px;font-size:11px;color:var(--text-secondary);line-height:1.4;"></div>
                <?php if ($qAmbilCutiBsr): ?>
                <div style="margin-top:8px;font-size:11.5px;color:#f87171;font-weight:600;">
                    <i class="fas fa-ban"></i> Hak Cuti Tahunan <?= $qTahun ?> gugur karena sudah mengambil Cuti Besar di tahun yang sama.
                </div>
                <?php elseif ($qKhususPppk > 0): ?>
                <div style="margin-top:8px;font-size:11.5px;color:var(--warning);">
                    <i class="fas fa-info-circle"></i> PPPK masa kerja &lt; 1 tahun: kuota khusus alasan keluarga mendesak <strong><?= $qSisaKhusus ?>/<?= $qKhususPppk ?> hari kerja</strong> (wajib bukti pendukung).
                </div>
                <?php endif; ?>
                <?php if (in_array($role ?? '', ['super_admin', 'admin'], true)): ?>
                <div style="margin-top:6px;text-align:right;">
                    <a href="<?= base_url('rekap-cuti?tahun=' . $qTahun) ?>" style="font-size:11px;color:var(--accent-light);font-weight:600;">
                        Kelola Saldo &amp; Kalender di Rekap Cuti &rarr;
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= base_url('surat-cuti/download/' . urlencode($nip)) ?>" id="formSuratCuti">
                <?= csrf_field() ?>

                <!-- 0. Pilihan Jenis Cuti ASN -->
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label-dark">Jenis Cuti <span style="color:var(--danger);">*</span></label>
                    <select name="jenis_cuti" id="inpJenisCuti" class="form-control-dark" required>
                        <?php foreach ($jenisCutiMap as $jSlug => $jMeta):
                            $disabledPppk = $isPppkPegawai && ! empty($jMeta['pns_only']);
                            $suffixLabel  = $disabledPppk ? ' — Khusus PNS' : (! empty($jMeta['min_mk_tahun']) ? ' (PNS ≥ ' . (int) $jMeta['min_mk_tahun'] . ' Thn)' : '');
                        ?>
                        <option value="<?= esc($jSlug, 'attr') ?>" <?= $oldJenisSlug === $jSlug ? 'selected' : '' ?> <?= $disabledPppk ? 'disabled' : '' ?>>
                            <?= (int) $jMeta['no'] ?>. <?= esc($jMeta['label']) ?><?= esc($suffixLabel) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <div id="infoKetentuanJenisCuti" style="margin-top:6px;padding:7px 10px;border-radius:6px;background:rgba(99,102,241,0.10);border:1px solid rgba(99,102,241,0.28);font-size:11.5px;color:var(--text-secondary);line-height:1.45;"></div>
                </div>

                <!-- 1. Rentang Tanggal Cuti -->
                <div class="grid grid-2" style="gap:12px;">
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Tanggal Mulai Cuti <span style="color:var(--danger);">*</span></label>
                        <input type="date" name="tanggal_mulai" id="inpTglMulai" class="form-control-dark" value="<?= esc($oldTglMulai, 'attr') ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Tanggal Selesai Cuti <span style="color:var(--danger);">*</span></label>
                        <input type="date" name="tanggal_selesai" id="inpTglSelesai" class="form-control-dark" value="<?= esc($oldTglSelesai, 'attr') ?>" required>
                    </div>
                </div>

                <!-- 2. Lama Cuti (Hari Kerja / Hari Kalender) -->
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label-dark" id="lblLamaCuti">Lama Cuti (Hari Kerja) <span style="color:var(--danger);">*</span></label>
                    <input type="number" name="lama_hari" id="inpLamaHari" class="form-control-dark" min="1" max="1500" value="<?= esc($oldLamaHari, 'attr') ?>" required>
                    <div id="infoTerbilangHari" style="font-size:11.5px;color:var(--accent-light);margin-top:4px;font-weight:600;"></div>
                    <div id="infoLiburTerkecuali" style="display:none;font-size:11px;color:#14b8a6;margin-top:3px;"></div>
                    <div id="warnMelebihiSisa" style="display:none;margin-top:6px;padding:7px 10px;border-radius:6px;background:rgba(239,68,68,0.14);border:1px solid rgba(239,68,68,0.35);color:#f87171;font-size:11.5px;font-weight:600;"></div>
                    <div id="hintCaraHitungHari" style="font-size:11px;color:var(--text-muted);margin-top:2px;">Dihitung otomatis Senin–Jumat dan mengecualikan Hari Libur Nasional &amp; Cuti Bersama.</div>
                </div>

                <!-- 3. Alasan Cuti -->
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label-dark">Alasan Cuti <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="alasan_cuti" id="inpAlasanCuti" class="form-control-dark" maxlength="250" value="<?= esc($oldAlasan, 'attr') ?>" placeholder="Contoh: Urusan keluarga" required>
                </div>

                <!-- 4. Alamat & Telepon Selama Cuti -->
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label-dark">Alamat Selama Menjalankan Cuti <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="alamat_cuti" id="inpAlamatCuti" class="form-control-dark" maxlength="200" value="<?= esc($oldAlamat, 'attr') ?>" placeholder="Contoh: Bandar Lampung / Pesisir Barat" required>
                </div>

                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label-dark">Nomor Telepon / HP Aktif <span style="color:var(--danger);">*</span></label>
                    <input type="text" name="no_telp" id="inpNoTelp" class="form-control-dark" maxlength="40" value="<?= esc($oldTelp, 'attr') ?>" placeholder="Contoh: 082177822128" required>
                </div>

                <hr class="sc-form-divider">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:10px;">Data Tambahan (Opsional)</div>

                <div class="grid grid-2" style="gap:12px;">
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Masa Kerja</label>
                        <input type="text" name="masa_kerja" id="inpMasaKerja" class="form-control-dark" maxlength="60" value="<?= esc($oldMasaKerja, 'attr') ?>" placeholder="Contoh: 16 tahun 0 bulan">
                    </div>
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Sisa Cuti (Hari)</label>
                        <input type="number" name="sisa_cuti" id="inpSisaCuti" class="form-control-dark" min="0" max="60" value="<?= esc($oldSisaCuti, 'attr') ?>" placeholder="Kosongkan jika diisi TU">
                        <?php if ($cutiInfo !== null): ?>
                        <div class="sc-sisa-chips">
                            <button type="button" class="sc-sisa-chip" id="btnChipSisaSaatIni" title="Isi sisa cuti sebelum pengajuan ini">Saat Ini (<?= $qSisaEfektif ?>)</button>
                            <button type="button" class="sc-sisa-chip" id="btnChipSisaSetelah" title="Isi sisa cuti dikurangi lama pengajuan ini">Setelah Cuti</button>
                            <button type="button" class="sc-sisa-chip" id="btnChipSisaKosong" title="Kosongkan agar diisi manual oleh TU">Kosongkan</button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="grid grid-2" style="gap:12px;">
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Nomor Surat Izin</label>
                        <input type="text" name="nomor_surat" id="inpNomorSurat" class="form-control-dark" maxlength="120" value="<?= esc($oldNomorSurat, 'attr') ?>" placeholder="Kosongkan / mis. 0145">
                    </div>
                    <div class="form-group" style="margin-bottom:12px;">
                        <label class="form-label-dark">Lampiran</label>
                        <input type="text" name="lampiran" id="inpLampiran" class="form-control-dark" maxlength="60" value="<?= esc($oldLampiran, 'attr') ?>" placeholder="Kosongkan / mis. 1 berkas">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label-dark">Tanggal Surat / Pengajuan</label>
                    <input type="date" name="tanggal_surat" id="inpTglSurat" class="form-control-dark" value="<?= esc($oldTglSurat, 'attr') ?>" required>
                </div>

                <button type="submit" class="btn-primary-dark" style="width:100%;justify-content:center;padding:12px 20px;font-size:14px;">
                    <i class="fas fa-file-word"></i> Download Paket Surat Cuti (.docx &mdash; 3 Halaman)
                </button>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: LIVE PREVIEW 3 HALAMAN KERTAS A4 WYSIWYG -->
    <div class="card-dark" style="margin-bottom:0;">
        <div class="sc-preview-topbar">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <h6 style="margin:0;font-weight:700;font-size:14px;color:var(--text-primary);display:flex;align-items:center;gap:7px;">
                    <i class="fas fa-file-word" style="color:var(--accent);"></i> Live Preview 3 Halaman A4
                </h6>
                <span class="badge-custom badge-secondary">Times New Roman &middot; 3 Lembar A4</span>
            </div>
            <div class="sc-zoom-bar">
                <button type="button" class="sc-zoom-btn active" id="btnJumpHal1" title="Loncat ke Halaman 1">Hal 1</button>
                <button type="button" class="sc-zoom-btn" id="btnJumpHal2" title="Loncat ke Halaman 2">Hal 2</button>
                <button type="button" class="sc-zoom-btn" id="btnJumpHal3" title="Loncat ke Halaman 3">Hal 3</button>
                <span style="width:1px;height:16px;background:var(--border);margin:0 3px;"></span>
                <button type="button" class="sc-zoom-btn" id="btnZoomOut" title="Perkecil"><i class="fas fa-minus"></i></button>
                <span id="lblZoomPct" style="font-size:11.5px;font-weight:700;color:var(--text-secondary);min-width:40px;text-align:center;">100%</span>
                <button type="button" class="sc-zoom-btn" id="btnZoomIn" title="Perbesar"><i class="fas fa-plus"></i></button>
                <button type="button" class="sc-zoom-btn" id="btnZoomFit" title="Sesuaikan Lebar Layar">Fit</button>
            </div>
        </div>

        <div class="sc-preview-canvas" id="scPreviewCanvas">
            <!-- ═══ HALAMAN 1: SURAT IZIN CUTI TAHUNAN ═══ -->
            <div class="sc-a4-viewport" id="scViewport1">
                <div class="sc-a4-scale" id="scScale1">
                    <div class="sc-a4-sheet" id="scSheet1">
                        <?php if (is_file(FCPATH . 'assets/img/kop_bgtk_lampung.png')): ?>
                        <p style="text-align:center;line-height:1;margin:0;">
                            <img src="<?= base_url('assets/img/kop_bgtk_lampung.png') ?>" alt="Kop BGTK Provinsi Lampung" style="width:100%;height:auto;aspect-ratio:723/103;display:block;margin:0 auto;">
                        </p>
                        <?php endif; ?>

                        <div style="height:6pt;"></div>
                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:13.84%;">
                                <col style="width:2.05%;">
                                <col style="width:53.34%;">
                                <col style="width:30.77%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td>Nomor</td>
                                    <td>:</td>
                                    <td id="prevH1Nomor"></td>
                                    <td style="text-align:right;" id="prevH1Tanggal"></td>
                                </tr>
                                <tr>
                                    <td>Lampiran</td>
                                    <td>:</td>
                                    <td id="prevH1Lampiran"></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>Perihal</td>
                                    <td>:</td>
                                    <td colspan="2" id="prevH1Perihal">SURAT IZIN CUTI TAHUNAN</td>
                                </tr>
                            </tbody>
                        </table>

                        <p style="margin-top:13pt;margin-bottom:5pt;padding-left:18pt;text-indent:-18pt;text-align:justify;">
                            1.&nbsp;&nbsp;&nbsp;<span id="prevH1Butir1Prefix">Diberikan Cuti Tahunan untuk tahun <?= date('Y') ?></span> kepada <?= esc($sebutanPeg) ?> :
                        </p>

                        <div style="padding-left:18pt;">
                            <table class="sc-tbl-noborder">
                                <colgroup>
                                    <col style="width:29.28%;">
                                    <col style="width:2.13%;">
                                    <col style="width:68.59%;">
                                </colgroup>
                                <tbody>
                                    <tr><td>Nama</td><td>:</td><td><?= esc($pegNama) ?></td></tr>
                                    <tr><td>NIP</td><td>:</td><td><?= esc($pegNip) ?></td></tr>
                                    <tr><td>Pangkat / golongan ruang</td><td>:</td><td><?= esc($pegGolongan) ?></td></tr>
                                    <tr><td>Jabatan</td><td>:</td><td><?= esc($pegJabatan) ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <p style="margin-top:8pt;margin-bottom:6pt;padding-left:18pt;text-align:justify;" id="prevH1KalimatLama"></p>

                        <p style="margin-bottom:3pt;padding-left:36pt;text-indent:-18pt;text-align:justify;">
                            a)&nbsp;&nbsp;Sebelum menjalankan <span id="prevH1SubA">Cuti Tahunan</span>, wajib menyerahkan pekerjaannya kepada atasan langsungnya.
                        </p>
                        <p style="margin-bottom:8pt;padding-left:36pt;text-indent:-18pt;text-align:justify;">
                            b)&nbsp;&nbsp;Setelah menjalankan <span id="prevH1SubB">Cuti Tahunan</span>, wajib melaporkan diri kepada atasan langsungnya.
                        </p>

                        <p style="margin-top:3pt;margin-bottom:16pt;padding-left:18pt;text-indent:-18pt;text-align:justify;">
                            2.&nbsp;&nbsp;&nbsp;Demikian Surat Izin <span id="prevH1Butir2">Cuti Tahunan</span> ini dibuat untuk dipergunakan sebagaimana mestinya.
                        </p>

                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:56.93%;">
                                <col style="width:43.07%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td>
                                        <p style="line-height:1.25;">Kepala,</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;"><?= esc($pejabat['nama']) ?></p>
                                        <p style="line-height:1.25;">NIP. <?= esc($pejabat['nip']) ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <span class="sc-page-badge" id="prevBadgeHal1">Hal. 1 / 3 &mdash; Surat Izin Cuti Tahunan</span>
                    </div>
                </div>
            </div>

            <!-- ═══ HALAMAN 2: SURAT PERMOHONAN CUTI TAHUNAN ═══ -->
            <div class="sc-a4-viewport" id="scViewport2">
                <div class="sc-a4-scale" id="scScale2">
                    <div class="sc-a4-sheet" id="scSheet2">
                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:54.88%;">
                                <col style="width:45.12%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td>
                                        <p style="margin-bottom:7pt;line-height:1.25;">Bandar Lampung, <span id="prevH2Tanggal"></span></p>
                                        <p style="margin-bottom:4pt;line-height:1.25;">Kepada</p>
                                        <p style="line-height:1.25;">Yth. Bapak Kepala Balai Guru dan</p>
                                        <p style="line-height:1.25;">Tenaga Kependidikan</p>
                                        <p style="margin-bottom:5pt;line-height:1.25;">Provinsi Lampung</p>
                                        <p style="margin-bottom:9pt;line-height:1.25;">Di Bandar Lampung</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <p style="margin-top:3pt;margin-bottom:5pt;">Yang bertandatangan dibawah ini :</p>
                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:29.74%;">
                                <col style="width:2.05%;">
                                <col style="width:68.21%;">
                            </colgroup>
                            <tbody>
                                <tr><td>Nama</td><td>:</td><td><?= esc($pegNama) ?></td></tr>
                                <tr><td>NIP</td><td>:</td><td><?= esc($pegNip) ?></td></tr>
                                <tr><td>Pangkat / golongan ruang</td><td>:</td><td><?= esc($pegGolongan) ?></td></tr>
                                <tr><td>Jabatan</td><td>:</td><td><?= esc($pegJabatan) ?></td></tr>
                                <tr><td>Satuan Organisasi</td><td>:</td><td><?= esc($unitKerja) ?></td></tr>
                            </tbody>
                        </table>

                        <p style="margin-top:10pt;margin-bottom:11pt;text-align:justify;line-height:1.45;" id="prevH2KalimatPermohonan"></p>

                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:56.93%;">
                                <col style="width:43.07%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td>
                                        <p style="line-height:1.25;">Hormat saya,</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;">&nbsp;</p>
                                        <p style="line-height:1.25;"><?= esc($pegNama) ?></p>
                                        <p style="line-height:1.25;"><?= $pegNip !== '' ? ('NIP. ' . esc($pegNip)) : '' ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div style="height:10pt;"></div>
                        <table class="sc-tbl-bordered sc-tbl-catatan">
                            <colgroup>
                                <col style="width:48.20%;">
                                <col style="width:51.80%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td rowspan="2">
                                        <p style="margin-bottom:2pt;">CATATAN PEJABAT KEPEGAWAIAN :</p>
                                        <p>ATASAN LANGSUNG :</p>
                                    </td>
                                    <td>
                                        <p>CATATAN PERTIMBANGAN ATASAN LANGSUNG :</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p style="font-weight:bold;text-decoration:underline;"><?= esc($atasan['nama']) ?></p>
                                        <p style="font-weight:bold;">NIP. <?= esc($atasan['nip']) ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>KEPUTUSAN PEJABAT YANG BERWENANG MEMBERI CUTI :</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p style="font-weight:bold;text-decoration:underline;"><?= esc($pejabat['nama']) ?></p>
                                        <p style="font-weight:bold;">NIP. <?= esc($pejabat['nip']) ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <span class="sc-page-badge" id="prevBadgeHal2">Hal. 2 / 3 &mdash; Permohonan Cuti Tahunan</span>
                    </div>
                </div>
            </div>

            <!-- ═══ HALAMAN 3: FORMULIR PERMINTAAN DAN PEMBERIAN CUTI ═══ -->
            <div class="sc-a4-viewport" id="scViewport3">
                <div class="sc-a4-scale" id="scScale3">
                    <div class="sc-a4-sheet sc-sheet-form" id="scSheet3">
                        <table class="sc-tbl-noborder">
                            <colgroup>
                                <col style="width:48.06%;">
                                <col style="width:51.94%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td></td>
                                    <td>
                                        <p style="line-height:1.18;">Bandar Lampung, <span id="prevH3Tanggal"></span></p>
                                        <p style="line-height:1.18;">Kepada :</p>
                                        <p style="line-height:1.18;">Bapak Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung</p>
                                        <p style="line-height:1.18;margin-bottom:4pt;">di Bandar Lampung</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <p style="text-align:center;font-weight:bold;margin:2pt 0 5pt 0;">FORMULIR PERMINTAAN DAN PEMBERIAN CUTI</p>

                        <!-- I. DATA PEGAWAI -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:19.60%;">
                                <col style="width:38.22%;">
                                <col style="width:14.70%;">
                                <col style="width:27.48%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="4" style="font-weight:bold;">I. DATA PEGAWAI</td></tr>
                                <tr><td>Nama</td><td><?= esc($pegNama) ?></td><td>NIP</td><td><?= esc($pegNip) ?></td></tr>
                                <tr><td>Jabatan</td><td><?= esc($pegJabatan) ?></td><td>Masa Kerja</td><td id="prevH3MasaKerja"></td></tr>
                                <tr><td>Unit Kerja</td><td><?= esc($unitKerja) ?></td><td></td><td></td></tr>
                            </tbody>
                        </table>

                        <!-- II. JENIS CUTI YANG DIAMBIL ** -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:38.22%;">
                                <col style="width:11.76%;">
                                <col style="width:34.35%;">
                                <col style="width:15.67%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="4" style="font-weight:bold;">II. JENIS CUTI YANG DIAMBIL **</td></tr>
                                <tr><td>1. Cuti Tahunan</td><td id="prevH3Chk_cuti_tahunan" style="text-align:center;font-weight:bold;">&radic;</td><td>2. Cuti Besar</td><td id="prevH3Chk_cuti_besar" style="text-align:center;font-weight:bold;"></td></tr>
                                <tr><td>3. Cuti Sakit</td><td id="prevH3Chk_cuti_sakit" style="text-align:center;font-weight:bold;"></td><td>4. Cuti Melahirkan</td><td id="prevH3Chk_cuti_melahirkan" style="text-align:center;font-weight:bold;"></td></tr>
                                <tr><td>5. Cuti Karena Alasan Penting</td><td id="prevH3Chk_cuti_alasan_penting" style="text-align:center;font-weight:bold;"></td><td>6. Cuti di Luar Tanggungan Negara</td><td id="prevH3Chk_cuti_luar_tanggungan_negara" style="text-align:center;font-weight:bold;"></td></tr>
                            </tbody>
                        </table>

                        <!-- III. ALASAN CUTI -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <tbody>
                                <tr><td style="font-weight:bold;">III. ALASAN CUTI</td></tr>
                                <tr><td style="min-height:20pt;height:20pt;" id="prevH3Alasan"></td></tr>
                            </tbody>
                        </table>

                        <!-- IV. LAMANYA CUTI -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:16.66%;">
                                <col style="width:15.68%;">
                                <col style="width:17.64%;">
                                <col style="width:21.56%;">
                                <col style="width:6.90%;">
                                <col style="width:21.56%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="6" style="font-weight:bold;">IV. LAMANYA CUTI</td></tr>
                                <tr>
                                    <td>Selama</td>
                                    <td id="prevH3Lama"></td>
                                    <td>Mulai tanggal</td>
                                    <td id="prevH3Mulai"></td>
                                    <td style="text-align:center;">s/d</td>
                                    <td id="prevH3Selesai"></td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- V. CATATAN CUTI *** -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:13.23%;">
                                <col style="width:13.23%;">
                                <col style="width:16.17%;">
                                <col style="width:46.05%;">
                                <col style="width:11.32%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="5" style="font-weight:bold;">V. CATATAN CUTI ***</td></tr>
                                <tr><td colspan="3">1. CUTI TAHUNAN</td><td>2. CUTI BESAR</td><td></td></tr>
                                <tr><td>Tahun</td><td>Sisa</td><td>Keterangan</td><td>3. CUTI SAKIT</td><td></td></tr>
                                <tr><td id="prevH3Row1Thn"><?= date('Y') ?></td><td id="prevH3Row1Sisa" style="white-space:pre;">        hari</td><td id="prevH3Row1Ket">Cuti Tahunan</td><td>4. CUTI MELAHIRKAN</td><td></td></tr>
                                <tr><td id="prevH3Row2Thn">&nbsp;</td><td id="prevH3Row2Sisa" style="white-space:pre;"></td><td id="prevH3Row2Ket"></td><td>5. CUTI KARENA ALASAN PENTING</td><td></td></tr>
                                <tr><td id="prevH3Row3Thn">&nbsp;</td><td id="prevH3Row3Sisa" style="white-space:pre;"></td><td id="prevH3Row3Ket"></td><td>6. CUTI DI LUAR TANGGUNGAN NEGARA</td><td></td></tr>
                            </tbody>
                        </table>

                        <!-- VI. ALAMAT SELAMA MENJALANKAN CUTI -->
                        <table class="sc-tbl-bordered" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:53.90%;">
                                <col style="width:8.82%;">
                                <col style="width:37.28%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="3" style="font-weight:bold;">VI. ALAMAT SELAMA MENJALANKAN CUTI</td></tr>
                                <tr><td></td><td>TELP</td><td id="prevH3Telp"></td></tr>
                                <tr>
                                    <td id="prevH3Alamat"></td>
                                    <td colspan="2">
                                        <p>Hormat saya</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p style="text-decoration:underline;"><?= esc($pegNama) ?></p>
                                        <p><?= $pegNip !== '' ? ('NIP. ' . esc($pegNip)) : '' ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- VII. PERTIMBANGAN ATASAN LANGSUNG -->
                        <table class="sc-tbl-bordered sc-tbl-approval" style="margin-bottom:4pt;">
                            <colgroup>
                                <col style="width:16.17%;">
                                <col style="width:22.05%;">
                                <col style="width:26.46%;">
                                <col style="width:35.32%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="4" style="font-weight:bold;">VII. PERTIMBANGAN ATASAN LANGSUNG</td></tr>
                                <tr><td>DISETUJUI</td><td>PERUBAHAN</td><td>DITANGGUHKAN</td><td>TIDAK DISETUJUI</td></tr>
                                <tr><td style="height:14pt;"></td><td></td><td></td><td></td></tr>
                                <tr>
                                    <td colspan="3" class="sc-open-cell"></td>
                                    <td>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p style="font-weight:bold;text-decoration:underline;"><?= esc($atasan['nama']) ?></p>
                                        <p style="font-weight:bold;">NIP. <?= esc($atasan['nip']) ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI -->
                        <table class="sc-tbl-bordered sc-tbl-approval">
                            <colgroup>
                                <col style="width:16.17%;">
                                <col style="width:22.05%;">
                                <col style="width:26.46%;">
                                <col style="width:35.32%;">
                            </colgroup>
                            <tbody>
                                <tr><td colspan="4" style="font-weight:bold;">VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI</td></tr>
                                <tr><td>DISETUJUI</td><td>PERUBAHAN</td><td>DITANGGUHKAN</td><td>TIDAK DISETUJUI</td></tr>
                                <tr><td style="height:14pt;"></td><td></td><td></td><td></td></tr>
                                <tr>
                                    <td colspan="3" class="sc-open-cell"></td>
                                    <td>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p style="font-weight:bold;text-decoration:underline;"><?= esc($pejabat['nama']) ?></p>
                                        <p style="font-weight:bold;">NIP. <?= esc($pejabat['nip']) ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <span class="sc-page-badge">Hal. 3 / 3 &mdash; Formulir Permintaan &amp; Pemberian Cuti</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(function () {
    var BULAN_INDO = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    var NON_WORKING_DATES = <?= json_encode($nonWorkingDates, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    var JENIS_CUTI_MAP = <?= json_encode($jenisCutiMap, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
    var CUTI_META = {
        hasInfo: <?= $cutiInfo !== null ? 'true' : 'false' ?>,
        statusPegawai: <?= json_encode($statusPegawai, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
        memenuhiSyarat1Tahun: <?= $qSyarat1Thn ? 'true' : 'false' ?>,
        memenuhiSyarat5Tahun: <?= $qSyarat5Thn ? 'true' : 'false' ?>,
        masaKerjaTeks: <?= json_encode($qMasaKerjaTeks, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>,
        sisaEfektif: <?= (int) $qSisaEfektif ?>,
        carryN1: <?= (int) $qCarryN1 ?>,
        carryN2: <?= (int) $qCarryN2 ?>,
        ditangguhkanN1: <?= $qDitangguh ? 'true' : 'false' ?>,
        ambilCutiBesar: <?= $qAmbilCutiBsr ? 'true' : 'false' ?>,
        khususPppk: <?= (int) $qKhususPppk ?>
    };

    var inpJenisCuti        = document.getElementById('inpJenisCuti');
    var badgeJenisAktif     = document.getElementById('badgeJenisCutiAktif');
    var infoKetentuanJenis  = document.getElementById('infoKetentuanJenisCuti');
    var infoDampakKuota     = document.getElementById('infoDampakKuotaTahunan');
    var lblLamaCuti         = document.getElementById('lblLamaCuti');
    var hintCaraHitungHari  = document.getElementById('hintCaraHitungHari');
    var inpTglMulai         = document.getElementById('inpTglMulai');
    var inpTglSelesai       = document.getElementById('inpTglSelesai');
    var inpLamaHari         = document.getElementById('inpLamaHari');
    var inpAlasanCuti       = document.getElementById('inpAlasanCuti');
    var inpAlamatCuti       = document.getElementById('inpAlamatCuti');
    var inpNoTelp           = document.getElementById('inpNoTelp');
    var inpMasaKerja        = document.getElementById('inpMasaKerja');
    var inpSisaCuti         = document.getElementById('inpSisaCuti');
    var inpNomorSurat       = document.getElementById('inpNomorSurat');
    var inpLampiran         = document.getElementById('inpLampiran');
    var inpTglSurat         = document.getElementById('inpTglSurat');
    var infoTerbilang       = document.getElementById('infoTerbilangHari');
    var infoLiburTerkecuali = document.getElementById('infoLiburTerkecuali');
    var warnMelebihiSisa    = document.getElementById('warnMelebihiSisa');
    var btnChipSisaSaatIni  = document.getElementById('btnChipSisaSaatIni');
    var btnChipSisaSetelah  = document.getElementById('btnChipSisaSetelah');
    var btnChipSisaKosong   = document.getElementById('btnChipSisaKosong');

    var prevH1Nomor       = document.getElementById('prevH1Nomor');
    var prevH1Lampiran    = document.getElementById('prevH1Lampiran');
    var prevH1Tanggal     = document.getElementById('prevH1Tanggal');
    var prevH1Perihal     = document.getElementById('prevH1Perihal');
    var prevH1Butir1Pref  = document.getElementById('prevH1Butir1Prefix');
    var prevH1KalimatLama = document.getElementById('prevH1KalimatLama');
    var prevH1SubA        = document.getElementById('prevH1SubA');
    var prevH1SubB        = document.getElementById('prevH1SubB');
    var prevH1Butir2      = document.getElementById('prevH1Butir2');
    var prevBadgeHal1     = document.getElementById('prevBadgeHal1');
    var prevH2Tanggal     = document.getElementById('prevH2Tanggal');
    var prevH2KalimatPerm = document.getElementById('prevH2KalimatPermohonan');
    var prevBadgeHal2     = document.getElementById('prevBadgeHal2');
    var prevH3Tanggal     = document.getElementById('prevH3Tanggal');
    var prevH3MasaKerja   = document.getElementById('prevH3MasaKerja');
    var prevH3Alasan      = document.getElementById('prevH3Alasan');
    var prevH3Lama        = document.getElementById('prevH3Lama');
    var prevH3Mulai       = document.getElementById('prevH3Mulai');
    var prevH3Selesai     = document.getElementById('prevH3Selesai');
    var prevH3Row1Thn     = document.getElementById('prevH3Row1Thn');
    var prevH3Row1Sisa    = document.getElementById('prevH3Row1Sisa');
    var prevH3Row1Ket     = document.getElementById('prevH3Row1Ket');
    var prevH3Row2Thn     = document.getElementById('prevH3Row2Thn');
    var prevH3Row2Sisa    = document.getElementById('prevH3Row2Sisa');
    var prevH3Row2Ket     = document.getElementById('prevH3Row2Ket');
    var prevH3Row3Thn     = document.getElementById('prevH3Row3Thn');
    var prevH3Row3Sisa    = document.getElementById('prevH3Row3Sisa');
    var prevH3Row3Ket     = document.getElementById('prevH3Row3Ket');
    var prevH3Telp        = document.getElementById('prevH3Telp');
    var prevH3Alamat      = document.getElementById('prevH3Alamat');
    var prevH3ChkMap      = {
        cuti_tahunan: document.getElementById('prevH3Chk_cuti_tahunan'),
        cuti_besar: document.getElementById('prevH3Chk_cuti_besar'),
        cuti_sakit: document.getElementById('prevH3Chk_cuti_sakit'),
        cuti_melahirkan: document.getElementById('prevH3Chk_cuti_melahirkan'),
        cuti_alasan_penting: document.getElementById('prevH3Chk_cuti_alasan_penting'),
        cuti_luar_tanggungan_negara: document.getElementById('prevH3Chk_cuti_luar_tanggungan_negara')
    };

    var canvasEl   = document.getElementById('scPreviewCanvas');
    var lblZoomPct = document.getElementById('lblZoomPct');
    var btnZoomIn  = document.getElementById('btnZoomIn');
    var btnZoomOut = document.getElementById('btnZoomOut');
    var btnZoomFit = document.getElementById('btnZoomFit');
    var btnJump1   = document.getElementById('btnJumpHal1');
    var btnJump2   = document.getElementById('btnJumpHal2');
    var btnJump3   = document.getElementById('btnJumpHal3');

    var pages = [
        { vp: document.getElementById('scViewport1'), sc: document.getElementById('scScale1'), sh: document.getElementById('scSheet1'), btn: btnJump1 },
        { vp: document.getElementById('scViewport2'), sc: document.getElementById('scScale2'), sh: document.getElementById('scSheet2'), btn: btnJump2 },
        { vp: document.getElementById('scViewport3'), sc: document.getElementById('scScale3'), sh: document.getElementById('scSheet3'), btn: btnJump3 },
    ];

    var currentZoom = 1;
    var autoFitMode = true;

    function parseYmd(ymd) {
        if (!ymd) return null;
        var p = ymd.split('-');
        if (p.length !== 3) return null;
        var d = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
        return isNaN(d.getTime()) ? null : d;
    }

    function fmtTglIndo(ymd) {
        var d = parseYmd(ymd);
        if (!d) return '....................';
        return d.getDate() + ' ' + BULAN_INDO[d.getMonth()] + ' ' + d.getFullYear();
    }

    function fmtRentangIndo(ymd1, ymd2) {
        var d1 = parseYmd(ymd1);
        var d2 = parseYmd(ymd2);
        if (!d1) return '....................';
        if (!d2 || ymd1 === ymd2) return fmtTglIndo(ymd1);
        if (d1.getFullYear() === d2.getFullYear() && d1.getMonth() === d2.getMonth()) {
            return d1.getDate() + ' s.d ' + d2.getDate() + ' ' + BULAN_INDO[d2.getMonth()] + ' ' + d2.getFullYear();
        }
        if (d1.getFullYear() === d2.getFullYear()) {
            return d1.getDate() + ' ' + BULAN_INDO[d1.getMonth()] + ' s.d ' + fmtTglIndo(ymd2);
        }
        return fmtTglIndo(ymd1) + ' s.d ' + fmtTglIndo(ymd2);
    }

    function getActiveJenisMeta() {
        var slug = inpJenisCuti ? inpJenisCuti.value : 'cuti_tahunan';
        return JENIS_CUTI_MAP[slug] || JENIS_CUTI_MAP.cuti_tahunan;
    }

    function getKetentuanTeks(slug) {
        var isPppk = CUTI_META.statusPegawai === 'PPPK';
        if (slug === 'cuti_tahunan') {
            return isPppk
                ? 'PPPK masa kerja ≥ 1 tahun berhak 12 hari kerja/tahun (akumulasi maks. 18 hari jika > 2 thn, 24 hari jika > 3 thn). Masa kerja < 1 tahun: maks. 6 hari kerja khusus alasan keluarga mendesak.'
                : 'PNS masa kerja ≥ 1 tahun berhak 12 hari kerja/tahun (carry-over N-1 maks. 6 hari, atau maks. 24 hari jika tidak diambil ≥ 2 tahun berturut-turut / ditangguhkan dinas).';
        }
        if (slug === 'cuti_besar') {
            return 'Khusus PNS masa kerja ≥ 5 tahun terus-menerus · Maks. 3 bulan (93 hari kalender). Mengambil Cuti Besar menggugurkan hak Cuti Tahunan pada tahun berjalan.';
        }
        if (slug === 'cuti_sakit') {
            return isPppk
                ? 'PPPK: sakit 1–14 hari wajib melampirkan surat keterangan dokter; sakit berkepanjangan dibatasi maks. 1 bulan (gugur kandungan maks. 1,5 bulan). Tidak memotong Cuti Tahunan.'
                : 'PNS: sakit > 1 hari wajib surat keterangan dokter; maks. 1 tahun (dapat diperpanjang maks. 6 bulan); gugur kandungan maks. 1,5 bulan. Tidak memotong Cuti Tahunan.';
        }
        if (slug === 'cuti_melahirkan') {
            return 'Berlaku bagi PNS & PPPK untuk kelahiran anak ke-1 s.d. ke-3 sejak diangkat ASN · Maks. 3 bulan (93 hari kalender). Tidak memotong Cuti Tahunan.';
        }
        if (slug === 'cuti_alasan_penting') {
            return 'Khusus PNS (keluarga inti sakit keras/meninggal, perkawinan, musibah, dll.) · Maks. 1 bulan (31 hari kalender). Tidak memotong Cuti Tahunan.';
        }
        if (slug === 'cuti_luar_tanggungan_negara') {
            return 'Khusus PNS masa kerja ≥ 5 tahun terus-menerus karena alasan pribadi mendesak · Maks. 3 tahun (dapat diperpanjang maks. 1 tahun), tanpa penghasilan ASN.';
        }
        return '';
    }

    function analisisRentangHari(ymd1, ymd2) {
        var d1 = parseYmd(ymd1);
        var d2 = parseYmd(ymd2);
        if (!d1 || !d2 || d2 < d1) return { kerja: 0, kalender: 0, skipped: [] };
        var kalender = Math.round((d2.getTime() - d1.getTime()) / 86400000) + 1;
        if (kalender > 1500) {
            return { kerja: 0, kalender: kalender, skipped: [] };
        }
        var cur = new Date(d1.getTime());
        var kerja = 0;
        var guard = 0;
        var skipped = [];
        while (cur <= d2 && guard < 1500) {
            guard++;
            var dow = cur.getDay();
            var ymd = cur.getFullYear() + '-' + String(cur.getMonth() + 1).padStart(2, '0') + '-' + String(cur.getDate()).padStart(2, '0');
            if (dow !== 0 && dow !== 6) {
                if (NON_WORKING_DATES && NON_WORKING_DATES[ymd]) {
                    skipped.push(fmtTglIndo(ymd) + ' (' + NON_WORKING_DATES[ymd] + ')');
                } else {
                    kerja++;
                }
            }
            cur.setDate(cur.getDate() + 1);
        }
        return { kerja: kerja, kalender: kalender, skipped: skipped };
    }

    function hitungHariKerja(ymd1, ymd2) {
        return analisisRentangHari(ymd1, ymd2).kerja;
    }

    function terbilangRec(n) {
        var dasar = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if (n < 12) return dasar[n];
        if (n < 20) return dasar[n - 10] + ' belas';
        if (n < 100) {
            var p = Math.floor(n / 10);
            var s = n % 10;
            return dasar[p] + ' puluh' + (s > 0 ? ' ' + dasar[s] : '');
        }
        if (n < 200) {
            var s2 = n - 100;
            return 'seratus' + (s2 > 0 ? ' ' + terbilangRec(s2) : '');
        }
        if (n < 1000) {
            var r = Math.floor(n / 100);
            var s3 = n % 100;
            return dasar[r] + ' ratus' + (s3 > 0 ? ' ' + terbilangRec(s3) : '');
        }
        if (n < 2000) {
            var s4 = n - 1000;
            return 'seribu' + (s4 > 0 ? ' ' + terbilangRec(s4) : '');
        }
        if (n < 1000000) {
            var rb = Math.floor(n / 1000);
            var s5 = n % 1000;
            return terbilangRec(rb) + ' ribu' + (s5 > 0 ? ' ' + terbilangRec(s5) : '');
        }
        return String(n);
    }

    function terbilangTitle(n) {
        var raw = terbilangRec(Math.max(1, parseInt(n, 10) || 1)).trim();
        return raw.replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }

    function fmtNomorSuratCuti(rawNomor, tahun) {
        var clean = String(rawNomor || '').trim().replace(/^(?:nomor|no\.?)\s*:?\s*/i, '').trim();
        if (!clean) return '';
        if (clean.indexOf('/') === -1) {
            return clean + '/B7.12/KP.11/' + tahun;
        }
        return clean;
    }

    function applyZoom(z) {
        currentZoom = Math.max(0.35, Math.min(1.35, z));
        pages.forEach(function (pg) {
            if (!pg.sh || !pg.sc || !pg.vp) return;
            pg.sc.style.transform = 'scale(' + currentZoom.toFixed(4) + ')';
            var rawW = pg.sh.offsetWidth || 794;
            var rawH = pg.sh.offsetHeight || 1123;
            pg.vp.style.width  = Math.ceil(rawW * currentZoom) + 'px';
            pg.vp.style.height = Math.ceil(rawH * currentZoom) + 'px';
        });
        if (lblZoomPct) {
            lblZoomPct.textContent = Math.round(currentZoom * 100) + '%';
        }
    }

    function fitToCanvas() {
        if (!canvasEl || !pages[0].sh) return;
        var availW = canvasEl.clientWidth - 36;
        var rawW   = pages[0].sh.offsetWidth || 794;
        if (availW <= 120 || rawW <= 0) return;
        applyZoom(Math.min(1, availW / rawW));
    }

    function syncPreview() {
        var meta   = getActiveJenisMeta();
        var slug   = meta.slug;
        var isHK   = !!meta.is_hari_kerja;
        var isPppk = CUTI_META.statusPegawai === 'PPPK';
        var t1     = inpTglMulai ? inpTglMulai.value : '';
        var t2     = inpTglSelesai ? inpTglSelesai.value : '';
        var d1     = parseYmd(t1);
        var tahun  = d1 ? String(d1.getFullYear()) : String(new Date().getFullYear());
        var lama   = Math.max(1, parseInt(inpLamaHari ? inpLamaHari.value : '1', 10) || 1);
        var terbil = terbilangTitle(lama);
        var rentang = fmtRentangIndo(t1, t2);
        var tglSuratStr = fmtTglIndo(inpTglSurat ? inpTglSurat.value : '');

        if (badgeJenisAktif) {
            badgeJenisAktif.innerHTML = '<i class="fas fa-check-circle"></i> ' + meta.label;
        }
        if (infoKetentuanJenis) {
            infoKetentuanJenis.textContent = getKetentuanTeks(slug);
        }
        if (inpAlasanCuti && meta.alasan_placeholder) {
            inpAlasanCuti.placeholder = meta.alasan_placeholder;
        }
        if (lblLamaCuti) {
            lblLamaCuti.innerHTML = (isHK ? 'Lama Cuti (Hari Kerja) ' : 'Lama Cuti (Hari Kalender) ') + '<span style="color:var(--danger);">*</span>';
        }
        if (hintCaraHitungHari) {
            hintCaraHitungHari.textContent = isHK
                ? 'Dihitung otomatis Senin–Jumat dan mengecualikan Hari Libur Nasional & Cuti Bersama.'
                : 'Dihitung otomatis berdasarkan hari kalender penuh (termasuk akhir pekan & hari libur).';
        }
        if (infoDampakKuota) {
            if (slug === 'cuti_tahunan') {
                infoDampakKuota.style.display = 'none';
                infoDampakKuota.textContent = '';
            } else if (slug === 'cuti_besar') {
                infoDampakKuota.textContent = 'Catatan: Pengambilan Cuti Besar menggugurkan hak Cuti Tahunan pada tahun berjalan.';
                infoDampakKuota.style.color = '#f87171';
                infoDampakKuota.style.display = 'block';
            } else {
                infoDampakKuota.textContent = 'Catatan: ' + meta.label + ' tidak memotong saldo Cuti Tahunan di atas.';
                infoDampakKuota.style.color = '#14b8a6';
                infoDampakKuota.style.display = 'block';
            }
        }

        var analisis = analisisRentangHari(t1, t2);
        if (infoTerbilang) {
            infoTerbilang.textContent = 'Terbilang: ' + lama + ' (' + terbil + ') ' + meta.satuan_lama;
        }
        if (infoLiburTerkecuali) {
            if (isHK && analisis.skipped.length > 0) {
                infoLiburTerkecuali.textContent = 'Hari libur/cuti bersama dikecualikan: ' + analisis.skipped.join('; ');
                infoLiburTerkecuali.style.display = 'block';
            } else {
                infoLiburTerkecuali.textContent = '';
                infoLiburTerkecuali.style.display = 'none';
            }
        }
        if (warnMelebihiSisa) {
            var warnMsg = '';
            var isSoftNote = false;
            var effKal = Math.max(analisis.kalender || 0, lama);
            if (slug === 'cuti_tahunan') {
                if (t1 && t2 && analisis.kerja === 0) {
                    warnMsg = 'Seluruh tanggal yang dipilih jatuh pada akhir pekan / Hari Libur Nasional / Cuti Bersama (0 hari kerja efektif).';
                } else if (CUTI_META.hasInfo && CUTI_META.ambilCutiBesar) {
                    warnMsg = 'Pegawai PNS ini sudah mengambil Cuti Besar tahun berjalan sehingga tidak berhak mengajukan Cuti Tahunan.';
                } else if (CUTI_META.hasInfo && !CUTI_META.memenuhiSyarat1Tahun && !isPppk) {
                    warnMsg = 'PNS/CPNS wajib memiliki masa kerja minimal 1 tahun terus-menerus untuk mengambil Cuti Tahunan (masa kerja: ' + CUTI_META.masaKerjaTeks + ').';
                } else if (CUTI_META.hasInfo && lama > CUTI_META.sisaEfektif) {
                    warnMsg = 'Lama cuti (' + lama + ' hari kerja) melebihi sisa cuti tersedia (' + CUTI_META.sisaEfektif + ' hari kerja).';
                }
            } else if (slug === 'cuti_besar') {
                if (isPppk) warnMsg = 'Cuti Besar tidak berlaku bagi pegawai PPPK.';
                else if (CUTI_META.hasInfo && !CUTI_META.memenuhiSyarat5Tahun) warnMsg = 'Cuti Besar hanya berlaku bagi PNS dengan masa kerja minimal 5 tahun terus-menerus (masa kerja saat ini: ' + CUTI_META.masaKerjaTeks + ').';
                else if (effKal > 93) warnMsg = 'Lama Cuti Besar paling lama 3 bulan (maksimal 93 hari kalender).';
            } else if (slug === 'cuti_sakit') {
                if (isPppk && effKal > 46) warnMsg = 'Bagi PPPK, Cuti Sakit paling lama 1 bulan (atau 1,5 bulan khusus gugur kandungan / 46 hari).';
                else if (isPppk && effKal > 31) { warnMsg = 'Catatan PPPK: Durasi > 1 bulan hanya berlaku khusus untuk gugur kandungan (maks. 1,5 bulan).'; isSoftNote = true; }
                else if (!isPppk && effKal > 548) warnMsg = 'Bagi PNS, Cuti Sakit paling lama 1 tahun (atau maksimal 1,5 tahun termasuk perpanjangan 6 bulan).';
            } else if (slug === 'cuti_melahirkan') {
                if (effKal > 93) warnMsg = 'Lama Cuti Melahirkan paling lama 3 bulan (maksimal 93 hari kalender).';
            } else if (slug === 'cuti_alasan_penting') {
                if (isPppk) warnMsg = 'Cuti Karena Alasan Penting tidak berdiri terpisah bagi PPPK.';
                else if (effKal > 31) warnMsg = 'Cuti Karena Alasan Penting paling lama 1 bulan (maksimal 31 hari kalender).';
            } else if (slug === 'cuti_luar_tanggungan_negara') {
                if (isPppk) warnMsg = 'Cuti di Luar Tanggungan Negara (CLTN) tidak berlaku bagi pegawai PPPK.';
                else if (CUTI_META.hasInfo && !CUTI_META.memenuhiSyarat5Tahun) warnMsg = 'CLTN hanya berlaku bagi PNS dengan masa kerja minimal 5 tahun terus-menerus (masa kerja saat ini: ' + CUTI_META.masaKerjaTeks + ').';
                else if (effKal > 1462) warnMsg = 'Lama CLTN paling lama 3 tahun (atau maksimal 4 tahun termasuk perpanjangan 1 tahun).';
                else if (effKal > 1096) { warnMsg = 'Catatan: CLTN di atas 3 tahun memerlukan persetujuan perpanjangan paling lama 1 tahun.'; isSoftNote = true; }
            }
            warnMelebihiSisa.textContent = warnMsg;
            warnMelebihiSisa.style.display = warnMsg ? 'block' : 'none';
            warnMelebihiSisa.style.color = isSoftNote ? 'var(--warning)' : '#f87171';
            warnMelebihiSisa.style.borderColor = isSoftNote ? 'rgba(245,158,11,0.35)' : 'rgba(239,68,68,0.35)';
            warnMelebihiSisa.style.background = isSoftNote ? 'rgba(245,158,11,0.12)' : 'rgba(239,68,68,0.14)';
        }
        if (prevH1Nomor) {
            prevH1Nomor.textContent = fmtNomorSuratCuti(inpNomorSurat ? inpNomorSurat.value : '', tahun);
        }
        if (prevH1Lampiran) {
            prevH1Lampiran.textContent = inpLampiran ? inpLampiran.value.trim() : '';
        }
        if (prevH1Tanggal) prevH1Tanggal.textContent = tglSuratStr;
        if (prevH1Perihal) prevH1Perihal.textContent = 'SURAT IZIN ' + meta.upper;
        if (prevH1Butir1Pref) {
            prevH1Butir1Pref.textContent = meta.pakai_untuk_tahun
                ? ('Diberikan ' + meta.label + ' untuk tahun ' + tahun)
                : ('Diberikan ' + meta.label);
        }
        if (prevH1KalimatLama) {
            prevH1KalimatLama.textContent = 'Selama ' + lama + ' (' + terbil + ') ' + meta.satuan_lama + ', pada tanggal ' + rentang + ' dengan ketentuan sebagai berikut :';
        }
        if (prevH1SubA)    prevH1SubA.textContent   = meta.label;
        if (prevH1SubB)    prevH1SubB.textContent   = meta.label;
        if (prevH1Butir2)  prevH1Butir2.textContent = meta.label;
        if (prevBadgeHal1) prevBadgeHal1.textContent = 'Hal. 1 / 3 — Surat Izin ' + meta.label;

        if (prevH2Tanggal) prevH2Tanggal.textContent = tglSuratStr;
        if (prevH2KalimatPerm) {
            prevH2KalimatPerm.textContent = 'Dengan ini mengajukan permintaan ' + meta.lower + ' terhitung mulai tanggal ' + rentang
                + '. Demikianlah permintaan ini saya buat untuk dapat dipertimbangkan sebagaimana mestinya.';
        }
        if (prevBadgeHal2) prevBadgeHal2.textContent = 'Hal. 2 / 3 — Permohonan ' + meta.label;

        Object.keys(prevH3ChkMap).forEach(function (k) {
            if (prevH3ChkMap[k]) {
                prevH3ChkMap[k].textContent = (k === slug) ? '\u221A' : '';
            }
        });

        if (prevH3Tanggal)   prevH3Tanggal.textContent   = tglSuratStr;
        if (prevH3MasaKerja) prevH3MasaKerja.textContent = inpMasaKerja ? inpMasaKerja.value.trim() : '';
        if (prevH3Alasan)    prevH3Alasan.textContent    = inpAlasanCuti ? inpAlasanCuti.value.trim() : '';
        if (prevH3Lama)      prevH3Lama.textContent      = lama + ' Hari';
        if (prevH3Mulai)     prevH3Mulai.textContent     = fmtTglIndo(t1);
        if (prevH3Selesai)   prevH3Selesai.textContent   = fmtTglIndo(t2);
        var sisaVal   = inpSisaCuti ? inpSisaCuti.value.trim() : '';
        var sisaLabel = sisaVal !== '' ? (sisaVal + ' hari') : '        hari';
        var thnNum    = parseInt(tahun, 10) || new Date().getFullYear();
        var ketN1     = CUTI_META.ditangguhkanN1 ? 'Ditangguhkan' : 'Sisa N-1';
        var s1 = [tahun, sisaLabel, 'Cuti Tahunan'];
        var s2 = ['\u00A0', '', ''];
        var s3 = ['\u00A0', '', ''];
        if (CUTI_META.carryN2 > 0) {
            s1 = [String(thnNum - 2), CUTI_META.carryN2 + ' hari', 'Sisa N-2'];
            s2 = [String(thnNum - 1), CUTI_META.carryN1 + ' hari', ketN1];
            s3 = [tahun, sisaLabel, 'Cuti Tahunan'];
        } else if (CUTI_META.carryN1 > 0) {
            s1 = [String(thnNum - 1), CUTI_META.carryN1 + ' hari', ketN1];
            s2 = [tahun, sisaLabel, 'Cuti Tahunan'];
            s3 = ['\u00A0', '', ''];
        }
        if (prevH3Row1Thn)  prevH3Row1Thn.textContent  = s1[0];
        if (prevH3Row1Sisa) prevH3Row1Sisa.textContent = s1[1];
        if (prevH3Row1Ket)  prevH3Row1Ket.textContent  = s1[2];
        if (prevH3Row2Thn)  prevH3Row2Thn.textContent  = s2[0];
        if (prevH3Row2Sisa) prevH3Row2Sisa.textContent = s2[1];
        if (prevH3Row2Ket)  prevH3Row2Ket.textContent  = s2[2];
        if (prevH3Row3Thn)  prevH3Row3Thn.textContent  = s3[0];
        if (prevH3Row3Sisa) prevH3Row3Sisa.textContent = s3[1];
        if (prevH3Row3Ket)  prevH3Row3Ket.textContent  = s3[2];
        if (prevH3Telp)   prevH3Telp.textContent   = inpNoTelp ? inpNoTelp.value.trim() : '';
        if (prevH3Alamat) prevH3Alamat.textContent = inpAlamatCuti ? inpAlamatCuti.value.trim() : '';

        if (autoFitMode) fitToCanvas();
        else applyZoom(currentZoom);
    }

    function onDateOrJenisChange() {
        var meta = getActiveJenisMeta();
        var t1 = inpTglMulai ? inpTglMulai.value : '';
        var t2 = inpTglSelesai ? inpTglSelesai.value : '';
        if (t1 && t2 && t2 < t1 && inpTglSelesai) {
            inpTglSelesai.value = t1;
            t2 = t1;
        }
        if (t1 && t2 && inpLamaHari) {
            var an = analisisRentangHari(t1, t2);
            var hVal = meta.is_hari_kerja ? an.kerja : an.kalender;
            if (hVal > 0) inpLamaHari.value = String(hVal);
        }
        syncPreview();
    }

    if (btnChipSisaSaatIni && inpSisaCuti) {
        btnChipSisaSaatIni.addEventListener('click', function () {
            inpSisaCuti.value = String(CUTI_META.sisaEfektif);
            syncPreview();
        });
    }
    if (btnChipSisaSetelah && inpSisaCuti) {
        btnChipSisaSetelah.addEventListener('click', function () {
            var meta = getActiveJenisMeta();
            if (meta.slug === 'cuti_tahunan') {
                var lamaCur = Math.max(0, parseInt(inpLamaHari ? inpLamaHari.value : '0', 10) || 0);
                inpSisaCuti.value = String(Math.max(0, CUTI_META.sisaEfektif - lamaCur));
            } else if (meta.slug === 'cuti_besar') {
                inpSisaCuti.value = '0';
            } else {
                inpSisaCuti.value = String(CUTI_META.sisaEfektif);
            }
            syncPreview();
        });
    }
    if (btnChipSisaKosong && inpSisaCuti) {
        btnChipSisaKosong.addEventListener('click', function () {
            inpSisaCuti.value = '';
            syncPreview();
        });
    }

    if (inpJenisCuti) {
        inpJenisCuti.addEventListener('change', onDateOrJenisChange);
    }
    if (inpTglMulai) {
        inpTglMulai.addEventListener('change', onDateOrJenisChange);
        inpTglMulai.addEventListener('input', onDateOrJenisChange);
    }
    if (inpTglSelesai) {
        inpTglSelesai.addEventListener('change', onDateOrJenisChange);
        inpTglSelesai.addEventListener('input', onDateOrJenisChange);
    }

    [inpLamaHari, inpAlasanCuti, inpAlamatCuti, inpNoTelp, inpMasaKerja, inpSisaCuti, inpNomorSurat, inpLampiran, inpTglSurat].forEach(function (el) {
        if (el) el.addEventListener('input', syncPreview);
        if (el) el.addEventListener('change', syncPreview);
    });

    if (btnZoomIn)  btnZoomIn.addEventListener('click', function () { autoFitMode = false; applyZoom(currentZoom + 0.1); });
    if (btnZoomOut) btnZoomOut.addEventListener('click', function () { autoFitMode = false; applyZoom(currentZoom - 0.1); });
    if (btnZoomFit) btnZoomFit.addEventListener('click', function () { autoFitMode = true; fitToCanvas(); });

    pages.forEach(function (pg, idx) {
        if (!pg.btn) return;
        pg.btn.addEventListener('click', function () {
            pages.forEach(function (other, oi) {
                if (other.btn) other.btn.classList.toggle('active', oi === idx);
            });
            if (pg.vp && canvasEl) {
                canvasEl.scrollTo({ top: Math.max(0, pg.vp.offsetTop - 16), behavior: 'smooth' });
            }
        });
    });

    window.addEventListener('resize', function () {
        if (autoFitMode) fitToCanvas();
    });

    if (pages[0].sh) {
        var kopImg = pages[0].sh.querySelector('img');
        if (kopImg && !kopImg.complete) {
            kopImg.addEventListener('load', function () {
                if (autoFitMode) fitToCanvas();
                else applyZoom(currentZoom);
            });
        }
    }

    // Hitung awal lama hari sesuai jenis cuti aktif bila tanggal sudah terisi
    if (inpTglMulai && inpTglSelesai && inpTglMulai.value && inpTglSelesai.value && inpLamaHari) {
        var initMeta = getActiveJenisMeta();
        var initAn   = analisisRentangHari(inpTglMulai.value, inpTglSelesai.value);
        var initVal  = initMeta.is_hari_kerja ? initAn.kerja : initAn.kalender;
        if (initVal > 0) inpLamaHari.value = String(initVal);
    }
    syncPreview();
})();
</script>
<?php $this->endSection() ?>
