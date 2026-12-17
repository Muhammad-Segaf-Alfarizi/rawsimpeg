<?php

namespace App\Libraries;

use RuntimeException;
use ZipArchive;

/**
 * Generator Dokumen Microsoft Word (.docx) Murni (Native OOXML) untuk Paket Surat Cuti ASN (3 Halaman A4):
 * - Halaman 1: SURAT IZIN CUTI (ditandatangani Kepala BGTK)
 * - Halaman 2: SURAT PERMOHONAN CUTI + Kotak Catatan Kepegawaian / Pertimbangan / Keputusan
 * - Halaman 3: FORMULIR PERMINTAAN DAN PEMBERIAN CUTI (Tabel I s.d. VIII)
 *
 * Mendukung seluruh 6 jenis cuti resmi ASN (PNS & PPPK) menggunakan template 3 halaman yang sama.
 */
class SuratCutiDocxGenerator
{
    /**
     * Daftar 6 jenis cuti ASN (sumber kebenaran tunggal untuk controller, generator DOCX, dan Live Preview).
     *
     * @var array<string, array<string, mixed>>
     */
    public const JENIS_CUTI_MAP = [
        'cuti_tahunan' => [
            'no'                 => 1,
            'slug'               => 'cuti_tahunan',
            'label'              => 'Cuti Tahunan',
            'lower'              => 'cuti tahunan',
            'upper'              => 'CUTI TAHUNAN',
            'validator_label'    => 'Cuti Tahunan',
            'file_prefix'        => 'Surat_Cuti_Tahunan_',
            'is_hari_kerja'      => true,
            'satuan_lama'        => 'hari kerja',
            'pakai_untuk_tahun'  => true,
            'pns_only'           => false,
            'min_mk_tahun'       => 0,
            'max_kalender'       => 0,
            'alasan_placeholder' => 'Contoh: Urusan keluarga',
        ],
        'cuti_besar' => [
            'no'                 => 2,
            'slug'               => 'cuti_besar',
            'label'              => 'Cuti Besar',
            'lower'              => 'cuti besar',
            'upper'              => 'CUTI BESAR',
            'validator_label'    => 'Cuti Besar',
            'file_prefix'        => 'Surat_Cuti_Besar_',
            'is_hari_kerja'      => false,
            'satuan_lama'        => 'hari',
            'pakai_untuk_tahun'  => false,
            'pns_only'           => true,
            'min_mk_tahun'       => 5,
            'max_kalender'       => 93,
            'alasan_placeholder' => 'Contoh: Menunaikan ibadah haji / keperluan keagamaan',
        ],
        'cuti_sakit' => [
            'no'                 => 3,
            'slug'               => 'cuti_sakit',
            'label'              => 'Cuti Sakit',
            'lower'              => 'cuti sakit',
            'upper'              => 'CUTI SAKIT',
            'validator_label'    => 'Cuti Sakit',
            'file_prefix'        => 'Surat_Cuti_Sakit_',
            'is_hari_kerja'      => false,
            'satuan_lama'        => 'hari',
            'pakai_untuk_tahun'  => false,
            'pns_only'           => false,
            'min_mk_tahun'       => 0,
            'max_kalender'       => 548,
            'alasan_placeholder' => 'Contoh: Pemulihan kesehatan sesuai surat keterangan dokter',
        ],
        'cuti_melahirkan' => [
            'no'                 => 4,
            'slug'               => 'cuti_melahirkan',
            'label'              => 'Cuti Melahirkan',
            'lower'              => 'cuti melahirkan',
            'upper'              => 'CUTI MELAHIRKAN',
            'validator_label'    => 'Cuti Melahirkan',
            'file_prefix'        => 'Surat_Cuti_Melahirkan_',
            'is_hari_kerja'      => false,
            'satuan_lama'        => 'hari',
            'pakai_untuk_tahun'  => false,
            'pns_only'           => false,
            'min_mk_tahun'       => 0,
            'max_kalender'       => 93,
            'alasan_placeholder' => 'Contoh: Persalinan kelahiran anak',
        ],
        'cuti_alasan_penting' => [
            'no'                 => 5,
            'slug'               => 'cuti_alasan_penting',
            'label'              => 'Cuti Karena Alasan Penting',
            'lower'              => 'cuti karena alasan penting',
            'upper'              => 'CUTI KARENA ALASAN PENTING',
            'validator_label'    => 'Cuti Karena Alasan Penting',
            'file_prefix'        => 'Surat_Cuti_Alasan_Penting_',
            'is_hari_kerja'      => false,
            'satuan_lama'        => 'hari',
            'pakai_untuk_tahun'  => false,
            'pns_only'           => true,
            'min_mk_tahun'       => 0,
            'max_kalender'       => 31,
            'alasan_placeholder' => 'Contoh: Mendampingi keluarga inti sakit keras di rumah sakit',
        ],
        'cuti_luar_tanggungan_negara' => [
            'no'                 => 6,
            'slug'               => 'cuti_luar_tanggungan_negara',
            'label'              => 'Cuti di Luar Tanggungan Negara',
            'lower'              => 'cuti di luar tanggungan negara',
            'upper'              => 'CUTI DI LUAR TANGGUNGAN NEGARA',
            'validator_label'    => 'Cuti di Luar Tanggungan Negara',
            'file_prefix'        => 'Surat_Cuti_CLTN_',
            'is_hari_kerja'      => false,
            'satuan_lama'        => 'hari',
            'pakai_untuk_tahun'  => false,
            'pns_only'           => true,
            'min_mk_tahun'       => 5,
            'max_kalender'       => 1462,
            'alasan_placeholder' => 'Contoh: Alasan pribadi dan mendesak mendampingi pasangan bertugas',
        ],
    ];

    /**
     * Cari metadata jenis cuti berdasarkan slug atau label manusia (mengembalikan null jika tidak dikenal).
     *
     * @return array<string, mixed>|null
     */
    public static function findJenisCutiMeta(string $raw): ?array
    {
        $norm = strtolower(trim($raw));
        if ($norm === '') {
            return self::JENIS_CUTI_MAP['cuti_tahunan'];
        }
        if (isset(self::JENIS_CUTI_MAP[$norm])) {
            return self::JENIS_CUTI_MAP[$norm];
        }

        $aliases = [
            'cuti tahunan'                   => 'cuti_tahunan',
            'tahunan'                        => 'cuti_tahunan',
            'cuti besar'                     => 'cuti_besar',
            'besar'                          => 'cuti_besar',
            'cuti sakit'                     => 'cuti_sakit',
            'sakit'                          => 'cuti_sakit',
            'cuti melahirkan'                => 'cuti_melahirkan',
            'melahirkan'                     => 'cuti_melahirkan',
            'cuti alasan penting'            => 'cuti_alasan_penting',
            'cuti karena alasan penting'     => 'cuti_alasan_penting',
            'cap'                            => 'cuti_alasan_penting',
            'cuti di luar tanggungan negara' => 'cuti_luar_tanggungan_negara',
            'cuti diluar tanggungan negara'  => 'cuti_luar_tanggungan_negara',
            'cltn'                           => 'cuti_luar_tanggungan_negara',
        ];

        $slug = $aliases[$norm] ?? null;
        return $slug !== null ? self::JENIS_CUTI_MAP[$slug] : null;
    }

    /**
     * Resolve metadata jenis cuti dengan fallback aman ke `cuti_tahunan`.
     *
     * @return array<string, mixed>
     */
    public static function resolveJenisCutiMeta(string $raw): array
    {
        return self::findJenisCutiMeta($raw) ?? self::JENIS_CUTI_MAP['cuti_tahunan'];
    }
    private const PAGE_W_TWIPS = 11907; // 21.0 cm (A4)
    private const PAGE_H_TWIPS = 16839; // 29.7 cm (A4)

    // Margin Halaman 1 & 2 (12 pt)
    private const M1_TOP    = 567;  // 1.0 cm
    private const M1_RIGHT  = 1021; // 1.8 cm
    private const M1_BOTTOM = 851;  // 1.5 cm
    private const M1_LEFT   = 1134; // 2.0 cm
    private const W1_CONTENT = 9752; // 11907 - 1134 - 1021

    // Margin Halaman 3 Formulir (10.5 pt, agar 8 tabel muat utuh 1 halaman A4)
    private const M3_TOP    = 510;  // 0.9 cm
    private const M3_RIGHT  = 851;  // 1.5 cm
    private const M3_BOTTOM = 510;  // 0.9 cm
    private const M3_LEFT   = 851;  // 1.5 cm
    private const W3_CONTENT = 10205; // 11907 - 851 - 851

    // Dimensi Kop BGTK Provinsi Lampung (rasio asli 723 x 103 px)
    private const KOP_CX_EMU = 6192000; // ~17.2 cm
    private const KOP_CY_EMU = 882124;

    private const FONT_NAME = 'Times New Roman';
    private const SZ_12PT   = 24;
    private const SZ_10_5PT = 21;

    private const UNIT_KERJA = 'Balai Guru dan Tenaga Kependidikan Provinsi Lampung';

    /**
     * Format nomor surat izin cuti (opsional):
     * - Kosong -> '' (ruang kosong seperti template)
     * - Hanya nomor urut tanpa '/' -> '{urut}/B7.12/KP.11/{tahun}'
     * - Sudah mengandung '/' -> tampil apa adanya tanpa duplikasi label 'Nomor :'
     */
    public static function formatNomorSuratCuti(string $rawNomor, string $tahun): string
    {
        $clean = trim($rawNomor);
        $clean = trim((string) preg_replace('/^(?:nomor|no\.?)\s*:?\s*/iu', '', $clean));
        if ($clean === '') {
            return '';
        }
        if (strpos($clean, '/') === false) {
            return $clean . '/B7.12/KP.11/' . $tahun;
        }
        return $clean;
    }

    /**
     * Hasilkan binary string file .docx 3 halaman siap diunduh.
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

        $tmpFile = tempnam(sys_get_temp_dir(), 'surat_cuti_bgtk_');
        if ($tmpFile === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk dokumen Word Surat Cuti.');
        }

        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            throw new RuntimeException('Gagal menginisialisasi arsip DOCX Surat Cuti.');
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
        $meta             = self::resolveJenisCutiMeta((string) ($d['jenis_cuti'] ?? 'cuti_tahunan'));
        $jenisSlug        = (string) $meta['slug'];
        $jenisLabel       = (string) $meta['label'];
        $jenisLower       = (string) $meta['lower'];
        $perihalIzin      = 'SURAT IZIN ' . (string) $meta['upper'];
        $satuanLama       = (string) $meta['satuan_lama'];
        $pakaiUntukTahun  = ! empty($meta['pakai_untuk_tahun']);

        $tahunCuti        = trim((string) ($d['tahun_cuti'] ?? date('Y'))) ?: date('Y');
        $nomorFormatted   = self::formatNomorSuratCuti((string) ($d['nomor_surat'] ?? ''), $tahunCuti);
        $lampiran         = trim((string) ($d['lampiran'] ?? ''));
        $tanggalSuratIndo = trim((string) ($d['tanggal_surat_indo'] ?? ''));

        $statusPegawai    = strtoupper(trim((string) ($d['status_pegawai'] ?? 'PNS')));
        $sebutanPegawai   = ($statusPegawai === 'PPPK')
            ? 'Pegawai Pemerintah dengan Perjanjian Kerja'
            : 'Pegawai Negeri Sipil';

        $pegawaiNama      = trim((string) ($d['pegawai_nama'] ?? ''));
        $pegawaiNip       = trim((string) ($d['pegawai_nip'] ?? ''));
        $pegawaiGolongan  = trim((string) ($d['pegawai_golongan'] ?? '-')) ?: '-';
        $pegawaiJabatan   = trim((string) ($d['pegawai_jabatan'] ?? '-')) ?: '-';
        $masaKerja        = trim((string) ($d['masa_kerja'] ?? ''));

        $lamaHari         = max(1, (int) ($d['lama_hari'] ?? 1));
        $terbilangHari    = trim((string) ($d['terbilang_hari'] ?? 'Satu'));
        $rentangTanggal   = trim((string) ($d['rentang_tanggal_indo'] ?? ''));
        $tglMulaiIndo     = trim((string) ($d['tanggal_mulai_indo'] ?? ''));
        $tglSelesaiIndo   = trim((string) ($d['tanggal_selesai_indo'] ?? ''));

        $alasanCuti       = trim((string) ($d['alasan_cuti'] ?? ''));
        $alamatCuti       = trim((string) ($d['alamat_cuti'] ?? ''));
        $noTelp           = trim((string) ($d['no_telp'] ?? ''));
        $sisaCutiRaw      = trim((string) ($d['sisa_cuti'] ?? ''));
        $sisaCutiLabel    = ($sisaCutiRaw !== '') ? ($sisaCutiRaw . ' hari') : '        hari';
        $carryN1          = max(0, (int) ($d['carry_n1'] ?? 0));
        $carryN2          = max(0, (int) ($d['carry_n2'] ?? 0));
        $ditangguhkanN1   = ! empty($d['ditangguhkan_n1']);
        $tahunN1          = trim((string) ($d['tahun_n1'] ?? ((int) $tahunCuti - 1)));
        $tahunN2          = trim((string) ($d['tahun_n2'] ?? ((int) $tahunCuti - 2)));

        $atasanNama       = trim((string) ($d['atasan_nama'] ?? 'Dr. Agus Supriyanto, S.T., M.T.'));
        $atasanNip        = trim((string) ($d['atasan_nip'] ?? '197202232005011001'));
        $pejabatNama      = trim((string) ($d['pejabat_nama'] ?? 'Hendra Apriawan, S.T.'));
        $pejabatNip       = trim((string) ($d['pejabat_nip'] ?? '198404092008011005'));

        $body = '';

        // ═══════════════════════════════════════════════════════════════════════
        // HALAMAN 1: SURAT IZIN CUTI TAHUNAN
        // ═══════════════════════════════════════════════════════════════════════
        if ($hasKopImg) {
            $body .= $this->buildKopImageParagraph();
        }

        // Header: Nomor / Lampiran / Perihal + Tanggal kanan
        $body .= $this->pSpacer(120);
        $body .= $this->buildPage1HeaderTable($nomorFormatted, $lampiran, $tanggalSuratIndo, $perihalIzin);

        // Butir 1
        $kalimatButir1 = $pakaiUntukTahun
            ? ('1.   Diberikan ' . $jenisLabel . ' untuk tahun ' . $tahunCuti . ' kepada ' . $sebutanPegawai . ' :')
            : ('1.   Diberikan ' . $jenisLabel . ' kepada ' . $sebutanPegawai . ' :');
        $body .= $this->pText(
            $kalimatButir1,
            ['align' => 'both', 'before' => 260, 'after' => 100, 'left' => 360, 'hanging' => 360]
        );

        // Biodata Pegawai menjorok sejajar teks butir 1
        $body .= $this->buildBorderlessBiodataTable(
            [
                ['Nama', $pegawaiNama],
                ['NIP', $pegawaiNip],
                ['Pangkat / golongan ruang', $pegawaiGolongan],
                ['Jabatan', $pegawaiJabatan],
            ],
            360,
            2750,
            200,
            self::W1_CONTENT - 360 - 2750 - 200
        );

        // Lama cuti & rentang tanggal
        $body .= $this->pText(
            'Selama ' . $lamaHari . ' (' . $terbilangHari . ') ' . $satuanLama . ', pada tanggal ' . $rentangTanggal . ' dengan ketentuan sebagai berikut :',
            ['align' => 'both', 'before' => 160, 'after' => 120, 'left' => 360]
        );

        // Sub-butir a) dan b)
        $body .= $this->pText(
            'a)  Sebelum menjalankan ' . $jenisLabel . ', wajib menyerahkan pekerjaannya kepada atasan langsungnya.',
            ['align' => 'both', 'before' => 0, 'after' => 60, 'left' => 720, 'hanging' => 360]
        );
        $body .= $this->pText(
            'b)  Setelah menjalankan ' . $jenisLabel . ', wajib melaporkan diri kepada atasan langsungnya.',
            ['align' => 'both', 'before' => 0, 'after' => 160, 'left' => 720, 'hanging' => 360]
        );

        // Butir 2
        $body .= $this->pText(
            '2.   Demikian Surat Izin ' . $jenisLabel . ' ini dibuat untuk dipergunakan sebagaimana mestinya.',
            ['align' => 'both', 'before' => 60, 'after' => 320, 'left' => 360, 'hanging' => 360]
        );

        // Tanda tangan Kepala BGTK (kanan bawah)
        $body .= $this->buildRightBlockTable(5552, self::W1_CONTENT - 5552, [
            $this->pText('Kepala,', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText($pejabatNama, ['after' => 0, 'line' => 260]),
            $this->pText('NIP. ' . $pejabatNip, ['after' => 0, 'line' => 260]),
        ]);

        // Pemisah Halaman 1 -> Halaman 2 (1 pt exact agar tidak membuat baris kosong ekstra)
        $body .= $this->buildSectionBreakParagraph(self::M1_TOP, self::M1_RIGHT, self::M1_BOTTOM, self::M1_LEFT);

        // ═══════════════════════════════════════════════════════════════════════
        // HALAMAN 2: SURAT PERMOHONAN CUTI TAHUNAN
        // ═══════════════════════════════════════════════════════════════════════
        $body .= $this->buildRightBlockTable(5352, self::W1_CONTENT - 5352, [
            $this->pText('Bandar Lampung, ' . $tanggalSuratIndo, ['after' => 140, 'line' => 260]),
            $this->pText('Kepada', ['after' => 80, 'line' => 260]),
            $this->pText('Yth. Bapak Kepala Balai Guru dan', ['after' => 0, 'line' => 260]),
            $this->pText('Tenaga Kependidikan', ['after' => 0, 'line' => 260]),
            $this->pText('Provinsi Lampung', ['after' => 100, 'line' => 260]),
            $this->pText('Di Bandar Lampung', ['after' => 180, 'line' => 260]),
        ]);

        $body .= $this->pText('Yang bertandatangan dibawah ini :', ['align' => 'both', 'before' => 60, 'after' => 100]);

        $body .= $this->buildBorderlessBiodataTable(
            [
                ['Nama', $pegawaiNama],
                ['NIP', $pegawaiNip],
                ['Pangkat / golongan ruang', $pegawaiGolongan],
                ['Jabatan', $pegawaiJabatan],
                ['Satuan Organisasi', self::UNIT_KERJA],
            ],
            0,
            2900,
            200,
            self::W1_CONTENT - 2900 - 200
        );

        $body .= $this->pText(
            'Dengan ini mengajukan permintaan ' . $jenisLower . ' terhitung mulai tanggal ' . $rentangTanggal
            . '. Demikianlah permintaan ini saya buat untuk dapat dipertimbangkan sebagaimana mestinya.',
            ['align' => 'both', 'before' => 200, 'after' => 220, 'line' => 300]
        );

        // Tanda tangan Pemohon (kanan)
        $body .= $this->buildRightBlockTable(5552, self::W1_CONTENT - 5552, [
            $this->pText('Hormat saya,', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText('', ['after' => 0, 'line' => 260]),
            $this->pText($pegawaiNama, ['after' => 0, 'line' => 260]),
            $this->pText($pegawaiNip !== '' ? ('NIP. ' . $pegawaiNip) : '', ['after' => 0, 'line' => 260]),
        ]);

        $body .= $this->pSpacer(180);

        // Kotak Catatan Pejabat Kepegawaian / Pertimbangan Atasan Langsung / Keputusan Pejabat Berwenang
        $body .= $this->buildPage2CatatanBox($atasanNama, $atasanNip, $pejabatNama, $pejabatNip);

        // Pemisah Halaman 2 -> Halaman 3 (1 pt exact)
        $body .= $this->buildSectionBreakParagraph(self::M1_TOP, self::M1_RIGHT, self::M1_BOTTOM, self::M1_LEFT);

        // ═══════════════════════════════════════════════════════════════════════
        // HALAMAN 3: FORMULIR PERMINTAAN DAN PEMBERIAN CUTI
        // ═══════════════════════════════════════════════════════════════════════
        $body .= $this->buildRightBlockTable(4905, self::W3_CONTENT - 4905, [
            $this->pText('Bandar Lampung, ' . $tanggalSuratIndo, ['sz' => self::SZ_10_5PT, 'after' => 0, 'line' => 230]),
            $this->pText('Kepada :', ['sz' => self::SZ_10_5PT, 'after' => 0, 'line' => 230]),
            $this->pText('Bapak Kepala Balai Guru dan Tenaga Kependidikan Provinsi Lampung', ['sz' => self::SZ_10_5PT, 'after' => 0, 'line' => 230]),
            $this->pText('di Bandar Lampung', ['sz' => self::SZ_10_5PT, 'after' => 80, 'line' => 230]),
        ]);

        $body .= $this->pText('FORMULIR PERMINTAAN DAN PEMBERIAN CUTI', [
            'align'  => 'center',
            'bold'   => true,
            'sz'     => self::SZ_10_5PT,
            'before' => 40,
            'after'  => 90,
            'line'   => 230,
        ]);

        // I. DATA PEGAWAI
        $body .= $this->buildFormulirTableI($pegawaiNama, $pegawaiNip, $pegawaiJabatan, $masaKerja);
        $body .= $this->pSpacer(70);

        // II. JENIS CUTI YANG DIAMBIL **
        $body .= $this->buildFormulirTableII($jenisSlug);
        $body .= $this->pSpacer(70);

        // III. ALASAN CUTI
        $body .= $this->buildFormulirTableIII($alasanCuti);
        $body .= $this->pSpacer(70);

        // IV. LAMANYA CUTI
        $body .= $this->buildFormulirTableIV($lamaHari, $tglMulaiIndo, $tglSelesaiIndo);
        $body .= $this->pSpacer(70);

        // V. CATATAN CUTI ***
        $body .= $this->buildFormulirTableV($tahunCuti, $sisaCutiLabel, $carryN1, $carryN2, $ditangguhkanN1, $tahunN1, $tahunN2);
        $body .= $this->pSpacer(70);

        // VI. ALAMAT SELAMA MENJALANKAN CUTI
        $body .= $this->buildFormulirTableVI($alamatCuti, $noTelp, $pegawaiNama, $pegawaiNip);
        $body .= $this->pSpacer(70);

        // VII. PERTIMBANGAN ATASAN LANGSUNG
        $body .= $this->buildFormulirApprovalTable(
            'VII. PERTIMBANGAN ATASAN LANGSUNG',
            $atasanNama,
            $atasanNip
        );
        $body .= $this->pSpacer(70);

        // VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI
        $body .= $this->buildFormulirApprovalTable(
            'VIII. KEPUTUSAN PEJABAT YANG BERWENANG MEMBERIKAN CUTI',
            $pejabatNama,
            $pejabatNip
        );

        // Paragraf penutup 1 pt wajib setelah tabel terakhir sebelum body sectPr (mencegah halaman 4 kosong)
        $body .= '<w:p><w:pPr><w:spacing w:before="0" w:after="0" w:line="20" w:lineRule="exact"/></w:pPr></w:p>';

        $finalSectPr = $this->buildSectPrXml(self::M3_TOP, self::M3_RIGHT, self::M3_BOTTOM, self::M3_LEFT);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" '
            . 'xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" '
            . 'xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
            . 'xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">'
            . '<w:body>' . $body . $finalSectPr . '</w:body>'
            . '</w:document>';
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PEMBANGUN TABEL HALAMAN 1 & 2
    // ─────────────────────────────────────────────────────────────────────────

    private function buildPage1HeaderTable(
        string $nomorFormatted,
        string $lampiran,
        string $tanggalSuratIndo,
        string $perihalIzin = 'SURAT IZIN CUTI TAHUNAN'
    ): string {
        $c1 = 1350;
        $c2 = 200;
        $c3 = 5202;
        $c4 = self::W1_CONTENT - $c1 - $c2 - $c3; // 3000

        $r1 = '<w:tr>'
            . $this->tcNoBorder($c1, $this->pText('Nomor', ['line' => 260]))
            . $this->tcNoBorder($c2, $this->pText(':', ['line' => 260]))
            . $this->tcNoBorder($c3, $this->pText($nomorFormatted, ['line' => 260]))
            . $this->tcNoBorder($c4, $this->pText($tanggalSuratIndo, ['align' => 'right', 'line' => 260]))
            . '</w:tr>';

        $r2 = '<w:tr>'
            . $this->tcNoBorder($c1, $this->pText('Lampiran', ['line' => 260]))
            . $this->tcNoBorder($c2, $this->pText(':', ['line' => 260]))
            . $this->tcNoBorder($c3, $this->pText($lampiran, ['line' => 260]))
            . $this->tcNoBorder($c4, $this->pText('', ['line' => 260]))
            . '</w:tr>';

        $r3 = '<w:tr>'
            . $this->tcNoBorder($c1, $this->pText('Perihal', ['line' => 260]))
            . $this->tcNoBorder($c2, $this->pText(':', ['line' => 260]))
            . $this->tcNoBorder($c3 + $c4, $this->pText($perihalIzin, ['line' => 260]), 2)
            . '</w:tr>';

        return $this->wrapBorderlessTable(self::W1_CONTENT, [$c1, $c2, $c3, $c4], $r1 . $r2 . $r3);
    }

    /**
     * @param list<array{0:string, 1:string}> $rows
     */
    private function buildBorderlessBiodataTable(
        array $rows,
        int $indentTwips,
        int $col1,
        int $col2,
        int $col3
    ): string {
        $totalW = $col1 + $col2 + $col3;
        $trXml  = '';
        foreach ($rows as [$label, $val]) {
            $trXml .= '<w:tr>'
                . $this->tcNoBorder($col1, $this->pText($label, ['line' => 260]))
                . $this->tcNoBorder($col2, $this->pText(':', ['line' => 260]))
                . $this->tcNoBorder($col3, $this->pText($val, ['line' => 260]))
                . '</w:tr>';
        }

        return '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . $totalW . '" w:type="dxa"/>'
            . ($indentTwips > 0 ? '<w:tblInd w:w="' . $indentTwips . '" w:type="dxa"/>' : '')
            . '<w:tblLayout w:type="fixed"/>'
            . $this->borderlessXml('w:tblBorders')
            . '<w:tblCellMar>'
            . '<w:top w:w="20" w:type="dxa"/><w:left w:w="0" w:type="dxa"/>'
            . '<w:bottom w:w="20" w:type="dxa"/><w:right w:w="40" w:type="dxa"/>'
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

    /**
     * @param list<string> $rightParagraphs
     */
    private function buildRightBlockTable(int $leftW, int $rightW, array $rightParagraphs): string
    {
        $tr = '<w:tr>'
            . $this->tcNoBorder($leftW, '<w:p><w:pPr><w:spacing w:before="0" w:after="0" w:line="240" w:lineRule="auto"/></w:pPr></w:p>')
            . $this->tcNoBorder($rightW, implode('', $rightParagraphs))
            . '</w:tr>';

        return $this->wrapBorderlessTable($leftW + $rightW, [$leftW, $rightW], $tr);
    }

    private function buildPage2CatatanBox(
        string $atasanNama,
        string $atasanNip,
        string $pejabatNama,
        string $pejabatNip
    ): string {
        $colL = 4700;
        $colR = self::W1_CONTENT - $colL; // 5052

        $leftContent = $this->pText('CATATAN PEJABAT KEPEGAWAIAN :', ['after' => 40, 'line' => 260])
            . $this->pText('ATASAN LANGSUNG :', ['after' => 0, 'line' => 260]);

        $rightTopContent = $this->pText('CATATAN PERTIMBANGAN ATASAN LANGSUNG :', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText($atasanNama, ['bold' => true, 'underline' => true, 'after' => 0, 'line' => 260])
            . $this->pText('NIP. ' . $atasanNip, ['bold' => true, 'after' => 0, 'line' => 260]);

        $rightBotContent = $this->pText('KEPUTUSAN PEJABAT YANG BERWENANG MEMBERI CUTI :', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText('', ['after' => 0, 'line' => 260])
            . $this->pText($pejabatNama, ['bold' => true, 'underline' => true, 'after' => 0, 'line' => 260])
            . $this->pText('NIP. ' . $pejabatNip, ['bold' => true, 'after' => 0, 'line' => 260]);

        $r1 = '<w:tr>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colL . '" w:type="dxa"/><w:vMerge w:val="restart"/>' . $this->singleBordersXml('w:tcBorders') . '</w:tcPr>' . $leftContent . '</w:tc>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colR . '" w:type="dxa"/>' . $this->singleBordersXml('w:tcBorders') . '</w:tcPr>' . $rightTopContent . '</w:tc>'
            . '</w:tr>';

        $r2 = '<w:tr>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colL . '" w:type="dxa"/><w:vMerge/>' . $this->singleBordersXml('w:tcBorders') . '</w:tcPr><w:p/></w:tc>'
            . '<w:tc><w:tcPr><w:tcW w:w="' . $colR . '" w:type="dxa"/>' . $this->singleBordersXml('w:tcBorders') . '</w:tcPr>' . $rightBotContent . '</w:tc>'
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W1_CONTENT, [$colL, $colR], $r1 . $r2, 90, 120);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PEMBANGUN TABEL HALAMAN 3 (FORMULIR I s.d. VIII)
    // ─────────────────────────────────────────────────────────────────────────

    private function buildFormulirTableI(
        string $nama,
        string $nip,
        string $jabatan,
        string $masaKerja
    ): string {
        $g = [2000, 3900, 1500, 2805]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('I. DATA PEGAWAI', ['bold' => true, 'sz' => $sz, 'line' => 225]), 4) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('Nama', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $this->pText($nama, ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[2], $this->pText('NIP', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $this->pText($nip, ['sz' => $sz, 'line' => 225]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('Jabatan', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $this->pText($jabatan, ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[2], $this->pText('Masa Kerja', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $this->pText($masaKerja, ['sz' => $sz, 'line' => 225]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('Unit Kerja', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $this->pText(self::UNIT_KERJA, ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[2], $this->pText('', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $this->pText('', ['sz' => $sz, 'line' => 225]))
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 28, 80);
    }

    private function buildFormulirTableII(string $jenisSlug = 'cuti_tahunan'): string
    {
        $g = [3900, 1200, 3505, 1600]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $chk = function (string $target) use ($jenisSlug, $sz): string {
            if ($jenisSlug === $target) {
                return $this->pText('√', ['align' => 'center', 'bold' => true, 'sz' => $sz, 'line' => 225]);
            }
            return $this->pText('', ['sz' => $sz, 'line' => 225]);
        };

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('II. JENIS CUTI YANG DIAMBIL **', ['bold' => true, 'sz' => $sz, 'line' => 225]), 4) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('1. Cuti Tahunan', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $chk('cuti_tahunan'))
            . $this->tcBordered($g[2], $this->pText('2. Cuti Besar', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $chk('cuti_besar'))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('3. Cuti Sakit', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $chk('cuti_sakit'))
            . $this->tcBordered($g[2], $this->pText('4. Cuti Melahirkan', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $chk('cuti_melahirkan'))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('5. Cuti Karena Alasan Penting', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $chk('cuti_alasan_penting'))
            . $this->tcBordered($g[2], $this->pText('6. Cuti di Luar Tanggungan Negara', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $chk('cuti_luar_tanggungan_negara'))
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 28, 80);
    }

    private function buildFormulirTableIII(string $alasanCuti): string
    {
        $g = [self::W3_CONTENT];
        $sz = self::SZ_10_5PT;

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('III. ALASAN CUTI', ['bold' => true, 'sz' => $sz, 'line' => 225])) . '</w:tr>'
            . '<w:tr><w:trPr><w:trHeight w:val="360" w:hRule="atLeast"/></w:trPr>'
            . $this->tcBordered(self::W3_CONTENT, $this->pText($alasanCuti, ['sz' => $sz, 'line' => 225]))
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 28, 80);
    }

    private function buildFormulirTableIV(int $lamaHari, string $tglMulaiIndo, string $tglSelesaiIndo): string
    {
        $g = [1700, 1600, 1800, 2200, 705, 2200]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('IV. LAMANYA CUTI', ['bold' => true, 'sz' => $sz, 'line' => 225]), 6) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('Selama', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1], $this->pText($lamaHari . ' Hari', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[2], $this->pText('Mulai tanggal', ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[3], $this->pText($tglMulaiIndo, ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[4], $this->pText('s/d', ['align' => 'center', 'sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[5], $this->pText($tglSelesaiIndo, ['sz' => $sz, 'line' => 225]))
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 28, 80);
    }

    private function buildFormulirTableV(
        string $tahunCuti,
        string $sisaCutiLabel,
        int $carryN1 = 0,
        int $carryN2 = 0,
        bool $ditangguhkanN1 = false,
        string $tahunN1 = '',
        string $tahunN2 = ''
    ): string {
        $g = [1350, 1350, 1650, 4700, 1155]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $tahunInt = (int) $tahunCuti ?: (int) date('Y');
        $lblN1    = $tahunN1 !== '' ? $tahunN1 : (string) ($tahunInt - 1);
        $lblN2    = $tahunN2 !== '' ? $tahunN2 : (string) ($tahunInt - 2);
        $ketN1    = $ditangguhkanN1 ? 'Ditangguhkan' : 'Sisa N-1';

        if ($carryN2 > 0) {
            $slot1 = [$lblN2, $carryN2 . ' hari', 'Sisa N-2'];
            $slot2 = [$lblN1, $carryN1 . ' hari', $ketN1];
            $slot3 = [$tahunCuti, $sisaCutiLabel, 'Cuti Tahunan'];
        } elseif ($carryN1 > 0) {
            $slot1 = [$lblN1, $carryN1 . ' hari', $ketN1];
            $slot2 = [$tahunCuti, $sisaCutiLabel, 'Cuti Tahunan'];
            $slot3 = ['', '', ''];
        } else {
            $slot1 = [$tahunCuti, $sisaCutiLabel, 'Cuti Tahunan'];
            $slot2 = ['', '', ''];
            $slot3 = ['', '', ''];
        }

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('V. CATATAN CUTI ***', ['bold' => true, 'sz' => $sz, 'line' => 220]), 5) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0] + $g[1] + $g[2], $this->pText('1. CUTI TAHUNAN', ['sz' => $sz, 'line' => 220]), 3)
            . $this->tcBordered($g[3], $this->pText('2. CUTI BESAR', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[4], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('Tahun', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText('Sisa', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText('Keterangan', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('3. CUTI SAKIT', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[4], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText($slot1[0], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText($slot1[1], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText($slot1[2], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('4. CUTI MELAHIRKAN', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[4], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText($slot2[0], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText($slot2[1], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText($slot2[2], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('5. CUTI KARENA ALASAN PENTING', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[4], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText($slot3[0], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText($slot3[1], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText($slot3[2], ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('6. CUTI DI LUAR TANGGUNGAN NEGARA', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[4], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 24, 80);
    }

    private function buildFormulirTableVI(
        string $alamatCuti,
        string $noTelp,
        string $pegawaiNama,
        string $pegawaiNip
    ): string {
        $g = [5500, 900, 3805]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $ttdPemohon = $this->pText('Hormat saya', ['sz' => $sz, 'line' => 220])
            . $this->pText('', ['sz' => $sz, 'line' => 220])
            . $this->pText('', ['sz' => $sz, 'line' => 220])
            . $this->pText($pegawaiNama, ['underline' => true, 'sz' => $sz, 'line' => 220])
            . $this->pText($pegawaiNip !== '' ? ('NIP. ' . $pegawaiNip) : '', ['sz' => $sz, 'line' => 220]);

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText('VI. ALAMAT SELAMA MENJALANKAN CUTI', ['bold' => true, 'sz' => $sz, 'line' => 220]), 3) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText('TELP', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText($noTelp, ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText($alamatCuti, ['sz' => $sz, 'line' => 225]))
            . $this->tcBordered($g[1] + $g[2], $ttdPemohon, 2)
            . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 26, 80);
    }

    private function buildFormulirApprovalTable(string $heading, string $signerNama, string $signerNip): string
    {
        $g = [1650, 2250, 2700, 3605]; // sum = 10205
        $sz = self::SZ_10_5PT;

        $sigContent = $this->pText('', ['sz' => $sz, 'line' => 220])
            . $this->pText('', ['sz' => $sz, 'line' => 220])
            . $this->pText($signerNama, ['bold' => true, 'underline' => true, 'sz' => $sz, 'line' => 220])
            . $this->pText('NIP. ' . $signerNip, ['bold' => true, 'sz' => $sz, 'line' => 220]);

        // Baris 4: sel kiri (colspan 3) hanya garis atas & kanan agar kotak tanda tangan tampil di kanan saja sesuai format BKN
        $leftOpenBorders = '<w:tcBorders>'
            . '<w:top w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:left w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:bottom w:val="none" w:sz="0" w:space="0" w:color="auto"/>'
            . '<w:right w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '</w:tcBorders>';

        $r4Left = '<w:tc><w:tcPr><w:tcW w:w="' . ($g[0] + $g[1] + $g[2]) . '" w:type="dxa"/><w:gridSpan w:val="3"/>'
            . $leftOpenBorders . '</w:tcPr>' . $this->pText('', ['sz' => $sz, 'line' => 220]) . '</w:tc>';

        $rows = '<w:tr>' . $this->tcBordered(self::W3_CONTENT, $this->pText($heading, ['bold' => true, 'sz' => $sz, 'line' => 220]), 4) . '</w:tr>'
            . '<w:tr>'
            . $this->tcBordered($g[0], $this->pText('DISETUJUI', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText('PERUBAHAN', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText('DITANGGUHKAN', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('TIDAK DISETUJUI', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr><w:trPr><w:trHeight w:val="240" w:hRule="atLeast"/></w:trPr>'
            . $this->tcBordered($g[0], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[1], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[2], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . $this->tcBordered($g[3], $this->pText('', ['sz' => $sz, 'line' => 220]))
            . '</w:tr>'
            . '<w:tr>' . $r4Left . $this->tcBordered($g[3], $sigContent) . '</w:tr>';

        return $this->wrapBorderedTable(self::W3_CONTENT, $g, $rows, 26, 80, false);
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PRIMITIF OOXML
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * @param list<int> $gridCols
     */
    private function wrapBorderlessTable(int $totalW, array $gridCols, string $trXml): string
    {
        $gridXml = '';
        foreach ($gridCols as $w) {
            $gridXml .= '<w:gridCol w:w="' . $w . '"/>';
        }

        return '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . $totalW . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . $this->borderlessXml('w:tblBorders')
            . '<w:tblCellMar>'
            . '<w:top w:w="15" w:type="dxa"/><w:left w:w="0" w:type="dxa"/>'
            . '<w:bottom w:w="15" w:type="dxa"/><w:right w:w="40" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '</w:tblPr>'
            . '<w:tblGrid>' . $gridXml . '</w:tblGrid>'
            . $trXml
            . '</w:tbl>';
    }

    /**
     * @param list<int> $gridCols
     */
    private function wrapBorderedTable(
        int $totalW,
        array $gridCols,
        string $trXml,
        int $padV = 35,
        int $padH = 90,
        bool $includeOuterBorders = true
    ): string {
        $gridXml = '';
        foreach ($gridCols as $w) {
            $gridXml .= '<w:gridCol w:w="' . $w . '"/>';
        }

        $borders = $includeOuterBorders
            ? $this->singleBordersXml('w:tblBorders')
            : $this->borderlessXml('w:tblBorders');

        return '<w:tbl>'
            . '<w:tblPr>'
            . '<w:tblW w:w="' . $totalW . '" w:type="dxa"/>'
            . '<w:tblLayout w:type="fixed"/>'
            . $borders
            . '<w:tblCellMar>'
            . '<w:top w:w="' . $padV . '" w:type="dxa"/><w:left w:w="' . $padH . '" w:type="dxa"/>'
            . '<w:bottom w:w="' . $padV . '" w:type="dxa"/><w:right w:w="' . $padH . '" w:type="dxa"/>'
            . '</w:tblCellMar>'
            . '</w:tblPr>'
            . '<w:tblGrid>' . $gridXml . '</w:tblGrid>'
            . $trXml
            . '</w:tbl>';
    }

    private function tcNoBorder(int $widthTwips, string $innerXml, int $gridSpan = 1): string
    {
        return '<w:tc><w:tcPr><w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>'
            . ($gridSpan > 1 ? '<w:gridSpan w:val="' . $gridSpan . '"/>' : '')
            . $this->borderlessXml('w:tcBorders') . '</w:tcPr>' . $innerXml . '</w:tc>';
    }

    private function tcBordered(int $widthTwips, string $innerXml, int $gridSpan = 1): string
    {
        return '<w:tc><w:tcPr><w:tcW w:w="' . $widthTwips . '" w:type="dxa"/>'
            . ($gridSpan > 1 ? '<w:gridSpan w:val="' . $gridSpan . '"/>' : '')
            . $this->singleBordersXml('w:tcBorders') . '</w:tcPr>' . $innerXml . '</w:tc>';
    }

    /**
     * @param array{align?:string, bold?:bool, underline?:bool, sz?:int, before?:int, after?:int, line?:int, left?:int, hanging?:int} $opts
     */
    private function pText(string $text, array $opts = []): string
    {
        $align     = $opts['align'] ?? 'left';
        $bold      = ! empty($opts['bold']);
        $underline = ! empty($opts['underline']);
        $sz        = (int) ($opts['sz'] ?? self::SZ_12PT);
        $before    = (int) ($opts['before'] ?? 0);
        $after     = (int) ($opts['after'] ?? 0);
        $line      = (int) ($opts['line'] ?? 264);
        $left      = (int) ($opts['left'] ?? 0);
        $hanging   = (int) ($opts['hanging'] ?? 0);

        $indXml = '';
        if ($left > 0 || $hanging > 0) {
            $indXml = '<w:ind'
                . ($left > 0 ? ' w:left="' . $left . '"' : '')
                . ($hanging > 0 ? ' w:hanging="' . $hanging . '"' : '')
                . '/>';
        }

        $pPr = '<w:pPr>'
            . '<w:spacing w:before="' . $before . '" w:after="' . $after . '" w:line="' . $line . '" w:lineRule="auto"/>'
            . $indXml
            . '<w:jc w:val="' . $align . '"/>'
            . '</w:pPr>';

        if ($text === '') {
            return '<w:p>' . $pPr . '</w:p>';
        }

        $rPr = '<w:rPr>'
            . '<w:rFonts w:ascii="' . self::FONT_NAME . '" w:hAnsi="' . self::FONT_NAME . '" w:eastAsia="' . self::FONT_NAME . '" w:cs="' . self::FONT_NAME . '"/>'
            . ($bold ? '<w:b/><w:bCs/>' : '')
            . ($underline ? '<w:u w:val="single"/>' : '')
            . '<w:color w:val="000000"/>'
            . '<w:sz w:val="' . $sz . '"/>'
            . '<w:szCs w:val="' . $sz . '"/>'
            . '</w:rPr>';

        return '<w:p>' . $pPr . '<w:r>' . $rPr . '<w:t xml:space="preserve">' . $this->xmlEsc($text) . '</w:t></w:r></w:p>';
    }

    private function pSpacer(int $heightTwips): string
    {
        return '<w:p><w:pPr><w:spacing w:before="0" w:after="0" w:line="' . max(20, $heightTwips) . '" w:lineRule="exact"/></w:pPr></w:p>';
    }

    private function buildSectionBreakParagraph(int $top, int $right, int $bottom, int $left): string
    {
        return '<w:p><w:pPr>'
            . '<w:spacing w:before="0" w:after="0" w:line="20" w:lineRule="exact"/>'
            . $this->buildSectPrXml($top, $right, $bottom, $left, true)
            . '</w:pPr></w:p>';
    }

    private function buildSectPrXml(int $top, int $right, int $bottom, int $left, bool $nextPage = false): string
    {
        return '<w:sectPr>'
            . ($nextPage ? '<w:type w:val="nextPage"/>' : '')
            . '<w:pgSz w:w="' . self::PAGE_W_TWIPS . '" w:h="' . self::PAGE_H_TWIPS . '"/>'
            . '<w:pgMar w:top="' . $top . '" w:right="' . $right . '" w:bottom="' . $bottom . '" w:left="' . $left . '" w:header="567" w:footer="567" w:gutter="0"/>'
            . '</w:sectPr>';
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

    private function singleBordersXml(string $tag): string
    {
        return '<' . $tag . '>'
            . '<w:top w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:left w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:right w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
            . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="000000"/>'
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
            . '<w:sz w:val="' . self::SZ_12PT . '"/>'
            . '<w:szCs w:val="' . self::SZ_12PT . '"/>'
            . '<w:lang w:val="id-ID"/>'
            . '</w:rPr></w:rPrDefault>'
            . '<w:pPrDefault><w:pPr><w:spacing w:after="0" w:line="264" w:lineRule="auto"/></w:pPr></w:pPrDefault>'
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

    private function xmlEsc(string $str): string
    {
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $str) ?? $str;
        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
