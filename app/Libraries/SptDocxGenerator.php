<?php

namespace App\Libraries;

use RuntimeException;
use ZipArchive;

/**
 * Generator Dokumen Microsoft Word (.docx) Murni (Native OOXML)
 * Sesuai Kaidah Tata Naskah Dinas Kemendikdasmen & BGTK Provinsi Lampung
 * Mendukung pilihan huruf Arial / Bookman Old Style (12 pt), margin kustom,
 * 2 s.d. 5 kolom tabel dinamis, dan penyematan gambar tanda tangan (TTD).
 */
class SptDocxGenerator
{
    private const FONT_SIZE_HALF_PT = 24; // 12 pt = 24 half-points

    // Ukuran Kertas A4 dalam twips (1 cm = 567 twips): 21.0 cm x 29.7 cm
    private const PAGE_W_TWIPS = 11906;
    private const PAGE_H_TWIPS = 16838;
    private const TWIPS_PER_CM = 567;
    private const EMU_PER_CM   = 360000;

    // Rasio dimensi asli kop_bgtk_lampung.png (723 x 103 px)
    private const KOP_ASPECT_H_OVER_W = 103 / 723;

    private string $fontName = 'Arial';
    private int $marginTopTwips    = 794;  // 1.4 cm
    private int $marginBottomTwips = 1134; // 2.0 cm
    private int $marginLeftTwips   = 1247; // 2.2 cm
    private int $marginRightTwips  = 1134; // 2.0 cm
    private int $contentWTwips     = 9525; // ~16.80 cm
    private int $kopCxEmu          = 6048000;
    private int $kopCyEmu          = 861621;

    private bool $hasTtdImg = false;
    private int $ttdCxEmu   = 0;
    private int $ttdCyEmu   = 0;
    private int $drawingIdSeq = 0;

    /**
     * Buat file .docx di path sementara dan kembalikan binary string-nya.
     */
    public function generate(array $payload): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive belum aktif di server.');
        }

        $this->configureLayout($payload);
        $this->drawingIdSeq = 0;

        $kopPath   = FCPATH . 'assets/img/kop_bgtk_lampung.png';
        $hasKopImg = ! empty($payload['pakai_kop'] ?? true) && is_file($kopPath);

        $ttdParsed = $this->decodeTtdImage($payload);
        $this->hasTtdImg = ($ttdParsed !== null);
        if ($ttdParsed !== null) {
            $this->ttdCxEmu = $ttdParsed['cx_emu'];
            $this->ttdCyEmu = $ttdParsed['cy_emu'];
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'spt_bgtk_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk dokumen Word.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal menginisialisasi arsip DOCX.');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->buildDocumentRelsXml($hasKopImg, $this->hasTtdImg));
        $zip->addFromString('word/styles.xml', $this->buildStylesXml());
        $zip->addFromString('word/settings.xml', $this->buildSettingsXml());

        if ($hasKopImg) {
            $zip->addFile($kopPath, 'word/media/kop_bgtk_lampung.png');
        }
        if ($ttdParsed !== null) {
            $zip->addFromString('word/media/ttd_pejabat.png', $ttdParsed['png_bytes']);
        }

        $zip->addFromString('word/document.xml', $this->buildDocumentXml($payload, $hasKopImg));
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }

    private function configureLayout(array $p): void
    {
        $rawFont = trim((string) ($p['font_family'] ?? 'Arial'));
        $this->fontName = (stripos($rawFont, 'bookman') !== false) ? 'Bookman Old Style' : 'Arial';

        $topCm    = $this->clampMargin($p['margin_top']    ?? 1.4, 1.4);
        $bottomCm = $this->clampMargin($p['margin_bottom'] ?? 2.0, 2.0);
        $leftCm   = $this->clampMargin($p['margin_left']   ?? 2.2, 2.2);
        $rightCm  = $this->clampMargin($p['margin_right']  ?? 2.0, 2.0);

        $this->marginTopTwips    = (int) round($topCm * self::TWIPS_PER_CM);
        $this->marginBottomTwips = (int) round($bottomCm * self::TWIPS_PER_CM);
        $this->marginLeftTwips   = (int) round($leftCm * self::TWIPS_PER_CM);
        $this->marginRightTwips  = (int) round($rightCm * self::TWIPS_PER_CM);
        $this->contentWTwips     = max(3400, self::PAGE_W_TWIPS - $this->marginLeftTwips - $this->marginRightTwips);

        $contentWidthCm = max(6.0, 21.0 - $leftCm - $rightCm);
        $this->kopCxEmu = (int) round($contentWidthCm * self::EMU_PER_CM);
        $this->kopCyEmu = (int) round($this->kopCxEmu * self::KOP_ASPECT_H_OVER_W);
    }

    private function clampMargin($val, float $default): float
    {
        if (! is_numeric($val)) {
            return $default;
        }
        return max(0.5, min(5.0, (float) $val));
    }

    /**
     * Validasi & konversi data URI gambar tanda tangan menjadi PNG murni + ukuran EMU proporsional.
     */
    private function decodeTtdImage(array $p): ?array
    {
        $dataUri = trim((string) ($p['ttd_data_uri'] ?? ''));
        if ($dataUri === '') {
            return null;
        }

        if (! preg_match('#^data:image/(png|jpe?g|webp);base64,([A-Za-z0-9+/=\s]+)$#i', $dataUri, $m)) {
            return null;
        }

        $raw = base64_decode(preg_replace('/\s+/', '', $m[2]) ?? '', true);
        if (! is_string($raw) || $raw === '' || strlen($raw) > 3 * 1024 * 1024) {
            return null;
        }

        $info = @getimagesizefromstring($raw);
        if (! is_array($info) || ($info[0] ?? 0) < 1 || ($info[1] ?? 0) < 1) {
            return null;
        }

        $imgW = (int) $info[0];
        $imgH = (int) $info[1];
        $mime = strtolower((string) ($info['mime'] ?? ''));

        $pngBytes = $raw;
        if ($mime !== 'image/png') {
            if (! function_exists('imagecreatefromstring')) {
                return null;
            }
            $im = @imagecreatefromstring($raw);
            if ($im === false) {
                return null;
            }
            imagealphablending($im, false);
            imagesavealpha($im, true);
            ob_start();
            imagepng($im);
            $converted = ob_get_clean();
            imagedestroy($im);
            if (! is_string($converted) || $converted === '') {
                return null;
            }
            $pngBytes = $converted;
        }

        $heightCm = is_numeric($p['ttd_height_cm'] ?? null)
            ? max(1.0, min(4.0, (float) $p['ttd_height_cm']))
            : 1.8;

        $cyEmu = (int) round($heightCm * self::EMU_PER_CM);
        $cxEmu = (int) round($cyEmu * ($imgW / max(1, $imgH)));

        // Batasi lebar maksimum tanda tangan (~4.5 cm) agar tidak keluar area tanda tangan
        $maxCxEmu = (int) round(4.5 * self::EMU_PER_CM);
        if ($cxEmu > $maxCxEmu) {
            $scale = $maxCxEmu / $cxEmu;
            $cxEmu = $maxCxEmu;
            $cyEmu = (int) round($cyEmu * $scale);
        }

        return [
            'png_bytes' => $pngBytes,
            'cx_emu'    => max(100000, $cxEmu),
            'cy_emu'    => max(100000, $cyEmu),
        ];
    }

    private function nextDrawingId(): int
    {
        $this->drawingIdSeq++;
        return $this->drawingIdSeq;
    }

    private function resolveJumlahKolom(array $p): int
    {
        if (isset($p['jumlah_kolom']) && is_numeric($p['jumlah_kolom'])) {
            return max(2, min(5, (int) $p['jumlah_kolom']));
        }
        if (! empty($p['tampil_kolom_tanggal'])) {
            return 5;
        }
        return 4;
    }

    /**
     * Hitung lebar kolom tabel (dalam twips) secara dinamis mengikuti lebar area cetak (2 s.d. 5 kolom).
     */
    private function computeColumnWidths(int $jumlahKolom): array
    {
        $ratios = match ($jumlahKolom) {
            2       => [0.085, 0.915],
            3       => [0.070, 0.530, 0.400],
            5       => [0.065, 0.350, 0.205, 0.225, 0.155],
            default => [0.070, 0.400, 0.260, 0.270],
        };

        $cols = [];
        $used = 0;
        $last = count($ratios) - 1;
        foreach ($ratios as $idx => $r) {
            if ($idx === $last) {
                $cols[] = max(400, $this->contentWTwips - $used);
            } else {
                $w = (int) round($this->contentWTwips * $r);
                $cols[] = $w;
                $used += $w;
            }
        }
        return $cols;
    }

    private function escXml(?string $text): string
    {
        $clean = (string) ($text ?? '');
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean) ?? '';
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function rPr(bool $bold = false, bool $italic = false, bool $underline = false, int $sizeHalfPt = self::FONT_SIZE_HALF_PT): string
    {
        $f = $this->escXml($this->fontName);
        $xml = '<w:rPr>'
            . '<w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:eastAsia="' . $f . '" w:cs="' . $f . '"/>';
        if ($bold) {
            $xml .= '<w:b/><w:bCs/>';
        }
        if ($italic) {
            $xml .= '<w:i/><w:iCs/>';
        }
        if ($underline) {
            $xml .= '<w:u w:val="single"/>';
        }
        $xml .= '<w:sz w:val="' . $sizeHalfPt . '"/><w:szCs w:val="' . $sizeHalfPt . '"/>'
            . '<w:lang w:val="id-ID"/>'
            . '</w:rPr>';

        return $xml;
    }

    /**
     * Buat satu run teks (mendukung multi-line dengan <w:br/>).
     */
    private function run(?string $text, bool $bold = false, bool $italic = false, bool $underline = false): string
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) ($text ?? '')) ?: [''];
        $rPr = $this->rPr($bold, $italic, $underline);
        $xml = '<w:r>' . $rPr;
        foreach ($lines as $idx => $line) {
            if ($idx > 0) {
                $xml .= '<w:br/>';
            }
            $xml .= '<w:t xml:space="preserve">' . $this->escXml($line) . '</w:t>';
        }
        $xml .= '</w:r>';

        return $xml;
    }

    /**
     * Buat paragraf standar dengan kontrol perataan, spasi, indentasi, dan keepNext.
     */
    private function paragraph(
        string $runsXml,
        string $align = 'left',
        int $before = 0,
        int $after = 80,
        int $line = 276,
        int $indentLeft = 0,
        bool $keepNext = false,
        bool $keepLines = true
    ): string {
        $pPr = '<w:pPr>';
        if ($keepNext) {
            $pPr .= '<w:keepNext/>';
        }
        if ($keepLines) {
            $pPr .= '<w:keepLines/>';
        }
        $pPr .= '<w:spacing w:before="' . $before . '" w:after="' . $after . '" w:line="' . $line . '" w:lineRule="auto"/>';
        if ($indentLeft > 0) {
            $pPr .= '<w:ind w:left="' . $indentLeft . '"/>';
        }
        $pPr .= '<w:jc w:val="' . $align . '"/>';
        $pPr .= $this->rPr(false);
        $pPr .= '</w:pPr>';

        return '<w:p>' . $pPr . $runsXml . '</w:p>';
    }

    private function buildDocumentXml(array $p, bool $hasKopImg): string
    {
        $pakaiKop    = ! isset($p['pakai_kop']) || ! empty($p['pakai_kop']);
        $modelFormat = (string) ($p['model_format'] ?? 'tabel_lokus');
        $gayaIsi     = (string) ($p['gaya_isi'] ?? 'blok');

        $body = '';

        // 1. KOP SURAT BGTK PROVINSI LAMPUNG (Halaman Pertama)
        if ($pakaiKop) {
            if ($hasKopImg) {
                $body .= $this->buildKopImageParagraph();
            } else {
                $body .= $this->buildKopFallbackText();
            }
        }

        // 2. JUDUL NASKAH & NOMOR SURAT (Center, 12 pt)
        $body .= $this->paragraph(
            $this->run('SURAT TUGAS', true),
            'center',
            120,
            20,
            240,
            0,
            true
        );

        $nomorRaw = trim((string) ($p['nomor_surat'] ?? ''));
        if ($nomorRaw === '') {
            $nomorTampil = 'Nomor                                       ';
        } elseif (stripos($nomorRaw, 'nomor') === 0) {
            $nomorTampil = $nomorRaw;
        } else {
            $nomorTampil = 'Nomor ' . $nomorRaw;
        }
        $body .= $this->paragraph(
            $this->run($nomorTampil, false),
            'center',
            0,
            200,
            240,
            0,
            true
        );

        // 3. KALIMAT PEMBUKA PENUGASAN
        $gayaPembuka = (string) ($p['gaya_pembuka'] ?? 'langsung');
        $kalimatPembuka = trim((string) ($p['kalimat_pembuka'] ?? 'Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung menugasi:'));
        if ($gayaPembuka === 'menugaskan') {
            $body .= $this->paragraph($this->run('MENUGASKAN:', true), 'center', 40, 140, 240, 0, true);
            $body .= $this->paragraph($this->run('Kepada :', false), 'left', 0, 100, 240, 0, true);
        } else {
            $body .= $this->paragraph($this->run($kalimatPembuka, false), 'both', 0, 120, 276, 0, true);
        }

        // 5. DAFTAR PEGAWAI YANG DITUGASKAN
        $seksiList = $this->normalizeSections($p);
        $allEmployees = $this->flattenSections($seksiList);

        if ($modelFormat === 'lampiran') {
            $teksTerlampir = trim((string) ($p['teks_kepada_lampiran'] ?? 'Pegawai yang namanya tercantum dalam lampiran surat tugas ini,'));
            $body .= $this->paragraph($this->run($teksTerlampir, false), 'both', 0, 140, 276);
        } elseif ($modelFormat === 'perorangan') {
            $body .= $this->buildPeroranganTable($allEmployees);
            $body .= $this->paragraph('', 'left', 0, 80, 240);
        } elseif ($modelFormat === 'tabel_seksi') {
            $body .= $this->buildSeksiTables($seksiList, $p);
        } else {
            $subjudul = trim((string) ($p['subjudul_tabel'] ?? ''));
            if ($subjudul !== '') {
                $body .= $this->paragraph($this->run($subjudul, true), 'left', 40, 60, 240, 0, true);
            }
            $body .= $this->buildLokusTable($allEmployees, $p);
            $body .= $this->paragraph('', 'left', 0, 100, 240);
        }

        // 6. URAIAN TUJUAN, WAKTU, DAN TEMPAT KEGIATAN
        $body .= $this->buildUraianTugasXml($p, $gayaIsi);

        // 7. KALIMAT PENUTUP BAKU
        $penutup = trim((string) ($p['kalimat_penutup'] ?? 'Surat tugas ini dibuat untuk dilaksanakan dengan penuh tanggung jawab dan yang bersangkutan diharapkan membuat laporan.'));
        if ($penutup !== '') {
            $body .= $this->paragraph($this->run($penutup, false), 'both', 120, 180, 276);
        }

        // 8. BLOK TANDA TANGAN & TEMBUSAN
        $body .= $this->buildSignatureAndTembusanXml($p, true);

        // 9. HALAMAN LAMPIRAN (Jika model_format === 'lampiran')
        if ($modelFormat === 'lampiran') {
            $body .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
            $body .= $this->buildLampiranHeaderXml($p, $nomorRaw);

            $judulLampiran = trim((string) ($p['judul_lampiran'] ?? $p['subjudul_tabel'] ?? ''));
            if ($judulLampiran !== '') {
                $body .= $this->paragraph($this->run($judulLampiran, true), 'center', 80, 140, 260, 0, true);
            }

            $jenisTabelLampiran = (string) ($p['jenis_tabel_lampiran'] ?? 'tabel_seksi');
            if ($jenisTabelLampiran === 'tabel_lokus') {
                $body .= $this->buildLokusTable($allEmployees, $p);
            } else {
                $body .= $this->buildSeksiTables($seksiList, $p);
            }

            $body .= $this->paragraph('', 'left', 0, 160, 240);
            $body .= $this->buildSignatureAndTembusanXml($p, false);
        }

        // Section Properties (Kertas A4 & Margin Dinamis)
        $sectPr = '<w:sectPr>'
            . '<w:pgSz w:w="' . self::PAGE_W_TWIPS . '" w:h="' . self::PAGE_H_TWIPS . '"/>'
            . '<w:pgMar w:top="' . $this->marginTopTwips . '" w:right="' . $this->marginRightTwips . '" w:bottom="' . $this->marginBottomTwips . '" w:left="' . $this->marginLeftTwips . '" w:header="709" w:footer="709" w:gutter="0"/>'
            . '</w:sectPr>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"'
            . ' xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"'
            . ' xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"'
            . ' xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<w:body>' . $body . $sectPr . '</w:body>'
            . '</w:document>';
    }

    private function buildInlineImageDrawingXml(string $relId, int $cxEmu, int $cyEmu, string $name): string
    {
        $docId = $this->nextDrawingId();
        $safeName = $this->escXml($name);

        return '<w:r>' . $this->rPr() . '<w:drawing>'
            . '<wp:inline distT="0" distB="0" distL="0" distR="0">'
            . '<wp:extent cx="' . $cxEmu . '" cy="' . $cyEmu . '"/>'
            . '<wp:effectExtent l="0" t="0" r="0" b="0"/>'
            . '<wp:docPr id="' . $docId . '" name="' . $safeName . '"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">'
            . '<a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:nvPicPr><pic:cNvPr id="' . $docId . '" name="' . $safeName . '"/><pic:cNvPicPr/></pic:nvPicPr>'
            . '<pic:blipFill><a:blip r:embed="' . $relId . '"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>'
            . '<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cxEmu . '" cy="' . $cyEmu . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr>'
            . '</pic:pic></a:graphicData></a:graphic>'
            . '</wp:inline></w:drawing></w:r>';
    }

    private function buildKopImageParagraph(): string
    {
        $drawing = $this->buildInlineImageDrawingXml('rIdKopImg', $this->kopCxEmu, $this->kopCyEmu, 'kop_bgtk_lampung.png');
        return $this->paragraph($drawing, 'center', 0, 140, 240, 0, true);
    }

    private function buildKopFallbackText(): string
    {
        $xml = $this->paragraph($this->run('KEMENTERIAN PENDIDIKAN DASAR DAN MENENGAH', true), 'center', 0, 20, 240, 0, true);
        $xml .= $this->paragraph($this->run('BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG', true), 'center', 0, 20, 240, 0, true);
        $xml .= $this->paragraph($this->run('Jalan Cut Meutia No. 23, Telukbetung Utara, Bandar Lampung 35214 | Telp. (0721) 485828', false), 'center', 0, 140, 240, 0, true);
        return $xml;
    }

    /**
     * Format Perorangan (1 - 3 Pegawai, tanpa tabel bergaris).
     */
    private function buildPeroranganTable(array $employees): string
    {
        if (empty($employees)) {
            $employees = [['nama' => '-', 'nip' => '-', 'golongan' => '-', 'jabatan' => '-']];
        }

        $multi  = count($employees) > 1;
        $wNo    = $multi ? 420 : 0;
        $wLabel = 2200;
        $wColon = 240;
        $wVal   = max(1500, $this->contentWTwips - $wNo - $wLabel - $wColon);

        $rowsXml = '';
        foreach ($employees as $idx => $emp) {
            $unitKerja = trim((string) ($emp['instansi'] ?? '')) ?: 'BGTK Provinsi Lampung';
            $fields = [
                ['nama',             (string) ($emp['nama'] ?? '-')],
                ['NIP',              (string) ($emp['nip'] ?? '-')],
                ['pangkat/golongan', (string) ($emp['golongan'] ?? '-')],
                ['jabatan',          (string) ($emp['jabatan'] ?? '-')],
                ['unit kerja',       $unitKerja],
            ];
            foreach ($fields as $fIdx => [$fLabel, $fVal]) {
                if (trim($fVal) === '') {
                    $fVal = '-';
                }
                $after = ($fIdx === count($fields) - 1) ? 100 : 20;
                $noTxt = ($multi && $fIdx === 0) ? (($idx + 1) . '.') : '';
                $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
                if ($multi) {
                    $rowsXml .= $this->borderlessCell($wNo, $this->paragraph($this->run($noTxt), 'left', 0, $after, 250));
                }
                $rowsXml .= $this->borderlessCell($wLabel, $this->paragraph($this->run($fLabel), 'left', 0, $after, 250));
                $rowsXml .= $this->borderlessCell($wColon, $this->paragraph($this->run(':'), 'center', 0, $after, 250));
                $rowsXml .= $this->borderlessCell($wVal, $this->paragraph($this->run($fVal, $fIdx === 0), 'left', 0, $after, 250));
                $rowsXml .= '</w:tr>';
            }
        }

        $grid = '<w:tblGrid>'
            . ($multi ? '<w:gridCol w:w="' . $wNo . '"/>' : '')
            . '<w:gridCol w:w="' . $wLabel . '"/>'
            . '<w:gridCol w:w="' . $wColon . '"/>'
            . '<w:gridCol w:w="' . $wVal . '"/>'
            . '</w:tblGrid>';

        return $this->wrapBorderlessTable($grid, $rowsXml);
    }

    /**
     * Format Tabel Dinas Luar / Lokasi (2 s.d. 5 kolom dinamis, dengan dukungan vMerge Lokasi & Kolom ke-5).
     */
    private function buildLokusTable(array $employees, array $p): string
    {
        if (empty($employees)) {
            $employees = [['nama' => '-', 'nip' => '', 'golongan' => '', 'jabatan' => '-', 'lokasi' => '-', 'tanggal' => '', 'kolom5' => '-']];
        }

        $jumlahKolom = $this->resolveJumlahKolom($p);
        $mergeLokasi = ! isset($p['merge_lokasi']) || ! empty($p['merge_lokasi']);
        $showNipGol  = ! isset($p['tampil_nip_golongan']) || ! empty($p['tampil_nip_golongan']);

        $lblNo    = trim((string) ($p['header_no'] ?? 'No')) ?: 'No';
        $lblNama  = trim((string) ($p['header_nama'] ?? 'Nama/NIP/Golongan')) ?: 'Nama/NIP/Golongan';
        $lblJab   = trim((string) ($p['header_jabatan'] ?? 'Jabatan')) ?: 'Jabatan';
        $lblLokus = trim((string) ($p['header_lokasi'] ?? 'Kab/Kota (Lokasi)')) ?: 'Kab/Kota (Lokasi)';
        $lblKol5  = trim((string) ($p['header_tanggal'] ?? $p['header_kolom5'] ?? 'Tanggal Kegiatan')) ?: 'Tanggal Kegiatan';

        $allHeads = [$lblNo, $lblNama, $lblJab, $lblLokus, $lblKol5];
        $heads    = array_slice($allHeads, 0, $jumlahKolom);
        $cols     = $this->computeColumnWidths($jumlahKolom);

        $rowsXml = $this->buildHeaderRowXml($cols, $heads);

        $getCol5 = static function (array $emp): string {
            $t = trim((string) ($emp['tanggal'] ?? ''));
            return $t !== '' ? $t : trim((string) ($emp['kolom5'] ?? ''));
        };

        $n = count($employees);
        for ($i = 0; $i < $n; $i++) {
            $emp = $employees[$i];
            $curLok  = trim((string) ($emp['lokasi'] ?? ''));
            $curKol5 = $getCol5($emp);
            $prevLok  = ($i > 0) ? trim((string) ($employees[$i - 1]['lokasi'] ?? '')) : null;
            $prevKol5 = ($i > 0) ? $getCol5($employees[$i - 1]) : null;

            $lokMergeState = null;
            if ($jumlahKolom >= 4 && $mergeLokasi && $curLok !== '') {
                if ($i > 0 && $curLok === $prevLok) {
                    $lokMergeState = 'continue';
                } else {
                    $nextLok = ($i + 1 < $n) ? trim((string) ($employees[$i + 1]['lokasi'] ?? '')) : null;
                    if ($nextLok === $curLok) {
                        $lokMergeState = 'restart';
                    }
                }
            }

            $kol5MergeState = null;
            if ($jumlahKolom >= 5 && $mergeLokasi && $curKol5 !== '') {
                if ($i > 0 && $curKol5 === $prevKol5 && $curLok === $prevLok) {
                    $kol5MergeState = 'continue';
                } else {
                    $nextLok  = ($i + 1 < $n) ? trim((string) ($employees[$i + 1]['lokasi'] ?? '')) : null;
                    $nextKol5 = ($i + 1 < $n) ? $getCol5($employees[$i + 1]) : null;
                    if ($nextKol5 === $curKol5 && $nextLok === $curLok) {
                        $kol5MergeState = 'restart';
                    }
                }
            }

            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run((string) ($i + 1)), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[1], $this->buildEmployeeIdentityParagraphs($emp, $showNipGol), 'center');

            if ($jumlahKolom >= 3) {
                $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run((string) ($emp['jabatan'] ?? '')), 'left', 20, 20, 240), 'center');
            }
            if ($jumlahKolom >= 4) {
                $rowsXml .= $this->borderedCell(
                    $cols[3],
                    ($lokMergeState === 'continue') ? $this->paragraph('', 'center', 0, 0, 240) : $this->paragraph($this->run($curLok), 'center', 20, 20, 240),
                    'center',
                    null,
                    $lokMergeState
                );
            }
            if ($jumlahKolom >= 5) {
                $rowsXml .= $this->borderedCell(
                    $cols[4],
                    ($kol5MergeState === 'continue') ? $this->paragraph('', 'center', 0, 0, 240) : $this->paragraph($this->run($curKol5), 'center', 20, 20, 240),
                    'center',
                    null,
                    $kol5MergeState
                );
            }

            $rowsXml .= '</w:tr>';
        }

        return $this->wrapBorderedTable($cols, $rowsXml);
    }

    /**
     * Format Tabel Multi-Seksi (2 s.d. 5 kolom dinamis: A. PANITIA, B. FASILITATOR, C. PESERTA, dst.)
     */
    private function buildSeksiTables(array $seksiList, array $p): string
    {
        $jumlahKolom    = $this->resolveJumlahKolom($p);
        $lblNo          = trim((string) ($p['header_no'] ?? 'No')) ?: 'No';
        $lblNama        = trim((string) ($p['header_nama'] ?? 'Nama')) ?: 'Nama';
        $lblJab         = trim((string) ($p['header_jabatan'] ?? 'Jabatan')) ?: 'Jabatan';
        $lblKet         = trim((string) ($p['header_keterangan'] ?? 'Keterangan')) ?: 'Keterangan';
        $lblKol5        = trim((string) ($p['header_kolom5'] ?? $p['header_tanggal'] ?? 'Keterangan 2')) ?: 'Keterangan 2';
        $showNipGol     = ! isset($p['tampil_nip_golongan']) || ! empty($p['tampil_nip_golongan']);
        $showJudulSeksi = ! isset($p['selalu_tampil_judul_seksi']) || ! empty($p['selalu_tampil_judul_seksi']);

        $cols = $this->computeColumnWidths($jumlahKolom);

        $filledSeksi = array_values(array_filter($seksiList, static fn(array $s): bool => ! empty($s['items'])));
        if (empty($filledSeksi)) {
            $firstJudul = trim((string) ($seksiList[0]['judul_seksi'] ?? ''));
            $xml = '';
            if ($showJudulSeksi && $firstJudul !== '') {
                $xml .= $this->paragraph($this->run($firstJudul, true), 'left', 40, 60, 240, 0, true);
            }
            $heads = array_slice([$lblNo, $lblNama, $lblJab, $lblKet, $lblKol5], 0, $jumlahKolom);
            $rowsXml = $this->buildHeaderRowXml($cols, $heads);
            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            for ($c = 0; $c < $jumlahKolom; $c++) {
                $val = ($c === 0) ? '1' : '-';
                $al  = ($c === 1 || $c === 2) ? 'left' : 'center';
                $rowsXml .= $this->borderedCell($cols[$c], $this->paragraph($this->run($val), $al, 20, 20, 240), 'center');
            }
            $rowsXml .= '</w:tr>';
            $xml .= $this->wrapBorderedTable($cols, $rowsXml);
            $xml .= $this->paragraph('', 'left', 0, 80, 240);
            return $xml;
        }

        $xml = '';
        foreach ($filledSeksi as $sIdx => $sec) {
            $judulSeksi = trim((string) ($sec['judul_seksi'] ?? ''));
            if ($showJudulSeksi && $judulSeksi !== '') {
                $xml .= $this->paragraph($this->run($judulSeksi, true), 'left', ($sIdx === 0 ? 40 : 140), 60, 240, 0, true);
            }

            $items = $sec['items'] ?? [];
            $secColJab = trim((string) ($sec['kolom_jabatan'] ?? '')) ?: $lblJab;
            $secColKet = trim((string) ($sec['kolom_keterangan'] ?? '')) ?: $lblKet;
            $heads = array_slice([$lblNo, $lblNama, $secColJab, $secColKet, $lblKol5], 0, $jumlahKolom);
            $rowsXml = $this->buildHeaderRowXml($cols, $heads);

            foreach ($items as $idx => $emp) {
                $jabVal = trim((string) ($emp['jabatan'] ?? ''));
                if ($jabVal === '') {
                    $jabVal = trim((string) ($emp['instansi'] ?? ''));
                }
                $ketVal = trim((string) ($emp['peran'] ?? ''));
                if ($ketVal === '') {
                    $ketVal = trim((string) ($emp['lokasi'] ?? ''));
                }
                $kol5Val = trim((string) ($emp['kolom5'] ?? ''));
                if ($kol5Val === '') {
                    $kol5Val = trim((string) ($emp['tanggal'] ?? ''));
                }

                $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
                $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run((string) ($idx + 1)), 'center', 20, 20, 240), 'center');
                $rowsXml .= $this->borderedCell($cols[1], $this->buildEmployeeIdentityParagraphs($emp, $showNipGol), 'center');
                if ($jumlahKolom >= 3) {
                    $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($jabVal), 'left', 20, 20, 240), 'center');
                }
                if ($jumlahKolom >= 4) {
                    $rowsXml .= $this->borderedCell($cols[3], $this->paragraph($this->run($ketVal), 'center', 20, 20, 240), 'center');
                }
                if ($jumlahKolom >= 5) {
                    $rowsXml .= $this->borderedCell($cols[4], $this->paragraph($this->run($kol5Val), 'center', 20, 20, 240), 'center');
                }
                $rowsXml .= '</w:tr>';
            }

            $xml .= $this->wrapBorderedTable($cols, $rowsXml);
            $xml .= $this->paragraph('', 'left', 0, 80, 240);
        }

        return $xml;
    }

    /**
     * Render Nama, NIP, dan Pangkat/Golongan dalam 1 sel tabel secara rapi (12 pt).
     */
    private function buildEmployeeIdentityParagraphs(array $emp, bool $showNipGol = true): string
    {
        $nama = trim((string) ($emp['nama'] ?? '-'));
        $nip  = trim((string) ($emp['nip'] ?? ''));
        $gol  = trim((string) ($emp['golongan'] ?? ''));

        $lines = [$nama];
        if ($showNipGol) {
            if ($nip !== '' && $nip !== '-') {
                $lines[] = (stripos($nip, 'NIP') === 0) ? $nip : ('NIP ' . $nip);
            }
            if ($gol !== '' && $gol !== '-') {
                $lines[] = $gol;
            }
        }

        return $this->paragraph($this->run(implode("\n", $lines)), 'left', 20, 20, 250);
    }

    /**
     * Uraian tugas & rincian pelaksanaan (Gaya Blok Titik Dua atau Gaya Naratif).
     */
    private function buildUraianTugasXml(array $p, string $gayaIsi): string
    {
        $uraian      = trim((string) ($p['uraian_tugas'] ?? ''));
        $hariTanggal = trim((string) ($p['hari_tanggal'] ?? ''));
        $pukul       = trim((string) ($p['pukul'] ?? ''));
        $pembukaan   = trim((string) ($p['pembukaan'] ?? ''));
        $tempat      = trim((string) ($p['tempat_kegiatan'] ?? ''));
        $alamat      = trim((string) ($p['alamat_kegiatan'] ?? ''));

        if ($gayaIsi === 'naratif') {
            $narasi = $uraian;
            if ($narasi === '') {
                $tempatFull = $tempat . ($alamat !== '' ? (', ' . $alamat) : '');
                $narasi = 'untuk melaksanakan tugas yang dilaksanakan pada '
                    . ($hariTanggal !== '' ? $hariTanggal : 'jadwal sebagaimana tersebut di atas')
                    . ($pukul !== '' ? (', pukul ' . $pukul) : '')
                    . ($tempatFull !== '' ? (' di ' . $tempatFull) : '')
                    . '.';
            }
            return $this->paragraph($this->run($narasi, false), 'both', 60, 80, 276);
        }

        $pengantar = $uraian !== '' ? $uraian : 'untuk melaksanakan kegiatan yang akan dilaksanakan pada:';
        $xml = $this->paragraph($this->run($pengantar, false), 'both', 60, 80, 276, 0, true);

        $tempatGabung = $tempat;
        if ($alamat !== '') {
            $tempatGabung = ($tempat !== '') ? ($tempat . "\n" . $alamat) : $alamat;
        }

        $detailRows = [];
        if ($hariTanggal !== '') {
            $detailRows[] = ['hari, tanggal', $hariTanggal];
        }
        if ($pembukaan !== '') {
            $detailRows[] = ['pembukaan', $pembukaan];
        }
        if ($pukul !== '') {
            $detailRows[] = ['pukul', $pukul];
        }
        if ($tempatGabung !== '') {
            $detailRows[] = ['tempat', $tempatGabung];
        }

        if (! empty($detailRows)) {
            $wIndent = 450;
            $wLbl    = 1900;
            $wCol    = 240;
            $wVal    = max(1500, $this->contentWTwips - $wIndent - $wLbl - $wCol);

            $rowsXml = '';
            foreach ($detailRows as [$dLbl, $dVal]) {
                $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
                $rowsXml .= $this->borderlessCell($wIndent, $this->paragraph('', 'left', 0, 30, 260));
                $rowsXml .= $this->borderlessCell($wLbl, $this->paragraph($this->run($dLbl), 'left', 0, 30, 260));
                $rowsXml .= $this->borderlessCell($wCol, $this->paragraph($this->run(':'), 'center', 0, 30, 260));
                $rowsXml .= $this->borderlessCell($wVal, $this->paragraph($this->run($dVal), 'left', 0, 30, 260));
                $rowsXml .= '</w:tr>';
            }

            $grid = '<w:tblGrid>'
                . '<w:gridCol w:w="' . $wIndent . '"/>'
                . '<w:gridCol w:w="' . $wLbl . '"/>'
                . '<w:gridCol w:w="' . $wCol . '"/>'
                . '<w:gridCol w:w="' . $wVal . '"/>'
                . '</w:tblGrid>';

            $xml .= $this->wrapBorderlessTable($grid, $rowsXml);
        }

        return $xml;
    }

    /**
     * Blok Pengesahan / Penandatangan di Kanan Bawah & Tembusan di Kiri Bawah.
     * Mendukung penyematan gambar tanda tangan (TTD) apabila diunggah oleh Super Admin.
     */
    private function buildSignatureAndTembusanXml(array $p, bool $includeTembusan): string
    {
        $indentTtd = (int) round($this->contentWTwips * 0.567);
        $kotaTtd   = trim((string) ($p['kota_penetapan'] ?? ''));
        $tglTtd    = trim((string) ($p['tanggal_surat_teks'] ?? ''));
        $jabTtd    = trim((string) ($p['jabatan_penandatangan'] ?? 'Kepala,')) ?: 'Kepala,';
        $namaTtd   = trim((string) ($p['nama_penandatangan'] ?? 'Hendra Apriawan')) ?: 'Hendra Apriawan';
        $nipTtd    = trim((string) ($p['nip_penandatangan'] ?? ''));

        if (substr($jabTtd, -1) !== ',') {
            $jabTtd .= ',';
        }

        $barisTanggal = ($kotaTtd !== '' && $tglTtd !== '')
            ? ($kotaTtd . ', ' . $tglTtd)
            : ($tglTtd !== '' ? $tglTtd : $kotaTtd);

        $xml = '';
        if ($barisTanggal !== '') {
            $xml .= $this->paragraph($this->run($barisTanggal), 'left', 40, 20, 240, $indentTtd, true);
        }
        $xml .= $this->paragraph($this->run($jabTtd), 'left', 0, 40, 240, $indentTtd, true);

        if ($this->hasTtdImg) {
            $ttdDrawing = $this->buildInlineImageDrawingXml('rIdTtdImg', $this->ttdCxEmu, $this->ttdCyEmu, 'ttd_pejabat.png');
            $xml .= $this->paragraph($ttdDrawing, 'left', 20, 40, 240, $indentTtd, true);
        } else {
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
        }

        $hasNip = ($nipTtd !== '');
        $xml .= $this->paragraph($this->run($namaTtd, true), 'left', 0, ($hasNip ? 20 : 120), 240, $indentTtd, $hasNip);
        if ($hasNip) {
            $nipLabel = (stripos($nipTtd, 'NIP') === 0) ? $nipTtd : ('NIP ' . $nipTtd);
            $xml .= $this->paragraph($this->run($nipLabel, false), 'left', 0, 120, 240, $indentTtd, false);
        }

        if ($includeTembusan) {
            $tembusanList = $this->cleanStringList($p['tembusan_list'] ?? []);
            if (! empty($tembusanList)) {
                $xml .= $this->paragraph($this->run('Tembusan:'), 'left', 60, 20, 240, 0, true);
                if (count($tembusanList) === 1) {
                    $xml .= $this->paragraph($this->run($tembusanList[0]), 'left', 0, 0, 240);
                } else {
                    foreach ($tembusanList as $i => $tLine) {
                        $xml .= $this->paragraph($this->run(($i + 1) . '. ' . $tLine), 'left', 0, 20, 240);
                    }
                }
            }
        }

        return $xml;
    }

    private function buildLampiranHeaderXml(array $p, string $nomorRaw): string
    {
        $nomorVal = $nomorRaw;
        $tglVal   = trim((string) ($p['tanggal_surat_teks'] ?? ''));

        $xml = $this->paragraph($this->run('Lampiran Surat Tugas Kepala BGTK Provinsi Lampung'), 'left', 0, 20, 240, 0, true);

        $wLbl = 1200;
        $wCol = 220;
        $wVal = max(1500, $this->contentWTwips - $wLbl - $wCol);
        $rows = '';
        foreach ([['Nomor', $nomorVal], ['Tanggal', $tglVal]] as [$l, $v]) {
            $rows .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
                . $this->borderlessCell($wLbl, $this->paragraph($this->run($l), 'left', 0, 20, 240))
                . $this->borderlessCell($wCol, $this->paragraph($this->run(':'), 'center', 0, 20, 240))
                . $this->borderlessCell($wVal, $this->paragraph($this->run($v), 'left', 0, 20, 240))
                . '</w:tr>';
        }
        $grid = '<w:tblGrid><w:gridCol w:w="' . $wLbl . '"/><w:gridCol w:w="' . $wCol . '"/><w:gridCol w:w="' . $wVal . '"/></w:tblGrid>';
        $xml .= $this->wrapBorderlessTable($grid, $rows);
        $xml .= $this->paragraph('', 'left', 0, 100, 240);

        return $xml;
    }

    private function buildHeaderRowXml(array $cols, array $heads): string
    {
        $xml = '<w:tr><w:trPr><w:tblHeader/><w:cantSplit/></w:trPr>';
        foreach ($cols as $idx => $w) {
            $label = $heads[$idx] ?? '';
            $xml .= $this->borderedCell(
                $w,
                $this->paragraph($this->run($label, true), 'center', 40, 40, 240),
                'center',
                'D9D9D9'
            );
        }
        $xml .= '</w:tr>';

        return $xml;
    }

    private function borderedCell(int $widthTwips, string $innerParagraphs, string $vAlign = 'center', ?string $fillHex = null, ?string $vMerge = null): string
    {
        $tcPr = '<w:tcPr>'
            . '<w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>';
        if ($vMerge === 'restart') {
            $tcPr .= '<w:vMerge w:val="restart"/>';
        } elseif ($vMerge === 'continue') {
            $tcPr .= '<w:vMerge/>';
        }
        if ($fillHex !== null) {
            $tcPr .= '<w:shd w:val="clear" w:color="auto" w:fill="' . $fillHex . '"/>';
        }
        $tcPr .= '<w:tcMar>'
            . '<w:top w:w="70" w:type="dxa"/>'
            . '<w:left w:w="108" w:type="dxa"/>'
            . '<w:bottom w:w="70" w:type="dxa"/>'
            . '<w:right w:w="108" w:type="dxa"/>'
            . '</w:tcMar>'
            . '<w:vAlign w:val="' . $vAlign . '"/>'
            . '</w:tcPr>';

        return '<w:tc>' . $tcPr . $innerParagraphs . '</w:tc>';
    }

    private function borderlessCell(int $widthTwips, string $innerParagraphs): string
    {
        return '<w:tc><w:tcPr>'
            . '<w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>'
            . '<w:tcMar><w:top w:w="15" w:type="dxa"/><w:left w:w="0" w:type="dxa"/><w:bottom w:w="15" w:type="dxa"/><w:right w:w="60" w:type="dxa"/></w:tcMar>'
            . '<w:vAlign w:val="top"/>'
            . '</w:tcPr>' . $innerParagraphs . '</w:tc>';
    }

    private function wrapBorderedTable(array $cols, string $rowsXml): string
    {
        $totalW = array_sum($cols);
        $grid = '<w:tblGrid>';
        foreach ($cols as $w) {
            $grid .= '<w:gridCol w:w="' . $w . '"/>';
        }
        $grid .= '</w:tblGrid>';

        $tblPr = '<w:tblPr>'
            . '<w:tblW w:w="' . $totalW . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '<w:left w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '<w:bottom w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '<w:right w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '<w:insideH w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '<w:insideV w:val="single" w:sz="6" w:space="0" w:color="000000"/>'
            . '</w:tblBorders>'
            . '</w:tblPr>';

        return '<w:tbl>' . $tblPr . $grid . $rowsXml . '</w:tbl>';
    }

    private function wrapBorderlessTable(string $gridXml, string $rowsXml): string
    {
        $tblPr = '<w:tblPr>'
            . '<w:tblW w:w="' . $this->contentWTwips . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . '<w:tblBorders>'
            . '<w:top w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:left w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:right w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideH w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideV w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '</w:tblBorders>'
            . '</w:tblPr>';

        return '<w:tbl>' . $tblPr . $gridXml . $rowsXml . '</w:tbl>';
    }

    private function normalizeSections(array $p): array
    {
        if (! empty($p['seksi']) && is_array($p['seksi'])) {
            $out = [];
            foreach ($p['seksi'] as $sec) {
                $items = [];
                foreach (($sec['items'] ?? []) as $it) {
                    if (! is_array($it)) {
                        continue;
                    }
                    if (trim((string) ($it['nama'] ?? '')) === '') {
                        continue;
                    }
                    $items[] = $it;
                }
                $out[] = [
                    'judul_seksi'      => (string) ($sec['judul_seksi'] ?? ''),
                    'kolom_jabatan'    => (string) ($sec['kolom_jabatan'] ?? ''),
                    'kolom_keterangan' => (string) ($sec['kolom_keterangan'] ?? ''),
                    'items'            => $items,
                ];
            }
            if (! empty($out)) {
                return $out;
            }
        }

        $flat = [];
        foreach (($p['petugas'] ?? []) as $it) {
            if (is_array($it) && trim((string) ($it['nama'] ?? '')) !== '') {
                $flat[] = $it;
            }
        }

        return [[
            'judul_seksi' => '',
            'items'       => $flat,
        ]];
    }

    private function flattenSections(array $seksiList): array
    {
        $all = [];
        foreach ($seksiList as $sec) {
            foreach (($sec['items'] ?? []) as $it) {
                $all[] = $it;
            }
        }
        return $all;
    }

    private function cleanStringList($raw): array
    {
        if (is_string($raw)) {
            $raw = preg_split('/\r\n|\r|\n/', $raw) ?: [];
        }
        if (! is_array($raw)) {
            return [];
        }
        $out = [];
        foreach ($raw as $line) {
            $t = trim((string) $line);
            if ($t !== '') {
                $out[] = $t;
            }
        }
        return $out;
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Default Extension="png" ContentType="image/png"/>'
            . '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            . '<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            . '<Override PartName="/word/settings.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.settings+xml"/>'
            . '</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            . '</Relationships>';
    }

    private function buildDocumentRelsXml(bool $hasKopImg, bool $hasTtdImg): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rIdSettings" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>';
        if ($hasKopImg) {
            $xml .= '<Relationship Id="rIdKopImg" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/kop_bgtk_lampung.png"/>';
        }
        if ($hasTtdImg) {
            $xml .= '<Relationship Id="rIdTtdImg" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/ttd_pejabat.png"/>';
        }
        $xml .= '</Relationships>';

        return $xml;
    }

    private function buildStylesXml(): string
    {
        $f  = $this->escXml($this->fontName);
        $sz = self::FONT_SIZE_HALF_PT;

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:docDefaults>'
            . '<w:rPrDefault><w:rPr>'
            . '<w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:eastAsia="' . $f . '" w:cs="' . $f . '"/>'
            . '<w:sz w:val="' . $sz . '"/><w:szCs w:val="' . $sz . '"/>'
            . '<w:lang w:val="id-ID" w:eastAsia="id-ID" w:bidi="ar-SA"/>'
            . '</w:rPr></w:rPrDefault>'
            . '<w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
            . '</w:docDefaults>'
            . '<w:style w:type="paragraph" w:default="1" w:styleId="Normal">'
            . '<w:name w:val="Normal"/><w:qFormat/>'
            . '<w:rPr><w:rFonts w:ascii="' . $f . '" w:hAnsi="' . $f . '" w:eastAsia="' . $f . '" w:cs="' . $f . '"/><w:sz w:val="' . $sz . '"/><w:szCs w:val="' . $sz . '"/></w:rPr>'
            . '</w:style>'
            . '</w:styles>';
    }

    private function buildSettingsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:zoom w:percent="100"/>'
            . '<w:defaultTabStop w:val="720"/>'
            . '<w:compat><w:compatSetting w:name="compatibilityMode" w:uri="http://schemas.microsoft.com/office/word" w:val="15"/></w:compat>'
            . '</w:settings>';
    }
}
