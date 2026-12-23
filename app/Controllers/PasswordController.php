<?php

namespace App\Controllers;

/**
 * Ganti password oleh pengguna sendiri (mahasiswa, mentor, admin).
 * Juga dipakai untuk wajib ganti password setelah direset admin.
 */
class PasswordController extends BaseController
{
    private function user(): ?array
    {
        return db_connect()->table('users')
            ->where('id', (int) session()->get('id'))
            ->get()->getRowArray();
    }

    public function index()
    {
        $user = $this->user();

        return view('auth/ganti_password', [
            'wajib'  => (int) ($user['must_change_password'] ?? 0) === 1,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update()
    {
        $user = $this->user();

        if (! $user) {
            return redirect()->to('/login');
        }

        $data = [
            'password_lama'       => (string) $this->request->getPost('password_lama'),
            'password_baru'       => (string) $this->request->getPost('password_baru'),
            'konfirmasi_password' => (string) $this->request->getPost('konfirmasi_password'),
        ];

        $rules = [
            'password_lama'       => 'required',
            'password_baru'       => 'required|min_length[8]|max_length[72]|differs[password_lama]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        $messages = [
            'password_lama'       => ['required' => 'Password saat ini wajib diisi.'],
            'password_baru'       => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 8 karakter.',
                'max_length' => 'Password baru maksimal 72 karakter.',
                'differs'    => 'Password baru harus berbeda dari password saat ini.',
            ],
            'konfirmasi_password' => [
                'required' => 'Ulangi password baru.',
                'matches'  => 'Konfirmasi tidak sama dengan password baru.',
            ],
        ];

        if (! $this->validateData($data, $rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        if (! password_verify($data['password_lama'], $user['password'])) {
            return redirect()->back()->with('errors', [
                'password_lama' => 'Password saat ini salah. Jika baru direset, pakai password sementara dari admin.',
            ]);
        }

        $db      = db_connect();
        $ubah    = ['password' => password_hash($data['password_baru'], PASSWORD_DEFAULT)];

        if ($db->fieldExists('must_change_password', 'users')) {
            $ubah['must_change_password'] = 0;
        }

        $db->table('users')->where('id', $user['id'])->update($ubah);

        // Ganti ID sesi setelah perubahan kredensial
        session()->regenerate(true);

        return redirect()->to('/dashboard')->with('success', 'Password berhasil diganti.');
    }
}
