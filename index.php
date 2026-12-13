<?php
require_once 'classes/Karyawan.php'; // harus sebelum session_start karena session menyimpan object
session_start();

if (!isset($_SESSION['karyawan'])) {
    $_SESSION['karyawan'] = [];
}

function rupiah(int $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function bersihkan(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function validasiInput(string $nama, string $jabatan, $hadir, $lembur): array
{
    $error = [];
    if ($nama === '') {
        $error[] = 'Nama tidak boleh kosong.';
    }
    if (!in_array($jabatan, ['Manajer', 'Supervisor', 'Staff', 'Magang'], true)) {
        $error[] = 'Pilih jabatan yang tersedia.';
    }
    if (filter_var($hadir, FILTER_VALIDATE_INT) === false || $hadir < 0 || $hadir > 26) {
        $error[] = 'Hari hadir harus angka 0 sampai 26.';
    }
    if (filter_var($lembur, FILTER_VALIDATE_INT) === false || $lembur < 0 || $lembur > 60) {
        $error[] = 'Jam lembur harus angka 0 sampai 60.';
    }
    return $error;
}

$error = [];

// PROSES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($_POST['aksi'] ?? '') {
        case 'tambah':
            $nama    = trim($_POST['nama'] ?? '');
            $jabatan = $_POST['jabatan'] ?? '';
            $hadir   = $_POST['hadir'] ?? '';
            $lembur  = $_POST['lembur'] ?? '';
            $error   = validasiInput($nama, $jabatan, $hadir, $lembur);

            if (empty($error)) {
                // Membuat object baru dari class Karyawan
                $_SESSION['karyawan'][] = new Karyawan($nama, $jabatan, (int) $hadir, (int) $lembur);
                header('Location: index.php'); // mencegah data dobel saat refresh
                exit;
            }
            break;

        case 'hapus':
            unset($_SESSION['karyawan'][(int) ($_POST['id'] ?? -1)]);
            header('Location: index.php');
            exit;
    }
}
$totalGaji = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Penggajian Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Sistem Penggajian Karyawan</h2>

    <?php foreach ($error as $pesan): ?>
        <div class="alert alert-danger"><?= bersihkan($pesan) ?></div>
    <?php endforeach; ?>

    <!-- INPUT -->
    <form method="post" class="card card-body mb-4">
        <input type="hidden" name="aksi" value="tambah">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jabatan</label>
                <select name="jabatan" class="form-select" required>
                    <option value="">-- pilih --</option>
                    <option>Manajer</option>
                    <option>Supervisor</option>
                    <option>Staff</option>
                    <option>Magang</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Hari hadir</label>
                <input type="number" name="hadir" class="form-control" min="0" max="26" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Jam lembur</label>
                <input type="number" name="lembur" class="form-control" min="0" max="60" required>
            </div>
        </div>
        <button class="btn btn-primary mt-3">Hitung &amp; Simpan</button>
    </form>

    <!-- OUTPUT -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white">
            <thead class="table-dark">
                <tr>
                    <th>No</th><th>Nama</th><th>Jabatan</th><th>Hadir</th><th>Lembur</th>
                    <th>Gaji Pokok</th><th>Uang Makan</th><th>Upah Lembur</th><th>Bonus</th>
                    <th>Potongan</th><th>Gaji Bersih</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($_SESSION['karyawan'])): ?>
                <tr><td colspan="12" class="text-center">Belum ada data.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($_SESSION['karyawan'] as $id => $k): ?>
                    <?php $totalGaji += $k->hitungGajiBersih(); ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= bersihkan($k->getNama()) ?></td>
                        <td><?= bersihkan($k->getJabatan()) ?></td>
                        <td><?= $k->getHariHadir() ?> hari</td>
                        <td><?= $k->getJamLembur() ?> jam</td>
                        <td><?= rupiah($k->getGajiPokok()) ?></td>
                        <td><?= rupiah($k->hitungUangMakan()) ?></td>
                        <td><?= rupiah($k->hitungLembur()) ?></td>
                        <td><?= rupiah($k->hitungBonus()) ?></td>
                        <td><?= rupiah($k->hitungPotongan()) ?></td>
                        <td class="fw-bold"><?= rupiah($k->hitungGajiBersih()) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <h5>Total gaji dibayarkan: <?= rupiah($totalGaji) ?></h5>
    <p class="text-muted mt-4">Dibuat oleh Muh. Fikri Ramadani - 701250010</p>
</div>
</body>
</html>