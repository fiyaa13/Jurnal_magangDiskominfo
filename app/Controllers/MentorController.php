<?php

namespace App\Controllers;

use App\Models\JournalModel;
use App\Models\MahasiswaProfileModel;
use App\Models\UserModel;

/**
 * Halaman mentor. Akses peran sudah dijaga filter 'role:mentor' di Routes.php;
 * di sini dijaga agar mentor HANYA bisa melihat dan memvalidasi jurnal
 * mahasiswa bimbingannya (mahasiswa_profiles.mentor_id = id mentor).
 */
class MentorController extends BaseController
{
    protected JournalModel $journal;

    public function __construct()
    {
        $this->journal = new JournalModel();
    }

    // =========================
    // JURNAL SATU MAHASISWA (validasi)
    // =========================
    public function index()
    {
        $userId = (int) $this->request->getGet('user_id');

        if (! $userId || ! $this->isBimbingan($userId)) {
            return redirect()->to('/dashboard')
                ->with('error', 'Mahasiswa tidak ditemukan atau bukan bimbingan Anda.');
        }

        $data['journals'] = $this->journal
            ->select('journals.*, users.name AS nama_mahasiswa')
            ->join('users', 'users.id = journals.user_id')
            ->where('journals.user_id', $userId)
            ->orderBy('journals.tanggal', 'ASC')
            ->findAll();

        return view('mentor/journal', $data);
    }

    // =========================
    // SETUJUI
    // =========================
    public function approve($id)
    {
        $journal = $this->journalBimbingan((int) $id);

        if ($journal === null) {
            return redirect()->back()->with('error', 'Jurnal tidak ditemukan atau bukan milik mahasiswa bimbingan Anda.');
        }

        $this->journal->update($journal['id'], [
            'status'      => 'approved',
            'mentor_note' => trim((string) $this->request->getPost('mentor_note')) ?: null,
        ]);

        return redirect()->back()->with('success', 'Jurnal disetujui.');
    }

    // =========================
    // TOLAK (catatan wajib)
    // =========================
    public function reject($id)
    {
        $journal = $this->journalBimbingan((int) $id);

        if ($journal === null) {
            return redirect()->back()->with('error', 'Jurnal tidak ditemukan atau bukan milik mahasiswa bimbingan Anda.');
        }

        $catatan = trim((string) $this->request->getPost('mentor_note'));

        if ($catatan === '') {
            return redirect()->back()->with('error', 'Tuliskan alasan penolakan agar mahasiswa tahu apa yang perlu diperbaiki.');
        }

        $this->journal->update($journal['id'], [
            'status'      => 'rejected',
            'mentor_note' => $catatan,
        ]);

        return redirect()->back()->with('success', 'Jurnal ditolak dan dikembalikan ke mahasiswa.');
    }

    // =========================
    // RIWAYAT VALIDASI (hanya mahasiswa bimbingan)
    // =========================
    public function history()
    {
        $ids = $this->bimbinganIds();

        $data['journals'] = $ids === [] ? [] : $this->journal
            ->select('journals.*, users.name AS nama_mahasiswa')
            ->join('users', 'users.id = journals.user_id')
            ->whereIn('journals.user_id', $ids)
            ->whereIn('journals.status', ['approved', 'rejected'])
            ->orderBy('journals.tanggal', 'DESC')
            ->findAll();

        return view('mentor/history', $data);
    }

    // =========================
    // DAFTAR MAHASISWA BIMBINGAN (+ cari nama/NIM)
    // =========================
    public function mahasiswa()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $ids     = $this->bimbinganIds();
        $tabel   = $this->profileTable();

        $mahasiswa = [];

        if ($ids !== []) {
            $builder = (new UserModel())
                ->select("users.id, users.name, {$tabel}.nim")
                ->join($tabel, "{$tabel}.user_id = users.id", 'left')
                ->whereIn('users.id', $ids)
                ->orderBy('users.name', 'ASC');

            if ($keyword !== '') {
                $builder->groupStart()
                    ->like('users.name', $keyword)
                    ->orLike("{$tabel}.nim", $keyword)
                    ->groupEnd();
            }

            $mahasiswa = $builder->findAll();
        }

        return view('mentor/mahasiswa', [
            'mahasiswa' => $mahasiswa,
            'keyword'   => $keyword,
        ]);
    }

    // =========================
    // JURNAL PER MAHASISWA (lihat saja)
    // =========================
    public function detailMahasiswa($userId)
    {
        $userId = (int) $userId;

        if (! $this->isBimbingan($userId)) {
            return redirect()->to('/mentor/mahasiswa')
                ->with('error', 'Mahasiswa tidak ditemukan atau bukan bimbingan Anda.');
        }

        $data['journals'] = $this->journal
            ->where('user_id', $userId)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $data['mahasiswaId'] = $userId;

        return view('mentor/jurnal_mahasiswa', $data);
    }

    // =========================
    // HELPER
    // =========================

    private function profileTable(): string
    {
        return (new MahasiswaProfileModel())->builder()->getTable();
    }

    /**
     * Id akun mahasiswa bimbingan mentor yang sedang login.
     * Jika kolom mentor_id belum ada (migration AdminFeatures belum dijalankan),
     * semua mahasiswa dianggap bimbingan agar aplikasi tetap berjalan.
     *
     * @return list<int>
     */
    private function bimbinganIds(): array
    {
        $tabel = $this->profileTable();
        $db    = db_connect();

        $builder = $db->table($tabel)->select("{$tabel}.user_id")
            ->join('users', "users.id = {$tabel}.user_id")
            ->where('users.role', 'mahasiswa');

        if ($db->fieldExists('mentor_id', $tabel)) {
            $builder->where("{$tabel}.mentor_id", (int) session()->get('id'));
        }

        return array_map('intval', array_column($builder->get()->getResultArray(), 'user_id'));
    }

    private function isBimbingan(int $userId): bool
    {
        return in_array($userId, $this->bimbinganIds(), true);
    }

    /** Jurnal dengan id tersebut, hanya jika pemiliknya mahasiswa bimbingan. */
    private function journalBimbingan(int $id): ?array
    {
        $journal = $this->journal->find($id);

        if (! $journal || ! $this->isBimbingan((int) $journal['user_id'])) {
            return null;
        }

        return $journal;
    }
}
