<?php $this->extend('layouts/main') ?>
<?php $this->section('content') ?>

<?php
$oldJenis        = old('jenis_surat') ?: 'terlambat';
$oldNomorSurat   = (string) (old('nomor_surat') ?? '');
$oldTglKejadian  = old('tanggal_kejadian') ?: date('Y-m-d');
$oldPukul        = old('pukul') ?: '08:05';
$oldAlasan       = (string) (old('alasan') ?? '');
$oldTglSurat     = old('tanggal_surat') ?: date('Y-m-d');

$oldJam   = '08';
$oldMenit = '05';
if (preg_match('/^(\d{1,2})[:.](\d{2})/', (string) $oldPukul, $pm)) {
    $oldJam   = str_pad((string) min(23, max(0, (int) $pm[1])), 2, '0', STR_PAD_LEFT);
    $oldMenit = str_pad((string) min(59, max(0, (int) $pm[2])), 2, '0', STR_PAD_LEFT);
}
$oldPukulNorm = $oldJam . ':' . $oldMenit;

$pegNama     = (string) ($pegawai['nama'] ?? '-');
$pegNip      = (string) ($pegawai['nip'] ?? $nip);
$pegGolongan = (string) ($pegawai['golongan'] ?? '-');
$pegJabatan  = (string) ($pegawai['jabatan'] ?? '-');
?>

<style>
    .sk-layout-grid {
        display: grid;
        grid-template-columns: minmax(340px, 430px) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    @media (max-width: 992px) {
        .sk-layout-grid {
            grid-template-columns: 1fr;
        }
    }

    .sk-choice-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .sk-choice-card {
        position: relative;
        border: 1.5px solid var(--border);
        background: rgba(255,255,255,0.03);
        border-radius: var(--radius-sm);
        padding: 12px 14px;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0;
    }
    [data-theme="light"] .sk-choice-card {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .sk-choice-card:hover {
        border-color: var(--border-accent);
        background: rgba(99,102,241,0.06);
    }
    .sk-choice-card.active {
        border-color: var(--accent);
        background: rgba(99,102,241,0.13);
        box-shadow: 0 0 0 3px var(--accent-glow);
    }
    .sk-choice-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .sk-choice-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
        background: rgba(99,102,241,0.16);
        color: var(--accent-light);
    }
    .sk-choice-card.active .sk-choice-icon {
        background: var(--accent);
        color: #ffffff;
    }
    .sk-choice-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2px;
    }
    .sk-choice-desc {
        font-size: 11.5px;
        color: var(--text-muted);
        line-height: 1.35;
    }

    .sk-pill-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .sk-pill-option {
        flex: 1 1 140px;
        justify-content: center;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 8px;
        border: 1.5px solid var(--border);
        background: rgba(255,255,255,0.03);
        color: var(--text-secondary);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        margin: 0;
    }
    [data-theme="light"] .sk-pill-option {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    .sk-pill-option input[type="radio"] {
        display: none;
    }
    .sk-pill-option.active {
        border-color: var(--accent);
        background: var(--accent);
        color: #ffffff;
    }

    /* ── KANVAS KERTAS A4 WYSIWYG (IDENTIK MICROSOFT WORD) ── */
    .sk-preview-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 16px;
        background: var(--bg-secondary);
        border-bottom: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 8px;
    }
    [data-theme="light"] .sk-preview-topbar {
        background: #f8fafc;
    }
    .sk-zoom-bar {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .sk-zoom-btn {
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
    .sk-zoom-btn:hover {
        border-color: var(--accent);
        color: var(--accent-light);
    }
    .sk-preview-canvas {
        background: #334155;
        padding: 22px 16px;
        overflow: auto;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    [data-theme="light"] .sk-preview-canvas {
        background: #cbd5e1;
    }
    .sk-a4-viewport {
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }
    .sk-a4-scale {
        transform-origin: top left;
    }
    .sk-a4-sheet {
        width: 210mm;
        min-height: 297mm;
        background: #ffffff !important;
        color: #000000 !important;
        /* Margin sama persis dengan SuratKehadiranDocxGenerator: atas 1.0cm, kanan 2.0cm, bawah 1.75cm, kiri 2.0cm */
        padding: 1.0cm 2.0cm 1.75cm 2.0cm;
        box-sizing: border-box;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.42);
        font-family: "Times New Roman", Times, Georgia, serif !important;
        font-size: 12pt !important;
        line-height: 1.32 !important;
        position: relative;
    }
    .sk-a4-sheet,
    .sk-a4-sheet * {
        font-family: "Times New Roman", Times, Georgia, serif !important;
        font-size: 12pt !important;
        color: #000000 !important;
    }
    .sk-a4-sheet p {
        margin: 0;
    }
    .sk-a4-sheet table.sk-word-bio {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }
    .sk-a4-sheet table.sk-word-bio td {
        border: none !important;
        padding: 0.75pt 2pt 0.75pt 0;
        vertical-align: top;
        line-height: 1.25 !important;
        word-wrap: break-word;
    }
    .sk-a4-sheet table.sk-word-ttd {
        width: 100%;
        border-collapse: collapse;
        table-layout: fixed;
        margin: 0;
    }
    .sk-a4-sheet table.sk-word-ttd td {
        border: none !important;
        padding: 0 2pt 0 0;
        vertical-align: top;
        line-height: 1.25 !important;
    }
    .sk-a4-sheet table.sk-word-ttd p {
        line-height: 1.25 !important;
        min-height: 15pt;
    }
</style>

<?php if (! empty($pegawaiNavList)): ?>
<div class="card-dark" style="margin-bottom:18px;">
    <div class="card-body-dark" style="padding:14px 18px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:10px;">
            <span class="badge-custom badge-primary"><i class="fas fa-users-cog"></i> Mode Super Admin</span>
            <span style="font-size:13px;color:var(--text-secondary);">Pilih pegawai untuk dibuatkan surat pernyataan kehadiran:</span>
        </div>
        <div style="min-width:280px;flex:0 1 380px;">
            <select class="form-control-dark" onchange="if(this.value) window.location.href='<?= base_url('surat-kehadiran') ?>/' + encodeURIComponent(this.value);" style="padding:8px 12px;font-size:13px;">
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

<div class="sk-layout-grid">
    <!-- KOLOM KIRI: FORM INPUT RINGKAS -->
    <div class="card-dark">
        <div class="card-header-dark">
            <h6><i class="fas fa-file-signature header-icon"></i> Buat Surat Pernyataan Kehadiran</h6>
            <?php if ($isPtp): ?>
            <span class="badge-custom badge-primary"><i class="fas fa-user-tie"></i> Template JF PTP</span>
            <?php else: ?>
            <span class="badge-custom badge-info"><i class="fas fa-user-check"></i> Template Pelaksana / Non-PTP</span>
            <?php endif; ?>
        </div>

        <div class="card-body-dark">
            <!-- Ringkasan Pegawai & Atasan Langsung Otomatis -->
            <div style="background:var(--bg-secondary);border:1px solid var(--border);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;">
                <div style="margin-bottom:8px;">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:2px;">Data Pegawai</div>
                    <div style="font-size:14px;font-weight:700;color:var(--text-primary);"><?= esc($pegNama) ?></div>
                    <div style="font-size:12px;color:var(--text-secondary);margin-top:1px;">NIP: <span style="font-family:monospace;"><?= esc($pegNip) ?></span> &middot; <?= esc($pegJabatan) ?></div>
                </div>
                <div style="border-top:1px solid var(--border);padding-top:8px;">
                    <div style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--text-muted);margin-bottom:2px;">Atasan Langsung Otomatis</div>
                    <div style="font-size:13px;font-weight:700;color:var(--accent-light);"><?= esc($atasan['nama']) ?></div>
                    <div style="font-size:11.5px;color:var(--text-muted);"><?= esc($atasan['jabatan']) ?></div>
                </div>
            </div>

            <form method="POST" action="<?= base_url('surat-kehadiran/download/' . urlencode($nip)) ?>" id="formSuratKehadiran">
                <?= csrf_field() ?>

                <!-- 1. Pilih Jenis Surat -->
                <div class="form-group">
                    <label class="form-label-dark">1. Pilih Jenis Surat Pernyataan</label>
                    <div class="sk-choice-grid">
                        <label class="sk-choice-card <?= $oldJenis === 'terlambat' ? 'active' : '' ?>" id="cardJenisTerlambat">
                            <input type="radio" name="jenis_surat" value="terlambat" <?= $oldJenis === 'terlambat' ? 'checked' : '' ?>>
                            <div class="sk-choice-icon"><i class="fas fa-user-clock"></i></div>
                            <div>
                                <div class="sk-choice-title">Terlambat Hadir</div>
                                <div class="sk-choice-desc">Bagi pegawai yang hadir melewati jam masuk kerja.</div>
                            </div>
                        </label>

                        <label class="sk-choice-card <?= $oldJenis === 'lupa_absen' ? 'active' : '' ?>" id="cardJenisLupa">
                            <input type="radio" name="jenis_surat" value="lupa_absen" <?= $oldJenis === 'lupa_absen' ? 'checked' : '' ?>>
                            <div class="sk-choice-icon"><i class="fas fa-fingerprint"></i></div>
                            <div>
                                <div class="sk-choice-title">Lupa Mengisi Daftar Hadir</div>
                                <div class="sk-choice-desc">Bagi pegawai yang lupa presensi pulang atau datang.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Nomor Surat (Opsional) -->
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label-dark">Nomor Surat <span style="color:var(--text-muted);font-weight:400;">(Opsional)</span></label>
                    <input type="text" name="nomor_surat" id="inpNomorSurat" class="form-control-dark" maxlength="120" value="<?= esc($oldNomorSurat, 'attr') ?>" placeholder="Contoh: 0425 atau 0425/B7.12/KP.16/<?= date('Y') ?>">
                    <div style="font-size:11px;color:var(--text-muted);margin-top:5px;">Ketik nomor urut saja (otomatis dilengkapi <code>/B7.12/KP.16/Tahun</code>) atau nomor lengkap. Kosongkan jika belum ada nomor.</div>
                </div>

                <!-- 3. Tanggal & Jam Kejadian -->
                <div class="grid grid-2" style="gap:12px;">
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label-dark" id="lblTanggalKejadian">Tanggal Terlambat Hadir <span style="color:var(--danger);">*</span></label>
                        <input type="date" name="tanggal_kejadian" id="inpTanggalKejadian" class="form-control-dark" value="<?= esc($oldTglKejadian, 'attr') ?>" required>
                        <div id="infoHariKejadian" style="font-size:11.5px;color:var(--accent-light);margin-top:5px;font-weight:600;"></div>
                    </div>

                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label-dark" id="lblPukul">Pukul Hadir Terlambat (WIB) <span style="color:var(--danger);">*</span></label>
                        <input type="hidden" name="pukul" id="inpPukul" value="<?= esc($oldPukulNorm, 'attr') ?>">
                        <div style="display:flex;align-items:center;gap:6px;">
                            <select id="selJam" class="form-control-dark" style="flex:1;min-width:60px;text-align:center;font-weight:700;padding-left:6px;padding-right:6px;" aria-label="Jam (00 sampai 23)">
                                <?php for ($h = 0; $h <= 23; $h++):
                                    $hh = str_pad((string) $h, 2, '0', STR_PAD_LEFT);
                                ?>
                                <option value="<?= $hh ?>" <?= $hh === $oldJam ? 'selected' : '' ?>><?= $hh ?></option>
                                <?php endfor; ?>
                            </select>
                            <span style="font-weight:700;font-size:16px;color:var(--text-primary);">.</span>
                            <select id="selMenit" class="form-control-dark" style="flex:1;min-width:60px;text-align:center;font-weight:700;padding-left:6px;padding-right:6px;" aria-label="Menit (00 sampai 59)">
                                <?php for ($m = 0; $m <= 59; $m++):
                                    $mm = str_pad((string) $m, 2, '0', STR_PAD_LEFT);
                                ?>
                                <option value="<?= $mm ?>" <?= $mm === $oldMenit ? 'selected' : '' ?>><?= $mm ?></option>
                                <?php endfor; ?>
                            </select>
                            <span style="font-size:12.5px;font-weight:700;color:var(--text-secondary);white-space:nowrap;">WIB</span>
                        </div>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:5px;">Format 24 jam (00.00&ndash;23.59 WIB), tanpa AM/PM.</div>
                    </div>
                </div>

                <!-- 4. Alasan Keterlambatan (Opsional, Khusus Terlambat Hadir) -->
                <div class="form-group" id="boxAlasan" style="display:<?= $oldJenis === 'terlambat' ? 'block' : 'none' ?>;">
                    <label class="form-label-dark">Alasan Keterlambatan <span style="color:var(--text-muted);font-weight:400;">(Opsional)</span></label>
                    <input type="text" name="alasan" id="inpAlasan" class="form-control-dark" maxlength="220" value="<?= esc($oldAlasan, 'attr') ?>" placeholder="Contoh: Kendaraan mengalami kendala ban bocor dalam perjalanan ke kantor">
                    <div style="font-size:11.5px;color:var(--text-muted);margin-top:5px;">Kosongkan bila ingin mengisi alasan secara manual di Microsoft Word.</div>
                </div>

                <!-- 5. Tanggal Surat -->
                <div class="form-group">
                    <label class="form-label-dark">Tanggal Penandatanganan Surat</label>
                    <input type="date" name="tanggal_surat" id="inpTanggalSurat" class="form-control-dark" value="<?= esc($oldTglSurat, 'attr') ?>" required>
                </div>

                <button type="submit" class="btn-primary-dark" style="width:100%;justify-content:center;padding:12px 20px;font-size:14px;margin-top:6px;">
                    <i class="fas fa-file-word"></i> Download File Word (.docx)
                </button>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: KANVAS KERTAS A4 WYSIWYG (IDENTIK MICROSOFT WORD) -->
    <div class="card-dark" style="margin-bottom:0;">
        <div class="sk-preview-topbar">
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <h6 style="margin:0;font-weight:700;font-size:14px;color:var(--text-primary);display:flex;align-items:center;gap:7px;">
                    <i class="fas fa-file-word" style="color:var(--accent);"></i> Live Preview Kertas A4
                </h6>
                <span class="badge-custom badge-secondary">Times New Roman &middot; 12 pt &middot; 1 Halaman A4</span>
            </div>
            <div class="sk-zoom-bar">
                <button type="button" class="sk-zoom-btn" id="btnZoomOut" title="Perkecil"><i class="fas fa-minus"></i></button>
                <span id="lblZoomPct" style="font-size:11.5px;font-weight:700;color:var(--text-secondary);min-width:42px;text-align:center;">100%</span>
                <button type="button" class="sk-zoom-btn" id="btnZoomIn" title="Perbesar"><i class="fas fa-plus"></i></button>
                <button type="button" class="sk-zoom-btn" id="btnZoomFit" title="Sesuaikan Lebar Layar">Fit</button>
            </div>
        </div>

        <div class="sk-preview-canvas" id="skPreviewCanvas">
            <div class="sk-a4-viewport" id="skA4Viewport">
                <div class="sk-a4-scale" id="skA4Scale">
                    <div class="sk-a4-sheet" id="skA4Sheet">
                        <?php if (is_file(FCPATH . 'assets/img/kop_bgtk_lampung.png')): ?>
                        <p style="text-align:center;line-height:1;margin:0;">
                            <img src="<?= base_url('assets/img/kop_bgtk_lampung.png') ?>" alt="Kop BGTK Provinsi Lampung" style="width:100%;height:auto;aspect-ratio:723/103;display:block;margin:0 auto;">
                        </p>
                        <?php endif; ?>

                        <!-- Judul & Nomor Surat (sama persis dengan SuratKehadiranDocxGenerator) -->
                        <p style="text-align:center;font-weight:bold;margin-top:7pt;margin-bottom:0;line-height:1.25;">SURAT PERNYATAAN ATASAN LANGSUNG</p>
                        <p style="text-align:center;font-weight:bold;margin:0;line-height:1.25;" id="prevSubJudul">BAGI PEGAWAI YANG TERLAMBAT HADIR</p>
                        <p style="text-align:center;font-weight:normal;margin-top:0;margin-bottom:9pt;line-height:1.25;white-space:pre;" id="prevBarisNomor">NOMOR :         /B7.12/KP.16/<?= date('Y') ?></p>

                        <!-- Blok Atasan Langsung -->
                        <p style="text-align:justify;margin:0 0 4pt 0;">Yang bertanda tangan dibawah ini :</p>
                        <table class="sk-word-bio">
                            <colgroup>
                                <col style="width:32.16%;">
                                <col style="width:2.28%;">
                                <col style="width:65.56%;">
                            </colgroup>
                            <tbody>
                                <tr><td>Nama</td><td>:</td><td><?= esc($atasan['nama']) ?></td></tr>
                                <tr><td>NIP</td><td>:</td><td><?= esc($atasan['nip']) ?></td></tr>
                                <tr><td>Pangkat/Golongan Ruang</td><td>:</td><td><?= esc($atasan['pangkat']) ?></td></tr>
                                <tr><td>Jabatan</td><td>:</td><td><?= esc($atasan['jabatan']) ?></td></tr>
                            </tbody>
                        </table>

                        <!-- Blok Pegawai -->
                        <p style="text-align:justify;margin:7pt 0 4pt 0;">menyatakan dengan sesungguhnya bahwa pegawai dibawah ini :</p>
                        <table class="sk-word-bio">
                            <colgroup>
                                <col style="width:32.16%;">
                                <col style="width:2.28%;">
                                <col style="width:65.56%;">
                            </colgroup>
                            <tbody>
                                <tr><td>Nama</td><td>:</td><td><?= esc($pegNama) ?></td></tr>
                                <tr><td>NIP</td><td>:</td><td><?= esc($pegNip) ?></td></tr>
                                <tr><td>Pangkat/Gol</td><td>:</td><td><?= esc($pegGolongan) ?></td></tr>
                                <tr><td>Jabatan</td><td>:</td><td><?= esc($pegJabatan) ?></td></tr>
                            </tbody>
                        </table>

                        <!-- Kalimat Inti Kejadian -->
                        <p style="text-align:justify;margin-top:0.75pt;margin-bottom:0.75pt;line-height:1.25 !important;" id="prevKalimatInti"></p>
                        <table class="sk-word-bio" id="prevAlasanTable" style="margin-bottom:7pt;">
                            <colgroup>
                                <col style="width:32.16%;">
                                <col style="width:2.28%;">
                                <col style="width:65.56%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td>Dengan alasan</td>
                                    <td>:</td>
                                    <td id="prevAlasanVal" style="word-break:break-word;"></td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Pernyataan Disiplin & Penutup -->
                        <p style="text-align:justify;margin:0 0 7pt 0;">Surat pernyataan ini saya buat dengan sesungguhnya dengan mengingat sumpah jabatan, dan apabila dikemudian hari, isi pernyataan ini tidak benar, yang mengakibatkan kerugian terhadap Negara, maka saya bersedia menanggung kerugian tersebut dan dikenakan sanksi sesuai Peraturan Pemerintah Nomor 53 Tahun 2010 tentang Disiplin Pegawai Negeri Sipil.</p>

                        <p style="text-align:justify;margin:0 0 8pt 0;">Demikian untuk dipergunakan sebagaimana mestinya :</p>

                        <!-- Blok Tanda Tangan 2 Kolom (8 baris sejajar persis dengan tabel Word) -->
                        <table class="sk-word-ttd">
                            <colgroup>
                                <col style="width:53.95%;">
                                <col style="width:46.05%;">
                            </colgroup>
                            <tbody>
                                <tr>
                                    <td>
                                        <p>&nbsp;</p>
                                        <p>Mengetahui,</p>
                                        <p><?= esc($atasan['label_ttd']) ?></p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p><?= esc($atasan['nama']) ?></p>
                                        <p><?= $atasan['nip'] !== '' ? ('NIP.' . esc($atasan['nip'])) : '&nbsp;' ?></p>
                                    </td>
                                    <td>
                                        <p>Bandar Lampung, <span id="prevTglSurat"></span></p>
                                        <p>&nbsp;</p>
                                        <p>Hormat Saya,</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p>&nbsp;</p>
                                        <p><?= esc($pegNama) ?></p>
                                        <p><?= $pegNip !== '' ? ('NIP.' . esc($pegNip)) : '&nbsp;' ?></p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- Tembusan -->
                        <p style="text-align:justify;margin:12pt 0 0 0;">Tembusan:</p>
                        <p style="text-align:justify;margin:0;">Kasubbag Umum BGTK Provinsi Lampung</p>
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
    var HARI_INDO  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var BULAN_INDO = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    var cardTerlambat = document.getElementById('cardJenisTerlambat');
    var cardLupa      = document.getElementById('cardJenisLupa');
    var boxAlasan     = document.getElementById('boxAlasan');

    var lblTgl        = document.getElementById('lblTanggalKejadian');
    var lblPukul      = document.getElementById('lblPukul');
    var inpNomorSurat = document.getElementById('inpNomorSurat');
    var inpTgl        = document.getElementById('inpTanggalKejadian');
    var inpPukul      = document.getElementById('inpPukul');
    var selJam        = document.getElementById('selJam');
    var selMenit      = document.getElementById('selMenit');
    var inpAlasan     = document.getElementById('inpAlasan');
    var inpTglSurat   = document.getElementById('inpTanggalSurat');
    var infoHari      = document.getElementById('infoHariKejadian');

    var prevSubJudul    = document.getElementById('prevSubJudul');
    var prevBarisNomor  = document.getElementById('prevBarisNomor');
    var prevInti        = document.getElementById('prevKalimatInti');
    var prevAlasanTable = document.getElementById('prevAlasanTable');
    var prevAlasanVal   = document.getElementById('prevAlasanVal');
    var prevTglSurat    = document.getElementById('prevTglSurat');

    var canvasEl      = document.getElementById('skPreviewCanvas');
    var viewportEl    = document.getElementById('skA4Viewport');
    var scaleEl       = document.getElementById('skA4Scale');
    var sheetEl       = document.getElementById('skA4Sheet');
    var lblZoomPct    = document.getElementById('lblZoomPct');
    var btnZoomIn     = document.getElementById('btnZoomIn');
    var btnZoomOut    = document.getElementById('btnZoomOut');
    var btnZoomFit    = document.getElementById('btnZoomFit');

    var pukulTouched  = false;
    var currentZoom   = 1;
    var autoFitMode   = true;

    function parseYmd(ymd) {
        if (!ymd) return null;
        var parts = ymd.split('-');
        if (parts.length !== 3) return null;
        var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
        return isNaN(d.getTime()) ? null : d;
    }

    function fmtTglIndo(ymd) {
        var d = parseYmd(ymd);
        if (!d) return '....................';
        return d.getDate() + ' ' + BULAN_INDO[d.getMonth()] + ' ' + d.getFullYear();
    }

    function fmtHariIndo(ymd) {
        var d = parseYmd(ymd);
        return d ? HARI_INDO[d.getDay()] : '............';
    }

    function fmtPukulWib(val) {
        if (!val) return '........';
        return val.slice(0, 5).replace(':', '.');
    }

    function fmtBarisNomor(rawNomor, tahun) {
        var clean = String(rawNomor || '').trim().replace(/^(?:nomor|no\.?)\s*:?\s*/i, '').trim();
        if (!clean) {
            return 'NOMOR :         /B7.12/KP.16/' + tahun;
        }
        if (clean.indexOf('/') === -1) {
            return 'NOMOR : ' + clean + '/B7.12/KP.16/' + tahun;
        }
        return 'NOMOR : ' + clean;
    }

    function getJenis() {
        var checked = document.querySelector('input[name="jenis_surat"]:checked');
        return checked ? checked.value : 'terlambat';
    }

    function applyZoom(z) {
        if (!sheetEl || !scaleEl || !viewportEl) return;
        currentZoom = Math.max(0.35, Math.min(1.35, z));
        scaleEl.style.transform = 'scale(' + currentZoom.toFixed(4) + ')';
        var rawW = sheetEl.offsetWidth || 794;
        var rawH = sheetEl.offsetHeight || 1123;
        viewportEl.style.width  = Math.ceil(rawW * currentZoom) + 'px';
        viewportEl.style.height = Math.ceil(rawH * currentZoom) + 'px';
        if (lblZoomPct) {
            lblZoomPct.textContent = Math.round(currentZoom * 100) + '%';
        }
    }

    function fitToCanvas() {
        if (!canvasEl || !sheetEl) return;
        var availW = canvasEl.clientWidth - 36;
        var rawW   = sheetEl.offsetWidth || 794;
        if (availW <= 120 || rawW <= 0) return;
        var fitZ = Math.min(1, availW / rawW);
        applyZoom(fitZ);
    }

    function syncPreview() {
        var jenis = getJenis();
        var tgl   = inpTgl ? inpTgl.value : '';
        var hari  = fmtHariIndo(tgl);
        var tglId = fmtTglIndo(tgl);
        var dObj  = parseYmd(tgl);
        var tahun = dObj ? String(dObj.getFullYear()) : String(new Date().getFullYear());
        var pukul = fmtPukulWib(inpPukul ? inpPukul.value : '');

        if (cardTerlambat) cardTerlambat.classList.toggle('active', jenis === 'terlambat');
        if (cardLupa)      cardLupa.classList.toggle('active', jenis === 'lupa_absen');

        if (boxAlasan)     boxAlasan.style.display     = (jenis === 'terlambat') ? 'block' : 'none';

        if (lblTgl) {
            lblTgl.innerHTML = (jenis === 'lupa_absen' ? 'Tanggal Lupa Daftar Hadir' : 'Tanggal Terlambat Hadir') + ' <span style="color:var(--danger);">*</span>';
        }
        if (lblPukul) {
            var labelJam = (jenis === 'lupa_absen') ? 'Pukul Kejadian (WIB)' : 'Pukul Hadir Terlambat (WIB)';
            lblPukul.innerHTML = labelJam + ' <span style="color:var(--danger);">*</span>';
        }
        if (infoHari) {
            infoHari.textContent = (dObj ? ('Hari: ' + hari + ', ' + tglId) : '');
        }
        if (prevBarisNomor) {
            prevBarisNomor.textContent = fmtBarisNomor(inpNomorSurat ? inpNomorSurat.value : '', tahun);
        }
        if (prevSubJudul) {
            prevSubJudul.textContent = (jenis === 'lupa_absen')
                ? 'BAGI PEGAWAI YANG LUPA MENGISI DAFTAR HADIR'
                : 'BAGI PEGAWAI YANG TERLAMBAT HADIR';
        }

        if (jenis === 'lupa_absen') {
            if (prevInti) {
                prevInti.style.marginBottom = '7pt';
                prevInti.textContent = 'Pada hari ' + hari + ' tanggal ' + tglId + ' benar benar (pulang / datang) pada pukul ' + pukul + ' WIB';
            }
            if (prevAlasanTable) {
                prevAlasanTable.style.display = 'none';
            }
            if (prevAlasanVal) {
                prevAlasanVal.textContent = '';
            }
        } else {
            if (prevInti) {
                prevInti.style.marginBottom = '0.75pt';
                prevInti.textContent = 'Pada hari ' + hari + ' tanggal ' + tglId + ' terlambat hadir pada pukul ' + pukul + ' WIB';
            }
            if (prevAlasanTable) {
                prevAlasanTable.style.display = 'table';
            }
            if (prevAlasanVal) {
                var alasanVal = inpAlasan ? inpAlasan.value.trim() : '';
                prevAlasanVal.textContent = alasanVal !== ''
                    ? alasanVal
                    : '................................................................................';
            }
        }

        if (prevTglSurat && inpTglSurat) {
            prevTglSurat.textContent = fmtTglIndo(inpTglSurat.value);
        }

        if (autoFitMode) {
            fitToCanvas();
        } else {
            applyZoom(currentZoom);
        }
    }

    if (btnZoomIn) {
        btnZoomIn.addEventListener('click', function () {
            autoFitMode = false;
            applyZoom(currentZoom + 0.1);
        });
    }
    if (btnZoomOut) {
        btnZoomOut.addEventListener('click', function () {
            autoFitMode = false;
            applyZoom(currentZoom - 0.1);
        });
    }
    if (btnZoomFit) {
        btnZoomFit.addEventListener('click', function () {
            autoFitMode = true;
            fitToCanvas();
        });
    }
    window.addEventListener('resize', function () {
        if (autoFitMode) fitToCanvas();
    });

    function setPukulParts(hhmm) {
        if (!hhmm || !inpPukul) return;
        var m = String(hhmm).match(/^(\d{1,2})[:.](\d{2})/);
        if (!m) return;
        var hh = ('0' + Math.min(23, Math.max(0, parseInt(m[1], 10)))).slice(-2);
        var mm = ('0' + Math.min(59, Math.max(0, parseInt(m[2], 10)))).slice(-2);
        if (selJam) selJam.value = hh;
        if (selMenit) selMenit.value = mm;
        inpPukul.value = hh + ':' + mm;
    }

    function syncHiddenPukul() {
        if (!inpPukul || !selJam || !selMenit) return;
        inpPukul.value = selJam.value + ':' + selMenit.value;
    }

    document.querySelectorAll('input[name="jenis_surat"]').forEach(function (r) {
        r.addEventListener('change', function () {
            if (!pukulTouched && inpPukul) {
                setPukulParts(getJenis() === 'lupa_absen' ? '16:00' : '08:05');
            }
            syncPreview();
        });
    });

    [selJam, selMenit].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', function () {
            pukulTouched = true;
            syncHiddenPukul();
            syncPreview();
        });
    });
    [inpNomorSurat, inpTgl, inpAlasan, inpTglSurat].forEach(function (el) {
        if (el) el.addEventListener('input', syncPreview);
        if (el) el.addEventListener('change', syncPreview);
    });

    if (sheetEl) {
        var kopImg = sheetEl.querySelector('img');
        if (kopImg && !kopImg.complete) {
            kopImg.addEventListener('load', function () {
                if (autoFitMode) fitToCanvas();
                else applyZoom(currentZoom);
            });
        }
    }

    syncPreview();
})();
</script>
<?php $this->endSection() ?>
