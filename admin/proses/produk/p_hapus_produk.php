<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"DELETE FROM  `tb_produk` WHERE `kode_produk` = '$_GET[kode_produk]'");
if ($sql) {
	$_SESSION['msg']="Berhasil Menghapus Data Produk";
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_produk` 
	SET `is_deleted` = 1,`updated_at`=NOW(),`updated_by`='$kode_admin' WHERE `kode_produk` = '$_GET[kode_produk]'";
}
?>