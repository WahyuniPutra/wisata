<?php
session_start();
include '../../../config/koneksi.php';
$kode_users = $_SESSION['data_users']['kode_users'];
$sql = mysqli_query($conn,"
	UPDATE `tb_users` 
	SET `is_deleted` = 1,`updated_at`=NOW(),`updated_by`='$kode_users' WHERE `kode_user` = '$_GET[kode_user]'
");
if ($sql) {
	$_SESSION['msg']="Berhasil Menghapus Data Users";
	$_SESSION['alert']="success";
	header("location:../../index.php?menu=users&content=data_users");
}else{
	echo "UPDATE `tb_users` 
	SET `is_deleted` = 1,`updated_at`=NOW(),`updated_by`='$kode_users' WHERE `kode_users` = '$_GET[kode_users]'";
}
?>