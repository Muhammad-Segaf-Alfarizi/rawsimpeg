<?php

namespace App\Libraries;

use RuntimeException;
use ZipArchive;

/**
 * Generator Dokumen Microsoft Word (.docx) Murni (Native OOXML) untuk Surat Keputusan (SK)
 * Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung.
 *
 * Mendukung:
 * - Kop Surat resmi BGTK Provinsi Lampung
 * - Kepala KEPUTUSAN, Nomor, TENTANG, Judul SK
 * - Konsiderans Menimbang (a, b, c...) & Mengingat (a, b, c...) dengan hanging table tanpa garis
 * - Diktum MEMUTUSKAN (Menetapkan, Pertama/Kesatu s.d. Keempat/dst.) dengan inline **bold**
 * - Blok penetapan (Ditetapkan di ..., Pada tanggal : ..., TTD Super Admin, Tembusan)
 * - Multi-Lampiran (Lampiran I, Lampiran II, dst.) dengan 3 tipe tabel:
 *   1) Tabel SDM / Panitia / Fasilitator / Peserta (2-5 kolom + merge vertikal lokus/keterangan)
 *   2) Tabel Struktur Program (1 kolom JP atau Daring/Luring + Total JP otomatis)
 *   3) Tabel Jadwal / Rundown Kegiatan (3 atau 4 kolom)
 */
class SkDocxGenerator
{
    private const FONT_SIZE_HALF_PT = 24; // 12 pt = 24 half-points

    private const PAGE_W_TWIPS = 11906; // 21.0 cm
    private const PAGE_H_TWIPS = 16838; // 29.7 cm
    private const TWIPS_PER_CM = 567;
    private const EMU_PER_CM   = 360000;

    private const KOP_ASPECT_H_OVER_W = 103 / 723;

    private string $fontName = 'Arial';
    private int $marginTopTwips    = 794;
    private int $marginBottomTwips = 1134;
    private int $marginLeftTwips   = 1247;
    private int $marginRightTwips  = 1134;
    private int $contentWTwips     = 9525;
    private int $kopCxEmu          = 6048000;
    private int $kopCyEmu          = 861621;

    private bool $hasTtdImg   = false;
    private int $ttdCxEmu     = 0;
    private int $ttdCyEmu     = 0;
    private int $drawingIdSeq = 0;

    /** @var array<int, array{relId:string, filename:string, bytes:string}> */
    private array $extraMediaImages = [];

    public function generate(array $payload): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive belum aktif di server.');
        }

        $this->configureLayout($payload);
        $this->drawingIdSeq     = 0;
        $this->extraMediaImages = [];

        $kopPath   = FCPATH . 'assets/img/kop_bgtk_lampung.png';
        $hasKopImg = ! empty($payload['pakai_kop'] ?? true) && is_file($kopPath);

        $ttdParsed = $this->decodeTtdImage($payload);
        $this->hasTtdImg = ($ttdParsed !== null);
        if ($ttdParsed !== null) {
            $this->ttdCxEmu = $ttdParsed['cx_emu'];
            $this->ttdCyEmu = $ttdParsed['cy_emu'];
        }

        // Bangun document.xml terlebih dahulu agar seluruh gambar bagan/lampiran ikut terdaftar di rels & media
        $documentXml = $this->buildDocumentXml($payload, $hasKopImg);

        $tmpFile = tempnam(sys_get_temp_dir(), 'sk_bgtk_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk dokumen Word SK.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal menginisialisasi arsip DOCX SK.');
        }

        $zip->addFromString('[Content_Types].xml', $this->buildContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->buildRootRelsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->buildDocumentRelsXml($hasKopImg, $this->hasTtdImg, $this->extraMediaImages));
        $zip->addFromString('word/styles.xml', $this->buildStylesXml());
        $zip->addFromString('word/settings.xml', $this->buildSettingsXml());

        if ($hasKopImg) {
            $zip->addFile($kopPath, 'word/media/kop_bgtk_lampung.png');
        }
        if ($ttdParsed !== null) {
            $zip->addFromString('word/media/ttd_pejabat.png', $ttdParsed['png_bytes']);
        }
        foreach ($this->extraMediaImages as $mediaImg) {
            $zip->addFromString('word/media/' . $mediaImg['filename'], $mediaImg['bytes']);
        }

        $zip->addFromString('word/document.xml', $documentXml);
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
     * Parse data URI gambar base64 menjadi byte biner beserta dimensi & ekstensi aman untuk OOXML.
     *
     * @return array{bytes:string, ext:string, width:int, height:int}|null
     */
    private function parseImageDataUri(string $dataUri, int $maxBytes = 4194304, bool $forcePng = false): ?array
    {
        $cleanUri = trim($dataUri);
        if ($cleanUri === '') {
            return null;
        }

        if (! preg_match('#^data:image/(png|jpe?g|webp);base64,([A-Za-z0-9+/=\s]+)$#i', $cleanUri, $m)) {
            return null;
        }

        $raw = base64_decode(preg_replace('/\s+/', '', $m[2]) ?? '', true);
        if (! is_string($raw) || $raw === '' || strlen($raw) > $maxBytes) {
            return null;
        }

        $info = @getimagesizefromstring($raw);
        if (! is_array($info) || ($info[0] ?? 0) < 1 || ($info[1] ?? 0) < 1) {
            return null;
        }

        $imgW = (int) $info[0];
        $imgH = (int) $info[1];
        $mime = strtolower((string) ($info['mime'] ?? ''));

        if ($mime === 'image/png') {
            return ['bytes' => $raw, 'ext' => 'png', 'width' => $imgW, 'height' => $imgH];
        }
        if ($mime === 'image/jpeg' && ! $forcePng) {
            return ['bytes' => $raw, 'ext' => 'jpg', 'width' => $imgW, 'height' => $imgH];
        }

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

        return ['bytes' => $converted, 'ext' => 'png', 'width' => $imgW, 'height' => $imgH];
    }

    private function decodeTtdImage(array $p): ?array
    {
        $parsed = $this->parseImageDataUri((string) ($p['ttd_data_uri'] ?? ''), 3 * 1024 * 1024, true);
        if ($parsed === null) {
            return null;
        }

        $heightCm = is_numeric($p['ttd_height_cm'] ?? null)
            ? max(1.0, min(4.0, (float) $p['ttd_height_cm']))
            : 1.8;

        $cyEmu = (int) round($heightCm * self::EMU_PER_CM);
        $cxEmu = (int) round($cyEmu * ($parsed['width'] / max(1, $parsed['height'])));

        $maxCxEmu = (int) round(4.5 * self::EMU_PER_CM);
        if ($cxEmu > $maxCxEmu) {
            $scale = $maxCxEmu / $cxEmu;
            $cxEmu = $maxCxEmu;
            $cyEmu = (int) round($cyEmu * $scale);
        }

        return [
            'png_bytes' => $parsed['bytes'],
            'cx_emu'    => max(100000, $cxEmu),
            'cy_emu'    => max(100000, $cyEmu),
        ];
    }

    private function nextDrawingId(): int
    {
        $this->drawingIdSeq++;
        return $this->drawingIdSeq;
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
     * Render teks yang mendukung penebalan inline menggunakan tanda **teks tebal**.
     */
    private function runInlineFormatted(?string $text, bool $defaultBold = false): string
    {
        $str = (string) ($text ?? '');
        if (strpos($str, '**') === false) {
            return $this->run($str, $defaultBold);
        }

        $parts = preg_split('/(\*\*[^*]+\*\*)/u', $str, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (! is_array($parts)) {
            return $this->run($str, $defaultBold);
        }

        $xml = '';
        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }
            if (strlen($part) >= 4 && str_starts_with($part, '**') && str_ends_with($part, '**')) {
                $inner = substr($part, 2, -2);
                $xml .= $this->run($inner, true);
            } else {
                $xml .= $this->run($part, $defaultBold);
            }
        }

        return $xml !== '' ? $xml : $this->run('', $defaultBold);
    }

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
        $pakaiKop = ! isset($p['pakai_kop']) || ! empty($p['pakai_kop']);
        $body     = '';

        // 1. KOP SURAT
        if ($pakaiKop) {
            $body .= $hasKopImg ? $this->buildKopImageParagraph() : $this->buildKopFallbackText();
        }

        // 2. KEPALA SK: KEPUTUSAN, JABATAN PEMBENTUK, NOMOR, TENTANG, JUDUL
        $jabatanPembentuk = mb_strtoupper(trim((string) ($p['jabatan_pembentuk'] ?? 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG')))
            ?: 'KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG';

        $body .= $this->paragraph($this->run('K E P U T U S A N', true), 'center', 80, 20, 250, 0, true);
        $body .= $this->paragraph($this->run($jabatanPembentuk, true), 'center', 0, 20, 250, 0, true);

        $nomorRaw = trim((string) ($p['nomor_surat'] ?? ''));
        if ($nomorRaw === '' || str_starts_with($nomorRaw, '/')) {
            $nomorTampil = $nomorRaw === '' ? 'Nomor                                       ' : ('Nomor        ' . $nomorRaw);
        } elseif (stripos($nomorRaw, 'nomor') === 0) {
            $nomorTampil = $nomorRaw;
        } else {
            $nomorTampil = 'Nomor ' . $nomorRaw;
        }
        $body .= $this->paragraph($this->run($nomorTampil, false), 'center', 0, 180, 250, 0, true);

        $body .= $this->paragraph($this->run('TENTANG', true), 'center', 0, 20, 250, 0, true);

        $judulTentang = mb_strtoupper(trim((string) ($p['judul_tentang'] ?? 'PENETAPAN TIM KEGIATAN BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG')));
        $body .= $this->paragraph($this->run($judulTentang, true), 'center', 0, 180, 250, 0, true);

        $body .= $this->paragraph($this->run($jabatanPembentuk, true), 'center', 0, 160, 250, 0, true);

        // 3. KONSIDERANS MENIMBANG & MENGINGAT
        $numMenimbang = (($p['penomoran_menimbang'] ?? 'huruf') === 'angka') ? 'angka' : 'huruf';
        $numMengingat = (($p['penomoran_mengingat'] ?? 'huruf') === 'angka') ? 'angka' : 'huruf';

        $menimbangList = $this->cleanStringList($p['menimbang_list'] ?? []);
        if (! empty($menimbangList)) {
            $body .= $this->buildKonsideransTable('Menimbang:', $menimbangList, $numMenimbang);
            $body .= $this->paragraph('', 'left', 0, 80, 240);
        }

        $mengingatList = $this->cleanStringList($p['mengingat_list'] ?? []);
        if (! empty($mengingatList)) {
            $body .= $this->buildKonsideransTable('Mengingat:', $mengingatList, $numMengingat);
            $body .= $this->paragraph('', 'left', 0, 120, 240);
        }

        // 4. MEMUTUSKAN & DIKTUM
        $body .= $this->paragraph($this->run('M E M U T U S K A N', true), 'center', 80, 140, 250, 0, true);
        $body .= $this->buildDiktumTable($p);
        $body .= $this->paragraph('', 'left', 0, 140, 240);

        // 5. KAKI PENETAPAN SK & TEMBUSAN
        $body .= $this->buildSkSignatureXml($p, true);

        // 6. MULTI-LAMPIRAN SK (Lampiran I, Lampiran II, dst.)
        $lampiranList = is_array($p['lampiran_list'] ?? null) ? $p['lampiran_list'] : [];
        foreach ($lampiranList as $lamp) {
            if (! is_array($lamp)) {
                continue;
            }
            $body .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
            $body .= $this->buildSingleLampiranXml($lamp, $p, $nomorRaw);
        }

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

    /**
     * Tabel tanpa garis untuk Menimbang: / Mengingat: dengan penomoran huruf (a., b., ...) atau angka (1., 2., ...).
     */
    private function buildKonsideransTable(string $labelHeading, array $items, string $numberingMode = 'huruf'): string
    {
        $wLabel  = 1850;
        $wLetter = 480;
        $wText   = max(1500, $this->contentWTwips - $wLabel - $wLetter);

        $rowsXml = '';
        $total   = count($items);
        foreach ($items as $idx => $rawItem) {
            $lbl    = ($idx === 0) ? $labelHeading : '';
            $marker = ($numberingMode === 'angka')
                ? (($idx + 1) . '.')
                : ($this->indexToAlpha($idx) . '.');

            // Bersihkan awalan huruf "a. " atau angka "1. " jika tidak sengaja diketik ganda oleh pengguna
            $cleanText = preg_replace('/^(?:[a-z]{1,2}|\d+)\.\s+/iu', '', trim($rawItem)) ?? trim($rawItem);
            $after     = ($idx === $total - 1) ? 40 : 60;

            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderlessCell($wLabel, $this->paragraph($this->run($lbl, true), 'left', 0, $after, 276));
            $rowsXml .= $this->borderlessCell($wLetter, $this->paragraph($this->run($marker), 'left', 0, $after, 276));
            $rowsXml .= $this->borderlessCell($wText, $this->paragraph($this->runInlineFormatted($cleanText), 'both', 0, $after, 276));
            $rowsXml .= '</w:tr>';
        }

        $grid = '<w:tblGrid>'
            . '<w:gridCol w:w="' . $wLabel . '"/>'
            . '<w:gridCol w:w="' . $wLetter . '"/>'
            . '<w:gridCol w:w="' . $wText . '"/>'
            . '</w:tblGrid>';

        return $this->wrapBorderlessTable($grid, $rowsXml);
    }

    /**
     * Tabel tanpa garis untuk Menetapkan & Diktum Pertama/Kesatu s.d. Keempat/dst.
     */
    private function buildDiktumTable(array $p): string
    {
        $wLabel = 1850;
        $wColon = 260;
        $wText  = max(1500, $this->contentWTwips - $wLabel - $wColon);

        $menetapkanTeks = trim((string) ($p['menetapkan_teks'] ?? 'KEPUTUSAN KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG'))
            ?: 'KEPUTUSAN KEPALA BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG';

        $rowsXml  = '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
        $rowsXml .= $this->borderlessCell($wLabel, $this->paragraph($this->run('Menetapkan', true), 'left', 0, 120, 276));
        $rowsXml .= $this->borderlessCell($wColon, $this->paragraph($this->run(':'), 'center', 0, 120, 276));
        $rowsXml .= $this->borderlessCell($wText, $this->paragraph($this->run(mb_strtoupper($menetapkanTeks), true), 'both', 0, 120, 276));
        $rowsXml .= '</w:tr>';

        $diktumList = is_array($p['diktum_list'] ?? null) ? $p['diktum_list'] : [];
        $boldLabel  = ! empty($p['bold_label_diktum']);

        foreach ($diktumList as $d) {
            if (! is_array($d)) {
                continue;
            }
            $dLabel = trim((string) ($d['label'] ?? ''));
            $dIsi   = trim((string) ($d['isi'] ?? ''));
            if ($dLabel === '' && $dIsi === '') {
                continue;
            }

            [$cellContentXml, $allowPageSplit] = $this->buildDiktumCellParagraphs($dIsi);
            $trPr = $allowPageSplit ? '' : '<w:trPr><w:cantSplit/></w:trPr>';

            $rowsXml .= '<w:tr>' . $trPr;
            $rowsXml .= $this->borderlessCell($wLabel, $this->paragraph($this->run($dLabel, $boldLabel), 'left', 0, 110, 276));
            $rowsXml .= $this->borderlessCell($wColon, $this->paragraph($this->run(':'), 'center', 0, 110, 276));
            $rowsXml .= $this->borderlessCell($wText, $cellContentXml);
            $rowsXml .= '</w:tr>';
        }

        $grid = '<w:tblGrid>'
            . '<w:gridCol w:w="' . $wLabel . '"/>'
            . '<w:gridCol w:w="' . $wColon . '"/>'
            . '<w:gridCol w:w="' . $wText . '"/>'
            . '</w:tblGrid>';

        return $this->wrapBorderlessTable($grid, $rowsXml);
    }

    /**
     * Memecah isi diktum multi-baris menjadi daftar baris terstruktur (paragraf biasa atau sub-poin bernomor/berhuruf).
     *
     * @return array<int, array{is_list:bool, indent:int, marker:string, text:string}>
     */
    private function parseDiktumLines(string $rawIsi): array
    {
        $rawLines    = preg_split('/\r\n|\r|\n/', trim($rawIsi)) ?: [];
        $parsed      = [];
        $minListLead = null;

        foreach ($rawLines as $rawLine) {
            if (trim($rawLine) === '') {
                continue;
            }
            if (preg_match('/^([ \t]*)(\d{1,2}[.)]|[a-zA-Z][.)]|[-•])\s+(.+)$/u', $rawLine, $m)) {
                $leadWidth = strlen(str_replace("\t", '    ', $m[1]));
                if ($minListLead === null || $leadWidth < $minListLead) {
                    $minListLead = $leadWidth;
                }
                $parsed[] = [
                    'is_list'    => true,
                    'lead_width' => $leadWidth,
                    'indent'     => 0,
                    'marker'     => $m[2],
                    'text'       => trim($m[3]),
                ];
            } else {
                $parsed[] = [
                    'is_list'    => false,
                    'lead_width' => 0,
                    'indent'     => 0,
                    'marker'     => '',
                    'text'       => trim($rawLine),
                ];
            }
        }

        if ($minListLead !== null) {
            foreach ($parsed as &$row) {
                if ($row['is_list'] && ($row['lead_width'] - $minListLead) >= 2) {
                    $row['indent'] = 1;
                }
                unset($row['lead_width']);
            }
            unset($row);
        }

        return $parsed;
    }

    /**
     * Render isi diktum ke paragraf OOXML dengan dukungan sub-poin bernomor (hanging indent + tab stop).
     *
     * @return array{0:string, 1:bool} [xmlParagraf, allowPageSplit]
     */
    private function buildDiktumCellParagraphs(string $rawIsi): array
    {
        $items = $this->parseDiktumLines($rawIsi);
        if (empty($items)) {
            return [$this->paragraph($this->run(''), 'both', 0, 110, 276), false];
        }

        $total = count($items);
        if ($total === 1 && ! $items[0]['is_list']) {
            return [$this->paragraph($this->runInlineFormatted($items[0]['text']), 'both', 0, 110, 276), false];
        }

        $xml            = '';
        $listIndentBase = 420;
        foreach ($items as $idx => $item) {
            $isLast   = ($idx === $total - 1);
            $after    = $isLast ? 110 : 45;
            $nextItem = $items[$idx + 1] ?? null;
            $keepNext = (! $isLast && ! $item['is_list'] && ($nextItem['is_list'] ?? false));

            if (! $item['is_list']) {
                $xml .= $this->paragraph($this->runInlineFormatted($item['text']), 'both', 0, $after, 264, 0, $keepNext, true);
                continue;
            }

            $indentTwips = $listIndentBase * ($item['indent'] + 1);
            $runsXml     = $this->run($item['marker'])
                . '<w:r>' . $this->rPr(false) . '<w:tab/></w:r>'
                . $this->runInlineFormatted($item['text']);

            $pPr = '<w:pPr>';
            if ($keepNext) {
                $pPr .= '<w:keepNext/>';
            }
            $pPr .= '<w:keepLines/>'
                . '<w:spacing w:before="0" w:after="' . $after . '" w:line="264" w:lineRule="auto"/>'
                . '<w:tabs><w:tab w:val="left" w:pos="' . $indentTwips . '"/></w:tabs>'
                . '<w:ind w:left="' . $indentTwips . '" w:hanging="' . $listIndentBase . '"/>'
                . '<w:jc w:val="both"/>'
                . $this->rPr(false)
                . '</w:pPr>';

            $xml .= '<w:p>' . $pPr . $runsXml . '</w:p>';
        }

        return [$xml, ($total > 2)];
    }

    /**
     * Kaki Penetapan SK (Ditetapkan di ..., Pada tanggal : ..., Kepala, TTD, Nama, NIP, Tembusan).
     */
    private function buildSkSignatureXml(array $p, bool $isMainDecision): string
    {
        $indentTtd = (int) round($this->contentWTwips * 0.54);
        $tempat    = trim((string) ($p['tempat_penetapan'] ?? 'Bandar Lampung')) ?: 'Bandar Lampung';
        $tglTtd    = trim((string) ($p['tanggal_surat_teks'] ?? ''));
        $jabTtd    = trim((string) ($p['jabatan_penandatangan'] ?? 'Kepala,')) ?: 'Kepala,';
        $namaTtd   = trim((string) ($p['nama_penandatangan'] ?? 'Hendra Apriawan, S.T.')) ?: 'Hendra Apriawan, S.T.';
        $nipTtd    = trim((string) ($p['nip_penandatangan'] ?? ''));

        if (substr($jabTtd, -1) !== ',') {
            $jabTtd .= ',';
        }

        $xml = '';
        if ($isMainDecision) {
            $xml .= $this->paragraph($this->run('Ditetapkan di ' . $tempat), 'left', 40, 20, 240, $indentTtd, true);
            $barisPadaTgl = $tglTtd !== '' ? ('Pada tanggal : ' . $tglTtd) : 'Pada tanggal :';
            $xml .= $this->paragraph($this->run($barisPadaTgl), 'left', 0, 40, 240, $indentTtd, true);
        }

        $xml .= $this->paragraph($this->run($jabTtd), 'left', ($isMainDecision ? 0 : 60), 40, 240, $indentTtd, true);

        if ($this->hasTtdImg) {
            $ttdDrawing = $this->buildInlineImageDrawingXml('rIdTtdImg', $this->ttdCxEmu, $this->ttdCyEmu, 'ttd_pejabat.png');
            $xml .= $this->paragraph($ttdDrawing, 'left', 20, 40, 240, $indentTtd, true);
        } else {
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
            $xml .= $this->paragraph($this->run(''), 'left', 0, 0, 240, $indentTtd, true);
        }

        $hasNip = ($nipTtd !== '');
        $xml .= $this->paragraph($this->run($namaTtd, true), 'left', 0, ($hasNip ? 20 : 100), 240, $indentTtd, $hasNip);
        if ($hasNip) {
            $nipLabel = (stripos($nipTtd, 'NIP') === 0) ? $nipTtd : ('NIP ' . $nipTtd);
            $xml .= $this->paragraph($this->run($nipLabel, false), 'left', 0, 100, 240, $indentTtd, false);
        }

        if ($isMainDecision) {
            $tembusanList = $this->cleanStringList($p['tembusan_list'] ?? []);
            if (! empty($tembusanList)) {
                $xml .= $this->paragraph($this->run('Tembusan:'), 'left', 40, 20, 240, 0, true);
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

    /**
     * Render satu halaman Lampiran SK beserta seluruh sub-tabel di dalamnya.
     */
    private function buildSingleLampiranXml(array $lamp, array $p, string $nomorRaw): string
    {
        $labelLamp = trim((string) ($lamp['label_lampiran'] ?? 'Lampiran I')) ?: 'Lampiran I';
        $judulLamp = trim((string) ($lamp['judul_lampiran'] ?? ''));
        $tglVal    = trim((string) ($p['tanggal_surat_teks'] ?? ''));
        $nomorVal  = str_starts_with($nomorRaw, '/') ? ('        ' . $nomorRaw) : $nomorRaw;

        $xml = $this->paragraph($this->run($labelLamp), 'left', 0, 20, 240, 0, true);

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

        if ($judulLamp !== '') {
            $xml .= $this->paragraph($this->run(mb_strtoupper($judulLamp), true), 'center', 40, 140, 250, 0, true);
        }

        $seksiList = is_array($lamp['seksi_list'] ?? null) ? $lamp['seksi_list'] : [];
        foreach ($seksiList as $sIdx => $sec) {
            if (! is_array($sec)) {
                continue;
            }
            $judulSeksi = trim((string) ($sec['judul_seksi'] ?? ''));
            if ($judulSeksi !== '') {
                $xml .= $this->paragraph($this->run($judulSeksi, true), 'left', ($sIdx === 0 ? 40 : 140), 60, 240, 0, true);
            }

            $tipe = (string) ($sec['tipe'] ?? 'sdm');
            if ($tipe === 'struktur_program') {
                $xml .= $this->buildStrukturProgramTable($sec);
            } elseif ($tipe === 'jadwal') {
                $xml .= $this->buildJadwalTable($sec);
            } elseif ($tipe === 'gambar') {
                $xml .= $this->buildLampiranGambarXml($sec);
            } else {
                $xml .= $this->buildLampiranSdmTable($sec);
            }
            $xml .= $this->paragraph('', 'left', 0, 80, 240);
        }

        $xml .= $this->paragraph('', 'left', 0, 120, 240);
        $xml .= $this->buildSkSignatureXml($p, false);

        return $xml;
    }

    /**
     * Tipe 1: Tabel SDM / Panitia / Fasilitator / Peserta (2 s.d. 5 kolom + merge vertikal opsional).
     */
    private function buildLampiranSdmTable(array $sec): string
    {
        $jumlahKolom = isset($sec['jumlah_kolom']) && is_numeric($sec['jumlah_kolom'])
            ? max(2, min(5, (int) $sec['jumlah_kolom']))
            : 4;
        $showNipGol  = ! empty($sec['tampil_nip_golongan']);
        $mergeKol4   = ! empty($sec['merge_kolom4']);

        $h1 = trim((string) ($sec['header_1'] ?? 'NO')) ?: 'NO';
        $h2 = trim((string) ($sec['header_2'] ?? ($showNipGol ? 'NAMA/NIP/GOLONGAN' : 'NAMA'))) ?: 'NAMA';
        $h3 = trim((string) ($sec['header_3'] ?? 'JABATAN')) ?: 'JABATAN';
        $h4 = trim((string) ($sec['header_4'] ?? 'KETERANGAN')) ?: 'KETERANGAN';
        $h5 = trim((string) ($sec['header_5'] ?? 'KELAS / LOKASI')) ?: 'KELAS / LOKASI';

        $heads = array_slice([$h1, $h2, $h3, $h4, $h5], 0, $jumlahKolom);
        $cols  = $this->computeColumnWidths($jumlahKolom);

        $rawItems = is_array($sec['items'] ?? null) ? $sec['items'] : [];
        $items = [];
        foreach ($rawItems as $it) {
            if (is_array($it) && trim((string) ($it['nama'] ?? '')) !== '') {
                $items[] = $it;
            }
        }
        if (empty($items)) {
            $items[] = ['nama' => '-', 'nip' => '', 'golongan' => '', 'kolom3' => '-', 'kolom4' => '-', 'kolom5' => '-'];
        }

        $getCol3 = static fn(array $it): string => trim((string) ($it['kolom3'] ?? $it['jabatan'] ?? $it['instansi'] ?? ''));
        $getCol4 = static fn(array $it): string => trim((string) ($it['kolom4'] ?? $it['peran'] ?? $it['lokasi'] ?? ''));
        $getCol5 = static fn(array $it): string => trim((string) ($it['kolom5'] ?? $it['tanggal'] ?? ''));

        $rowsXml = $this->buildHeaderRowXml($cols, $heads);
        $n = count($items);

        for ($i = 0; $i < $n; $i++) {
            $emp = $items[$i];
            $c3  = $getCol3($emp);
            $c4  = $getCol4($emp);
            $c5  = $getCol5($emp);

            $prevC4 = ($i > 0) ? $getCol4($items[$i - 1]) : null;
            $prevC5 = ($i > 0) ? $getCol5($items[$i - 1]) : null;

            $c4Merge = null;
            if ($jumlahKolom >= 4 && $mergeKol4 && $c4 !== '') {
                if ($i > 0 && $c4 === $prevC4) {
                    $c4Merge = 'continue';
                } else {
                    $nextC4 = ($i + 1 < $n) ? $getCol4($items[$i + 1]) : null;
                    if ($nextC4 === $c4) {
                        $c4Merge = 'restart';
                    }
                }
            }

            $c5Merge = null;
            if ($jumlahKolom >= 5 && $mergeKol4 && $c5 !== '') {
                if ($i > 0 && $c5 === $prevC5 && $c4 === $prevC4) {
                    $c5Merge = 'continue';
                } else {
                    $nextC4 = ($i + 1 < $n) ? $getCol4($items[$i + 1]) : null;
                    $nextC5 = ($i + 1 < $n) ? $getCol5($items[$i + 1]) : null;
                    if ($nextC5 === $c5 && $nextC4 === $c4) {
                        $c5Merge = 'restart';
                    }
                }
            }

            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run((string) ($i + 1)), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[1], $this->buildEmployeeIdentityParagraphs($emp, $showNipGol), 'center');

            if ($jumlahKolom >= 3) {
                $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($c3), 'center', 20, 20, 240), 'center');
            }
            if ($jumlahKolom >= 4) {
                $rowsXml .= $this->borderedCell(
                    $cols[3],
                    ($c4Merge === 'continue') ? $this->paragraph('', 'center', 0, 0, 240) : $this->paragraph($this->run($c4), 'center', 20, 20, 240),
                    'center',
                    null,
                    $c4Merge
                );
            }
            if ($jumlahKolom >= 5) {
                $rowsXml .= $this->borderedCell(
                    $cols[4],
                    ($c5Merge === 'continue') ? $this->paragraph('', 'center', 0, 0, 240) : $this->paragraph($this->run($c5), 'center', 20, 20, 240),
                    'center',
                    null,
                    $c5Merge
                );
            }
            $rowsXml .= '</w:tr>';
        }

        return $this->wrapBorderedTable($cols, $rowsXml);
    }

    /**
     * Tipe 2: Tabel Struktur Program (1 kolom JP atau 2 kolom Daring/Luring + Total JP otomatis).
     */
    private function buildStrukturProgramTable(array $sec): string
    {
        $modeJp = ((string) ($sec['mode_jp'] ?? '1_jp')) === '2_jp' ? '2_jp' : '1_jp';
        $hNo    = trim((string) ($sec['header_1'] ?? 'No.')) ?: 'No.';
        $hMat   = trim((string) ($sec['header_2'] ?? 'Materi')) ?: 'Materi';

        $rawRows = is_array($sec['rows'] ?? null) ? $sec['rows'] : [];
        if (empty($rawRows)) {
            $rawRows = [['no' => '1', 'materi' => '-', 'jp1' => '0', 'jp2' => '0', 'is_group' => false]];
        }

        if ($modeJp === '1_jp') {
            $hJp  = trim((string) ($sec['header_3'] ?? 'JP')) ?: 'JP';
            $cols = $this->computeWidthsByRatios([0.08, 0.77, 0.15]);
            $rowsXml = $this->buildHeaderRowXml($cols, [$hNo, $hMat, $hJp]);

            $sumJp = 0.0;
            foreach ($rawRows as $r) {
                if (! is_array($r)) {
                    continue;
                }
                $noTxt   = trim((string) ($r['no'] ?? ''));
                $materi  = trim((string) ($r['materi'] ?? ''));
                $jpTxt   = trim((string) ($r['jp1'] ?? ''));
                $isGroup = ! empty($r['is_group']);

                if ($materi === '' && $noTxt === '' && $jpTxt === '') {
                    continue;
                }

                $numVal = $this->parseJpNumber($jpTxt);
                if (! $isGroup && $numVal !== null) {
                    $sumJp += $numVal;
                }

                $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
                $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run($noTxt, $isGroup), 'center', 20, 20, 240), 'center');
                $rowsXml .= $this->borderedCell($cols[1], $this->paragraph($this->run($materi, $isGroup), 'left', 20, 20, 240), 'center');
                $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($jpTxt, $isGroup), 'center', 20, 20, 240), 'center');
                $rowsXml .= '</w:tr>';
            }

            $wSpan = $cols[0] + $cols[1];
            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderedCellSpan($wSpan, 2, $this->paragraph($this->run('Jumlah', true), 'center', 30, 30, 240), 'center', 'D9D9D9');
            $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($this->formatJpNumber($sumJp), true), 'center', 30, 30, 240), 'center', 'D9D9D9');
            $rowsXml .= '</w:tr>';

            return $this->wrapBorderedTable($cols, $rowsXml);
        }

        // Mode 2 Kolom JP: Daring/Mandiri + Luring/Tatap Muka + Total
        $hJp1 = trim((string) ($sec['header_3'] ?? 'Daring (JP)')) ?: 'Daring (JP)';
        $hJp2 = trim((string) ($sec['header_4'] ?? 'Luring (JP)')) ?: 'Luring (JP)';
        $hTot = trim((string) ($sec['header_5'] ?? 'Total (JP)')) ?: 'Total (JP)';

        $cols    = $this->computeWidthsByRatios([0.07, 0.54, 0.13, 0.13, 0.13]);
        $rowsXml = $this->buildHeaderRowXml($cols, [$hNo, $hMat, $hJp1, $hJp2, $hTot]);

        $sum1 = 0.0;
        $sum2 = 0.0;
        foreach ($rawRows as $r) {
            if (! is_array($r)) {
                continue;
            }
            $noTxt   = trim((string) ($r['no'] ?? ''));
            $materi  = trim((string) ($r['materi'] ?? ''));
            $jp1Txt  = trim((string) ($r['jp1'] ?? ''));
            $jp2Txt  = trim((string) ($r['jp2'] ?? ''));
            $isGroup = ! empty($r['is_group']);

            if ($materi === '' && $noTxt === '' && $jp1Txt === '' && $jp2Txt === '') {
                continue;
            }

            $n1 = $this->parseJpNumber($jp1Txt);
            $n2 = $this->parseJpNumber($jp2Txt);
            if (! $isGroup) {
                if ($n1 !== null) {
                    $sum1 += $n1;
                }
                if ($n2 !== null) {
                    $sum2 += $n2;
                }
            }

            $rowTotTxt = ($isGroup && $n1 === null && $n2 === null)
                ? ''
                : $this->formatJpNumber(($n1 ?? 0.0) + ($n2 ?? 0.0));

            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run($noTxt, $isGroup), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[1], $this->paragraph($this->run($materi, $isGroup), 'left', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($jp1Txt, $isGroup), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[3], $this->paragraph($this->run($jp2Txt, $isGroup), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[4], $this->paragraph($this->run($rowTotTxt, $isGroup), 'center', 20, 20, 240), 'center');
            $rowsXml .= '</w:tr>';
        }

        $wSpan = $cols[0] + $cols[1];
        $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
        $rowsXml .= $this->borderedCellSpan($wSpan, 2, $this->paragraph($this->run('TOTAL', true), 'center', 30, 30, 240), 'center', 'D9D9D9');
        $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($this->formatJpNumber($sum1), true), 'center', 30, 30, 240), 'center', 'D9D9D9');
        $rowsXml .= $this->borderedCell($cols[3], $this->paragraph($this->run($this->formatJpNumber($sum2), true), 'center', 30, 30, 240), 'center', 'D9D9D9');
        $rowsXml .= $this->borderedCell($cols[4], $this->paragraph($this->run($this->formatJpNumber($sum1 + $sum2), true), 'center', 30, 30, 240), 'center', 'D9D9D9');
        $rowsXml .= '</w:tr>';

        return $this->wrapBorderedTable($cols, $rowsXml);
    }

    /**
     * Tipe 3: Tabel Jadwal / Rundown Kegiatan (3 atau 4 kolom).
     */
    private function buildJadwalTable(array $sec): string
    {
        $jmlKol = ((int) ($sec['jumlah_kolom'] ?? 3)) === 4 ? 4 : 3;
        $h1     = trim((string) ($sec['header_1'] ?? ($jmlKol === 4 ? 'Hari / Sesi' : 'No'))) ?: 'No';
        $h2     = trim((string) ($sec['header_2'] ?? 'Waktu')) ?: 'Waktu';
        $h3     = trim((string) ($sec['header_3'] ?? 'Materi / Kegiatan')) ?: 'Materi / Kegiatan';
        $h4     = trim((string) ($sec['header_4'] ?? 'Narasumber / Ket')) ?: 'Narasumber / Ket';

        $cols  = $jmlKol === 4
            ? $this->computeWidthsByRatios([0.16, 0.20, 0.42, 0.22])
            : $this->computeWidthsByRatios([0.08, 0.24, 0.68]);
        $heads = $jmlKol === 4 ? [$h1, $h2, $h3, $h4] : [$h1, $h2, $h3];

        $rowsXml = $this->buildHeaderRowXml($cols, $heads);
        $rawRows = is_array($sec['rows'] ?? null) ? $sec['rows'] : [];
        if (empty($rawRows)) {
            $rawRows = [['kol1' => '1', 'kol2' => '08.00 - 09.30', 'kol3' => '-', 'kol4' => '']];
        }

        foreach ($rawRows as $r) {
            if (! is_array($r)) {
                continue;
            }
            $c1 = trim((string) ($r['kol1'] ?? ''));
            $c2 = trim((string) ($r['kol2'] ?? ''));
            $c3 = trim((string) ($r['kol3'] ?? ''));
            $c4 = trim((string) ($r['kol4'] ?? ''));
            $isFullBanner = ! empty($r['is_banner']);

            if ($c1 === '' && $c2 === '' && $c3 === '' && $c4 === '') {
                continue;
            }

            if ($isFullBanner) {
                $bannerText = $c3 !== '' ? $c3 : ($c1 !== '' ? $c1 : $c2);
                $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
                $rowsXml .= $this->borderedCellSpan(array_sum($cols), $jmlKol, $this->paragraph($this->run($bannerText, true), 'center', 24, 24, 240), 'center', 'EFEFEF');
                $rowsXml .= '</w:tr>';
                continue;
            }

            $rowsXml .= '<w:tr><w:trPr><w:cantSplit/></w:trPr>';
            $rowsXml .= $this->borderedCell($cols[0], $this->paragraph($this->run($c1), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[1], $this->paragraph($this->run($c2), 'center', 20, 20, 240), 'center');
            $rowsXml .= $this->borderedCell($cols[2], $this->paragraph($this->run($c3), 'left', 20, 20, 240), 'center');
            if ($jmlKol === 4) {
                $rowsXml .= $this->borderedCell($cols[3], $this->paragraph($this->run($c4), 'center', 20, 20, 240), 'center');
            }
            $rowsXml .= '</w:tr>';
        }

        return $this->wrapBorderedTable($cols, $rowsXml);
    }

    /**
     * Tipe 4: Gambar / Bagan Struktur Organisasi / Alur Kerja pada halaman Lampiran.
     */
    private function buildLampiranGambarXml(array $sec): string
    {
        $alignRaw = strtolower(trim((string) ($sec['perataan'] ?? 'center')));
        $align    = in_array($alignRaw, ['left', 'center', 'right'], true) ? $alignRaw : 'center';
        $ket      = trim((string) ($sec['keterangan'] ?? ''));

        $parsed = $this->parseImageDataUri((string) ($sec['gambar_data_uri'] ?? ''), 4 * 1024 * 1024, false);
        if ($parsed === null) {
            $xml = $this->paragraph($this->run('[Belum ada gambar / bagan diunggah]', false, true), $align, 40, 80, 240);
            if ($ket !== '') {
                $xml .= $this->paragraph($this->run($ket, false, true), $align, 20, 60, 240);
            }
            return $xml;
        }

        $contentWidthCm = max(6.0, $this->contentWTwips / self::TWIPS_PER_CM);
        $reqWidthCm     = is_numeric($sec['lebar_cm'] ?? null) ? (float) $sec['lebar_cm'] : 16.0;
        $widthCm        = max(3.0, min($contentWidthCm, $reqWidthCm));

        $cxEmu    = (int) round($widthCm * self::EMU_PER_CM);
        $cyEmu    = (int) round($cxEmu * ($parsed['height'] / max(1, $parsed['width'])));
        $maxCyEmu = (int) round(20.0 * self::EMU_PER_CM);
        if ($cyEmu > $maxCyEmu) {
            $scale = $maxCyEmu / $cyEmu;
            $cyEmu = $maxCyEmu;
            $cxEmu = (int) round($cxEmu * $scale);
        }

        $idx   = count($this->extraMediaImages) + 1;
        $relId = 'rIdLampImg' . $idx;
        $fname = 'lampiran_img_' . $idx . '.' . $parsed['ext'];
        $this->extraMediaImages[] = [
            'relId'    => $relId,
            'filename' => $fname,
            'bytes'    => $parsed['bytes'],
        ];

        $drawing = $this->buildInlineImageDrawingXml($relId, max(100000, $cxEmu), max(100000, $cyEmu), $fname);
        $xml     = $this->paragraph($drawing, $align, 60, ($ket !== '' ? 40 : 80), 240, 0, ($ket !== ''));
        if ($ket !== '') {
            $xml .= $this->paragraph($this->run($ket, false, true), $align, 0, 80, 240);
        }

        return $xml;
    }

    private function parseJpNumber(string $val): ?float
    {
        $clean = str_replace(',', '.', trim($val));
        if ($clean === '' || $clean === '-' || ! is_numeric($clean)) {
            return null;
        }
        return (float) $clean;
    }

    private function formatJpNumber(float $num): string
    {
        if (abs($num - round($num)) < 0.001) {
            return (string) (int) round($num);
        }
        return str_replace('.', ',', rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.'));
    }

    private function indexToAlpha(int $idx): string
    {
        $idx = max(0, $idx);
        $letters = '';
        do {
            $rem = $idx % 26;
            $letters = chr(97 + $rem) . $letters;
            $idx = intdiv($idx, 26) - 1;
        } while ($idx >= 0);

        return $letters;
    }

    private function computeColumnWidths(int $jumlahKolom): array
    {
        $ratios = match ($jumlahKolom) {
            2       => [0.085, 0.915],
            3       => [0.070, 0.530, 0.400],
            5       => [0.065, 0.350, 0.205, 0.225, 0.155],
            default => [0.070, 0.380, 0.260, 0.290],
        };
        return $this->computeWidthsByRatios($ratios);
    }

    private function computeWidthsByRatios(array $ratios): array
    {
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
        return $this->paragraph($drawing, 'center', 0, 120, 240, 0, true);
    }

    private function buildKopFallbackText(): string
    {
        $xml = $this->paragraph($this->run('KEMENTERIAN PENDIDIKAN DASAR DAN MENENGAH', true), 'center', 0, 20, 240, 0, true);
        $xml .= $this->paragraph($this->run('BALAI GURU DAN TENAGA KEPENDIDIKAN PROVINSI LAMPUNG', true), 'center', 0, 20, 240, 0, true);
        $xml .= $this->paragraph($this->run('Jalan Cut Meutia No. 23, Telukbetung Utara, Bandar Lampung 35214 | Telp. (0721) 485828', false), 'center', 0, 120, 240, 0, true);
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
        $tcPr = '<w:tcPr><w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>';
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

    private function borderedCellSpan(int $widthTwips, int $gridSpan, string $innerParagraphs, string $vAlign = 'center', ?string $fillHex = null): string
    {
        $tcPr = '<w:tcPr>'
            . '<w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>'
            . '<w:gridSpan w:val="' . max(1, $gridSpan) . '"/>';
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
            . '<Default Extension="jpg" ContentType="image/jpeg"/>'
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

    /**
     * @param array<int, array{relId:string, filename:string, bytes:string}> $extraImages
     */
    private function buildDocumentRelsXml(bool $hasKopImg, bool $hasTtdImg, array $extraImages = []): string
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
        foreach ($extraImages as $img) {
            $xml .= '<Relationship Id="' . $this->escXml($img['relId']) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/' . $this->escXml($img['filename']) . '"/>';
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
