<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_rekomen_kegiatan_wisata` WHERE id_rkw='$_GET[id_rkw]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Rekomendasi Kegiatan";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_rekomen_kegiatan_wisata` WHERE id_rkw='$_GET[id_rkw]'";
}
?>