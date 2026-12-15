<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$cntSpt = 0;
$cntSk  = 0;
foreach ($draftList as $row) {
    $isRowSk = (($row['jenis_dokumen'] ?? '') === 'sk') || (($row['model_format'] ?? '') === 'sk_keputusan');
    if ($isRowSk) {
        $cntSk++;
    } else {
        $cntSpt++;
    }
}

$jenisBadge = static function (array $row): string {
    $isSk = (($row['jenis_dokumen'] ?? '') === 'sk') || (($row['model_format'] ?? '') === 'sk_keputusan');
    if ($isSk) {
        return '<span class="badge px-2 py-1" style="background:rgba(245,158,11,0.18);color:#fbbf24;border:1px solid rgba(245,158,11,0.4);"><i class="fas fa-gavel mr-1"></i>SK</span>';
    }
    return '<span class="badge px-2 py-1" style="background:rgba(59,130,246,0.18);color:#60a5fa;border:1px solid rgba(59,130,246,0.4);"><i class="fas fa-file-signature mr-1"></i>SPT</span>';
};

$formatBadge = static function (string $fmt, bool $isSk = false): string {
    if ($isSk || $fmt === 'sk_keputusan') {
        return '<span class="badge badge-warning px-2 py-1 text-dark"><i class="fas fa-scroll mr-1"></i>Keputusan + Multi-Lampiran</span>';
    }
    return match ($fmt) {
        'perorangan'  => '<span class="badge badge-info px-2 py-1"><i class="fas fa-user mr-1"></i>Perorangan (Biodata)</span>',
        'tabel_seksi' => '<span class="badge badge-primary px-2 py-1"><i class="fas fa-layer-group mr-1"></i>Tabel Multi-Seksi</span>',
        'lampiran'    => '<span class="badge badge-warning px-2 py-1 text-dark"><i class="fas fa-paperclip mr-1"></i>Surat + Lampiran</span>',
        default       => '<span class="badge badge-success px-2 py-1"><i class="fas fa-map-marker-alt mr-1"></i>Tabel Dinas Luar / Lokasi</span>',
    };
};
?>

<style>
    .ds-hero {
        background: linear-gradient(135deg, rgba(99,102,241,0.16), rgba(37,99,235,0.08));
        border: 1px solid var(--border-accent);
        border-radius: var(--radius);
        padding: 20px 22px;
        margin-bottom: 16px;
    }
    .ds-spec-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 11px;
        border-radius: 999px;
        background: rgba(16,185,129,0.14);
        color: #10b981;
        border: 1px solid rgba(16,185,129,0.3);
    }
    .ds-section-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: var(--text-muted);
        margin: 4px 0 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ds-template-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }
    .ds-template-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 16px;
        text-decoration: none !important;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ds-template-card:hover {
        border-color: var(--accent);
        background: var(--bg-card-hover);
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }
    .ds-template-card.sk-card {
        border-left: 3px solid #f59e0b;
    }
    .ds-template-card.sk-card:hover {
        border-color: #f59e0b;
    }
    .ds-filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid var(--border);
        background: var(--bg-secondary);
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ds-filter-pill:hover {
        border-color: var(--accent);
        color: var(--text-primary);
    }
    .ds-filter-pill.active {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }
    .table-draft td {
        vertical-align: middle !important;
    }
</style>

<div class="ds-hero d-flex flex-wrap justify-content-between align-items-center" style="gap:16px;">
    <div style="max-width:760px;">
        <div class="d-flex align-items-center flex-wrap" style="gap:10px; margin-bottom:6px;">
            <h4 class="mb-0 font-weight-bold" style="color:var(--text-primary);">
                <i class="fas fa-file-word text-primary mr-2"></i>Penyusun Draft SPT &amp; Surat Keputusan (SK)
            </h4>
            <span class="ds-spec-pill"><i class="fas fa-check-double"></i> Tata Naskah Dinas &bull; Arial / Bookman 12 pt &bull; A4 (.docx)</span>
        </div>
        <p class="mb-0" style="font-size:13px; color:var(--text-secondary);">
            Susun <strong>Surat Tugas (SPT)</strong> maupun <strong>Keputusan Kepala BGTK (SK)</strong> lengkap dengan konsiderans <em>Menimbang</em>, bank regulasi <em>Mengingat</em>, diktum <em>MEMUTUSKAN</em>, multi-lampiran (Struktur Program JP, Jadwal Kegiatan, &amp; Tabel Panitia/Fasilitator/Peserta), serta unduhan langsung Microsoft Word <code>.docx</code>.
        </p>
    </div>
    <div class="d-flex flex-wrap" style="gap:8px;">
        <a href="<?= base_url('draft-surat/buat') ?>" class="btn btn-primary font-weight-bold px-3 py-2 shadow-sm">
            <i class="fas fa-plus-circle mr-1"></i> Buat Draft SPT
        </a>
        <a href="<?= base_url('draft-surat/buat-sk') ?>" class="btn btn-warning font-weight-bold px-3 py-2 shadow-sm text-dark">
            <i class="fas fa-gavel mr-1"></i> Buat Draft SK
        </a>
    </div>
</div>

<!-- PILIHAN TEMPLATE SPT -->
<div class="ds-section-label"><i class="fas fa-file-signature text-primary"></i> Template Cepat Surat Tugas (SPT)</div>
<div class="ds-template-grid">
    <a href="<?= base_url('draft-surat/buat?preset=lokus') ?>" class="ds-template-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-map-marker-alt text-success mr-1"></i> SPT Dinas Luar / Kab-Kota
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Tabel <code>No, Nama/NIP/Golongan, Jabatan, Kab/Kota (Lokasi)</code> dengan penggabungan lokasi sama otomatis.
            </p>
        </div>
        <span class="small font-weight-bold" style="color:var(--accent-light);">Mulai Buat SPT &rarr;</span>
    </a>

    <a href="<?= base_url('draft-surat/buat?preset=seksi') ?>" class="ds-template-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-layer-group text-primary mr-1"></i> SPT Kepanitiaan Multi-Seksi
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Tabel terpisah per kelompok <code>A. PANITIA</code>, <code>B. FASILITATOR</code>, dan <code>C. PESERTA</code>.
            </p>
        </div>
        <span class="small font-weight-bold" style="color:var(--accent-light);">Mulai Buat SPT &rarr;</span>
    </a>

    <a href="<?= base_url('draft-surat/buat?preset=perorangan') ?>" class="ds-template-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-user text-info mr-1"></i> SPT Tugas Perorangan
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Format biodata tanpa garis tabel (<code>nama, NIP, pangkat/golongan, jabatan, unit kerja</code>) untuk 1–3 pegawai.
            </p>
        </div>
        <span class="small font-weight-bold" style="color:var(--accent-light);">Mulai Buat SPT &rarr;</span>
    </a>

    <a href="<?= base_url('draft-surat/buat?preset=lampiran') ?>" class="ds-template-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-paperclip text-warning mr-1"></i> SPT + Halaman Lampiran
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Halaman 1 Surat Tugas ringkas diikuti halaman kedua <code>Lampiran Surat Tugas Kepala BGTK</code>.
            </p>
        </div>
        <span class="small font-weight-bold" style="color:var(--accent-light);">Mulai Buat SPT &rarr;</span>
    </a>
</div>

<!-- PILIHAN TEMPLATE SK -->
<div class="ds-section-label"><i class="fas fa-gavel text-warning"></i> Template Cepat Surat Keputusan (SK Kepala BGTK)</div>
<div class="ds-template-grid" style="margin-bottom:20px;">
    <a href="<?= base_url('draft-surat/buat-sk?preset=pelatihan') ?>" class="ds-template-card sk-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-chalkboard-teacher text-warning mr-1"></i> SK Penetapan Tim, Fasilitator &amp; Peserta Kegiatan
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Batang tubuh SK lengkap (<code>Menimbang</code>, <code>Mengingat</code>, <code>MEMUTUSKAN</code> 4 diktum DIPA/DPA) + <strong>Lampiran I</strong> (Struktur Program JP &amp; Jadwal) + <strong>Lampiran II</strong> (Tim, Fasilitator, Peserta).
            </p>
        </div>
        <span class="small font-weight-bold" style="color:#fbbf24;">Mulai Buat SK Pelatihan / OJT &rarr;</span>
    </a>

    <a href="<?= base_url('draft-surat/buat-sk?preset=tim') ?>" class="ds-template-card sk-card">
        <div>
            <div class="font-weight-bold mb-1" style="color:var(--text-primary); font-size:13.5px;">
                <i class="fas fa-users-cog text-warning mr-1"></i> SK Penetapan Tim Kerja / Kepanitiaan Internal
            </div>
            <p class="small mb-2" style="color:var(--text-muted);">
                Format SK ringkas dengan konsiderans standar UPT BGTK, diktum penetapan tim, dan <strong>1 Lampiran</strong> tabel susunan keanggotaan tim/panitia.
            </p>
        </div>
        <span class="small font-weight-bold" style="color:#fbbf24;">Mulai Buat SK Tim / Panitia &rarr;</span>
    </a>
</div>

<!-- TABEL ARSIP DRAFT SPT & SK -->
<div class="card" style="background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius);">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="background:transparent; border-bottom:1px solid var(--border); padding:14px 20px; gap:10px;">
        <div class="font-weight-bold" style="color:var(--text-primary); font-size:14.5px;">
            <i class="fas fa-folder-open text-info mr-2"></i>Daftar Draft Tersimpan (<?= count($draftList) ?>)
        </div>
        <div class="d-flex flex-wrap" style="gap:6px;">
            <button type="button" class="ds-filter-pill active" data-jenis="all" onclick="filterJenisDraft('all', this)">
                Semua (<?= count($draftList) ?>)
            </button>
            <button type="button" class="ds-filter-pill" data-jenis="spt" onclick="filterJenisDraft('spt', this)">
                <i class="fas fa-file-signature"></i> Draft SPT (<?= $cntSpt ?>)
            </button>
            <button type="button" class="ds-filter-pill" data-jenis="sk" onclick="filterJenisDraft('sk', this)">
                <i class="fas fa-gavel"></i> Draft SK (<?= $cntSk ?>)
            </button>
        </div>
    </div>
    <div class="card-body p-3">
        <?php if (empty($draftList)): ?>
            <div class="text-center py-5">
                <i class="fas fa-file-signature fa-3x mb-3" style="color:var(--text-muted); opacity:0.5;"></i>
                <h6 style="color:var(--text-primary);">Belum ada Draft SPT atau SK yang disimpan</h6>
                <p class="small mb-3" style="color:var(--text-muted);">
                    Pilih salah satu format template di atas atau klik tombol <strong>Buat Draft SPT</strong> / <strong>Buat Draft SK</strong> untuk mulai menyusun dari nol.
                </p>
                <div class="d-inline-flex" style="gap:8px;">
                    <a href="<?= base_url('draft-surat/buat') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-plus mr-1"></i> Buat Draft SPT
                    </a>
                    <a href="<?= base_url('draft-surat/buat-sk') ?>" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-gavel mr-1"></i> Buat Draft SK
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover auto-datatable table-draft mb-0" id="tblDaftarDraft" style="color:var(--text-primary);">
                    <thead>
                        <tr style="font-size:12px; text-transform:uppercase; color:var(--text-muted);">
                            <th style="width:45px;">No</th>
                            <th style="width:85px;">Jenis</th>
                            <th>Judul Draft</th>
                            <th>Nomor Naskah</th>
                            <th>Model Format</th>
                            <th class="text-center">SDM</th>
                            <th>Terakhir Diubah</th>
                            <th class="text-right" style="width:210px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($draftList as $idx => $d):
                            $isRowSk = (($d['jenis_dokumen'] ?? '') === 'sk') || (($d['model_format'] ?? '') === 'sk_keputusan');
                        ?>
                            <tr data-jenis="<?= $isRowSk ? 'sk' : 'spt' ?>">
                                <td><?= $idx + 1 ?></td>
                                <td><?= $jenisBadge($d) ?></td>
                                <td>
                                    <div class="font-weight-bold" style="font-size:13.5px;"><?= esc($d['judul_draft']) ?></div>
                                </td>
                                <td>
                                    <code style="font-size:12.5px; color:var(--accent-light);">
                                        <?= esc($d['nomor_surat'] ?: '(Belum diisi)') ?>
                                    </code>
                                </td>
                                <td><?= $formatBadge((string) ($d['model_format'] ?? 'tabel_lokus'), $isRowSk) ?></td>
                                <td class="text-center">
                                    <span class="badge badge-pill badge-dark px-2 py-1" style="font-size:12px; border:1px solid var(--border);">
                                        <?= (int) ($d['jumlah_petugas'] ?? 0) ?> org
                                    </span>
                                </td>
                                <td style="font-size:12.5px; color:var(--text-secondary);">
                                    <div><?= esc($d['updated_at'] ?? $d['created_at'] ?? '-') ?></div>
                                    <?php if (! empty($d['dibuat_oleh'])): ?>
                                        <small style="color:var(--text-muted);">oleh <?= esc($d['dibuat_oleh']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-right">
                                    <div class="d-inline-flex align-items-center" style="gap:5px;">
                                        <a href="<?= base_url('draft-surat/download/' . (int) $d['id_draft']) ?>"
                                           class="btn btn-sm btn-success" title="Download Word (.docx)">
                                            <i class="fas fa-file-word mr-1"></i>Word
                                        </a>
                                        <a href="<?= base_url('draft-surat/edit/' . (int) $d['id_draft']) ?>"
                                           class="btn btn-sm btn-primary" title="Edit Draft">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?= base_url('draft-surat/duplikat/' . (int) $d['id_draft']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-info" title="Duplikat Draft">
                                                <i class="fas fa-copy"></i>
                                            </button>
                                        </form>
                                        <form action="<?= base_url('draft-surat/hapus/' . (int) $d['id_draft']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger confirm-delete" title="Hapus Draft">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function filterJenisDraft(jenis, btn) {
    document.querySelectorAll('.ds-filter-pill').forEach(el => el.classList.toggle('active', el === btn));
    if (window.jQuery && $.fn.DataTable && $.fn.DataTable.isDataTable('#tblDaftarDraft')) {
        const dt = $('#tblDaftarDraft').DataTable();
        if (jenis === 'all') {
            dt.column(1).search('').draw();
        } else {
            dt.column(1).search('^' + jenis.toUpperCase() + '$', true, false).draw();
        }
        return;
    }
    document.querySelectorAll('#tblDaftarDraft tbody tr').forEach(tr => {
        tr.style.display = (jenis === 'all' || tr.dataset.jenis === jenis) ? '' : 'none';
    });
}
</script>
<?= $this->endSection() ?>
