<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"UPDATE `tb_member` SET `is_deleted`='1' WHERE kode_member='$_GET[kode_member]'");
if ($sql) {
	$_SESSION['msg']="Berhasil Menghapus Member";
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_member` SET `status`='1' WHERE kode_member='$_GET[kode_member]'";
}
?>