<?php
require_once 'config/database.php';

if(isset($_GET['keyword']) && $_GET['keyword'] != ''){

    $keyword = mysqli_real_escape_string(
        $koneksi,
        $_GET['keyword']
    );

    $data = mysqli_query($koneksi,
    "SELECT * FROM surat WHERE nomor_surat LIKE '%$keyword%' ORDER BY id DESC");

}else{

    $data = mysqli_query($koneksi, "SELECT * FROM surat ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Arsip Surat</title>
<link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="navbar-atas">
    <div class="logo">
        📨 Arsip Surat
    </div>

    <div class="menu">
        <a href="admin/dashboard.php">Dashboard</a>
        
    </div>
</div>



<div class="container">
    <div class="header">
        <h2>📄 Sistem Arsip Surat</h2><br>
        <form method="GET" style="margin-bottom:20px;">
    <input type="text" name="keyword" placeholder="Cari Nomor Surat..." value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>"
           style="padding:10px; width:300px; border:1px solid #ccc; border-radius:5px;">

    <button type="submit" style="padding:10px 15px; background:#0d6efd; color:white; border:none; border-radius:5px;">
        Cari
    </button>

    <a href="index.php" style="padding:10px 15px; background:#6c757d; color:white; text-decoration:none; border-radius:5px;">
        Reset
    </a>
</form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Status</th>
                <th>File</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;

        while($row = mysqli_fetch_assoc($data)){
        ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nomor_surat']; ?></td>
                <td><?= $row['tanggal_surat']; ?></td>
                <td><?= $row['pengirim']; ?></td>
                <td><?= $row['tujuan']; ?></td>
                <td><?= $row['perihal']; ?></td>

                <td>
                    <?php if($row['status']=="Masuk"){ ?>
                        <span class="status-masuk">Masuk</span>
                    <?php } else { ?>
                        <span class="status-keluar">Keluar</span>
                    <?php } ?>
                </td>

                <td>
                    <?php if($row['file_surat']!=""){ ?>
                        <a href="upload/<?= $row['file_surat']; ?>"
                           target="_blank"
                           class="btn-file">
                           Lihat
                        </a>
                    <?php }else{ ?>
                        Tidak Ada
                    <?php } ?>
                </td>

            </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>