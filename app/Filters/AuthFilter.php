<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Wajib login. Selain itu:
 * - akun yang sudah dihapus admin langsung dikeluarkan;
 * - akun yang password-nya baru direset admin (must_change_password = 1)
 *   hanya boleh membuka halaman Ganti Password dan Logout. Ini juga berlaku
 *   untuk sesi lama di perangkat lain, sehingga sesi itu tidak bisa dipakai
 *   lagi tanpa password sementara yang baru.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $db   = db_connect();
        $user = $db->table('users')->where('id', (int) $session->get('id'))->get()->getRowArray();

        if (! $user) {
            $session->destroy();

            return redirect()->to('/login')->with('error', 'Akun Anda sudah tidak terdaftar.');
        }

        $wajibGanti = (int) ($user['must_change_password'] ?? 0) === 1;
        $halaman    = trim(uri_string(), '/');

        if ($wajibGanti && ! in_array($halaman, ['password', 'logout'], true)) {
            return redirect()->to('/password')
                ->with('info', 'Password Anda baru direset admin. Buat password baru sebelum melanjutkan.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
