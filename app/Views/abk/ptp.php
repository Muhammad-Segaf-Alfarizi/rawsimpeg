<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$mode                  = $mode ?? 'ptp';
$isPtpMode             = ($mode === 'ptp');
$profile               = $profile ?? ($ptpProfile ?? []);
$navList               = $navList ?? ($ptpNavList ?? []);
$navLabel              = $navLabel ?? ($isPtpMode ? 'Pindah Cepat Pegawai JF PTP (18 Orang)' : 'Pindah Cepat Pegawai Non-PTP');
$saveUrl               = $saveUrl ?? base_url('abk/simpan-ptp/' . urlencode($nip));
$allowEditTemplateText = (bool) ($allowEditTemplateText ?? ! $isPtpMode);
$defaultTambahanKat    = $defaultTambahanKat ?? ($isPtpMode ? 'D. Keterlibatan di Tim Pendukung Internal — Tugas Tambahan' : 'Tugas Tambahan');
$canEdit               = (bool) ($can_edit ?? false);
$standarMenitThn       = 75000.0; // Standar Waktu Kerja Efektif Tahunan ASN (BKN: 75.000 Menit = 1.250 Jam / Tahun)

$totalMenit = 0.0;
$jmlAktif   = 0;
$jmlSeluruh = count($rows);

foreach ($rows as $r) {
    $v = (float) ($r['volume'] ?? 0);
    $n = (float) ($r['norma_menit'] ?? round(((float) ($r['norma_jam'] ?? 0)) * 60, 2));
    $t = $v * $n;
    $totalMenit += $t;
    if ($v > 0 && $n > 0) {
        $jmlAktif++;
    }
}

$totalJamSetara = $totalMenit / 60.0;
$indeksBeban    = $totalMenit / $standarMenitThn;
$persenEfek     = round(($totalMenit / $standarMenitThn) * 100, 1);

if ($indeksBeban <= 0) {
    $kategoriBeban = 'Belum Diisi';
    $warnaBeban    = 'warning';
} elseif ($indeksBeban < 1.0) {
    $kategoriBeban = 'Kurang (< 1,00)';
    $warnaBeban    = 'warning';
} elseif ($indeksBeban <= 1.25) {
    $kategoriBeban = 'Ideal / Sesuai Standar (1,00 – 1,25)';
    $warnaBeban    = 'success';
} else {
    $kategoriBeban = 'Berlebih (> 1,25)';
    $warnaBeban    = 'danger';
}

// Otomatis buka mode pengisian jika belum ada butir tugas yang terisi (volume & norma > 0) dan user punya akses edit
$defaultEditMode = $canEdit && ($jmlAktif === 0);

$fmtAngka = static function (float $val, int $maxDec = 2): string {
    if ($val <= 0) {
        return '0';
    }
    $formatted = number_format($val, max(0, $maxDec), ',', '.');
    if ($maxDec > 0 && str_contains($formatted, ',')) {
        $formatted = rtrim(rtrim($formatted, '0'), ',');
    }
    return $formatted;
};
?>

<style>
    .abk-badges { display:flex; flex-wrap:wrap; gap:7px; margin-top:8px; }
    .abk-table th, .abk-table td { vertical-align:top !important; }
    .abk-cat-row td {
        background: rgba(99,102,241,0.10) !important;
        color: var(--accent-light) !important;
        font-weight: 700;
        font-size: 12.5px;
        letter-spacing: 0.4px;
        padding: 10px 16px !important;
        border-top: 1px solid var(--border-accent);
        border-bottom: 1px solid var(--border-accent);
    }
    [data-theme="light"] .abk-cat-row td {
        background: rgba(79,70,229,0.08) !important;
        color: var(--accent-dark) !important;
    }
    .abk-uraian-title { font-weight:600; color:var(--text-primary); line-height:1.45; font-size:13.5px; }
    .abk-hint { font-size:11.5px; color:var(--text-muted); margin-top:4px; line-height:1.4; }
    .abk-ket-view { font-size:12px; color:var(--accent-light); margin-top:5px; padding:4px 8px; background:rgba(99,102,241,0.08); border-left:2px solid var(--accent); border-radius:4px; display:inline-block; }
    .abk-btn-inline-edit {
        margin-top: 5px;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 4px;
        border: 1px dashed var(--border-accent);
        background: transparent;
        color: var(--accent-light);
        cursor: pointer;
    }
    .abk-btn-inline-edit:hover { background: rgba(99,102,241,0.12); }
    .abk-inline-editor {
        margin-top: 8px;
        padding: 9px 10px;
        border-radius: var(--radius-sm);
        background: rgba(99,102,241,0.06);
        border: 1px solid var(--border-accent);
    }
    .abk-input-num {
        width: 100%;
        text-align: center;
        font-weight: 600;
        padding: 7px 8px !important;
        font-size: 13px !important;
    }
    .abk-preset-sel {
        width: 100%;
        margin-top: 5px;
        font-size: 11px !important;
        padding: 4px 6px !important;
        color: var(--text-secondary) !important;
    }
    .abk-total-cell {
        font-weight: 700;
        font-size: 13.5px;
        color: var(--accent-light);
        text-align: center;
        white-space: nowrap;
    }
    .abk-zero-row .abk-total-cell { color: var(--text-muted); font-weight: 500; }
    .abk-mode-view .only-edit { display: none !important; }
    .abk-mode-edit .only-view { display: none !important; }
    .abk-filter-btn {
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--bg-secondary);
        color: var(--text-secondary);
        cursor: pointer;
        transition: var(--transition);
    }
    .abk-filter-btn.active {
        background: var(--accent);
        color: #fff;
        border-color: var(--accent);
    }
    .abk-sticky-save {
        position: sticky;
        bottom: 0;
        z-index: 20;
        background: var(--bg-secondary);
        border-top: 2px solid var(--accent);
        padding: 14px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    @media print {
        #sidebar, #topbar, .no-print, .only-edit { display: none !important; }
        #content-wrapper { margin-left: 0 !important; }
        body, .card-dark, .table-dark-custom th, .table-dark-custom td {
            background: #fff !important;
            color: #000 !important;
            box-shadow: none !important;
            border-color: #cbd5e1 !important;
        }
    }
</style>

<!-- HEADER IDENTITAS & PEMETAAN TIM SK -->
<div class="card-dark" style="margin-bottom:20px;">
    <div class="card-body-dark">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
            <div style="flex:1;min-width:260px;">
                <h4 style="margin:0 0 4px;font-weight:700;color:var(--text-primary);">
                    <?= esc($pegawai['nama'] ?? $profile['nama'] ?? $nip) ?>
                </h4>
                <div style="font-size:12.5px;color:var(--text-muted);font-family:monospace;">
                    NIP: <?= esc($nip) ?> &bull; <?= esc($pegawai['golongan'] ?? $profile['golongan'] ?? '-') ?>
                </div>

                <div class="abk-badges">
                    <?php if ($isPtpMode): ?>
                        <span class="badge-custom badge-primary">
                            <i class="fas fa-user-graduate"></i> <?= esc($profile['jenjang'] ?? 'PTP') ?> (Grade <?= (int) ($profile['grade'] ?? 0) ?>)
                        </span>
                        <?php if (($profile['peran_fungsional'] ?? '') === 'Koordinator'): ?>
                            <span class="badge-custom badge-warning">
                                <i class="fas fa-star"></i> Koordinator Fungsional Pendidikan
                            </span>
                        <?php endif; ?>
                        <span class="badge-custom badge-info">
                            <i class="fas fa-users"></i> <?= esc($profile['tim_kerja'] ?? '-') ?> (<?= esc($profile['peran_tim_kerja'] ?? '-') ?>)
                        </span>
                        <?php if (! empty($profile['pipk'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-check-double"></i> PIPK: <?= esc($profile['pipk']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['sakip'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-chart-pie"></i> SAKIP: <?= esc($profile['sakip']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['zi_wbk'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-shield-alt"></i> ZI WBK: <?= esc($profile['zi_wbk']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['spi'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-search-dollar"></i> SPI: <?= esc($profile['spi']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['ult'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-headset"></i> ULT: <?= esc($profile['ult']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['mentor_magang'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-user-check"></i> <?= esc($profile['mentor_magang']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['agen_perubahan'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-bolt"></i> <?= esc($profile['agen_perubahan']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['anti_gratifikasi'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-balance-scale"></i> <?= esc($profile['anti_gratifikasi']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['korpri'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-ribbon"></i> <?= esc($profile['korpri']) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($profile['dwp'])): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-female"></i> <?= esc($profile['dwp']) ?></span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="badge-custom badge-primary">
                            <i class="fas fa-briefcase"></i> <?= esc($profile['jabatan'] ?? $pegawai['jabatan'] ?? 'Pegawai') ?>
                        </span>
                        <?php if (! empty($profile['status_pegawai'])): ?>
                            <span class="badge-custom badge-info">
                                <i class="fas fa-id-badge"></i> <?= esc($profile['status_pegawai']) ?>
                            </span>
                        <?php endif; ?>
                        <?php foreach (($profile['tim_kerjas'] ?? []) as $tk): ?>
                            <span class="badge-custom badge-secondary"><i class="fas fa-users"></i> <?= esc($tk) ?></span>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="no-print" style="display:flex;flex-direction:column;align-items:flex-end;gap:10px;">
                <?php if (! empty($navList)): ?>
                <div style="min-width:260px;">
                    <label class="form-label-dark" style="margin-bottom:4px;font-size:11px;"><?= esc($navLabel) ?></label>
                    <select class="form-control-dark" style="padding:7px 10px;font-size:12.5px;" onchange="if (this.value) window.location.href = '<?= base_url('abk') ?>/' + encodeURIComponent(this.value);">
                        <?php foreach ($navList as $pNip => $pInfo): ?>
                            <option value="<?= esc($pNip) ?>" <?= (string) $pNip === (string) $nip ? 'selected' : '' ?>>
                                <?= esc($pInfo['nama']) ?> — <?= esc($pInfo['jenjang'] ?? $pInfo['jabatan'] ?? '-') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <button type="button" class="btn-info-dark" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak Tabel
                    </button>
                    <?php if ($canEdit): ?>
                    <button type="button" id="btnToggleModeAbk" class="btn-primary-dark" onclick="toggleAbkEditMode()">
                        <i class="fas fa-<?= $defaultEditMode ? 'eye' : 'edit' ?>"></i>
                        <span id="lblToggleModeAbk"><?= $defaultEditMode ? 'Lihat Mode Hasil' : 'Isi / Edit Tabel ABK' ?></span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $isReviewer = in_array((string) session()->get('role'), ['super_admin', 'admin', 'kepala'], true); ?>
<!-- STAT CARDS RINGKASAN -->
<div class="grid <?= $isReviewer ? 'grid-3' : 'grid-2' ?>" style="margin-bottom:20px;">
    <div class="stat-card">
        <div class="stat-icon accent"><i class="fas fa-tasks"></i></div>
        <div class="stat-text">
            <div class="stat-value"><span id="statJmlAktif"><?= $jmlAktif ?></span> <small style="font-size:14px;color:var(--text-muted);font-weight:500;">/ <span id="statJmlTotal"><?= $jmlSeluruh ?></span></small></div>
            <div class="stat-label">Uraian Tugas Aktif Dikerjakan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon info"><i class="fas fa-business-time"></i></div>
        <div class="stat-text">
            <div class="stat-value"><span id="statTotalMenit"><?= $fmtAngka($totalMenit, 0) ?></span> <small style="font-size:14px;color:var(--text-muted);font-weight:500;">Menit</small></div>
            <div class="stat-label">Total Waktu Kerja (<span id="statSetaraJam">&asymp; <?= $fmtAngka($totalJamSetara, 1) ?> Jam</span>)</div>
        </div>
    </div>
    <?php if ($isReviewer): ?>
    <div class="stat-card">
        <div class="stat-icon <?= $warnaBeban ?>" id="statIconBeban"><i class="fas fa-chart-line"></i></div>
        <div class="stat-text">
            <div class="stat-value"><span id="statIndeks"><?= number_format($indeksBeban, 2, ',', '.') ?></span> <small style="font-size:14px;color:var(--text-muted);font-weight:500;">(<span id="statPersen"><?= $fmtAngka($persenEfek, 1) ?></span>%)</small></div>
            <div class="stat-label" id="statKategoriBeban"><?= esc($kategoriBeban) ?></div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- TABEL UTAMA ABK (PTP & NON-PTP) -->
<div id="abkContainer" class="card-dark <?= $defaultEditMode ? 'abk-mode-edit' : 'abk-mode-view' ?>">
    <div class="card-header-dark">
        <h5><i class="fas fa-table header-icon"></i> <?= $isPtpMode ? 'Tabel Analisis Beban Kerja (ABK) — Jabatan Fungsional PTP' : 'Tabel Analisis Beban Kerja (ABK) — Pegawai Non-PTP' ?></h5>
        <div class="no-print" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <div class="only-view" style="display:flex;gap:6px;">
                <button type="button" class="abk-filter-btn <?= $hasSavedData && $jmlAktif > 0 ? 'active' : '' ?>" id="btnFilterAktif" onclick="setAbkFilter('aktif')">
                    <i class="fas fa-check-circle"></i> Hanya yang Dikerjakan (<span id="lblCountAktif"><?= $jmlAktif ?></span>)
                </button>
                <button type="button" class="abk-filter-btn <?= ! ($hasSavedData && $jmlAktif > 0) ? 'active' : '' ?>" id="btnFilterSemua" onclick="setAbkFilter('semua')">
                    <i class="fas fa-list"></i> <?= $isPtpMode ? 'Semua Template' : 'Semua Uraian Tugas' ?> (<span id="lblCountSemua"><?= $jmlSeluruh ?></span>)
                </button>
            </div>
            <?php if ($canEdit): ?>
            <button type="button" class="btn-success-dark only-edit" data-toggle="modal" data-target="#modalTambahBarisPtp">
                <i class="fas fa-plus"></i> Tambah Uraian Tugas Lainnya
            </button>
            <?php endif; ?>
        </div>
    </div>

    <form method="POST" action="<?= esc($saveUrl) ?>" id="formAbkPtp">
        <?= csrf_field() ?>
        <div class="card-body-dark" style="padding:0;">
            <div style="overflow-x:auto;">
                <table class="table-dark-custom abk-table" id="tblAbkPtp">
                    <thead>
                        <tr>
                            <th style="width:56px;text-align:center;">No</th>
                            <th style="min-width:340px;">Uraian Tugas</th>
                            <th style="width:170px;text-align:center;">
                                Volume
                                <div style="font-size:10px;font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);margin-top:2px;">(Berapa kali / berkas dlm 1 thn)</div>
                            </th>
                            <th style="width:205px;text-align:center;">
                                Norma Waktu
                                <div style="font-size:10px;font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);margin-top:2px;">(Menit efektif per 1x pengerjaan)</div>
                            </th>
                            <th style="width:145px;text-align:center;">
                                Total
                                <div style="font-size:10px;font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-muted);margin-top:2px;">(Menit Efektif)</div>
                            </th>
                            <th class="only-edit no-print" style="width:54px;text-align:center;"></th>
                        </tr>
                    </thead>
                    <tbody id="tbodyAbkPtp">
                    <?php
                    $currentCat = null;
                    $noUrut     = 0;
                    foreach ($rows as $idx => $r):
                        $noUrut++;
                        $vol      = (float) ($r['volume'] ?? 0);
                        $norma    = (float) ($r['norma_menit'] ?? round(((float) ($r['norma_jam'] ?? 0)) * 60, 2));
                        $totRow   = $vol * $norma;
                        $isZero   = ($vol <= 0 || $norma <= 0);
                        $kat      = (string) ($r['kategori_tugas'] ?? 'Lainnya');
                        $isBerkas = ! empty($r['is_berkas']);
                        $isCustom = ! empty($r['is_custom']);

                        if ($kat !== $currentCat):
                            $currentCat = $kat;
                    ?>
                        <tr class="abk-cat-row" data-cat="<?= esc($kat) ?>">
                            <td colspan="6"><i class="fas fa-folder-open" style="margin-right:6px;"></i><?= esc($kat) ?></td>
                        </tr>
                    <?php endif; ?>
                        <tr class="abk-item-row <?= $isZero ? 'abk-zero-row' : '' ?>" data-cat="<?= esc($kat) ?>" data-active="<?= $isZero ? '0' : '1' ?>">
                            <td style="text-align:center;font-weight:600;color:var(--text-muted);" class="js-col-no"><?= $noUrut ?></td>
                            <td>
                                <input type="hidden" name="items[<?= $idx ?>][id_abk]" value="<?= (int) ($r['id_abk'] ?? 0) ?>">
                                <input type="hidden" name="items[<?= $idx ?>][kode_butir]" value="<?= esc($r['kode_butir'] ?? 'CUSTOM') ?>">
                                <input type="hidden" name="items[<?= $idx ?>][kategori_tugas]" value="<?= esc($kat) ?>">

                                <?php
                                $satuanVal      = (string) ($r['satuan_hasil'] ?? '');
                                $needsTextFill  = $allowEditTemplateText && (
                                    trim((string) $r['uraian_tugas']) === ''
                                    || strpos((string) $r['uraian_tugas'], 'belum diisi di file Excel') !== false
                                );
                                ?>

                                <?php if ($isCustom): ?>
                                    <div class="only-view abk-uraian-title js-view-uraian"><?= esc($r['uraian_tugas']) ?></div>
                                    <div class="only-edit">
                                        <textarea name="items[<?= $idx ?>][uraian_tugas]" rows="2" class="form-control-dark js-input-uraian" style="font-size:13px;padding:7px 10px;font-weight:600;" oninput="syncRowViewText(this.closest('tr'))" required placeholder="Tulis uraian tugas..."><?= esc($r['uraian_tugas']) ?></textarea>
                                        <div style="margin-top:6px;">
                                            <input type="text" name="items[<?= $idx ?>][satuan_hasil]" value="<?= esc($satuanVal ?: 'Kegiatan') ?>" class="form-control-dark js-input-satuan" style="font-size:12px;padding:5px 9px;" oninput="syncRowViewText(this.closest('tr'))" placeholder="Satuan hasil (Dokumen / Kegiatan / Berkas)...">
                                        </div>
                                    </div>
                                <?php elseif ($allowEditTemplateText): ?>
                                    <div class="abk-uraian-title js-view-uraian"><?= esc($r['uraian_tugas']) ?></div>
                                    <div class="only-edit">
                                        <button type="button" class="abk-btn-inline-edit" onclick="toggleInlineEditor(this)">
                                            <i class="fas fa-pen"></i> <span><?= $needsTextFill ? 'Sembunyikan Editor Teks &amp; Satuan' : 'Edit Uraian &amp; Satuan' ?></span>
                                        </button>
                                        <div class="js-inline-editor abk-inline-editor" style="<?= $needsTextFill ? '' : 'display:none;' ?>">
                                            <label class="form-label-dark" style="font-size:11px;margin-bottom:3px;">Uraian Tugas</label>
                                            <textarea name="items[<?= $idx ?>][uraian_tugas]" rows="2" class="form-control-dark js-input-uraian" style="font-size:12.5px;padding:6px 9px;font-weight:500;" oninput="syncRowViewText(this.closest('tr'))" required><?= esc($r['uraian_tugas']) ?></textarea>
                                            <label class="form-label-dark" style="font-size:11px;margin:6px 0 3px;">Satuan Hasil</label>
                                            <input type="text" name="items[<?= $idx ?>][satuan_hasil]" value="<?= esc($satuanVal) ?>" class="form-control-dark js-input-satuan" style="font-size:12px;padding:5px 9px;" oninput="syncRowViewText(this.closest('tr'))" placeholder="Misal: Dokumen / Kegiatan / Berkas">
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <input type="hidden" name="items[<?= $idx ?>][satuan_hasil]" value="<?= esc($satuanVal ?: 'Kegiatan') ?>">
                                    <input type="hidden" name="items[<?= $idx ?>][uraian_tugas]" value="<?= esc($r['uraian_tugas']) ?>">
                                    <div class="abk-uraian-title js-view-uraian"><?= esc($r['uraian_tugas']) ?></div>
                                <?php endif; ?>

                                <?php if (! empty($r['hint'])): ?>
                                    <div class="abk-hint only-edit"><i class="fas fa-lightbulb" style="color:var(--warning);margin-right:4px;"></i><?= esc($r['hint']) ?></div>
                                <?php endif; ?>

                                <?php $ketText = trim((string) ($r['keterangan'] ?? '')); ?>
                                <div class="abk-ket-view only-view js-view-ket" style="<?= $ketText === '' ? 'display:none;' : '' ?>"><i class="fas fa-sticky-note"></i> <span class="js-view-ket-text"><?= esc($ketText) ?></span></div>

                                <div class="only-edit" style="margin-top:6px;">
                                    <input type="text" name="items[<?= $idx ?>][keterangan]" value="<?= esc($r['keterangan'] ?? '') ?>"
                                           class="form-control-dark js-input-ket" style="font-size:12px;padding:5px 9px;"
                                           oninput="syncRowViewText(this.closest('tr'))"
                                           placeholder="Catatan rincian kegiatan / perhitungan (misal: 5 hari × 60 menit/hari)...">
                                </div>
                            </td>

                            <!-- KOLOM VOLUME -->
                            <td style="text-align:center;">
                                <div class="only-view" style="font-weight:600;color:var(--text-primary);font-size:13.5px;">
                                    <span class="js-view-vol"><?= $fmtAngka($vol, 2) ?></span>
                                    <div class="js-view-satuan" style="font-size:11px;font-weight:400;color:var(--text-muted);"><?= esc($satuanVal !== '' ? $satuanVal : ($isPtpMode ? 'Kali' : '-')) ?></div>
                                </div>
                                <div class="only-edit">
                                    <input type="number" name="items[<?= $idx ?>][volume]" value="<?= $vol > 0 ? esc((string) $vol) : '0' ?>"
                                           min="0" step="any" class="form-control-dark abk-input-num js-input-vol" oninput="recalcAbkTable()">
                                    <select class="form-control-dark abk-preset-sel" onchange="applyPreset(this, '.js-input-vol')">
                                        <option value="">Bantu isi volume...</option>
                                        <option value="0">0 — Tidak mengerjakan</option>
                                        <?php if ($isBerkas): ?>
                                            <option value="25">±25 berkas</option>
                                            <option value="100">±100 berkas</option>
                                            <option value="200">±200 berkas</option>
                                            <option value="350">±350 berkas</option>
                                        <?php else: ?>
                                            <option value="1">1x setahun</option>
                                            <option value="2">2x setahun (Semesteran)</option>
                                            <option value="4">4x setahun (Triwulan)</option>
                                            <option value="12">12x setahun (Bulanan)</option>
                                            <option value="48">48x setahun (Mingguan)</option>
                                            <option value="235">235x setahun (Setiap hari kerja)</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </td>

                            <!-- KOLOM NORMA WAKTU (MENIT EFEKTIF) -->
                            <td style="text-align:center;">
                                <div class="only-view" style="font-weight:600;color:var(--text-primary);font-size:13.5px;">
                                    <span class="js-view-norma"><?= $fmtAngka($norma, 0) ?></span> <span style="font-size:11.5px;font-weight:400;color:var(--text-muted);">Menit</span>
                                    <div class="js-view-norma-jam" style="font-size:11px;font-weight:400;color:var(--text-muted);<?= $norma >= 60 ? '' : 'display:none;' ?>">(&asymp; <?= $fmtAngka($norma / 60, 1) ?> jam)</div>
                                </div>
                                <div class="only-edit">
                                    <input type="number" name="items[<?= $idx ?>][norma_menit]" value="<?= $norma > 0 ? esc((string) round($norma, 2)) : '0' ?>"
                                           min="0" step="any" class="form-control-dark abk-input-num js-input-norma" oninput="recalcAbkTable()">
                                    <select class="form-control-dark abk-preset-sel" onchange="applyPreset(this, '.js-input-norma')">
                                        <option value="">Bantu isi menit...</option>
                                        <option value="__CALC__">&#129518; Hitung bertahap (Hari &times; Menit/Hari)...</option>
                                        <option value="0">0 — Tidak ada</option>
                                        <?php if ($isBerkas): ?>
                                            <option value="2">2 menit / berkas</option>
                                            <option value="5">5 menit / berkas</option>
                                            <option value="10">10 menit / berkas</option>
                                            <option value="15">15 menit / berkas</option>
                                            <option value="30">30 menit / berkas</option>
                                        <?php else: ?>
                                            <option value="5">5 menit</option>
                                            <option value="10">10 menit</option>
                                            <option value="15">15 menit</option>
                                            <option value="30">30 menit</option>
                                            <option value="60">60 menit (1 jam)</option>
                                            <option value="120">120 menit (2 jam)</option>
                                            <option value="180">180 menit (3 jam)</option>
                                            <option value="330">330 menit (1 hari penuh @5,5j)</option>
                                            <option value="660">660 menit (2 hari penuh)</option>
                                            <option value="990">990 menit (3 hari penuh)</option>
                                            <option value="1650">1.650 menit (1 minggu penuh)</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </td>

                            <!-- KOLOM TOTAL (MENIT EFEKTIF) -->
                            <td class="abk-total-cell js-col-total">
                                <?= $fmtAngka($totRow, 0) ?>
                            </td>

                            <!-- KOLOM HAPUS (KHUSUS BARIS TAMBAHAN DI MODE EDIT) -->
                            <td class="only-edit no-print" style="text-align:center;">
                                <?php if ($isCustom): ?>
                                    <button type="button" class="btn-danger-dark btn-sm-custom" onclick="hapusBarisAbk(this)" title="Hapus baris tambahan ini">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--bg-secondary);border-top:2px solid var(--accent);">
                            <td colspan="4" style="padding:14px 16px;text-align:right;font-weight:700;color:var(--text-primary);font-size:13.5px;">
                                TOTAL BEBAN KERJA (MENIT EFEKTIF / TAHUN)
                            </td>
                            <td style="padding:14px 16px;text-align:center;font-weight:800;color:var(--accent-light);font-size:16px;white-space:nowrap;">
                                <span id="tfootTotalMenit"><?= $fmtAngka($totalMenit, 0) ?></span> Menit
                                <div style="font-size:11px;font-weight:500;color:var(--text-muted);margin-top:2px;" id="tfootSetaraJam">(&asymp; <?= $fmtAngka($totalJamSetara, 1) ?> Jam)</div>
                            </td>
                            <td class="only-edit no-print"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div id="emptyAktifNotice" class="only-view" style="display:none;padding:28px 20px;text-align:center;color:var(--text-muted);font-size:13.5px;">
                <i class="fas fa-clipboard-list" style="font-size:24px;margin-bottom:8px;display:block;color:var(--accent-light);"></i>
                Belum ada uraian tugas yang diisi volumenya.
                <?php if ($canEdit): ?>
                    Klik tombol <strong>Isi / Edit Tabel ABK</strong> di kanan atas untuk mulai mengisi.
                <?php endif; ?>
            </div>
        </div>

        <?php if ($canEdit): ?>
        <div class="abk-sticky-save only-edit no-print">
            <div style="font-size:13px;color:var(--text-secondary);">
                Total sementara: <strong style="color:var(--accent-light);font-size:15px;" id="stickyTotalMenit"><?= $fmtAngka($totalMenit, 0) ?> Menit Efektif</strong>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="button" class="btn-warning-dark" onclick="toggleAbkEditMode()">
                    <i class="fas fa-times"></i> Selesai Mengedit
                </button>
                <button type="submit" class="btn-primary-dark">
                    <i class="fas fa-save"></i> Simpan Tabel ABK
                </button>
            </div>
        </div>
        <?php endif; ?>
    </form>
</div>

<?php if ($canEdit): ?>
<!-- MODAL TAMBAH BARIS URAIAN TUGAS LAINNYA -->
<div class="modal fade" id="modalTambahBarisPtp" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle" style="color:var(--accent);margin-right:8px;"></i>Tambah Uraian Tugas ABK Lainnya</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label-dark">Pilih Cepat dari Template Tugas Tambahan (Opsional)</label>
                    <select id="selExtraTemplate" class="form-control-dark" onchange="pilihExtraTemplate(this.value)">
                        <option value="">— Ketik Uraian Tugas Baru Sendiri —</option>
                        <?php foreach ($extraTemplates as $i => $et): ?>
                            <option value="<?= $i ?>"><?= esc($et['label']) ?> — <?= esc($et['uraian_tugas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-8 form-group">
                        <label class="form-label-dark">Kelompok Kategori</label>
                        <?php
                        $existingKats = [];
                        foreach ($rows as $rKat) {
                            $kName = (string) ($rKat['kategori_tugas'] ?? '');
                            if ($kName !== '' && ! in_array($kName, $existingKats, true)) {
                                $existingKats[] = $kName;
                            }
                        }
                        if (! in_array($defaultTambahanKat, $existingKats, true)) {
                            $existingKats[] = $defaultTambahanKat;
                        }
                        ?>
                        <select id="newRowKategori" class="form-control-dark">
                            <?php foreach ($existingKats as $ek): ?>
                                <option value="<?= esc($ek) ?>" <?= $ek === $defaultTambahanKat ? 'selected' : '' ?>><?= esc($ek) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label-dark">Satuan Hasil</label>
                        <input type="text" id="newRowSatuan" class="form-control-dark" value="Kegiatan / Laporan">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label-dark">Uraian Tugas *</label>
                    <textarea id="newRowUraian" class="form-control-dark" rows="2" placeholder="Contoh: Mentor Magang Kemnaker (2 orang peserta magang)..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="form-label-dark">Volume (1 Tahun)</label>
                        <input type="number" id="newRowVol" class="form-control-dark" min="0" step="any" value="1">
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label-dark">Norma Waktu (Menit Efektif)</label>
                        <input type="number" id="newRowNorma" class="form-control-dark" min="0" step="any" value="60">
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label-dark">Catatan (Opsional)</label>
                        <input type="text" id="newRowKet" class="form-control-dark" placeholder="Keterangan singkat...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-warning-dark" data-dismiss="modal">Batal</button>
                <button type="button" class="btn-primary-dark" onclick="tambahkanBarisKeTabel()"><i class="fas fa-check"></i> Masukkan ke Tabel</button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KALKULATOR NORMA WAKTU BERTAHAP (HARI × MENIT EFEKTIF/HARI) -->
<div class="modal fade" id="modalKalkulatorNorma" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-calculator" style="color:var(--accent);margin-right:8px;"></i>Hitung Norma Waktu Bertahap (Menit)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:4px;">Uraian Tugas:</div>
                <div id="calcJudulTugas" style="font-weight:700;font-size:13.5px;color:var(--text-primary);margin-bottom:14px;padding:8px 12px;background:var(--bg-secondary);border-radius:var(--radius-sm);border-left:3px solid var(--accent);">-</div>

                <div class="form-group">
                    <label class="form-label-dark">1. Berapa hari kerja tugas ini dikerjakan hingga selesai (per 1x output)?</label>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="number" id="calcJmlHari" class="form-control-dark" min="0.5" step="any" value="5" oninput="updatePreviewKalkulator()" style="max-width:130px;font-weight:700;">
                        <span style="font-size:13px;color:var(--text-secondary);">hari kerja</span>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:7px;">
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcHari(2)">2 hari</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcHari(3)">3 hari</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcHari(5)">5 hari (1 minggu kerja)</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcHari(10)">10 hari (2 minggu)</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcHari(20)">20 hari (1 bulan)</button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label-dark">2. Rata-rata waktu efektif yang disisihkan per hari untuk tugas ini?</label>
                    <div style="display:flex;gap:8px;align-items:center;">
                        <input type="number" id="calcDurasiHarian" class="form-control-dark" min="1" step="any" value="60" oninput="updatePreviewKalkulator()" style="max-width:130px;font-weight:700;">
                        <select id="calcSatuanHarian" class="form-control-dark" onchange="updatePreviewKalkulator()" style="max-width:170px;">
                            <option value="menit" selected>Menit efektif / hari</option>
                            <option value="jam">Jam efektif / hari</option>
                        </select>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:7px;">
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcMenitHarian(15)">15 menit</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcMenitHarian(30)">30 menit</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcMenitHarian(60)">60 menit (1 jam)</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcMenitHarian(120)">120 menit (2 jam)</button>
                        <button type="button" class="abk-filter-btn" style="padding:3px 9px;font-size:11px;" onclick="setCalcMenitHarian(180)">180 menit (3 jam)</button>
                    </div>
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:5px;">
                        Isi sesuai rata-rata waktu murni yang benar-benar disisihkan per hari untuk menyelesaikan tugas ini.
                    </div>
                </div>

                <div style="margin-top:14px;padding:12px 14px;border-radius:var(--radius-sm);background:rgba(99,102,241,0.10);border:1px solid var(--border-accent);">
                    <div style="font-size:11.5px;color:var(--text-muted);">Hasil Norma Waktu (per 1x pengerjaan):</div>
                    <div style="font-size:18px;font-weight:800;color:var(--accent-light);margin-top:2px;" id="calcHasilTeks">300 Menit Efektif</div>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:2px;" id="calcRumusTeks">5 hari kerja &times; 60 menit/hari = 300 menit</div>
                </div>

                <div style="margin-top:12px;">
                    <label style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--text-secondary);cursor:pointer;margin:0;">
                        <input type="checkbox" id="calcIsiCatatan" checked>
                        <span>Catat otomatis rincian perhitungan ke kolom keterangan baris ini</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-warning-dark" data-dismiss="modal">Batal</button>
                <button type="button" class="btn-primary-dark" onclick="terapkanKalkulatorNorma()"><i class="fas fa-check"></i> Terapkan ke Norma Waktu</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const STANDAR_MENIT_TAHUN = 75000;
const IS_PTP_MODE         = <?= $isPtpMode ? 'true' : 'false' ?>;
const EXTRA_TEMPLATES     = <?= json_encode($extraTemplates ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
let nextRowIndex        = <?= count($rows) + 10 ?>;
let currentViewFilter   = '<?= ($hasSavedData && $jmlAktif > 0) ? 'aktif' : 'semua' ?>';

function fmtIdNumber(num, maxDec = 2) {
    if (!isFinite(num) || num <= 0) return '0';
    return num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: maxDec });
}

function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

let activeCalcRow = null;

function toggleInlineEditor(btn) {
    const tr = btn ? btn.closest('tr') : null;
    if (!tr) return;
    const editor = tr.querySelector('.js-inline-editor');
    const lbl    = btn.querySelector('span');
    if (!editor) return;
    const willShow = editor.style.display === 'none';
    editor.style.display = willShow ? '' : 'none';
    if (lbl) lbl.textContent = willShow ? 'Sembunyikan Editor Teks & Satuan' : 'Edit Uraian & Satuan';
}

function syncRowViewText(tr) {
    if (!tr) return;
    const ketInp  = tr.querySelector('.js-input-ket');
    const ketWrap = tr.querySelector('.js-view-ket');
    const ketTxt  = tr.querySelector('.js-view-ket-text');
    if (ketInp && ketWrap && ketTxt) {
        const val = ketInp.value.trim();
        ketTxt.textContent = val;
        ketWrap.style.display = val !== '' ? '' : 'none';
    }

    const uraiInp  = tr.querySelector('.js-input-uraian');
    const uraiView = tr.querySelector('.js-view-uraian');
    if (uraiInp && uraiView) {
        uraiView.textContent = uraiInp.value.trim() || '-';
    }

    const satInp  = tr.querySelector('.js-input-satuan');
    const satView = tr.querySelector('.js-view-satuan');
    if (satInp && satView) {
        satView.textContent = satInp.value.trim() || (IS_PTP_MODE ? 'Kali' : '-');
    }
}

function applyPreset(sel, inputSelector) {
    if (sel.value === '') return;
    const val = sel.value;
    sel.value = '';

    const tr = sel.closest('tr');
    if (val === '__CALC__') {
        bukaKalkulatorNorma(tr);
        return;
    }

    const td  = sel.closest('td');
    const inp = td ? td.querySelector(inputSelector) : null;
    if (inp) {
        inp.value = val;
        recalcAbkTable();
    }
}

function bukaKalkulatorNorma(tr) {
    if (!tr) return;
    activeCalcRow = tr;
    const titleEl = tr.querySelector('.abk-uraian-title') || tr.querySelector('input[name$="[uraian_tugas]"]');
    const judul   = titleEl ? (titleEl.value !== undefined && titleEl.tagName === 'INPUT' ? titleEl.value : titleEl.textContent) : '-';
    document.getElementById('calcJudulTugas').textContent = (judul || '-').trim();
    updatePreviewKalkulator();
    $('#modalKalkulatorNorma').modal('show');
}

function setCalcHari(hari) {
    document.getElementById('calcJmlHari').value = hari;
    updatePreviewKalkulator();
}

function setCalcMenitHarian(menit) {
    document.getElementById('calcSatuanHarian').value = 'menit';
    document.getElementById('calcDurasiHarian').value = menit;
    updatePreviewKalkulator();
}

function hitungNilaiKalkulator() {
    const hari   = Math.max(0, parseFloat(document.getElementById('calcJmlHari').value) || 0);
    const durasi = Math.max(0, parseFloat(document.getElementById('calcDurasiHarian').value) || 0);
    const satuan = document.getElementById('calcSatuanHarian').value;
    const menitPerHari = satuan === 'menit' ? durasi : (durasi * 60);
    const totalMenit   = Math.round((hari * menitPerHari) * 100) / 100;
    const labelDur     = satuan === 'menit'
        ? `${fmtIdNumber(durasi, 0)} menit/hari`
        : `${fmtIdNumber(durasi, 2)} jam efektif/hari`;
    const rumus = `${fmtIdNumber(hari, 2)} hari kerja × ${labelDur} = ${fmtIdNumber(totalMenit, 0)} menit`;
    return { totalMenit, rumus };
}

function updatePreviewKalkulator() {
    const { totalMenit, rumus } = hitungNilaiKalkulator();
    const jamSetara = totalMenit / 60;
    document.getElementById('calcHasilTeks').textContent = fmtIdNumber(totalMenit, 0) + ' Menit Efektif (≈ ' + fmtIdNumber(jamSetara, 1) + ' Jam)';
    document.getElementById('calcRumusTeks').textContent = rumus;
}

function terapkanKalkulatorNorma() {
    if (!activeCalcRow) return;
    const { totalMenit, rumus } = hitungNilaiKalkulator();
    const normaInp = activeCalcRow.querySelector('.js-input-norma');
    if (normaInp) {
        normaInp.value = totalMenit;
    }

    const volInp = activeCalcRow.querySelector('.js-input-vol');
    if (volInp && (parseFloat(volInp.value) || 0) <= 0 && totalMenit > 0) {
        volInp.value = 1;
    }

    if (document.getElementById('calcIsiCatatan').checked) {
        const ketInp = activeCalcRow.querySelector('.js-input-ket');
        if (ketInp) {
            const cur = ketInp.value.trim();
            const cleaned = cur
                .replace(/\s*\[Norma:[^\]]*\]/g, '')
                .replace(/^Norma:\s*.*$/i, '')
                .trim();
            ketInp.value = cleaned ? `${cleaned} [Norma: ${rumus}]` : `Norma: ${rumus}`;
            syncRowViewText(activeCalcRow);
        }
    }

    $('#modalKalkulatorNorma').modal('hide');
    recalcAbkTable();
}

function recalcAbkTable() {
    let totalMenit = 0;
    let aktifCnt   = 0;
    const itemRows = document.querySelectorAll('#tbodyAbkPtp tr.abk-item-row');

    itemRows.forEach(tr => {
        const volEl        = tr.querySelector('.js-input-vol');
        const normaEl      = tr.querySelector('.js-input-norma');
        const totEl        = tr.querySelector('.js-col-total');
        const viewVol      = tr.querySelector('.js-view-vol');
        const viewNorma    = tr.querySelector('.js-view-norma');
        const viewNormaJam = tr.querySelector('.js-view-norma-jam');

        const v = volEl ? (parseFloat(volEl.value) || 0) : 0;
        const n = normaEl ? (parseFloat(normaEl.value) || 0) : 0;
        const t = Math.max(0, v * n);

        totalMenit += t;
        const isActive = (v > 0 && n > 0);
        if (isActive) aktifCnt++;

        tr.dataset.active = isActive ? '1' : '0';
        tr.classList.toggle('abk-zero-row', !isActive);
        if (totEl) totEl.textContent = fmtIdNumber(t, 0);
        if (viewVol) viewVol.textContent = fmtIdNumber(v, 2);
        if (viewNorma) viewNorma.textContent = fmtIdNumber(n, 0);
        if (viewNormaJam) {
            if (n >= 60) {
                viewNormaJam.textContent = '(≈ ' + fmtIdNumber(n / 60, 1) + ' jam)';
                viewNormaJam.style.display = '';
            } else {
                viewNormaJam.style.display = 'none';
            }
        }
    });

    const totalJamSetara = totalMenit / 60;
    const indeks = totalMenit / STANDAR_MENIT_TAHUN;
    const persen = (totalMenit / STANDAR_MENIT_TAHUN) * 100;

    document.getElementById('statJmlAktif').textContent   = aktifCnt;
    document.getElementById('statJmlTotal').textContent   = itemRows.length;
    document.getElementById('statTotalMenit').textContent = fmtIdNumber(totalMenit, 0);
    document.getElementById('statSetaraJam').textContent  = '≈ ' + fmtIdNumber(totalJamSetara, 1) + ' Jam';

    const elIndeks = document.getElementById('statIndeks');
    const elPersen = document.getElementById('statPersen');
    if (elIndeks) elIndeks.textContent = indeks.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    if (elPersen) elPersen.textContent = fmtIdNumber(persen, 1);

    const lblCountAktif = document.getElementById('lblCountAktif');
    const lblCountSemua = document.getElementById('lblCountSemua');
    if (lblCountAktif) lblCountAktif.textContent = aktifCnt;
    if (lblCountSemua) lblCountSemua.textContent = itemRows.length;

    const tfootEl      = document.getElementById('tfootTotalMenit');
    const tfootJamEl   = document.getElementById('tfootSetaraJam');
    const stickyEl     = document.getElementById('stickyTotalMenit');
    if (tfootEl) tfootEl.textContent       = fmtIdNumber(totalMenit, 0);
    if (tfootJamEl) tfootJamEl.textContent = '(≈ ' + fmtIdNumber(totalJamSetara, 1) + ' Jam)';
    if (stickyEl) stickyEl.textContent     = fmtIdNumber(totalMenit, 0) + ' Menit Efektif (≈ ' + fmtIdNumber(totalJamSetara, 1) + ' Jam)';

    const katEl  = document.getElementById('statKategoriBeban');
    const iconEl = document.getElementById('statIconBeban');
    if (katEl && iconEl) {
        if (indeks <= 0) {
            katEl.textContent = 'Belum Diisi';
            iconEl.className  = 'stat-icon warning';
        } else if (indeks < 1.0) {
            katEl.textContent = 'Kurang (< 1,00)';
            iconEl.className  = 'stat-icon warning';
        } else if (indeks <= 1.25) {
            katEl.textContent = 'Ideal / Sesuai Standar (1,00 – 1,25)';
            iconEl.className  = 'stat-icon success';
        } else {
            katEl.textContent = 'Berlebih (> 1,25)';
            iconEl.className  = 'stat-icon danger';
        }
    }

    refreshRowVisibilityAndNumbers();
}

function refreshRowVisibilityAndNumbers() {
    const container  = document.getElementById('abkContainer');
    const isEditMode = container.classList.contains('abk-mode-edit');
    const showOnlyActive = !isEditMode && currentViewFilter === 'aktif';

    let visibleNo = 0;
    const activeCats = new Set();

    document.querySelectorAll('#tbodyAbkPtp tr.abk-item-row').forEach(tr => {
        const show = !showOnlyActive || tr.dataset.active === '1';
        tr.style.display = show ? '' : 'none';
        if (show) {
            visibleNo++;
            const noCell = tr.querySelector('.js-col-no');
            if (noCell) noCell.textContent = visibleNo;
            activeCats.add(tr.dataset.cat || '');
        }
    });

    document.querySelectorAll('#tbodyAbkPtp tr.abk-cat-row').forEach(catTr => {
        const cat = catTr.dataset.cat || '';
        catTr.style.display = (!showOnlyActive || activeCats.has(cat)) ? '' : 'none';
    });

    const emptyNotice = document.getElementById('emptyAktifNotice');
    if (emptyNotice) {
        emptyNotice.style.display = (!isEditMode && showOnlyActive && visibleNo === 0) ? 'block' : 'none';
    }
}

function setAbkFilter(mode) {
    currentViewFilter = mode;
    const bAktif = document.getElementById('btnFilterAktif');
    const bSemua = document.getElementById('btnFilterSemua');
    if (bAktif) bAktif.classList.toggle('active', mode === 'aktif');
    if (bSemua) bSemua.classList.toggle('active', mode === 'semua');
    refreshRowVisibilityAndNumbers();
}

function toggleAbkEditMode() {
    const container = document.getElementById('abkContainer');
    const btnLbl    = document.getElementById('lblToggleModeAbk');
    const btnIcon   = document.querySelector('#btnToggleModeAbk i');

    const nowEdit = container.classList.toggle('abk-mode-edit');
    container.classList.toggle('abk-mode-view', !nowEdit);

    if (btnLbl) btnLbl.textContent = nowEdit ? 'Lihat Mode Hasil' : 'Isi / Edit Tabel ABK';
    if (btnIcon) btnIcon.className = nowEdit ? 'fas fa-eye' : 'fas fa-edit';

    refreshRowVisibilityAndNumbers();
}

function pilihExtraTemplate(idx) {
    if (idx === '' || !EXTRA_TEMPLATES[idx]) return;
    const t = EXTRA_TEMPLATES[idx];
    document.getElementById('newRowUraian').value = t.uraian_tugas || '';
    document.getElementById('newRowSatuan').value = t.satuan_hasil || 'Kegiatan';
    const katSel = document.getElementById('newRowKategori');
    if (t.kategori) {
        let found = false;
        Array.from(katSel.options).forEach(opt => {
            if (opt.value === t.kategori) {
                katSel.value = t.kategori;
                found = true;
            }
        });
        if (!found) {
            const newOpt = document.createElement('option');
            newOpt.value = t.kategori;
            newOpt.textContent = t.kategori;
            katSel.appendChild(newOpt);
            katSel.value = t.kategori;
        }
    }
}

function tambahkanBarisKeTabel() {
    const uraian = document.getElementById('newRowUraian').value.trim();
    if (!uraian) {
        alert('Uraian tugas wajib diisi.');
        return;
    }
    const kat    = document.getElementById('newRowKategori').value;
    const satuan = document.getElementById('newRowSatuan').value.trim() || 'Kegiatan';
    const vol    = parseFloat(document.getElementById('newRowVol').value) || 0;
    const norma  = parseFloat(document.getElementById('newRowNorma').value) || 0;
    const ket    = document.getElementById('newRowKet').value.trim();
    const idx    = nextRowIndex++;

    const tbody = document.getElementById('tbodyAbkPtp');

    // Cek apakah header kategori sudah ada; jika belum buat baris kategori
    let lastInCat = null;
    tbody.querySelectorAll('tr').forEach(tr => {
        if (tr.dataset.cat === kat) lastInCat = tr;
    });

    if (!lastInCat) {
        const catTr = document.createElement('tr');
        catTr.className = 'abk-cat-row';
        catTr.dataset.cat = kat;
        catTr.innerHTML = `<td colspan="6"><i class="fas fa-folder-open" style="margin-right:6px;"></i>${escHtml(kat)}</td>`;
        tbody.appendChild(catTr);
        lastInCat = catTr;
    }

    const tr = document.createElement('tr');
    tr.className = 'abk-item-row';
    tr.dataset.cat = kat;
    tr.innerHTML = `
        <td style="text-align:center;font-weight:600;color:var(--text-muted);" class="js-col-no">-</td>
        <td>
            <input type="hidden" name="items[${idx}][id_abk]" value="0">
            <input type="hidden" name="items[${idx}][kode_butir]" value="CUSTOM">
            <input type="hidden" name="items[${idx}][kategori_tugas]" value="${escHtml(kat)}">
            <div class="only-view abk-uraian-title js-view-uraian">${escHtml(uraian)}</div>
            <div class="only-edit">
                <textarea name="items[${idx}][uraian_tugas]" rows="2" class="form-control-dark js-input-uraian" style="font-size:13px;padding:7px 10px;font-weight:600;" oninput="syncRowViewText(this.closest('tr'))" required>${escHtml(uraian)}</textarea>
                <div style="margin-top:6px;">
                    <input type="text" name="items[${idx}][satuan_hasil]" value="${escHtml(satuan)}" class="form-control-dark js-input-satuan" style="font-size:12px;padding:5px 9px;" oninput="syncRowViewText(this.closest('tr'))" placeholder="Satuan hasil...">
                </div>
            </div>
            <div class="abk-ket-view only-view js-view-ket" style="${ket ? '' : 'display:none;'}"><i class="fas fa-sticky-note"></i> <span class="js-view-ket-text">${escHtml(ket)}</span></div>
            <div class="only-edit" style="margin-top:6px;">
                <input type="text" name="items[${idx}][keterangan]" value="${escHtml(ket)}" class="form-control-dark js-input-ket" style="font-size:12px;padding:5px 9px;" oninput="syncRowViewText(this.closest('tr'))" placeholder="Catatan rincian kegiatan / perhitungan (opsional)...">
            </div>
        </td>
        <td style="text-align:center;">
            <div class="only-view" style="font-weight:600;color:var(--text-primary);font-size:13.5px;"><span class="js-view-vol">${fmtIdNumber(vol, 2)}</span><div class="js-view-satuan" style="font-size:11px;font-weight:400;color:var(--text-muted);">${escHtml(satuan)}</div></div>
            <div class="only-edit">
                <input type="number" name="items[${idx}][volume]" value="${vol}" min="0" step="any" class="form-control-dark abk-input-num js-input-vol" oninput="recalcAbkTable()">
                <select class="form-control-dark abk-preset-sel" onchange="applyPreset(this, '.js-input-vol')">
                    <option value="">Bantu isi volume...</option>
                    <option value="1">1x setahun</option>
                    <option value="4">4x setahun (Triwulan)</option>
                    <option value="12">12x setahun (Bulanan)</option>
                    <option value="48">48x setahun (Mingguan)</option>
                    <option value="235">235x setahun (Setiap hari kerja)</option>
                </select>
            </div>
        </td>
        <td style="text-align:center;">
            <div class="only-view" style="font-weight:600;color:var(--text-primary);font-size:13.5px;">
                <span class="js-view-norma">${fmtIdNumber(norma, 0)}</span> <span style="font-size:11.5px;font-weight:400;color:var(--text-muted);">Menit</span>
                <div class="js-view-norma-jam" style="font-size:11px;font-weight:400;color:var(--text-muted);${norma >= 60 ? '' : 'display:none;'}">(≈ ${fmtIdNumber(norma / 60, 1)} jam)</div>
            </div>
            <div class="only-edit">
                <input type="number" name="items[${idx}][norma_menit]" value="${norma}" min="0" step="any" class="form-control-dark abk-input-num js-input-norma" oninput="recalcAbkTable()">
                <select class="form-control-dark abk-preset-sel" onchange="applyPreset(this, '.js-input-norma')">
                    <option value="">Bantu isi menit...</option>
                    <option value="__CALC__">&#129518; Hitung bertahap (Hari &times; Menit/Hari)...</option>
                    <option value="5">5 menit</option>
                    <option value="15">15 menit</option>
                    <option value="30">30 menit</option>
                    <option value="60">60 menit (1 jam)</option>
                    <option value="120">120 menit (2 jam)</option>
                    <option value="330">330 menit (1 hari penuh @5,5j)</option>
                    <option value="1650">1.650 menit (1 minggu penuh)</option>
                </select>
            </div>
        </td>
        <td class="abk-total-cell js-col-total">${fmtIdNumber(vol * norma, 0)}</td>
        <td class="only-edit no-print" style="text-align:center;">
            <button type="button" class="btn-danger-dark btn-sm-custom" onclick="hapusBarisAbk(this)" title="Hapus baris tambahan ini"><i class="fas fa-trash"></i></button>
        </td>
    `;

    lastInCat.insertAdjacentElement('afterend', tr);

    document.getElementById('selExtraTemplate').value = '';
    document.getElementById('newRowUraian').value = '';
    document.getElementById('newRowKet').value = '';
    $('#modalTambahBarisPtp').modal('hide');

    recalcAbkTable();
}

function hapusBarisAbk(btn) {
    const tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        recalcAbkTable();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    refreshRowVisibilityAndNumbers();
});
</script>
<?= $this->endSection() ?>
