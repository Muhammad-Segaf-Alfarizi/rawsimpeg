<?php

namespace App\Libraries;

use RuntimeException;
use ZipArchive;

/**
 * Generator Dokumen Microsoft Word (.docx) Murni (Native OOXML) untuk:
 * 1. Surat Pernyataan Atasan Langsung Bagi Pegawai Yang Terlambat Hadir
 *    - Template JF PTP (Atasan Langsung: Kepala BGTK Provinsi Lampung)
 *    - Template Pelaksana / Selain PTP (Atasan Langsung: Kasubbag Umum BGTK Provinsi Lampung)
 * 2. Surat Pernyataan Atasan Langsung Bagi Pegawai Yang Lupa Mengisi Daftar Hadir
 *    - Menyesuaikan Atasan Langsung otomatis (PTP -> Kepala BGTK, Selain PTP -> Kasubbag Umum)
 */
class SuratKehadiranDocxGenerator
{
    private const PAGE_W_TWIPS = 11907; // 21.0 cm (A4)
    private const PAGE_H_TWIPS = 16839; // 29.7 cm (A4)

    private const MARGIN_TOP_TWIPS    = 568;  // ~1.0 cm (sesuai template asli)
    private const MARGIN_BOTTOM_TWIPS = 992;  // ~1.75 cm (agar seluruh isi + tembusan pas 1 halaman A4)
    private const MARGIN_LEFT_TWIPS   = 1134; // 2.0 cm
    private const MARGIN_RIGHT_TWIPS  = 1134; // 2.0 cm
    private const CONTENT_W_TWIPS     = 9639; // 11907 - 1134 - 1134

    // Dimensi Kop BGTK Provinsi Lampung (rasio asli 723 x 103 px)
    private const KOP_CX_EMU = 6120000;
    private const KOP_CY_EMU = 871867;

    private const FONT_NAME          = 'Times New Roman';
    private const FONT_SIZE_HALF_PT  = 24; // 12 pt

    /**
     * Hasilkan binary string file .docx siap diunduh.
     *
     * @param array<string, mixed> $data
     */
    public function generate(array $data): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive belum aktif di server.');
        }

        $kopPath   = FCPATH . 'assets/img/kop_bgtk_lampung.png';
        $hasKopImg = is_file($kopPath);

        $tmpFile = tempnam(sys_get_temp_dir(), 'surat_hadir_bgtk_');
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
        $zip->addFromString('word/_rels/document.xml.rels', $this->buildDocumentRelsXml($hasKopImg));
        $zip->addFromString('word/styles.xml', $this->buildStylesXml());
        $zip->addFromString('word/settings.xml', $this->buildSettingsXml());

        if ($hasKopImg) {
            $zip->addFile($kopPath, 'word/media/kop_bgtk_lampung.png');
        }

        $zip->addFromString('word/document.xml', $this->buildDocumentXml($data, $hasKopImg));
        $zip->close();

        $binary = (string) file_get_contents($tmpFile);
        @unlink($tmpFile);

        return $binary;
    }

    /**
     * @param array<string, mixed> $d
     */
    private function buildDocumentXml(array $d, bool $hasKopImg): string
    {
        $jenisSurat   = (($d['jenis_surat'] ?? 'terlambat') === 'lupa_absen') ? 'lupa_absen' : 'terlambat';
        $isPtp        = (($d['kategori_pegawai'] ?? 'pelaksana') === 'ptp');

        $tahunSurat   = trim((string) ($d['tahun_surat'] ?? date('Y'))) ?: date('Y');
        $nomorSurat   = trim((string) ($d['nomor_surat'] ?? ''));
        $atasanNama   = trim((string) ($d['atasan_nama'] ?? ''));
        $atasanNip    = trim((string) ($d['atasan_nip'] ?? ''));
        $atasanPangkat = trim((string) ($d['atasan_pangkat'] ?? ''));
        $atasanJabatan = trim((string) ($d['atasan_jabatan'] ?? ''));
        $atasanLabelTtd = trim((string) ($d['atasan_label_ttd'] ?? ($isPtp ? 'Kepala,' : 'Kasubbag Umum,')));

        $pegawaiNama     = trim((string) ($d['pegawai_nama'] ?? ''));
        $pegawaiNip      = trim((string) ($d['pegawai_nip'] ?? ''));
        $pegawaiGolongan = trim((string) ($d['pegawai_golongan'] ?? '-'));
        $pegawaiJabatan  = trim((string) ($d['pegawai_jabatan'] ?? '-'));

        $hari                = trim((string) ($d['hari'] ?? ''));
        $tanggalKejadianIndo = trim((string) ($d['tanggal_kejadian_indo'] ?? ''));
        $pukulWib            = trim((string) ($d['pukul_wib'] ?? ''));
        $alasan              = trim((string) ($d['alasan'] ?? ''));
        $waktuAbsen          = (($d['waktu_absen'] ?? 'pulang') === 'datang') ? 'datang' : 'pulang';
        $tanggalSuratIndo    = trim((string) ($d['tanggal_surat_indo'] ?? ''));

        $subJudul = ($jenisSurat === 'lupa_absen')
            ? 'BAGI PEGAWAI YANG LUPA MENGISI DAFTAR HADIR'
            : 'BAGI PEGAWAI YANG TERLAMBAT HADIR';

        $body = '';

        // 1. Kop Surat BGTK Provinsi Lampung
        if ($hasKopImg) {
            $body .= $this->buildKopImageParagraph();
        }

        // 2. Judul & Nomor Surat
        $body .= $this->pText('SURAT PERNYATAAN ATASAN LANGSUNG', [
            'align'  => 'center',
            'bold'   => true,
            'before' => 140,
            'after'  => 0,
            'line'   => 260,
        ]);
        $body .= $this->pText($subJudul, [
            'align'  => 'center',
            'bold'   => true,
            'before' => 0,
            'after'  => 0,
            'line'   => 260,
        ]);
        $body .= $this->pText(self::formatNomorSuratLine($nomorSurat, $tahunSurat), [
            'align'  => 'center',
            'bold'   => false,
            'before' => 0,
            'after'  => 180,
            'line'   => 260,
        ]);

        // 3. Blok Identitas Atasan Langsung
        $body .= $this->pText('Yang bertanda tangan dibawah ini :', [
            'align'  => 'both',
            'before' => 0,
            'after'  => 80,
        ]);

        $body .= $this->buildBiodataTable([
            ['Nama', $atasanNama],
            ['NIP', $atasanNip],
            ['Pangkat/Golongan Ruang', $atasanPangkat],
            ['Jabatan', $atasanJabatan],
        ]);

        // 4. Blok Identitas Pegawai
        $body .= $this->pText('menyatakan dengan sesungguhnya bahwa pegawai dibawah ini :', [
            'align'  => 'both',
            'before' => 140,
            'after'  => 80,
        ]);

        $pegawaiRows = [
            ['Nama', $pegawaiNama],
            ['NIP', $pegawaiNip],
        ];
        if ($isPtp) {
            $pegawaiRows[] = ['Pangkat/Gol', $pegawaiGolongan !== '' ? $pegawaiGolongan : '-'];
        }
        $pegawaiRows[] = ['Jabatan', $pegawaiJabatan !== '' ? $pegawaiJabatan : '-'];

        $body .= $this->buildBiodataTable($pegawaiRows);

        // 5. Kalimat Inti Kejadian (Terlambat Hadir vs Lupa Mengisi Daftar Hadir)
        if ($jenisSurat === 'lupa_absen') {
            $kalimatInti = sprintf(
                'Pada hari %s tanggal %s benar-benar %s pada pukul %s WIB',
                $hari,
                $tanggalKejadianIndo,
                $waktuAbsen,
                $pukulWib
            );
            $body .= $this->pText($kalimatInti, [
                'align'  => 'both',
                'before' => 140,
                'after'  => 140,
            ]);
        } else {
            $kalimatInti = sprintf(
                'Pada hari %s tanggal %s terlambat hadir pada pukul %s WIB',
                $hari,
                $tanggalKejadianIndo,
                $pukulWib
            );
            $body .= $this->pText($kalimatInti, [
                'align'  => 'both',
                'before' => 140,
                'after'  => 40,
            ]);

            $teksAlasan = $alasan !== ''
                ? ('dengan alasan : ' . $alasan)
                : 'dengan alasan : ........................................................................................';

            $body .= $this->pText($teksAlasan, [
                'align'  => 'both',
                'before' => 0,
                'after'  => 140,
            ]);
        }

        // 6. Pernyataan Disiplin & Penutup
        $pernyataan = 'Surat pernyataan ini saya buat dengan sesungguhnya dengan mengingat sumpah jabatan, '
            . 'dan apabila dikemudian hari, isi pernyataan ini tidak benar, yang mengakibatkan kerugian terhadap Negara, '
            . 'maka saya bersedia menanggung kerugian tersebut dan dikenakan sanksi sesuai Peraturan Pemerintah '
            . 'Nomor 53 Tahun 2010 tentang Disiplin Pegawai Negeri Sipil.';

        $body .= $this->pText($pernyataan, [
            'align'  => 'both',
            'before' => 0,
            'after'  => 140,
        ]);

        $body .= $this->pText('Demikian untuk dipergunakan sebagaimana mestinya :', [
            'align'  => 'both',
            'before' => 0,
            'after'  => 160,
        ]);

        // 7. Blok Tanda Tangan 2 Kolom (Kiri: Atasan Langsung, Kanan: Hormat Saya / Pegawai)
        $body .= $this->buildSignatureTable(
            $tanggalSuratIndo,
            $atasanLabelTtd,
            $atasanNama,
            $atasanNip,
            $pegawaiNama,
            $pegawaiNip
        );

        // 8. Tembusan
        $body .= $this->pText('Tembusan:', [
            'align'  => 'both',
            'before' => 240,
            'after'  => 0,
        ]);
        $body .= $this->pText('Kasubbag Umum BGTK Provinsi Lampung', [
            'align'  => 'both',
            'before' => 0,
            'after'  => 0,
        ]);

        $sectPr = '<w:sectPr>'
            . '<w:pgSz w:w="' . self::PAGE_W_TWIPS . '" w:h="' . self::PAGE_H_TWIPS . '"/>'
            . '<w:pgMar w:top="' . self::MARGIN_TOP_TWIPS . '" w:right="' . self::MARGIN_RIGHT_TWIPS
            . '" w:bottom="' . self::MARGIN_BOTTOM_TWIPS . '" w:left="' . self::MARGIN_LEFT_TWIPS
            . '" w:header="561" w:footer="720" w:gutter="0"/>'
            . '</w:sectPr>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" '
            . 'xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" '
            . 'xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
            . 'xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<w:body>' . $body . $sectPr . '</w:body>'
            . '</w:document>';
    }

    /**
     * Tabel biodata tanpa garis (Label | : | Nilai) agar titik dua sejajar rapi.
     *
     * @param list<array{0:string, 1:string}> $rows
     */
    private function buildBiodataTable(array $rows): string
    {
        $col1 = 3100;
        $col2 = 220;
        $col3 = self::CONTENT_W_TWIPS - $col1 - $col2;

        $trXml = '';
        foreach ($rows as [$label, $val]) {
            $trXml .= '<w:tr>'
                . $this->tcText($col1, $label)
                . $this->tcText($col2, ':')
                . $this->tcText($col3, $val)
                . '</w:tr>';
        }

        return '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . self::CONTENT_W_TWIPS . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . $this->borderlessXml('w:tblBorders')
            . '<w:tblCellMar>'
            . '<w:top w:w="15" w:type="dxa"/>'
            . '<w:left w:w="0" w:type="dxa"/>'
            . '<w:bottom w:w="15" w:type="dxa"/>'
            . '<w:right w:w="40" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '</w:tblPr>'
            . '<w:tblGrid>'
            . '<w:gridCol w:w="' . $col1 . '"/>'
            . '<w:gridCol w:w="' . $col2 . '"/>'
            . '<w:gridCol w:w="' . $col3 . '"/>'
            . '</w:tblGrid>'
            . $trXml
            . '</w:tbl>';
    }

    private function buildSignatureTable(
        string $tanggalSuratIndo,
        string $atasanLabelTtd,
        string $atasanNama,
        string $atasanNip,
        string $pegawaiNama,
        string $pegawaiNip
    ): string {
        $colLeft  = 5200;
        $colRight = self::CONTENT_W_TWIPS - $colLeft; // 4439

        $leftParagraphs = [
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('Mengetahui,', ['after' => 0, 'line' => 260]),
            $this->pText($atasanLabelTtd, ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText($atasanNama, ['after' => 0, 'line' => 260]),
            $this->pText($atasanNip !== '' ? ('NIP.' . $atasanNip) : '', ['after' => 0, 'line' => 260]),
        ];

        $rightParagraphs = [
            $this->pText('Bandar Lampung, ' . $tanggalSuratIndo, ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('Hormat Saya,', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText($pegawaiNama, ['after' => 0, 'line' => 260]),
            $this->pText($pegawaiNip !== '' ? ('NIP.' . $pegawaiNip) : '', ['after' => 0, 'line' => 260]),
        ];

        return '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . self::CONTENT_W_TWIPS . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . $this->borderlessXml('w:tblBorders')
            . '<w:tblCellMar>'
            . '<w:top w:w="0" w:type="dxa"/>'
            . '<w:left w:w="0" w:type="dxa"/>'
            . '<w:bottom w:w="0" w:type="dxa"/>'
            . '<w:right w:w="40" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '</w:tblPr>'
            . '<w:tblGrid>'
            . '<w:gridCol w:w="' . $colLeft . '"/>'
            . '<w:gridCol w:w="' . $colRight . '"/>'
            . '</w:tblGrid>'
            . '<w:tr>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colLeft . '" w:type="dxa"/>' . $this->borderlessXml('w:tcBorders') . '</w:tcPr>' . implode('', $leftParagraphs) . '</w:tc>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colRight . '" w:type="dxa"/>' . $this->borderlessXml('w:tcBorders') . '</w:tcPr>' . implode('', $rightParagraphs) . '</w:tc>'
            . '</w:tr>'
            . '</w:tbl>';
    }

    private function tcText(int $widthTwips, string $text): string
    {
        return '<w:tc>'
            . '<w:tcPr><w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>' . $this->borderlessXml('w:tcBorders') . '</w:tcPr>'
            . $this->pText($text, ['align' => 'left', 'before' => 0, 'after' => 0, 'line' => 260])
            . '</w:tc>';
    }

    /**
     * @param array{align?:string, bold?:bool, before?:int, after?:int, line?:int} $opts
     */
    private function pText(string $text, array $opts = []): string
    {
        $align  = $opts['align'] ?? 'left';
        $bold   = ! empty($opts['bold']);
        $before = (int) ($opts['before'] ?? 0);
        $after  = (int) ($opts['after'] ?? 0);
        $line   = (int) ($opts['line'] ?? 276);

        $pPr = '<w:pPr>'
            . '<w:spacing w:before="' . $before . '" w:after="' . $after . '" w:line="' . $line . '" w:lineRule="auto"/>'
            . '<w:jc w:val="' . $align . '"/>'
            . '</w:pPr>';

        if ($text === '') {
            return '<w:p>' . $pPr . '</w:p>';
        }

        $rPr = '<w:rPr>'
            . '<w:rFonts w:ascii="' . self::FONT_NAME . '" w:hAnsi="' . self::FONT_NAME . '" w:eastAsia="' . self::FONT_NAME . '" w:cs="' . self::FONT_NAME . '"/>'
            . ($bold ? '<w:b/><w:bCs/>' : '')
            . '<w:color w:val="000000"/>'
            . '<w:sz w:val="' . self::FONT_SIZE_HALF_PT . '"/>'
            . '<w:szCs w:val="' . self::FONT_SIZE_HALF_PT . '"/>'
            . '</w:rPr>';

        return '<w:p>' . $pPr . '<w:r>' . $rPr . '<w:t xml:space="preserve">' . $this->xmlEsc($text) . '</w:t></w:r></w:p>';
    }

    private function buildKopImageParagraph(): string
    {
        $cx = self::KOP_CX_EMU;
        $cy = self::KOP_CY_EMU;

        return '<w:p>'
            . '<w:pPr><w:spacing w:before="0" w:after="0" w:line="240" w:lineRule="auto"/><w:jc w:val="center"/></w:pPr>'
            . '<w:r><w:rPr><w:noProof/></w:rPr>'
            . '<w:drawing>'
            . '<wp:inline distT="0" distB="0" distL="0" distR="0">'
            . '<wp:extent cx="' . $cx . '" cy="' . $cy . '"/>'
            . '<wp:effectExtent l="0" t="0" r="0" b="0"/>'
            . '<wp:docPr id="1" name="Kop BGTK Provinsi Lampung"/>'
            . '<wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect="1"/></wp:cNvGraphicFramePr>'
            . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<pic:pic>'
            . '<pic:nvPicPr><pic:cNvPr id="1" name="kop_bgtk_lampung.png"/><pic:cNvPicPr/></pic:nvPicPr>'
            . '<pic:blipFill><a:blip r:embed="rIdKop"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill>'
            . '<pic:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="' . $cx . '" cy="' . $cy . '"/></a:xfrm>'
            . '<a:prstGeom prst="rect"><a:avLst/></a:prstGeom></pic:spPr>'
            . '</pic:pic>'
            . '</a:graphicData></a:graphic>'
            . '</wp:inline>'
            . '</w:drawing>'
            . '</w:r></w:p>';
    }

    private function borderlessXml(string $tag): string
    {
        return '<' . $tag . '>'
            . '<w:top w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:left w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:right w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideH w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:insideV w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '</' . $tag . '>';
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

    private function buildDocumentRelsXml(bool $hasKopImg): string
    {
        $rels = '<Relationship Id="rIdStyles" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rIdSettings" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/settings" Target="settings.xml"/>';

        if ($hasKopImg) {
            $rels .= '<Relationship Id="rIdKop" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="media/kop_bgtk_lampung.png"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $rels
            . '</Relationships>';
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:docDefaults>'
            . '<w:rPrDefault><w:rPr>'
            . '<w:rFonts w:ascii="' . self::FONT_NAME . '" w:hAnsi="' . self::FONT_NAME . '" w:eastAsia="' . self::FONT_NAME . '" w:cs="' . self::FONT_NAME . '"/>'
            . '<w:sz w:val="' . self::FONT_SIZE_HALF_PT . '"/>'
            . '<w:szCs w:val="' . self::FONT_SIZE_HALF_PT . '"/>'
            . '<w:lang w:val="id-ID"/>'
            . '</w:rPr></w:rPrDefault>'
            . '<w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="276" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
            . '</w:docDefaults>'
            . '<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/></w:style>'
            . '</w:styles>';
    }

    private function buildSettingsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:settings xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            . '<w:zoom w:percent="100"/>'
            . '<w:defaultTabStop w:val="720"/>'
            . '</w:settings>';
    }

    public static function formatNomorSuratLine(string $rawNomor, string $tahun): string
    {
        $clean = trim($rawNomor);
        $clean = trim((string) preg_replace('/^(?:nomor|no\.?)\s*:?\s*/iu', '', $clean));
        if ($clean === '') {
            return 'NOMOR :         /B7.12/KP.16/' . $tahun;
        }
        if (strpos($clean, '/') === false) {
            return 'NOMOR : ' . $clean . '/B7.12/KP.16/' . $tahun;
        }
        return 'NOMOR : ' . $clean;
    }

    private function xmlEsc(string $str): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $str) ?? $str;
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
