<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, redirect ke halaman wajib ganti password atau dashboard
        if (session()->get('nip')) {
            if (session()->get('must_change_password')) {
                return redirect()->to('/user/edit-password/' . urlencode((string) session()->get('nip')));
            }
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/login');
    }

    public function login()
    {
        $nip      = trim((string) ($this->request->getPost('nip') ?? ''));
        $password = (string) ($this->request->getPost('password') ?? '');
        $error    = '';

        if ($nip === '' || $password === '') {
            $error = 'NIP dan password wajib diisi.';
            return view('auth/login', ['error' => $error, 'old_nip' => $nip]);
        }

        // Rate limiting percobaan login gagal berbasis IP & NIP (anti brute-force)
        $ipAddress = (string) $this->request->getIPAddress();
        $ipKey     = 'login_fail_ip_' . md5($ipAddress);
        $nipKey    = 'login_fail_nip_' . md5(strtolower($nip));
        $failIp    = 0;
        $failNip   = 0;
        $cache     = null;

        try {
            $cache   = \Config\Services::cache();
            $failIp  = (int) ($cache->get($ipKey) ?? 0);
            $failNip = (int) ($cache->get($nipKey) ?? 0);
        } catch (\Throwable $e) {
            $cache = null;
        }

        if ($failIp >= 5 || $failNip >= 5) {
            $this->response->setStatusCode(429);
            return view('auth/login', [
                'error'   => 'Terlalu banyak percobaan login gagal. Silakan tunggu beberapa menit sebelum mencoba kembali.',
                'old_nip' => $nip,
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->findByNip($nip);

        // Dummy hash untuk menjaga waktu eksekusi konstan bila NIP tidak ditemukan (anti timing enumeration)
        $dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $isValid   = false;

        if ($user) {
            $isValid = $userModel->verifyPassword($password, (string) $user['password']);
        } else {
            password_verify($password, $dummyHash);
        }

        if ($user && $isValid) {
            if ($cache) {
                $cache->delete($ipKey);
                $cache->delete($nipKey);
            }

            // Auto-upgrade (hash/rehash) jika password di DB masih plain-text atau algoritma lama
            if ($userModel->needsRehash($user['password'])) {
                $userModel->updateByNip($user['nip'], [
                    'password' => $userModel->hashPassword($password),
                ]);
            }

            $mustChangePassword = ($password === trim((string) $user['nip']))
                || $userModel->isDefaultPassword($user);

            // Regenerate session ID untuk keamanan (anti session fixation)
            session()->regenerate();
            session()->set([
                'nip'                  => $user['nip'],
                'role'                 => $user['role'],
                'nama'                 => $user['nama'],
                'must_change_password' => $mustChangePassword,
            ]);

            if ($mustChangePassword) {
                return redirect()->to('/user/edit-password/' . urlencode((string) $user['nip']))
                    ->with('warning_password_default', 'Anda login menggunakan password default (NIP). Silakan masukkan password baru terlebih dahulu.');
            }

            return $this->redirectByRole($user['role']);
        }

        if ($cache) {
            $cache->save($ipKey, $failIp + 1, 60);
            $cache->save($nipKey, $failNip + 1, 300);
        }

        // Pesan gagal disamakan agar tidak membocorkan keberadaan NIP (anti user enumeration)
        $error = 'NIP atau password salah. Silakan coba lagi.';

        return view('auth/login', ['error' => $error, 'old_nip' => $nip]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'super_admin' => redirect()->to('/dashboard/super-admin'),
            'admin'       => redirect()->to('/dashboard/admin'),
            'kepala'      => redirect()->to('/dashboard/kepala'),
            default       => redirect()->to('/pegawai/profil/' . session()->get('nip')),
        };
    }
}
