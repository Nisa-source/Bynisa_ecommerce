<?php
// logout.php
session_start();
session_unset();
session_destroy();

// Tendang kembali ke halaman landing page awal dengan pesan sukses
header("Location: index.php?status=success&msg=Anda telah berhasil keluar dari workspace belanja.");
exit();
?>