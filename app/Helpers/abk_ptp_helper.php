<?php

/**
 * Helper Pemetaan Tim & Template Analisis Beban Kerja (ABK) Jabatan Fungsional PTP
 * BGTK Provinsi Lampung — Berbasis Jam Kerja Efektif (Standar 1.250 Jam / Tahun)
 */

if (! function_exists('getAbkPtpPegawaiMap')) {
    /**
     * Pemetaan resmi 18 JF PTP berdasarkan SK Pembagian Tim Kerja & Tim Pendukung Internal.
     *
     * @return array<string, array{
     *     nama: string,
     *     jenjang: string,
     *     grade: int,
     *     peran_fungsional: string,
     *     tim_kerja: string,
     *     peran_tim_kerja: string,
     *     pipk: ?string,
     *     sakip: ?string,
     *     zi_wbk: ?string,
     *     spi: ?string,
     *     ult: ?string,
     *     mentor_magang?: ?string,
     *     agen_perubahan?: ?string,
     *     anti_gratifikasi?: ?string,
     *     korpri?: ?string,
     *     dwp?: ?string
     * }>
     */
    function getAbkPtpPegawaiMap(): array
    {
        return [
            '196807161994032002' => [
                'nama'             => 'Nuryulinda, S.E., M.Pd.',
                'jenjang'          => 'PTP Ahli Madya',
                'grade'            => 12,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Manajemen Perubahan (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '198003052008011012' => [
                'nama'             => 'Tommy Marsan, S.Kom., M.I.P.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Kemitraan dan Publikasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Peningkatan Kualitas Layanan Publik (Anggota Tim)',
                'spi'              => 'Anggota',
                'ult'              => 'Survei Kepuasan (Anggota ULT)',
            ],
            '197508172005012001' => [
                'nama'             => 'Emilia Zulaiha Zahara, S.Si., M.M',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Tim Utama (Sekretaris)',
                'spi'              => null,
                'ult'              => null,
            ],
            '197112072001122001' => [
                'nama'             => 'Tentrem Desilowati, M.Pd.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Data dan Evaluasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => 'Tim Penilai (Anggota)',
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Manajemen SDM (Ketua Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '197106012001121002' => [
                'nama'             => 'Kamil, S.S., M.Pd.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penguatan Akuntabilitas (Ketua Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '197507062002122002' => [
                'nama'             => 'Cecilia Yuliana, S.E., M.M',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Manajemen Perubahan (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '198107172003122002' => [
                'nama'             => 'Diana Sari Dj., S.Si., M.T',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Manajemen Perubahan (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
                'dwp'              => 'Sekretaris DWP',
            ],
            '197509142005012001' => [
                'nama'             => 'Wiwi Fitriyani, S.Psi., M.Pd.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Manajemen Perubahan (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
                'mentor_magang'    => 'Mentor Magang Kemnaker',
                'agen_perubahan'   => 'Anggota Agen Perubahan',
            ],
            '197701112003122002' => [
                'nama'             => 'Nurningsih, S.T., M.Stat.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Data dan Evaluasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Manajemen SDM (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '197707042003121003' => [
                'nama'             => 'Tri Wibawanto, S.Si., M.Si',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Koordinator',
                'tim_kerja'        => 'Tim Kerja Data dan Evaluasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Tata Laksana (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
                'mentor_magang'    => 'Mentor Magang Kemnaker',
                'agen_perubahan'   => 'Anggota Agen Perubahan',
                'korpri'           => 'Wakil Ketua KORPRI',
            ],
            '197506132002121002' => [
                'nama'             => 'Yudi Setiadi, S.T., M.Pd.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Tata Laksana (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '198101012003121003' => [
                'nama'             => 'Dr. Agung Sedayu, S.Si., M.T.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Kemitraan dan Publikasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penguatan Akuntabilitas (Anggota Tim)',
                'spi'              => 'Anggota',
                'ult'              => null,
            ],
            '197001182003122001' => [
                'nama'             => 'Ferismayanti, M.Pd.',
                'jenjang'          => 'PTP Ahli Muda',
                'grade'            => 10,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penguatan Pengawasan (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
            ],
            '198412302019022005' => [
                'nama'             => 'Lilis Setya Rini, S.Kom, M.T.I.',
                'jenjang'          => 'PTP Ahli Pertama',
                'grade'            => 8,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Kemitraan dan Publikasi',
                'peran_tim_kerja'  => 'Ketua Tim',
                'pipk'             => 'Tim Penilai (Anggota)',
                'sakip'            => 'Anggota',
                'zi_wbk'           => 'Penguatan Pengawasan (Anggota Tim)',
                'spi'              => 'Anggota',
                'ult'              => 'Back Office (Anggota ULT)',
                'mentor_magang'    => 'Mentor Magang Kemnaker',
            ],
            '198812262019022008' => [
                'nama'             => 'Destri Melyanda, M.I.Kom',
                'jenjang'          => 'PTP Ahli Pertama',
                'grade'            => 8,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Data dan Evaluasi',
                'peran_tim_kerja'  => 'Ketua Tim',
                'pipk'             => 'Tim Penilai (Anggota)',
                'sakip'            => 'Anggota',
                'zi_wbk'           => 'Penguatan Pengawasan (Anggota Tim)',
                'spi'              => 'Anggota',
                'ult'              => 'Back Office (Anggota ULT)',
            ],
            '198407072019021003' => [
                'nama'             => 'Nasib Wasito, S.E., M.Pd',
                'jenjang'          => 'PTP Ahli Pertama',
                'grade'            => 8,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Ketua Tim',
                'pipk'             => 'Tim Penilai (Anggota)',
                'sakip'            => 'Anggota',
                'zi_wbk'           => 'Penguatan Pengawasan (Anggota Tim)',
                'spi'              => 'Anggota',
                'ult'              => 'Back Office (Anggota ULT)',
            ],
            '199512312019022004' => [
                'nama'             => 'Nur Indah Sari, S.I.Kom',
                'jenjang'          => 'PTP Ahli Pertama',
                'grade'            => 8,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Kemitraan dan Publikasi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Tata Laksana (Anggota Tim)',
                'spi'              => null,
                'ult'              => 'Survei Kepuasan (Anggota ULT)',
            ],
            '198005042002122001' => [
                'nama'             => 'Erma Listiana, M.T',
                'jenjang'          => 'PTP Ahli Pertama',
                'grade'            => 8,
                'peran_fungsional' => 'Anggota',
                'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
                'peran_tim_kerja'  => 'Anggota',
                'pipk'             => null,
                'sakip'            => null,
                'zi_wbk'           => 'Penataan Manajemen SDM (Anggota Tim)',
                'spi'              => null,
                'ult'              => null,
                'anti_gratifikasi' => 'Koordinator Anti Gratifikasi',
            ],
        ];
    }
}

if (! function_exists('resolveAbkPtpProfile')) {
    /**
     * Deteksi apakah pegawai adalah JF PTP (baik dari map 18 NIP maupun kolom jabatan di DB).
     */
    function resolveAbkPtpProfile(string $nip, ?array $pegawai = null): ?array
    {
        $map = getAbkPtpPegawaiMap();
        if (isset($map[$nip])) {
            return $map[$nip];
        }

        $jabatan = trim((string) ($pegawai['jabatan'] ?? ''));
        if ($jabatan === '' || stripos($jabatan, 'PTP') === false) {
            return null;
        }

        $jenjang = 'PTP Ahli Pertama';
        $grade   = 8;
        if (stripos($jabatan, 'Madya') !== false) {
            $jenjang = 'PTP Ahli Madya';
            $grade   = 12;
        } elseif (stripos($jabatan, 'Muda') !== false) {
            $jenjang = 'PTP Ahli Muda';
            $grade   = 10;
        }

        return [
            'nama'             => (string) ($pegawai['nama'] ?? $nip),
            'jenjang'          => $jenjang,
            'grade'            => $grade,
            'peran_fungsional' => 'Anggota',
            'tim_kerja'        => 'Tim Kerja Peningkatan Kompetensi',
            'peran_tim_kerja'  => 'Anggota',
            'pipk'             => null,
            'sakip'            => null,
            'zi_wbk'           => null,
            'spi'              => null,
            'ult'              => null,
        ];
    }
}

if (! function_exists('getAbkPtpTimPendukungItems')) {
    /**
     * Bangun daftar indikator resmi Bagian D (Keterlibatan di Tim Pendukung Internal)
     * sesuai dokumen indikator ABK BGTK Provinsi Lampung untuk masing-masing peran JF PTP.
     *
     * @return list<array{
     *     kode_butir: string,
     *     kategori: string,
     *     uraian_tugas: string,
     *     satuan_hasil: string,
     *     hint: string,
     *     is_berkas: bool
     * }>
     */
    function getAbkPtpTimPendukungItems(array $ptpProfile): array
    {
        $groups = [];

        // 1. TIM PENILAI PIPK
        if (! empty($ptpProfile['pipk'])) {
            $peranPipk = (string) $ptpProfile['pipk'];
            $judulPipk = stripos($peranPipk, 'Tim Penilai') !== false ? "PIPK — {$peranPipk}" : "Tim Penilai PIPK ({$peranPipk})";
            if (stripos($peranPipk, 'Ketua') !== false) {
                $groups[] = [
                    'title' => $judulPipk,
                    'hint'  => 'Indikator Ketua Tim Penilai PIPK.',
                    'rows'  => [
                        ['D_PIPK_K1', 'Perencanaan PIPK dan Telaah Pelaksanaan Anggaran: Mengoordinasikan penyusunan rencana kerja penilaian PIPK, penentuan sampel transaksi pelaporan keuangan, serta merencanakan aktivitas Telaah Pelaksanaan Anggaran tingkat Satuan Kerja secara periodik.', 'Rencana Kerja / Dokumen'],
                        ['D_PIPK_K2', 'Supervisi Reviu Kegiatan dan Capaian Output: Memimpin aktivitas reviu atas rencana kegiatan per jenis belanja, keselarasan alokasi anggaran, serta mengawasi evaluasi atas realisasi capaian output secara triwulanan.', 'Dokumen Reviu / Peta Risiko'],
                        ['D_PIPK_K3', 'Pengawasan Deviasi Rencana Penarikan Dana: Mengawasi reviu atas tingkat deviasi Rencana Penarikan Dana terhadap realisasi triwulan sebelumnya serta menyetujui pengajuan revisi atau perbaikan rencana penyerapan untuk triwulan selanjutnya.', 'Dokumen Evaluasi RPD'],
                        ['D_PIPK_K4', 'Penilaian Risiko dan Efektivitas Pengendalian: Memimpin pelaksanaan penilaian tingkat entitas dan proses bisnis, pengujian efektivitas pengendalian keuangan, serta merumuskan kesimpulan efektivitas pelaporan keuangan BGTK.', 'Dokumen Penilaian'],
                        ['D_PIPK_K5', 'Pemetaan Hasil Penilaian Kinerja Anggaran: Mengoordinasikan pemetaan hasil penilaian Indikator Kinerja Pelaksanaan Anggaran guna mengidentifikasi akar penyebab isu, kendala, atau permasalahan dalam eksekusi belanja.', 'Dokumen Pemetaan IKPA'],
                        ['D_PIPK_K6', 'Perumusan Rekomendasi dan Pelaporan: Menyusun Laporan Hasil Penilaian PIPK dan Laporan Telaah Pelaksanaan Anggaran untuk memberikan rekomendasi rencana tindak lanjut penyelesaian masalah dan perbaikan tata kelola kepada Pimpinan.', 'Laporan Hasil Penilaian'],
                    ],
                ];
            } else {
                $groups[] = [
                    'title' => $judulPipk,
                    'hint'  => 'Indikator Anggota Tim Penilai PIPK.',
                    'rows'  => [
                        ['D_PIPK_1', 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan, penyampaian data kontrak, dan tata kelola uang persediaan.', 'Data Pelaksanaan Anggaran'],
                        ['D_PIPK_2', 'Pelaksanaan Pengujian Transaksi PIPK: Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas, laporan akuntansi, serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.', 'Lembar Kerja Penilaian'],
                        ['D_PIPK_3', 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.', 'Dokumen Evaluasi RPD'],
                        ['D_PIPK_4', 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan, kualitas implementasi, dan kualitas hasil pelaksanaan anggaran.', 'Dokumen Capaian IKPA'],
                        ['D_PIPK_5', 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.', 'Dokumen Identifikasi Risiko'],
                        ['D_PIPK_6', 'Penyusunan Draf Laporan dan Kertas Kerja: Membantu penyusunan draf kertas kerja pemeriksaan, menyajikan data perkembangan penyerapan anggaran, dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.', 'Kertas Kerja Pemeriksaan'],
                    ],
                ];
            }
        }

        // 2. TIM SAKIP
        if (! empty($ptpProfile['sakip'])) {
            $peranSakip = (string) $ptpProfile['sakip'];
            $groups[] = [
                'title' => "Tim SAKIP ({$peranSakip})",
                'hint'  => 'Indikator Tim Sistem Akuntabilitas Kinerja Instansi Pemerintah (SAKIP).',
                'rows'  => [
                    ['D_SAKIP_1', 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.', 'Data / Laporan'],
                    ['D_SAKIP_2', 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.', 'Dokumen / Naskah'],
                    ['D_SAKIP_3', 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.', 'Kegiatan / Laporan'],
                    ['D_SAKIP_4', 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.', 'Hasil Analisis'],
                ],
            ];
        }

        // 3. TIM PEMBANGUNAN ZI WBK (SESUAI AREA & PERAN KETUA/SEKRETARIS/ANGGOTA)
        if (! empty($ptpProfile['zi_wbk'])) {
            $zi       = (string) $ptpProfile['zi_wbk'];
            $isKetua  = stripos($zi, 'Ketua') !== false;
            $ziRows   = [];

            if (stripos($zi, 'Sekretaris') !== false || stripos($zi, 'Utama') !== false) {
                $ziRows = [
                    ['D_ZI_SEK1', 'Mengoordinasikan pengumpulan draf dokumen dan Lembar Kerja Evaluasi (LKE) berdasarkan PermenPANRB Nomor 90 Tahun 2021 jo Nomor 5 Tahun 2024 dari seluruh area perubahan.', 'Dokumen LKE'],
                    ['D_ZI_SEK2', 'Menyelaraskan, merekapitulasi, dan mengevaluasi kelengkapan draf laporan progres ZI sebelum diajukan secara final kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Draf Laporan Progres'],
                    ['D_ZI_SEK3', 'Menjadi narahubung utama dalam memfasilitasi komunikasi, sinkronisasi jadwal, dan pengawasan antar tim kerja guna mendukung percepatan terwujudnya WBK.', 'Kegiatan Koordinasi'],
                ];
            } elseif (stripos($zi, 'Manajemen Perubahan') !== false) {
                $ziRows = [
                    ['D_ZI_MP1', 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.', 'Dokumen / Instrumen'],
                    ['D_ZI_MP2', 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.', 'Kegiatan'],
                    ['D_ZI_MP3', 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.', 'Dokumen Evidence'],
                    ['D_ZI_MP4', 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.', 'Dokumen / Laporan'],
                ];
            } elseif (stripos($zi, 'Tata Laksana') !== false) {
                if ($isKetua) {
                    $ziRows = [
                        ['D_ZI_TL_K1', 'Pengembangan SOP: Mengoordinasikan penyusunan draf, reviu, dan pemutakhiran Standar Operasional Prosedur (SOP) Utama dan SOP Administrasi Pemerintahan untuk ditetapkan oleh Kepala BGTK.', 'Dokumen SOP'],
                        ['D_ZI_TL_K2', 'Digitalisasi Manajemen: Mengoordinasikan penerapan sistem pemerintahan berbasis elektronik (SPBE), e-office, serta pemenuhan keterbukaan informasi publik.', 'Sistem / Dokumen'],
                        ['D_ZI_TL_K3', 'Pengawasan & Pelaporan: Mengoordinasikan evaluasi efektivitas penerapan SOP/teknologi informasi dan melaporkan hasilnya kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Kegiatan / Laporan'],
                    ];
                } else {
                    $ziRows = [
                        ['D_ZI_TL1', 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.', 'Dokumen SOP'],
                        ['D_ZI_TL2', 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.', 'Dokumen / Sistem'],
                        ['D_ZI_TL3', 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.', 'Berkas Evidence'],
                    ];
                }
            } elseif (stripos($zi, 'Manajemen SDM') !== false) {
                if ($isKetua) {
                    $ziRows = [
                        ['D_ZI_SDM_K1', 'Pelaporan & Pengawasan: Mengoordinasikan pemutakhiran data SIMPEG/SIASN, penegakan kode etik, dan melaporkan progres manajemen SDM kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Laporan / Kegiatan'],
                        ['D_ZI_SDM1', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Dokumen Rekapitulasi SDM'],
                        ['D_ZI_SDM2', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Draf Peta Jabatan'],
                        ['D_ZI_SDM3', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Berkas Evidence ZI'],
                    ];
                } else {
                    $ziRows = [
                        ['D_ZI_SDM1', 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.', 'Dokumen Rekapitulasi SDM'],
                        ['D_ZI_SDM2', 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.', 'Draf Peta Jabatan'],
                        ['D_ZI_SDM3', 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.', 'Berkas Evidence ZI'],
                    ];
                }
            } elseif (stripos($zi, 'Akuntabilitas') !== false) {
                if ($isKetua) {
                    $ziRows = [
                        ['D_ZI_AK_K1', 'Keterlibatan Pimpinan: Mengoordinasikan penyiapan draf target kinerja dan Perjanjian Kinerja (PK) yang melibatkan pimpinan untuk disahkan dan ditetapkan oleh Kepala BGTK.', 'Dokumen PK'],
                        ['D_ZI_AK_K2', 'Pengelolaan SAKIP: Mengoordinasikan penyusunan draf Indikator Kinerja Utama (IKU), pelaporan kinerja (LAKIP), dan evaluasi SAKIP internal.', 'Dokumen SAKIP / LAKIP'],
                        ['D_ZI_AK_K3', 'Peningkatan Kapasitas & Pelaporan: Mengoordinasikan upaya peningkatan kapasitas SDM pengelola akuntabilitas kinerja dan melaporkan capaiannya kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Laporan / Kegiatan'],
                    ];
                } else {
                    $ziRows = [
                        ['D_ZI_AK1', 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.', 'Dokumen'],
                        ['D_ZI_AK2', 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.', 'Dokumen / Laporan'],
                        ['D_ZI_AK3', 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.', 'Berkas Evidence'],
                    ];
                }
            } elseif (stripos($zi, 'Pengawasan') !== false) {
                if ($isKetua) {
                    $ziRows = [
                        ['D_ZI_PP_K1', 'Pengendalian Internal: Mengoordinasikan penyusunan draf pedoman Unit Pengendalian Gratifikasi (UPG), implementasi Whistleblowing System (WBS), dan peta benturan kepentingan untuk ditetapkan oleh Kepala BGTK.', 'Dokumen Pedoman'],
                        ['D_ZI_PP_K2', 'Penguatan SPIP: Mengoordinasikan pelaksanaan penilaian Pengendalian Intern atas Pelaporan Keuangan (PIPK) dan mitigasi risiko operasional lembaga.', 'Kegiatan / Dokumen'],
                        ['D_ZI_PP_K3', 'Pelaporan Pengaduan: Mengoordinasikan tindak lanjut aduan masyarakat dan melaporkan hasil pengawasan/pengaduan kepada Ketua Tim ZI WBK dan Kepala BGTK.', 'Laporan Pengawasan'],
                    ];
                } else {
                    $ziRows = [
                        ['D_ZI_PP1', 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.', 'Dokumen / Laporan'],
                        ['D_ZI_PP2', 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.', 'Kegiatan / Dokumen'],
                        ['D_ZI_PP3', 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.', 'Berkas Evidence'],
                    ];
                }
            } elseif (stripos($zi, 'Layanan Publik') !== false) {
                if ($isKetua) {
                    $ziRows = [
                        ['D_ZI_LP_K1', 'Membangun koordinasi, evaluasi, dan pengawasan efektif untuk mempercepat Pembangunan ZI menuju WBK.', 'Kegiatan / Rapat'],
                        ['D_ZI_LP_K2', 'Menyusun dan melaporkan hasil pelaksanaan kegiatan pembangunan Zona Integritas.', 'Laporan'],
                        ['D_ZI_LP_K3', 'Penyusunan, penetapan, dan publikasi Maklumat Pelayanan serta Standar Pelayanan Publik.', 'Dokumen Standar'],
                        ['D_ZI_LP_K4', 'Pelaksanaan Survei Kepuasan Masyarakat (SKM) dan Survei Persepsi Anti Korupsi (SPAK) secara berkala.', 'Laporan Survei'],
                        ['D_ZI_LP_K5', 'Pengelolaan sarana/prasarana fisik maupun digital untuk kemudahan, kenyamanan, dan keterjangkauan layanan publik.', 'Kegiatan / Layanan'],
                    ];
                } else {
                    $ziRows = [
                        ['D_ZI_LP1', 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.', 'Layanan / Kegiatan'],
                        ['D_ZI_LP2', 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.', 'Data / Rekapitulasi'],
                        ['D_ZI_LP3', 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.', 'Berkas Evidence'],
                    ];
                }
            }

            if (! empty($ziRows)) {
                $groups[] = [
                    'title' => "Tim Pembangunan ZI WBK — {$zi}",
                    'hint'  => 'Indikator Tim Pembangunan Zona Integritas WBK sesuai area perubahan.',
                    'rows'  => $ziRows,
                ];
            }
        }

        // 4. TIM SATUAN PENGAWASAN INTERN (SPI)
        if (! empty($ptpProfile['spi'])) {
            $peranSpi = (string) $ptpProfile['spi'];
            if (stripos($peranSpi, 'Ketua') !== false) {
                $groups[] = [
                    'title' => "Tim SPI ({$peranSpi})",
                    'hint'  => 'Indikator Ketua Tim Satuan Pengawasan Intern (SPI).',
                    'rows'  => [
                        ['D_SPI_K1', 'Menyusun kebijakan program kerja dan anggaran pengawasan tahunan di lingkungan BGTK Lampung.', 'Program Kerja'],
                        ['D_SPI_K2', 'Membahas penugasan dan mengomunikasikan kebijakan serta program pengawasan kepada anggota SPI dan pimpinan unit kerja.', 'Kegiatan Koordinasi'],
                        ['D_SPI_K3', 'Memimpin rapat internal SPI dan memimpin langsung pelaksanaan tugas pengawasan di lapangan.', 'Kegiatan'],
                        ['D_SPI_K4', 'Melaksanakan supervisi terhadap pelaksanaan pengawasan kebijakan program pengelolaan kepegawaian, keuangan, dan Barang Milik Negara (BMN).', 'Kegiatan Supervisi'],
                        ['D_SPI_K5', 'Mereviu draf laporan hasil pengawasan bersama anggota SPI dan menandatangani laporan pengawasan final.', 'Dokumen Laporan'],
                        ['D_SPI_K6', 'Melakukan evaluasi terhadap pelaksanaan tugas pengawasan dan mendorong percepatan tindak lanjut hasil pengawasan intern maupun ekstern termasuk pelaporan e-SPI KPK.', 'Laporan Evaluasi'],
                        ['D_SPI_K7', 'Melaporkan hasil pengawasan dan memberikan saran serta rekomendasi secara berkala kepada Kepala BGTK Lampung.', 'Laporan'],
                    ],
                ];
            } else {
                $groups[] = [
                    'title' => "Tim SPI ({$peranSpi})",
                    'hint'  => 'Indikator Anggota Tim Satuan Pengawasan Intern (SPI).',
                    'rows'  => [
                        ['D_SPI_1', 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi.', 'Program Kerja Pengawasan'],
                        ['D_SPI_2', 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian, keuangan, dan BMN di lingkungan BGTK.', 'Kertas Kerja Audit'],
                        ['D_SPI_3', 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan.', 'Catatan Hasil Reviu'],
                        ['D_SPI_4', 'Menyusun draf laporan hasil pengawasan, mengisi instrumen pengawasan, dan merumuskan catatan temuan pengawasan.', 'Laporan Hasil Pengawasan'],
                        ['D_SPI_5', 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK.', 'Data Responden e-SPI'],
                        ['D_SPI_6', 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal.', 'Notula Rapat'],
                    ],
                ];
            }
        }

        // 5. TIM UNIT LAYANAN TERPADU (ULT)
        if (! empty($ptpProfile['ult'])) {
            $ult = (string) $ptpProfile['ult'];
            if (stripos($ult, 'Back Office') !== false) {
                $groups[] = [
                    'title' => "Tim ULT — {$ult}",
                    'hint'  => 'Indikator Tim Back Office Unit Layanan Terpadu (ULT).',
                    'rows'  => [
                        ['D_ULT_BO1', 'Penyediaan Informasi Teknis Substantif: Menyusun jawaban dan bahan konsultasi teknis terkait program prioritas BGTK Lampung (seperti PPG, PM, KKA, BCKS, Sekolah Model, Pengelolaan Kinerja, dan Kemitraan).', 'Bahan Konsultasi'],
                        ['D_ULT_BO2', 'Penanganan Konsultasi Rujukan: Menerima dan menyelesaikan rujukan permohonan konsultasi dari petugas Front Office.', 'Layanan Konsultasi'],
                        ['D_ULT_BO3', 'Verifikasi & Validasi Data Substantif: Memastikan keabsahan data dan informasi teknis yang dikeluarkan oleh lembaga kepada pemohon.', 'Data Tervalidasi'],
                    ],
                ];
            } else {
                $groups[] = [
                    'title' => "Tim ULT — {$ult}",
                    'hint'  => 'Indikator Tim Survei Kepuasan Masyarakat Unit Layanan Terpadu (ULT).',
                    'rows'  => [
                        ['D_ULT_SKM1', 'Pengelolaan Aplikasi & Instrumen SKM: Mengelola dan memutakhirkan tautan/sistem aplikasi e-Survei Kepuasan Masyarakat BGTK Lampung.', 'Sistem / Instrumen'],
                        ['D_ULT_SKM2', 'Rekapitulasi & Analisis Data SKM: Merekapitulasi hasil penilaian kepuasan masyarakat secara berkala (bulanan/triwulanan).', 'Rekapitulasi Data'],
                        ['D_ULT_SKM3', 'Penyusunan Laporan Indeks Kepuasan: Menyusun draf Laporan Hasil SKM dan rekomendasi perbaikan kualitas layanan publik kepada Pimpinan.', 'Laporan & Infografis'],
                    ],
                ];
            }
        }

        // 6. MENTOR MAGANG KEMNAKER
        if (! empty($ptpProfile['mentor_magang'])) {
            $groups[] = [
                'title' => 'Mentor Magang Kemnaker',
                'hint'  => 'Indikator pembimbingan dan evaluasi peserta pemagangan Kemnaker.',
                'rows'  => [
                    ['D_MAGANG_1', 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.', 'Kegiatan Pembimbingan'],
                    ['D_MAGANG_2', 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.', 'Dokumen Evaluasi Bulanan'],
                    ['D_MAGANG_3', 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.', 'Laporan Evaluasi Akhir'],
                ],
            ];
        }

        // 7. AGEN PERUBAHAN
        if (! empty($ptpProfile['agen_perubahan'])) {
            $groups[] = [
                'title' => (string) $ptpProfile['agen_perubahan'],
                'hint'  => 'Indikator pelaksanaan rencana tindak Agen Perubahan.',
                'rows'  => [
                    ['D_AGEN_1', 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.', 'Dokumen Rencana Tindak'],
                    ['D_AGEN_2', 'Melaksanakan langkah konkret perubahan di unit kerja serta mengadministrasikan seluruh tahapan pelaksanaan rencana tindak secara konsisten.', 'Kegiatan'],
                    ['D_AGEN_3', 'Melaksanakan internalisasi rencana tindak perubahan dan rencana aksi Reformasi Birokrasi kepada pegawai melalui pertemuan rutin berbagi pengetahuan, sosialisasi, atau pelatihan kantor sendiri.', 'Kegiatan Sosialisasi'],
                    ['D_AGEN_4', 'Memberikan keyakinan, keteladanan perilaku, serta menggerakkan partisipasi aktif seluruh pegawai untuk menerapkan budaya kerja positif menuju unit kerja yang lebih baik.', 'Kegiatan'],
                    ['D_AGEN_5', 'Merumuskan alternatif solusi atas kendala perubahan serta memfasilitasi mediasi penyelesaian masalah dan komunikasi dua arah antara pegawai dengan pengambil keputusan.', 'Kegiatan / Dokumen'],
                    ['D_AGEN_6', 'Melaksanakan koordinasi pertukaran pengetahuan dan replikasi kemajuan perubahan antar unit kerja melalui pertemuan Forum Agen Perubahan bersama Tim Reformasi Birokrasi Internal.', 'Kegiatan Forum'],
                    ['D_AGEN_7', 'Mengikuti kegiatan pembinaan dan pengembangan kapasitas Agen Perubahan melalui pelatihan, studi banding, lokakarya, seminar, atau diskusi kelompok terpumpun.', 'Kegiatan'],
                    ['D_AGEN_8', 'Melaksanakan pemantauan dan evaluasi mandiri secara berkala terhadap perkembangan capaian target kinerja dan efektivitas proses pelaksanaan rencana tindak perubahan.', 'Kegiatan Monev'],
                    ['D_AGEN_9', 'Menyusun laporan tertulis hasil pemantauan dan evaluasi pelaksanaan rencana tindak yang memuat capaian kerja, hambatan, serta usulan pemecahan masalah kepada pimpinan instansi dan Tim Reformasi Birokrasi Internal.', 'Laporan'],
                ],
            ];
        }

        // 8. TIM ANTI GRATIFIKASI / PENGENDALIAN GRATIFIKASI
        if (! empty($ptpProfile['anti_gratifikasi'])) {
            $peranGrat = (string) $ptpProfile['anti_gratifikasi'];
            if (stripos($peranGrat, 'Koordinator') !== false || stripos($peranGrat, 'Ketua') !== false) {
                $groups[] = [
                    'title' => "Tim Pengendalian Gratifikasi ({$peranGrat})",
                    'hint'  => 'Indikator Koordinator Tim Pengendalian Gratifikasi.',
                    'rows'  => [
                        ['D_GRAT_K1', 'Mengoordinasikan pelaksanaan rencana kerja pengendalian Gratifikasi serta memberikan saran dan pertimbangan strategis terkait kebijakan pengendalian Gratifikasi kepada pimpinan unit kerja.', 'Dokumen / Kegiatan'],
                        ['D_GRAT_K2', 'Mengoordinasikan penyusunan dan pemutakhiran dokumen identifikasi titik rawan praktik Gratifikasi pada proses bisnis unit kerja serta memantau tindak lanjutnya secara berkala.', 'Dokumen Identifikasi'],
                        ['D_GRAT_K3', 'Memimpin penelaahan atas laporan penerimaan atau penolakan Gratifikasi yang masuk dalam batas waktu lima hari kerja serta menindaklanjuti hasil penelaahan tersebut.', 'Berkas Telaahan'],
                        ['D_GRAT_K4', 'Melakukan koordinasi dan konsultasi dengan KPK maupun UPG tingkat atas terkait pelaksanaan program dan penetapan status kepemilikan Gratifikasi.', 'Kegiatan Koordinasi'],
                        ['D_GRAT_K5', 'Melaksanakan pemantauan dan evaluasi tahunan atas efektivitas pengendalian Gratifikasi untuk memetakan kendala serta kerentanan layanan atau jabatan di unit kerja.', 'Laporan Evaluasi'],
                        ['D_GRAT_K6', 'Memastikan pemberian perlindungan dan kerahasiaan identitas Pelapor serta mengesahkan draf laporan pengendalian Gratifikasi triwulanan, tengah tahunan, dan tahunan kepada pimpinan.', 'Laporan Berkala'],
                    ],
                ];
            } else {
                $groups[] = [
                    'title' => "Tim Pengendalian Gratifikasi ({$peranGrat})",
                    'hint'  => 'Indikator Anggota Tim Pengendalian Gratifikasi.',
                    'rows'  => [
                        ['D_GRAT_1', 'Melaksanakan fungsi layanan informasi dan konsultasi (helpdesk) untuk memberikan penjelasan terkait hak dan kewajiban Pelapor serta perkembangan penanganan laporan Gratifikasi.', 'Layanan Konsultasi'],
                        ['D_GRAT_2', 'Menerima, mengadministrasikan, dan memverifikasi kelengkapan laporan penolakan atau penerimaan Gratifikasi serta menyerahkan tanda terima laporan kepada Pelapor.', 'Berkas Laporan Gratifikasi'],
                        ['D_GRAT_3', 'Melaksanakan pendampingan pimpinan dalam pengendalian gratifikasi.', 'Kegiatan Pendampingan'],
                        ['D_GRAT_4', 'Melaksanakan tugas kedinasan dan sosialisasi pengendalian gratifikasi.', 'Laporan Tugas Kedinasan'],
                        ['D_GRAT_5', 'Memantau tindak lanjut rekomendasi BTK, menyajikan data perkembangan sistem pengendalian Gratifikasi, serta menyusun draf laporan triwulanan, tengah tahunan, dan tahunan.', 'Draf Laporan Berkala'],
                    ],
                ];
            }
        }

        // 9. PENGURUS KORPRI
        if (! empty($ptpProfile['korpri'])) {
            $peranKorpri = (string) $ptpProfile['korpri'];
            $groups[] = [
                'title' => $peranKorpri,
                'hint'  => 'Indikator kepengurusan KORPRI BGTK Provinsi Lampung.',
                'rows'  => [
                    ['D_KORPRI_WK1', 'Membantu Ketua dalam merumuskan, merencanakan, dan mengevaluasi pelaksanaan program kerja KORPRI di lingkungan Balai GTK Provinsi Lampung.', 'Dokumen / Kegiatan'],
                    ['D_KORPRI_WK2', 'Mewakili Ketua KORPRI dalam menghadiri pertemuan, memimpin rapat, atau melaksanakan tugas organisasi lainnya apabila Ketua sedang berhalangan.', 'Kegiatan / Rapat'],
                    ['D_KORPRI_WK3', 'Melakukan pengawasan dan pengendalian teknis terhadap pelaksanaan kegiatan operasional kepengurusan KORPRI.', 'Kegiatan'],
                    ['D_KORPRI_WK4', 'Memberikan pertimbangan, saran, dan masukan strategis kepada Ketua terkait pengembangan kepengurusan organisasi dan penyelesaian isu-isu keanggotaan.', 'Masukan / Kegiatan'],
                ],
            ];
        }

        // 10. PENGURUS DHARMA WANITA PERSATUAN (DWP)
        if (! empty($ptpProfile['dwp'])) {
            $peranDwp = (string) $ptpProfile['dwp'];
            $groups[] = [
                'title' => "Dharma Wanita Persatuan — {$peranDwp}",
                'hint'  => 'Indikator kepengurusan Dharma Wanita Persatuan (DWP).',
                'rows'  => [
                    ['D_DWP_SEK1', 'Mengelola administrasi dan tata usaha organisasi Dharma Wanita Persatuan (DWP) secara menyeluruh.', 'Kegiatan'],
                    ['D_DWP_SEK2', 'Mengonsep, meregistrasi, dan mendistribusikan surat masuk serta surat keluar DWP.', 'Dokumen / Surat'],
                    ['D_DWP_SEK3', 'Menyiapkan agenda, bahan rapat, dan menyusun notulensi untuk setiap rapat pengurus maupun rapat paripurna anggota DWP.', 'Notula / Kegiatan'],
                    ['D_DWP_SEK4', 'Menyusun Laporan Pelaksanaan Kegiatan (LPK) berkala dan laporan tahunan organisasi DWP.', 'Laporan'],
                    ['D_DWP_SEK5', 'Mengelola, mengklasifikasi, dan memelihara arsip serta dokumen legal organisasi DWP.', 'Dokumen Arsip'],
                ],
            ];
        }

        $items      = [];
        $totalGroup = count($groups);
        foreach ($groups as $gIdx => $grp) {
            $prefix   = $totalGroup > 1 ? 'D.' . ($gIdx + 1) : 'D.';
            $kategori = "{$prefix} Keterlibatan di Tim Pendukung Internal — {$grp['title']}";
            foreach ($grp['rows'] as [$kode, $uraian, $satuan]) {
                $items[] = [
                    'kode_butir'   => $kode,
                    'kategori'     => $kategori,
                    'uraian_tugas' => $uraian,
                    'satuan_hasil' => $satuan,
                    'hint'         => $grp['hint'],
                    'is_berkas'    => false,
                ];
            }
        }

        return $items;
    }
}

if (! function_exists('getAbkPtpTemplateItems')) {
    /**
     * Bangun daftar butir Uraian Tugas ABK yang terpersonalisasi sesuai profil JF PTP pegawai.
     *
     * @param array<string, int> $sptSummary Ringkasan keterlibatan dari tabel penugasan_sdm (opsional)
     * @return list<array{
     *     kode_butir: string,
     *     kategori: string,
     *     uraian_tugas: string,
     *     satuan_hasil: string,
     *     hint: string,
     *     is_berkas: bool
     * }>
     */
    function getAbkPtpTemplateItems(array $ptpProfile, array $sptSummary = []): array
    {
        $items   = [];
        $jenjang = $ptpProfile['jenjang'] ?? 'PTP Ahli Pertama';

        // ─── A. TUGAS UTAMA JF PTP SESUAI JENJANG ─────────────────────────────────
        $katA = 'A. Tugas Utama ' . $jenjang;
        if ($jenjang === 'PTP Ahli Madya') {
            $tugasUtama = [
                ['A1', 'Menganalisis kebutuhan serta memimpin studi kelayakan pengembangan model dan aplikasi e-pembelajaran', 'Laporan / Dokumen'],
                ['A2', 'Menyusun rancangan, standar layanan, pedoman pengelolaan, dan petunjuk pemanfaatan model/aplikasi e-pembelajaran', 'Dokumen Rancangan'],
                ['A3', 'Melaksanakan prosedur pengembangan serta memimpin pembuatan model/aplikasi berbasis e-pembelajaran', 'Model / Aplikasi'],
                ['A4', 'Melaksanakan penerapan model/aplikasi e-pembelajaran (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan'],
                ['A5', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan model/aplikasi e-pembelajaran)', 'Dokumen / Kegiatan'],
                ['A6', 'Mengendalikan, memantau, dan mengevaluasi penerapan serta pemanfaatan model/aplikasi e-pembelajaran', 'Laporan Evaluasi'],
            ];
        } elseif ($jenjang === 'PTP Ahli Muda') {
            $tugasUtama = [
                ['A1', 'Menganalisis, mengkaji kebutuhan, serta melakukan studi kelayakan pengembangan hypermedia pembelajaran', 'Laporan Kajian'],
                ['A2', 'Menyusun rancangan dan pedoman/juknis pengembangan hypermedia pembelajaran', 'Dokumen Rancangan'],
                ['A3', 'Melaksanakan prosedur pengembangan serta memimpin/menyelia produksi media dan hypermedia pembelajaran', 'Produk Hypermedia'],
                ['A4', 'Melaksanakan penerapan model pembelajaran berbasis hypermedia (perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan'],
                ['A5', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan hypermedia pembelajaran)', 'Dokumen / Kegiatan'],
                ['A6', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan hypermedia pembelajaran', 'Laporan Evaluasi'],
            ];
        } else {
            $tugasUtama = [
                ['A1', 'Menganalisis dan mengkaji kebutuhan sebagai dasar pengembangan media pembelajaran', 'Laporan Analisis'],
                ['A2', 'Menyusun rancangan media pembelajaran (GBIM, JM, flowchart, storyboard, serta pedoman/juknis)', 'Dokumen Rancangan'],
                ['A3', 'Melaksanakan prosedur pengembangan dan produksi media pembelajaran', 'Media Pembelajaran'],
                ['A4', 'Melaksanakan penerapan model pembelajaran berbasis media (studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, dan sosialisasi)', 'Kegiatan / Laporan'],
                ['A5', 'Melaksanakan difusi (menyusun peta jalan, menyebarluaskan, dan membimbing pemanfaatan hasil pengembangan media pembelajaran)', 'Dokumen / Kegiatan'],
                ['A6', 'Mengendalikan, memantau, dan mengevaluasi efektivitas pemanfaatan media pembelajaran', 'Laporan Evaluasi'],
            ];
        }

        foreach ($tugasUtama as [$kode, $uraian, $satuan]) {
            $items[] = [
                'kode_butir'   => $kode,
                'kategori'     => $katA,
                'uraian_tugas' => $uraian,
                'satuan_hasil' => $satuan,
                'hint'         => 'Diisi jika mengerjakan tugas pengembangan di luar kegiatan kepanitiaan rutin kantor.',
                'is_berkas'    => false,
            ];
        }

        // ─── B. PERAN UTAMA PADA PROGRAM / KEGIATAN BGTK ──────────────────────────
        $katB = 'B. Peran Utama pada Program / Kegiatan BGTK';
        $fasilHint = ! empty($sptSummary['fasil'])
            ? "Referensi SPT 2026: tercatat {$sptSummary['fasil']}x sebagai Fasilitator."
            : 'Termasuk persiapan bahan, koordinasi, dan penyampaian materi pada program BGTK.';
        $modulHint = ! empty($sptSummary['modul'])
            ? "Referensi SPT 2026: tercatat {$sptSummary['modul']}x pada kegiatan Penyusunan/Reviu Modul."
            : 'Penyusunan desain, draf, uji keterbacaan, finalisasi modul/instrumen kegiatan BGTK.';
        $pjHint    = ! empty($sptSummary['pimpinan_panitia'])
            ? "Referensi SPT 2026: tercatat {$sptSummary['pimpinan_panitia']}x sebagai PJ/Ketua/Sekretaris."
            : 'Khusus peran kunci PJ / Ketua / Sekretaris kegiatan (bukan anggota panitia lapangan biasa).';

        $peranProgram = [
            ['B1', 'Menjalankan peran utama sebagai PIC Program pada kegiatan prioritas BGTK (MatGem, PM & KKA, PKGSD MBI, Sekolah Model, BCKS, BK, STEM, PID, UKKJ, Inklusi, HGN, Selasa Belajar, dll.)', 'Program / Kegiatan', 'Koordinasi perencanaan, pelaksanaan, hingga pelaporan program.'],
            ['B2', 'Menjalankan peran utama sebagai Fasilitator pada program/kegiatan pelatihan BGTK', 'Kegiatan', $fasilHint],
            ['B3', 'Menjalankan peran utama sebagai Narasumber pada kegiatan BGTK', 'Kegiatan', 'Persiapan materi dan pemaparan sebagai narasumber kegiatan.'],
            ['B4', 'Menjalankan peran utama sebagai Penyusun Modul / Instrumen pada kegiatan BGTK', 'Dokumen / Kegiatan', $modulHint],
            ['B5', 'Menjalankan peran utama sebagai Penanggung Jawab (PJ) / Ketua / Sekretaris Kegiatan BGTK', 'Kegiatan', $pjHint],
        ];

        foreach ($peranProgram as [$kode, $uraian, $satuan, $hint]) {
            $items[] = [
                'kode_butir'   => $kode,
                'kategori'     => $katB,
                'uraian_tugas' => $uraian,
                'satuan_hasil' => $satuan,
                'hint'         => $hint,
                'is_berkas'    => false,
            ];
        }

        // ─── C. TUGAS TIM KERJA INTI (OTOMATIS SESUAI SK TIM KERJA) ───────────────
        $timKerja  = $ptpProfile['tim_kerja'] ?? 'Tim Kerja Peningkatan Kompetensi';
        $peranTim  = $ptpProfile['peran_tim_kerja'] ?? 'Anggota';
        $katC      = "C. Tugas Inti {$timKerja} ({$peranTim})";

        if ($timKerja === 'Tim Kerja Data dan Evaluasi') {
            $tugasTim = [
                ['C_DE1', 'Verifikasi & validasi berkas UKKJ JF Guru', 'Berkas', 'Volume diisi jumlah berkas setahun; gunakan bantu menit/berkas untuk konversi otomatis ke jam efektif.', true],
                ['C_DE2', 'Verifikasi & validasi berkas PPG (Pendidikan Profesi Guru)', 'Berkas', 'Volume diisi jumlah berkas setahun; gunakan bantu menit/berkas untuk konversi otomatis ke jam efektif.', true],
                ['C_DE3', 'Verifikasi & validasi data Kualifikasi Akademik S1/D4 (SIPKA)', 'Berkas', 'Volume diisi jumlah berkas setahun; gunakan bantu menit/berkas untuk konversi otomatis ke jam efektif.', true],
                ['C_DE4', 'Pengelolaan LMS / admin kelas & pemantauan keaktifan peserta pelatihan', 'Kelas / Kegiatan', 'Dapat diisi jumlah kelas yang diampu dalam 1 tahun beserta jam efektif per kelas.', false],
                ['C_DE5', 'Pengolahan data kinerja & penyusunan laporan hasil evaluasi program', 'Laporan / Dokumen', 'Pengolahan data evaluasi penyelenggaraan & dampak program BGTK.', false],
            ];
        } elseif ($timKerja === 'Tim Kerja Kemitraan dan Publikasi') {
            $tugasTim = [
                ['C_KP1', 'Digitalisasi konten & pemutakhiran media sosial / website lembaga', 'Konten / Kegiatan', 'Produksi konten informasi, publikasi kegiatan, dan pemutakhiran kanal resmi.', false],
                ['C_KP2', 'Penyusunan draf MoU/PKS, audiensi, dan dokumentasi kerja sama kemitraan', 'Dokumen / Kegiatan', 'Penyiapan naskah kerja sama dan fasilitasi audiensi mitra daerah/instansi.', false],
                ['C_KP3', 'Layanan permohonan informasi / konsultasi kemitraan & Survei Kepuasan Masyarakat (SKM)', 'Layanan / Laporan', 'Pelayanan konsultasi kemitraan dan pengolahan instrumen SKM.', false],
                ['C_KP4', 'Rekapitulasi tanggapan masyarakat & penyusunan laporan kegiatan kemitraan', 'Laporan', 'Penyusunan rekapitulasi umpan balik publik dan laporan evaluasi kemitraan.', false],
            ];
        } else {
            $tugasTim = [
                ['C_PK1', 'Menyusun model, modul, naskah, dan media pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Dokumen / Modul', 'Diisi hanya jika belum dihitung pada peran utama Bagian B.', false],
                ['C_PK2', 'Melaksanakan uji coba dan reviu model serta media pelatihan', 'Kegiatan / Dokumen', 'Pelaksanaan telaah, reviu, dan uji keterbacaan perangkat pelatihan.', false],
                ['C_PK3', 'Menjadi fasilitator, instruktur, atau narasumber pelatihan (di luar yang sudah dihitung pada Bagian B)', 'Kegiatan', 'Diisi hanya jika belum dihitung pada peran utama Bagian B.', false],
                ['C_PK4', 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan', 'Kegiatan / Laporan', 'Pemantauan implementasi pascapelatihan secara substantif.', false],
            ];
        }

        if ($peranTim === 'Ketua Tim') {
            array_unshift($tugasTim, [
                'C_KETUA',
                "Koordinasi perencanaan, pembagian tugas, pengendalian mutu, dan evaluasi {$timKerja} (Ketua Tim Kerja)",
                'Kegiatan / Laporan',
                'Khusus Ketua Tim Kerja: rapat koordinasi pimpinan, distribusi tugas anggota, dan pemantauan target tim.',
                false,
            ]);
        }

        if (($ptpProfile['peran_fungsional'] ?? '') === 'Koordinator') {
            array_unshift($tugasTim, [
                'C_KOORD_JF',
                'Mengoordinasikan pembagian peran, peta jalan (roadmap), dan penyelarasan tugas seluruh Pejabat Fungsional Pengembang Teknologi Pembelajaran (PTP) dalam mendukung program strategis BGTK Provinsi Lampung',
                'Kegiatan / Laporan',
                'Khusus Koordinator Fungsional Pendidikan.',
                false,
            ]);
        }

        foreach ($tugasTim as [$kode, $uraian, $satuan, $hint, $isBerkas]) {
            $items[] = [
                'kode_butir'   => $kode,
                'kategori'     => $katC,
                'uraian_tugas' => $uraian,
                'satuan_hasil' => $satuan,
                'hint'         => $hint,
                'is_berkas'    => $isBerkas,
            ];
        }

        // ─── D. TIM PENDUKUNG INTERNAL (SESUAI INDIKATOR DOKUMEN ABK) ─────────────
        foreach (getAbkPtpTimPendukungItems($ptpProfile) as $dItem) {
            $items[] = $dItem;
        }

        return $items;
    }
}

if (! function_exists('getAbkPtpExtraTemplates')) {
    /**
     * Daftar pilihan cepat indikator resmi Tim Pendukung Internal tambahan
     * bila pegawai ditugaskan pada tim baru di luar pemetaan awal.
     *
     * @return list<array{label: string, kategori: string, uraian_tugas: string, satuan_hasil: string}>
     */
    function getAbkPtpExtraTemplates(): array
    {
        $katTambahan = 'D. Keterlibatan di Tim Pendukung Internal — Tugas Tambahan';
        return [
            [
                'label'        => 'Mentor Magang Kemnaker (1) — Bimbingan & Kehadiran',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker',
                'uraian_tugas' => 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.',
                'satuan_hasil' => 'Kegiatan Pembimbingan',
            ],
            [
                'label'        => 'Mentor Magang Kemnaker (2) — Penilaian Bulanan & Portal Monev',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker',
                'uraian_tugas' => 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.',
                'satuan_hasil' => 'Dokumen Evaluasi Bulanan',
            ],
            [
                'label'        => 'Mentor Magang Kemnaker (3) — Laporan Akhir & Sertifikat',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Mentor Magang Kemnaker',
                'uraian_tugas' => 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.',
                'satuan_hasil' => 'Laporan Evaluasi Akhir',
            ],
            [
                'label'        => 'Agen Perubahan — Rencana Tindak Perubahan',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan',
                'uraian_tugas' => 'Menyusun dokumen rencana tindak perubahan individu dan kelompok yang selaras dengan nilai organisasi, isu strategis, serta peta jalan Reformasi Birokrasi untuk diajukan kepada pimpinan.',
                'satuan_hasil' => 'Dokumen Rencana Tindak',
            ],
            [
                'label'        => 'Agen Perubahan — Pelaksanaan & Internalisasi Budaya Kerja',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan',
                'uraian_tugas' => 'Melaksanakan langkah konkret perubahan di unit kerja serta internalisasi rencana aksi Reformasi Birokrasi kepada pegawai.',
                'satuan_hasil' => 'Kegiatan',
            ],
            [
                'label'        => 'Agen Perubahan — Pemantauan & Laporan Evaluasi Rencana Tindak',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Anggota Agen Perubahan',
                'uraian_tugas' => 'Melaksanakan pemantauan mandiri berkala serta menyusun laporan tertulis hasil evaluasi pelaksanaan rencana tindak perubahan kepada pimpinan instansi dan Tim RB Internal.',
                'satuan_hasil' => 'Laporan',
            ],
            [
                'label'        => 'Anggota Tim Anti Gratifikasi — Layanan Konsultasi & Verifikasi Laporan',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi',
                'uraian_tugas' => 'Melaksanakan fungsi layanan informasi/konsultasi (helpdesk) serta menerima, mengadministrasikan, dan memverifikasi kelengkapan laporan penolakan atau penerimaan Gratifikasi.',
                'satuan_hasil' => 'Berkas Laporan Gratifikasi',
            ],
            [
                'label'        => 'Anggota Tim Anti Gratifikasi — Pendampingan, Sosialisasi & Laporan Berkala',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Tim Pengendalian Gratifikasi',
                'uraian_tugas' => 'Melaksanakan pendampingan pimpinan, sosialisasi pengendalian gratifikasi, serta menyusun draf laporan berkala pengendalian Gratifikasi.',
                'satuan_hasil' => 'Draf Laporan Berkala',
            ],
            [
                'label'        => 'Pengurus KORPRI — Perumusan & Pelaksanaan Program Kerja',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Pengurus KORPRI',
                'uraian_tugas' => 'Menyusun rencana, mengoordinasikan kegiatan pembinaan jiwa korps/peringatan hari besar, serta mengevaluasi program kerja KORPRI di lingkungan BGTK Provinsi Lampung.',
                'satuan_hasil' => 'Kegiatan / Dokumen',
            ],
            [
                'label'        => 'Pengurus Dharma Wanita Persatuan (DWP) — Administrasi / Keuangan',
                'kategori'     => 'D. Keterlibatan di Tim Pendukung Internal — Dharma Wanita Persatuan (DWP)',
                'uraian_tugas' => 'Mengelola administrasi persuratan, notulensi, atau penatausahaan keuangan rutin serta laporan kegiatan organisasi Dharma Wanita Persatuan (DWP).',
                'satuan_hasil' => 'Kegiatan / Laporan',
            ],
            [
                'label'        => 'Pembuatan Aplikasi Pembelajaran TIK (PTP Ahli Madya)',
                'kategori'     => 'A. Tugas Utama PTP Ahli Madya',
                'uraian_tugas' => 'Memimpin pembuatan aplikasi pembelajaran berbasis Teknologi Informasi dan Komunikasi (TIK) untuk mendukung proses belajar GTK.',
                'satuan_hasil' => 'Aplikasi / Dokumen',
            ],
            [
                'label'        => 'Tugas Kedinasan Tambahan Lainnya',
                'kategori'     => $katTambahan,
                'uraian_tugas' => '',
                'satuan_hasil' => 'Kegiatan / Dokumen',
            ],
        ];
    }
}
