<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$rows      = $rows ?? [];
$stats     = $stats ?? ['total_pegawai' => 0, 'sudah_dinilai' => 0, 'lengkap_8_aspek' => 0, 'belum_dinilai' => 0, 'kompeten' => 0, 'tidak_kompeten' => 0, 'butuh_rekomendasi' => 0, 'bagian' => []];
$aspekList = $aspekList ?? [];
$backUrl   = $back_url ?? 'dashboard/admin';
$shortLabels = [
    1 => 'Pdk',
    2 => 'Krs',
    3 => 'Pgl',
    4 => 'Gol',
    5 => 'Pgt',
    6 => 'Kcp',
    7 => 'Pot',
    8 => 'Skp',
];
?>

<style>
.rekap-tna-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}
@media (max-width: 992px) {
    .rekap-tna-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 576px) {
    .rekap-tna-stats { grid-template-columns: 1fr; }
}
.rekap-stat-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.09);
    border-radius: 12px;
    padding: 16px;
}
.rekap-bagian-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}
.rekap-score-pill {
    display: inline-block;
    min-width: 22px;
    text-align: center;
    padding: 2px 5px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
}
.rsp-1 { background: rgba(239,68,68,0.22); color: #fca5a5; }
.rsp-2 { background: rgba(59,130,246,0.22); color: #93c5fd; }
.rsp-3 { background: rgba(16,185,129,0.22); color: #6ee7b7; }
.rsp-0 { background: rgba(148,163,184,0.12); color: #64748b; }
@media print {
    .sidebar, .topbar, .no-print, button, input, select { display: none !important; }
    .main-content { margin-left: 0 !important; }
}
</style>

<div class="card-dark" style="margin-bottom:18px;">
    <div class="card-body-dark" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <div>
            <h4 style="margin-bottom:4px;">
                <i class="fas fa-th-list" style="color:var(--accent);margin-right:8px;"></i>Rekap Matriks Kompetensi TNA
            </h4>
            <p style="color:var(--text-muted);font-size:13px;margin:0;">
                Acuan Sheet <strong>SU - MATRIK KOMPETENSI</strong> &mdash; 8 Aspek Kompetensi (Nilai 1&ndash;3 Maks. 3 | &ge; 18 KOMPETEN)
            </p>
        </div>
        <div class="no-print" style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="<?= base_url($backUrl) ?>" class="btn-outline-dark" style="padding:7px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.2);text-decoration:none;font-size:13px;">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button type="button" onclick="window.print()" class="btn-primary-dark">
                <i class="fas fa-print"></i> Cetak Rekap
            </button>
        </div>
    </div>
</div>

<div class="rekap-tna-stats">
    <div class="rekap-stat-card">
        <div style="font-size:11px;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;">Total Pegawai</div>
        <div style="font-size:26px;font-weight:700;"><?= (int) $stats['total_pegawai'] ?></div>
        <div style="font-size:12px;color:var(--text-muted);">Acuan matriks: <?= (int) ($stats['total_excel'] ?? 54) ?> pegawai</div>
    </div>
    <div class="rekap-stat-card">
        <div style="font-size:11px;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;">Progres Pengisian</div>
        <div style="font-size:26px;font-weight:700;color:#60a5fa;"><?= (int) $stats['sudah_dinilai'] ?></div>
        <div style="font-size:12px;color:var(--text-muted);"><?= (int) $stats['lengkap_8_aspek'] ?> lengkap 8 aspek &bull; <?= (int) $stats['belum_dinilai'] ?> belum</div>
    </div>
    <div class="rekap-stat-card">
        <div style="font-size:11px;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;">KOMPETEN (&ge; 18)</div>
        <div style="font-size:26px;font-weight:700;color:#34d399;"><?= (int) $stats['kompeten'] ?></div>
        <div style="font-size:12px;color:var(--text-muted);">Memenuhi ambang batas kompetensi</div>
    </div>
    <div class="rekap-stat-card">
        <div style="font-size:11px;text-transform:uppercase;color:var(--text-muted);margin-bottom:6px;">TIDAK KOMPETEN (&lt; 18)</div>
        <div style="font-size:26px;font-weight:700;color:#f87171;"><?= (int) $stats['tidak_kompeten'] ?></div>
        <div style="font-size:12px;color:var(--text-muted);"><?= (int) $stats['butuh_rekomendasi'] ?> pegawai memiliki rekomendasi TNA</div>
    </div>
</div>

<?php if (! empty($stats['bagian'])): ?>
<div class="rekap-bagian-grid">
    <?php foreach ($stats['bagian'] as $bagNama => $bStat):
        $pctBag = $bStat['total'] > 0 ? (int) round(($bStat['sudah'] / $bStat['total']) * 100) : 0;
    ?>
    <div class="rekap-stat-card" style="padding:12px 14px;">
        <div style="font-size:12.5px;font-weight:600;margin-bottom:6px;"><?= esc($bagNama) ?></div>
        <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted);margin-bottom:6px;">
            <span>Terisi: <strong><?= $bStat['sudah'] ?>/<?= $bStat['total'] ?></strong> (<?= $pctBag ?>%)</span>
            <span>Kompeten: <strong style="color:#34d399;"><?= $bStat['kompeten'] ?></strong></span>
        </div>
        <div style="height:5px;border-radius:999px;background:rgba(255,255,255,0.08);overflow:hidden;">
            <div style="height:100%;width:<?= $pctBag ?>%;background:#3b82f6;"></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card-dark">
    <div class="card-header-dark no-print" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <h5 style="margin:0;">Daftar Matriks Kompetensi Seluruh Pegawai</h5>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <input type="text" id="filterRekapSearch" class="form-control form-control-sm" style="width:220px;" placeholder="Cari nama / NIP / jabatan...">
            <select id="filterRekapBagian" class="form-control form-control-sm" style="width:210px;">
                <option value="">Semua Bagian</option>
                <?php foreach (array_keys($stats['bagian']) as $bagNama): ?>
                    <option value="<?= esc($bagNama) ?>"><?= esc($bagNama) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="filterRekapStatus" class="form-control form-control-sm" style="width:165px;">
                <option value="">Semua Status</option>
                <option value="KOMPETEN">KOMPETEN (&ge; 18)</option>
                <option value="TIDAK KOMPETEN">TIDAK KOMPETEN (&lt; 18)</option>
                <option value="Belum Dinilai">Belum Dinilai</option>
            </select>
        </div>
    </div>
    <div class="card-body-dark">
        <div style="margin-bottom:10px;font-size:11.5px;color:var(--text-muted);">
            Keterangan Kolom Aspek (1&ndash;8):
            <?php foreach ($aspekList as $no => $asp): ?>
                <strong><?= $no ?>.<?= esc($shortLabels[$no] ?? '') ?></strong> = <?= esc($asp['label']) ?><?= $no < 8 ? ' &bull; ' : '' ?>
            <?php endforeach; ?>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-dark-custom" id="tblRekapMatriksTna" style="font-size:12.5px;">
                <thead>
                    <tr>
                        <th style="width:40px;text-align:center;">No</th>
                        <th>Nama / NIP</th>
                        <th>Jabatan &amp; Bagian</th>
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                        <th style="width:36px;text-align:center;" title="<?= esc($aspekList[$i]['label'] ?? ('Aspek ' . $i)) ?>">
                            <?= esc($shortLabels[$i] ?? $i) ?>
                        </th>
                        <?php endfor; ?>
                        <th style="width:65px;text-align:center;">Jumlah</th>
                        <th style="width:130px;text-align:center;">Status</th>
                        <th style="min-width:180px;">Rekomendasi TNA</th>
                        <th class="no-print" style="width:95px;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                    <tr><td colspan="15" class="text-center">Belum ada data pegawai.</td></tr>
                    <?php else: $noUrut = 1; foreach ($rows as $r):
                        $stBadge = $r['status'] === 'KOMPETEN'
                            ? 'background:rgba(16,185,129,0.2);color:#34d399;border:1px solid rgba(16,185,129,0.4);'
                            : ($r['status'] === 'TIDAK KOMPETEN'
                                ? 'background:rgba(239,68,68,0.2);color:#f87171;border:1px solid rgba(239,68,68,0.4);'
                                : 'background:rgba(148,163,184,0.16);color:#94a3b8;border:1px solid rgba(148,163,184,0.3);');
                        $searchStr = mb_strtolower($r['nama'] . ' ' . $r['nip'] . ' ' . $r['jabatan_nama'] . ' ' . $r['rekomendasi_tna']);
                    ?>
                    <tr class="rekap-tna-row"
                        data-search="<?= esc($searchStr) ?>"
                        data-bagian="<?= esc($r['bagian']) ?>"
                        data-status="<?= esc($r['status']) ?>">
                        <td style="text-align:center;"><?= $noUrut++ ?></td>
                        <td>
                            <div style="font-weight:600;"><?= esc($r['nama']) ?></div>
                            <small style="color:var(--text-muted);"><?= esc($r['nip']) ?></small>
                        </td>
                        <td>
                            <div><?= esc($r['jabatan_nama']) ?></div>
                            <small style="color:var(--text-muted);"><?= esc($r['bagian']) ?></small>
                        </td>
                        <?php for ($i = 1; $i <= 8; $i++):
                            $sc = $r['scores'][$i] ?? null;
                            $scCls = $sc === null ? 'rsp-0' : 'rsp-' . (int) $sc;
                        ?>
                        <td style="text-align:center;">
                            <span class="rekap-score-pill <?= $scCls ?>"><?= $sc !== null ? (int) $sc : '-' ?></span>
                        </td>
                        <?php endfor; ?>
                        <td style="text-align:center;font-weight:700;font-size:13.5px;">
                            <?= $r['jumlah_nilai'] !== null ? (int) $r['jumlah_nilai'] : '-' ?>
                        </td>
                        <td style="text-align:center;">
                            <span style="display:inline-block;padding:3px 8px;border-radius:999px;font-size:11px;font-weight:700;<?= $stBadge ?>">
                                <?= esc($r['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (trim((string) $r['rekomendasi_tna']) !== ''): ?>
                                <?= nl2br(esc($r['rekomendasi_tna'])) ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="no-print" style="text-align:center;">
                            <a href="<?= base_url('tna/' . urlencode($r['nip'])) ?>" class="btn btn-sm btn-primary" style="font-size:11.5px;padding:4px 10px;">
                                <i class="fas fa-edit"></i> Buka
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    var inpSearch = document.getElementById('filterRekapSearch');
    var selBagian = document.getElementById('filterRekapBagian');
    var selStatus = document.getElementById('filterRekapStatus');
    var rows      = document.querySelectorAll('.rekap-tna-row');

    function applyFilter() {
        var q   = inpSearch ? inpSearch.value.trim().toLowerCase() : '';
        var bag = selBagian ? selBagian.value : '';
        var st  = selStatus ? selStatus.value : '';

        rows.forEach(function (tr) {
            var okSearch = (q === '') || (tr.getAttribute('data-search') || '').indexOf(q) !== -1;
            var okBag    = (bag === '') || (tr.getAttribute('data-bagian') || '') === bag;
            var okStatus = (st === '') || (tr.getAttribute('data-status') || '') === st;
            tr.style.display = (okSearch && okBag && okStatus) ? '' : 'none';
        });
    }

    if (inpSearch) inpSearch.addEventListener('input', applyFilter);
    if (selBagian) selBagian.addEventListener('change', applyFilter);
    if (selStatus) selStatus.addEventListener('change', applyFilter);
})();
</script>

<?= $this->endSection() ?>
