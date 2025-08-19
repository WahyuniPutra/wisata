<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_rules` WHERE id_rules='$_GET[id_rules]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Rules Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_rules` WHERE id_rules='$_GET[id_rules]'";
}
?>