
<?php
require_once '../config/database.php';
session_start();
    // Nyalakan mesin gelang
    // Cek: punya gelang VIP? Kalau tidak, tendang ke login!
    if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
    }

if(isset($_POST['simpan'])){

    $nomor_surat   = $_POST['nomor_surat'];
    $tanggal_surat = $_POST['tanggal_surat'];
    $pengirim      = $_POST['pengirim'];
    $tujuan        = $_POST['tujuan'];
    $perihal       = $_POST['perihal'];
    $status        = $_POST['status'];

    $file_surat = "";

    // Upload file
    if($_FILES['file_surat']['name'] != ''){

        $namaFile = time() . "." . $_FILES['file_surat']['name'];
        $tmpFile  = $_FILES['file_surat']['tmp_name'];

        move_uploaded_file(
            $tmpFile,
            "../upload/".$namaFile
        );

        $file_surat = $namaFile;
    }

    $query = mysqli_query($koneksi," INSERT INTO surat( nomor_surat, tanggal_surat, pengirim, tujuan, perihal, status, file_surat )
        VALUES ( '$nomor_surat', '$tanggal_surat', '$pengirim', '$tujuan', '$perihal', '$status', '$file_surat' ) ");

    if($query){ 
        echo " <script> alert('Data berhasil disimpan');
        window.location='dashboard.php'; </script>";
    }else{
        echo "
        <script>
        alert('Data gagal disimpan');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Surat</title>
<link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container-td">

<h2>📄 Tambah Data Surat</h2>

<form method="POST" enctype="multipart/form-data">

    <div class="form-group-td">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" required>
    </div>

    <div class="form-group-td">
        <label>Tanggal Surat</label>
        <input type="date" name="tanggal_surat" required>
    </div>

    <div class="form-group-td">
        <label>Pengirim</label>
        <input type="text" name="pengirim" required>
    </div>

    <div class="form-group-td">
        <label>Tujuan</label>
        <input type="text" name="tujuan">
    </div>

    <div class="form-group-td">
        <label>Perihal</label>
        <textarea name="perihal" rows="4" required></textarea>
    </div>

    <div class="form-group-td">
        <label>Status</label>
        <select name="status">
            <option value="Masuk">Masuk</option>
            <option value="Keluar">Keluar</option>
            
        </select>
    </div>

    <div class="form-group-td">
        <label>Upload File Surat (PDF)</label>
        <input type="file" name="file_surat">
    </div>

    <button type="submit" name="simpan" class="btn-td">
        Simpan
    </button>

    <a href="dashboard.php" class="btn-kembali">
        Kembali
    </a>

</form>

</div>

</body>
</html>

