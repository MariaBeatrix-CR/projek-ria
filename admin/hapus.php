<?php

require_once "../config/database.php";
session_start();
    // Nyalakan mesin gelang
    // Cek: punya gelang VIP? Kalau tidak, tendang ke login!
    if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
    }
$id = $_GET['id'];
 // Hapus file upload
    if(!empty($row['file_surat'])){
        $file = "upload/".$row['file_surat'];

        if(file_exists($file)){
            unlink($file);
        }
    }

$query = "DELETE FROM surat WHERE id = $id";
if (mysqli_query($koneksi, $query)) {

header("Location: dashboard.php?pesan=hapus");
exit;
} else {
    echo " Gagal menghapus: " . mysqli_error($koneksi);
}
?>