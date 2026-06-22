<?php
require_once '../config/database.php';
session_start();
    // Nyalakan mesin gelang
    // Cek: punya gelang VIP? Kalau tidak, tendang ke login!
    if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
    }

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM surat WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nomor_surat   = $_POST['nomor_surat'];
    $tanggal_surat = $_POST['tanggal_surat'];
    $pengirim      = $_POST['pengirim'];
    $tujuan        = $_POST['tujuan'];
    $perihal       = $_POST['perihal'];
    $status        = $_POST['status'];

    $file_surat = $row['file_surat'];

    // Jika upload file baru
    if($_FILES['file_surat']['name'] != ''){

        $namaFile = time() . "_" . $_FILES['file_surat']['name'];
        $tmpFile  = $_FILES['file_surat']['tmp_name'];

        move_uploaded_file(
            $tmpFile,
            "../upload/".$namaFile
        );

        // Hapus file lama
        if($row['file_surat'] != '' && file_exists("../upload/".$row['file_surat'])){
            unlink("../upload/".$row['file_surat']);
        }

        $file_surat = $namaFile;
    }

    $query = mysqli_query($koneksi,"
        UPDATE surat SET
            nomor_surat   = '$nomor_surat',
            tanggal_surat = '$tanggal_surat',
            pengirim      = '$pengirim',
            tujuan        = '$tujuan',
            perihal       = '$perihal',
            status        = '$status',
            file_surat    = '$file_surat'
        WHERE id='$id'
    ");

    if($query){
        echo "
        <script>
            alert('Data berhasil diubah');
            window.location='dashboard.php';
        </script>";
    }else{
        echo "
        <script>
            alert('Data gagal diubah');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Surat</title>
<link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container-td">

<h2>✏️ Edit Data Surat</h2>

<form method="POST" enctype="multipart/form-data">

    <div class="form-group-td">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat"
        value="<?= $row['nomor_surat']; ?>" required>
    </div>

    <div class="form-group-td">
        <label>Tanggal Surat</label>
        <input type="date" name="tanggal_surat"
        value="<?= $row['tanggal_surat']; ?>" required>
    </div>

    <div class="form-group-td">
        <label>Pengirim</label>
        <input type="text" name="pengirim"
        value="<?= $row['pengirim']; ?>" required>
    </div>

    <div class="form-group-td">
        <label>Tujuan</label>
        <input type="text" name="tujuan"
        value="<?= $row['tujuan']; ?>">
    </div>

    <div class="form-group-td">
        <label>Perihal</label>
        <textarea name="perihal" rows="4" required><?= $row['perihal']; ?></textarea>
    </div>

    <div class="form-group-td">
        <label>Status</label>
        <select name="status">
            <option value="Masuk" <?= ($row['status']=='Masuk') ? 'selected' : ''; ?>>
                Masuk
            </option>
            <option value="Keluar" <?= ($row['status']=='Keluar') ? 'selected' : ''; ?>>
                Keluar
            </option>
        </select>
    </div>

    <div class="form-group-td">
        <label>Upload File Baru (Opsional)</label>
        <input type="file" name="file_surat">

        <?php if($row['file_surat'] != ''){ ?>
            <div class="file-info">
                File saat ini:
                <a href="../upload/<?= $row['file_surat']; ?>" target="_blank" style="text-decoration: none; color: #000;">
                    <?= $row['file_surat']; ?>
                </a>
            </div>
        <?php } ?>
    </div>

    <button type="submit" name="update" class="btn-td">
        Update
    </button>

    <a href="dashboard.php" class="btn-kembali">
        Kembali
    </a>

</form>

</div>

</body>
</html>