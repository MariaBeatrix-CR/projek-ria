<?php
require_once '../config/database.php';
session_start();
    // Nyalakan mesin gelang
    // Cek: punya gelang VIP? Kalau tidak, tendang ke login!
    if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
    }

// Hitung total surat
$total_surat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM surat"));

// Surat masuk
$total_masuk = mysqli_num_rows(mysqli_query($koneksi, " SELECT * FROM surat  WHERE status='Masuk' "));

// Surat keluar
$total_keluar = mysqli_num_rows(mysqli_query($koneksi, " SELECT * FROM surat  WHERE status='Keluar' "));

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Surat</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container-d">

    <h2 class="mb-4">📨 Dashboard Surat Masuk & Keluar</h2>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card-dashboard">
                <div class="card-body">
                    <h5>Total Surat</h5>
                    <h2><?= $total_surat; ?></h2>
                    <div class="icon">📄</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dashboard">
                <div class="card-body">
                    <h5>Surat Masuk</h5>
                    <h2><?= $total_masuk; ?></h2>
                    <div class="icon">📥</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-dashboard">
                <div class="card-body">
                    <h5>Surat Keluar</h5>
                    <h2><?= $total_keluar; ?></h2>
                    <div class="icon">📤</div>
                </div>
            </div>
        </div>

    </div>
<div class="header">
        <a href="tambah_surat.php" class="btn-tambah">
            + Tambah Surat
        </a>
        <a href="../index.php" class="btn-tambah">
            Home
        </a>
        <a href="logout.php" class="btn-tambah">
            Logout
        </a>
    </div>
    <div class="card-mt-4 ">
        <div class="card-header">
            Surat Terbaru
        </div>

        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
    <tr>
        <th>NO</th>
        <th>Nomor Surat</th>
        <th>Pengirim</th>
        <th>Tujuan</th>
        <th>Perihal</th>
        <th>Status</th>
        <th>Tanggal</th>
        <th>File PDF</th>
        <th>Aksi</th>
    </tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($koneksi, "SELECT * FROM surat ORDER BY id DESC LIMIT 5");

while($row = mysqli_fetch_assoc($data)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nomor_surat']; ?></td>
    <td><?= $row['pengirim']; ?></td>
    <td><?= $row['tujuan']; ?></td>
    <td><?= $row['perihal']; ?></td>
    <td><?= $row['status']; ?></td>
    <td><?= $row['tanggal_surat']; ?></td>

    <td>
        <?php if(!empty($row['file_surat'])) : ?>
            <a href="../upload/<?= $row['file_surat']; ?>" target="_blank" class="btn btn-info btn-sm">
                Lihat File
            </a>
        <?php else : ?>
            <span class="text-muted">Tidak Ada</span>
        <?php endif; ?>
    </td>

    <td>
        <a href="edit_surat.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
            Edit
        </a>

        <a href="hapus.php?id=<?= $row['id']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus data ini?')">
            Hapus
        </a>
    </td>
</tr>

<?php } ?>

</tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>