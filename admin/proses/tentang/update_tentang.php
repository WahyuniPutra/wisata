<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$tentang 		= addslashes($_POST['tentang']);

$sql = mysqli_query($conn,
    "UPDATE `tb_tentang` 
    SET 
        `tentang`='$tentang'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Meng-Update Tentang";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "UPDATE `tb_tentang` 
    SET 
        `tentang`='$tentang'";
}
?>