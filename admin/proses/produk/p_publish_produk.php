<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"UPDATE `tb_produk` SET `status`='1' WHERE kode_produk='$_GET[kode_produk]'");
if ($sql) {
	$_SESSION['msg']="Berhasil Publish Produk";
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_produk` SET `status`='1' WHERE kode_produk='$_GET[kode_produk]'";
}
?>