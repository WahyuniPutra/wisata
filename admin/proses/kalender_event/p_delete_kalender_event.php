<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_kalender_event` WHERE id_kalender_event='$_GET[id_kalender_event]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_kalender_event` WHERE id_kalender_event='$_GET[id_kalender_event]'";
}
?>