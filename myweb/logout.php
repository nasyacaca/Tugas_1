<?php
session_start();

// hapus semua session
session_unset();
session_destroy();

// arahkan ke login atau home
header("Location: index.php?hal=home");
exit;
?>