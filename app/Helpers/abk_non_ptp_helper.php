<?php

/**
 * Helper ABK Pegawai Non-PTP BGTK Provinsi Lampung.
 *
 * Menyediakan profil pemetaan Tim Kerja / Peran serta daftar seluruh uraian tugas
 * (baik yang dikerjakan maupun yang bernilai 0 / belum dikerjakan) untuk 34 pegawai
 * non-PTP berdasarkan dokumen Indikator ABK Pegawai BGTK Lampung.
 */

if (! function_exists('getAbkNonPtpPegawaiMap')) {
    /**
     * Daftar 34 pegawai non-PTP beserta profil Tim Kerja / Peran.
     *
     * @return array<string, array{
     *     nip: string,
     *     nama: string,
     *     jabatan: string,
     *     golongan: string,
     *     status_pegawai: string,
     *     tim_kerjas: list<string>
     * }>
     */
    function getAbkNonPtpPegawaiMap(): array
    {
        return array (
  '198703062018011001' => 
  array (
    'nip' => '198703062018011001',
    'nama' => 'Ade Ridwan Maulana, S.T',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Muda Tingkat I / III.b',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota (Penguatan Akuntabilitas) Tim ZI WBK',
      3 => 'Bendahara Penerimaan / Pengelola PNBP(Pengelola Keuangan)',
    ),
  ),
  '198208062025211055' => 
  array (
    'nip' => '198208062025211055',
    'nama' => 'Adi Saputra',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
    ),
  ),
  '197608132002121004' => 
  array (
    'nip' => '197608132002121004',
    'nama' => 'Agus Sohar, S.Pd',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Tingkat I / III.d',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Koordinator Tim Arsiparis',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Penataan Tata Laksana) ZI WBK',
    ),
  ),
  '198703172025211064' => 
  array (
    'nip' => '198703172025211064',
    'nama' => 'Alie Mardiyan Arief',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsiparis',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim (Manajemen Perubahan) ZI WBK',
    ),
  ),
  '198704272011011005' => 
  array (
    'nip' => '198704272011011005',
    'nama' => 'Andi Priyantoko, S.Pd., M.M.',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Tingkat I / III.d',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Ketua Tim Penilai PIPK',
      3 => 'Ketua Tim Penelaah Teknis SPI',
      4 => 'Ketua Tim Penguatan Pengawasan ZI WBK',
    ),
  ),
  '199201152022032012' => 
  array (
    'nip' => '199201152022032012',
    'nama' => 'Anisa Nurul Fadilla, A.Md',
    'jabatan' => 'Pengolah Data dan Informasi',
    'golongan' => 'Pengatur / II.c',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota PERENCANAAN, PENGADAAN, DAN KEUANGAN',
      1 => 'Bendahara Pengeluaran Pembantu (Pengelola Keuangan)',
      2 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      3 => 'Anggota Tim Administrasi PIPK',
      4 => 'Anggota Penguatan Akuntabilitas Tim ZI WBK',
    ),
  ),
  '199609152025062008' => 
  array (
    'nip' => '199609152025062008',
    'nama' => 'Annisa Awid Pramitha, S.I.Pus.',
    'jabatan' => 'Arsiparis Ahli Pertama',
    'golongan' => 'Penata Muda / III.a',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsip',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Penataan Tata Laksana) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '199611172025211080' => 
  array (
    'nip' => '199611172025211080',
    'nama' => 'Aris Sandi',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Persuratan, Kepegawaian, Organisasi dan SDM',
      1 => 'Anggota Tim Kerja Fasilitasi Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim (Penataan Tata Laksana) ZI WBK',
    ),
  ),
  '198512022025211038' => 
  array (
    'nip' => '198512022025211038',
    'nama' => 'Ashar',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsip',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim (Penataan Manajemen SDM) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '198609122010011003' => 
  array (
    'nip' => '198609122010011003',
    'nama' => 'Bambang Sujito',
    'jabatan' => 'Pengadministrasi Perkantoran',
    'golongan' => 'Pengatur Tingkat I / II.d',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota RUMAH TANGGA, PERSEDIAAN DAN BMN',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim Fasilitasi ULT',
      3 => 'Anggota Tim Manajemen Perubahan ZI WBK',
    ),
  ),
  '199102112025211046' => 
  array (
    'nip' => '199102112025211046',
    'nama' => 'Bursadanur Arsyad, A.Md',
    'jabatan' => 'Pengelola Layanan Operasional',
    'golongan' => 'Gol. VII',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim Penataan Tata Laksana ZI WBK',
    ),
  ),
  '199712012025212030' => 
  array (
    'nip' => '199712012025212030',
    'nama' => 'Chesi Aulia Safitri, S.A.P.',
    'jabatan' => 'Penata Layanan Operasional',
    'golongan' => 'Gol. IX',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim Administrasi PIPK',
      3 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      4 => 'Bendahara Dharma Wanita',
      5 => 'Ketua Tim ULT',
    ),
  ),
  '198412122025211068' => 
  array (
    'nip' => '198412122025211068',
    'nama' => 'Darmanto',
    'jabatan' => 'Pengadministrasi Perkantoran',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim Front Office ULT',
      3 => 'Anggota Tim Sekretariat Utama ZI WBK',
    ),
  ),
  '198805232025211039' => 
  array (
    'nip' => '198805232025211039',
    'nama' => 'Fajar Meiwaldi, S.Kom',
    'jabatan' => 'Penata Layanan Operasional',
    'golongan' => 'Gol. IX',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim Administrasi PIPK',
      3 => 'Anggota (Penguatan Akuntabilitas) Tim ZI WBK',
      4 => 'Anggota Tim SAKIP',
    ),
  ),
  '199002042025212043' => 
  array (
    'nip' => '199002042025212043',
    'nama' => 'Febrina Primasari Lubis, S.Pd',
    'jabatan' => 'Penata Layanan Operasional',
    'golongan' => 'Gol. IX',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Bendahara KorPri',
      3 => 'Anggota Tim (Penguatan Pengawasan) ZI WBK',
    ),
  ),
  '198109062010012034' => 
  array (
    'nip' => '198109062010012034',
    'nama' => 'Kartika Nawati, S.Pd., M.M',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Muda Tingkat I / III.b',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim Penataan Manajemen SDM ZI WBK',
    ),
  ),
  '199306302025211048' => 
  array (
    'nip' => '199306302025211048',
    'nama' => 'M. Fadhillah Irba',
    'jabatan' => 'Pengelola Layanan Operasional',
    'golongan' => 'Gol. VII',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Fasilitasi Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim Penataan Manajemen SDM ZI WBK',
    ),
  ),
  '199605072025061003' => 
  array (
    'nip' => '199605072025061003',
    'nama' => 'Muhammad Irfan Fakhri, S.IP.',
    'jabatan' => 'Analis Sumber Daya Manusia Aparatur Ahli Pertama',
    'golongan' => 'Penata Muda / III.a',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim Penilai PIPK',
      3 => 'Anggota Tim ZI (Penataan Manajemen SDM)',
      4 => 'Ketua Korpri',
      5 => 'Anggota tim Perencanan',
      6 => 'Anggota tim teknis pengadaan',
      7 => 'Anggota tim spi',
      8 => 'Mentor Magang Kemnaker',
      9 => 'Anggota Tim Anti gratifikasi',
    ),
  ),
  '198312092025211024' => 
  array (
    'nip' => '198312092025211024',
    'nama' => 'Muhammad Islah',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '197307102025211030' => 
  array (
    'nip' => '197307102025211030',
    'nama' => 'Najib',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '198709292019022005' => 
  array (
    'nip' => '198709292019022005',
    'nama' => 'Putri Arum Lestari, S.Psi, M.Pd.',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Muda Tingkat I / III.b',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Koordinator PERSURATAN, KEPEGAWAIAN, ORGANISASI DAN SDM',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim Penilai PIPK',
      3 => 'Mentor Magang Kemnaker',
      4 => 'Ketua Tim Penataan Tata Laksana ZI WBK',
    ),
  ),
  '199901062025212027' => 
  array (
    'nip' => '199901062025212027',
    'nama' => 'Raisha Makhlida Ramadhanty',
    'jabatan' => 'Pengadministrasi Perkantoran',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsip',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Tim Sekretariat Utama) ZI WBK',
    ),
  ),
  '199710312025211023' => 
  array (
    'nip' => '199710312025211023',
    'nama' => 'Rino Kurniawan, S.Pd',
    'jabatan' => 'Penata Layanan Operasional',
    'golongan' => 'Gol. IX',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      3 => 'Anggota TIM ULT',
    ),
  ),
  '197405232008011002' => 
  array (
    'nip' => '197405232008011002',
    'nama' => 'Sahri',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Pengatur Tingkat I / II.d',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Koordinator Tim Rumah tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '197802282025212025' => 
  array (
    'nip' => '197802282025212025',
    'nama' => 'Santi',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
      3 => 'Anggota Tim ULT',
    ),
  ),
  '199312252025211050' => 
  array (
    'nip' => '199312252025211050',
    'nama' => 'Sukri',
    'jabatan' => 'Pengadministrasi Perkantoran',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim RUMAH TANGGA, PERSEDIAAN DAN BMN',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim Front Office ULT',
      3 => 'Anggota Tim Penataan Manajemen SDM ZI WBK , anggota perpustakaan',
    ),
  ),
  '196904232008012011' => 
  array (
    'nip' => '196904232008012011',
    'nama' => 'Suyatmi, S.Pd',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Tingkat I / III.d',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsiparis',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Ketua Tim (Peningkatan Kualitas Layanan Publik) ZI WBK',
    ),
  ),
  '198111292025211027' => 
  array (
    'nip' => '198111292025211027',
    'nama' => 'Syahrial',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, Keuangan Staf Pengelolaan Keuangan/',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim Administrasi PIPK',
      3 => 'Anggota Tim (Penguatan Pengawasan) ZI WBK',
      4 => 'Tim Teknis Pengadaan',
    ),
  ),
  '199301032025211054' => 
  array (
    'nip' => '199301032025211054',
    'nama' => 'Triono, S.A.P.',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Rumah Tangga, Persediaan, dan BMN',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Anggota Tim (Penguatan Pengawasan) ZI WBK',
    ),
  ),
  '197601012008011023' => 
  array (
    'nip' => '197601012008011023',
    'nama' => 'Ursida Rahman, S.Kom',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Muda Tingkat I / III.b',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Koordinator Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Anggota Tim Kerja Fasilitasi Kemitraan dan Publikasi',
      2 => 'Pejabat Penandatanganan Surat Perintah Membayar (PPSPM)',
      3 => 'Ketua Tim Administrasi PIPK',
      4 => 'Anggota (Penguatan Akuntabilitas) Tim ZI WBK',
    ),
  ),
  '199512312022032018' => 
  array (
    'nip' => '199512312022032018',
    'nama' => 'Vidhya Deseva, S.E.',
    'jabatan' => 'Penelaah Teknis Kebijakan',
    'golongan' => 'Penata Muda / III.a',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, dan Keuangan',
      1 => 'Bendahara Pengeluaran(Pengelola Keuangan)',
      2 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      3 => 'Anggota Tim Administrasi PIPK',
      4 => 'Anggota (Penguatan Akuntabilitas) Tim ZI WBK',
    ),
  ),
  '199211222025062005' => 
  array (
    'nip' => '199211222025062005',
    'nama' => 'Yeni Marlia Kartika Sari, SE',
    'jabatan' => 'Analis Anggaran Ahli Pertama',
    'golongan' => 'Penata Muda / III.a',
    'status_pegawai' => 'PNS',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Perencanaan, Pengadaan, Dan Keuangan',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Petugas pengelola administrasi Pegawai PIPK',
      3 => 'Wakil Bendahara DWP',
      4 => 'Anggota (Penguatan Akuntabilitas) Tim ZI WBK',
      5 => 'Petugas Pengelola Administrasi Belanja Pegawai (PPABP)',
      6 => 'Anggota Tim SAKIP',
    ),
  ),
  '199403072025212039' => 
  array (
    'nip' => '199403072025212039',
    'nama' => 'Yuliana Dewi',
    'jabatan' => 'Pengadministrasi Perkantoran',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim PERENCANAAN, PENGADAAN, DAN KEUANGAN',
      1 => 'Anggota Tim Kerja Peningkatan Kompetensi',
      2 => 'Anggota Tim Administrasi PIPK',
      3 => 'Anggota Tim Front Office ULT',
      4 => 'Sekretaris KorPri',
      5 => 'Wakil Sekretaris DWP',
      6 => 'Anggota Tim Penataan Tata Laksana ZI WBK',
    ),
  ),
  '197203192025211022' => 
  array (
    'nip' => '197203192025211022',
    'nama' => 'Zulkarnain',
    'jabatan' => 'Operator Layanan Operasional',
    'golongan' => 'Gol. V',
    'status_pegawai' => 'PPPK',
    'tim_kerjas' => 
    array (
      0 => 'Anggota Tim Arsip',
      1 => 'Anggota Tim Kerja Data dan Evaluasi',
      2 => 'Anggota Tim ZI (Peningkatan Kualitas Layanan Publik)',
    ),
  ),
);
    }
}

if (! function_exists('resolveAbkNonPtpProfile')) {
    /**
     * Ambil profil ABK Non-PTP untuk NIP tertentu.
     * Pegawai non-PTP di luar 34 sheet (mis. Kepala / Kasubbag Umum) tetap mendapat
     * profil dasar agar halaman ABK terpadu dapat digunakan.
     */
    function resolveAbkNonPtpProfile(string $nip, ?array $pegawaiRow = null): array
    {
        $map = getAbkNonPtpPegawaiMap();
        if (isset($map[$nip])) {
            $prof = $map[$nip];
            if ($pegawaiRow) {
                $prof['nama']           = $pegawaiRow['nama'] ?: $prof['nama'];
                $prof['jabatan']        = $pegawaiRow['jabatan'] ?: $prof['jabatan'];
                $prof['golongan']       = $pegawaiRow['golongan'] ?: $prof['golongan'];
                $prof['status_pegawai'] = $pegawaiRow['status_pegawai'] ?: $prof['status_pegawai'];
            }
            $prof['has_preset_template'] = true;
            return $prof;
        }

        return [
            'nip'                 => $nip,
            'nama'                => (string) ($pegawaiRow['nama'] ?? $nip),
            'jabatan'             => (string) ($pegawaiRow['jabatan'] ?? 'Pegawai'),
            'golongan'            => (string) ($pegawaiRow['golongan'] ?? '-'),
            'status_pegawai'      => (string) ($pegawaiRow['status_pegawai'] ?? ''),
            'tim_kerjas'          => [],
            'has_preset_template' => false,
        ];
    }
}

if (! function_exists('getAbkNonPtpTemplateItems')) {
    /**
     * Kembalikan seluruh daftar template uraian tugas (aktif maupun bernilai 0)
     * milik pegawai non-PTP tertentu.
     *
     * @return list<array{
     *     kode_butir: string,
     *     kategori: string,
     *     uraian_tugas: string,
     *     satuan_hasil: string,
     *     hint: string,
     *     is_berkas: bool,
     *     default_norma_menit: float
     * }>
     */
    function getAbkNonPtpTemplateItems(string $nip): array
    {
        static $templates = null;
        if ($templates === null) {
            $templates = array (
  '199211222025062005' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi, menyiapkan bahan, dan menyusun dokumen perencanaan anggaran (RKA-K/L) serta dokumen usulan revisi anggaran (DIPA/POK) operasional kegiatan satuan kerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi parameter standar biaya dan menyusun Rencana Anggaran Biaya (RAB) serta Kerangka Acuan Kerja (KAK/TOR) sebagai data dukung pelaksanaan kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan penelaahan ulang dan menyusun dokumen revisi Rencana Anggaran Biaya (RAB) sesuai perubahan rincian kebutuhan dan pagu kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis ketersediaan alokasi anggaran, menguji kesesuaian pembebanan mata anggaran (MAK), serta mengendalikan kecukupan dan efektivitas penggunaan pagu anggaran kegiatan.',
      'satuan_hasil' => 'Dokumen / Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan, mengumpulkan, dan menginput data realisasi fisik serta keuangan dalam rangka pelaporan Monitoring dan Evaluasi (e-Monev Bappenas) secara berkala.',
      'satuan_hasil' => 'Laporan / Data',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi, memverifikasi, dan melaporkan data realisasi Capaian Output (Rincian Output/KRO) terhadap target anggaran dan target volume bulanan kepada KPPN melalui aplikasi SAKTI/OM-SPAN.',
      'satuan_hasil' => 'Laporan / Data',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis, memantau, dan menyusun laporan Evaluasi Kinerja Anggaran (EKA), Nilai Kinerja Anggaran (NKA), serta Indikator Kinerja Pelaksanaan Anggaran (IKPA) untuk pemeringkatan satuan kerja yang meliputi aspek penyerapan anggaran (daya serap), konsistensi RPD (deviasi Halaman III DIPA), capaian output, pengelolaan data kontraktual, dan pemenuhan Standar Biaya Keluaran (SBK).',
      'satuan_hasil' => 'Laporan / Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi angka dasar (baseline), menghitung perkiraan maju, dan menyusun usulan Pagu Indikatif, Pagu Anggaran, serta Alokasi Anggaran untuk tahun anggaran berikutnya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengumpulkan, mengolah, dan menyusun laporan capaian kinerja dan realisasi anggaran triwulanan dalam rangka penyelenggaraan Sistem Akuntabilitas Kinerja Instansi Pemerintah (SAKIP).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan reviu dokumen Rencana Strategis (Renstra), menindaklanjuti Laporan Hasil Evaluasi (LHE) akuntabilitas kinerja, serta menyusun Laporan Akuntabilitas Kinerja Instansi Pemerintah (LAKIN/LKjIP).',
      'satuan_hasil' => 'Dokumen / Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan penilaian dan evaluasi mandiri (self-assessment) atas akuntabilitas kinerja serta kualitas pelaksanaan anggaran satuan kerja secara berkala.',
      'satuan_hasil' => 'Laporan / Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengelola, memutakhirkan, dan menginput data administrasi belanja pegawai yang meliputi Gaji PNS, Gaji PPPK/Pegawai Paruh Waktu, Uang Makan, Tunjangan Kinerja (Tukin), serta mutasi kepegawaian pada aplikasi penggajian (GPP/SAKTI).',
      'satuan_hasil' => 'Data / Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu penyelarasan capaian data fisik kegiatan dengan penyerapan anggaran program (khusus peran Analis Anggaran/Penelaah Keuangan).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik, termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => 'Satuan hasil belum terisi di Excel. Dapat dilengkapi melalui tombol Edit Uraian & Satuan.',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggar',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => 'Berkas / Data',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Wakil Bendahara DWP',
      'uraian_tugas' => 'Mewakili dan menjalankan fungsi Bendahara dalam transaksi keuangan jika Bendahara berhalangan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Wakil Bendahara DWP',
      'uraian_tugas' => 'Bertanggung jawab penuh atas penagihan, pencatatan, dan rekapitulasi iuran wajib/rutin dari para anggota DWP.',
      'satuan_hasil' => 'Dokumen / Data',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    33 => 
    array (
      'kode_butir' => 'NP34',
      'kategori' => 'Wakil Bendahara DWP',
      'uraian_tugas' => 'Membantu Bendahara menyiapkan kuitansi, menyortir bon pembelian, dan menempelkan bukti transaksi pengeluaran acara per bidang (Pendidikan, Ekonomi, Sosial Budaya).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    34 => 
    array (
      'kode_butir' => 'NP35',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    35 => 
    array (
      'kode_butir' => 'NP36',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => 'Dokumen / Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    36 => 
    array (
      'kode_butir' => 'NP37',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    37 => 
    array (
      'kode_butir' => 'NP38',
      'kategori' => 'PPABP (Keuangan)',
      'uraian_tugas' => 'Mengelola dan memutakhirkan data kepegawaian belanja pegawai dalam aplikasi penggajian (GPP/Sakti).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    38 => 
    array (
      'kode_butir' => 'NP39',
      'kategori' => 'PPABP (Keuangan)',
      'uraian_tugas' => 'Menyusun draf perhitungan dan pengajuan Daftar Gaji Induk, Gaji Susulan, Kekurangan Gaji, Uang Makan, serta Kinerja/Tunjangan Pegawai.',
      'satuan_hasil' => 'Dokumen / Daftar',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    39 => 
    array (
      'kode_butir' => 'NP40',
      'kategori' => 'PPABP (Keuangan)',
      'uraian_tugas' => 'Menerbitkan dokumen SPP Belanja Pegawai dan merekapitulasi potongan SPM (Iuran Wajib Pegawai/Pajak PPh 21).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    40 => 
    array (
      'kode_butir' => 'NP41',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    41 => 
    array (
      'kode_butir' => 'NP42',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    42 => 
    array (
      'kode_butir' => 'NP43',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    43 => 
    array (
      'kode_butir' => 'NP44',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199605072025061003' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan identifikasi, mengumpulkan data, dan menyusun analisis kebutuhan pelatihan (Training Need Analysis / TNA) pegawai berbasis kompetensi dan peta jabatan.',
      'satuan_hasil' => 'Dokumen Analisis / Matriks',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Merancang kebutuhan, kerangka kerja, serta rencana program pengembangan kompetensi pegawai, termasuk menyusun instrumen seleksi dan mengusulkan keikutsertaan pegawai dalam diklat, bimtek, atau workshop.',
      'satuan_hasil' => 'Dokumen Rencana / Usulan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan pemantauan, evaluasi pelaksanaan pelatihan, serta analisis tindak lanjut pasca-pelatihan untuk mengukur dampak pengembangan kompetensi terhadap kinerja organisasi.',
      'satuan_hasil' => 'Laporan Evaluasi Pelatihan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Merancang, mengordinasikan, dan mengelola proses perencanaan, pemantauan, konsultasi, serta evaluasi pencapaian Sasaran Kinerja Pegawai (SKP) secara periodik.',
      'satuan_hasil' => 'Dokumen Evaluasi SKP',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun instrumen peningkatan kinerja, analisis dokumen tindak lanjut penilaian kinerja, serta pemberian rekomendasi perbaikan kinerja pegawai.',
      'satuan_hasil' => 'Instrumen & Rekomendasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengembangkan kerangka kerja dan mengelola pemutakhiran data kepegawaian secara berkala pada aplikasi sistem informasi SDM (SIMPEG, SIASN, dan aplikasi pendukung lainnya).',
      'satuan_hasil' => 'Data Kepegawaian',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis dan memvalidasi kelengkapan data kepegawaian digital untuk mendukung manajemen SDM strategis berbasis sistem merit dan manajemen talenta.',
      'satuan_hasil' => 'Data Tervalidasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun kerangka kerja dan mengelola pelaksanaan penegakan disiplin, pemrosesan izin/cuti, serta penanganan tindak lanjut pelanggaran kode etik/perilaku pegawai.',
      'satuan_hasil' => 'Berkas Cuti & Disiplin',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis dan menyusun instrumen pengusulan penganugerahan penghargaan, tunjangan kinerja, jaminan kesejahteraan, serta perlindungan pegawai sesuai ketentuan perundang-undangan.',
      'satuan_hasil' => 'Berkas Usulan Kesejahteraan',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan kegiatan asistensi dan konsultasi teknis kepegawaian terkait pengembangan karier, penilaian kinerja, serta pemenuhan angka kredit/jabatan fungsional.',
      'satuan_hasil' => 'Layanan Konsultasi SDM',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas analisis SDM aparatur kepada atasan sebagai bentuk pertanggungjawaban dan akuntabilitas kinerja.',
      'satuan_hasil' => 'Laporan Pelaksanaan Tugas',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan, baik secara lisan maupun tertulis. (pemetaan penugasan )',
      'satuan_hasil' => 'Dokumen Pemetaan Penugasan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerjasama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Draf Naskah Kerjasama',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'hari guru nasional , mulai dari seleksi administrasi , Pengiriman kepusaat dll',
      'satuan_hasil' => 'Kegiatan / Berkas Seleksi',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Layanan Informasi & Tamu',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan penyampaian data kontrak dan tata kelola uang persediaan.',
      'satuan_hasil' => 'Data Pelaksanaan Anggaran',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas laporan akuntansi serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan kualitas implementasi dan kualitas hasil pelaksanaan anggaran.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Membantu penyusunan draf kertas kerja pemeriksaan menyajikan data perkembangan penyerapan anggaran dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.',
      'satuan_hasil' => 'Dokumen Rekapitulasi SDM',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.',
      'satuan_hasil' => 'Draf Peta Jabatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Membantu menyusun Program Kerja SPI dan mengumpulkan bahan kebijakan serta program yang akan diawasi',
      'satuan_hasil' => 'Program Kerja Pengawasan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Melaksanakan pengawasan teknis dan audit dokumen terhadap pengelolaan kepegawaian keuangan dan BMN di lingkungan BGTK',
      'satuan_hasil' => 'Kertas Kerja Audit',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Melaksanakan pendampingan dan reviu terhadap penyusunan Rencana Kerja dan Anggaran (RKA-K/L) serta kelengkapan Laporan Keuangan',
      'satuan_hasil' => 'Catatan Hasil Reviu',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Menyusun draf laporan hasil pengawasan mengisi instrumen pengawasan dan merumuskan catatan temuan pengawasan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Membantu mengumpulkan dan memverifikasi data populasi responden pegawai maupun pengguna layanan untuk evaluasi pencegahan korupsi e-SPI KPK',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tim SPI',
      'uraian_tugas' => 'Menghadiri rapat internal SPI dan membuat notulensi pada setiap pelaksanaan rapat pengawasan internal',
      'satuan_hasil' => 'Notula Rapat',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.',
      'satuan_hasil' => 'Kegiatan Pembimbingan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.',
      'satuan_hasil' => 'Dokumen Evaluasi Bulanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    33 => 
    array (
      'kode_butir' => 'NP34',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengkoordinasikan proses penerbitan sertifikat pemagangan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    34 => 
    array (
      'kode_butir' => 'NP35',
      'kategori' => 'Ketua KorPri',
      'uraian_tugas' => 'Menyusun rencana dan program kerja KORPRI di lingkungan Balai GTK Provinsi Lampung dalam rangka peningkatan kesejahteraan dan profesionalisme pegawai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    35 => 
    array (
      'kode_butir' => 'NP36',
      'kategori' => 'Ketua KorPri',
      'uraian_tugas' => 'Mengoordinasikan pelaksanaan kegiatan pembinaan jiwa korps, solidaritas, dan disiplin aparatur sipil negara di lingkungan instansi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    36 => 
    array (
      'kode_butir' => 'NP37',
      'kategori' => 'Ketua KorPri',
      'uraian_tugas' => 'Menyelenggarakan kegiatan peringatan hari-hari besar nasional, keagamaan, serta peringatan Hari Ulang Tahun (HUT) KORPRI tingkat instansi. (17 an',
      'satuan_hasil' => 'Kegiatan Peringatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    37 => 
    array (
      'kode_butir' => 'NP38',
      'kategori' => 'Ketua KorPri',
      'uraian_tugas' => 'Memfasilitasi penerimaan aspirasi, penyelesaian masalah, serta pendampingan perlindungan atau bantuan hukum bagi anggota KORPRI yang membutuhkan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    38 => 
    array (
      'kode_butir' => 'NP39',
      'kategori' => 'Tim Perencanaan',
      'uraian_tugas' => 'Mengumpulkan, memverifikasi, dan mengolah data dukung dari setiap pokja/tim kerja sebagai bahan penyusunan Rencana Kerja dan Anggaran (RKA-K/L) dan DIPA Balai GTK.',
      'satuan_hasil' => 'Data Dukung Anggaran',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    39 => 
    array (
      'kode_butir' => 'NP40',
      'kategori' => 'Tim Perencanaan',
      'uraian_tugas' => 'Membantu penyusunan dokumen perencanaan strategis instansi, seperti Rencana Strategis (Renstra), Rencana Kerja Tahunan (RKT), dan Perjanjian Kinerja (PK).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    40 => 
    array (
      'kode_butir' => 'NP41',
      'kategori' => 'Tim Perencanaan',
      'uraian_tugas' => 'Melakukan fasilitasi dan pendampingan revisi anggaran atau pergeseran dana antar-kegiatan (jika diperlukan) sesuai dengan regulasi yang berlaku.',
      'satuan_hasil' => 'Dokumen Revisi Anggaran',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    41 => 
    array (
      'kode_butir' => 'NP42',
      'kategori' => 'Tim Perencanaan',
      'uraian_tugas' => 'Mengumpulkan data capaian kinerja dan membantu penyusunan Laporan Kinerja Instansi Pemerintah (LKjIP) secara berkala (triwulanan, semesteran, dan tahunan).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    42 => 
    array (
      'kode_butir' => 'NP43',
      'kategori' => 'Tim Perencanaan',
      'uraian_tugas' => 'Melakukan pemantauan (monitoring) dan evaluasi secara berkala terhadap realisasi anggaran dan capaian target kegiatan dari masing-masing tim kerja di instansi.',
      'satuan_hasil' => 'Laporan Monev Anggaran',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    43 => 
    array (
      'kode_butir' => 'NP44',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Membantu Pejabat Pembuat Komitmen (PPK) dalam menyusun dan mereviu Spesifikasi Teknis barang/jasa atau Kerangka Acuan Kerja (KAK) agar sesuai dengan kebutuhan instansi dan ketersediaan di pasar.',
      'satuan_hasil' => 'Dokumen KAK / Spektek',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    44 => 
    array (
      'kode_butir' => 'NP45',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Mengumpulkan data riwayat harga, melakukan survei pasar, dan membantu PPK dalam menyusun perhitungan Harga Perkiraan Sendiri (HPS).',
      'satuan_hasil' => 'Dokumen Perhitungan HPS',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    45 => 
    array (
      'kode_butir' => 'NP46',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Menyiapkan dan mereviu rancangan dokumen kontrak pengadaan beserta kelengkapannya sebelum proses penandatanganan kontrak dilakukan.',
      'satuan_hasil' => 'Rancangan Dokumen Kontrak',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    46 => 
    array (
      'kode_butir' => 'NP47',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Memberikan masukan, klarifikasi, atau pertimbangan teknis kepada Kelompok Kerja (Pokja) Pemilihan/Pejabat Pengadaan saat tahapan evaluasi penawaran teknis dari penyedia.',
      'satuan_hasil' => 'Dokumen Pertimbangan Teknis',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 120.0,
    ),
    47 => 
    array (
      'kode_butir' => 'NP48',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Membantu PPK dalam mengawasi proses pelaksanaan pekerjaan teknis di lapangan, serta memeriksa kesesuaian progres fisik dan spesifikasi barang/jasa yang diserahkan oleh pihak penyedia sebelum serah terima.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    48 => 
    array (
      'kode_butir' => 'NP49',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Melaksanakan fungsi layanan informasi dan konsultasi (helpdesk) untuk memberikan penjelasan terkait hak dan kewajiban Pelapor serta perkembangan penanganan laporan Gratifikasi',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    49 => 
    array (
      'kode_butir' => 'NP50',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Menerima mengadministrasikan dan memverifikasi kelengkapan laporan penolakan atau penerimaan Gratifikasi serta menyerahkan tanda terima laporan kepada Pelapor',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    50 => 
    array (
      'kode_butir' => 'NP51',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Melaksanakan pendampingan pimpinan dalam pengendalian gratifikasi',
      'satuan_hasil' => 'Kegiatan Pendampingan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    51 => 
    array (
      'kode_butir' => 'NP52',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Anggota Tim Anti Gratifikasi (Uraian tugas belum diisi di file Excel baris 61)',
      'satuan_hasil' => '',
      'hint' => 'Baris ini di Excel belum memiliki teks uraian tugas. Silakan lengkapi melalui tombol Edit Uraian & Satuan.',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    52 => 
    array (
      'kode_butir' => 'NP53',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan dan sosialisasi pengendalian gratifikasi',
      'satuan_hasil' => 'Laporan Tugas Kedinasan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    53 => 
    array (
      'kode_butir' => 'NP54',
      'kategori' => 'Anggota Tim Anti Gratifikasi',
      'uraian_tugas' => 'Memantau tindak lanjut rekomendasi BTK menyajikan data perkembangan sistem pengendalian Gratifikasi serta menyusun draf laporan triwulanan tengah tahunan dan tahunan',
      'satuan_hasil' => 'Draf Laporan Berkala',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199609152025062008' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan verifikasi, seleksi, dan penataan berkas arsip inaktif serta menyusun Daftar Arsip Inaktif (DAI).',
      'satuan_hasil' => 'Berkas Arsip Inaktif (atau Daftar Arsip Inaktif)',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan identifikasi, verifikasi, dan pengolahan data arsip inaktif, arsip vital, serta penelusuran sumber arsip statis untuk disajikan menjadi informasi kearsipan yang berguna.',
      'satuan_hasil' => 'Laporan Identifikasi Arsip',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan administrasi, seleksi, dan daftar arsip dalam rangka proses pemusnahan arsip yang habis JRA (Jadwal Retensi Arsip) maupun penyerahan arsip statis, serta penataan berkas arsip.',
      'satuan_hasil' => 'Daftar/ Berkas Arsip',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memindai (scan), mengodekan, dan mengolah hasil pindaian dokumen fisik untuk diunggah/diinput ke dalam aplikasi kearsipan digital (SRIKANDI/e-archive).',
      'satuan_hasil' => 'Dokumen Hasil Pindaian (atau Berkas Scan Digital)',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun katalog, pencarian data, serta penyajian informasi kearsipan berbasis digital untuk mempermudah penelusuran dokumen secara cepat dan akurat.',
      'satuan_hasil' => 'Indeks Digital',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melayani permintaan, peminjaman, serta penyediaan jasa penelusuran dokumen/arsip bagi unit kerja internal maupun pihak eksternal.',
      'satuan_hasil' => 'Layanan Peminjaman Arsip',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan perawatan fisik arsip dari kerusakan, tindakan preservasi/perawatan teknis, serta memastikan keamanan fisik dokumen vital dan inaktif.',
      'satuan_hasil' => 'Laporan perawatan arsip',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan penelusuran referensi dan pengumpulan data kearsipan dalam rangka penyusunan Standar Operasional Prosedur (SOP) tata kelola kearsipan instansi.',
      'satuan_hasil' => 'Dokumen SOP Kearsipan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pembinaan teknis kearsipan serta penilaian/pemeriksaan kinerja terhadap pengelola/operator kearsipan jenjang di bawahnya',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan materi penyuluhan, bimbingan teknis (Bintek), sosialisasi kearsipan, serta melaksanakan tugas kedinasan lain yang diberikan pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => 'Data/ Laporan Capaian',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan. (PPG)',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara. (LMS)',
      'satuan_hasil' => 'Laporan Pemantauan LMS',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => 'Daftar Plotting Kelas',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => 'Tautan Sinkronus LMS',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Layanan Bantuan LMS',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.',
      'satuan_hasil' => 'Dokumen SOP Tim/Unit',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Berkas Permohonan Layanan',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => 'Layanan Informasi Umum',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => 'Data Responden SKM',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199901062025212027' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menerima, memeriksa kelengkapan, dan memverifikasi dokumen/surat masuk dan keluar beserta lampirannya sesuai prosedur tata kearsipan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat dan mendokumentasikan dokumen arsip pada lembar/buku kendali kearsipan untuk ketertiban administrasi dan memudahkan pencarian kembali.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemberkasan, penataan, dan penyusunan folder/berkas arsip inaktif serta koleksi dokumen sesuai dengan sistem kodifikasi/klasifikasi arsip yang berlaku.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memindai (scan), mengodekan, dan mengunggah (upload) dokumen fisik ke dalam sistem/aplikasi kearsipan digital (seperti SRIKANDI atau e-archive).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoperasikan sarana dan prasarana pendukung kearsipan (komputer, scanner, pemotong kertas, lemari arsip/roll o\'pack) sesuai standar operasional.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan pencarian, penyerahan, dan pengembalian dokumen arsip yang dipinjam oleh unit kerja internal maupun tamu/pihak luar sesuai prosedur.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengecekan kondisi fisik arsip, pembersihan ruang simpan, serta merawat dan melakukan perbaikan kecil pada dokumen/sarana arsip yang rusak.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pengembangan diri(Pelatihan Perpustakaan dan Bahasa Indonesia)',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan, sarana, dan alat kearsipan untuk mendukung kegiatan audit kearsipan, pengawasan, atau verifikasi dokumen kantor.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaporkan hasil pelaksanaan pengolahan arsip kepada atasan/Koordinator Arsiparis serta melaksanakan tugas kedinasan lain yang diberikan pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Verifikasi Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => 'Berkas Perbaikan',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Perpustakaan',
      'uraian_tugas' => 'Inventaris klasifikasi penyusunan buku ke rak dan perawatan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Melaksanakan tata kelola administrasi harian, pembuatan surat undangan, persuratan internal, dan fasilitasi komunikasi operasional kegiatan Pembangunan Zona Integritas.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Mempersiapkan kebutuhan logistik, daftar hadir (presensi), serta menyusun notulensi pada setiap rapat koordinasi atau evaluasi Tim ZI WBK.',
      'satuan_hasil' => 'Rapat',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Mengumpulkan, menata, melabeli, dan mengarsipkan dokumen bukti dukung (evidence) fisik maupun digital dari masing-masing area perubahan secara terpusat dan sistematis.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tugas Tambahan (Perpustakaan)',
      'uraian_tugas' => 'Menata koleksi buku di Ruang Perpustakaan BGTK Lampung dan menyiapkan pendataan katalog buku untuk diunggah ke aplikasi SLiMS Kemendikdasmen.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197203192025211022' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengambil berkas fisik laporan kegiatan yang telah selesai dari Keuangan ke Ruang Arsip',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat dan mendokumentasikan dokumen arsip pada lembar/buku kendali kearsipan untuk ketertiban administrasi dan memudahkan pencarian kembali.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemberkasan, penataan, dan penyusunan folder/berkas arsip inaktif serta koleksi dokumen sesuai dengan sistem kodifikasi/klasifikasi arsip yang berlaku.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memindai (scan), mengodekan, dan mengunggah (upload) dokumen fisik ke dalam sistem/aplikasi kearsipan digital (seperti SRIKANDI atau e-archive).',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoperasikan sarana dan prasarana pendukung kearsipan (komputer, scanner, pemotong kertas, lemari arsip/roll o\'pack) sesuai standar operasional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan pencarian, penyerahan, dan pengembalian dokumen arsip yang dipinjam oleh unit kerja internal maupun tamu/pihak luar sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengecekan kondisi fisik arsip, pembersihan ruang simpan, serta merawat dan melakukan perbaikan kecil pada dokumen/sarana arsip yang rusak.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mencatat daftar arsip aktif/inaktif yang tersimpan di ruang arsip/depo secara berkala.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan, sarana, dan alat kearsipan untuk mendukung kegiatan audit kearsipan, pengawasan, atau verifikasi dokumen kantor.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaporkan hasil pelaksanaan pengolahan arsip kepada atasan/Koordinator Arsiparis serta melaksanakan tugas kedinasan lain yang diberikan pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198512022025211038' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menerima, memeriksa kelengkapan, dan memverifikasi dokumen/surat masuk dan keluar beserta lampirannya sesuai prosedur tata kearsipan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat dan mendokumentasikan dokumen arsip pada lembar/buku kendali kearsipan untuk ketertiban administrasi dan memudahkan pencarian kembali.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemberkasan, penataan, dan penyusunan folder/berkas arsip inaktif serta koleksi dokumen sesuai dengan sistem kodifikasi/klasifikasi arsip yang berlaku.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memindai (scan), mengodekan, dan mengunggah (upload) dokumen fisik ke dalam sistem/aplikasi kearsipan digital (seperti SRIKANDI atau e-archive).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoperasikan sarana dan prasarana pendukung kearsipan (komputer, scanner, pemotong kertas, lemari arsip/roll o\'pack) sesuai standar operasional.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan pencarian, penyerahan, dan pengembalian dokumen arsip yang dipinjam oleh unit kerja internal maupun tamu/pihak luar sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengecekan kondisi fisik arsip, pembersihan ruang simpan, serta merawat dan melakukan perbaikan kecil pada dokumen/sarana arsip yang rusak.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mencatat daftar arsip aktif/inaktif yang tersimpan di ruang arsip/depo secara berkala.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan, sarana, dan alat kearsipan untuk mendukung kegiatan audit kearsipan, pengawasan, atau verifikasi dokumen kantor.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaporkan hasil pelaksanaan pengolahan arsip kepada atasan/Koordinator Arsiparis serta melaksanakan tugas kedinasan lain yang diberikan pimpinan.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengelola pendaftaran dan verifikasi berkas peserta.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyiapkan jadwal dan sarana kegiatan, berkoordinasi dengan Tata Usaha.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Memproses sertifikat dan mengarsipkan dokumen kegiatan.',
      'satuan_hasil' => 'Sertifikat/ dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198703172025211064' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menerima, memeriksa kelengkapan, dan memverifikasi dokumen/surat masuk dan keluar beserta lampirannya sesuai prosedur tata kearsipan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat dan mendokumentasikan dokumen arsip pada lembar/buku kendali kearsipan untuk ketertiban administrasi dan memudahkan pencarian kembali.',
      'satuan_hasil' => 'Dokumentasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemberkasan, penataan, dan penyusunan folder/berkas arsip inaktif serta koleksi dokumen sesuai dengan sistem kodifikasi/klasifikasi arsip yang berlaku.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memindai (scan), mengodekan, dan mengunggah (upload) dokumen fisik ke dalam sistem/aplikasi kearsipan digital (seperti SRIKANDI atau e-archive).',
      'satuan_hasil' => 'Arsip Digital',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoperasikan sarana dan prasarana pendukung kearsipan (komputer, scanner, pemotong kertas, lemari arsip/roll o\'pack) sesuai standar operasional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan pencarian, penyerahan, dan pengembalian dokumen arsip yang dipinjam oleh unit kerja internal maupun tamu/pihak luar sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengecekan kondisi fisik arsip, pembersihan ruang simpan, serta merawat dan melakukan perbaikan kecil pada dokumen/sarana arsip yang rusak.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mencatat daftar arsip aktif/inaktif yang tersimpan di ruang arsip/depo secara berkala.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan, sarana, dan alat kearsipan untuk mendukung kegiatan audit kearsipan, pengawasan, atau verifikasi dokumen kantor. ( mengambil Bahan arsip)',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaporkan hasil pelaksanaan pengolahan arsip kepada atasan/Koordinator Arsiparis serta melaksanakan tugas kedinasan lain yang diberikan pimpinan.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.(Penjemputan Tamu)',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Mengumpulkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198111292025211027' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menerima dan melakukan pemeriksaan fisik sarana dan prasarana (barang) hasil pengadaan (e-purchasing/pengadaan langsung) beserta kelengkapan dokumen pengirimannya sesuai spesifikasi kontrak.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat dokumen sarana dan prasarana hasil pengadaan (seperti faktur, nota, tanda terima, dan salinan kontrak) pada lembar atau buku kendali untuk tertib administrasi pengadaan. (dokumen administrasi)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mengecek kondisi awal sarana prasarana yang baru diadakan sebelum diserahterimakan kepada unit pemohon.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mendistribusikan sarana dan prasarana hasil pengadaan langsung maupun e-purchasing kepada unit atau pegawai yang membutuhkan sesuai dengan rincian permintaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu penyiapan operasional (pencetakan, penggandaan, dan penyusunan fisik) berkas dokumen kontrak dan administrasi pemilihan penyedia barang/jasa.',
      'satuan_hasil' => 'kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mendokumentasikan kegiatan kedinasan, khususnya proses serah terima barang pengadaan dari penyedia ke kantor, maupun dari panitia ke unit pengguna.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaporkan hasil pelaksanaan tugas penerimaan, distribusi, dan inventarisasi barang pengadaan kepada atasan (Penata Layanan Operasional/Koordinator) sebagai bahan pertanggungjawaban.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Distribusi Barang Hasil Pengadaan. Mendistribusikan sarana dan prasarana hasil pengadaan langsung maupun e-purchasing kepada unit atau pegawai yang membutuhkan sesuai dengan rincian permintaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Memberikan usulan substansi PKS dan turun langsung ke lapangan mengikuti audiensi/penyiapan acara kemitraan (EL-SINERGI ke FKIP/FISIP Unila 3 kali, UML 2 kampus, UMPRI, UIN, Fest Kreasi, dll.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Layanan / Koordinasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => 'Revisi DIPA',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Pengelola SPJ',
      'uraian_tugas' => 'Menerima, menelaah, dan menatausahakan kelengkapan dokumen SPJ pertanggungjawaban keuangan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Pengelola SPJ',
      'uraian_tugas' => 'Melakukan pencatatan pada buku kas/sistem pencatatan keuangan dan memelihara arsip dokumen pengeluaran.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Membantu Pejabat Pembuat Komitmen (PPK) dalam menyusun dan mereviu Spesifikasi Teknis barang/jasa atau Kerangka Acuan Kerja (KAK) agar sesuai dengan kebutuhan instansi dan ketersediaan di pasar.',
      'satuan_hasil' => 'Dokumen / Spektek',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Mengumpulkan data riwayat harga, melakukan survei pasar, dan membantu PPK dalam menyusun perhitungan Harga Perkiraan Sendiri (HPS).',
      'satuan_hasil' => 'Dokumen / HPS',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Menyiapkan dan mereviu rancangan dokumen kontrak pengadaan beserta kelengkapannya sebelum proses penandatanganan kontrak dilakukan.',
      'satuan_hasil' => 'Dokumen / Kontrak SPK',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Memberikan masukan, klarifikasi, atau pertimbangan teknis kepada Kelompok Kerja (Pokja) Pemilihan/Pejabat Pengadaan saat tahapan evaluasi penawaran teknis dari penyedia.',
      'satuan_hasil' => 'Kegiatan / Lokasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Pengadaan',
      'uraian_tugas' => 'Turun langsung ke lapangan',
      'satuan_hasil' => 'Kegiatan / Lokasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199611172025211080' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengatur, mengecek tata letak (layout) ruang kerja, meja/kursi pegawai, serta sarana kerja untuk mendukung efisiensi alur kerja dan operasional organisasi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan aspek teknis, ruangan, serta kelengkapan sarana pendukung dalam rangka pelaksanaan kegiatan kedinasan, penyusunan SOP, maupun koordinasi kelembagaan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menerima, mencatat, menginventarisasi, dan mendistribusikan lembar kendali/kuesioner pengumpulan data Analisis Jabatan (Anjab), Analisis Beban Kerja (ABK), dan draft SOP dari/ke unit kerja terkait.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu penyiapan sarana, alat, dan dokumen pendukung dalam pelaksanaan evaluasi jabatan, peta jabatan, serta penyusunan peta proses bisnis instansi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginput, mencatat, dan memelihara keterbaruan (updating) data kelembagaan, dokumen SOP, peta jabatan, dan inventaris sarana penunjang organisasi ke dalam aplikasi/sistem informasi internal.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pendokumentasian, pencatatan pada buku kendali, serta pengarsipan dokumen operasional organisasi dan tata laksana agar tertib administrasi dan mudah diakses.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memelihara kondisi sarana operasional kelembagaan, melakukan perbaikan ringan pada fasilitas kerja, serta melayani permintaan/peminjaman peralatan operasional organisasi sesuai prosedur.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas operasional organisasi dan tata laksana kepada atasan secara berkala sebagai bentuk pertanggungjawaban kinerja.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengecek daftar hadir, mencatat surat izin cuti',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198312092025211024' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeriksaan Kondisi Gedung dan Fasilitas. Menerima, memeriksa, dan mengecek kondisi fisik sarana prasarana serta kondisi bangunan atau ruangan gedung kantor sesuai prosedur.',
      'satuan_hasil' => 'Laporan/ Catatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Operasional dan Pemeliharaan Harian. Mengatur penggunaan, mengoperasikan, mengondisikan kelengkapan sarana prasarana, serta memelihara dan melakukan perbaikan kerusakan kecil pada fasilitas gedung maupun peralatan kantor untuk kebutuhan operasional harian.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyiapan Tata Ruang dan Kebersihan Acara. Menyiapkan tata ruang (layout), menjaga kebersihan, memastikan kenyamanan, serta mengatur kebutuhan untuk pelaksanaan kegiatan rapat dan acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Dukungan Teknis Audio Visual. Menyiapkan dan mengecek kelengkapan teknis audio/visual, peralatan, serta kelengkapan pendukung acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu Bagian Persedian',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Tugas. Menyusun dan melaporkan hasil pelaksanaan tugas pengelolaan urusan rumah tangga kantor kepada atasan langsung sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => 'Laporan Lisan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pengadaan barang baru',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan (khusus peran Arsiparis/Pengadministrasi).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Verval/ Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197307102025211030' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeriksaan & Analisis Kelayakan Kendaraan. Memeriksa kondisi fisik, kelayakan jalan, dan analisis akar penyebab kerusakan kendaraan dinas operasional serta menentukan skala prioritas servis/perbaikannya.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Perencanaan Kebutuhan Pemeliharaan & Cek Fisik Kendaraan. Menyusun Rencana Kebutuhan Pemeliharaan Kendaraan Dinas (Roda 2 dan Roda 4) tahunan serta melakukan cek fisik dan inventarisasi berkala aset kendaraan dinas.',
      'satuan_hasil' => 'Laporan/Catatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memeriksa kerusakan kendaraan dinas, memantau konsumsi BBM, serta menindaklanjuti kebutuhan perbaikan rutin.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeliharaan, Service, & Pengamanan Administrasi Kendaraan. Menyusun jadwal dan mengeksekusi pemeliharaan rutin (service berkala, ganti oli, ban), menjaga kebersihan fisik, serta mengurus kelengkapan administrasi/dokumen legalitas kendaraan dinas (pembayaran pajak tahunan, perpanjangan STNK, dan KIR).',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengecekan, pengoperasian, dan pemeliharaan berkala generator set (genset) kantor.',
      'satuan_hasil' => 'Laporan/Catatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Pengelolaan & Penggunaan Kendaraan. Mengumpulkan data rekapitulasi penggunaan, konsumsi BBM, riwayat perbaikan, serta menyusun Laporan Pemeliharaan Kendaraan Dinas secara berkala kepada atasan langsung.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik, termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggar',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Memfasilitasi mobilisasi pimpinan dalam pelaksanaan tugas kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198208062025211055' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penerimaan & Pemeriksaan Barang. Menerima, memeriksa kesesuaian spesifikasi, dan mengecek kondisi fisik barang persediaan yang baru masuk sesuai prosedur kelayakan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pencatatan & Administrasi. Melakukan pencatatan dokumen penerimaan barang persediaan (seperti ATK BANNER KIT) serta menginput data mutasi barang ke dalam buku kendali/register persediaan untuk tertib administrasi.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyimpanan & Penataan Gudang. Melakukan penginventarisasian, kodifikasi, dan penataan stok barang persediaan di gudang agar rapi, aman, dan terkelompok sesuai kualifikasinya.',
      'satuan_hasil' => 'Kagiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelayanan Permintaan & Pendistribusian. Memberikan pelayanan pemenuhan permintaan barang persediaan dan melakukan pendistribusian barang (ATK/konsumsi) secara tepat ke unit-unit kerja terkait.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Dukungan Logistik Acara. Menyiapkan dan mengecek kelengkapan kebutuhan logistik persediaan, termasuk bahan materi pendukung (seperti seminar kit, blocknote, atau konsumsi), untuk kelancaran pelaksanaan kegiatan rapat dan acara kedinasan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Persediaan. Menyusun rekapitulasi data pemakaian barang dan melaporkan hasil pelaksanaan tugas pengelolaan persediaan (stok masuk, keluar, dan sisa) kepada atasan langsung sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => 'Laporan/ Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeriksaan Kebersihan Kantor',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengelola pendaftaran dan verifikasi berkas peserta.',
      'satuan_hasil' => 'Verifikasi berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyiapkan jadwal dan sarana kegiatan, berkoordinasi dengan Tata Usaha.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Memproses sertifikat dan mengarsipkan dokumen kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197405232008011002' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan pelaksanaan inventarisasi, pencatatan/kodifikasi BMN, penginputan buku kendali, stok opname barang persediaan, serta mengawasi alokasi pendistribusiannya ke unit kerja.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memimpin dan mengoordinasikan pemeliharaan sarana prasarana, cek kondisi fisik gedung, kebersihan, keamanan, serta perbaikan fasilitas kantor.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengatur jadwal penggunaan, perizinan peminjaman, serta penyediaan ruangan, kendaraan dinas, dan sarana pendukung kegiatan kedinasan/rapat.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengondisikan dan mengawasi kesiapan tata ruang (layout), kelengkapan audio/visual, serta dokumentasi dan pelayanan kedinasan bagi tamu instansi.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun dan melaporkan hasil evaluasi pelaksanaan tugas koordinasi BMN, persediaan, dan rumah tangga kepada atasan langsung.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan instruksi atau tugas operasional tambahan yang diberikan oleh pimpinan baik secara lisan maupun tertulis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengawasi proses peminjaman serta tata kelola pemanfaatan ruangan dan tempat kegiatan kantor.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mendokumentasikan berkas evidence tim pengungkit ZI WBK sesuai area peningkatan kualitas layanan publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Fasilitasi Sarana & Prasarana ULT',
      'uraian_tugas' => 'Pengelolaan Layanan Peminjaman Sarpras: Melayani permohonan dan prosedur peminjaman sarana dan prasarana (gedung, ruang pertemuan, peralatan) BGTK Lampung.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Fasilitasi Sarana & Prasarana ULT',
      'uraian_tugas' => 'Pemeliharaan Fasilitas Fisik ULT: Memastikan kesiapan, kebersihan, serta kelaikan perangkat elektronik, komputer layanan, dan fasilitas ruang tunggu ULT.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199301032025211054' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penerimaan & Pemeriksaan Barang. Menerima, memeriksa kesesuaian spesifikasi, dan mengecek kondisi fisik barang persediaan yang baru masuk sesuai prosedur kelayakan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pencatatan & Administrasi. Melakukan pencatatan dokumen penerimaan barang persediaan (seperti ATK Banner dan Kit) serta menginput data mutasi barang ke dalam buku kendali/register persediaan untuk tertib administrasi.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyimpanan & Penataan Gudang. Melakukan penginventarisasian, kodifikasi, dan penataan stok barang persediaan di gudang agar rapi, aman, dan terkelompok sesuai kualifikasinya.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelayanan Permintaan & Pendistribusian. Memberikan pelayanan pemenuhan permintaan barang persediaan dan melakukan pendistribusian barang (ATK/konsumsi) secara tepat ke unit-unit kerja terkait.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Dukungan Logistik Acara. Menyiapkan dan mengecek kelengkapan kebutuhan logistik persediaan, termasuk bahan materi pendukung (seperti seminar kit, blocknote, atau konsumsi), untuk kelancaran pelaksanaan kegiatan rapat dan acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Persediaan. Menyusun rekapitulasi data pemakaian barang dan melaporkan hasil pelaksanaan tugas pengelolaan persediaan (stok masuk, keluar, dan sisa) kepada atasan langsung sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => 'Laporan (aplikasi)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Dokumen (perjanjian Kerja sama)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Membantu pengelolaan, penataan, dan pelayanan administrasi perpustakaan kantor.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197802282025212025' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeriksaan Kondisi Gedung dan Fasilitas. Menerima, memeriksa, dan mengecek kondisi fisik sarana prasarana serta kondisi bangunan atau ruangan gedung kantor sesuai prosedur.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Operasional dan Pemeliharaan Harian. Mengatur penggunaan, mengoperasikan, mengondisikan kelengkapan sarana prasarana, serta memelihara dan melakukan perbaikan kerusakan kecil pada fasilitas gedung maupun peralatan kantor untuk kebutuhan operasional harian. (ATK)',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyiapan Tata Ruang dan Kebersihan Acara. Menyiapkan tata ruang (layout), menjaga kebersihan, memastikan kenyamanan, serta mengatur kebutuhan untuk pelaksanaan kegiatan rapat dan acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Dukungan Teknis Audio Visual. Menyiapkan dan mengecek kelengkapan teknis audio/visual, peralatan, serta kelengkapan pendukung acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelayanan Tamu Instansi. Memberikan layanan pendukung operasional kedinasan kepada tamu instansi serta mendokumentasikan pelaksanaan kegiatan kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Tugas. Menyusun dan melaporkan hasil pelaksanaan tugas pengelolaan urusan rumah tangga kantor kepada atasan langsung sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => 'Laporan (Lisan/tulisan)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Pelayanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Menginventarisasi BMN, seperti Barkode,  menjadi Melakukan inventarisasi dan pelabelan (barcode) Barang Milik Negara (BMN).',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199002042025212043' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi dan melakukan analisis terhadap permasalahan layanan operasional keuangan, seperti kendala kelengkapan kuitansi/SPJ, pencairan dana, atau sistem SAKTI.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun rencana layanan operasional perbendaharaan, termasuk penjadwalan pemrosesan belanja pegawai (gaji/tunjangan) dan batas waktu penyetoran pajak.(Yeni)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan layanan operasional keuangan melalui pengujian kuitansi/SPJ, memproses pencairan belanja pegawai, dan melakukan penyetoran pajak.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan kegiatan operasional tata usaha keuangan dengan mengelola pembukuan BKU, merapikan bukti transaksi riil, serta mengunggah data keuangan ke aplikasi SAKTI.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan pemantauan, memverifikasi kesesuaian, dan mengevaluasi pelaksanaan tertib administrasi layanan operasional SPJ.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun Laporan Pertanggungjawaban (LPJ) Bendahara serta laporan hasil pelaksanaan tugas layanan operasional keuangan kepada atasan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan. (Pensif, Inklusi, Monev UKKJ)',
      'satuan_hasil' => 'Dokumen & Data',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen/ File',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung. Verval',
      'satuan_hasil' => 'Dokumen/ File',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => 'Kegiatan / Program',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.(Jadi 1 Dengan Point 17)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan. Admin LMS',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.(Jadi 1 Dengan Point 21)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Kerja Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggar',
      'satuan_hasil' => 'Kegiatan / Program',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => 'Revisi Dipa',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Penguatan Pengawasan ZI WBK',
      'uraian_tugas' => 'Mengelola laporan pencatatan gratifikasi, saluran WBS, dan pemetaan risiko benturan kepentingan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Penguatan Pengawasan ZI WBK',
      'uraian_tugas' => 'Membantu pelaksanaan pengujian PIPK, verifikasi dokumen, dan pengelolaan saluran pengaduan intern.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Penguatan Pengawasan ZI WBK',
      'uraian_tugas' => 'Mendokumentasikan bukti fisik (evidence) sosialisasi gratifikasi, laporan SPIP, dan tindak lanjut pengaduan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Bendahara KorPri',
      'uraian_tugas' => 'Mengelola penerimaan, penyimpanan, dan pengeluaran dana KORPRI, termasuk pencatatan penarikan iuran anggota secara rutin.',
      'satuan_hasil' => 'Dokumen/ Spreadsheet',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Bendahara KorPri',
      'uraian_tugas' => 'Melakukan pembukuan seluruh transaksi keuangan organisasi secara tertib, transparan, dan akuntabel ke dalam buku kas umum/bantu. Jadi satu dengan point 29',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Bendahara KorPri',
      'uraian_tugas' => 'Memproses pencairan atau penyaluran dana bantuan/santunan bagi anggota KORPRI sesuai dengan persetujuan Ketua/Wakil Ketua dan ketentuan yang berlaku. Jadi satu dengan point 29',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Bendahara KorPri',
      'uraian_tugas' => 'Menyusun laporan realisasi dan pertanggungjawaban keuangan KORPRI secara berkala (semesteran/tahunan) untuk dievaluasi dan dipertanggungjawabkan. Jadi satu dengan point 29',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Tugas Tambahan(Perpajakan)',
      'uraian_tugas' => 'Mengumpulkan, merekap, dan melaporkan Pajak Kegiatan (PPh, pajak honor, pajak pembelian barang) ke sistem perpajakan',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198805232025211039' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi dan melakukan analisis terhadap permasalahan layanan operasional perencanaan, seperti pengumpulan bahan RKA-KL, kendala penyusunan anggaran, atau kesesuaian kebutuhan operasional dengan kualifikasi program.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Perencanaan Layanan Anggaran: Menyusun rencana layanan operasional perencanaan program dan anggaran, termasuk penjadwalan tahapan penyusunan RKA-KL, usulan revisi DIPA, serta penyiapan draf perhitungan satuan biaya kegiatan. Gabung dengan Point 1',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaksanaan Eksekusi Perencanaan: Melaksanakan layanan operasional perencanaan melalui pengolahan data bahan RKA-KL, penelaahan satuan biaya, dan pemrosesan draf dokumen revisi anggaran DIPA yang sesuai dengan ketentuan. Gabung dengan Point 1',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyelesaian Dokumen Perencanaan: Melaksanakan tindak lanjut layanan operasional melalui penyiapan, penyusunan, dan finalisasi dokumen usulan RKA-KL, berkas revisi DIPA, serta kelengkapan administrasi perencanaan lainnya. Gabung dengan Point 1',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemantauan & Evaluasi Anggaran: Menyiapkan bahan pemantauan dan mengevaluasi pelaksanaan layanan operasional perencanaan, termasuk memverifikasi kesesuaian penyerapan anggaran berbasis kinerja dengan rencana kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyusunan Laporan Perencanaan: Menyusun laporan rekapitulasi hasil pelaksanaan tugas perencanaan program dan penyerapan anggaran berbasis kinerja beserta dokumentasi pendukungnya kepada atasan sebagai bahan pertanggungjawaban. Jadi 1 dengan Point 5',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengelola pendaftaran dan verifikasi berkas peserta.',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyiapkan jadwal dan sarana kegiatan, berkoordinasi dengan Tata Usaha. berkoordinasi dengan Tata Usaha',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Memproses sertifikat dan mengarsipkan dokumen kegiatan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai. SPJ, SPM',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP. Jadi satu dengan point 15',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Mengumpulkan, memverifikasi, dan mengolah data capaian Indikator Kinerja Utama (IKU) dari setiap Tim Kerja secara bulanan dan triwulanan. Capaian Output',
      'satuan_hasil' => 'Laporan dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Menyusun draf narasi analisis capaian program, identifikasi kendala, serta rekomendasi solusi peningkatan kinerja. Lakip',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Melakukan pemantauan berkala atas ketercapaian target IKU serta menetapkan/mengingatkan tenggat waktu (deadline) pelaporan internal kepada unit penyedia data agar tepat waktu. Jadi 1 Point dengan 19',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim SAKIP',
      'uraian_tugas' => 'Melakukan analisis kesesuaian/penyelarasan antara tingkat penyerapan anggaran DIPA dengan realisasi pencapaian kinerja fisik instansi guna memastikan efisiensi dan efektivitas program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199712012025212030' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi dan melakukan analisis terhadap permasalahan layanan operasional keuangan, seperti kendala kelengkapan kuitansi/SPJ, pencairan dana, atau sistem SAKTI.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun rencana layanan operasional perbendaharaan, termasuk penjadwalan pemrosesan belanja pegawai (gaji/tunjangan) dan batas waktu penyetoran pajak.(Yeni)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan layanan operasional keuangan melalui pengujian kuitansi/SPJ, memproses pencairan belanja pegawai, dan melakukan penyetoran pajak.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan kegiatan operasional tata usaha keuangan dengan mengelola pembukuan BKU, merapikan bukti transaksi riil, serta mengunggah data keuangan ke aplikasi SAKTI.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan pemantauan, memverifikasi kesesuaian, dan mengevaluasi pelaksanaan tertib administrasi layanan operasional SPJ.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun Laporan Pertanggungjawaban (LPJ) Bendahara serta laporan hasil pelaksanaan tugas layanan operasional keuangan kepada atasan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyusun model, modul, naskah, dan media pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Melaksanakan uji coba dan reviu model serta media.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menjadi fasilitator, instruktur, atau narasumber pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Melaksanakan supervisi penerapan hasil pelatihan di satuan pendidikan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => 'Revisi Dipa',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Jaga ULT(Senin)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => 'Layanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Bendahara DWP',
      'uraian_tugas' => 'Mengelola arus kas (penerimaan dan pengeluaran) keuangan organisasi sesuai persetujuan Ketua.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Bendahara DWP',
      'uraian_tugas' => 'Menyimpan dan mencatat buku kas umum, mutasi rekening bank, serta bukti-bukti transaksi keuangan secara tertib.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Bendahara DWP',
      'uraian_tugas' => 'Menyusun draf Rencana Anggaran Pendapatan dan Belanja (RAPB) tahunan organisasi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Bendahara DWP',
      'uraian_tugas' => 'Menyusun laporan neraca keuangan berkala (bulanan/tahunan) untuk dipertanggungjawabkan pada rapat pengurus dan anggota.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tugas Tambahan (Tim PK & Keuangan)',
      'uraian_tugas' => 'Menyusun SPT, SK Kegiatan (Menimbang & Memutuskan), Rundown, dan Surat Undangan Peserta',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tugas Tambahan (Tim PK & Keuangan)',
      'uraian_tugas' => 'Menyusun Template SPJ & mereviu kelengkapan SPJ',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tugas Tambahan (Bendahara DWP)',
      'uraian_tugas' => 'Menyiapkan & membeli konsumsi H-1 pertemuan rutin bulanan DWP',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199710312025211023' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Analisis Data & Kelayakan Aset. Menganalisis akar penyebab ketidaksesuaian data pencatatan BMN, mengevaluasi tingkat kelayakan aset (termasuk kendaraan dinas dan peralatan kantor), serta menentukan skala prioritas pemeliharaannya.',
      'satuan_hasil' => 'Sistem',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Perencanaan Kebutuhan & Inventarisasi. Menyusun Rencana Kebutuhan Barang Milik Negara (RKBMN) tahunan dan melaksanakan inventarisasi (opname fisik) aset BMN secara berkala untuk pencocokan data.',
      'satuan_hasil' => 'Dokumen / Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penatausahaan & Kodefikasi. Mengoordinasikan penerimaan aset baru, melakukan pencatatan register ke dalam sistem aplikasi (SAKTI/SIMAK BMN), pemberian label kodefikasi, hingga pendistribusian dan penetapan status penggunaan aset ke unit-unit kerja.',
      'satuan_hasil' => 'Kegiatan / Paket Aset',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeliharaan & Pengamanan Aset. Menyusun jadwal dan mengeksekusi pemeliharaan rutin aset BMN, termasuk pengelolaan pengamanan dokumen dan administrasi kendaraan dinas operasional (seperti perpanjangan pajak/STNK, pemeliharaan fisik mobil, dan perbaikan sarpras).',
      'satuan_hasil' => 'Kegiatan/ Laporan Pemeliharaan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penghapusan & Pemindahtanganan. Memproses dokumen usulan pemindahtanganan, pemusnahan, dan penghapusan aset BMN yang telah berstatus rusak berat atau sudah tidak memiliki nilai ekonomis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan BMN. Mengumpulkan data rekapitulasi pemanfaatan aset serta menyusun Laporan Barang Milik Negara secara berkala (bulanan/semesteran/tahunan) kepada atasan langsung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penambahan nilai aset',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu penyelarasan capaian data fisik kegiatan dengan penyerapan anggaran program (khusus peran Analis Anggaran/Penelaah Keuangan).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru) dsb.',
      'satuan_hasil' => 'Memferifikasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggar',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => 'Kegiatan, Rabu',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Melayani pemohon informasi, tamu, dan konsultasi di loket Front Office ULT secara profesional.()Capaian Kepuasan Pelanggan)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyebarkan kuesioner SKM, menginput tanggapan masyarakat, dan merekapitulasi keluhan/umpan balik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan seluruh berkas evidence Maklumat Pelayanan, laporan SKM, inovasi layanan, dan standar fasilitas publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '196904232008012011' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Administrasi menerima, mendokumenkan, mengarsipkan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'BCKS (BPMP) Panitia,',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mengolah data informasi kearsipan ke dalam basis data kearsipan maupun aplikasi kearsipan digital (SRIKANDI/e-archive).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengendalikan dan memantau pendistribusian dokumen/surat resmi agar tersampaikan secara tepat sasaran dan tepat waktu kepada unit kerja/pihak penerima.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan penyimpanan, penataan, dan pengelompokan arsip aktif maupun inaktif pada depot/ruang penyimpanan arsip sesuai kode klasifikasi kearsipan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemeliharaan dan preservasi dokumen guna mencegah kerusakan fisik berkas serta menjaga keamanan dari kebocoran informasi yang bersifat rahasia.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan verifikasi teknis, penelusuran, dan peminjaman arsip bagi unit kerja sesuai batasan kewenangan dan Prosedur Operasional Standar (POS) layanan.',
      'satuan_hasil' => 'Layanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil penelaahan, pengendalian, dan tata kelola kearsipan secara berkala sebagai bentuk akuntabilitas kinerja.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => 'Data/ Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => 'Rekapitulasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => 'Berkas/ Data',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => 'Kelas',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Layanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Membangun koordinasi, evaluasi, dan pengawasan efektif untuk mempercepat Pembangunan ZI menuju WBK.',
      'satuan_hasil' => 'Kegiatan/Rapat',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Menyusun dan melaporkan hasil pelaksanaan kegiatan pembangunan Zona Integritas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Penyusunan, penetapan, dan publikasi Maklumat Pelayanan serta Standar Pelayanan Publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Pelaksanaan Survei Kepuasan Masyarakat (SKM) dan Survei Persepsi Anti Korupsi (SPAK) secara berkala.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'ZI Layanan Publik',
      'uraian_tugas' => 'Pengelolaan sarana/prasarana fisik maupun digital untuk kemudahan, kenyamanan, dan keterjangkauan layanan publik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tugas Tambahan (Maping)',
      'uraian_tugas' => 'Dinas Luar / Monev / Pemantauan / Supervisi Kegiatan BGTK Lampung (7 Kegiatan: Monev Magang PENSIF, Pemantauan UKKJ Tahap 1 & 2, Diseminasi BK, Kompetensi PID, Supervisi PM & KKA, Monev Dampak Diklat).',
      'satuan_hasil' => 'Hari Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tugas Tambahan (Maping)',
      'uraian_tugas' => 'Panitia Kegiatan BGTK Lampung (2 Kegiatan: TOT FKK PM KKA Tahap 1 di Hotel Kutilang & Sekretaris Panitia Diklat BCKS APBN di BPMP termasuk pembuatan SPJ).',
      'satuan_hasil' => 'Hari Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Tugas Tambahan (Maping)',
      'uraian_tugas' => 'Peserta Kegiatan / Pengembangan Kompetensi / Rapat Kerja (4 Kegiatan: Analisis Pemetaan Kompetensi Guru, Kegiatan Kode 3, Verval UKKJ, Penyusunan LAKIN).',
      'satuan_hasil' => 'Hari Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197608132002121004' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyelenggaraan kearsipan dinamis, vital, dan inaktif di lingkungan BGTK Provinsi Lampung sesuai dengan standar ANRI dan ketentuan Kemendikdasmen.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan pelaksanaan digitalisasi arsip, penataan sistem klasifikasi arsip, serta proses penilikan/pemusnahan arsip inaktif yang telah habis masa retensinya.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan pembuatan dan penyempurnaan Standar Operasional Prosedur (SOP) tata naskah dinas, alur surat masuk/keluar, serta tata cara penyimpanan dokumen lembaga.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menelaah dan mengkaji dokumen/surat masuk dan keluar sesuai prosedur kearsipan guna memastikan keabsahan, kerapian administrasi, serta kesesuaian format dinas.',
      'satuan_hasil' => 'Dokumen/Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengklasifikasian dan verifikasi dokumen berdasarkan kode klasifikasi, sifat kerahasiaan (biasa/rahasia/sangat rahasia), serta tingkat kepentingannya.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginventarisasi dan mengolah data informasi kearsipan ke dalam basis data kearsipan maupun aplikasi kearsipan digital (SRIKANDI/e-archive).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengendalikan dan memantau pendistribusian dokumen/surat resmi agar tersampaikan secara tepat sasaran dan tepat waktu kepada unit kerja/pihak penerima.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan penyimpanan, penataan, dan pengelompokan arsip aktif maupun inaktif pada depot/ruang penyimpanan arsip sesuai kode klasifikasi kearsipan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemeliharaan dan preservasi dokumen guna mencegah kerusakan fisik berkas serta menjaga keamanan dari kebocoran informasi yang bersifat rahasia.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan layanan verifikasi teknis, penelusuran, dan peminjaman arsip bagi unit kerja sesuai batasan kewenangan dan Prosedur Operasional Standar (POS) layanan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil penelaahan, pengendalian, dan tata kelola kearsipan secara berkala sebagai bentuk akuntabilitas kinerja.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan baik secara lisan maupun tertulis.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola penyimpanan, pemeliharaan, serta digitalisasi arsip dokumen evaluasi dan data kinerja agar tertib administrasi kearsipan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198703062018011001' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan penyusunan program kerja sesuai hasil evaluasi tahun sebelumnya',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep Rencana Pembangunan Jangka Menengah (RPJM) dan Rencana Strategis (Renstra)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep Laporan Akuntabilitas Kinerja Instansi Pemerintah (LAKIN)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep instrumen pengumpulan dan pengolahan data perencanaan sesuai dengan kebutuhan dan jenis data',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep program, kegiatan, dan anggaran (RKA-KL)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun bahan fasilitasi terkait penyusunan rencana, program, dan anggaran',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi masalah terkait rencana, program dan anggaran sesuai dengan hasil analisis',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep satuan biaya pelaksanaan kegiatan',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis data terkait rencana, program, anggaran dan evaluasi pelaksanaan rencana, program, dan anggaran untuk mengetahui inti permasalahan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep usul revisi program, kegiatan, dan anggaran',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas kepada atasan sebagai pertanggungjawaban',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep saran pemecahan masalah',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep capaian program, anggaran, dan laporan(Pengukuran Kinerja)',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan tugas kedinasan lain yang diberikan pimpinan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun bahan masukan Rancangan Bahan Nota Keuangan (RBNK)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan data penerima hibah dan insentif peningkatan pembuatan karya publikasi ilmiah nasional/internasional',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu penyelarasan capaian data fisik kegiatan dengan penyerapan anggaran program (khusus peran Analis Anggaran/Penelaah Keuangan).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggar',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Kegiatan ZI',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => 'Draft LAKIN',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.',
      'satuan_hasil' => 'Folder Arsip',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Bendahara Penerimaan',
      'uraian_tugas' => 'Menerima, menyimpan, dan menyetorkan uang pendapatan negara (PNBP) ke rekening Kas Negara.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Bendahara Penerimaan',
      'uraian_tugas' => 'Menatausahakan dan menyelenggarakan pembukuan transaksi pendapatan negara serta mengelola rekening penerimaan. (BKU)',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    33 => 
    array (
      'kode_butir' => 'NP34',
      'kategori' => 'Bendahara Penerimaan',
      'uraian_tugas' => 'Menyampaikan Laporan Pertanggungjawaban (LPJ) Bendahara Penerimaan kepada Kepala KPPN.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199512312022032018' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan penyusunan program kerja unit kerja di bidang keuangan sesuai dengan hasil evaluasi tahun sebelumnya, serta menguji kelengkapan kuitansi/bukti SPJ dan memproses pengajuan belanja pegawai (gaji/tunjangan).',
      'satuan_hasil' => 'Dokumen (SPJ)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi dan menganalisis masalah laporan keuangan, penyerapan anggaran, kerugian negara, pejabat perbendaharaan, hasil pengawasan, atau penyaluran dana pendidikan, serta mengelola pembukuan Buku Kas Umum (BKU), menyusun LPJ Bendahara, dan memproses penyetoran pajak.',
      'satuan_hasil' => 'Dokumen/Bukti Transaksi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Merumuskan konsep saran pemecahan masalah serta menyusun konsep laporan keuangan, laporan penyerapan anggaran berbasis kinerja, laporan kerugian negara, atau laporan hasil pengawasan sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep instrumen pengumpulan dan pengolahan data keuangan (penyerapan anggaran, kerugian negara, pejabat perbendaharaan, hasil pengawasan, atau dana pendidikan) serta mengumpulkan, memverifikasi, dan mengunggah data bukti transaksi pengeluaran kegiatan ke aplikasi SAKTI.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep bahan fasilitasi kebijakan, bahan pemantauan dan evaluasi pelaksanaan program bidang keuangan, serta menyelenggarakan dukungan administrasi kearsipan dan pengadministrasian dokumen keuangan unit kerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep laporan analisis hasil pelaksanaan program di lingkungan Satuan Kerja, menyusun laporan hasil pelaksanaan tugas kepada atasan sebagai bentuk pertanggungjawaban, serta melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengolah data pemetaan kompetensi menjadi analisis kebutuhan pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyusun instrumen evaluasi dan petunjuk teknis pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengolah hasil pre-test, post-test, dan evaluasi penyelenggaraan menjadi laporan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.',
      'satuan_hasil' => 'Draft',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Bendahara Pengeluaran',
      'uraian_tugas' => 'Menerima, menyimpan, menatausahakan, dan membukukan uang/surat berharga dalam pengelolaannya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Bendahara Pengeluaran',
      'uraian_tugas' => 'Melakukan pengujian dan pembayaran berdasarkan perintah PPK serta mengelola rekening Uang Persediaan (UP).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Bendahara Pengeluaran',
      'uraian_tugas' => 'Melakukan pemotongan/pemungutan pajak dan menyetorkannya ke Kas Negara.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Bendahara Pengeluaran',
      'uraian_tugas' => 'Menyampaikan Laporan Pertanggungjawaban (LPJ) Bendahara kepada Kepala KPPN selaku Kuasa BUN.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '197601012008011023' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyusunan dokumen Rencana Pembangunan Jangka Menengah (RPJM) dan Rencana Strategis (Renstra) instansi.',
      'satuan_hasil' => 'Rapat',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan perencanaan program, kegiatan, dan anggaran (RKA-K/L), termasuk penyusunan kebutuhan anggaran dan satuan biaya pelaksanaan kegiatan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan analisis capaian program dan penyusunan konsep Laporan Akuntabilitas Kinerja Instansi Pemerintah (LAKIN).',
      'satuan_hasil' => 'Kegiatan/ dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyusunan usulan revisi program, kegiatan, dan anggaran berdasarkan hasil analisis serta evaluasi pelaksanaan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyusunan bahan masukan Rancangan Bahan Nota Keuangan (RBNK) serta konsolidasi data penerima hibah dan insentif publikasi ilmiah.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengawasi analisis laporan keuangan dan mengoordinasikan penyusunan laporan penyerapan anggaran berbasis kinerja.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyusunan instrumen pengumpulan data serta pemantauan pelaksanaan program di bidang keuangan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penanganan permasalahan terkait kerugian negara, pejabat perbendaharaan, tindak lanjut hasil pengawasan, dan penyaluran dana pendidikan.',
      'satuan_hasil' => 'Korrdinasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan analisis kebutuhan barang dan jasa serta penyusunan usulan Rencana Umum Pengadaan (RUP) unit kerja.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengawasi kelengkapan dan kesesuaian dokumen administrasi pengadaan barang dan jasa berdasarkan ketentuan serta spesifikasi teknis.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan pemantauan dan evaluasi progres pelaksanaan kontrak pengadaan barang dan jasa serta tindak lanjut atas kendala pelaksanaannya.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pengembangan Content & Digitalisasi: Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pelaksanaan Kegiatan Kemitraan: Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Operasional Unit Layanan Terpadu (ULT): Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Pelayanan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Dukungan Administrasi & Pelaporan: Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Adm. PIPK',
      'uraian_tugas' => 'Koordinasi Kesekretariatan PIPK: Mengoordinasikan seluruh dukungan teknis, administratif, serta tata kelola dokumen pelaksanaan PIPK BGTK Lampung.',
      'satuan_hasil' => 'Koordinasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Adm. PIPK',
      'uraian_tugas' => 'Pengelolaan Jadwal & Logistik: Memimpin pengaturan jadwal pengumpulan bukti/dokumen transaksi, rapat penilaian, dan ketersediaan sarana penunjang kegiatan PIPK.',
      'satuan_hasil' => 'Koordinasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Adm. PIPK',
      'uraian_tugas' => 'Konsolidasi Berkas PIPK: Mengawasi proses pengumpulan, pembungkusan, dan pengarsipan seluruh Lembar Kerja Penilaian (LKP) dan bukti verifikasi dari Tim Penilai.',
      'satuan_hasil' => 'Koordinasi',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Adm. PIPK',
      'uraian_tugas' => 'Penyusunan Laporan Administrasi: Mengoordinasikan penyiapan kelengkapan draf Laporan Akhir PIPK dari sisi lampiran administrasi untuk disampaikan ke tingkat Kementerian.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Pengelola Keu (PPSPM)',
      'uraian_tugas' => 'Menguji kebenaran SPP beserta dokumen pendukung tagihan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Pengelola Keu (PPSPM)',
      'uraian_tugas' => 'Membebankan tagihan pada mata anggaran (MAK) yang telah disediakan dan menerbitkan Surat Perintah Membayar (SPM).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Pengelola Keu (PPSPM)',
      'uraian_tugas' => 'Menolak/mengembalikan SPP jika tidak memenuhi syarat serta menyimpan/menjaga keutuhan dokumen hak tagih.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198704272011011005' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengatur, mengecek tata letak (layout) ruang kerja, meja/kursi pegawai, serta sarana kerja untuk mendukung efisiensi alur kerja dan operasional organisasi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menelaah tugas dan fungsi unit kerja, naskah akademik/usulan penyempurnaan organisasi, serta merumuskan konsep sistem dan prosedur di lingkungan instansi.',
      'satuan_hasil' => 'Dokumen/Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep bahan penyempurnaan organisasi, Standar Operasional Prosedur (SOP), Standar Pelayanan Minimal (SPM), peta proses bisnis, serta pedoman pelaksanaan reformasi birokrasi dan ketatalaksanaan.',
      'satuan_hasil' => 'Dokumen/Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Merekap daftar hadir pegawai, termasuk data cuti, manajemen talenta, dan SIPDASMEN.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis data jabatan, uraian jabatan, dan standar kompetensi jabatan dalam rangka penyusunan informasi jabatan sebagai bahan pembinaan kepegawaian dan ketatalaksanaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan perhitungan dan analisis beban kerja (ABK) jabatan sebagai bahan penyusunan formasi pegawai, peta jabatan, dan penataan organisasi secara periodik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep pedoman analisis jabatan, evaluasi jabatan, serta pedoman penyusunan instrumen pengumpulan dan pengolahan data organisasi/jabatan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memberikan penelaahan dan rekomendasi teknis terkait efisiensi tata letak (layout) ruang kerja dan kecukupan sarana kerja pendukung untuk mengoptimalkan operasional dan alur kerja organisasi.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan konfirmasi, pemutakhiran, dan penginputan data organisasi, peta jabatan, serta tata laksana ke dalam sistem informasi/aplikasi internal.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas penelaahan teknis organisasi dan tata laksana kepada atasan secara berkala sebagai bentuk pertanggungjawaban dan akuntabilitas kinerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => 'Daftar Peserta',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Data Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Perencanaan PIPK dan Telaah Pelaksanaan Anggaran: Mengoordinasikan penyusunan rencana kerja penilaian PIPK penentuan sampel transaksi pelaporan keuangan serta merencanakan aktivitas Telaah Pelaksanaan Anggaran tingkat Satuan Kerja secara periodik.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Supervisi Reviu Kegiatan dan Capaian Output:  Memimpin aktivitas reviu atas rencana kegiatan per jenis belanja keselarasan alokasi anggaran serta mengawasi evaluasi atas realisasi capaian output secara triwulanan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pengawasan Deviasi Rencana Penarikan Dana: Mengawasi reviu atas tingkat deviasi Rencana Penarikan Dana terhadap realisasi triwulan sebelumnya serta menyetujui pengajuan revisi atau perbaikan rencana penyerapan untuk triwulan selanjutnya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Penilaian Risiko dan Efektivitas Pengendalian: Memimpin pelaksanaan penilaian tingkat entitas dan proses bisnis pengujian efektivitas pengendalian keuangan serta merumuskan kesimpulan efektivitas pelaporan keuangan BGTK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pemetaan Hasil Penilaian Kinerja Anggaran: Mengoordinasikan pemetaan hasil penilaian Indikator Kinerja Pelaksanaan Anggaran guna mengidentifikasi akar penyebab isu kendala atau permasalahan dalam eksekusi belanja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Perumusan Rekomendasi dan Pelaporan: Menyusun Laporan Hasil Penilaian PIPK dan Laporan Telaah Pelaksanaan Anggaran untuk memberikan rekomendasi rencana tindak lanjut penyelesaian masalah dan perbaikan tata kelola kepada Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Pengendalian Internal: Mengoordinasikan penyusunan draf pedoman Unit Pengendalian Gratifikasi (UPG), implementasi Whistleblowing System (WBS), dan peta benturan kepentingan untuk ditetapkan oleh Kepala BGTK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Penguatan SPIP: Mengoordinasikan pelaksanaan penilaian Pengendalian Intern atas Pelaporan Keuangan (PIPK) dan mitigasi risiko operasional lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    33 => 
    array (
      'kode_butir' => 'NP34',
      'kategori' => 'ZI Pengawasan',
      'uraian_tugas' => 'Pelaporan Pengaduan: Mengoordinasikan tindak lanjut aduan masyarakat dan melaporkan hasil pengawasan/pengaduan kepada Ketua Tim ZI WBK dan Kepala BGTK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    34 => 
    array (
      'kode_butir' => 'NP35',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Menyusun kebijakan program kerja dan anggaran pengawasan tahunan di lingkungan BGTK Lampung',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    35 => 
    array (
      'kode_butir' => 'NP36',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Membahas penugasan dan mengomunikasikan kebijakan serta program pengawasan kepada anggota SPI dan pimpinan unit kerja',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    36 => 
    array (
      'kode_butir' => 'NP37',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Memimpin rapat internal SPI dan memimpin langsung pelaksanaan tugas pengawasan di lapangan',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    37 => 
    array (
      'kode_butir' => 'NP38',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Melaksanakan supervisi terhadap pelaksanaan pengawasan kebijakan program pengelolaan kepegawaian keuangan dan Barang Milik Negara (BMN)',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    38 => 
    array (
      'kode_butir' => 'NP39',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Mereviu draf laporan hasil pengawasan bersama anggota SPI dan menandatangani laporan pengawasan final',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    39 => 
    array (
      'kode_butir' => 'NP40',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Melakukan evaluasi terhadap pelaksanaan tugas pengawasan dan mendorong percepatan tindak lanjut hasil pengawasan intern maupun ekstern termasuk pelaporan e-SPI KPK',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    40 => 
    array (
      'kode_butir' => 'NP41',
      'kategori' => 'Tim SPI (Ketua)',
      'uraian_tugas' => 'Melaporkan hasil pengawasan dan memberikan saran serta rekomendasi secara berkala kepada Kepala BGTK Lampung',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198109062010012034' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Merekapitulasi dan mengolah data kehadiran bulanan pegawai melalui aplikasi sistem informasi (Asigo) dan sistem kepegawaian lainnya.',
      'satuan_hasil' => 'Laporan/Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun draf usulan dan memproses kelengkapan operasional administrasi kenaikan pangkat pegawai.',
      'satuan_hasil' => 'Dokumen/Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses administrasi pemberhentian dan masa persiapan pensiun pegawai, mulai dari tahap pengusulan hingga penyelesaian hak Tapera.',
      'satuan_hasil' => 'Dokumen/Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan usulan dan memproses administrasi pemberian penghargaan pegawai (seperti Satyalancana, dll).',
      'satuan_hasil' => 'Dokumen/Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memelihara, menata, dan melakukan pembaruan berkas administrasi fisik perorangan pegawai (dosir) secara berkala.',
      'satuan_hasil' => 'Dokumen/Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memfasilitasi layanan operasional penyusunan Sasaran Kinerja Pegawai (SKP) serta memproses usulan layanan cuti pegawai.',
      'satuan_hasil' => 'Dokumen/Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses, mencatat, dan mendistribusikan administrasi persuratan dan naskah dinas yang berkaitan dengan SDM/Kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas operasional layanan SDM kepada atasan sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan, baik secara lisan maupun tertulis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyiapkan instrumen, mengumpulkan, memverifikasi, serta menginput data guru, tenaga kependidikan, dan capaian kegiatan ke dalam aplikasi/sistem database.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengolah data statistik/kinerja serta menyusun draf rekapitulasi dan bahan penyajian data untuk kebutuhan analisis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tim Penataan Manajemen SDM ZI WBK',
      'uraian_tugas' => 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tim Penataan Manajemen SDM ZI WBK',
      'uraian_tugas' => 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tim Penataan Manajemen SDM ZI WBK',
      'uraian_tugas' => 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198709292019022005' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan pengelolaan persuratan kedinasan, layanan kepegawaian, penataan organisasi, dan pengembangan kompetensi SDM internal.',
      'satuan_hasil' => 'Sistem',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan penyusunan Analisis Jabatan (Anjab), Analisis Beban Kerja (ABK), peta jabatan, Training Needs Analysis (TNA / Analisis Kebutuhan Pelatihan), serta pola mutasi internal pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengoordinasikan evaluasi Penilaian Kinerja Pegawai (SKP), penegakan disiplin, serta pemutakhiran data Sistem Informasi Kepegawaian (SIMPEG/SIASN).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan penyusunan program kerja pengelolaan SDM berdasarkan evaluasi tahun sebelumnya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menganalisis data kebutuhan pegawai serta menyusun konsep rencana distribusi formasi, pengadaan, dan penataan SDM.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengidentifikasi masalah dan menyusun konsep saran pemecahan masalah/telaah teknis terkait perencanaan kebutuhan pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep instrumen evaluasi data kinerja serta menyiapkan bahan pelaksanaan asesmen pegawai, seleksi pelatihan, dan pengisian jabatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun bahan fasilitasi penilaian prestasi kerja (SKP), pengembangan kompetensi, program pelatihan, model evaluasi pelatihan, serta pengembangan karir dan talenta pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep usulan pengangkatan calon pegawai, pengangkatan dalam jabatan, mutasi, layanan cuti, hingga penyelesaian masalah kepegawaian.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun konsep bahan layanan kesejahteraan, penghargaan, pelindungan, serta penegakan integritas, kode etik, dan penjatuhan hukuman disiplin pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun bahan evaluasi pelaksanaan pengelolaan SDM serta menyusun laporan hasil pelaksanaan tugas kepada atasan sebagai bentuk akuntabilitas.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses, mencatat, dan mendistribusikan surat masuk/keluar kepegawaian, menginput data ke aplikasi sistem informasi kepegawaian (SIASN/e-Kinerja), serta memelihara dokumen fisik berkas perorangan pegawai (dosir).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengolah data pemetaan kompetensi menjadi analisis kebutuhan pelatihan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyusun instrumen evaluasi dan petunjuk teknis pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengolah hasil pre-test, post-test, dan evaluasi penyelenggaraan menjadi laporan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pengumpulan Data Informasi Pelaksanaan Anggaran: Mengumpulkan data dan informasi pelaksanaan anggaran belanja yang meliputi ketepatan waktu penyelesaian tagihan penyampaian data kontrak dan tata kelola uang persediaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pelaksanaan Pengujian Transaksi PIPK:  Melakukan pengujian langsung secara substantif terhadap dokumen bukti kas laporan akuntansi serta melengkapi Lembar Kerja Penilaian sesuai prosedur teknis PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pelaksanaan Reviu Penyerapan dan Deviasi RPD: Menelusuri tingkat deviasi Rencana Penarikan Dana bulanan terhadap realisasi penyerapan anggaran per jenis belanja dan menyiapkan draf usulan perbaikan penarikan dana.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Pengukuran Indikator Kinerja Pelaksanaan Anggaran: Menyiapkan data dukung dan menghitung capaian Indikator Kinerja Pelaksanaan Anggaran yang mencakup aspek kualitas perencanaan kualitas implementasi dan kualitas hasil pelaksanaan anggaran.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Identifikasi Kendala dan Kelemahan Prosedur: Mengidentifikasi potensi risiko kelemahan prosedur pelaporan keuangan serta mencatat berbagai isu teknis dan hambatan administratif dalam pelaksanaan anggaran belanja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Penilai PIPK',
      'uraian_tugas' => 'Penyusunan Draf Laporan dan Kertas Kerja:  Membantu penyusunan draf kertas kerja pemeriksaan menyajikan data perkembangan penyerapan anggaran dan merumuskan usulan solusi teknis perbaikan tata kelola kepada Ketua Tim.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Pengembangan SOP: Mengoordinasikan penyusunan draf, reviu, dan pemutakhiran Standar Operasional Prosedur (SOP) Utama dan SOP Administrasi Pemerintahan untuk ditetapkan oleh Kepala BGTK.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Digitalisasi Manajemen: Mengoordinasikan penerapan sistem pemerintahan berbasis elektronik (SPBE), e-office, serta pemenuhan keterbukaan informasi publik.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Pengawasan & Pelaporan: Mengoordinasikan evaluasi efektivitas penerapan SOP/teknologi informasi dan melaporkan hasilnya kepada Ketua Tim ZI WBK dan Kepala BGTK.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Memantau tingkat kehadiran, mengawasi aktivitas harian, serta memberikan bimbingan teknis dan etos kerja kepada peserta magang agar sesuai dengan perjanjian yang disepakati.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Melakukan penilaian kinerja secara berkala dengan mengisi IKU dan evaluasi bulanan, memberikan masukan ke instansi, memverifikasi laporan harian peserta di portal monev, serta memproses tagihan uang saku.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Mentor Magang Kemnaker',
      'uraian_tugas' => 'Menyusun laporan evaluasi akhir komprehensif, merumuskan rekomendasi kelulusan peserta, dan mengoordinasikan proses penerbitan sertifikat pemagangan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199403072025212039' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses dan mengumpulkan dokumen kuitansi atau bukti transaksi riil pengeluaran kegiatan sesuai dengan prosedur untuk tertib administrasi keuangan.',
      'satuan_hasil' => 'Dokumen, Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memverifikasi kelengkapan bukti transaksi dan mengelompokkan dokumen Surat Pertanggungjawaban (SPJ) sesuai dengan jenis akun belanja atau kegiatannya.',
      'satuan_hasil' => 'Berkas SPJ',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mencatat informasi detail dokumen pengeluaran dan mengunggah data keuangan tersebut ke dalam aplikasi SAKTI.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mendistribusikan dokumen SPJ dan kelengkapan pencairan yang sudah diverifikasi kepada pihak terkait (misal: Bendahara atau Pejabat Pembuat Komitmen) sesuai jenisnya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyimpan, menata, dan memelihara fisik dokumen kuitansi/SPJ sesuai prosedur kearsipan agar aman dan mudah ditelusuri saat pemeriksaan (audit).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melayani peminjaman dokumen atau arsip SPJ keuangan untuk keperluan penelaahan anggaran atau pemeriksaan sesuai dengan ketentuan yang berlaku.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membuat laporan rekapitulasi hasil pelaksanaan tugas dukungan administrasi keuangan secara berkala sebagai bentuk akuntabilitas kinerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengelola pendaftaran dan verifikasi berkas peserta.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyiapkan jadwal dan sarana kegiatan, berkoordinasi dengan Tata Usaha. (SK, SPT,Persuratan)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'mengarsipkan dokumen kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.',
      'satuan_hasil' => 'Dokumen SOP',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Layanan/Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'Wakil Sekretaris DWP',
      'uraian_tugas' => 'Mewakili dan mengambil alih tugas Sekretaris apabila yang bersangkutan berhalangan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Wakil Sekretaris DWP',
      'uraian_tugas' => 'Menyiapkan aspek teknis persuratan seperti pencetakan undangan dan pengelolaan daftar hadir/presensi kegiatan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Wakil Sekretaris DWP',
      'uraian_tugas' => 'Mengelola dan melakukan pemutakhiran data pada Buku Induk Anggota DWP secara berkala.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Wakil Sekretaris DWP',
      'uraian_tugas' => 'Membantu Sekretaris dalam penataan kearsipan fisik dan digital (misalnya merapikan folder laporan tiap bidang).',
      'satuan_hasil' => 'Notulen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    27 => 
    array (
      'kode_butir' => 'NP28',
      'kategori' => 'Sekretaris KorPri',
      'uraian_tugas' => 'Melaksanakan pengelolaan tata usaha, administrasi persuratan (surat masuk/keluar), dan kearsipan organisasi KORPRI Balai GTK Provinsi Lampung.',
      'satuan_hasil' => 'Surat',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    28 => 
    array (
      'kode_butir' => 'NP29',
      'kategori' => 'Sekretaris KorPri',
      'uraian_tugas' => 'Menyiapkan bahan dan agenda rapat, menyusun notulensi, serta mendokumentasikan setiap kegiatan atau pertemuan pengurus KORPRI.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    29 => 
    array (
      'kode_butir' => 'NP30',
      'kategori' => 'Sekretaris KorPri',
      'uraian_tugas' => 'Melakukan pendataan dan pemutakhiran (updating) basis data keanggotaan KORPRI serta memfasilitasi kebutuhan administratif anggota.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    30 => 
    array (
      'kode_butir' => 'NP31',
      'kategori' => 'Sekretaris KorPri',
      'uraian_tugas' => 'Membantu Ketua dan Wakil Ketua KORPRI dalam menyusun draf laporan pelaksanaan program kerja dan kegiatan secara berkala.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    31 => 
    array (
      'kode_butir' => 'NP32',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    32 => 
    array (
      'kode_butir' => 'NP33',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198412122025211068' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses, mencatat, dan mengagendakan informasi surat masuk, surat keluar, serta nota dinas pimpinan sesuai dengan prosedur tata naskah dinas untuk ketertiban administrasi.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengelompokkan dan mengklasifikasikan dokumen persuratan sesuai dengan jenis/sifatnya, memindai (scan) menjadi arsip digital, serta mendistribusikan surat/nota dinas kepada unit atau pejabat tujuan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyimpan, menata, dan memelihara dokumen fisik berkas perorangan pegawai (dosir) serta berkas kepegawaian lainnya secara teratur sesuai standar kearsipan agar mudah diakses dan aman.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu pemrosesan administrasi kepegawaian rutin (seperti kelengkapan berkas usul kenaikan pangkat, kenaikan gaji berkala/KGB, layanan cuti, dan mutasi) serta melayani peminjaman berkas/arsip kepegawaian sesuai dengan ketentuan yang berlaku.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membuat laporan hasil pelaksanaan tugas administrasi persuratan dan kepegawaian secara berkala sebagai bentuk pertanggungjawaban dan akuntabilitas kinerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan, baik secara lisan maupun tertulis.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengelola pendaftaran dan verifikasi berkas peserta.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Menyiapkan jadwal dan sarana kegiatan, berkoordinasi dengan Tata Usaha.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Memproses sertifikat dan mengarsipkan dokumen kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Peningkatan Kompetensi',
      'uraian_tugas' => 'Mengumpulkan, memeriksa kelengkapan, dan memverifikasi berkas pertanggungjawaban fasilitator Kelompok Kerja Program PM dan KKA (Siklus 2 s.d. 7).',
      'satuan_hasil' => 'Berkas',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Melaksanakan tata kelola administrasi harian, pembuatan surat undangan, persuratan internal, dan fasilitasi komunikasi operasional kegiatan Pembangunan Zona Integritas.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Mempersiapkan kebutuhan logistik, daftar hadir (presensi), serta menyusun notulensi pada setiap rapat koordinasi atau evaluasi Tim ZI WBK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'ZI Sekretariat',
      'uraian_tugas' => 'Mengumpulkan, menata, melabeli, dan mengarsipkan dokumen bukti dukung (evidence) fisik maupun digital dari masing-masing area perubahan secara terpusat dan sistematis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
  ),
  '198609122010011003' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Analisis Data & Kelayakan Aset. Menganalisis akar penyebab ketidaksesuaian data pencatatan BMN, mengevaluasi tingkat kelayakan aset (termasuk kendaraan dinas dan peralatan kantor), serta menentukan skala prioritas pemeliharaannya.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Perencanaan Kebutuhan & Inventarisasi. Menyusun Rencana Kebutuhan Barang Milik Negara (RKBMN) tahunan dan melaksanakan inventarisasi (opname fisik) aset BMN secara berkala untuk pencocokan data.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penatausahaan & Kodefikasi. Mengoordinasikan penerimaan aset baru, melakukan pencatatan register ke dalam sistem aplikasi (SAKTI/SIMAK BMN), pemberian label kodefikasi, hingga pendistribusian dan penetapan status penggunaan aset ke unit-unit kerja.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeliharaan & Pengamanan Aset. Menyusun jadwal dan mengeksekusi pemeliharaan rutin aset BMN, termasuk pengelolaan pengamanan dokumen dan administrasi kendaraan dinas operasional (seperti perpanjangan pajak/STNK, pemeliharaan fisik mobil, dan perbaikan sarpras).',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penghapusan & Pemindahtanganan. Memproses dokumen usulan pemindahtanganan, pemusnahan, dan penghapusan aset BMN yang telah berstatus rusak berat atau sudah tidak memiliki nilai ekonomis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan BMN. Mengumpulkan data rekapitulasi pemanfaatan aset serta menyusun Laporan Barang Milik Negara secara berkala (bulanan/semesteran/tahunan) kepada atasan langsung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan tugas dinas luar supervisi dan pemantauan kegiatan lapangan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Mengikuti kegiatan pelatihan dan pengembangan kompetensi pegawai.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu menyiapkan instrumen evaluasi, mengolah data hasil pemantauan lapangan, dan menyusun draf laporan analisis hasil pelaksanaan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Melaksanakan monitoring dan evaluasi terhadap program/kegiatan BGTK Lampung, meliputi pemantauan pelaksanaan, pengumpulan dan pengolahan data hasil monitoring, serta penyampaian temuan dan rekomendasi tindak lanjut kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengelola arsip/dokumen evaluasi, mencatat inventarisasi data, dan melayani permintaan data/informasi sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memeriksa kelengkapan dan kesesuaian data serta dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data calon peserta maupun peserta Pendidikan Profesi Guru (PPG) sesuai ketentuan program.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Mengonfirmasi dan memperbaiki data yang tidak sesuai bersama peserta, satuan pendidikan, atau dinas pendidikan, serta menyusun rekapitulasi hasil verval untuk dilaporkan kepada Ketua Tim dan Pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memverifikasi data peserta, memastikan pemenuhan persyaratan administrasi, dan menempatkan (plotting) peserta ke dalam kelas masing-masing.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memfasilitasi dan mendampingi peserta serta fasilitator dalam proses pembelajaran, baik daring maupun tatap muka.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Memantau keaktifan peserta dan perkembangan belajar, serta mengomunikasikan progres atau kendala selama pelatihan kepada fasilitator dan penyelenggara.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menautkan tautan pertemuan sinkronus (Google Meet, Zoom, dan sejenisnya) ke dalam LMS sesuai jadwal pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Membantu peserta atau fasilitator yang mengalami kendala akses LMS, login, maupun pengunggahan tugas.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Data dan Evaluasi',
      'uraian_tugas' => 'Menyusun rekapitulasi kehadiran, progres belajar, dan laporan pelaksanaan pelatihan secara berkala kepada penyelenggara',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Menyusun instrumen dan memetakan area rawan perintangan perubahan budaya kerja/integritas.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Membantu pelaksanaan sosialisasi ZI-WBK, pembuatan media kampanye, dan pendokumentasian kegiatan Agen Perubahan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Mengumpulkan dan mengarsipkan dokumen evidence penentuan anggota tim, rencana aksi, serta laporan budaya kerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'ZI Manajemen Perubahan',
      'uraian_tugas' => 'Membantu pelaksanaan monitoring dan evaluasi pembangunan ZI, menyiapkan data/bukti dukung untuk laporan hasil monev, serta membantu menyusun draf rencana tindak lanjut hasil monev.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Fasilitasi Sarana & Prasarana ULT',
      'uraian_tugas' => 'Pengelolaan Layanan Peminjaman Sarpras: Melayani permohonan dan prosedur peminjaman sarana dan prasarana (gedung, ruang pertemuan, peralatan) BGTK Lampung.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Fasilitasi Sarana & Prasarana ULT',
      'uraian_tugas' => 'Pemeliharaan Fasilitas Fisik ULT: Memastikan kesiapan, kebersihan, serta kelaikan perangkat elektronik, komputer layanan, dan fasilitas ruang tunggu ULT.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199312252025211050' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pemeriksaan Kondisi Gedung dan Fasilitas. Menerima, memeriksa, dan mengecek kondisi fisik sarana prasarana serta kondisi bangunan atau ruangan gedung kantor sesuai prosedur.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Operasional dan Pemeliharaan Harian. Mengatur penggunaan, mengoperasikan, mengondisikan kelengkapan sarana prasarana, serta memelihara dan melakukan perbaikan kerusakan kecil pada fasilitas gedung maupun peralatan kantor untuk kebutuhan operasional harian.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Penyiapan Tata Ruang dan Kebersihan Acara. Menyiapkan tata ruang (layout), menjaga kebersihan, memastikan kenyamanan, serta mengatur kebutuhan untuk pelaksanaan kegiatan rapat dan acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Dukungan Teknis Audio Visual. Menyiapkan dan mengecek kelengkapan teknis audio/visual, peralatan, serta kelengkapan pendukung acara kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelayanan Tamu Instansi. Memberikan layanan pendukung operasional kedinasan kepada tamu instansi serta mendokumentasikan pelaksanaan kegiatan kedinasan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Pelaporan Tugas. Menyusun dan melaporkan hasil pelaksanaan tugas pengelolaan urusan rumah tangga kantor kepada atasan langsung sebagai bentuk pertanggungjawaban.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pengembangan Content & Digitalisasi: Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pelaksanaan Kegiatan Kemitraan: Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Operasional Unit Layanan Terpadu (ULT): Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Dukungan Administrasi & Pelaporan: Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Mendokumentasikan seluruh bukti fisik (evidence) penataan manajemen SDM dan dokumen kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengoordinasikan operasional harian meja layanan ULT, menyusun jadwal piket, dan memantau kelancaran alur pelayanan tatap muka maupun daring.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Menerima tamu/pengunjung, memeriksa kelengkapan syarat berkas permohonan informasi/konsultasi/pengaduan, serta memverifikasi identitas pemohon.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Memberikan jawaban/layanan langsung untuk permohonan informasi umum di meja layanan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Meneruskan permohonan informasi atau konsultasi teknis yang memerlukan penanganan khusus kepada Tim Back Office (Tim Kerja terkait)',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Front Office ULT',
      'uraian_tugas' => 'Mengarahkan dan memberikan pengisian instrumen Survei Kepuasan Masyarakat (SKM) via komputer/Google Form kepada setiap pengunjung sebelum meninggalkan ULT.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199102112025211046' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun rencana kebutuhan peralatan operasional, ATK, serta sarana pendukung pengelolaan persuratan, tata kearsipan digital, dan berkas kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses, mencatat, mengklasifikasikan, dan mendistribusikan surat masuk/keluar serta nota dinas pimpinan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemindaian (scan) dan digitalisasi dokumen naskah dinas, surat-surat resmi, serta arsip kepegawaian ke dalam sistem informasi/arsip digital.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan aspek teknis, format, dan kelengkapan berkas pelaksanaan administrasi kepegawaian rutin (seperti draf pengusulan kenaikan pangkat, pengurusan layanan cuti, Kenaikan Gaji Berkala/KGB, dan dokumen mutasi).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memelihara, merapikan, dan menyimpan dokumen fisik berkas perorangan pegawai (dosir) sesuai prosedur kearsipan kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memelihara dan memastikan kesiapan peralatan operasional persuratan/kepegawaian (mesin pemindai, perangkat input data, penyimpanan arsip) sesuai standar operasional.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan tindakan perbaikan ringan atau penanganan awal (troubleshooting) pada peralatan pendukung operasional yang mengalami gangguan teknis sederhana.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun jadwal penggunaan sarana dan alur agenda layanan persuratan/kepegawaian harian agar berjalan tertib.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mendokumentasikan dan membackup arsip/master data digital persuratan serta layanan kepegawaian.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan berkala hasil pelaksanaan tugas pengelolaan operasional persuratan dan kepegawaian sebagai bentuk pertanggungjawaban dan akuntabilitas kerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan, baik secara lisan maupun tertulis.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memproses dan mengajukan permohonan Tanda Tangan Elektronik (TTE) surat dinas serta dokumen kepegawaian.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan, membuat, dan mendistribusikan surat undangan narasumber serta fasilitator kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan dan membuat draf Surat Perintah Tugas (SPT) pegawai untuk pelaksanaan kegiatan kedinasan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pengarsipan dan penataan dokumen kepegawaian serta persuratan dinas.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan kelengkapan berkas dan administrasi pengusulan tanda kehormatan Satyalancana Karya Satya pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu pengelolaan administrasi dan pencatatan Barang Milik Negara (BMN).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pengembangan Content & Digitalisasi: Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pelaksanaan Kegiatan Kemitraan: Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Operasional Unit Layanan Terpadu (ULT): Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Dukungan Administrasi & Pelaporan: Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan draf SOP dari tiap unit, menyelaraskan peta proses bisnis, dan melakukan pengkodean dokumen SOP.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengelola pemutakhiran keterbukaan informasi publik dan pengarsipan tata laksana secara elektronik.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    23 => 
    array (
      'kode_butir' => 'NP24',
      'kategori' => 'ZI Tata Laksana',
      'uraian_tugas' => 'Mengumpulkan berkas evidence peta proses bisnis, SOP, dan bukti implementasi sistem e-office.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    24 => 
    array (
      'kode_butir' => 'NP25',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    25 => 
    array (
      'kode_butir' => 'NP26',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Program Pemenuhan Kualifikasi Akademik (PKA) S1/D4 bagi Guru.',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    26 => 
    array (
      'kode_butir' => 'NP27',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan tugas pengemudian kendaraan dinas operasional dalam rangka kegiatan kedinasan.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199201152022032012' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan instrumen serta mengumpulkan data dan informasi berupa kuitansi, bukti transaksi riil, pengajuan belanja pegawai, dan dokumen SPJ pengeluaran kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Memverifikasi dan mengonfirmasi kelengkapan, keabsahan, serta kebenaran data pada dokumen kuitansi/SPJ sebelum diproses lebih lanjut.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginput dan memutakhirkan data keuangan (belanja pegawai, setoran pajak, kuitansi pengeluaran) ke dalam aplikasi SAKTI sesuai format pengolahan data.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Mengolah dan merekapitulasi data transaksi keuangan riil sebagai bahan informasi untuk penyusunan pembukuan Buku Kas Umum (BKU) dan LPJ Bendahara.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyimpan data dan dokumen SPJ sesuai jenisnya, serta melakukan pemeliharaan dasar akses aplikasi keuangan (SAKTI) dan keamanan jaringan komputer yang digunakan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan bahan penyajian data keuangan, serta memberikan layanan permintaan data/informasi pencairan anggaran (SPJ/BKU) sesuai prosedur.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan rekapitulasi hasil pelaksanaan tugas pengolahan data keuangan SPJ sebagai bahan pertanggungjawaban kepada atasan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pengembangan Content & Digitalisasi: Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pelaksanaan Kegiatan Kemitraan: Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Operasional Unit Layanan Terpadu (ULT): Melayani permohonan informasi, peminjaman sarana/prasarana, penerimaan tamu/pengunjung, serta mencatat dan meneruskan konsultasi/pengaduan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Menyusun RAB, menginformasikan kebutuhan kepada pihak terkait (Kerja sama) Membuat KKS, mengecek kembali SPJ kegiatan, melakukan pembayaran kegiatan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pengumpulan & Inventarisasi Dokumen: Mengumpulkan dokumen pelaporan keuangan (SPJ, SPM, DIPA, Laporan Operasional, Neraca, dll.) yang diperlukan oleh Tim Penilai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Pendokumentasian & Kearsipan Digital: Mengarsip, memindai (scan), serta mengunggah/menginput kelengkapan berkas fisik dan digital ke dalam sistem/situs penilaian PIPK.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Dukungan Persuratan & Notulensi: Membuat undangan rapat, mencatat notulensi pembahasan penilaian PIPK, serta mengelola daftar hadir dan kelengkapan persuratan',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'Tim Administrasi PIPK',
      'uraian_tugas' => 'Penyusunan Draf Lampiran Laporan: Menyiapkan rekapitulasi data pendukung, pencetakan kertas kerja, serta perapihan fisik jilid Laporan Akhir PIPK BGTK Lampung.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Membantu penyiapan bahan Rencana Strategis (Renstra), Perjanjian Kinerja (PK), dan pohon kinerja.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Melakukan kompilasi data capaian IKU, pencocokan realisasi anggaran, dan penyusunan draf LAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'ZI Akuntabilitas',
      'uraian_tugas' => 'Menyusun dan mengarsipkan dokumen evidence rapat penetapan kinerja dan dokumen SAKIP.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'BPP (Keuangan)',
      'uraian_tugas' => 'Menerima dan menatausahakan UP/TUP dari Bendahara Pengeluaran.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    19 => 
    array (
      'kode_butir' => 'NP20',
      'kategori' => 'BPP (Keuangan)',
      'uraian_tugas' => 'Melakukan pengujian dan pembayaran atas tagihan yang bersumber dari UP/TUP.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    20 => 
    array (
      'kode_butir' => 'NP21',
      'kategori' => 'BPP (Keuangan)',
      'uraian_tugas' => 'Melakukan pemotongan/penyetoran pajak dan menyerahkan Surat Setoran Pajak (SSP).',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    21 => 
    array (
      'kode_butir' => 'NP22',
      'kategori' => 'BPP (Keuangan)',
      'uraian_tugas' => 'Menyusun LPJ keuangan, menyerahkan dokumen pertanggungjawaban, dan membuat Daftar Rincian Permintaan Pembayaran (DRPP).',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    22 => 
    array (
      'kode_butir' => 'NP23',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Berkas Peserta',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
  ),
  '199306302025211048' => 
  array (
    0 => 
    array (
      'kode_butir' => 'NP01',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan aspek teknis, sarana operasional, kelengkapan administrasi, dan jadwal pelaksanaan pengumpulan data Training Need Analysis (TNA) serta penyelenggaraan diklat, bimtek, atau pelatihan pegawai.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    1 => 
    array (
      'kode_butir' => 'NP02',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun draf kelengkapan dokumen pengusulan peserta diklat/bimtek, memfasilitasi kebutuhan teknis selama pelatihan, serta mendokumentasikan rekapitulasi data alumni dan pemantauan pasca-pelatihan.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    2 => 
    array (
      'kode_butir' => 'NP03',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyiapkan lembar kerja, format teknis, dan mengumpulkan draf dokumen perencanaan, pemantauan, serta penilaian Sasaran Kinerja Pegawai (SKP) berkala.',
      'satuan_hasil' => 'Dokumen (52 pegawai)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    3 => 
    array (
      'kode_butir' => 'NP04',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Membantu memproses, merekap, dan mengarsipkan dokumen pendukung capaian kinerja pegawai agar tertib administrasi.',
      'satuan_hasil' => 'Dokumen (52 pegawai)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    4 => 
    array (
      'kode_butir' => 'NP05',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menginput, memperbarui (update), dan mengunggah data kepegawaian, sertifikat diklat, dokumen SKP, serta data disiplin dan penghargaan ke dalam aplikasi sistem informasi kepegawaian (SIMPEG, SIASN, atau database internal).',
      'satuan_hasil' => 'Dokumen (52 pegawai)',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    5 => 
    array (
      'kode_butir' => 'NP06',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melakukan pemindaian (scan) dan digitalisasi dokumen fisik terkait pengembangan SDM, kinerja, serta penghargaan pegawai ke dalam arsip digital.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    6 => 
    array (
      'kode_butir' => 'NP07',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun rencana kebutuhan, memelihara, serta menyiapkan peralatan operasional dan media pendukung (seperti ruang/sistem ujian online, media presentasi, dan perangkat pengolahan data SDM) sesuai prosedur.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    7 => 
    array (
      'kode_butir' => 'NP08',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun jadwal penggunaan fasilitas dan layanan operasional pengembangan SDM agar kegiatan berjalan lancar.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    8 => 
    array (
      'kode_butir' => 'NP09',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Menyusun laporan hasil pelaksanaan tugas pengelolaan operasional pengembangan SDM dan manajemen kinerja secara berkala sebagai bentuk pertanggungjawaban dan akuntabilitas kerja.',
      'satuan_hasil' => '',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    9 => 
    array (
      'kode_butir' => 'NP10',
      'kategori' => 'Tugas Utama',
      'uraian_tugas' => 'Melaksanakan tugas kedinasan lain yang diberikan oleh pimpinan, baik secara lisan maupun tertulis.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    10 => 
    array (
      'kode_butir' => 'NP11',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pengembangan Content & Digitalisasi: Melakukan digitalisasi konten video/audio, merancang materi publikasi (grafis/video), dan memutakhirkan konten di media sosial atau website lembaga.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    11 => 
    array (
      'kode_butir' => 'NP12',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Pelaksanaan Kegiatan Kemitraan: Menyusun draf naskah kerja sama (MoU/PKS), menyiapkan kelengkapan acara/audiensi kemitraan, dan mendokumentasikan kegiatan kerja sama.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    12 => 
    array (
      'kode_butir' => 'NP13',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'hari guru nasional , mulai dari seleksi administrasi , Pengiriman kepusaat dll',
      'satuan_hasil' => 'Kegiatan / Berkas Seleksi',
      'hint' => '',
      'is_berkas' => true,
      'default_norma_menit' => 0.0,
    ),
    13 => 
    array (
      'kode_butir' => 'NP14',
      'kategori' => 'Tim Kemitraan',
      'uraian_tugas' => 'Dukungan Administrasi & Pelaporan: Menghimpun data tanggapan masyarakat, mencatat agenda kerja sama, serta membuat draf laporan pelaksanaan kegiatan publikasi dan kemitraan.',
      'satuan_hasil' => 'Laporan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    14 => 
    array (
      'kode_butir' => 'NP15',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Menghimpun data rekapitulasi Sasaran Kinerja Pegawai (SKP), kehadiran, dan data diklat pegawai.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    15 => 
    array (
      'kode_butir' => 'NP16',
      'kategori' => 'ZI Manajemen SDM',
      'uraian_tugas' => 'Membantu penyusunan draf peta jabatan, rekapitulasi penilaian kinerja, dan berkas usulan disiplin/penghargaan.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    16 => 
    array (
      'kode_butir' => 'NP17',
      'kategori' => 'Operator Maganghub',
      'uraian_tugas' => 'Mengusulkan kebutuhan peserta magang, mengelola proses pendaftaran pada portal MagangHub, serta mengoordinasikan dan memantau peran mentor bagi peserta magang.',
      'satuan_hasil' => 'Kegiatan',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    17 => 
    array (
      'kode_butir' => 'NP18',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Melaksanakan verifikasi dan validasi kelengkapan serta kesesuaian data dan dokumen persyaratan peserta Uji Kompetensi Kenaikan Jenjang Jabatan Guru (UKKJ JF Guru).',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
    18 => 
    array (
      'kode_butir' => 'NP19',
      'kategori' => 'Tugas Tambahan',
      'uraian_tugas' => 'Memverifikasi dan memvalidasi data guru yang belum memenuhi kualifikasi akademik S1/D4 (Program PKA), termasuk kesesuaian data dengan sistem dan dokumen pendukung.',
      'satuan_hasil' => 'Dokumen',
      'hint' => '',
      'is_berkas' => false,
      'default_norma_menit' => 0.0,
    ),
  ),
);
        }

        return $templates[$nip] ?? [];
    }
}

if (! function_exists('getAbkNonPtpExtraTemplates')) {
    /**
     * Pilihan cepat uraian tugas tambahan untuk modal Tambah Uraian Tugas Lainnya pada Non-PTP.
     *
     * @return list<array{label: string, kategori: string, uraian_tugas: string, satuan_hasil: string}>
     */
    function getAbkNonPtpExtraTemplates(): array
    {
        return [
            [
                'label'        => 'Panitia / Pelaksana Kegiatan SPT Internal',
                'kategori'     => 'Tugas Tambahan',
                'uraian_tugas' => 'Melaksanakan penyiapan administrasi, fasilitasi teknis, dan pelaporan sebagai panitia/petugas kegiatan sesuai Surat Perintah Tugas (SPT).',
                'satuan_hasil' => 'Kegiatan / Laporan',
            ],
            [
                'label'        => 'Mentor Magang Kemnaker — Bimbingan & Evaluasi',
                'kategori'     => 'Mentor Magang Kemnaker',
                'uraian_tugas' => 'Memantau kehadiran, memberikan bimbingan teknis harian, dan menyusun evaluasi berkala peserta magang Kemnaker.',
                'satuan_hasil' => 'Kegiatan / Dokumen Evaluasi',
            ],
            [
                'label'        => 'Tim Anti Gratifikasi — Helpdesk, Pendampingan & Laporan',
                'kategori'     => 'Anggota Tim Anti Gratifikasi',
                'uraian_tugas' => 'Melaksanakan layanan konsultasi pengendalian gratifikasi, pendampingan pimpinan, dan penyusunan laporan berkala.',
                'satuan_hasil' => 'Laporan / Kegiatan',
            ],
            [
                'label'        => 'Zona Integritas (ZI WBK) — Penyiapan Evidence Pokja',
                'kategori'     => 'ZI WBK',
                'uraian_tugas' => 'Menyiapkan dokumen pendukung (evidence), rapat koordinasi pokja, dan pemutakhiran data dukung pembangunan Zona Integritas menuju WBK.',
                'satuan_hasil' => 'Dokumen / Evidence',
            ],
            [
                'label'        => 'Pengurus KORPRI / Dharma Wanita Persatuan (DWP)',
                'kategori'     => 'Tugas Tambahan',
                'uraian_tugas' => 'Mengelola administrasi, koordinasi kegiatan rutin, atau pelaporan organisasi KORPRI / Dharma Wanita Persatuan (DWP).',
                'satuan_hasil' => 'Kegiatan / Laporan',
            ],
            [
                'label'        => 'Tugas Kedinasan Tambahan Lainnya',
                'kategori'     => 'Tugas Tambahan',
                'uraian_tugas' => '',
                'satuan_hasil' => 'Kegiatan / Dokumen',
            ],
        ];
    }
}