<?php
// core-admin/logout.php
session_start();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// Alihkan paksa rute keluar console ke halaman login rahasia admin semula
header("Location: login.php");
exit();
?>