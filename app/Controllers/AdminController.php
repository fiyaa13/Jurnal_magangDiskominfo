<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Halaman admin: ringkasan, kelola mahasiswa (atur pembimbing),
 * kelola mentor (verifikasi), reset password, dan hapus akun.
 */
class AdminController extends BaseController
{
    /** Lapis kedua selain filter route: hanya admin yang boleh masuk. */
    private function bukanAdmin()
    {
        return session()->get('role') !== 'admin' ? redirect()->to('/dashboard') : null;
    }

    /** Angka kecil di menu sidebar admin. */
    private function hitungMenu(): array
    {
        $db = db_connect();

        return [
            'mentor'    => $db->table('users')->where('role', 'mentor')->where('is_verified', 0)->countAllResults(),
            'mahasiswa' => $db->table('mahasiswa_profiles')->where('mentor_id', null)->countAllResults(),
        ];
    }

    // =========================
    // RINGKASAN
    // =========================
    public function index()
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $db = db_connect();

        $jurnal = ['pending' => 0, 'approved' => 0, 'rejected' => 0];
        foreach ($db->table('journals')->select('status, COUNT(*) AS n')->groupBy('status')->get()->getResultArray() as $row) {
            $jurnal[$row['status']] = (int) $row['n'];
        }

        $stats = [
            'mahasiswa'        => $db->table('users')->where('role', 'mahasiswa')->countAllResults(),
            'mentor_aktif'     => $db->table('users')->where('role', 'mentor')->where('is_verified', 1)->countAllResults(),
            'mentor_menunggu'  => $db->table('users')->where('role', 'mentor')->where('is_verified', 0)->countAllResults(),
            'tanpa_pembimbing' => $db->table('mahasiswa_profiles')->where('mentor_id', null)->countAllResults(),
            'jurnal'           => $jurnal,
            'jurnal_total'     => array_sum($jurnal),
        ];

        $mentorMenunggu = $db->table('users u')
            ->select('u.id, u.name, u.email, u.created_at, mp.nip, mp.jabatan, mp.bidang')
            ->join('mentor_profiles mp', 'mp.user_id = u.id', 'left')
            ->where('u.role', 'mentor')
            ->where('u.is_verified', 0)
            ->orderBy('u.created_at', 'ASC')
            ->get()->getResultArray();

        return view('admin/index', [
            'stats'          => $stats,
            'mentorMenunggu' => $mentorMenunggu,
            'menu'           => $this->hitungMenu(),
        ]);
    }

    // =========================
    // DAFTAR MAHASISWA
    // =========================
    public function mahasiswa()
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $db = db_connect();

        $mahasiswa = $db->table('users u')
            ->select('u.id, u.name, u.email, p.nim, p.asal_universitas, p.bidang_magang, p.periode_magang, p.mentor_id, m.name AS nama_pembimbing', false)
            ->select('(SELECT COUNT(*) FROM journals j WHERE j.user_id = u.id) AS total_jurnal', false)
            ->select("(SELECT COUNT(*) FROM journals j WHERE j.user_id = u.id AND j.status = 'pending') AS total_pending", false)
            ->join('mahasiswa_profiles p', 'p.user_id = u.id', 'left')
            ->join('users m', 'm.id = p.mentor_id', 'left')
            ->where('u.role', 'mahasiswa')
            ->orderBy('(p.mentor_id IS NULL)', 'DESC', false)
            ->orderBy('u.name', 'ASC')
            ->get()->getResultArray();

        $daftarMentor = $db->table('users u')
            ->select('u.id, u.name, mp.bidang')
            ->join('mentor_profiles mp', 'mp.user_id = u.id', 'left')
            ->where('u.role', 'mentor')
            ->where('u.is_verified', 1)
            ->orderBy('u.name', 'ASC')
            ->get()->getResultArray();

        return view('admin/mahasiswa', [
            'mahasiswa'    => $mahasiswa,
            'daftarMentor' => $daftarMentor,
            'menu'         => $this->hitungMenu(),
        ]);
    }

    // =========================
    // DAFTAR MENTOR
    // =========================
    public function mentor()
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $mentor = db_connect()->table('users u')
            ->select('u.id, u.name, u.email, u.is_verified, u.created_at, mp.nip, mp.jabatan, mp.bidang')
            ->select('(SELECT COUNT(*) FROM mahasiswa_profiles p WHERE p.mentor_id = u.id) AS jumlah_bimbingan', false)
            ->join('mentor_profiles mp', 'mp.user_id = u.id', 'left')
            ->where('u.role', 'mentor')
            ->orderBy('u.is_verified', 'ASC')
            ->orderBy('u.name', 'ASC')
            ->get()->getResultArray();

        return view('admin/mentor', [
            'mentor' => $mentor,
            'menu'   => $this->hitungMenu(),
        ]);
    }

    // =========================
    // VERIFIKASI MENTOR
    // =========================
    public function verifikasi($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $user = (new UserModel())->find($id);

        if (! $user || $user['role'] !== 'mentor') {
            return redirect()->back()->with('error', 'Akun mentor tidak ditemukan.');
        }

        (new UserModel())->update($id, ['is_verified' => 1]);

        return redirect()->back()->with('success', "Akun mentor {$user['name']} sudah diverifikasi dan bisa login.");
    }

    // =========================
    // ATUR PEMBIMBING
    // =========================
    public function setPembimbing($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $db       = db_connect();
        $mentorId = (int) $this->request->getPost('mentor_id');

        $mahasiswa = (new UserModel())->find($id);
        if (! $mahasiswa || $mahasiswa['role'] !== 'mahasiswa') {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan.');
        }

        if ($db->table('mahasiswa_profiles')->where('user_id', $id)->countAllResults() === 0) {
            return redirect()->back()->with('error', "Profil {$mahasiswa['name']} belum ada, jadi pembimbing belum bisa diatur.");
        }

        $namaMentor = null;
        if ($mentorId > 0) {
            $mentor = (new UserModel())->find($mentorId);
            if (! $mentor || $mentor['role'] !== 'mentor' || (int) $mentor['is_verified'] !== 1) {
                return redirect()->back()->with('error', 'Mentor yang dipilih tidak valid atau belum diverifikasi.');
            }
            $namaMentor = $mentor['name'];
        }

        $db->table('mahasiswa_profiles')
            ->where('user_id', $id)
            ->update(['mentor_id' => $mentorId > 0 ? $mentorId : null]);

        return redirect()->back()->with('success', $namaMentor
            ? "Pembimbing {$mahasiswa['name']} diatur ke {$namaMentor}."
            : "Pembimbing {$mahasiswa['name']} dikosongkan.");
    }

    // =========================
    // RESET PASSWORD
    // =========================
    public function resetPassword($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $user = (new UserModel())->find($id);

        if (! $user || ! in_array($user['role'], ['mahasiswa', 'mentor'], true)) {
            return redirect()->back()->with('error', 'Akun tidak ditemukan.');
        }

        $baru = $this->passwordAcak();
        $ubah = ['password' => password_hash($baru, PASSWORD_DEFAULT)];

        // Pengguna wajib membuat password baru saat login berikutnya
        if (db_connect()->fieldExists('must_change_password', 'users')) {
            $ubah['must_change_password'] = 1;
        }

        db_connect()->table('users')->where('id', (int) $id)->update($ubah);

        return redirect()->back()->with('password_baru', [
            'nama'     => $user['name'],
            'email'    => $user['email'],
            'password' => $baru,
        ]);
    }

    // =========================
    // HAPUS AKUN (juga dipakai untuk menolak pendaftaran mentor)
    // =========================
    public function hapus($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $user = (new UserModel())->find($id);

        if (! $user || ! in_array($user['role'], ['mahasiswa', 'mentor'], true)) {
            return redirect()->back()->with('error', 'Akun tidak ditemukan atau tidak boleh dihapus.');
        }

        $db        = db_connect();
        $fileBukti = [];

        $db->transBegin();

        try {
            if ($user['role'] === 'mahasiswa') {
                $fileBukti = array_filter(array_column(
                    $db->table('journals')->select('bukti')->where('user_id', $id)->get()->getResultArray(),
                    'bukti'
                ));
                $db->table('journals')->where('user_id', $id)->delete();
                $db->table('mahasiswa_profiles')->where('user_id', $id)->delete();
            } else {
                $db->table('mahasiswa_profiles')->where('mentor_id', $id)->update(['mentor_id' => null]);
                $db->table('mentor_profiles')->where('user_id', $id)->delete();
            }

            $db->table('users')->where('id', $id)->delete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException($db->error()['message'] ?? 'Gagal menghapus akun.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Hapus akun {id} gagal: {msg}', ['id' => $id, 'msg' => $e->getMessage()]);

            return redirect()->back()->with('error', 'Akun gagal dihapus. Detail tercatat di log.');
        }

        // File foto dihapus setelah database berhasil
        foreach ($fileBukti as $nama) {
            $path = WRITEPATH . 'uploads/bukti/' . basename($nama);
            if (is_file($path)) {
                unlink($path);
            }
        }

        $label = (int) ($user['is_verified'] ?? 1) === 0 ? 'Pendaftaran mentor' : 'Akun';

        return redirect()->back()->with('success', "{$label} {$user['name']} sudah dihapus.");
    }

    /** Password sementara 10 karakter tanpa huruf yang mirip (0/O, 1/l/I). */
    private function passwordAcak(): string
    {
        $huruf = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $hasil = '';
        for ($i = 0; $i < 10; $i++) {
            $hasil .= $huruf[random_int(0, strlen($huruf) - 1)];
        }

        return $hasil;
    }

    // =========================
    // EDIT DATA AKUN (mahasiswa / mentor)
    // =========================

    /** Akun mahasiswa atau mentor beserta profilnya; null jika tidak ada atau peran lain. */
    private function akunDenganProfil(int $id): ?array
    {
        $db   = db_connect();
        $user = $db->table('users')->where('id', $id)->get()->getRowArray();

        if (! $user || ! in_array($user['role'], ['mahasiswa', 'mentor'], true)) {
            return null;
        }

        $tabel  = $user['role'] === 'mahasiswa' ? 'mahasiswa_profiles' : 'mentor_profiles';
        $profil = $db->table($tabel)->where('user_id', $id)->get()->getRowArray() ?? [];

        return ['user' => $user, 'profil' => $profil];
    }

    public function edit($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $akun = $this->akunDenganProfil((int) $id);

        if ($akun === null) {
            return redirect()->to('/admin')->with('error', 'Akun tidak ditemukan.');
        }

        return view('admin/edit_akun', $akun + [
            'menu'   => $this->hitungMenu(),
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update($id)
    {
        if ($r = $this->bukanAdmin()) {
            return $r;
        }

        $id   = (int) $id;
        $akun = $this->akunDenganProfil($id);

        if ($akun === null) {
            return redirect()->to('/admin')->with('error', 'Akun tidak ditemukan.');
        }

        $role = $akun['user']['role'];
        $post = fn (string $k) => trim((string) $this->request->getPost($k));

        $data = [
            'name'  => $post('name'),
            'email' => mb_strtolower($post('email')),
        ];

        // Unik, kecuali untuk akun yang sedang diedit
        $rules = [
            'name'  => 'required|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[users.email,id,{$id}]",
        ];
        $messages = [
            'name'  => ['required' => 'Nama wajib diisi.'],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah dipakai akun lain.',
            ],
        ];

        if ($role === 'mahasiswa') {
            $data += [
                'nim'              => mb_strtoupper(preg_replace('/\s+/', '', $post('nim'))),
                'asal_universitas' => $post('asal_universitas'),
                'bidang_magang'    => $post('bidang_magang'),
                'periode_magang'   => $post('periode_magang'),
            ];
            $rules += [
                'nim'              => "required|alpha_numeric|max_length[30]|is_unique[mahasiswa_profiles.nim,user_id,{$id}]",
                'asal_universitas' => 'required|max_length[150]',
                'bidang_magang'    => 'required|max_length[100]',
                'periode_magang'   => 'required|max_length[100]',
            ];
            $messages += [
                'nim' => [
                    'required'      => 'NIM wajib diisi.',
                    'alpha_numeric' => 'NIM hanya boleh berisi huruf dan angka.',
                    'is_unique'     => 'NIM ini sudah dipakai mahasiswa lain.',
                ],
                'asal_universitas' => ['required' => 'Asal universitas wajib diisi.'],
                'bidang_magang'    => ['required' => 'Bidang magang wajib diisi.'],
                'periode_magang'   => ['required' => 'Periode magang wajib diisi.'],
            ];
        } else {
            $data += [
                'nip'     => preg_replace('/\s+/', '', $post('nip')),
                'jabatan' => $post('jabatan'),
                'bidang'  => $post('bidang'),
            ];
            $rules += [
                'nip'     => "required|numeric|max_length[30]|is_unique[mentor_profiles.nip,user_id,{$id}]",
                'jabatan' => 'required|max_length[100]',
                'bidang'  => 'required|max_length[100]',
            ];
            $messages += [
                'nip' => [
                    'required'  => 'NIP wajib diisi.',
                    'numeric'   => 'NIP hanya boleh berisi angka.',
                    'is_unique' => 'NIP ini sudah dipakai mentor lain.',
                ],
                'jabatan' => ['required' => 'Jabatan wajib diisi.'],
                'bidang'  => ['required' => 'Bidang wajib diisi.'],
            ];
        }

        if (! $this->validateData($data, $rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db    = db_connect();
        $tabel = $role === 'mahasiswa' ? 'mahasiswa_profiles' : 'mentor_profiles';
        $kolom = $role === 'mahasiswa'
            ? ['nim', 'asal_universitas', 'bidang_magang', 'periode_magang']
            : ['nip', 'jabatan', 'bidang'];

        $profil = array_intersect_key($data, array_flip($kolom));

        // Tabel mentor_profiles punya kolom nama: samakan dengan nama akun
        if ($db->fieldExists('nama', $tabel)) {
            $profil['nama'] = $data['name'];
        }

        $db->transBegin();

        try {
            $db->table('users')->where('id', $id)->update([
                'name'  => $data['name'],
                'email' => $data['email'],
            ]);

            if ($akun['profil'] === []) {
                $db->table($tabel)->insert($profil + ['user_id' => $id]);
            } else {
                $db->table($tabel)->where('user_id', $id)->update($profil);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi basis data gagal.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gagal mengubah akun {id}: {pesan}', ['id' => $id, 'pesan' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Perubahan gagal disimpan. Detail tercatat di log.');
        }

        return redirect()->to('/admin/' . $role)
            ->with('success', "Data {$data['name']} berhasil diperbarui.");
    }
}
