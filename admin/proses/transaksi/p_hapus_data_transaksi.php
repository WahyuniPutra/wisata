<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"UPDATE `tb_transaksi` SET `is_deleted`='1' WHERE kode_transaksi='$_GET[kode_transaksi]'");
if ($sql) {
	$_SESSION['msg']="Berhasil Menghapus Data Transaksi";
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "DELETE `tb_transaksi` WHERE `kode_transaksi` = '$_GET[kode_transaksi]'";
}
?>