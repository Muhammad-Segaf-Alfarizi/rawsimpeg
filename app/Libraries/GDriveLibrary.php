<?php

namespace App\Libraries;

/**
 * GDriveLibrary — Wrapper Google Drive API untuk SIMPEG CI4
 * Kredensial diambil dari .env (bukan hardcoded)
 */
class GDriveLibrary
{
    protected \Google_Service_Drive $driveService;

    /** @var array<string, string> */
    private array $folderCache = [];

    public function __construct(?\Google_Service_Drive $driveService = null)
    {
        if ($driveService !== null) {
            $this->driveService = $driveService;
            return;
        }

        $clientId     = env('gdrive.clientId');
        $clientSecret = env('gdrive.clientSecret');
        $refreshToken = env('gdrive.refreshToken');

        $client = new \Google_Client();
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->refreshToken($refreshToken);
        $client->addScope(\Google_Service_Drive::DRIVE);

        $this->driveService = new \Google_Service_Drive($client);
    }

    /**
     * Cari atau buat struktur folder hierarkis:
     * Folder Induk (gdrive.folderIdPegawai) -> Folder Nama Pegawai -> Folder Tahun Aktif.
     */
    public function getOrCreateEmployeeYearFolder(?string $namaPegawai, ?string $parentFolderId = null, ?string $tahun = null): string
    {
        $rootFolderId = trim((string) ($parentFolderId ?: env('gdrive.folderIdPegawai')));
        if ($rootFolderId === '') {
            throw new \RuntimeException('Folder induk Google Drive (gdrive.folderIdPegawai) belum dikonfigurasi.');
        }

        $cleanNama = trim((string) preg_replace('/\s+/', ' ', (string) $namaPegawai));
        if ($cleanNama === '') {
            $cleanNama = 'Pegawai';
        }

        $yearName = trim((string) ($tahun ?: date('Y')));

        try {
            $employeeFolderId = $this->getOrCreateFolder($cleanNama, $rootFolderId);
            return $this->getOrCreateFolder($yearName, $employeeFolderId);
        } catch (\Throwable $e) {
            log_message('error', 'GDrive Folder Error: ' . $e->getMessage());
            throw new \RuntimeException('Gagal menyiapkan folder Google Drive: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Cari atau buat folder khusus penyimpanan dokumen SPT Kegiatan di Google Drive.
     * Jika `gdrive.folderIdSpt` diset pada .env, gunakan langsung ID folder tersebut;
     * jika tidak, otomatis buat/gunakan folder baru "SPT Kegiatan" di dalam folder induk GDrive.
     */
    public function getOrCreateSptFolder(string $folderName = 'SPT Kegiatan'): string
    {
        $dedicatedFolderId = trim((string) env('gdrive.folderIdSpt', ''));
        if ($dedicatedFolderId !== '') {
            return $dedicatedFolderId;
        }

        $rootFolderId = trim((string) (env('gdrive.folderIdPegawai') ?: env('gdrive.folderIdAbk') ?: env('gdrive.folderIdTna')));
        if ($rootFolderId === '') {
            throw new \RuntimeException('Folder induk Google Drive (gdrive.folderIdPegawai) belum dikonfigurasi.');
        }

        try {
            return $this->getOrCreateFolder($folderName, $rootFolderId);
        } catch (\Throwable $e) {
            log_message('error', 'GDrive SPT Folder Error: ' . $e->getMessage());
            throw new \RuntimeException('Gagal menyiapkan folder SPT Kegiatan di Google Drive: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Susun nama file SPT berdasarkan Kode dan Nama Kegiatan secara rapi & aman.
     * Contoh hasil: "Kode 18 - BIMTEK STEM.pdf"
     */
    public static function buildSptFileName(string $kodeKegiatan, string $namaKegiatan, string $ext): string
    {
        $cleanKode = trim((string) preg_replace('/[\/\\\\:*?"<>|\r\n]+/', '-', $kodeKegiatan));
        $cleanNama = trim((string) preg_replace('/[\/\\\\:*?"<>|\r\n]+/', '-', $namaKegiatan));
        $cleanNama = trim((string) preg_replace('/\s+/', ' ', $cleanNama), " \t\n\r\0\x0B-");

        if (mb_strlen($cleanNama) > 140) {
            $cleanNama = rtrim(mb_substr($cleanNama, 0, 140));
        }

        $cleanExt = preg_replace('/[^a-z0-9]/', '', strtolower($ext)) ?: 'pdf';
        $prefix   = $cleanKode !== '' ? "Kode {$cleanKode}" : 'Kegiatan';

        return $cleanNama !== ''
            ? "{$prefix} - {$cleanNama}.{$cleanExt}"
            : "{$prefix}.{$cleanExt}";
    }

    /**
     * Ubah nama file di Google Drive (mempertahankan ekstensi file di Drive jika $newBaseOrFullName belum berekstensi
     * atau menyelaraskan ekstensi asli file di Drive saat Kode/Nama Kegiatan diperbarui).
     */
    public function renameSptFile(string $fileUrl, string $kodeKegiatan, string $namaKegiatan): bool
    {
        $fileId = $this->extractFileId($fileUrl);
        if (! $fileId) {
            return false;
        }

        try {
            $current = $this->driveService->files->get($fileId, [
                'fields'            => 'name',
                'supportsAllDrives' => true,
            ]);
            $ext     = strtolower((string) pathinfo((string) $current->getName(), PATHINFO_EXTENSION)) ?: 'pdf';
            $newName = self::buildSptFileName($kodeKegiatan, $namaKegiatan, $ext);

            $meta = new \Google_Service_Drive_DriveFile(['name' => $newName]);
            $this->driveService->files->update($fileId, $meta, ['supportsAllDrives' => true]);
            return true;
        } catch (\Throwable $e) {
            log_message('error', 'GDrive Rename Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Cari folder dengan nama tertentu di dalam parent folder; buat baru jika belum ada.
     */
    private function getOrCreateFolder(string $folderName, string $parentFolderId): string
    {
        $cleanName = trim((string) preg_replace('/\s+/', ' ', $folderName));
        $cacheKey  = $parentFolderId . '|' . $cleanName;
        if (isset($this->folderCache[$cacheKey])) {
            return $this->folderCache[$cacheKey];
        }

        $escapedName   = str_replace(['\\', "'"], ['\\\\', "\\'"], $cleanName);
        $escapedParent = str_replace(['\\', "'"], ['\\\\', "\\'"], $parentFolderId);

        $query = sprintf(
            "name = '%s' and mimeType = 'application/vnd.google-apps.folder' and '%s' in parents and trashed = false",
            $escapedName,
            $escapedParent
        );

        $results = $this->driveService->files->listFiles([
            'q'                         => $query,
            'spaces'                    => 'drive',
            'fields'                    => 'files(id, name)',
            'pageSize'                  => 1,
            'supportsAllDrives'         => true,
            'includeItemsFromAllDrives' => true,
        ]);

        $files = $results->getFiles();
        if (! empty($files)) {
            $folderId = (string) $files[0]->getId();
            $this->folderCache[$cacheKey] = $folderId;
            return $folderId;
        }

        $folderMetadata = new \Google_Service_Drive_DriveFile([
            'name'     => $cleanName,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents'  => [$parentFolderId],
        ]);

        $created = $this->driveService->files->create($folderMetadata, [
            'fields'            => 'id',
            'supportsAllDrives' => true,
        ]);

        $folderId = (string) $created->getId();
        if ($folderId === '') {
            throw new \RuntimeException("Gagal membuat folder Google Drive '{$cleanName}'.");
        }

        $this->folderCache[$cacheKey] = $folderId;
        return $folderId;
    }

    /**
     * Upload file ke Google Drive
     *
     * @param  string $tmpPath    Path file sementara (dari $_FILES['tmp_name'])
     * @param  string $fileName   Nama file asli
     * @param  string $mimeType   MIME type
     * @param  string $folderId   ID Folder tujuan di GDrive
     * @return string|false       URL publik file atau false jika gagal
     */
    public function upload(string $tmpPath, string $fileName, string $mimeType, string $folderId)
    {
        try {
            $fileMetadata = new \Google_Service_Drive_DriveFile([
                'name'    => $fileName,
                'parents' => [$folderId],
            ]);

            $content  = file_get_contents($tmpPath);
            $uploaded = $this->driveService->files->create($fileMetadata, [
                'data'              => $content,
                'mimeType'          => $mimeType,
                'uploadType'        => 'multipart',
                'fields'            => 'id',
                'supportsAllDrives' => true,
            ]);

            $fileId = $uploaded->getId();

            // Set permission (domain internal bila dikonfigurasi, atau hanya pemilik tautan tanpa indexing publik)
            $perm        = new \Google_Service_Drive_Permission();
            $shareDomain = trim((string) env('gdrive.shareDomain', ''));
            if ($shareDomain !== '') {
                $perm->setType('domain');
                $perm->setDomain($shareDomain);
                $perm->setRole('reader');
                $perm->setAllowFileDiscovery(false);
            } else {
                $perm->setType('anyone');
                $perm->setRole('reader');
                $perm->setAllowFileDiscovery(false);
            }
            $this->driveService->permissions->create($fileId, $perm, [
                'supportsAllDrives' => true,
            ]);

            return "https://drive.google.com/file/d/{$fileId}/view";
        } catch (\Exception $e) {
            log_message('error', 'GDrive Upload Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus file dari Google Drive berdasarkan URL
     */
    public function delete(string $fileUrl): bool
    {
        $fileId = $this->extractFileId($fileUrl);
        if (! $fileId) return false;

        try {
            $this->driveService->files->delete($fileId, ['supportsAllDrives' => true]);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'GDrive Delete Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ekstrak ID file dari URL Google Drive
     */
    public function extractFileId(string $url): ?string
    {
        if (empty($url)) return null;
        if (preg_match('/[-\w]{25,}/', $url, $matches)) {
            return $matches[0];
        }
        return null;
    }

    /**
     * Peta whitelist ekstensi -> MIME type server-side (finfo).
     *
     * @return array<string, list<string>>
     */
    public static function allowedMimeMap(): array
    {
        return [
            'pdf'  => ['application/pdf', 'application/x-pdf'],
            'jpg'  => ['image/jpeg', 'image/pjpeg'],
            'jpeg' => ['image/jpeg', 'image/pjpeg'],
            'png'  => ['image/png'],
            'doc'  => ['application/msword', 'application/vnd.ms-office'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
            'xls'  => ['application/vnd.ms-excel', 'application/vnd.ms-office'],
            'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
        ];
    }

    /**
     * Validasi file upload secara menyeluruh (ekstensi whitelist + ukuran + magic-bytes/MIME server-side).
     *
     * @param list<string>|null $allowedExts Daftar ekstensi yang diizinkan (null = semua di allowedMimeMap)
     */
    public static function validateFile(\CodeIgniter\HTTP\Files\UploadedFile $file, int $maxMb = 5, ?array $allowedExts = null): bool
    {
        if (! $file->isValid() || $file->hasMoved()) {
            return false;
        }

        $size = $file->getSize();
        if ($size <= 0 || $size > $maxMb * 1024 * 1024) {
            return false;
        }

        $mimeMap = self::allowedMimeMap();
        $allowed = $allowedExts !== null
            ? array_values(array_intersect(array_map('strtolower', $allowedExts), array_keys($mimeMap)))
            : array_keys($mimeMap);

        $ext = strtolower((string) $file->getClientExtension());
        if ($ext === '' || ! in_array($ext, $allowed, true)) {
            return false;
        }

        // Inspeksi MIME server-side menggunakan finfo pada file sementara (bukan header dari client)
        $detectedMime = strtolower((string) $file->getMimeType());
        if (! in_array($detectedMime, $mimeMap[$ext], true)) {
            return false;
        }

        // Tolak payload script/executable yang disamarkan
        $tmpPath = $file->getTempName();
        if (is_string($tmpPath) && is_file($tmpPath)) {
            $head = (string) @file_get_contents($tmpPath, false, null, 0, 256);
            if (preg_match('/<\?(?:php|=)|<script\b|^MZ|^\x7fELF/i', $head)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Ambil ekstensi file yang sudah disanitasi dan terverifikasi terhadap whitelist.
     */
    public static function safeExtension(\CodeIgniter\HTTP\Files\UploadedFile $file): string
    {
        $ext     = preg_replace('/[^a-z0-9]/', '', strtolower((string) $file->getClientExtension()));
        $mimeMap = self::allowedMimeMap();

        if ($ext !== '' && isset($mimeMap[$ext])) {
            return $ext;
        }

        $guessed = preg_replace('/[^a-z0-9]/', '', strtolower((string) ($file->guessExtension() ?? '')));
        return isset($mimeMap[$guessed]) ? $guessed : 'bin';
    }
}
