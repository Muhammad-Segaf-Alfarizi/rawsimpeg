<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$canEdit      = in_array($role ?? '', ['super_admin', 'admin'], true);
$tahunAktif   = (int) ($tahunAktif ?? date('Y'));
$cutiQuotaMap = $cutiQuotaMap ?? [];
$kalenderList = $kalenderList ?? [];
$summaryStats = $summaryStats ?? [
    'total_pegawai'           => count($cutiQuotaMap),
    'pegawai_dapat_pengganti' => 0,
    'total_tambahan_cb'       => 0,
    'total_hak_tahunan'       => 0,
    'total_terpakai_tahunan'  => 0,
    'total_sisa_tahunan'      => 0,
    'rata_sisa_tahunan'       => 0,
];

$fmtTglPendek = static function (string $ymd): string {
    $ts = strtotime($ymd);
    if ($ts === false) {
        return $ymd;
    }
    $bln = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
    return date('d', $ts) . ' ' . ($bln[(int) date('n', $ts)] ?? '') . ' ' . date('Y', $ts);
};

$cntLiburNasional = 0;
$cntCutiBersama   = 0;
foreach ($kalenderList as $kl) {
    if (($kl['jenis'] ?? '') === 'cuti_bersama') {
        $cntCutiBersama++;
    } else {
        $cntLiburNasional++;
    }
}
?>

<?= $this->include('penugasan/_partials/tabs') ?>

<style>
    .rc-stats { display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:14px; margin-bottom:20px; }
    .rc-stat-card { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:16px 18px; display:flex; align-items:center; gap:14px; }
    .rc-stat-icon { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
    .rc-stat-icon.teal   { background:rgba(20,184,166,0.16); color:#14b8a6; }
    .rc-stat-icon.indigo { background:rgba(99,102,241,0.16); color:var(--accent-light); }
    .rc-stat-icon.amber  { background:rgba(245,158,11,0.16); color:var(--warning); }
    .rc-stat-icon.green  { background:rgba(16,185,129,0.16); color:var(--success); }
    .rc-stat-val { font-size:22px; font-weight:800; color:var(--text-primary); line-height:1.15; }
    .rc-stat-lbl { font-size:12px; color:var(--text-muted); margin-top:2px; }
    .rc-stat-sub { font-size:11px; color:var(--text-secondary); margin-top:3px; }

    .rc-table-wrap { overflow:auto; max-height:70vh; }
    .tbl-rc { width:100%; border-collapse:collapse; font-size:12.5px; }
    .tbl-rc thead th { position:sticky; top:0; z-index:4; background:var(--bg-secondary); color:var(--text-secondary); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; padding:10px 10px; border-bottom:1px solid var(--border-accent); white-space:nowrap; }
    .tbl-rc tbody td { padding:10px 10px; border-bottom:1px solid var(--border); vertical-align:middle; color:var(--text-secondary); }
    .tbl-rc tbody tr:hover td { background:rgba(99,102,241,0.04); }

    .rc-cb-chip { display:inline-flex; align-items:center; gap:4px; padding:2px 7px; border-radius:999px; font-size:10.5px; font-weight:600; background:rgba(20,184,166,0.15); color:#2dd4bf; border:1px solid rgba(20,184,166,0.35); margin:2px 2px 0 0; white-space:nowrap; }
    [data-theme="light"] .rc-cb-chip { background:#f0fdfa; color:#0f766e; border-color:#99f6e4; }
    .rc-sisa-pill { display:inline-flex; align-items:center; justify-content:center; min-width:44px; padding:4px 10px; border-radius:999px; font-weight:800; font-size:13px; }
    .rc-sisa-pill.ok   { background:rgba(16,185,129,0.16); color:#34d399; border:1px solid rgba(16,185,129,0.35); }
    .rc-sisa-pill.low  { background:rgba(245,158,11,0.16); color:#fbbf24; border:1px solid rgba(245,158,11,0.35); }
    .rc-sisa-pill.zero { background:rgba(239,68,68,0.16);  color:#f87171; border:1px solid rgba(239,68,68,0.35); }
    [data-theme="light"] .rc-sisa-pill.ok   { background:#ecfdf5; color:#047857; }
    [data-theme="light"] .rc-sisa-pill.low  { background:#fffbeb; color:#b45309; }
    [data-theme="light"] .rc-sisa-pill.zero { background:#fef2f2; color:#b91c1c; }

    .rc-note-tag { display:inline-block; font-size:10.5px; padding:1px 6px; border-radius:4px; background:rgba(99,102,241,0.12); color:var(--accent-light); margin-top:3px; }
    .rc-rule-table th, .rc-rule-table td { font-size:12px; padding:8px 10px; border:1px solid var(--border); vertical-align:top; }
    .rc-rule-table thead th { background:var(--bg-secondary); color:var(--text-primary); }
</style>

<!-- RINGKASAN KPI -->
<div class="rc-stats">
    <div class="rc-stat-card">
        <div class="rc-stat-icon indigo"><i class="fas fa-users"></i></div>
        <div>
            <div class="rc-stat-val"><?= (int) $summaryStats['total_pegawai'] ?></div>
            <div class="rc-stat-lbl">Pegawai ASN Terpantau</div>
            <div class="rc-stat-sub">Tahun Anggaran <?= $tahunAktif ?></div>
        </div>
    </div>
    <div class="rc-stat-card">
        <div class="rc-stat-icon teal"><i class="fas fa-calendar-plus"></i></div>
        <div>
            <div class="rc-stat-val">+<?= (int) $summaryStats['total_tambahan_cb'] ?> <span style="font-size:13px;font-weight:600;">hari</span></div>
            <div class="rc-stat-lbl">Pengganti Cuti Bersama</div>
            <div class="rc-stat-sub"><?= (int) $summaryStats['pegawai_dapat_pengganti'] ?> pegawai bertugas saat Cuti Bersama (Kode &amp; SDM)</div>
        </div>
    </div>
    <div class="rc-stat-card">
        <div class="rc-stat-icon amber"><i class="fas fa-plane-departure"></i></div>
        <div>
            <div class="rc-stat-val"><?= (int) $summaryStats['total_terpakai_tahunan'] ?> <span style="font-size:13px;font-weight:600;">hari kerja</span></div>
            <div class="rc-stat-lbl">Cuti Tahunan Terpakai</div>
            <div class="rc-stat-sub">Akhir pekan, Libur Nasional &amp; Cuti Bersama dikecualikan</div>
        </div>
    </div>
    <div class="rc-stat-card">
        <div class="rc-stat-icon green"><i class="fas fa-umbrella-beach"></i></div>
        <div>
            <div class="rc-stat-val"><?= (int) $summaryStats['total_sisa_tahunan'] ?> <span style="font-size:13px;font-weight:600;">hari</span></div>
            <div class="rc-stat-lbl">Total Sisa Cuti Tahunan</div>
            <div class="rc-stat-sub">Rata-rata <?= esc($summaryStats['rata_sisa_tahunan']) ?> hari kerja / pegawai</div>
        </div>
    </div>
</div>

<!-- TABEL REKAP CUTI ASN -->
<div class="card-dark">
    <div class="card-header-dark" style="flex-wrap:wrap;gap:12px;">
        <h5><i class="fas fa-umbrella-beach header-icon"></i> Perhitungan Hak &amp; Sisa Cuti ASN (PNS &amp; PPPK) <?= $tahunAktif ?></h5>
        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
            <button type="button" class="btn-info-dark btn-sm-custom" data-toggle="modal" data-target="#modalKetentuanCuti">
                <i class="fas fa-book-open"></i> Ketentuan Hak Cuti ASN
            </button>
            <button type="button" class="btn-warning-dark btn-sm-custom" data-toggle="modal" data-target="#modalKalenderLibur">
                <i class="fas fa-calendar-alt"></i> Kalender Libur &amp; Cuti Bersama (<?= count($kalenderList) ?>)
            </button>
            <select id="filterStatusCuti" class="form-control-dark sm" style="width:auto;min-width:165px;">
                <option value="all">Semua Pegawai</option>
                <option value="PNS">Hanya PNS</option>
                <option value="PPPK">Hanya PPPK</option>
                <option value="cb">Dapat + Pengganti Cuti Bersama</option>
                <option value="cuti_lain">Memiliki Cuti Non-Tahunan</option>
            </select>
            <div class="pg-search" style="min-width:220px;">
                <i class="fas fa-search"></i>
                <input type="text" id="inputCariRekapCuti" class="form-control-dark sm" placeholder="Cari nama atau NIP...">
            </div>
        </div>
    </div>

    <div class="card-body-dark" style="padding:0;">
        <div class="rc-table-wrap">
            <table class="tbl-rc" id="tblRekapCuti">
                <thead>
                    <tr>
                        <th style="width:42px;text-align:center;">No</th>
                        <th style="min-width:220px;">Nama Pegawai &amp; NIP</th>
                        <th style="min-width:140px;">Status &amp; Masa Kerja</th>
                        <th style="text-align:center;">Hak Dasar</th>
                        <th style="text-align:center;">Carry-Over<br><span style="font-size:9.5px;font-weight:500;">(N-1 / N-2)</span></th>
                        <th style="min-width:170px;">+ Pengganti<br>Cuti Bersama</th>
                        <th style="text-align:center;">Total Hak</th>
                        <th style="text-align:center;">Terpakai<br><span style="font-size:9.5px;font-weight:500;">(Hari Kerja)</span></th>
                        <th style="text-align:center;">Sisa Cuti<br>Tahunan</th>
                        <th style="min-width:155px;">Cuti Non-Tahunan</th>
                        <th style="text-align:center;min-width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 0; foreach ($cutiQuotaMap as $nip => $q):
                    $no++;
                    $statusPeg  = (string) ($q['status_pegawai'] ?? 'PNS');
                    $isPppk     = ($statusPeg === 'PPPK');
                    $hakDasar   = (int) ($q['hak_dasar'] ?? 0);
                    $carryN1    = (int) ($q['carry_n1'] ?? 0);
                    $carryN2    = (int) ($q['carry_n2'] ?? 0);
                    $carryTot   = (int) ($q['carry_over_total'] ?? 0);
                    $ditangguh  = ! empty($q['ditangguhkan_n1']);
                    $cbCount    = (int) ($q['tambahan_cuti_bersama'] ?? 0);
                    $cbDetails  = $q['detail_tugas_cuti_bersama'] ?? [];
                    $penyes     = (int) ($q['penyesuaian_hari'] ?? 0);
                    $totalHak   = (int) ($q['total_hak_cuti_tahunan'] ?? 0);
                    $terpakai   = (int) ($q['terpakai_cuti_tahunan'] ?? 0);
                    $sisa       = (int) ($q['sisa_cuti_tahunan'] ?? 0);
                    $ambilCBsr  = ! empty($q['ambil_cuti_besar']);
                    $khususPppk = (int) ($q['kuota_khusus_pppk_mendesak'] ?? 0);
                    $sisaKhusus = (int) ($q['sisa_khusus_pppk'] ?? 0);
                    $lainSum    = $q['cuti_lainnya_summary'] ?? [];
                    $rincianThn = $q['rincian_cuti_tahunan'] ?? [];
                    $saldoRow   = $q['saldo_manual_row'] ?? null;

                    $sisaClass = $sisa <= 0 ? 'zero' : ($sisa <= 3 ? 'low' : 'ok');
                    $saldoJson = htmlspecialchars(json_encode([
                        'nip'              => $nip,
                        'nama'             => $q['nama'] ?? $nip,
                        'status_pegawai'   => $statusPeg,
                        'masa_kerja_teks'  => $q['masa_kerja_teks'] ?? '-',
                        'plafon_maks'      => (int) ($q['plafon_maks_akumulasi'] ?? 12),
                        'sisa_n1'          => ($saldoRow !== null && $saldoRow['sisa_n1'] !== null) ? (int) $saldoRow['sisa_n1'] : '',
                        'sisa_n2'          => ($saldoRow !== null && $saldoRow['sisa_n2'] !== null) ? (int) $saldoRow['sisa_n2'] : '',
                        'ditangguhkan_n1'  => $ditangguh ? 1 : 0,
                        'penyesuaian_hari' => $penyes,
                        'catatan'          => (string) ($q['catatan_saldo'] ?? ''),
                    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                ?>
                    <tr class="rc-row"
                        data-search="<?= esc(strtolower(($q['nama'] ?? '') . ' ' . $nip . ' ' . ($q['jabatan'] ?? ''))) ?>"
                        data-status="<?= esc($statusPeg) ?>"
                        data-has-cb="<?= $cbCount > 0 ? '1' : '0' ?>"
                        data-has-lain="<?= ! empty($lainSum) ? '1' : '0' ?>">
                        <td style="text-align:center;color:var(--text-muted);"><?= $no ?></td>
                        <td>
                            <div style="color:var(--text-primary);font-weight:600;"><?= esc($q['nama'] ?? $nip) ?></div>
                            <div style="font-size:11px;color:var(--text-muted);font-family:monospace;"><?= esc($nip) ?></div>
                            <?php if (! empty($q['jabatan'])): ?>
                                <div style="font-size:11px;color:var(--text-muted);max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?= esc($q['jabatan']) ?>"><?= esc($q['jabatan']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-custom <?= $isPppk ? 'badge-warning' : 'badge-info' ?>"><?= esc($statusPeg) ?></span>
                            <div style="font-size:11.5px;color:var(--text-primary);margin-top:3px;"><?= esc($q['masa_kerja_teks'] ?? '-') ?></div>
                            <?php if (! empty($q['tmt_awal']) && $q['tmt_awal'] !== '0000-00-00'): ?>
                                <div style="font-size:10.5px;color:var(--text-muted);">TMT: <?= esc($q['tmt_awal']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="font-weight:700;color:var(--text-primary);font-size:14px;"><?= $hakDasar ?></div>
                            <?php if ($ambilCBsr): ?>
                                <div class="rc-note-tag" style="background:rgba(239,68,68,0.16);color:#f87171;">Gugur (Cuti Besar)</div>
                            <?php elseif ($khususPppk > 0): ?>
                                <div class="rc-note-tag" style="background:rgba(245,158,11,0.16);color:#fbbf24;">&lt; 1 Thn</div>
                            <?php else: ?>
                                <div style="font-size:10.5px;color:var(--text-muted);">Plafon <?= (int) ($q['plafon_maks_akumulasi'] ?? 12) ?>h</div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="font-weight:700;color:<?= $carryTot > 0 ? 'var(--accent-light)' : 'var(--text-muted)' ?>;font-size:14px;">
                                <?= $carryTot > 0 ? '+' . $carryTot : '0' ?>
                            </div>
                            <?php if ($carryN1 > 0 || $carryN2 > 0): ?>
                                <div style="font-size:10.5px;color:var(--text-muted);">
                                    <?php if ($carryN1 > 0): ?>N-1: <?= $carryN1 ?><?php endif; ?>
                                    <?php if ($carryN1 > 0 && $carryN2 > 0): ?> · <?php endif; ?>
                                    <?php if ($carryN2 > 0): ?>N-2: <?= $carryN2 ?><?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($ditangguh): ?>
                                <div class="rc-note-tag">Ditangguhkan</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($cbCount > 0): ?>
                                <div style="font-weight:700;color:#14b8a6;margin-bottom:3px;">+<?= $cbCount ?> hari kerja</div>
                                <div>
                                    <?php foreach ($cbDetails as $cb): ?>
                                        <span class="rc-cb-chip" title="<?= esc($cb['keterangan_cuti_bersama'] . ' — Bertugas di Kode ' . $cb['kode_kegiatan'] . ': ' . $cb['nama_kegiatan']) ?>">
                                            <i class="fas fa-briefcase"></i> Kode <?= esc($cb['kode_kegiatan']) ?> · <?= esc($fmtTglPendek($cb['tanggal'])) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:12px;">0</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="font-weight:800;color:var(--text-primary);font-size:14.5px;"><?= $totalHak ?></div>
                            <?php if ($penyes !== 0): ?>
                                <div class="rc-note-tag" title="<?= esc($q['catatan_saldo'] ?: 'Penyesuaian manual Admin TU') ?>">
                                    Koreksi <?= $penyes > 0 ? '+' . $penyes : $penyes ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="font-weight:700;color:<?= $terpakai > 0 ? 'var(--warning)' : 'var(--text-muted)' ?>;font-size:14px;"><?= $terpakai ?></div>
                            <?php if (! empty($rincianThn)): ?>
                                <div style="font-size:10.5px;color:var(--text-muted);" title="<?= esc(implode('; ', array_map(static fn($x) => $x['tanggal_mulai'] . ' s.d. ' . $x['tanggal_selesai'] . ' (' . $x['hari_kerja'] . ' hk)', $rincianThn))) ?>">
                                    <?= count($rincianThn) ?>x pengajuan
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <span class="rc-sisa-pill <?= $sisaClass ?>"><?= $sisa ?></span>
                            <?php if ($khususPppk > 0): ?>
                                <div style="font-size:10.5px;color:var(--warning);margin-top:3px;" title="PPPK masa kerja < 1 tahun berhak maks. 6 hari kerja khusus alasan mendesak keluarga">
                                    Khusus Mendesak: <?= $sisaKhusus ?>/<?= $khususPppk ?>h
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (! empty($lainSum)): ?>
                                <?php foreach ($lainSum as $jnsLain => $infoLain): ?>
                                    <div style="margin-bottom:3px;">
                                        <span class="badge-custom badge-secondary" style="font-size:10.5px;">
                                            <?= esc($jnsLain) ?>: <?= (int) $infoLain['hari_kalender'] ?>h
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-size:12px;">—</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <div style="display:flex;gap:5px;justify-content:center;flex-wrap:wrap;">
                                <?php if ($canEdit): ?>
                                <button type="button" class="btn-warning-dark btn-sm-custom" title="Atur Carry-Over, Penangguhan, atau Penyesuaian Saldo" onclick="bukaModalAturSaldo(<?= $saldoJson ?>)">
                                    <i class="fas fa-sliders-h"></i> Saldo
                                </button>
                                <?php endif; ?>
                                <?php if (($role ?? '') === 'super_admin'): ?>
                                <a href="<?= base_url('surat-cuti/' . rawurlencode($nip)) ?>" class="btn-info-dark btn-sm-custom" title="Buat Paket Surat Cuti ASN">
                                    <i class="fas fa-file-word"></i> Surat
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="pg-empty" id="emptyRekapCuti" style="display:none;"><i class="fas fa-search"></i> Tidak ada pegawai yang sesuai filter.</div>
        </div>
    </div>
</div>

<?php if ($canEdit): ?>
<!-- MODAL ATUR SALDO CARRY-OVER & PENANGGUHAN -->
<div class="modal fade" id="modalAturSaldo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-sliders-h" style="color:var(--warning);margin-right:8px;"></i>Atur Saldo Carry-Over &amp; Penyesuaian (<?= $tahunAktif ?>)</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formAturSaldo" onsubmit="submitFormSaldo(event)">
                <div class="modal-body">
                    <input type="hidden" name="nip" id="saldoNip">
                    <input type="hidden" name="tahun" value="<?= $tahunAktif ?>">

                    <div class="pg-panel" style="margin-bottom:14px;padding:12px 14px;">
                        <div style="font-weight:700;color:var(--text-primary);font-size:14px;" id="saldoNamaPegawai">-</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px;" id="saldoMetaPegawai">-</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="form-label-dark">Sisa Tahun <?= $tahunAktif - 1 ?> (N-1)</label>
                            <input type="number" name="sisa_n1" id="saldoSisaN1" class="form-control-dark sm" min="0" max="24" placeholder="Otomatis / 0">
                            <small style="color:var(--text-muted);font-size:11px;">Maks. 6 hari (atau 12 hari jika PNS ditangguhkan).</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label-dark">Sisa Tahun <?= $tahunAktif - 2 ?> (N-2)</label>
                            <input type="number" name="sisa_n2" id="saldoSisaN2" class="form-control-dark sm" min="0" max="12" placeholder="0">
                            <small style="color:var(--text-muted);font-size:11px;">Diisi jika 2 tahun berturut-turut tidak mengambil cuti.</small>
                        </div>
                    </div>

                    <div class="form-group" id="wrapDitangguhkan">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:12.5px;color:var(--text-primary);">
                            <input type="checkbox" name="ditangguhkan_n1" id="saldoDitangguhkan" value="1" style="margin-top:3px;">
                            <span><strong>Penangguhan Dinas Tahun <?= $tahunAktif - 1 ?> (Khusus PNS)</strong><br>
                            <small style="color:var(--text-muted);">Cuti tahunan <?= $tahunAktif - 1 ?> ditangguhkan oleh PPK karena kepentingan dinas mendesak (sisa N-1 dapat dibawa penuh hingga 12 hari, total maks. 24 hari kerja).</small></span>
                        </label>
                    </div>

                    <div class="row">
                        <div class="col-md-5 form-group">
                            <label class="form-label-dark">Penyesuaian Manual (± Hari)</label>
                            <input type="number" name="penyesuaian_hari" id="saldoPenyesuaian" class="form-control-dark sm" min="-24" max="24" value="0">
                        </div>
                        <div class="col-md-7 form-group">
                            <label class="form-label-dark">Catatan / Dasar Penyesuaian</label>
                            <input type="text" name="catatan" id="saldoCatatan" class="form-control-dark sm" maxlength="255" placeholder="Contoh: Sisa cuti 2025 sesuai rekap TU">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-info-dark" data-dismiss="modal" style="background:transparent;border-color:var(--border);color:var(--text-secondary);">Batal</button>
                    <button type="submit" class="btn-primary-dark"><i class="fas fa-save"></i> Simpan Saldo</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- MODAL KALENDER LIBUR NASIONAL & CUTI BERSAMA -->
<div class="modal fade" id="modalKalenderLibur" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-calendar-alt" style="color:var(--warning);margin-right:8px;"></i>Kalender Libur Nasional &amp; Cuti Bersama ASN <?= $tahunAktif ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
                    <span class="badge-custom badge-danger"><i class="fas fa-flag"></i> Hari Libur Nasional: <?= $cntLiburNasional ?> tanggal</span>
                    <span class="badge-custom badge-info"><i class="fas fa-users"></i> Cuti Bersama ASN: <?= $cntCutiBersama ?> tanggal</span>
                    <span style="font-size:11.5px;color:var(--text-muted);align-self:center;">Tanggal bertipe <strong>Cuti Bersama</strong> dipakai otomatis untuk mendeteksi hak pengganti <strong>+1 hari</strong> dari SPT Kode &amp; SDM.</span>
                </div>

                <?php if ($canEdit): ?>
                <div class="pg-panel" style="margin-bottom:14px;">
                    <div class="pg-panel-title"><i class="fas fa-plus-circle"></i> Tambah / Perbarui Tanggal Kalender</div>
                    <form id="formTambahLibur" onsubmit="submitFormLibur(event)">
                        <div class="row" style="align-items:flex-end;">
                            <div class="col-md-3 form-group" style="margin-bottom:0;">
                                <label class="form-label-dark">Tanggal *</label>
                                <input type="date" name="tanggal" id="liburTanggal" class="form-control-dark sm" value="<?= $tahunAktif ?>-01-01" required>
                            </div>
                            <div class="col-md-3 form-group" style="margin-bottom:0;">
                                <label class="form-label-dark">Jenis *</label>
                                <select name="jenis" id="liburJenis" class="form-control-dark sm">
                                    <option value="libur_nasional">Libur Nasional</option>
                                    <option value="cuti_bersama">Cuti Bersama ASN</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group" style="margin-bottom:0;">
                                <label class="form-label-dark">Keterangan *</label>
                                <input type="text" name="keterangan" id="liburKeterangan" class="form-control-dark sm" placeholder="Contoh: Cuti Bersama Idulfitri..." required>
                            </div>
                            <div class="col-md-2 form-group" style="margin-bottom:0;">
                                <button type="submit" class="btn-success-dark" style="width:100%;justify-content:center;padding:8px 10px;"><i class="fas fa-save"></i> Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <div class="pg-scroll" style="max-height:360px;border:1px solid var(--border);border-radius:var(--radius-sm);">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th style="width:45px;text-align:center;">No</th>
                                <th style="width:130px;">Tanggal</th>
                                <th style="width:155px;">Kategori</th>
                                <th>Keterangan</th>
                                <?php if ($canEdit): ?><th style="width:60px;text-align:center;">Hapus</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($kalenderList)): ?>
                            <tr><td colspan="<?= $canEdit ? 5 : 4 ?>" class="pg-empty">Belum ada daftar tanggal libur / cuti bersama untuk tahun <?= $tahunAktif ?>.</td></tr>
                        <?php else: ?>
                            <?php foreach ($kalenderList as $idx => $kl):
                                $isCb = (($kl['jenis'] ?? '') === 'cuti_bersama');
                            ?>
                            <tr>
                                <td style="text-align:center;color:var(--text-muted);"><?= $idx + 1 ?></td>
                                <td style="font-family:monospace;color:var(--text-primary);font-weight:600;"><?= esc($kl['tanggal']) ?></td>
                                <td>
                                    <span class="badge-custom <?= $isCb ? 'badge-info' : 'badge-danger' ?>">
                                        <?= $isCb ? 'Cuti Bersama ASN' : 'Libur Nasional' ?>
                                    </span>
                                </td>
                                <td style="color:var(--text-secondary);"><?= esc($kl['keterangan']) ?></td>
                                <?php if ($canEdit): ?>
                                <td style="text-align:center;">
                                    <button type="button" class="btn-danger-dark btn-sm-custom" onclick="hapusTanggalLibur(<?= (int) $kl['id'] ?>, '<?= esc($kl['tanggal']) ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL KETENTUAN HAK CUTI ASN (BUKU SAKU BGTK LAMPUNG) -->
<div class="modal fade" id="modalKetentuanCuti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-book-open" style="color:var(--accent-light);margin-right:8px;"></i>Ringkasan Ketentuan Hak Cuti ASN (PNS &amp; PPPK) — BGTK Provinsi Lampung</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <p style="font-size:12.5px;color:var(--text-secondary);margin-bottom:12px;">
                    Acuan resmi: <strong>UU No. 20 Tahun 2023</strong>, <strong>PP No. 17 Tahun 2020</strong>, <strong>PP No. 49 Tahun 2018</strong>, <strong>PerBKN No. 24 Tahun 2017 &amp; No. 7 Tahun 2022</strong>, serta <strong>Keppres No. 42 Tahun 2025</strong> tentang Cuti Bersama ASN Tahun 2026.
                </p>
                <div class="pg-scroll">
                    <table class="rc-rule-table" style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="width:18%;">Jenis Cuti</th>
                                <th style="width:41%;">Ketentuan PNS</th>
                                <th style="width:41%;">Ketentuan PPPK</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>1. Cuti Tahunan</strong></td>
                                <td>
                                    • Masa kerja terus-menerus ≥ 1 tahun: <strong>12 hari kerja/tahun</strong>.<br>
                                    • Sisa N-1 dapat dibawa maks. <strong>6 hari kerja</strong> (total maks. <strong>18 hari</strong>).<br>
                                    • Tidak diambil ≥ 2 tahun berturut-turut (N-2 &amp; N-1) atau ditangguhkan dinas mendesak (maks. 1 tahun): total maks. <strong>24 hari kerja</strong>.<br>
                                    • Jika mengambil <strong>Cuti Besar</strong> pada tahun berjalan → hak Cuti Tahunan tahun tersebut <strong>gugur (0)</strong>.
                                </td>
                                <td>
                                    • Masa kerja terus-menerus ≥ 1 tahun: <strong>12 hari kerja/tahun</strong>.<br>
                                    • Masa kerja 1–2 tahun: maks. <strong>12 hari kerja</strong>.<br>
                                    • Masa kerja/kontrak <strong>&gt; 2 tahun</strong>: akumulasi maks. <strong>18 hari kerja</strong>.<br>
                                    • Masa kerja/kontrak <strong>&gt; 3 tahun</strong>: akumulasi maks. <strong>24 hari kerja</strong>.<br>
                                    • Masa kerja <strong>&lt; 1 tahun</strong>: 0 hari reguler, namun berhak maks. <strong>6 hari kerja</strong> khusus alasan mendesak keluarga (orang tua/pasangan/anak/saudara sakit keras atau meninggal, urus waris, perkawinan).
                                </td>
                            </tr>
                            <tr>
                                <td><strong>2. Cuti Besar</strong></td>
                                <td>Masa kerja ≥ 5 tahun terus-menerus, maks. <strong>3 bulan</strong> (menggugurkan Cuti Tahunan tahun berjalan).</td>
                                <td><strong>Tidak berlaku</strong> bagi PPPK.</td>
                            </tr>
                            <tr>
                                <td><strong>3. Cuti Sakit</strong></td>
                                <td>Maks. 1 tahun (dapat diperpanjang 6 bulan); 1 hari surat keterangan tertulis, &gt; 1 hari surat dokter; gugur kandungan 1,5 bulan. Tidak memotong Cuti Tahunan.</td>
                                <td>Sakit 1–14 hari dengan surat dokter; sakit berkepanjangan &gt; 14 hari dibatasi maks. <strong>1 bulan</strong>; gugur kandungan 1,5 bulan. Tidak memotong Cuti Tahunan.</td>
                            </tr>
                            <tr>
                                <td><strong>4. Cuti Melahirkan</strong></td>
                                <td>Anak ke-1 s.d. ke-3 sejak menjadi PNS, maks. <strong>3 bulan</strong>. Tidak memotong Cuti Tahunan.</td>
                                <td>Anak ke-1 s.d. ke-3 sejak menjadi PPPK, maks. <strong>3 bulan</strong>. Tidak memotong Cuti Tahunan.</td>
                            </tr>
                            <tr>
                                <td><strong>5. Cuti Alasan Penting (CAP)</strong></td>
                                <td>Keluarga inti sakit keras/meninggal, perkawinan, musibah, dll. Maks. <strong>1 bulan</strong>.</td>
                                <td><strong>Tidak berdiri terpisah</strong>; kebutuhan mendesak keluarga menggunakan Cuti Tahunan (atau kuota khusus 6 hari bila masa kerja &lt; 1 tahun).</td>
                            </tr>
                            <tr>
                                <td><strong>6. Cuti di Luar Tanggungan Negara (CLTN)</strong></td>
                                <td>Masa kerja ≥ 5 tahun terus-menerus, maks. <strong>3 tahun</strong> (+ perpanjangan 1 tahun), tanpa penghasilan.</td>
                                <td><strong>Tidak berlaku</strong> bagi PPPK.</td>
                            </tr>
                            <tr>
                                <td><strong>7. Cuti Bersama (Keppres)</strong></td>
                                <td colspan="2">
                                    <strong>Tidak mengurangi hak Cuti Tahunan</strong> (PNS maupun PPPK). Pegawai yang karena jabatannya tetap bertugas dinas saat Cuti Bersama (tercatat pada <strong>Kode &amp; SDM / SPT</strong>) secara otomatis mendapatkan tambahan hak Cuti Tahunan <strong>+1 hari kerja</strong> untuk setiap tanggal Cuti Bersama tersebut.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-primary-dark" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->include('penugasan/_partials/js_helpers') ?>
<script>
function terapkanFilterRekapCuti() {
    const q = (document.getElementById('inputCariRekapCuti')?.value || '').trim().toLowerCase();
    const f = document.getElementById('filterStatusCuti')?.value || 'all';
    let shown = 0;
    document.querySelectorAll('#tblRekapCuti tbody tr.rc-row').forEach(tr => {
        const matchQ = !q || (tr.dataset.search || '').includes(q);
        let matchF = true;
        if (f === 'PNS' || f === 'PPPK') matchF = (tr.dataset.status === f);
        else if (f === 'cb') matchF = (tr.dataset.hasCb === '1');
        else if (f === 'cuti_lain') matchF = (tr.dataset.hasLain === '1');
        const ok = matchQ && matchF;
        tr.style.display = ok ? '' : 'none';
        if (ok) shown++;
    });
    const emp = document.getElementById('emptyRekapCuti');
    if (emp) emp.style.display = shown ? 'none' : 'block';
}

document.getElementById('inputCariRekapCuti')?.addEventListener('input', terapkanFilterRekapCuti);
document.getElementById('filterStatusCuti')?.addEventListener('change', terapkanFilterRekapCuti);

<?php if ($canEdit): ?>
function bukaModalAturSaldo(info) {
    if (!info) return;
    document.getElementById('saldoNip').value = info.nip || '';
    document.getElementById('saldoNamaPegawai').textContent = `${info.nama || info.nip} (${info.nip || ''})`;
    document.getElementById('saldoMetaPegawai').textContent = `${info.status_pegawai || 'ASN'} · Masa kerja: ${info.masa_kerja_teks || '-'} · Plafon akumulasi: ${info.plafon_maks || 12} hari kerja`;
    document.getElementById('saldoSisaN1').value = info.sisa_n1 !== '' && info.sisa_n1 !== null ? info.sisa_n1 : '';
    document.getElementById('saldoSisaN2').value = info.sisa_n2 !== '' && info.sisa_n2 !== null ? info.sisa_n2 : '';
    document.getElementById('saldoDitangguhkan').checked = Number(info.ditangguhkan_n1) === 1;
    document.getElementById('saldoPenyesuaian').value = Number(info.penyesuaian_hari || 0);
    document.getElementById('saldoCatatan').value = info.catatan || '';

    const wrapTangguh = document.getElementById('wrapDitangguhkan');
    if (wrapTangguh) {
        const isPppk = String(info.status_pegawai || '').toUpperCase() === 'PPPK';
        wrapTangguh.style.display = isPppk ? 'none' : '';
        if (isPppk) document.getElementById('saldoDitangguhkan').checked = false;
    }

    $('#modalAturSaldo').modal('show');
}

function submitFormSaldo(e) {
    e.preventDefault();
    pgPost('<?= base_url('rekap-cuti/simpan-saldo') ?>', new FormData(e.target)).then(res => {
        if (res.status === 'ok') {
            pgToast(res.message || 'Saldo cuti diperbarui');
            $('#modalAturSaldo').modal('hide');
            setTimeout(() => location.reload(), 450);
        } else {
            pgToast(res.message || 'Gagal menyimpan saldo cuti', 'danger');
        }
    });
}

function submitFormLibur(e) {
    e.preventDefault();
    pgPost('<?= base_url('rekap-cuti/simpan-libur') ?>', new FormData(e.target)).then(res => {
        if (res.status === 'ok') {
            pgToast(res.message || 'Tanggal berhasil disimpan');
            setTimeout(() => location.reload(), 450);
        } else {
            pgToast(res.message || 'Gagal menyimpan tanggal', 'danger');
        }
    });
}

function hapusTanggalLibur(id, tanggal) {
    pgConfirm(`Tanggal ${tanggal} akan dihapus dari kalender Libur Nasional / Cuti Bersama. Sisa cuti pegawai akan dihitung ulang.`, {
        title: 'Hapus Tanggal Kalender',
        okText: 'Hapus',
        danger: true
    }).then(ok => {
        if (!ok) return;
        pgPost('<?= base_url('rekap-cuti/hapus-libur') ?>/' + Number(id)).then(res => {
            if (res.status === 'ok') {
                pgToast(res.message || 'Tanggal dihapus');
                setTimeout(() => location.reload(), 450);
            } else {
                pgToast(res.message || 'Gagal menghapus tanggal', 'danger');
            }
        });
    });
}
<?php endif; ?>
</script>
<?= $this->endSection() ?>
