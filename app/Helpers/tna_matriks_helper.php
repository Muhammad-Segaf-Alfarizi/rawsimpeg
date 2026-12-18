<?php

/**
 * Helper Matriks Kompetensi TNA BGTK Provinsi Lampung.
 *
 * Sumber data & rumus acuan: Sheet `SU - MATRIK KOMPETENSI` (19 Kelompok Jabatan, 54 Pegawai).
 * Aturan penilaian:
 *  - Nilai tiap aspek (1..8): 1 = Tidak sesuai/di bawah standar, 2 = Sesuai standar, 3 = Melampaui standar (maks. 3).
 *  - Jumlah Nilai Kompetensi: SUM(aspek 1..8) [maks. 24].
 *  - Status Kompetensi: >= 18 -> KOMPETEN | < 18 -> TIDAK KOMPETEN.
 */

if (! function_exists('getTnaMatriksAspekList')) {
    /**
     * Daftar 8 aspek kompetensi standar SU - Matrik Kompetensi.
     *
     * @return array<int, array{no: int, kode: string, label: string, db_aktual: string, db_nilai: string}>
     */
    function getTnaMatriksAspekList(): array
    {
        return [
            1 => ['no' => 1, 'kode' => 'pendidikan',     'label' => 'Pendidikan',              'db_aktual' => 'aspek_1_aktual', 'db_nilai' => 'aspek_1_nilai'],
            2 => ['no' => 2, 'kode' => 'kursus',         'label' => 'Kursus / Pelatihan',      'db_aktual' => 'aspek_2_aktual', 'db_nilai' => 'aspek_2_nilai'],
            3 => ['no' => 3, 'kode' => 'pengalaman',     'label' => 'Pengalaman Kerja',        'db_aktual' => 'aspek_3_aktual', 'db_nilai' => 'aspek_3_nilai'],
            4 => ['no' => 4, 'kode' => 'pangkat_gol',    'label' => 'Pangkat / Golongan Ruang','db_aktual' => 'aspek_4_aktual', 'db_nilai' => 'aspek_4_nilai'],
            5 => ['no' => 5, 'kode' => 'pengetahuan',    'label' => 'Pengetahuan',             'db_aktual' => 'aspek_5_aktual', 'db_nilai' => 'aspek_5_nilai'],
            6 => ['no' => 6, 'kode' => 'kecakapan',      'label' => 'Kecakapan',               'db_aktual' => 'aspek_6_aktual', 'db_nilai' => 'aspek_6_nilai'],
            7 => ['no' => 7, 'kode' => 'potensi',        'label' => 'Potensi',                 'db_aktual' => 'aspek_7_aktual', 'db_nilai' => 'aspek_7_nilai'],
            8 => ['no' => 8, 'kode' => 'sikap_kerja',    'label' => 'Sikap Kerja',             'db_aktual' => 'aspek_8_aktual', 'db_nilai' => 'aspek_8_nilai'],
        ];
    }
}

if (! function_exists('getTnaMatriksJabatanList')) {
    /**
     * Daftar 19 kelompok jabatan beserta syarat jabatan 8 aspek dari SU - Matrik Kompetensi.
     *
     * @return array<int, array<string, mixed>>
     */
    function getTnaMatriksJabatanList(): array
    {
        static $data = null;
        if ($data === null) {
            $data = array (
  1 => 
  array (
    'no_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Kepala
(Permendikdasmen No. 5 Tahun 2025, PP No. 11 Tahun 2017 jo. PP No. 17 Tahun 2020 & UU No. 20 Tahun 2023 | Kelas 13)',
    'jabatan_nama' => 'Kepala',
    'regulasi' => '(Permendikdasmen No. 5 Tahun 2025, PP No. 11 Tahun 2017 jo. PP No. 17 Tahun 2020 & UU No. 20 Tahun 2023 | Kelas 13)',
    'kelas_jabatan' => 'Kelas 13',
    'syarat' => 
    array (
      1 => 'Minimal S-1/D-4 atau S-2 bidang Pendidikan/Manajemen/Teknik/Administrasi Negara atau bidang lain yang relevan  ( PP 11/2017 Ps. 54(1)b)',
      2 => '1. Pelatihan Kepemimpinan Administrator (PKA / Diklatpim Tk. III)
2. Pelatihan Manajerial Pengelolaan Satuan Kerja & Keuangan Negara
3. Pelatihan Manajemen Penjaminan Mutu & Peningkatan Kompetensi (PTK  PP 11/2017 Ps. 217(3)c (PKA) & Ps. 55(2); Permendikdasmen 5/2025 Ps. 5–6)',
      3 => 'Memiliki pengalaman pada Jabatan Pengawas/Fungsional Ahli minimal 3-4 tahun di bidang pendidikan/ketatalaksanaan (PP 11/2017 Ps. 54(1)d)',
      4 => 'Minimal Pembina, IV/a (atau Penata Tk. I, III/d sesuai ketentuan jabatan Administrator)  (Permendikdasmen 5/2025 Ps. 15(1))',
      5 => '',
      6 => '1. Mampu memimpin, mengoordinasikan, dan mengendalikan pelaksanaan tugas dan fungsi BGTK.
2. Mampu menetapkan kebijakan teknis kemitraan, fasilitasi, dan peningkatan kompetensi GTK.
3. Mampu melakukan evaluasi kinerja organisasi dan manajemen risiko. (UU 20/2023 Ps. 15(2); PP 11/2017 Ps. 51(1) & 52(2)a; Permendikdasmen 5/2025 Ps. 19–21)',
      7 => 'Kemampuan manajerial, kepemimpinan strategis, komunikasi verbal, dan pengambilan keputusan.  (PP 11/2017 Ps. 54(1)f & 55(3); PermenPANRB 38/2017)',
      8 => '1. Berintegritas tinggi dan teladan.
2. Visioner, kolaboratif, dan berorientasi pelayanan.
3. Berdaya tahan tinggi terhadap tekanan kerja.                      (UU 20/2023 Ps. 3(2) & Ps. 4 (BerAKHLAK); PP 11/2017 Ps. 54(1)c)',
    ),
  ),
  2 => 
  array (
    'no_jab' => 2,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Kasubbag Umum
(PP 11/2017 Ps. 46, Ps. 54 ayat (2) huruf b, c, d, f & Ps. 55 jo. PP 17/2020; UU 20/2023; Permendikdasmen 5/2025| Kelas 9)',
    'jabatan_nama' => 'Kasubbag Umum',
    'regulasi' => '(PP 11/2017 Ps. 46, Ps. 54 ayat (2) huruf b, c, d, f & Ps. 55 jo. PP 17/2020; UU 20/2023; Permendikdasmen 5/2025| Kelas 9)',
    'kelas_jabatan' => 'Kelas 9',
    'syarat' => 
    array (
      1 => 'Minimal S-1/D-4 bidang Manajemen/Administrasi/Teknik/Hukum/Ekonomi atau bidang lain yang relevan,PP No. 11 Tahun 2017 Pasal 54 ayat (1) huruf b,',
      2 => '1. Pelatihan Kepemimpinan Pengawas (PKP / Diklatpim Tk. IV)
2. Pelatihan Manajemen Kepegawaian, Keuangan Negara (PPK/PPSPM), dan Pengelolaan BMN
3. Pelatihan Pengadaan Barang/Jasa Pemerintah (PBJP) & Tata Naskah Dinas,PP No. 11 Tahun 2017 Pasal 54 ayat (1) huruf f dan Pasal 55 serta UU No. 20 Tahun 2023',
      3 => 'Memiliki pengalaman di bidang ketatausahaan, kepegawaian, keuangan, perencanaan, atau kerumahtanggaan minimal 2-4 tahun,PP No. 11 Tahun 2017 Pasal 54 ayat (2) huruf d',
      4 => 'Minimal Penata, III/c (atau Penata Muda Tk. I, III/b sesuai ketentuan jabatan Pengawas),PP No. 11 Tahun 2017 Pasal 46 dan Pasal 54 ayat (2).',
      5 => '1. Peraturan perundang-undangan bidang kepegawaian, keuangan negara, BMN, dan ketatausahaan.
2. Prosedur Operasional Standar (POS) urusan perencanaan, keuangan, SDM, persuratan, dan kerumahtanggaan.
3. Sistem aplikasi pemerintahan (SAKTI, SIASN, SRIKANDI, SIMAN).PP No. 11 Tahun 2017 Pasal 54 ayat (2) huruf c & f serta Pasal 55.',
      6 => '1. Mampu mengoordinasikan penyusunan rencana program, anggaran, dan laporan akuntabilitas.
2. Mampu mengelola urusan kepegawaian, tata laksana, keuangan, BMN, dan rumah tangga kantor.
3. Mampu melakukan pembinaan dan evaluasi kinerja staf Subbag Umum.PP No. 11 Tahun 2017 Pasal 54 ayat (2) huruf c & f serta Pasal 55.',
      7 => 'Kemampuan manajerial operasional, kemampuan verbal dan numerik, serta ketelitian.PP No. 11 Tahun 2017 Pasal 54 ayat (2) huruf c & f serta Pasal 55.',
      8 => '1. Teliti, disiplin, dan bertanggung jawab.
2. Komunikatif dan mampu bekerja sama.
3. Tahan terhadap tekanan kerja.PP No. 11 Tahun 2017 Pasal 54 ayat (2) huruf c & f serta Pasal 55.',
    ),
  ),
  3 => 
  array (
    'no_jab' => 3,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Analis SDM Aparatur Ahli Pertama
(UU No. 20/2023; PermenPANRB No. 37/2020 jo. PermenPANRB No. 1/2023 & PerBKN No. 3/2023 | Kelas 8)',
    'jabatan_nama' => 'Analis SDM Aparatur Ahli Pertama',
    'regulasi' => '(UU No. 20/2023; PermenPANRB No. 37/2020 jo. PermenPANRB No. 1/2023 & PerBKN No. 3/2023 | Kelas 8)',
    'kelas_jabatan' => 'Kelas 8',
    'syarat' => 
    array (
      1 => 'Berijazah paling rendah sarjana atau diploma empat bidang ilmu administrasi negara/publik, kebijakan publik, manajemen publik, manajemen/pengembangan sumber daya manusia, pemerintahan, dan informatika (Pasal 14 ayat (1) huruf d PermenPANRB No. 37/2020).',
      2 => '1. Wajib mengikuti dan lulus pendidikan dan pelatihan fungsional Analis SDM Aparatur paling lama 3 (tiga) tahun setelah diangkat (Pasal 14 ayat (4)–(5) PermenPANRB No. 37/2020).
2. Pengembangan kompetensi teknis/fungsional pengelolaan SDM Aparatur (Pasal 45 PermenPANRB No. 37/2020 jo. PermenPANRB No. 1/2023).',
      3 => 'Pengangkatan pertama tidak dipersyaratkan pengalaman minimal; perpindahan jabatan minimal 2 (dua) tahun di bidang manajemen SDM Aparatur (Pasal 14 & 15 PermenPANRB No. 37/2020 jo. PermenPANRB No. 1/2023).',
      4 => 'Penata Muda, golongan ruang III/a s.d. Penata Muda Tingkat I, golongan ruang III/b (Pasal 5 ayat (2) huruf a PermenPANRB No. 37/2020; konversi AK predikat \'Baik\' = 12,5 AK/tahun per PerBKN No. 3/2023).',
      5 => '1. UU No. 20 Tahun 2023 tentang ASN dan PermenPANRB No. 1 Tahun 2023 tentang Jabatan Fungsional.
2. Unsur kegiatan pengelolaan sistem SDM Aparatur meliputi pengadaan, pangkat dan jabatan, pengembangan karier, pola karier, promosi, mutasi, penilaian kinerja, penggajian dan tunjangan, penghargaan, disiplin, pemberhentian, jaminan pensiun/hari tua, dan perlindungan (Pasal 6 & Pasal 8 ayat (1) huruf a PermenPANRB No. 37/2020).',
      6 => 'Melaksanakan kegiatan analisis, perancangan, dan evaluasi pengelolaan sistem SDM Aparatur jenjang Ahli Pertama (30 butir kegiatan Pasal 8 ayat (1) huruf a PermenPANRB No. 37/2020) sesuai ekspektasi kinerja pimpinan (PermenPANRB No. 1/2023).',
      7 => 'Standar Kompetensi Teknis, Kompetensi Manajerial, dan Kompetensi Sosial Kultural (Pasal 44 PermenPANRB No. 37/2020).',
      8 => 'Memiliki integritas dan moralitas yang baik (Pasal 14 ayat (1) huruf b PermenPANRB No. 37/2020) serta menerapkan nilai dasar ASN BerAKHLAK (Pasal 3–4 UU No. 20/2023).',
    ),
  ),
  4 => 
  array (
    'no_jab' => 4,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Analis Anggaran Ahli Pertama (Konsolidasi: Analis Keuangan Negara Ahli Pertama)
(UU No. 20/2023; PermenPANRB No. 11/2023 [mencabut 21/2016] jo. PermenPANRB No. 1/2023 & PerBKN No. 3/2023 | Kelas 8)',
    'jabatan_nama' => 'Analis Anggaran Ahli Pertama (Konsolidasi: Analis Keuangan Negara Ahli Pertama)',
    'regulasi' => '(UU No. 20/2023; PermenPANRB No. 11/2023 [mencabut 21/2016] jo. PermenPANRB No. 1/2023 & PerBKN No. 3/2023 | Kelas 8)',
    'kelas_jabatan' => 'Kelas 8',
    'syarat' => 
    array (
      1 => 'Berijazah paling rendah sarjana atau diploma empat bidang Ekonomi, Administrasi, Hukum, atau kualifikasi pendidikan lain sesuai ketentuan Instansi Pembina Kementerian Keuangan (PermenPANRB No. 11/2023; acuan historis Pasal 13 ayat (1) huruf d PermenPANRB No. 21/2016).',
      2 => '1. Pelatihan Fungsional dan Uji Kompetensi/Sertifikasi Jabatan Fungsional di Bidang Keuangan Negara (Analis Keuangan Negara / Penganggaran APBN) oleh Instansi Pembina Kemenkeu/BPPK (PermenPANRB No. 11/2023).
2. Pengembangan kompetensi teknis analisis anggaran dan keuangan negara (PermenPANRB No. 1/2023).',
      3 => 'Pengangkatan pertama tidak dipersyaratkan pengalaman minimal; perpindahan jabatan minimal 2 (dua) tahun di bidang keuangan negara/penganggaran APBN (PermenPANRB No. 11/2023 jo. PermenPANRB No. 1/2023).',
      4 => 'Penata Muda, golongan ruang III/a s.d. Penata Muda Tingkat I, golongan ruang III/b (Kelas Jabatan 8; konversi AK predikat \'Baik\' = 12,5 AK/tahun per PermenPANRB No. 1/2023 & PerBKN No. 3/2023).',
      5 => '1. Peraturan perundang-undangan di bidang keuangan negara, APBN, dan penganggaran berbasis kinerja.
2. Ruang lingkup tugas Jabatan Fungsional di Bidang Keuangan Negara: analisis kebijakan anggaran, penyusunan RKA-K/L, revisi anggaran, standar biaya, serta pemantauan dan evaluasi kinerja anggaran (PermenPANRB No. 11/2023).',
      6 => 'Melaksanakan analisis kebijakan dan teknis di bidang keuangan negara/penganggaran jenjang Ahli Pertama sesuai ruang lingkup tugas dan ekspektasi kinerja pimpinan (PermenPANRB No. 11/2023 jo. PermenPANRB No. 1/2023).',
      7 => 'Standar Kompetensi Teknis, Kompetensi Manajerial, dan Kompetensi Sosial Kultural JF Bidang Keuangan Negara (PermenPANRB No. 11/2023 & PermenPANRB No. 1/2023).',
      8 => 'Memiliki integritas dan moralitas yang baik serta menerapkan nilai dasar ASN BerAKHLAK (Pasal 3–4 UU No. 20/2023).',
    ),
  ),
  5 => 
  array (
    'no_jab' => 5,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Arsiparis Ahli Pertama
(UU No. 20/2023; PermenPANRB No. 48/2014 jo. 13/2016 & 1/2023; Perka ANRI No. 4/2017; PerANRI No. 3/2024 & No. 7/2025 | Kelas 8)',
    'jabatan_nama' => 'Arsiparis Ahli Pertama',
    'regulasi' => '(UU No. 20/2023; PermenPANRB No. 48/2014 jo. 13/2016 & 1/2023; Perka ANRI No. 4/2017; PerANRI No. 3/2024 & No. 7/2025 | Kelas 8)',
    'kelas_jabatan' => 'Kelas 8',
    'syarat' => 
    array (
      1 => 'Berijazah paling rendah sarjana (S-1)/diploma empat (D-IV) bidang kearsipan atau bidang ilmu lain yang relevan sesuai ketentuan Instansi Pembina ANRI (PermenPANRB No. 48/2014 jo. 13/2016; Pasal 1 angka 2 & 4 Perka ANRI No. 4/2017).',
      2 => '1. Pelatihan Fungsional Arsiparis Tingkat Ahli (Peraturan ANRI No. 3 Tahun 2024 tentang Pedoman Penyelenggaraan Pelatihan Kearsipan).
2. Uji Kompetensi dan Sertifikasi Jabatan Fungsional Arsiparis oleh ANRI (Peraturan ANRI No. 7 Tahun 2025).',
      3 => 'Pengangkatan pertama tidak dipersyaratkan pengalaman minimal; perpindahan jabatan minimal 2 (dua) tahun di bidang kearsipan. Sesuai Pasal 16 ayat (1) Perka ANRI No. 4/2017, dapat melaksanakan kegiatan Arsiparis kategori keterampilan berdasarkan penugasan tertulis pimpinan apabila belum terdapat Arsiparis Terampil–Penyelia.',
      4 => 'Penata Muda, golongan ruang III/a s.d. Penata Muda Tingkat I, golongan ruang III/b (Kelas Jabatan 8; konversi AK predikat \'Baik\' = 12,5 AK/tahun per PermenPANRB No. 1/2023 & PerBKN No. 3/2023).',
      5 => '1. UU No. 43 Tahun 2009 tentang Kearsipan, PP No. 28 Tahun 2012, PermenPANRB No. 48/2014 jo. 13/2016, Perka ANRI No. 4/2017, PerANRI No. 3/2024 & No. 7/2025.
2. Kegiatan kearsipan Arsiparis Ahli Pertama: pengelolaan arsip dinamis, pengelolaan arsip statis, pembinaan kearsipan, serta pengelolaan dan penyajian arsip menjadi informasi (Pasal 12 ayat (1) Perka ANRI No. 4/2017).',
      6 => '1. Pengelolaan arsip dinamis: menyeleksi arsip inaktif usul musnah/serah, membuat daftar arsip inaktif usul musnah/serah, melaksanakan pemusnahan dan penyerahan arsip (Pasal 12 ayat (2) Perka ANRI No. 4/2017).
2. Pengelolaan arsip statis, pembinaan kearsipan, serta pengelolaan dan penyajian arsip menjadi informasi (Pasal 12 ayat (3)–(5) Perka ANRI No. 4/2017).',
      7 => 'Standar Kompetensi Teknis Kearsipan, Kompetensi Manajerial, dan Kompetensi Sosial Kultural (PermenPANRB No. 1/2023 & PerANRI No. 7/2025).',
      8 => 'Memiliki integritas dan moralitas yang baik, menjaga kerahasiaan arsip negara (UU No. 43/2009), serta menerapkan nilai dasar ASN BerAKHLAK (Pasal 3–4 UU No. 20/2023).',
    ),
  ),
  6 => 
  array (
    'no_jab' => 6,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Penelaah Teknis Kebijakan (Bidang Organisasi)
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.21, Hal. 76–81 | Kelas 7)',
    'jabatan_nama' => 'Penelaah Teknis Kebijakan (Bidang Organisasi)',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.21, Hal. 76–81 | Kelas 7)',
    'kelas_jabatan' => 'Kelas 7',
    'syarat' => 
    array (
      1 => 'S-1/D-4 bidang Pemerintahan/Hukum/Administrasi Negara/Kebijakan Publik/Sosial Politik/Manajemen/Psikologi/Pendidikan atau bidang lain yang relevan dengan tugas jabatan.',
      2 => '- Pelatihan Organisasi dan Manajemen;
- Pelatihan Penyusunan POS AP; atau
- Pelatihan Analisis Jabatan.',
      3 => 'Di bidang organisasi',
      4 => 'Minimal Penata Muda, III/a (Kelas Jabatan 7)',
      5 => '1. Materi peraturan perundang-undangan terkait organisasi dan tata kerja
2. Prosedur Operasional Standar (POS) bidang organisasi
3. Program kerja unit kerja',
      6 => '- Mampu melakukan analisis bidang organisasi, kelembagaan, jabatan, dan reformasi birokrasi.
- Mampu melakukan penyusunan konsep prosedur operasional standar, rincian tugas, sistem dan prosedur, analisis jabatan, dan penghitungan beban kerja.
- Mampu melakukan evaluasi organisasi, sistem dan prosedur, pelayanan publik, pelaksanaan reformasi birokrasi, dan jabatan.',
      7 => '- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.
- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel.
- Bakat Numerik: Kemampuan untuk melakukan operasi aritmatik secara tepat dan akurat.',
      8 => '- Feeling-Idea-Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran perasaan, gagasan atau fakta dari sudut pandangan pribadi.
- Sensory & Judgmental Criteria (SJC): Kemampuan menyesuaikan diri pada kegiatan perbuatan kesimpulan penilaian atau pembuatan peraturan berdasarkan kriteria rangsangan indera atau atas dasar pertimbangan pribadi.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.',
    ),
  ),
  7 => 
  array (
    'no_jab' => 7,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Penelaah Teknis Kebijakan (Bidang Keuangan)
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.20, Hal. 70–75 | Kelas 7)',
    'jabatan_nama' => 'Penelaah Teknis Kebijakan (Bidang Keuangan)',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.20, Hal. 70–75 | Kelas 7)',
    'kelas_jabatan' => 'Kelas 7',
    'syarat' => 
    array (
      1 => 'S-1/D-4 bidang Ekonomi, Manajemen/Administrasi, Administrasi Negara/Akuntansi/Manajemen Aset atau bidang lain yang relevan dengan tugas jabatan',
      2 => '- Pelatihan kerugian negara; atau
- Pelatihan sistem akuntansi Instansi; atau
- Pelatihan perbendaharaan, atau
- Pelatihan Pengelolaan Barang dan Jasa.',
      3 => 'Di bidang Perbendaharaan/pelaporan keuangan/di bidang BMN/Pengelolaan data di bidang evaluasi/pelaksanaan program dan anggaran',
      4 => 'Minimal Penata Muda, III/a (Kelas Jabatan 7)',
      5 => '1. Materi peraturan perundang-undangan
2. Prosedur Operasional Standar (POS) bidang keuangan
3. Program kerja unit kerja',
      6 => '- Mampu menganalisis laporan keuangan
- Mampu mengevaluasi pelaksanaan anggaran
- Mampu menyusun pedoman di bidang keuangan',
      7 => '- Bakat numerik: Kemampuan untuk melakukan operasi aritmatik secara tepat dan akurat.
- Bakat verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.
- Bakat ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel.',
      8 => '- Feeling Idea Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran, gagasan, atau fakta dari sudut pandangan pribadi
- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.
- Set of Limits, Tolerance and Other Standar (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.',
    ),
  ),
  8 => 
  array (
    'no_jab' => 8,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Penelaah Teknis Kebijakan (Bidang Sarana dan Prasarana)
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.24, Hal. 92–96 | Kelas 7)',
    'jabatan_nama' => 'Penelaah Teknis Kebijakan (Bidang Sarana dan Prasarana)',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.24, Hal. 92–96 | Kelas 7)',
    'kelas_jabatan' => 'Kelas 7',
    'syarat' => 
    array (
      1 => 'S-1/D-IV bidang Teknik Sipil/Teknik Elektro/Arsitektur/Manajemen/Hukum/Akuntansi/Manajemen Aset atau bidang lain yang sesuai tugas jabatan',
      2 => '- Pelatihan Teknis Manajemen Perkantoran; atau
- Pelatihan Teknis Pengelolaan Barang Milik Negara; atau
- Pelatihan Pengadaan Barang dan Jasa.',
      3 => 'Di bidang pengelolaan sarana dan prasarana, pengadaan barang/jasa, atau barang milik negara',
      4 => 'Minimal Penata Muda, III/a (Kelas Jabatan 7)',
      5 => '1. Materi peraturan perundang-undangan
2. Program kerja unit kerja
3. Prosedur Operasional Standar (POS)',
      6 => '- Mampu menyediakan dukungan teknis dalam pengelolaan sarana dan prasarana, pengadaan barang/jasa, atau barang milik negara;
- Mampu menganalisis data sarana dan prasarana, pengadaan barang/jasa, atau barang milik negara;
- Mampu menyusun konsep usulan rekomendasi dalam pengelolaan sarana dan prasarana, pengadaan barang/jasa, atau barang milik negara;
- Mampu mengoperasikan aplikasi layanan pengadaan',
      7 => '- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.
- Bakat Numerik: Kemampuan untuk melakukan operasi aritmatik secara tepat dan akurat.
- Bakat Pandang Ruang: Kemampuan berpikir secara visual mengenai bentuk-bentuk geometris, untuk memahami gambar-gambar dari benda-benda tiga dimensi.',
      8 => '- Feeling-Idea-Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran perasaan, gagasan atau fakta dari sudut pandangan pribadi.
- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.',
    ),
  ),
  9 => 
  array (
    'no_jab' => 9,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Penelaah Teknis Kebijakan (Bidang Sumber Daya Manusia)
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.26, Hal. 102–107 | Kelas 7)',
    'jabatan_nama' => 'Penelaah Teknis Kebijakan (Bidang Sumber Daya Manusia)',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.26, Hal. 102–107 | Kelas 7)',
    'kelas_jabatan' => 'Kelas 7',
    'syarat' => 
    array (
      1 => 'S-1/D-IV di bidang Manajemen/Pendidikan/Administrasi/Psikologi/Hukum/Sistem Informasi/Statistik atau bidang lain yang relevan dengan tugas jabatan',
      2 => 'Pelatihan di bidang pengelolaan SDM dan/atau bidang pengelolaan pelatihan (TOC dan ToT)',
      3 => 'Di bidang pengelolaan SDM dan/atau bidang pengelolaan pelatihan',
      4 => 'Minimal Penata Muda, III/a (Kelas Jabatan 7)',
      5 => '1. Materi peraturan perundang-undangan terkait Pengelolaan SDM
2. Program kerja unit kerja
3. Prosedur Operasional Standar (POS) bidang pengelolaan SDM',
      6 => '- Mampu menyusun konsep program pengelolaan SDM
- Mampu menyusun bahan pemantauan pengelolaan SDM
- Mampu menyusun bahan evaluasi pengelolaan SDM
- Mampu menyusun konsep pengembangan kompetensi',
      7 => '- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif
- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel
- Intelegensia: Kemampuan belajar secara umum',
      8 => '- Feeling-Idea-Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran perasaan, gagasan atau fakta dari sudut pandangan pribadi.
- Sensory & Judgmental Criteria (SJC): Kemampuan menyesuaikan diri pada kegiatan perbuatan kesimpulan penilaian atau pembuatan peraturan berdasarkan kriteria rangsangan indera atau atas dasar pertimbangan pribadi
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.',
    ),
  ),
  10 => 
  array (
    'no_jab' => 10,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Pengolah Data dan Informasi
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.33, Hal. 136–139 | Kelas 6)',
    'jabatan_nama' => 'Pengolah Data dan Informasi',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.33, Hal. 136–139 | Kelas 6)',
    'kelas_jabatan' => 'Kelas 6',
    'syarat' => 
    array (
      1 => 'D-3 (Diploma-Tiga)',
      2 => 'Diklat di bidang pengolahan data dan informasi',
      3 => 'Di bidang pengolahan data',
      4 => 'Minimal Pengatur, II/c (Kelas Jabatan 6)',
      5 => '1. Materi peraturan perundang-undangan
2. Prosedur Operasional Standar (POS)',
      6 => 'Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi',
      7 => '- Bakat Numerik: Kemampuan untuk melakukan operasi aritmatik secara tepat dan akurat.
- Bakat Ketelitian: Kemampuan menyerap rincian yang berkaitan dalam bahan verbal atau dalam tabel.
- Intelegensia: Kemampuan belajar secara umum.',
      8 => '- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.
- Performing Under Stress (PUS): Kemampuan menyesuaikan diri untuk bekerja dengan ketegangan jiwa jika berhadapan dengan keadaan darurat, kritis, tidak biasa atau bahaya, atau bekerja dengan kecepatan kerja dan perhatian terus menerus merupakan keseluruhan atau sebagian aspek pekerjaan.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.',
    ),
  ),
  11 => 
  array (
    'no_jab' => 11,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Pengadministrasi Perkantoran
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.27, Hal. 108–111 | Kelas 5)',
    'jabatan_nama' => 'Pengadministrasi Perkantoran',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.27, Hal. 108–111 | Kelas 5)',
    'kelas_jabatan' => 'Kelas 5',
    'syarat' => 
    array (
      1 => 'SMA/MA, SMK/MAK bidang Akuntansi dan keuangan/Manajemen Perkantoran atau bidang lain yang relevan dengan tugas jabatan, atau sederajat',
      2 => 'Pelatihan di bidang administrasi/pengelolaan dokumen/kearsipan/administrasi keuangan',
      3 => 'Di bidang administrasi/kearsipan',
      4 => 'Minimal Pengatur Muda, II/a atau PPPK Gol. V (Kelas Jabatan 5)',
      5 => '1. Peraturan terkait kearsipan, anggaran, kepegawaian, kependidikan, pendidik dan tenaga kependidikan, dan kurikulum
2. Prosedur Operasional Standar (POS) terkait kearsipan, anggaran, keuangan, kepegawaian',
      6 => 'Mampu melakukan tugas pemrosesan, pencatatan, pengelompokkan, pendistribusian, penyimpanan, dan pemeliharaan dokumen.',
      7 => '- Bakat Verbal: Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Bakat Ketelitian: Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Intelegensia: Kemampuan belajar secara umum.',
      8 => '- Repetitive and Continuous (REPCON): Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.
- Dealing with People (DEPL): Kemampuan menyesuaikan diri dalam berhubungan dengan orang lain lebih dari hanya penerimaan dan pembuatan instruksi.',
    ),
  ),
  12 => 
  array (
    'no_jab' => 12,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
    'bagian_detail' => 'BAGIAN I: PEJABAT STRUKTURAL, JABATAN FUNGSIONAL NON-PTP, DAN JABATAN PELAKSANA SUBBAG UMUM (PNS - 16 PEGAWAI)',
    'jabatan_raw' => 'Operator Layanan Operasional
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.10, Hal. 16–22 | Kelas 5)',
    'jabatan_nama' => 'Operator Layanan Operasional',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.10, Hal. 16–22 | Kelas 5)',
    'kelas_jabatan' => 'Kelas 5',
    'syarat' => 
    array (
      1 => 'SMA/MA, SMK/MAK bidang Akuntansi dan Keuangan/Manajemen Perkantoran/Desain Komunikasi Visual/Mesin/Listrik/Teknik Kimia/Penyiaran atau bidang lain yang relevan dengan tugas jabatan, atau sederajat',
      2 => 'Sesuai dengan bidang tugas:
- Pelatihan Pengelolaan Barang Milik Negara; atau
- Pelatihan Pengelolaan Perpustakaan; atau
- Pelatihan Kehumasan; atau
- Pelatihan Pengelolaan Arsip.',
      3 => 'Di bidang administrasi',
      4 => 'Minimal Pengatur Muda, II/a atau PPPK Gol. V (Kelas Jabatan 5)',
      5 => '1. Peraturan terkait kearsipan, kehumasan, perpustakaan, pengelolaan BMN, atau pengelolaan laboratorium
2. Prosedur Operasional Standar (POS) terkait kearsipan, kehumasan, perpustakaan, pengelolaan BMN, atau pengelolaan laboratorium',
      6 => 'Sesuai dengan bidang tugas:
- Mampu melakukan tugas pencatatan, pendokumentasian, dan penataan sarana dan prasarana;
- Mampu melakukan tugas kehumasan;
- Mampu melakukan tugas pengelolaan laboratorium; atau
- Mampu melakukan tugas pengelolaan perpustakaan.',
      7 => '- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel;
- Kemampuan membedakan warna: Kemampuan memadukan atau membedakan berbagai warna yang asli, yang gemerlapan;
- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.',
      8 => '- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.
- Dealing with People (DEPL): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.',
    ),
  ),
  13 => 
  array (
    'no_jab' => 13,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
    'bagian_detail' => 'BAGIAN II: JABATAN FUNGSIONAL PENGEMBANG TEKNOLOGI PEMBELAJARAN / PTP (PNS - 18 PEGAWAI | ACUAN: PERMENPANRB NO. 28/2017 JO. 1/2023 & UU NO. 20/2023)',
    'jabatan_raw' => 'PTP Ahli Madya
(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 11)',
    'jabatan_nama' => 'PTP Ahli Madya',
    'regulasi' => '(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 11)',
    'kelas_jabatan' => 'Kelas 11',
    'syarat' => 
    array (
      1 => 'Minimal Sarjana (S-1)/D-IV atau Magister (S-2) di bidang pendidikan, teknologi informasi/komputer, komunikasi/media, dan seni atau kualifikasi pendidikan lain yang ditentukan oleh Instansi Pembina',
      2 => '1. Diklat Fungsional Pengembang Teknologi Pembelajaran
2. Pelatihan Teknis Pengembangan Model & Aplikasi E-Pembelajaran (E-Learning) berbasis TIK
3. Pelatihan Penulisan Karya Tulis/Karya Ilmiah (KTI) & Uji Kompetensi Jabatan Fungsional PTP',
      3 => 'Memiliki pengalaman di bidang pengembangan teknologi pembelajaran (khususnya pengelolaan dan evaluasi model/aplikasi e-pembelajaran)',
      4 => 'Pembina, IV/a s.d. Pembina Utama Muda, IV/c (Target AK minimal 37,5/tahun; syarat naik ke Ahli Utama wajib 12 AK Pengembangan Profesi)',
      5 => '1. Analisis kebutuhan, studi kelayakan, dan perancangan model/aplikasi e-pembelajaran.
2. Standar layanan, pedoman pengelolaan, dan juklak/jukfat media pembelajaran berbasis e-pembelajaran.
3. Pengembangan aplikasi berbasis TIK, implementasi, pengendalian, serta desain dan instrumen evaluasi model/aplikasi e-pembelajaran.',
      6 => '1. Mampu menganalisis kebutuhan dan memimpin studi kelayakan (sebagai ketua tim) pengembangan teknologi pembelajaran.
2. Mampu menyusun rancangan, standar layanan, pedoman, dan memimpin pembuatan aplikasi pembelajaran berbasis TIK (e-pembelajaran).
3. Mampu melaksanakan perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, sosialisasi, pemantauan, dan evaluasi penerapan model/aplikasi e-pembelajaran serta menyusun KTI.',
      7 => 'Kemampuan analisis tingkat lanjut, kepemimpinan tim teknis, kemampuan verbal & numerik, serta inovasi teknologi pembelajaran.',
      8 => '1. Memiliki integritas dan moralitas yang baik.
2. Teliti, kritis, kolaboratif, dan inovatif.
3. Berdaya tahan dalam tekanan kerja.',
    ),
  ),
  14 => 
  array (
    'no_jab' => 14,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
    'bagian_detail' => 'BAGIAN II: JABATAN FUNGSIONAL PENGEMBANG TEKNOLOGI PEMBELAJARAN / PTP (PNS - 18 PEGAWAI | ACUAN: PERMENPANRB NO. 28/2017 JO. 1/2023 & UU NO. 20/2023)',
    'jabatan_raw' => 'PTP Ahli Muda
(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 9)',
    'jabatan_nama' => 'PTP Ahli Muda',
    'regulasi' => '(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 9)',
    'kelas_jabatan' => 'Kelas 9',
    'syarat' => 
    array (
      1 => 'Minimal Sarjana (S-1)/D-IV di bidang pendidikan, teknologi informasi/komputer, komunikasi/media, dan seni atau kualifikasi pendidikan lain yang ditentukan oleh Instansi Pembina',
      2 => '1. Diklat Fungsional Pengembang Teknologi Pembelajaran
2. Pelatihan Teknis Pengembangan & Penyutradaraan Produksi Hypermedia Pembelajaran
3. Pelatihan Metodologi Studi Kelayakan, Evaluasi Media/Hypermedia, & Penulisan KTI (Pengembangan Profesi)',
      3 => 'Memiliki pengalaman di bidang pengembangan teknologi pembelajaran paling sedikit 2 (dua) tahun',
      4 => 'Penata, III/c s.d. Penata Tingkat I, III/d (Target AK minimal 25/tahun; syarat naik ke Ahli Madya wajib 6 AK Pengembangan Profesi)',
      5 => '1. Analisis kebutuhan dan studi kelayakan pengembangan teknologi pembelajaran berbasis hypermedia.
2. Perancangan model/aplikasi, standar layanan, pedoman, juklak, GBIM, JM/flowchart/storyboard, dan naskah hypermedia.
3. Teknik penyutradaraan/penyeliaan produksi media (sederhana, audio, video, multimedia, modul, hypermedia) serta evaluasi pemanfaatan hypermedia.',
      6 => '1. Mampu menganalisis kebutuhan, melakukan studi kelayakan (sebagai anggota tim), dan merancang pembelajaran berbasis hypermedia.
2. Mampu menyutradarai/memimpin/menyelia produksi media pembelajaran (sederhana, audio, video, multimedia, multimedia interaktif, modul, hypermedia).
3. Mampu melakukan previu, uji coba prototipa, perintisan, pembimbingan, konsultasi, fasilitasi, pemantauan, dan evaluasi pemanfaatan hypermedia serta menyusun KTI.',
      7 => 'Kemampuan verbal, numerik, kreativitas desain instruksional, dan kepemimpinan produksi media.',
      8 => '1. Memiliki integritas dan moralitas yang baik.
2. Teliti, kreatif, kolaboratif, dan adaptif.
3. Berdaya tahan dalam tekanan kerja.',
    ),
  ),
  15 => 
  array (
    'no_jab' => 15,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
    'bagian_detail' => 'BAGIAN II: JABATAN FUNGSIONAL PENGEMBANG TEKNOLOGI PEMBELAJARAN / PTP (PNS - 18 PEGAWAI | ACUAN: PERMENPANRB NO. 28/2017 JO. 1/2023 & UU NO. 20/2023)',
    'jabatan_raw' => 'PTP Ahli Pertama
(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 8)',
    'jabatan_nama' => 'PTP Ahli Pertama',
    'regulasi' => '(PermenPANRB No. 28/2017 jo. PermenPANRB No. 1/2023, PerBKN No. 3/2023 & UU No. 20/2023 | Kelas 8)',
    'kelas_jabatan' => 'Kelas 8',
    'syarat' => 
    array (
      1 => 'Minimal Sarjana (S-1)/D-IV di bidang pendidikan, teknologi informasi/komputer, komunikasi/media, dan seni atau kualifikasi pendidikan lain yang ditentukan oleh Instansi Pembina',
      2 => '1. Pendidikan dan Pelatihan Fungsional Pengembang Teknologi Pembelajaran (wajib lulus paling lama 3 tahun setelah diangkat sesuai Pasal 13 ayat (4))
2. Pelatihan Teknis Perancangan & Produksi Media Pembelajaran (Sederhana, Audio, Video, Multimedia Interaktif, Modul)
3. Pelatihan Evaluasi Pemanfaatan Media Pembelajaran & Penulisan Karya Tulis Ilmiah (KTI)',
      3 => 'Memiliki pengalaman di bidang pengembangan teknologi pembelajaran paling sedikit 2 (dua) tahun (bagi pengangkatan perpindahan)',
      4 => 'Penata Muda, III/a s.d. Penata Muda Tingkat I, III/b (Target AK minimal 12,5/tahun)',
      5 => '1. Analisis kebutuhan teknologi pembelajaran berdasarkan kurikulum untuk pengembangan media pembelajaran (sederhana, audio, video, multimedia, multimedia interaktif, modul).
2. Teknik penyusunan rancangan model, standar layanan, pedoman, juklak, GBIM, JM/flowchart/storyboard, naskah media, dan bahan penyerta.
3. Prosedur rembuk naskah, previu, uji coba prototipa, implementasi, dan evaluasi pemanfaatan media pembelajaran.',
      6 => '1. Mampu menganalisis kebutuhan dan menyusun rancangan, GBIM, JM/storyboard, serta naskah media pembelajaran (sederhana, audio, video, multimedia, multimedia interaktif, modul).
2. Mampu melaksanakan rembuk naskah, previu, dan uji coba prototipa media pembelajaran.
3. Mampu melaksanakan studi kelayakan, perintisan, orientasi, pembimbingan, konsultasi, fasilitasi, sosialisasi, pemantauan, dan evaluasi pemanfaatan media pembelajaran.',
      7 => 'Kemampuan verbal, literasi digital/multimedia, ketelitian, dan daya kreasi.',
      8 => '1. Memiliki integritas dan moralitas yang baik.
2. Teliti, inovatif, dan mampu bekerja sama.
3. Berdaya tahan dalam tekanan kerja.',
    ),
  ),
  16 => 
  array (
    'no_jab' => 16,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
    'bagian_detail' => 'BAGIAN III: JABATAN PELAKSANA PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA / PPPK (PPPK - 20 PEGAWAI | ACUAN: KEPMENDIKDASMEN NO. 1/M/2025 & UU NO. 20/2023)',
    'jabatan_raw' => 'Penata Layanan Operasional
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.17, Hal. 50–53 | Kelas 7)',
    'jabatan_nama' => 'Penata Layanan Operasional',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.17, Hal. 50–53 | Kelas 7)',
    'kelas_jabatan' => 'Kelas 7',
    'syarat' => 
    array (
      1 => 'S-1 (Strata-Satu)/D-4 (Diploma-Empat) bidang yang relevan dengan tugas jabatan',
      2 => 'Di bidang layanan operasional sesuai kebutuhan',
      3 => 'Di bidang analisis data',
      4 => 'Minimal Penata Muda, III/a atau PPPK Gol. IX (Kelas Jabatan 7)',
      5 => '1. Materi peraturan perundang-undangan
2. Prosedur Operasional Standar (POS)',
      6 => 'Mampu melakukan analisis permasalahan layanan operasional.',
      7 => '- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.
- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel.
- Intelegensia: Kemampuan belajar secara umum.',
      8 => '- Feeling-Idea-Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran perasaan, gagasan atau fakta dari sudut pandangan pribadi.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu
- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu',
    ),
  ),
  17 => 
  array (
    'no_jab' => 17,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
    'bagian_detail' => 'BAGIAN III: JABATAN PELAKSANA PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA / PPPK (PPPK - 20 PEGAWAI | ACUAN: KEPMENDIKDASMEN NO. 1/M/2025 & UU NO. 20/2023)',
    'jabatan_raw' => 'Pengelola Layanan Operasional
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.30, Hal. 121–125 | Kelas 6)',
    'jabatan_nama' => 'Pengelola Layanan Operasional',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.30, Hal. 121–125 | Kelas 6)',
    'kelas_jabatan' => 'Kelas 6',
    'syarat' => 
    array (
      1 => 'D-III bidang yang relevan dengan tugas jabatan',
      2 => 'Sesuai dengan bidang tugas:
- Pelatihan produksi
- Pelatihan grafis',
      3 => '-',
      4 => 'Minimal Pengatur, II/c atau PPPK Gol. VII (Kelas Jabatan 6)',
      5 => '1. Peraturan terkait
2. Prosedur Operasional Standar (POS)',
      6 => 'Sesuai dengan bidang tugas:
- Mampu membuat petunjuk penggunaan sarana dan prasarana
- Mampu menyiapkan aspek teknis dan kelengkapan pelaksanaan produksi
- Mampu mendokumentasikan program/master siar
- Mampu memelihara peralatan operasional',
      7 => '- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel.
- Koordinasi Motorik: Kemampuan untuk mengkoordinasikan mata dan tangan secara cepat dan cermat dalam membuat gerakan yang cepat.
- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.',
      8 => '- Repetitive and Continuous (REPCON): Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi
- Directing Control Planning (DCP): Kemampuan menyesuaikan diri dalam berhubungan dengan orang lain lebih dari hanya penerimaan dan pembuatan instruksi.
- Feeling-Idea-Fact (FIF): Kemampuan menyesuaikan diri dengan kegiatan yang mengandung penafsiran perasaan, gagasan atau fakta dari sudut pandangan pribadi.',
    ),
  ),
  18 => 
  array (
    'no_jab' => 18,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
    'bagian_detail' => 'BAGIAN III: JABATAN PELAKSANA PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA / PPPK (PPPK - 20 PEGAWAI | ACUAN: KEPMENDIKDASMEN NO. 1/M/2025 & UU NO. 20/2023)',
    'jabatan_raw' => 'Pengadministrasi Perkantoran
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.27, Hal. 108–111 | Kelas 5)',
    'jabatan_nama' => 'Pengadministrasi Perkantoran',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.27, Hal. 108–111 | Kelas 5)',
    'kelas_jabatan' => 'Kelas 5',
    'syarat' => 
    array (
      1 => 'SMA/MA, SMK/MAK bidang Akuntansi dan keuangan/Manajemen Perkantoran atau bidang lain yang relevan dengan tugas jabatan, atau sederajat',
      2 => 'Pelatihan di bidang administrasi/pengelolaan dokumen/kearsipan/administrasi keuangan',
      3 => 'Di bidang administrasi/kearsipan',
      4 => 'Minimal Pengatur Muda, II/a atau PPPK Gol. V (Kelas Jabatan 5)',
      5 => '1. Peraturan terkait kearsipan, anggaran, kepegawaian, kependidikan, pendidik dan tenaga kependidikan, dan kurikulum
2. Prosedur Operasional Standar (POS) terkait kearsipan, anggaran, keuangan, kepegawaian',
      6 => 'Mampu melakukan tugas pemrosesan, pencatatan, pengelompokkan, pendistribusian, penyimpanan, dan pemeliharaan dokumen.',
      7 => '- Bakat Verbal: Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Bakat Ketelitian: Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Intelegensia: Kemampuan belajar secara umum.',
      8 => '- Repetitive and Continuous (REPCON): Mampu menyajikan hasil kerja pengelolaan, verifikasi, dan penyusunan terhadap data dan informasi.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.
- Dealing with People (DEPL): Kemampuan menyesuaikan diri dalam berhubungan dengan orang lain lebih dari hanya penerimaan dan pembuatan instruksi.',
    ),
  ),
  19 => 
  array (
    'no_jab' => 19,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
    'bagian_detail' => 'BAGIAN III: JABATAN PELAKSANA PEGAWAI PEMERINTAH DENGAN PERJANJIAN KERJA / PPPK (PPPK - 20 PEGAWAI | ACUAN: KEPMENDIKDASMEN NO. 1/M/2025 & UU NO. 20/2023)',
    'jabatan_raw' => 'Operator Layanan Operasional
(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.10, Hal. 16–22 | Kelas 5)',
    'jabatan_nama' => 'Operator Layanan Operasional',
    'regulasi' => '(Kepmendikdasmen No. 1/M/2025 Kode Jabatan E.10, Hal. 16–22 | Kelas 5)',
    'kelas_jabatan' => 'Kelas 5',
    'syarat' => 
    array (
      1 => 'SMA/MA, SMK/MAK bidang Akuntansi dan Keuangan/Manajemen Perkantoran/Desain Komunikasi Visual/Mesin/Listrik/Teknik Kimia/Penyiaran atau bidang lain yang relevan dengan tugas jabatan, atau sederajat',
      2 => 'Sesuai dengan bidang tugas:
- Pelatihan Pengelolaan Barang Milik Negara; atau
- Pelatihan Pengelolaan Perpustakaan; atau
- Pelatihan Kehumasan; atau
- Pelatihan Pengelolaan Arsip.',
      3 => 'Di bidang administrasi',
      4 => 'Minimal Pengatur Muda, II/a atau PPPK Gol. V (Kelas Jabatan 5)',
      5 => '1. Peraturan terkait kearsipan, kehumasan, perpustakaan, pengelolaan BMN, atau pengelolaan laboratorium
2. Prosedur Operasional Standar (POS) terkait kearsipan, kehumasan, perpustakaan, pengelolaan BMN, atau pengelolaan laboratorium',
      6 => 'Sesuai dengan bidang tugas:
- Mampu melakukan tugas pencatatan, pendokumentasian, dan penataan sarana dan prasarana;
- Mampu melakukan tugas kehumasan;
- Mampu melakukan tugas pengelolaan laboratorium; atau
- Mampu melakukan tugas pengelolaan perpustakaan.',
      7 => '- Bakat Ketelitian: Kemampuan menyerap perincian yang berkaitan dalam bahan verbal atau dalam tabel;
- Kemampuan membedakan warna: Kemampuan memadukan atau membedakan berbagai warna yang asli, yang gemerlapan;
- Bakat Verbal: Kemampuan untuk memahami arti kata-kata dan penggunaannya secara tepat dan efektif.',
      8 => '- Repetitive and Continuous (REPCON): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.
- Set of Limits, Tolerance and Other Standart (STS): Kemampuan menyesuaikan diri dengan situasi yang menghendaki pencapaian dengan tepat menurut perangkat batas, toleransi atau standar-standar tertentu.
- Dealing with People (DEPL): Kemampuan menyesuaikan diri dalam kegiatan-kegiatan yang berulang, atau secara terus menerus melakukan kegiatan yang sama, sesuai dengan perangkat prosedur, urutan atau kecepatan tertentu.',
    ),
  ),
);
        }
        return $data;
    }
}

if (! function_exists('getTnaMatriksPegawaiMap')) {
    /**
     * Pemetaan 54 pegawai aktif sesuai urutan sheet SU - Matrik Kompetensi.
     *
     * @return array<string, array<string, mixed>>
     */
    function getTnaMatriksPegawaiMap(): array
    {
        static $map = null;
        if ($map === null) {
            $map = array (
  '198404092008011005' => 
  array (
    'nip' => '198404092008011005',
    'nip_excel' => '19780415 200501 1 004',
    'nama' => 'Hendra Apriawan, S.T.',
    'nama_excel' => 'Hendra Apriawan, S.T',
    'gol_excel' => 'IV/a',
    'no_jab' => 1,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '197202232005011001' => 
  array (
    'nip' => '197202232005011001',
    'nip_excel' => '19790812 200604 1 002',
    'nama' => 'Dr. Agus Supriyanto, S.T., M.T.',
    'nama_excel' => 'Agus Supriyanto, S.T., M.T.',
    'gol_excel' => 'IV/a',
    'no_jab' => 2,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '199605072025061003' => 
  array (
    'nip' => '199605072025061003',
    'nip_excel' => '19960507 202506 1 003',
    'nama' => 'Muhammad Irfan Fakhri, S.IP.',
    'nama_excel' => 'Muhammad Irfan Fakhir, S.IP.',
    'gol_excel' => 'III/a',
    'no_jab' => 3,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '199211222025062005' => 
  array (
    'nip' => '199211222025062005',
    'nip_excel' => '19921122 202506 2 005',
    'nama' => 'Yeni Marlia Kartika Sari, SE',
    'nama_excel' => 'Yeni Marlia Kartika Sari, SE',
    'gol_excel' => 'III/a',
    'no_jab' => 4,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '199609152025062008' => 
  array (
    'nip' => '199609152025062008',
    'nip_excel' => '19960915 202506 2 008',
    'nama' => 'Annisa Awid Pramitha, S.I.Pus.',
    'nama_excel' => 'Annisa Awid Pramitha, S.I.Pus.',
    'gol_excel' => 'III/a',
    'no_jab' => 5,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '198709292019022005' => 
  array (
    'nip' => '198709292019022005',
    'nip_excel' => '19870929 201902 2 005',
    'nama' => 'Putri Arum Lestari, S.Psi, M.Pd.',
    'nama_excel' => 'Putri Arum Lestari, S.Psi, M.Pd.',
    'gol_excel' => 'III/b',
    'no_jab' => 6,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '198704272011011005' => 
  array (
    'nip' => '198704272011011005',
    'nip_excel' => '19870427 201101 1 005',
    'nama' => 'Andi Priyantoko, S.Pd., M.M.',
    'nama_excel' => 'Andi Priyantoko, S.Pd., M.M.',
    'gol_excel' => 'III/d',
    'no_jab' => 6,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '197601012008011023' => 
  array (
    'nip' => '197601012008011023',
    'nip_excel' => '19760101 200801 1 023',
    'nama' => 'Ursida Rahman, S.Kom',
    'nama_excel' => 'Ursida Rahman, S.Kom',
    'gol_excel' => 'III/c',
    'no_jab' => 7,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '199512312022032018' => 
  array (
    'nip' => '199512312022032018',
    'nip_excel' => '19951231 202203 2 018',
    'nama' => 'Vidhya Deseva, S.E.',
    'nama_excel' => 'Vidhya Deseva, S.E.',
    'gol_excel' => 'III/a',
    'no_jab' => 7,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '198703062018011001' => 
  array (
    'nip' => '198703062018011001',
    'nip_excel' => '19870306 201801 1 001',
    'nama' => 'Ade Ridwan Maulana, S.T',
    'nama_excel' => 'Ade Ridwan Maulana, S.T',
    'gol_excel' => 'III/b',
    'no_jab' => 7,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '197608132002121004' => 
  array (
    'nip' => '197608132002121004',
    'nip_excel' => '19760813 200212 1 004',
    'nama' => 'Agus Sohar, S.Pd',
    'nama_excel' => 'Agus Sohar, S.Pd',
    'gol_excel' => 'III/d',
    'no_jab' => 8,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '196904232008012011' => 
  array (
    'nip' => '196904232008012011',
    'nip_excel' => '19690423 200801 2 011',
    'nama' => 'Suyatmi, S.Pd',
    'nama_excel' => 'Suyatmi, S.Pd',
    'gol_excel' => 'III/d',
    'no_jab' => 8,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '198109062010012034' => 
  array (
    'nip' => '198109062010012034',
    'nip_excel' => '19810906 201001 2 034',
    'nama' => 'Kartika Nawati, S.Pd., M.M',
    'nama_excel' => 'Kartika Nawati, S.Pd., M.M',
    'gol_excel' => 'III/b',
    'no_jab' => 9,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '199201152022032012' => 
  array (
    'nip' => '199201152022032012',
    'nip_excel' => '19920115 202203 2 012',
    'nama' => 'Anisa Nurul Fadilla, A.Md',
    'nama_excel' => 'Anisa Nurul Fadilla, A.Md',
    'gol_excel' => 'II/c',
    'no_jab' => 10,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '198609122010011003' => 
  array (
    'nip' => '198609122010011003',
    'nip_excel' => '19860912 201001 1 003',
    'nama' => 'Bambang Sujito',
    'nama_excel' => 'Bambang Sujito',
    'gol_excel' => 'II/d',
    'no_jab' => 11,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '197405232008011002' => 
  array (
    'nip' => '197405232008011002',
    'nip_excel' => '19740523 200801 1 002',
    'nama' => 'Sahri',
    'nama_excel' => 'Sahri',
    'gol_excel' => 'II/d',
    'no_jab' => 12,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian I — Struktural, JF Non-PTP & Pelaksana Subbag Umum (PNS)',
  ),
  '196807161994032002' => 
  array (
    'nip' => '196807161994032002',
    'nip_excel' => '19680716 199403 2 002',
    'nama' => 'Nuryulinda, S.E., M.Pd.',
    'nama_excel' => 'Nuryulinda, S.E., M.Pd.',
    'gol_excel' => 'IV/a',
    'no_jab' => 13,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197507062002122002' => 
  array (
    'nip' => '197507062002122002',
    'nip_excel' => '19750706 200212 2 002',
    'nama' => 'Cecilia Yuliana, S.E., M.M',
    'nama_excel' => 'Cecilia Yuliana, S.E., M.M',
    'gol_excel' => 'IV/a',
    'no_jab' => 13,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197509142005012001' => 
  array (
    'nip' => '197509142005012001',
    'nip_excel' => '19750914 200501 2 001',
    'nama' => 'Wiwi Fitriyani, S.Psi., M.Pd.',
    'nama_excel' => 'Wiwi Fitriyani, S.Psi., M.Pd.',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198107172003122002' => 
  array (
    'nip' => '198107172003122002',
    'nip_excel' => '19810717 200312 2 002',
    'nama' => 'Diana Sari Dj., S.Si., M.T',
    'nama_excel' => 'Diana Sari Dj., S.Si., M.T',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197001182003122001' => 
  array (
    'nip' => '197001182003122001',
    'nip_excel' => '19700118 200312 2 001',
    'nama' => 'Ferismayanti, M.Pd.',
    'nama_excel' => 'Fermisyamayanti, M.Pd.',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197106012001121002' => 
  array (
    'nip' => '197106012001121002',
    'nip_excel' => '19710601 200112 1 002',
    'nama' => 'Kamil, S.S., M.Pd.',
    'nama_excel' => 'Kamil, S.S., M.Pd.',
    'gol_excel' => 'III/c',
    'no_jab' => 14,
    'no_urut_jab' => 4,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197112072001122001' => 
  array (
    'nip' => '197112072001122001',
    'nip_excel' => '19711207 200112 2 001',
    'nama' => 'Tentrem Desilowati, M.Pd.',
    'nama_excel' => 'Tentrem Desilowati, M.Pd.',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 5,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197506132002121002' => 
  array (
    'nip' => '197506132002121002',
    'nip_excel' => '19750613 200212 1 002',
    'nama' => 'Yudi Setiadi, S.T., M.Pd.',
    'nama_excel' => 'Yudi Setiadi, S.T., M.Pd.',
    'gol_excel' => 'III/c',
    'no_jab' => 14,
    'no_urut_jab' => 6,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197508172005012001' => 
  array (
    'nip' => '197508172005012001',
    'nip_excel' => '19750817 200501 2 001',
    'nama' => 'Emilia Zulaiha Zahara, S.Si., M.M',
    'nama_excel' => 'Emilia Zulaiha Zahara, S.Si., M.M',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 7,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197701112003122002' => 
  array (
    'nip' => '197701112003122002',
    'nip_excel' => '19770111 200312 2 002',
    'nama' => 'Nurningsih, S.T., M.Stat.',
    'nama_excel' => 'Nurningsih, S.T., M.Stat.',
    'gol_excel' => 'III/c',
    'no_jab' => 14,
    'no_urut_jab' => 8,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '197707042003121003' => 
  array (
    'nip' => '197707042003121003',
    'nip_excel' => '19770704 200312 1 003',
    'nama' => 'Tri Wibawanto, S.Si., M.Si',
    'nama_excel' => 'Tri Wibawanto, S.Si., M.Si',
    'gol_excel' => 'III/d',
    'no_jab' => 14,
    'no_urut_jab' => 9,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198003052008011012' => 
  array (
    'nip' => '198003052008011012',
    'nip_excel' => '19800305 200801 1 012',
    'nama' => 'Tommy Marsan, S.Kom., M.I.P.',
    'nama_excel' => 'Tommy Marsan, S.Kom., M.I.P.',
    'gol_excel' => 'III/c',
    'no_jab' => 14,
    'no_urut_jab' => 10,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198101012003121003' => 
  array (
    'nip' => '198101012003121003',
    'nip_excel' => '19810101 200312 1 003',
    'nama' => 'Dr. Agung Sedayu, S.Si., M.T.',
    'nama_excel' => 'Agung Sedayu, S.Si., M.T.',
    'gol_excel' => 'III/c',
    'no_jab' => 14,
    'no_urut_jab' => 11,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198005042002122001' => 
  array (
    'nip' => '198005042002122001',
    'nip_excel' => '19800504 200212 2 001',
    'nama' => 'Erma Listiana, M.T',
    'nama_excel' => 'Erma Listiana, M.T',
    'gol_excel' => 'IV/a',
    'no_jab' => 15,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198407072019021003' => 
  array (
    'nip' => '198407072019021003',
    'nip_excel' => '19840707 201902 1 003',
    'nama' => 'Nasib Wasito, S.E., M.Pd',
    'nama_excel' => 'Nasib Wasito, S.E., M.Pd',
    'gol_excel' => 'III/b',
    'no_jab' => 15,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198412302019022005' => 
  array (
    'nip' => '198412302019022005',
    'nip_excel' => '19841230 201902 2 005',
    'nama' => 'Lilis Setya Rini, S.Kom, M.T.I.',
    'nama_excel' => 'Lilis Setya Rini, S.Kom, M.T.I.',
    'gol_excel' => 'III/b',
    'no_jab' => 15,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '198812262019022008' => 
  array (
    'nip' => '198812262019022008',
    'nip_excel' => '19881226 201902 2 008',
    'nama' => 'Destri Melyanda, M.I.Kom',
    'nama_excel' => 'Destri Melyanda, M.I.Kom',
    'gol_excel' => 'III/b',
    'no_jab' => 15,
    'no_urut_jab' => 4,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '199512312019022004' => 
  array (
    'nip' => '199512312019022004',
    'nip_excel' => '19951231 201902 2 004',
    'nama' => 'Nur Indah Sari, S.I.Kom',
    'nama_excel' => 'Nur Indah Sari, S.I.Kom',
    'gol_excel' => 'III/b',
    'no_jab' => 15,
    'no_urut_jab' => 5,
    'bagian' => 'Bagian II — Jabatan Fungsional PTP (PNS)',
  ),
  '199002042025212043' => 
  array (
    'nip' => '199002042025212043',
    'nip_excel' => '19900204 202521 2 043',
    'nama' => 'Febrina Primasari Lubis, S.Pd',
    'nama_excel' => 'Febrina Primasari Lubis, S.Pd',
    'gol_excel' => 'Gol. IX',
    'no_jab' => 16,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199712012025212030' => 
  array (
    'nip' => '199712012025212030',
    'nip_excel' => '19971201 202521 2 030',
    'nama' => 'Chesi Aulia Safitri, S.A.P.',
    'nama_excel' => 'Chesi Aulia Safitri, S.A.P.',
    'gol_excel' => 'Gol. IX',
    'no_jab' => 16,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198805232025211039' => 
  array (
    'nip' => '198805232025211039',
    'nip_excel' => '19880523 202521 1 039',
    'nama' => 'Fajar Meiwaldi, S.Kom',
    'nama_excel' => 'Fajar Meiwaldi, S.Kom',
    'gol_excel' => 'Gol. IX',
    'no_jab' => 16,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199710312025211023' => 
  array (
    'nip' => '199710312025211023',
    'nip_excel' => '19971031 202521 1 023',
    'nama' => 'Rino Kurniawan, S.Pd',
    'nama_excel' => 'Rino Kurniawan, S.Pd',
    'gol_excel' => 'Gol. IX',
    'no_jab' => 16,
    'no_urut_jab' => 4,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199102112025211046' => 
  array (
    'nip' => '199102112025211046',
    'nip_excel' => '199101211 202521 1 046',
    'nama' => 'Bursadanur Arsyad, A.Md',
    'nama_excel' => 'Bursadanur Arsyad, A.Md',
    'gol_excel' => 'Gol. VII',
    'no_jab' => 17,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199306302025211048' => 
  array (
    'nip' => '199306302025211048',
    'nip_excel' => '19930630 202521 1 048',
    'nama' => 'M. Fadhillah Irba',
    'nama_excel' => 'M. Fadhillah Irba',
    'gol_excel' => 'Gol. VII',
    'no_jab' => 17,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199403072025212039' => 
  array (
    'nip' => '199403072025212039',
    'nip_excel' => '19940307 202521 2 039',
    'nama' => 'Yuliana Dewi',
    'nama_excel' => 'Yuliana Dewi',
    'gol_excel' => 'Gol. V',
    'no_jab' => 18,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198412122025211068' => 
  array (
    'nip' => '198412122025211068',
    'nip_excel' => '19841212 202521 1 068',
    'nama' => 'Darmanto',
    'nama_excel' => 'Darmanto',
    'gol_excel' => 'Gol. V',
    'no_jab' => 18,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199312252025211050' => 
  array (
    'nip' => '199312252025211050',
    'nip_excel' => '19931225 202521 1 050',
    'nama' => 'Sukri',
    'nama_excel' => 'Sukri',
    'gol_excel' => 'Gol. V',
    'no_jab' => 18,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199901062025212027' => 
  array (
    'nip' => '199901062025212027',
    'nip_excel' => '19990106 202521 2 027',
    'nama' => 'Raisha Makhlida Ramadhanty',
    'nama_excel' => 'Raisha Makhlida Ramadhanty',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 1,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '197203192025211022' => 
  array (
    'nip' => '197203192025211022',
    'nip_excel' => '19720319 202521 1 022',
    'nama' => 'Zulkarnain',
    'nama_excel' => 'Zulkarnain',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 2,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198512022025211038' => 
  array (
    'nip' => '198512022025211038',
    'nip_excel' => '19851202 202521 1 038',
    'nama' => 'Ashar',
    'nama_excel' => 'Ashar',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 3,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198703172025211064' => 
  array (
    'nip' => '198703172025211064',
    'nip_excel' => '19870317 202521 1 064',
    'nama' => 'Alie Mardiyan Arief',
    'nama_excel' => 'Alie Mardiyan Arief',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 4,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198111292025211027' => 
  array (
    'nip' => '198111292025211027',
    'nip_excel' => '19811129 202521 1 027',
    'nama' => 'Syahrial',
    'nama_excel' => 'Syahrial',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 5,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199611172025211080' => 
  array (
    'nip' => '199611172025211080',
    'nip_excel' => '19961117 202521 1 080',
    'nama' => 'Aris Sandi',
    'nama_excel' => 'Aris Sandi',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 6,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198312092025211024' => 
  array (
    'nip' => '198312092025211024',
    'nip_excel' => '19831209 202521 1 024',
    'nama' => 'Muhammad Islah',
    'nama_excel' => 'Muhammad Islah',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 7,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '197307102025211030' => 
  array (
    'nip' => '197307102025211030',
    'nip_excel' => '19730710 202521 1 030',
    'nama' => 'Najib',
    'nama_excel' => 'Najib',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 8,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '198208062025211055' => 
  array (
    'nip' => '198208062025211055',
    'nip_excel' => '19820806 202521 1 055',
    'nama' => 'Adi Saputra',
    'nama_excel' => 'Adi Saputra',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 9,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '197802282025212025' => 
  array (
    'nip' => '197802282025212025',
    'nip_excel' => '19780228 202521 2 025',
    'nama' => 'Santi',
    'nama_excel' => 'Santi',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 10,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
  '199301032025211054' => 
  array (
    'nip' => '199301032025211054',
    'nip_excel' => '19930103 202521 1 054',
    'nama' => 'Triono, S.A.P.',
    'nama_excel' => 'Triono',
    'gol_excel' => 'Gol. V',
    'no_jab' => 19,
    'no_urut_jab' => 11,
    'bagian' => 'Bagian III — Jabatan Pelaksana (PPPK)',
  ),
);
        }
        return $map;
    }
}

if (! function_exists('resolveTnaMatriksProfile')) {
    /**
     * Ambil profil jabatan & syarat kompetensi 8 aspek untuk NIP tertentu.
     * Fallback cerdas mencocokkan nama jabatan dari DB jika ada pegawai baru di luar daftar 54 awal.
     *
     * @return array<string, mixed>
     */
    function resolveTnaMatriksProfile(string $nip, ?array $pegawaiRow = null): array
    {
        $map      = getTnaMatriksPegawaiMap();
        $jabatans = getTnaMatriksJabatanList();

        if (isset($map[$nip])) {
            $entry  = $map[$nip];
            $jabDef = $jabatans[$entry['no_jab']];
            return [
                'nip'           => $nip,
                'nama'          => $pegawaiRow['nama'] ?? $entry['nama'],
                'golongan'      => $pegawaiRow['golongan'] ?? $entry['gol_excel'],
                'gol_excel'     => $entry['gol_excel'],
                'bagian'        => $jabDef['bagian'],
                'no_jab'        => $jabDef['no_jab'],
                'jabatan_nama'  => $jabDef['jabatan_nama'],
                'regulasi'      => $jabDef['regulasi'],
                'kelas_jabatan' => $jabDef['kelas_jabatan'],
                'syarat'        => $jabDef['syarat'],
                'in_matriks'    => true,
            ];
        }

        // Fallback pencocokan berdasarkan jabatan DB jika pegawai baru ditambahkan
        $jabDb = mb_strtolower(trim((string) ($pegawaiRow['jabatan'] ?? '')));
        $statusDb = strtoupper(trim((string) ($pegawaiRow['status_pegawai'] ?? '')));
        $matchedJab = null;
        foreach ($jabatans as $jd) {
            $jName = mb_strtolower($jd['jabatan_nama']);
            if ($jabDb !== '' && strpos($jName, $jabDb) !== false) {
                // Untuk pelaksana yang punya PNS (Bagian I) dan PPPK (Bagian III)
                if ($statusDb === 'PPPK' && $jd['no_jab'] < 16) {
                    continue;
                }
                $matchedJab = $jd;
                break;
            }
        }

        if ($matchedJab !== null) {
            return [
                'nip'           => $nip,
                'nama'          => $pegawaiRow['nama'] ?? $nip,
                'golongan'      => $pegawaiRow['golongan'] ?? '-',
                'gol_excel'     => $pegawaiRow['golongan'] ?? '',
                'bagian'        => $matchedJab['bagian'],
                'no_jab'        => $matchedJab['no_jab'],
                'jabatan_nama'  => $matchedJab['jabatan_nama'],
                'regulasi'      => $matchedJab['regulasi'],
                'kelas_jabatan' => $matchedJab['kelas_jabatan'],
                'syarat'        => $matchedJab['syarat'],
                'in_matriks'    => false,
            ];
        }

        return [
            'nip'           => $nip,
            'nama'          => $pegawaiRow['nama'] ?? $nip,
            'golongan'      => $pegawaiRow['golongan'] ?? '-',
            'gol_excel'     => $pegawaiRow['golongan'] ?? '',
            'bagian'        => ($statusDb === 'PPPK') ? 'Jabatan Pelaksana (PPPK)' : 'Pegawai BGTK Provinsi Lampung',
            'no_jab'        => 0,
            'jabatan_nama'  => (string) ($pegawaiRow['jabatan'] ?? 'Pegawai'),
            'regulasi'      => '',
            'kelas_jabatan' => '-',
            'syarat'        => array_fill(1, 8, 'Sesuai standar kualifikasi & syarat jabatan yang berlaku.'),
            'in_matriks'    => false,
        ];
    }
}

if (! function_exists('hitungHasilTnaMatriks')) {
    /**
     * Hitung ulang skor tiap aspek (maks. 3), total nilai, dan status sesuai rumus sheet SU - MATRIK KOMPETENSI:
     *  - Setiap skor aspek dibatasi pada rentang 1..3 (atau null jika belum diisi).
     *  - N = IF(COUNT=0, null, SUM(aspek 1..8))
     *  - Status = IF(N=null, 'Belum Dinilai', IF(N >= 18, 'KOMPETEN', 'TIDAK KOMPETEN'))
     *
     * @param array<int|string, mixed> $rawScores
     * @return array{scores: array<int, ?int>, aspek_dinilai: int, jumlah_nilai: ?int, status: string}
     */
    function hitungHasilTnaMatriks(array $rawScores): array
    {
        $scores       = [];
        $sum          = 0;
        $aspekDinilai = 0;

        for ($i = 1; $i <= 8; $i++) {
            $val = $rawScores[$i] ?? ($rawScores['aspek_' . $i . '_nilai'] ?? null);
            if ($val === '' || $val === null) {
                $scores[$i] = null;
                continue;
            }
            $num = (int) $val;
            if ($num < 1) {
                $num = 1;
            } elseif ($num > 3) {
                $num = 3; // Maksimal 3 sesuai rumus/validasi Excel
            }
            $scores[$i] = $num;
            $sum += $num;
            $aspekDinilai++;
        }

        if ($aspekDinilai === 0) {
            return [
                'scores'        => $scores,
                'aspek_dinilai' => 0,
                'jumlah_nilai'  => null,
                'status'        => 'Belum Dinilai',
            ];
        }

        return [
            'scores'        => $scores,
            'aspek_dinilai' => $aspekDinilai,
            'jumlah_nilai'  => $sum,
            'status'        => ($sum >= 18) ? 'KOMPETEN' : 'TIDAK KOMPETEN',
        ];
    }
}