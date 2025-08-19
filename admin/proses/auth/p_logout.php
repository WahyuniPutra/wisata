<?php
session_start();
// session_unset();
// session_destroy();
unset($_SESSION['data_admin']); 
header("location:../../login.php?alertl=success&msgl=Selamat anda berhasil logout");
?>