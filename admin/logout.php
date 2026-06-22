<?php
// ==============================================
// FILE: admin/logout.php
// Lepas gelang VIP! (Logout)
// ==============================================

session_start();
session_destroy(); // Hancurkan gelang!
header("Location: login.php");
exit;
?>