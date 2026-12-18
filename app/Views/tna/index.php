<?php $this->extend('layouts/main') ?>
<?php $this->section('content') ?>

<?php
$role    = session()->get('role');
$canEdit = $can_edit ?? ($role !== 'kepala' || ($nip ?? '') === session()->get('nip'));
?>

<?php if ($role === 'pegawai'): ?>
<div class="alert-dark alert-info-dark" style="margin-bottom:20px;">
    <i class="fas fa-info-circle"></i>
    Setiap pengajuan TNA yang Anda tambahkan akan berstatus <strong>Menunggu Persetujuan</strong> dan perlu diverifikasi oleh Tim Kepegawaian.
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
<div class="alert-dark alert-success-dark" style="margin-bottom:16px;">
    <i class="fas fa-check-circle"></i> <?= esc(session()->getFlashdata('success')) ?>
</div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
<div class="alert-dark alert-danger-dark" style="margin-bottom:16px;">
    <i class="fas fa-exclamation-circle"></i> <?= esc(session()->getFlashdata('error')) ?>
</div>
<?php endif; ?>

<?php
$matriksProfile   = $matriksProfile ?? [];
$matriksRow       = $matriksRow ?? null;
$aspekList        = $aspekList ?? [];
$hasilMatriks     = $hasilMatriks ?? ['scores' => [], 'aspek_dinilai' => 0, 'jumlah_nilai' => null, 'status' => 'Belum Dinilai'];
$navList          = $navList ?? [];
$isReviewer       = ! empty($is_reviewer);
$canNilaiMatriks  = $can_nilai_matriks ?? in_array((string) $role, ['super_admin', 'admin'], true);
$golSuggest       = trim((string) ($pegawai['golongan'] ?? ($matriksProfile['gol_excel'] ?? '')));
?>

<style>
.tna-matriks-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}
@media (max-width: 768px) {
    .tna-matriks-grid { grid-template-columns: 1fr; }
}
.tna-stat-box {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.09);
    border-radius: 10px;
    padding: 14px 16px;
}
.tna-stat-label {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--text-muted, #94a3b8);
    margin-bottom: 6px;
}
.tna-stat-val {
    font-size: 22px;
    font-weight: 700;
    line-height: 1.2;
}
.tna-legend-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 14px;
    font-size: 12px;
}
.tna-legend-pill {
    padding: 5px 10px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.04);
}
.tna-score-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
}
.tna-score-btns {
    display: flex;
    gap: 4px;
}
.tna-score-btn {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.18);
    background: rgba(255,255,255,0.04);
    color: inherit;
    font-weight: 600;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.tna-score-btn:hover:not(:disabled) {
    border-color: var(--accent, #3b82f6);
    background: rgba(59,130,246,0.16);
}
.tna-score-btn.active-1 { background: rgba(239,68,68,0.25); border-color: #ef4444; color: #fca5a5; }
.tna-score-btn.active-2 { background: rgba(59,130,246,0.25); border-color: #3b82f6; color: #93c5fd; }
.tna-score-btn.active-3 { background: rgba(16,185,129,0.25); border-color: #10b981; color: #6ee7b7; }
.tna-score-input {
    width: 74px !important;
    text-align: center;
    font-weight: 700;
    font-size: 14px;
}
.tna-badge-status {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.4px;
}
.tna-badge-kompeten { background: rgba(16,185,129,0.2); color: #34d399; border: 1px solid rgba(16,185,129,0.45); }
.tna-badge-tidak { background: rgba(239,68,68,0.2); color: #f87171; border: 1px solid rgba(239,68,68,0.45); }
.tna-badge-belum { background: rgba(148,163,184,0.18); color: #cbd5e1; border: 1px solid rgba(148,163,184,0.35); }
.tna-note-box {
    margin-top: 16px;
    padding: 12px 16px;
    border-radius: 8px;
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.25);
    font-size: 12.5px;
}
.tna-note-box ol {
    margin: 6px 0 0 18px;
    padding: 0;
}
.tna-note-box li { margin-bottom: 3px; }
@media print {
    .sidebar, .topbar, .no-print, button, select, .btn-primary-dark, .btn-outline-dark, .tna-score-btns {
        display: none !important;
    }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .card-dark { border: 1px solid #ccc !important; background: #fff !important; color: #000 !important; }
}
</style>

<div class="card-dark" style="margin-bottom:20px;">
    <div class="card-body-dark" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:14px;">
        <div>
            <h4 style="margin-bottom:6px;">
                <i class="fas fa-brain" style="color:var(--accent);margin-right:8px;"></i><?= esc($pegawai['nama'] ?? ($matriksProfile['nama'] ?? '-')) ?>
            </h4>
            <p style="color:var(--text-muted);font-size:13px;margin:0 0 8px 0;">
                NIP: <strong><?= esc($nip) ?></strong> &mdash; Training Needs Analysis (TNA)
            </p>
            <div style="display:flex;flex-wrap:wrap;gap:6px;font-size:12px;">
                <?php if (! empty($matriksProfile['jabatan_nama'])): ?>
                <span style="padding:3px 10px;border-radius:6px;background:rgba(59,130,246,0.16);color:#93c5fd;border:1px solid rgba(59,130,246,0.3);">
                    <i class="fas fa-briefcase" style="margin-right:4px;"></i><?= esc($matriksProfile['jabatan_nama']) ?>
                </span>
                <?php endif; ?>
                <?php if (! empty($matriksProfile['kelas_jabatan']) && $matriksProfile['kelas_jabatan'] !== '-'): ?>
                <span style="padding:3px 10px;border-radius:6px;background:rgba(16,185,129,0.14);color:#6ee7b7;border:1px solid rgba(16,185,129,0.3);">
                    <?= esc($matriksProfile['kelas_jabatan']) ?>
                </span>
                <?php endif; ?>
                <?php if ($golSuggest !== '' && $golSuggest !== '-'): ?>
                <span style="padding:3px 10px;border-radius:6px;background:rgba(245,158,11,0.14);color:#fcd34d;border:1px solid rgba(245,158,11,0.3);">
                    Gol: <?= esc($golSuggest) ?>
                </span>
                <?php endif; ?>
                <?php if (! empty($matriksProfile['bagian'])): ?>
                <span style="padding:3px 10px;border-radius:6px;background:rgba(255,255,255,0.06);color:var(--text-muted);">
                    <?= esc($matriksProfile['bagian']) ?>
                </span>
                <?php endif; ?>
            </div>
        </div>
        <div class="no-print" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
            <?php if ($isReviewer && ! empty($navList)): ?>
            <select class="form-control form-control-sm" style="width:240px;max-width:100%;" onchange="if(this.value) window.location.href=this.value;" title="Pindah cepat antar pegawai">
                <option value="">-- Pindah Cepat Pegawai --</option>
                <?php
                $groupedNav = [];
                foreach ($navList as $nv) {
                    $groupedNav[$nv['bagian']][] = $nv;
                }
                foreach ($groupedNav as $bagLabel => $items): ?>
                    <optgroup label="<?= esc($bagLabel) ?>">
                    <?php foreach ($items as $it): ?>
                        <option value="<?= base_url('tna/' . urlencode($it['nip'])) ?>" <?= ($it['nip'] === $nip) ? 'selected' : '' ?>>
                            <?= esc($it['nama']) ?> (<?= esc($it['jabatan_nama']) ?>)
                        </option>
                    <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
            <a href="<?= base_url('tna/rekap') ?>" class="btn-outline-dark" style="padding:7px 12px;font-size:13px;text-decoration:none;border-radius:8px;border:1px solid rgba(255,255,255,0.2);">
                <i class="fas fa-th-list"></i> Rekap 54 Pegawai
            </a>
            <?php endif; ?>
            <button type="button" class="btn-outline-dark" onclick="window.print()" style="padding:7px 12px;font-size:13px;border-radius:8px;border:1px solid rgba(255,255,255,0.2);background:transparent;color:inherit;cursor:pointer;">
                <i class="fas fa-print"></i> Cetak
            </button>
            <?php if ($canEdit): ?>
            <button type="button" class="btn-primary-dark" data-toggle="modal" data-target="#modalTambahTna">
                <i class="fas fa-plus"></i> Tambah Usulan Pelatihan
            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ═══ CARD MATRIKS KOMPETENSI TNA (SU - MATRIK KOMPETENSI) ═══════════════════ -->
<div class="card-dark" style="margin-bottom:22px;">
    <div class="card-header-dark" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
        <div>
            <h5 style="margin:0;"><i class="fas fa-clipboard-check" style="color:var(--accent);margin-right:8px;"></i>Matriks Kompetensi Jabatan (Acuan SU - Matrik Kompetensi)</h5>
            <?php if (! empty($matriksProfile['regulasi'])): ?>
            <small style="color:var(--text-muted);display:block;margin-top:3px;"><?= esc($matriksProfile['regulasi']) ?></small>
            <?php endif; ?>
        </div>
        <span style="font-size:12px;color:var(--text-muted);">
            <?php if ($canNilaiMatriks): ?>
                Isi <strong>Kondisi Aktual</strong>, <strong>Nilai (1&ndash;3)</strong>, &amp; <strong>Rekomendasi TNA</strong> &mdash; nilai total &amp; status terhitung otomatis.
            <?php else: ?>
                Anda mengisi <strong>Kondisi Kompetensi Aktual</strong>; kolom <strong>Nilai (1&ndash;3)</strong> &amp; <strong>Rekomendasi TNA</strong> diisi oleh Admin / Subbag Umum.
            <?php endif; ?>
        </span>
    </div>
    <div class="card-body-dark">
        <?php
        $jmlNilai    = $hasilMatriks['jumlah_nilai'];
        $statusKomp  = $hasilMatriks['status'];
        $aspekDinilai = (int) $hasilMatriks['aspek_dinilai'];
        $badgeClass  = $statusKomp === 'KOMPETEN'
            ? 'tna-badge-kompeten'
            : ($statusKomp === 'TIDAK KOMPETEN' ? 'tna-badge-tidak' : 'tna-badge-belum');
        $pctNilai    = $jmlNilai !== null ? min(100, (int) round(($jmlNilai / 24) * 100)) : 0;
        ?>

        <div class="tna-matriks-grid">
            <div class="tna-stat-box">
                <div class="tna-stat-label">Aspek Dinilai</div>
                <div class="tna-stat-val"><span id="matriksAspekDinilai"><?= $aspekDinilai ?></span> <span style="font-size:14px;font-weight:400;color:var(--text-muted);">/ 8 Aspek</span></div>
            </div>
            <div class="tna-stat-box">
                <div class="tna-stat-label">Jumlah Nilai Kompetensi (Maks. 24)</div>
                <div class="tna-stat-val">
                    <span id="matriksJumlahNilai"><?= $jmlNilai !== null ? $jmlNilai : '-' ?></span>
                    <span style="font-size:14px;font-weight:400;color:var(--text-muted);">/ 24</span>
                </div>
                <div style="margin-top:8px;height:6px;border-radius:999px;background:rgba(255,255,255,0.08);overflow:hidden;">
                    <div id="matriksProgressBar" style="height:100%;width:<?= $pctNilai ?>%;background:<?= ($jmlNilai !== null && $jmlNilai >= 18) ? '#10b981' : '#f59e0b' ?>;transition:width 0.2s ease;"></div>
                </div>
            </div>
            <div class="tna-stat-box">
                <div class="tna-stat-label">Status Otomatis (&ge; 18 Kompeten)</div>
                <div style="margin-top:2px;">
                    <span id="matriksStatusBadge" class="tna-badge-status <?= $badgeClass ?>"><?= esc($statusKomp) ?></span>
                </div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:6px;">
                    Rumus: &ge; 18 = KOMPETEN | &lt; 18 = TIDAK KOMPETEN
                </div>
            </div>
        </div>

        <div class="tna-legend-bar">
            <span class="tna-legend-pill"><strong style="color:#f87171;">Nilai 1</strong> = Tidak sesuai / di bawah standar</span>
            <span class="tna-legend-pill"><strong style="color:#60a5fa;">Nilai 2</strong> = Sesuai standar syarat jabatan</span>
            <span class="tna-legend-pill"><strong style="color:#34d399;">Nilai 3 (Maks)</strong> = Melampaui standar syarat jabatan</span>
        </div>

        <div id="tnaLimitToast" style="display:none;margin-bottom:12px;padding:8px 12px;border-radius:8px;background:rgba(245,158,11,0.18);border:1px solid rgba(245,158,11,0.45);color:#fcd34d;font-size:12.5px;">
            <i class="fas fa-exclamation-triangle" style="margin-right:6px;"></i>
            Nilai maksimal tiap aspek adalah <strong>3</strong> (sesuai validasi Excel: 1, 2, atau 3). Nilai otomatis disesuaikan ke 3.
        </div>

        <form method="post" action="<?= base_url('tna/simpan-matriks/' . urlencode($nip)) ?>" id="formMatriksTna">
            <?= csrf_field() ?>

            <div class="table-responsive">
                <table class="table table-bordered table-dark-custom" style="margin-bottom:16px;font-size:13px;">
                    <thead>
                        <tr>
                            <th style="width:45px;text-align:center;">No</th>
                            <th style="width:170px;">Aspek Kompetensi</th>
                            <th style="min-width:260px;">Syarat Jabatan <span style="font-weight:400;font-size:11px;color:var(--text-muted);">(Otomatis)</span></th>
                            <th style="min-width:260px;">Kondisi Kompetensi Aktual <span style="font-weight:400;font-size:11px;color:#60a5fa;">(Diisi Pegawai/Admin)</span></th>
                            <th style="width:165px;text-align:center;">Nilai <span style="font-weight:400;font-size:11px;color:#34d399;">(1 &ndash; 3 | Admin)</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aspekList as $no => $asp):
                            $syaratText = trim((string) ($matriksProfile['syarat'][$no] ?? ''));
                            $aktualVal  = (string) ($matriksRow[$asp['db_aktual']] ?? '');
                            $nilaiVal   = $hasilMatriks['scores'][$no] ?? null;
                        ?>
                        <tr>
                            <td style="text-align:center;font-weight:700;vertical-align:top;"><?= $no ?></td>
                            <td style="font-weight:600;vertical-align:top;">
                                <?= esc($asp['label']) ?>
                            </td>
                            <td style="vertical-align:top;color:var(--text-muted);line-height:1.45;">
                                <?php if ($syaratText !== ''): ?>
                                    <?= nl2br(esc($syaratText)) ?>
                                <?php else: ?>
                                    <em>- (Tidak dipersyaratkan khusus pada tabel acuan jabatan ini)</em>
                                <?php endif; ?>
                            </td>
                            <td style="vertical-align:top;">
                                <textarea
                                    name="<?= esc($asp['db_aktual']) ?>"
                                    id="aktual_aspek_<?= $no ?>"
                                    rows="2"
                                    class="form-control form-control-sm"
                                    placeholder="Isi kondisi aktual <?= esc(strtolower($asp['label'])) ?> pegawai..."
                                    <?= $canEdit ? '' : 'readonly' ?>
                                ><?= esc($aktualVal) ?></textarea>
                                <?php if ($no === 4 && $canEdit && $golSuggest !== '' && $golSuggest !== '-'): ?>
                                <div style="margin-top:4px;" class="no-print">
                                    <button type="button"
                                        class="btn btn-xs"
                                        style="font-size:11px;padding:2px 8px;border-radius:5px;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.05);color:#fcd34d;cursor:pointer;"
                                        onclick="var el=document.getElementById('aktual_aspek_4'); if(el){ el.value=<?= json_encode($golSuggest) ?>; el.focus(); }">
                                        <i class="fas fa-magic"></i> Isi dari data pegawai: <?= esc($golSuggest) ?>
                                    </button>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td style="vertical-align:top;text-align:center;">
                                <div class="tna-score-wrap">
                                    <?php if ($canNilaiMatriks): ?>
                                    <div class="tna-score-btns no-print">
                                        <?php for ($s = 1; $s <= 3; $s++): ?>
                                        <button type="button"
                                            class="tna-score-btn <?= ($nilaiVal === $s) ? 'active-' . $s : '' ?>"
                                            data-aspek="<?= $no ?>"
                                            data-val="<?= $s ?>"
                                            title="Pilih nilai <?= $s ?>">
                                            <?= $s ?>
                                        </button>
                                        <?php endfor; ?>
                                        <button type="button"
                                            class="tna-score-btn"
                                            data-aspek="<?= $no ?>"
                                            data-val=""
                                            title="Kosongkan nilai aspek ini"
                                            style="width:26px;font-size:11px;color:var(--text-muted);">
                                            &times;
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                    <input
                                        type="number"
                                        name="<?= esc($asp['db_nilai']) ?>"
                                        id="nilai_aspek_<?= $no ?>"
                                        data-aspek="<?= $no ?>"
                                        class="form-control form-control-sm tna-score-input"
                                        min="1"
                                        max="3"
                                        step="1"
                                        placeholder="<?= $canNilaiMatriks ? '1-3' : 'Admin' ?>"
                                        value="<?= $nilaiVal !== null ? (int) $nilaiVal : '' ?>"
                                        title="<?= $canNilaiMatriks ? 'Nilai 1 s/d 3' : 'Hanya dapat diisi oleh Admin / Subbag Umum' ?>"
                                        <?= $canNilaiMatriks ? '' : 'readonly style="opacity:0.78;cursor:not-allowed;"' ?>
                                    >
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;margin-bottom:6px;">
                    <label for="rekomendasiTnaField" style="font-weight:600;margin:0;">
                        Rekomendasi Pengembangan Kompetensi (TNA)
                        <?php if (! $canNilaiMatriks): ?>
                            <span style="font-weight:400;font-size:11.5px;color:var(--text-muted);">(Diisi oleh Admin / Subbag Umum)</span>
                        <?php endif; ?>
                    </label>
                    <?php if ($canEdit && ($canNilaiMatriks || trim((string) ($matriksRow['rekomendasi_tna'] ?? '')) !== '')): ?>
                    <button type="button" id="btnSalinKeUsulan" class="btn btn-sm no-print"
                        style="font-size:12px;padding:4px 10px;border-radius:6px;border:1px solid rgba(59,130,246,0.4);background:rgba(59,130,246,0.12);color:#93c5fd;cursor:pointer;">
                        <i class="fas fa-arrow-down"></i> Jadikan Usulan Pelatihan
                    </button>
                    <?php endif; ?>
                </div>
                <textarea
                    name="rekomendasi_tna"
                    id="rekomendasiTnaField"
                    rows="3"
                    class="form-control"
                    placeholder="<?= $canNilaiMatriks ? 'Contoh: Disarankan mengikuti Diklat Teknis / Sertifikasi Kompetensi Jabatan sesuai gap kompetensi atau kebutuhan pelatihan fungsional...' : 'Akan diisi oleh Admin / Subbag Umum setelah memverifikasi kondisi kompetensi aktual Anda.' ?>"
                    <?= $canNilaiMatriks ? '' : 'readonly style="opacity:0.8;cursor:not-allowed;"' ?>
                ><?= esc((string) ($matriksRow['rekomendasi_tna'] ?? '')) ?></textarea>
            </div>

            <div class="tna-note-box">
                <strong><i class="fas fa-info-circle" style="margin-right:5px;"></i>Catatan Kriteria Penilaian (Acuan SU - Matrik Kompetensi):</strong>
                <ol>
                    <li>Nilai <strong>1</strong> = tidak sesuai standar / di bawah standar syarat jabatan.</li>
                    <li>Nilai <strong>2</strong> = sesuai standar syarat jabatan (berdasarkan regulasi 2023&ndash;2025 &amp; Kepmendikdasmen No. 1/M/2025).</li>
                    <li>Nilai <strong>3</strong> = melampaui standar syarat jabatan <em>(nilai maksimal per aspek = 3)</em>.</li>
                    <li>Akumulasi Nilai Matriks <strong>&ge; 18</strong> = <strong>KOMPETEN</strong>; <strong>&lt; 18</strong> = <strong>TIDAK KOMPETEN</strong> (total maksimal = 24).</li>
                    <li>Walaupun akumulasi Nilai Matriks <strong>&ge; 18 (KOMPETEN)</strong>, pegawai tetap membutuhkan Diklat/Pelatihan (TNA) untuk pemenuhan pelatihan fungsional/sertifikasi jabatan.</li>
                </ol>
            </div>

            <div class="no-print" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-top:16px;">
                <small style="color:var(--text-muted);">
                    <?php if (! empty($matriksRow['updated_at'])): ?>
                        Terakhir disimpan: <strong><?= esc($matriksRow['updated_at']) ?></strong>
                        <?php if (! empty($matriksRow['updated_by'])): ?>
                            oleh <?= esc($matriksRow['updated_by']) ?>
                        <?php endif; ?>
                    <?php else: ?>
                        Belum ada data tersimpan di Matriks Kompetensi pegawai ini.
                    <?php endif; ?>
                </small>
                <?php if ($canEdit): ?>
                <button type="submit" class="btn-primary-dark" style="padding:9px 20px;">
                    <i class="fas fa-save"></i> <?= $canNilaiMatriks ? 'Simpan Matriks Kompetensi' : 'Simpan Kondisi Aktual' ?>
                </button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var scoreInputs = document.querySelectorAll('.tna-score-input');
    var scoreBtns   = document.querySelectorAll('.tna-score-btn');
    var limitToast  = document.getElementById('tnaLimitToast');
    var toastTimer  = null;

    function showLimitWarning() {
        if (!limitToast) return;
        limitToast.style.display = 'block';
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            limitToast.style.display = 'none';
        }, 3500);
    }

    function syncButtonStates(aspekNo, valStr) {
        scoreBtns.forEach(function (btn) {
            if (String(btn.getAttribute('data-aspek')) !== String(aspekNo)) return;
            btn.classList.remove('active-1', 'active-2', 'active-3');
            var bVal = btn.getAttribute('data-val');
            if (bVal !== '' && bVal === valStr) {
                btn.classList.add('active-' + bVal);
            }
        });
    }

    function recalcMatriks() {
        var count = 0;
        var sum   = 0;

        scoreInputs.forEach(function (inp) {
            var aspekNo = inp.getAttribute('data-aspek');
            var raw = String(inp.value || '').trim();
            if (raw === '') {
                syncButtonStates(aspekNo, '');
                return;
            }
            var num = parseInt(raw, 10);
            if (isNaN(num)) {
                inp.value = '';
                syncButtonStates(aspekNo, '');
                return;
            }
            if (num > 3) {
                num = 3;
                inp.value = '3';
                showLimitWarning();
            } else if (num < 1) {
                num = 1;
                inp.value = '1';
            }
            count++;
            sum += num;
            syncButtonStates(aspekNo, String(num));
        });

        var elCount  = document.getElementById('matriksAspekDinilai');
        var elSum    = document.getElementById('matriksJumlahNilai');
        var elStatus = document.getElementById('matriksStatusBadge');
        var elBar    = document.getElementById('matriksProgressBar');

        if (elCount) elCount.textContent = String(count);
        if (elSum) elSum.textContent = count > 0 ? String(sum) : '-';

        var statusText = 'Belum Dinilai';
        var badgeCls   = 'tna-badge-belum';
        if (count > 0) {
            if (sum >= 18) {
                statusText = 'KOMPETEN';
                badgeCls   = 'tna-badge-kompeten';
            } else {
                statusText = 'TIDAK KOMPETEN';
                badgeCls   = 'tna-badge-tidak';
            }
        }
        if (elStatus) {
            elStatus.textContent = statusText;
            elStatus.className   = 'tna-badge-status ' + badgeCls;
        }
        if (elBar) {
            var pct = count > 0 ? Math.min(100, Math.round((sum / 24) * 100)) : 0;
            elBar.style.width = pct + '%';
            elBar.style.background = (count > 0 && sum >= 18) ? '#10b981' : '#f59e0b';
        }
    }

    scoreBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var aspekNo = btn.getAttribute('data-aspek');
            var val     = btn.getAttribute('data-val');
            var inp     = document.getElementById('nilai_aspek_' + aspekNo);
            if (!inp || inp.readOnly) return;
            inp.value = val;
            recalcMatriks();
        });
    });

    scoreInputs.forEach(function (inp) {
        inp.addEventListener('input', recalcMatriks);
        inp.addEventListener('change', recalcMatriks);
    });

    var btnSalin = document.getElementById('btnSalinKeUsulan');
    if (btnSalin) {
        btnSalin.addEventListener('click', function () {
            var rek = document.getElementById('rekomendasiTnaField');
            var modalEl = document.getElementById('modalTambahTna');
            if (!modalEl) return;
            if (rek && rek.value.trim() !== '') {
                var targetInput = modalEl.querySelector('input[name="nama_pelatihan"], input[name="kompetensi_dibutuhkan"], textarea');
                if (targetInput) {
                    targetInput.value = rek.value.trim().slice(0, 250);
                }
            }
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.modal) {
                window.jQuery('#modalTambahTna').modal('show');
            }
        });
    }

    recalcMatriks();
})();
</script>

<!-- ═══ CARD DAFTAR USULAN PELATIHAN / DIKLAT (TINDAK LANJUT TNA) ═══════════════ -->
<div class="card-dark">
    <div class="card-header-dark">
        <h5><i class="fas fa-chalkboard-teacher header-icon"></i> Daftar Analisis &amp; Usulan Pelatihan</h5>
    </div>
    <div class="card-body-dark" style="padding:0;">
        <div style="overflow-x:auto;">
            <table class="table-dark-custom auto-datatable" id="tblTna">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kompetensi Dibutuhkan</th>
                        <th>Usulan Pelatihan</th>
                        <th style="text-align:center;">Prioritas</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Persetujuan</th>
                        <th style="text-align:center;width:<?= $canEdit ? '180px' : '90px' ?>;"><?= $canEdit ? 'Aksi' : 'Detail' ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($tnaList as $t):
                        $sBadge = match($t['status_pelaksanaan']) {
                            'Selesai'        => '<span class="badge-custom badge-success"><i class="fas fa-check-circle"></i> Selesai</span>',
                            'Sedang Berjalan'=> '<span class="badge-custom badge-primary"><i class="fas fa-spinner fa-spin"></i> Berjalan</span>',
                            default          => '<span class="badge-custom badge-secondary"><i class="fas fa-clock"></i> Belum</span>',
                        };
                        $pBadge = match($t['status_persetujuan'] ?? 'Menunggu Persetujuan') {
                            'Disetujui' => '<span class="badge-custom badge-success"><i class="fas fa-check"></i> Disetujui</span>',
                            'Ditolak'   => '<span class="badge-custom badge-danger"><i class="fas fa-times"></i> Ditolak</span>',
                            default     => '<span class="badge-custom badge-warning"><i class="fas fa-hourglass-half"></i> Menunggu</span>',
                        };
                        $prBadge = match($t['prioritas'] ?? 'Sedang') {
                            'Tinggi' => '<span class="badge-custom badge-danger">Tinggi</span>',
                            'Rendah' => '<span class="badge-custom badge-secondary">Rendah</span>',
                            default  => '<span class="badge-custom badge-warning">Sedang</span>',
                        };
                        $tData = htmlspecialchars(json_encode($t), ENT_QUOTES);
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td style="font-weight:500;"><?= esc($t['kompetensi_dibutuhkan'] ?? '-') ?></td>
                        <td>
                            <strong><?= esc($t['usulan_pelatihan'] ?? '-') ?></strong><br>
                            <small style="color:var(--text-muted);"><?= esc($t['kategori_kesenjangan'] ?? '') ?></small>
                        </td>
                        <td style="text-align:center;"><?= $prBadge ?></td>
                        <td style="text-align:center;"><?= $sBadge ?></td>
                        <td style="text-align:center;"><?= $pBadge ?></td>
                        <td style="text-align:center;white-space:nowrap;">
                            <?php if ($canEdit && ($t['status_persetujuan'] ?? '') === 'Menunggu Persetujuan' && in_array($role, ['super_admin', 'admin'])): ?>
                            <form action="<?= base_url('tna/persetujuan/' . urlencode($nip) . '/' . $t['id_tna']) ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="Disetujui">
                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui usulan TNA ini?');" title="Setujui">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form action="<?= base_url('tna/persetujuan/' . urlencode($nip) . '/' . $t['id_tna']) ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="aksi" value="Ditolak">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak usulan TNA ini?');" title="Tolak">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                            <button class="btn btn-info btn-sm" onclick="detailTna(<?= $tData ?>)" title="Detail">
                                <i class="fas fa-eye"></i><?= $canEdit ? '' : ' Detail' ?>
                            </button>
                            <?php if ($canEdit): ?>
                            <button class="btn btn-warning btn-sm text-dark" onclick="editTna(<?= $tData ?>)" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="<?= base_url('tna/hapus/' . urlencode($nip) . '/' . (int) $t['id_tna']) ?>" method="POST" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm confirm-delete-tna" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($canEdit): ?>
<!-- ===================================================================== -->
<!-- MODAL TAMBAH TNA                                                       -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalTambahTna" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document"><div class="modal-content">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title font-weight-bold"><i class="fas fa-plus-circle"></i> Tambah Analisis Kebutuhan Pelatihan (TNA)</h5>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <form method="POST" action="<?= base_url('tna/simpan/' . urlencode($nip)) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="row">
                    <!-- Kolom Kiri: Informasi Dasar & Gap -->
                    <div class="col-md-6 border-right border-secondary">
                        <h6 class="font-weight-bold text-primary border-bottom border-secondary pb-2">Informasi Dasar &amp; Analisis Gap</h6>
                        <div class="form-group">
                            <label>1. Kompetensi yang Dibutuhkan: *</label>
                            <input type="text" class="form-control" name="kompetensi_dibutuhkan" required>
                        </div>
                        <div class="form-group">
                            <label>2. Kondisi Saat Ini (Kesenjangan/Gap): *</label>
                            <textarea class="form-control" name="kondisi_saat_ini" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>3. Kategori Kesenjangan Kompetensi:</label>
                            <select name="kategori_kesenjangan" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Keterampilan Teknis">Keterampilan Teknis</option>
                                <option value="Pengetahuan">Pengetahuan</option>
                                <option value="Sikap Perilaku">Sikap Perilaku</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>4. Usulan Nama Pelatihan/Diklat: *</label>
                            <input type="text" class="form-control" name="usulan_pelatihan" required>
                        </div>
                        <div class="form-group">
                            <label>5. Materi / Rincian Pelatihan:</label>
                            <textarea class="form-control" name="materi_pelatihan" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>6. Indikator Keberhasilan / Output:</label>
                            <textarea class="form-control" name="indikator_keberhasilan" rows="2"></textarea>
                        </div>
                    </div>
                    <!-- Kolom Kanan: Pelaksanaan & Evaluasi -->
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-success border-bottom border-secondary pb-2">Pelaksanaan &amp; Evaluasi</h6>
                        <div class="form-group">
                            <label>7. Metode / Moda Pelaksanaan:</label>
                            <select name="metode_pelaksanaan" class="form-control">
                                <option value="">-- Pilih Metode --</option>
                                <option value="Klasikal (Luring)">Klasikal (Luring)</option>
                                <option value="Non-Klasikal (Daring)">Non-Klasikal (Daring)</option>
                                <option value="Blended Learning">Blended Learning</option>
                                <option value="Mentoring">Mentoring</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>8. Narasumber / Penyelenggara:</label>
                            <input type="text" class="form-control" name="penyelenggara">
                        </div>
                        <div class="form-group">
                            <label>9. Jadwal Pelaksanaan (Rencana/Aktual):</label>
                            <input type="text" class="form-control" name="jadwal_pelaksanaan" placeholder="Contoh: Kuartal II 2025">
                        </div>
                        <div class="form-group">
                            <label>10. Evaluasi Pasca-Pelatihan:</label>
                            <textarea class="form-control" name="evaluasi_pasca" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>11. Catatan / Rekomendasi:</label>
                            <textarea class="form-control" name="catatan_rekomendasi" rows="2"></textarea>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Prioritas: *</label>
                                <select name="prioritas" class="form-control" required>
                                    <option value="Tinggi">Tinggi</option>
                                    <option value="Sedang" selected>Sedang</option>
                                    <option value="Rendah">Rendah</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Status Pelaksanaan: *</label>
                                <select name="status_pelaksanaan" class="form-control" required>
                                    <option value="Belum" selected>Belum Dilaksanakan</option>
                                    <option value="Sedang Berjalan">Sedang Berjalan</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group p-2 border border-secondary rounded">
                            <label>12. Unggah Dokumen Pendukung (Maks 5MB):</label>
                            <input type="file" class="form-control-file" name="dokumen_pendukung" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png,.jpeg">
                            <small class="text-muted">Format: PDF, DOC, XLS, JPG, PNG</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary font-weight-bold"><i class="fas fa-save"></i> Simpan Analisis</button>
            </div>
        </form>
    </div></div>
</div>

<!-- ===================================================================== -->
<!-- MODAL EDIT TNA                                                         -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalEditTna" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document"><div class="modal-content">
        <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title font-weight-bold"><i class="fas fa-edit"></i> Edit Analisis Kebutuhan Pelatihan (TNA)</h5>
            <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
        </div>
        <form method="POST" action="<?= base_url('tna/update/' . urlencode($nip)) ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id_tna" id="edit_id_tna">
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 border-right border-secondary">
                        <h6 class="font-weight-bold text-primary border-bottom border-secondary pb-2">Informasi Dasar &amp; Analisis Gap</h6>
                        <div class="form-group">
                            <label>1. Kompetensi yang Dibutuhkan: *</label>
                            <input type="text" class="form-control" name="kompetensi_dibutuhkan" id="edit_kompetensi" required>
                        </div>
                        <div class="form-group">
                            <label>2. Kondisi Saat Ini (Gap): *</label>
                            <textarea class="form-control" name="kondisi_saat_ini" id="edit_kondisi" rows="2" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>3. Kategori Kesenjangan:</label>
                            <select name="kategori_kesenjangan" id="edit_kategori" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Keterampilan Teknis">Keterampilan Teknis</option>
                                <option value="Pengetahuan">Pengetahuan</option>
                                <option value="Sikap Perilaku">Sikap Perilaku</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>4. Usulan Nama Pelatihan: *</label>
                            <input type="text" class="form-control" name="usulan_pelatihan" id="edit_usulan" required>
                        </div>
                        <div class="form-group">
                            <label>5. Materi / Rincian Pelatihan:</label>
                            <textarea class="form-control" name="materi_pelatihan" id="edit_materi" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>6. Indikator Keberhasilan:</label>
                            <textarea class="form-control" name="indikator_keberhasilan" id="edit_indikator" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="font-weight-bold text-success border-bottom border-secondary pb-2">Pelaksanaan &amp; Evaluasi</h6>
                        <div class="form-group">
                            <label>7. Metode Pelaksanaan:</label>
                            <select name="metode_pelaksanaan" id="edit_metode" class="form-control">
                                <option value="">-- Pilih Metode --</option>
                                <option value="Klasikal (Luring)">Klasikal (Luring)</option>
                                <option value="Non-Klasikal (Daring)">Non-Klasikal (Daring)</option>
                                <option value="Blended Learning">Blended Learning</option>
                                <option value="Mentoring">Mentoring</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>8. Penyelenggara:</label>
                            <input type="text" class="form-control" name="penyelenggara" id="edit_penyelenggara">
                        </div>
                        <div class="form-group">
                            <label>9. Jadwal Pelaksanaan:</label>
                            <input type="text" class="form-control" name="jadwal_pelaksanaan" id="edit_jadwal">
                        </div>
                        <div class="form-group">
                            <label>10. Evaluasi Pasca-Pelatihan:</label>
                            <textarea class="form-control" name="evaluasi_pasca" id="edit_evaluasi" rows="2"></textarea>
                        </div>
                        <div class="form-group">
                            <label>11. Catatan / Rekomendasi:</label>
                            <textarea class="form-control" name="catatan_rekomendasi" id="edit_catatan" rows="2"></textarea>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Prioritas: *</label>
                                <select name="prioritas" id="edit_prioritas" class="form-control" required>
                                    <option value="Tinggi">Tinggi</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Rendah">Rendah</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label>Status Pelaksanaan: *</label>
                                <select name="status_pelaksanaan" id="edit_status" class="form-control" required>
                                    <option value="Belum">Belum Dilaksanakan</option>
                                    <option value="Sedang Berjalan">Sedang Berjalan</option>
                                    <option value="Selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group p-2 border border-secondary rounded">
                            <label>12. Ganti Dokumen Pendukung (Maks 5MB):</label>
                            <input type="file" class="form-control-file" name="dokumen_pendukung" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.png,.jpeg">
                            <div id="edit_file_display" class="mt-2 font-weight-bold text-info small"></div>
                            <small class="text-muted">Biarkan kosong jika tidak mengubah file.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning font-weight-bold text-dark"><i class="fas fa-save"></i> Update Analisis</button>
            </div>
        </form>
    </div></div>
</div>
<?php endif; ?>

<!-- ===================================================================== -->
<!-- MODAL DETAIL TNA (View Only)                                           -->
<!-- ===================================================================== -->
<div class="modal fade" id="modalDetailTna" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document"><div class="modal-content">
        <div class="modal-header bg-info text-white">
            <h5 class="modal-title font-weight-bold"><i class="fas fa-eye"></i> Detail Lengkap TNA</h5>
            <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6 border-right border-secondary">
                    <table class="table table-sm table-borderless text-white">
                        <tr><th style="width:45%;color:var(--text-muted);">Kompetensi Dibutuhkan</th><td id="det_kompetensi"></td></tr>
                        <tr><th style="color:var(--text-muted);">Kondisi Saat Ini</th><td id="det_kondisi"></td></tr>
                        <tr><th style="color:var(--text-muted);">Kategori Kesenjangan</th><td id="det_kategori"></td></tr>
                        <tr><th style="color:var(--text-muted);">Usulan Pelatihan</th><td id="det_usulan"></td></tr>
                        <tr><th style="color:var(--text-muted);">Materi / Rincian</th><td id="det_materi"></td></tr>
                        <tr><th style="color:var(--text-muted);">Indikator Keberhasilan</th><td id="det_indikator"></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless text-white">
                        <tr><th style="width:45%;color:var(--text-muted);">Metode Pelaksanaan</th><td id="det_metode"></td></tr>
                        <tr><th style="color:var(--text-muted);">Penyelenggara</th><td id="det_penyelenggara"></td></tr>
                        <tr><th style="color:var(--text-muted);">Jadwal Pelaksanaan</th><td id="det_jadwal"></td></tr>
                        <tr><th style="color:var(--text-muted);">Evaluasi Pasca-Pelatihan</th><td id="det_evaluasi"></td></tr>
                        <tr><th style="color:var(--text-muted);">Catatan / Rekomendasi</th><td id="det_catatan"></td></tr>
                        <tr><th style="color:var(--text-muted);">Prioritas / Status</th><td id="det_status_info"></td></tr>
                        <tr><th style="color:var(--text-muted);">Status Persetujuan</th><td id="det_persetujuan"></td></tr>
                        <tr><th style="color:var(--text-muted);">Dokumen Pendukung</th><td id="det_file"></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        </div>
    </div></div>
</div>

<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
<?php if ($canEdit): ?>
function setSelect(id, val) {
    var el = document.getElementById(id);
    if (!el) return;
    for (var i = 0; i < el.options.length; i++) {
        if (el.options[i].value === val) { el.selectedIndex = i; break; }
    }
}

function editTna(d) {
    document.getElementById('edit_id_tna').value       = d.id_tna;
    document.getElementById('edit_kompetensi').value   = d.kompetensi_dibutuhkan || '';
    document.getElementById('edit_kondisi').value      = d.kondisi_saat_ini || '';
    document.getElementById('edit_usulan').value       = d.usulan_pelatihan || '';
    document.getElementById('edit_materi').value       = d.materi_pelatihan || '';
    document.getElementById('edit_indikator').value    = d.indikator_keberhasilan || '';
    document.getElementById('edit_penyelenggara').value= d.penyelenggara || '';
    document.getElementById('edit_jadwal').value       = d.jadwal_pelaksanaan || '';
    document.getElementById('edit_evaluasi').value     = d.evaluasi_pasca || '';
    document.getElementById('edit_catatan').value      = d.catatan_rekomendasi || '';

    setSelect('edit_kategori', d.kategori_kesenjangan || '');
    setSelect('edit_metode',   d.metode_pelaksanaan   || '');
    setSelect('edit_prioritas',d.prioritas            || 'Sedang');
    setSelect('edit_status',   d.status_pelaksanaan   || 'Belum');

    var fd = document.getElementById('edit_file_display');
    if (d.dokumen_pendukung && d.dokumen_pendukung !== '') {
        fd.innerHTML = '<i class="fas fa-file-alt"></i> <a href="' + d.dokumen_pendukung + '" target="_blank" class="text-info">Lihat Dokumen Tersimpan</a>';
    } else {
        fd.innerHTML = '<span class="text-danger">Belum ada dokumen pendukung.</span>';
    }
    $('#modalEditTna').modal('show');
}
<?php endif; ?>

function detailTna(d) {
    document.getElementById('det_kompetensi').innerText   = d.kompetensi_dibutuhkan   || '-';
    document.getElementById('det_kondisi').innerText      = d.kondisi_saat_ini         || '-';
    document.getElementById('det_kategori').innerText     = d.kategori_kesenjangan     || '-';
    document.getElementById('det_usulan').innerText       = d.usulan_pelatihan         || '-';
    document.getElementById('det_materi').innerText       = d.materi_pelatihan         || '-';
    document.getElementById('det_indikator').innerText    = d.indikator_keberhasilan   || '-';
    document.getElementById('det_metode').innerText       = d.metode_pelaksanaan       || '-';
    document.getElementById('det_penyelenggara').innerText= d.penyelenggara            || '-';
    document.getElementById('det_jadwal').innerText       = d.jadwal_pelaksanaan       || '-';
    document.getElementById('det_evaluasi').innerText     = d.evaluasi_pasca           || '-';
    document.getElementById('det_catatan').innerText      = d.catatan_rekomendasi      || '-';

    // Status info
    var pr = d.prioritas || 'Sedang';
    var st = d.status_pelaksanaan || 'Belum';
    var prColor = pr === 'Tinggi' ? 'badge-danger' : (pr === 'Rendah' ? 'badge-secondary' : 'badge-warning');
    document.getElementById('det_status_info').innerHTML =
        '<span class="badge-custom ' + prColor + '">' + pr + '</span> ' +
        '<span class="badge-custom badge-secondary">' + st + '</span>';

    // Persetujuan badge
    var p  = d.status_persetujuan || 'Menunggu Persetujuan';
    var pColor = p === 'Disetujui' ? 'badge-success' : (p === 'Ditolak' ? 'badge-danger' : 'badge-warning');
    document.getElementById('det_persetujuan').innerHTML = '<span class="badge-custom ' + pColor + '">' + p + '</span>';

    // File
    var f = d.dokumen_pendukung;
    var escAttr = function(s) { return String(s || '').replace(/[&<>"']/g, function(c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
    document.getElementById('det_file').innerHTML = (f && /^https?:\/\//i.test(f))
        ? '<a href="' + escAttr(f) + '" target="_blank" rel="noopener noreferrer" class="btn btn-info btn-sm"><i class="fas fa-external-link-alt"></i> Buka File</a>'
        : '<span style="color:var(--text-muted);">Tidak ada</span>';

    $('#modalDetailTna').modal('show');
}

<?php if ($canEdit): ?>
// Konfirmasi hapus
document.querySelectorAll('.confirm-delete-tna').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (!confirm('Yakin ingin menghapus data TNA ini beserta dokumennya?')) {
            e.preventDefault();
        }
    });
});
<?php endif; ?>
</script>
<?php $this->endSection() ?>
