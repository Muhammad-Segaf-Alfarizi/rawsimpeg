-- =====================================================================================
-- SCRIPT PENYESUAIAN DATA KEGIATAN & PENUGASAN SDM (KODE 10 s.d. KODE 37)
-- Berdasarkan Pencocokan Dokumen Resmi SPT & SK BGTK Provinsi Lampung Tahun 2026
-- Aman dijalankan berulang (Idempotent) & kompatibel penuh dengan MySQL / MariaDB
-- =====================================================================================

START TRANSACTION;

-- -------------------------------------------------------------------------------------
-- 1. KODE 10 : Pendampingan OJT Matgem
--    Ubah durasi & lokus 2 Fasilitator BGTK menjadi 31 Juli - 1 Agustus 2026 (2 hari)
-- -------------------------------------------------------------------------------------
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET
    ps.`kab_kota_lokus`        = 'Pesawaran',
    ps.`detail_lokus`          = 'PAUD - Pesawaran (TK Husnul Khotimah)',
    ps.`tanggal_mulai_tugas`   = '2026-07-31',
    ps.`tanggal_selesai_tugas` = '2026-08-01',
    ps.`jumlah_hari`           = 2
WHERE k.`kode_kegiatan` = '10'
  AND ps.`nip` = '197112072001122001'; -- Tentrem Desilowati, M.Pd.

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET
    ps.`kab_kota_lokus`        = 'Tanggamus',
    ps.`detail_lokus`          = 'SD - Tanggamus (SDN 2 Banding Agung)',
    ps.`tanggal_mulai_tugas`   = '2026-07-31',
    ps.`tanggal_selesai_tugas` = '2026-08-01',
    ps.`jumlah_hari`           = 2
WHERE k.`kode_kegiatan` = '10'
  AND ps.`nip` = '197506132002121002'; -- Yudi Setiadi, S.T., M.Pd.


-- -------------------------------------------------------------------------------------
-- 2. KODE 12 : TOT FKK PM KKA (11 KELAS) TAHAP 1
--    Tambahkan +1 Fasilitator BGTK: Kamil, S.S., M.Pd. (17 - 20 Juli 2026, 4 hari)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Fasil BGTK: 1 | Hotel Kutilang (Panitia: 4, Peserta: 39) | Hotel Mor Living (Panitia: 5, Peserta: 48)'
WHERE `kode_kegiatan` = '12';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '12'
  AND ps.`nip` = '197106012001121002';

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`,
    '197106012001121002',
    'Kamil, S.S., M.Pd.',
    'Fasilitator BGTK (KS Dikdas)',
    'Fasilitator',
    'Kota Bandar Lampung',
    'Hotel Kutilang',
    'NON_ZONA',
    '',
    '2026-07-17',
    '2026-07-20',
    4
FROM `kegiatan` k
WHERE k.`kode_kegiatan` = '12'
LIMIT 1;


-- -------------------------------------------------------------------------------------
-- 3. KODE 14 : Pelatihan Kepala Sekolah dan Pengawas SEKOLAH MODEL (81 Peserta)
--    Tambahkan +2 Fasilitator BGTK: Nasib Wasito & Ferismayanti (26 - 29 Juli 2026, 4h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Fasil : 9 (2 BGTK) | Panitia : 8 | Peserta : 81'
WHERE `kode_kegiatan` = '14';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '14'
  AND ps.`nip` IN ('198407072019021003', '197001182003122001');

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Fasilitator',
    'Kota Bandar Lampung', 'Sultan Luxe Hotel', 'NON_ZONA', '',
    '2026-07-26', '2026-07-29', 4
FROM `kegiatan` k
CROSS JOIN (
    SELECT '198407072019021003' AS `nip`, 'Nasib Wasito, S.E., M.Pd' AS `nama_pegawai`, 'Fasilitator BGTK (SD)' AS `peran_detail`
    UNION ALL
    SELECT '197001182003122001',          'Ferismayanti, M.Pd.',                        'Fasilitator BGTK (KS)'
) v
WHERE k.`kode_kegiatan` = '14';


-- -------------------------------------------------------------------------------------
-- 4. KODE 16 : Pemantauan UKKJ Tahap 1
--    Ubah durasi 18 SDM (Baris No. 1-19 SPT) menjadi 22 - 23 Juli 2026 (2 hari)
-- -------------------------------------------------------------------------------------
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET
    ps.`tanggal_mulai_tugas`   = '2026-07-22',
    ps.`tanggal_selesai_tugas` = '2026-07-23',
    ps.`jumlah_hari`           = 2
WHERE k.`kode_kegiatan` = '16'
  AND ps.`nip` IN (
      '198404092008011005', -- 1. Hendra Apriawan, S.T. (Kota Metro)
      '199201152022032012', -- 2. Anisa Nurul Fadilla, A.Md. (Kota Metro)
      '197202232005011001', -- 3. Dr. Agus Supriyanto, S.T., M.T. (Bandar Lampung)
      '196904232008012011', -- 4. Suyatmi, S.Pd. (Bandar Lampung)
      '196807161994032002', -- 5. Nuryulinda, S.E., M.Pd. (Bandar Lampung)
      '198512022025211038', -- 6. Ashar (Bandar Lampung)
      '197001182003122001', -- 7. Ferismayanti, M.Pd. (Bandar Lampung)
      '199312252025211050', -- 8. Sukri (Bandar Lampung)
      '197112072001122001', -- 9. Tentrem Desilowati, M.Pd. (Bandar Lampung)
      '199901062025212027', -- 10. Raisha Makhlida Ramadhanty (Bandar Lampung)
      '198107172003122002', -- 11. Diana Sari Dj., S.Si., M.T (Bandar Lampung)
      '198005042002122001', -- 12. Erma Listiana, M.T (Bandar Lampung)
      '197507062002122002', -- 13. Cecilia Yuliana, S.E., M.M (Pringsewu)
      '198812262019022008', -- 15. Destri Melyanda, M.I.Kom (Pesawaran)
      '199512312019022004', -- 16. Nur Indah Sari, S.I.Kom (Pesawaran)
      '199605072025061003', -- 17. Muhammad Irfan Fakhri, S.IP. (Lampung Barat)
      '199306302025211048', -- 18. M. Fadhillah Irba (Lampung Barat)
      '198412122025211068'  -- 19. Darmanto (Lampung Barat)
  );


-- -------------------------------------------------------------------------------------
-- 5. KODE 18 : BIMTEK STEM
--    Tambahkan +1 Fasilitator BGTK: Diana Sari Dj., S.Si., M.T (19 - 22 Okt 2026, 4h)
-- -------------------------------------------------------------------------------------
DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '18'
  AND ps.`nip` = '198107172003122002';

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`,
    '198107172003122002',
    'Diana Sari Dj., S.Si., M.T',
    'Fasilitator BGTK',
    'Fasilitator',
    'Kota Bandar Lampung',
    'Hotel Kyriad',
    'NON_ZONA',
    '',
    '2026-10-19',
    '2026-10-22',
    4
FROM `kegiatan` k
WHERE k.`kode_kegiatan` = '18'
LIMIT 1;


-- -------------------------------------------------------------------------------------
-- 6. KODE 22 & KODE 24 : Perbaikan Kosmetik Keterangan Kuota & Detail Sekolah
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = '48 Orang'
WHERE `kode_kegiatan` = '22';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`detail_lokus` = 'SMP Negeri 2 Menggala'
WHERE k.`kode_kegiatan` = '24';


-- -------------------------------------------------------------------------------------
-- 7. KODE 25 : Festival Kreasi
--    Ubah tanggal kegiatan & tugas 15 SDM menjadi 31 Agustus - 3 September 2026 (4h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET
    `tanggal_mulai`        = '2026-08-31',
    `tanggal_selesai`      = '2026-09-03',
    `rentang_tanggal_teks` = '31 Agustus - 3 September 2026'
WHERE `kode_kegiatan` = '25';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET
    ps.`tanggal_mulai_tugas`   = '2026-08-31',
    ps.`tanggal_selesai_tugas` = '2026-09-03',
    ps.`jumlah_hari`           = 4,
    ps.`detail_lokus`          = 'GOR Aji Saka Lampung Barat'
WHERE k.`kode_kegiatan` = '25';


-- -------------------------------------------------------------------------------------
-- 8. KODE 26 : Diklat BCKS APBD TUBA
--    Tambahkan +2 Fasilitator BGTK: Cecilia Yuliana & Wiwi Fitriyani (22-31 Ags, 10h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Fasil : 2 | Panitia : 4'
WHERE `kode_kegiatan` = '26';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '26'
  AND ps.`nip` IN ('197507062002122002', '197509142005012001');

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, 'Fasilitator BGTK', 'Fasilitator',
    'Kota Bandar Lampung', 'BGTK Lampung', 'NON_ZONA', '',
    '2026-08-22', '2026-08-31', 10
FROM `kegiatan` k
CROSS JOIN (
    SELECT '197507062002122002' AS `nip`, 'Cecilia Yuliana, S.E., M.M'    AS `nama_pegawai`
    UNION ALL
    SELECT '197509142005012001',          'Wiwi Fitriyani, S.Psi., M.Pd.'
) v
WHERE k.`kode_kegiatan` = '26';


-- -------------------------------------------------------------------------------------
-- 9. KODE 27 : Diklat BCKS APBN
--    Tambahkan +1 Fasilitator BGTK: Tri Wibawanto (29 Ags - 7 Sep 2026, 10 hari)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Fasil : 6 (1 BGTK) | Panitia : 10 (8 BGTK)'
WHERE `kode_kegiatan` = '27';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Kota Bandar Lampung'
WHERE k.`kode_kegiatan` = '27';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '27'
  AND ps.`nip` = '197707042003121003';

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`,
    '197707042003121003',
    'Tri Wibawanto, S.Si., M.Si',
    'Fasilitator BGTK (Kelas 1)',
    'Fasilitator',
    'Kota Bandar Lampung',
    'BPMP Provinsi Lampung',
    'NON_ZONA',
    '',
    '2026-08-29',
    '2026-09-07',
    10
FROM `kegiatan` k
WHERE k.`kode_kegiatan` = '27'
LIMIT 1;


-- -------------------------------------------------------------------------------------
-- 10. KODE 28 : Penyusunan desain modul (kerangka modul/sistematika, silabus)
--     Tambahkan +17 PTP BGTK Tim Pengembang Modul (27 - 29 September 2026, 3 hari)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Panitia : 4 Orang | Tim Pengembang (Peserta PTP) : 17 Orang'
WHERE `kode_kegiatan` = '28';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '28'
  AND ps.`nip` IN (
      '197112072001122001','197707042003121003','197506132002121002','197701112003122002',
      '197001182003122001','197508172005012001','198101012003121003','198107172003122002',
      '197106012001121002','197509142005012001','198003052008011012','198005042002122001',
      '199512312019022004','197507062002122002','198407072019021003','198412302019022005',
      '198812262019022008'
  );

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Peserta Hotel',
    'Kota Bandar Lampung', 'BKKBN', 'NON_ZONA', '',
    '2026-09-27', '2026-09-29', 3
FROM `kegiatan` k
CROSS JOIN (
    SELECT '197112072001122001' AS `nip`, 'Tentrem Desilowati, M.Pd.'          AS `nama_pegawai`, 'Tim Pengembang (Matematika)'     AS `peran_detail` UNION ALL
    SELECT '197707042003121003',          'Tri Wibawanto, S.Si., M.Si',         'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197506132002121002',          'Yudi Setiadi, S.T., M.Pd.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197701112003122002',          'Nurningsih, S.T., M.Stat.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197001182003122001',          'Ferismayanti, M.Pd.',                'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197508172005012001',          'Emilia Zulaiha Zahara, S.Si., M.M',  'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198101012003121003',          'Dr. Agung Sedayu, S.Si., M.T.',      'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198107172003122002',          'Diana Sari Dj., S.Si., M.T',         'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197106012001121002',          'Kamil, S.S., M.Pd.',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '197509142005012001',          'Wiwi Fitriyani, S.Psi., M.Pd.',      'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198003052008011012',          'Tommy Marsan, S.Kom., M.I.P.',       'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198005042002122001',          'Erma Listiana, M.T',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '199512312019022004',          'Nur Indah Sari, S.I.Kom',            'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '197507062002122002',          'Cecilia Yuliana, S.E., M.M',         'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198407072019021003',          'Nasib Wasito, S.E., M.Pd',           'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198412302019022005',          'Lilis Setya Rini, S.Kom, M.T.I.',    'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198812262019022008',          'Destri Melyanda, M.I.Kom',           'Tim Pengembang (Ekonomi)'
) v
WHERE k.`kode_kegiatan` = '28';


-- -------------------------------------------------------------------------------------
-- 11. KODE 29 : Penyusunan draf modul
--     Tambahkan +18 PTP BGTK Tim Pengembang Modul (14 - 16 Oktober 2026, 3 hari)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Panitia : 4 Orang | Tim Pengembang (Peserta PTP) : 18 Orang'
WHERE `kode_kegiatan` = '29';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '29'
  AND ps.`nip` IN (
      '197112072001122001','197707042003121003','197506132002121002','197701112003122002',
      '197001182003122001','197508172005012001','198101012003121003','198107172003122002',
      '197106012001121002','197509142005012001','198003052008011012','198005042002122001',
      '199512312019022004','196807161994032002','197507062002122002','198407072019021003',
      '198412302019022005','198812262019022008'
  );

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Peserta Hotel',
    'Kota Bandar Lampung', 'Hotel Fave', 'NON_ZONA', '',
    '2026-10-14', '2026-10-16', 3
FROM `kegiatan` k
CROSS JOIN (
    SELECT '197112072001122001' AS `nip`, 'Tentrem Desilowati, M.Pd.'          AS `nama_pegawai`, 'Tim Pengembang (Matematika)'     AS `peran_detail` UNION ALL
    SELECT '197707042003121003',          'Tri Wibawanto, S.Si., M.Si',         'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197506132002121002',          'Yudi Setiadi, S.T., M.Pd.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197701112003122002',          'Nurningsih, S.T., M.Stat.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197001182003122001',          'Ferismayanti, M.Pd.',                'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197508172005012001',          'Emilia Zulaiha Zahara, S.Si., M.M',  'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198101012003121003',          'Dr. Agung Sedayu, S.Si., M.T.',      'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198107172003122002',          'Diana Sari Dj., S.Si., M.T',         'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197106012001121002',          'Kamil, S.S., M.Pd.',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '197509142005012001',          'Wiwi Fitriyani, S.Psi., M.Pd.',      'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198003052008011012',          'Tommy Marsan, S.Kom., M.I.P.',       'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198005042002122001',          'Erma Listiana, M.T',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '199512312019022004',          'Nur Indah Sari, S.I.Kom',            'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '196807161994032002',          'Nuryulinda, S.E., M.Pd.',            'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '197507062002122002',          'Cecilia Yuliana, S.E., M.M',         'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198407072019021003',          'Nasib Wasito, S.E., M.Pd',           'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198412302019022005',          'Lilis Setya Rini, S.Kom, M.T.I.',    'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198812262019022008',          'Destri Melyanda, M.I.Kom',           'Tim Pengembang (Ekonomi)'
) v
WHERE k.`kode_kegiatan` = '29';


-- -------------------------------------------------------------------------------------
-- 12. KODE 30 : Uji keterbacaan Modul
--     Perjelas lokasi Aula BKKBN + Tambahkan +18 PTP BGTK (31 Okt - 2 Nov 2026, 3h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET
    `kuota_keterangan` = 'Panitia : 4 Orang | Tim Pengembang (Peserta PTP) : 18 Orang',
    `tempat_lokus`     = 'BKKBN'
WHERE `kode_kegiatan` = '30';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`detail_lokus` = 'Aula BKKBN'
WHERE k.`kode_kegiatan` = '30';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '30'
  AND ps.`nip` IN (
      '197112072001122001','197707042003121003','197506132002121002','197701112003122002',
      '197001182003122001','197508172005012001','198101012003121003','198107172003122002',
      '197106012001121002','197509142005012001','198003052008011012','198005042002122001',
      '199512312019022004','196807161994032002','197507062002122002','198407072019021003',
      '198412302019022005','198812262019022008'
  );

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Peserta Hotel',
    'Kota Bandar Lampung', 'Aula BKKBN', 'NON_ZONA', '',
    '2026-10-31', '2026-11-02', 3
FROM `kegiatan` k
CROSS JOIN (
    SELECT '197112072001122001' AS `nip`, 'Tentrem Desilowati, M.Pd.'          AS `nama_pegawai`, 'Tim Pengembang (Matematika)'     AS `peran_detail` UNION ALL
    SELECT '197707042003121003',          'Tri Wibawanto, S.Si., M.Si',         'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197506132002121002',          'Yudi Setiadi, S.T., M.Pd.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197701112003122002',          'Nurningsih, S.T., M.Stat.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197001182003122001',          'Ferismayanti, M.Pd.',                'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197508172005012001',          'Emilia Zulaiha Zahara, S.Si., M.M',  'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198101012003121003',          'Dr. Agung Sedayu, S.Si., M.T.',      'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198107172003122002',          'Diana Sari Dj., S.Si., M.T',         'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197106012001121002',          'Kamil, S.S., M.Pd.',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '197509142005012001',          'Wiwi Fitriyani, S.Psi., M.Pd.',      'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198003052008011012',          'Tommy Marsan, S.Kom., M.I.P.',       'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198005042002122001',          'Erma Listiana, M.T',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '199512312019022004',          'Nur Indah Sari, S.I.Kom',            'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '196807161994032002',          'Nuryulinda, S.E., M.Pd.',            'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '197507062002122002',          'Cecilia Yuliana, S.E., M.M',         'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198407072019021003',          'Nasib Wasito, S.E., M.Pd',           'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198412302019022005',          'Lilis Setya Rini, S.Kom, M.T.I.',    'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198812262019022008',          'Destri Melyanda, M.I.Kom',           'Tim Pengembang (Ekonomi)'
) v
WHERE k.`kode_kegiatan` = '30';


-- -------------------------------------------------------------------------------------
-- 13. KODE 31 : Finalisasi dan penyusunan bahan tayang
--     Perjelas lokasi Hotel Horison + Tambahkan +18 PTP BGTK (8 - 10 Nov 2026, 3h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET
    `kuota_keterangan` = 'Panitia : 4 Orang | Tim Pengembang (Peserta PTP) : 18 Orang',
    `tempat_lokus`     = 'HOTEL HORISON'
WHERE `kode_kegiatan` = '31';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`detail_lokus` = 'Hotel Horison Lampung'
WHERE k.`kode_kegiatan` = '31';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '31'
  AND ps.`nip` IN (
      '197112072001122001','197707042003121003','197506132002121002','197701112003122002',
      '197001182003122001','197508172005012001','198101012003121003','198107172003122002',
      '197106012001121002','197509142005012001','198003052008011012','198005042002122001',
      '199512312019022004','196807161994032002','197507062002122002','198407072019021003',
      '198412302019022005','198812262019022008'
  );

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Peserta Hotel',
    'Kota Bandar Lampung', 'Hotel Horison Lampung', 'NON_ZONA', '',
    '2026-11-08', '2026-11-10', 3
FROM `kegiatan` k
CROSS JOIN (
    SELECT '197112072001122001' AS `nip`, 'Tentrem Desilowati, M.Pd.'          AS `nama_pegawai`, 'Tim Pengembang (Matematika)'     AS `peran_detail` UNION ALL
    SELECT '197707042003121003',          'Tri Wibawanto, S.Si., M.Si',         'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197506132002121002',          'Yudi Setiadi, S.T., M.Pd.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197701112003122002',          'Nurningsih, S.T., M.Stat.',          'Tim Pengembang (Matematika)'     UNION ALL
    SELECT '197001182003122001',          'Ferismayanti, M.Pd.',                'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197508172005012001',          'Emilia Zulaiha Zahara, S.Si., M.M',  'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198101012003121003',          'Dr. Agung Sedayu, S.Si., M.T.',      'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '198107172003122002',          'Diana Sari Dj., S.Si., M.T',         'Tim Pengembang (Fisika)'         UNION ALL
    SELECT '197106012001121002',          'Kamil, S.S., M.Pd.',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '197509142005012001',          'Wiwi Fitriyani, S.Psi., M.Pd.',      'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198003052008011012',          'Tommy Marsan, S.Kom., M.I.P.',       'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '198005042002122001',          'Erma Listiana, M.T',                 'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '199512312019022004',          'Nur Indah Sari, S.I.Kom',            'Tim Pengembang (Bahasa Inggris)' UNION ALL
    SELECT '196807161994032002',          'Nuryulinda, S.E., M.Pd.',            'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '197507062002122002',          'Cecilia Yuliana, S.E., M.M',         'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198407072019021003',          'Nasib Wasito, S.E., M.Pd',           'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198412302019022005',          'Lilis Setya Rini, S.Kom, M.T.I.',    'Tim Pengembang (Ekonomi)'        UNION ALL
    SELECT '198812262019022008',          'Destri Melyanda, M.I.Kom',           'Tim Pengembang (Ekonomi)'
) v
WHERE k.`kode_kegiatan` = '31';


-- -------------------------------------------------------------------------------------
-- 14. KODE 32 : Pelatihan Tendik 2026
--     Tambahkan +2 Fasilitator BGTK: Tommy Marsan & Andi Priyantoko (20-23 Okt, 4h)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Fasil : 4 (2 BGTK) | Panitia : 6 | Peserta : 60'
WHERE `kode_kegiatan` = '32';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '32'
  AND ps.`nip` IN ('198003052008011012', '198704272011011005');

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, 'Fasilitator BGTK', 'Fasilitator',
    'Kota Bandar Lampung', 'BKKBN', 'NON_ZONA', '',
    '2026-10-20', '2026-10-23', 4
FROM `kegiatan` k
CROSS JOIN (
    SELECT '198003052008011012' AS `nip`, 'Tommy Marsan, S.Kom., M.I.P.' AS `nama_pegawai`
    UNION ALL
    SELECT '198704272011011005',          'Andi Priyantoko, S.Pd., M.M.'
) v
WHERE k.`kode_kegiatan` = '32';


-- -------------------------------------------------------------------------------------
-- 15. KODE 33 : HGN : SELEKSI SUBSTANSI
--     Tambahkan +4 SDM Manajemen/PIC Bagian B SPT (29 Okt - 1 Nov 2026, 4 hari)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `kuota_keterangan` = 'Manajemen : 4 | Panitia : 16'
WHERE `kode_kegiatan` = '33';

DELETE ps FROM `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
WHERE k.`kode_kegiatan` = '33'
  AND ps.`nip` IN (
      '198404092008011005',
      '197202232005011001',
      '198412302019022005',
      '199605072025061003'
  );

INSERT INTO `penugasan_sdm` (
    `id_kegiatan`, `nip`, `nama_pegawai`, `peran_detail`, `kategori_peran`,
    `kab_kota_lokus`, `detail_lokus`, `zona`, `tahap`,
    `tanggal_mulai_tugas`, `tanggal_selesai_tugas`, `jumlah_hari`
)
SELECT
    k.`id_kegiatan`, v.`nip`, v.`nama_pegawai`, v.`peran_detail`, 'Panitia Hotel',
    'Kota Bandar Lampung', 'Hotel Horizon', 'NON_ZONA', '',
    '2026-10-29', '2026-11-01', 4
FROM `kegiatan` k
CROSS JOIN (
    SELECT '198404092008011005' AS `nip`, 'Hendra Apriawan, S.T.'           AS `nama_pegawai`, 'Manajemen (Kepala)'        AS `peran_detail` UNION ALL
    SELECT '197202232005011001',          'Dr. Agus Supriyanto, S.T., M.T.', 'Manajemen (Kasubbag Umum)' UNION ALL
    SELECT '198412302019022005',          'Lilis Setya Rini, S.Kom, M.T.I.', 'Manajemen (Katimja 3)'     UNION ALL
    SELECT '199605072025061003',          'Muhammad Irfan Fakhri, S.IP.',    'Manajemen (PIC)'
) v
WHERE k.`kode_kegiatan` = '33';


-- -------------------------------------------------------------------------------------
-- 16. KODE 34 : Supervisi Penjaminan Mutu PM dan KKA
--     Ubah durasi 2 SDM Kota Bandar Lampung (Tahap 1) menjadi 5 - 6 Nov 2026 (2 hari)
-- -------------------------------------------------------------------------------------
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET
    ps.`tanggal_mulai_tugas`   = '2026-11-05',
    ps.`tanggal_selesai_tugas` = '2026-11-06',
    ps.`jumlah_hari`           = 2
WHERE k.`kode_kegiatan` = '34'
  AND ps.`nip` IN (
      '198703062018011001', -- Ade Ridwan Maulana, S.T
      '197802282025212025'  -- Santi
  );


-- -------------------------------------------------------------------------------------
-- 17. KODE 36 : HGN : MALAM PUNCAK APRESIASI (Perjelas nama tempat Mall Boemi Kedaton)
-- -------------------------------------------------------------------------------------
UPDATE `kegiatan`
SET `tempat_lokus` = 'Mall Boemi Kedaton, Bandar Lampung'
WHERE `kode_kegiatan` = '36';

UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`detail_lokus` = 'Mall Boemi Kedaton'
WHERE k.`kode_kegiatan` = '36';


-- -------------------------------------------------------------------------------------
-- 18. KODE 37 : Pemantauan UKKJ Tahap 2
--     Luruskan lokus TUK & Zona untuk 6 SDM yang tertukar (12 - 13 Nov 2026, 2 hari)
-- -------------------------------------------------------------------------------------
-- 18a. Nurningsih -> Pesisir Barat / SMP Negeri 12 Krui (Z4)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Pesisir Barat', ps.`detail_lokus` = 'SMP Negeri 12 Krui', ps.`zona` = 'Z4'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '197701112003122002';

-- 18b. Raisha Makhlida Ramadhanty -> Pesisir Barat / SMP Negeri 12 Krui (Z4)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Pesisir Barat', ps.`detail_lokus` = 'SMP Negeri 12 Krui', ps.`zona` = 'Z4'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '199901062025212027';

-- 18c. Dr. Agus Supriyanto -> Tanggamus / SMP Negeri 1 Gisting (Z3)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Tanggamus', ps.`detail_lokus` = 'SMP Negeri 1 Gisting', ps.`zona` = 'Z3'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '197202232005011001';

-- 18d. Yudi Setiadi -> Lampung Barat / SMP Negeri Sekunting Terpadu (Z4)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Lampung Barat', ps.`detail_lokus` = 'SMP Negeri Sekunting Terpadu', ps.`zona` = 'Z4'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '197506132002121002';

-- 18e. Adi Saputra -> Kota Bandar Lampung / SMP Negeri 16 Bandar Lampung (Kota) (Z1)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Kota Bandar Lampung', ps.`detail_lokus` = 'SMP Negeri 16 Bandar Lampung (Kota)', ps.`zona` = 'Z1'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '198208062025211055';

-- 18f. Sahri -> Kota Bandar Lampung / SMAN 5 Bandar Lampung (Provinsi) (Z1)
UPDATE `penugasan_sdm` ps
INNER JOIN `kegiatan` k ON k.`id_kegiatan` = ps.`id_kegiatan`
SET ps.`kab_kota_lokus` = 'Kota Bandar Lampung', ps.`detail_lokus` = 'SMAN 5 Bandar Lampung (Provinsi)', ps.`zona` = 'Z1'
WHERE k.`kode_kegiatan` = '37' AND ps.`nip` = '197405232008011002';

COMMIT;
