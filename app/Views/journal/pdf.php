<?php
/**
 * Cetak PDF Jurnal Kegiatan Mahasiswa Magang — dirender oleh Dompdf (kertas Legal, portrait)
 * Mengikuti template resmi Diskominfo Wonogiri: kop dinas, identitas, tabel
 * No | Hari, Tanggal | Uraian Kegiatan | Ttd Mentor, lalu tanda tangan pembimbing.
 *
 * Variabel dari controller:
 *   $profile    (array)  profil mahasiswa
 *   $journals   (array)  jurnal mahasiswa, urut tanggal
 *   $nama       (string) nama mahasiswa
 *   $pembimbing (?array) nama, nip, jabatan, bidang mentor (null jika belum ditetapkan)
 */

$profile    = $profile ?? [];
$journals   = $journals ?? [];
$nama       = $nama ?? '-';
$pembimbing = $pembimbing ?? null;

$namaHari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// "2026-10-26" -> "26 Oktober 2026"
$tglIndo = static function (string $tanggal) use ($namaBulan): string {
    $ts = strtotime($tanggal);

    return $ts ? date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts) : $tanggal;
};

// "2026-10-26" -> "Senin"
$hariIndo = static function (string $tanggal) use ($namaHari): string {
    $ts = strtotime($tanggal);

    return $ts ? $namaHari[(int) date('w', $ts)] : '';
};

// "2026-10" -> "Oktober 2026"
$bulanIndo = static function (string $ym) use ($namaBulan): string {
    [$y, $m] = explode('-', $ym);

    return $namaBulan[(int) $m] . ' ' . $y;
};

// Baris "Bulan": rentang bulan dari tanggal jurnal; jika belum ada jurnal pakai periode magang
$daftarBulan = array_values(array_unique(array_map(
    static fn ($j) => substr((string) $j['tanggal'], 0, 7),
    $journals
)));
sort($daftarBulan);

if ($daftarBulan === []) {
    $bulan = $profile['periode_magang'] ?? '-';
} elseif (count($daftarBulan) === 1) {
    $bulan = $bulanIndo($daftarBulan[0]);
} else {
    $awal  = $bulanIndo($daftarBulan[0]);
    $akhir = $bulanIndo(end($daftarBulan));
    // "Oktober 2026 – Desember 2026" -> "Oktober – Desember 2026" jika tahunnya sama
    if (substr($daftarBulan[0], 0, 4) === substr(end($daftarBulan), 0, 4)) {
        $awal = explode(' ', $awal)[0];
    }
    $bulan = $awal . ' – ' . $akhir;
}

$identitas = [
    'Nama Mahasiswa' => $nama,
    'NIM'            => $profile['nim'] ?? '-',
    'Kampus Asal'    => $profile['asal_universitas'] ?? '-',
    'Bidang Magang'  => $profile['bidang_magang'] ?? '-',
    'Bulan'          => $bulan,
];

$labelStatus = [
    'approved' => 'Disetujui',
    'rejected' => 'Ditolak',
    'pending'  => 'Menunggu validasi',
];

// Jabatan penanda tangan, contoh: "Kepala Bidang SIKP" / "Staff Bidang SIKP"
$jabatanTtd = 'Pembimbing Lapangan';
if (! empty($pembimbing['jabatan'])) {
    $jabatanTtd = trim($pembimbing['jabatan']);
    $bidangTtd  = trim((string) ($pembimbing['bidang'] ?? ''));

    if ($bidangTtd !== '' && stripos($jabatanTtd, $bidangTtd) === false) {
        $jabatanTtd .= preg_match('/bidang$/i', $jabatanTtd) ? ' ' . $bidangTtd : ' Bidang ' . $bidangTtd;
    }
}

// Logo Pemkab Wonogiri disisipkan sebagai data URI agar Dompdf tidak perlu akses URL
$logoPath = FCPATH . 'images/logo-pemkab-wonogiri.jpg';
$logo     = is_file($logoPath) ? 'data:image/jpeg;base64,' . base64_encode((string) file_get_contents($logoPath)) : null;
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Jurnal Kegiatan Mahasiswa Magang — <?= esc($nama) ?></title>
  <style>
    /* Margin mengikuti template: atas 1,27 cm, kanan 1,27 cm, bawah 3,3 cm, kiri 1,52 cm */
    @page { margin: 1.27cm 1.27cm 3.3cm 1.52cm; }

    body {
      font-family: "Times New Roman", Times, serif;
      font-size: 12pt;
      line-height: 1.15;
      color: #000;
    }

    /* ── Kop dinas ── */
    table.kop {
      width: 100%;
      border-collapse: collapse;
      border-bottom: 3px solid #000;
      font-family: Arial, Helvetica, sans-serif;
    }
    table.kop td { vertical-align: middle; padding: 0 0 6px; }
    table.kop .logo { width: 16%; text-align: center; }
    table.kop .logo img { width: 2.05cm; }
    table.kop .teks { text-align: center; font-size: 12pt; line-height: 1.2; }
    table.kop .pemkab { font-size: 14pt; font-weight: bold; }
    table.kop .dinas  { font-size: 18pt; font-weight: bold; }

    h1 {
      font-size: 14pt;
      font-weight: bold;
      text-align: center;
      margin: 18px 0 14px;
    }

    /* ── Identitas ── */
    table.identitas { border-collapse: collapse; margin-bottom: 14px; }
    table.identitas td { padding: 0 0 12px; vertical-align: top; }
    table.identitas .label { width: 4.2cm; }

    /* ── Tabel kegiatan ── */
    table.jurnal { width: 100%; border-collapse: collapse; }
    table.jurnal thead { display: table-header-group; }
    table.jurnal tr { page-break-inside: avoid; }
    table.jurnal th,
    table.jurnal td {
      border: 0.75pt solid #000;
      padding: 2px 5px;
      vertical-align: top;
    }
    table.jurnal th { font-weight: normal; text-align: center; }
    table.jurnal td { height: 2.3cm; }
    .c-no      { width: 9.4%; text-align: center; }
    .c-tanggal { width: 15.5%; }
    .c-uraian  { width: 53.5%; }
    .c-ttd     { width: 21.6%; }
    td.c-ttd   { vertical-align: bottom; text-align: center; }
    .garis     { border-bottom: 0.75pt solid #000; margin: 0 2px 2px; height: 1.3cm; }
    .status    { font-size: 9pt; font-style: italic; }
    .kosong    { text-align: center; font-style: italic; }

    /* ── Tanda tangan ── */
    table.ttd { width: 100%; margin-top: 36px; page-break-inside: avoid; }
    table.ttd td { vertical-align: top; }
    table.ttd .blok { width: 55%; text-align: center; }
    .ruang { height: 2.2cm; }
  </style>
</head>

<body>

  <!-- Kop surat -->
  <table class="kop">
    <tr>
      <td class="logo">
        <?php if ($logo): ?>
          <img src="<?= $logo ?>" alt="Logo Kabupaten Wonogiri">
        <?php endif; ?>
      </td>
      <td class="teks">
        <span class="pemkab">PEMERINTAH KABUPATEN WONOGIRI</span><br>
        <span class="dinas">DINAS KOMUNIKASI DAN INFORMATIKA</span><br>
        Jalan Kabupaten No. 4-6 Wonogiri 57612<br>
        Telepon (0273) 321002, 321079/ Faks. (0273) 322318<br>
        Website: www.diskominfo.wonogirikab.go.id Email: diskominfo@wonogirikab.go.id
      </td>
    </tr>
  </table>

  <h1>JURNAL KEGIATAN MAHASISWA MAGANG</h1>

  <table class="identitas">
    <?php foreach ($identitas as $label => $nilai): ?>
      <tr>
        <td class="label"><?= $label ?></td>
        <td>: <?= esc($nilai) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <table class="jurnal">
    <thead>
      <tr>
        <th class="c-no">No</th>
        <th class="c-tanggal">Hari, Tanggal</th>
        <th class="c-uraian">Uraian Kegiatan</th>
        <th class="c-ttd">Ttd Mentor</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($journals): ?>
        <?php foreach ($journals as $i => $j): ?>
          <tr>
            <td class="c-no"><?= $i + 1 ?></td>
            <td class="c-tanggal"><?= $hariIndo($j['tanggal']) ?>,<br><?= $tglIndo($j['tanggal']) ?></td>
            <td class="c-uraian">
              <?= nl2br(esc($j['deskripsi'] ?? '')) ?>
              <?php if (! empty($j['mentor_note'])): ?>
                <br><span class="status">Catatan mentor: <?= esc($j['mentor_note']) ?></span>
              <?php endif; ?>
            </td>
            <td class="c-ttd">
              <div class="garis"></div>
              <span class="status"><?= $labelStatus[$j['status']] ?? esc($j['status']) ?></span>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="4" class="kosong">Belum ada jurnal kegiatan.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <!-- Tanda tangan pembimbing (kanan, seperti template) -->
  <table class="ttd">
    <tr>
      <td></td>
      <td class="blok">
        Wonogiri, <?= $tglIndo(date('Y-m-d')) ?><br>
        <?= esc($jabatanTtd) ?>
        <div class="ruang"></div>
        <?php if (! empty($pembimbing['nama'])): ?>
          <?= esc($pembimbing['nama']) ?><br>
          NIP. <?= ! empty($pembimbing['nip']) ? esc($pembimbing['nip']) : '........................................' ?>
        <?php else: ?>
          (.................................................)<br>
          NIP. ........................................
        <?php endif; ?>
      </td>
    </tr>
  </table>

</body>

</html>
