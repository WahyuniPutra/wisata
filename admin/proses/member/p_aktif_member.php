<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"UPDATE `tb_member` SET `status`='$_GET[st]' WHERE kode_member='$_GET[kode_member]'");
if ($sql) {
	if($_GET['st']=="1"){
		$_SESSION['msg']="Berhasil Mengaktifkan Member";
	}else{
		$_SESSION['msg']="Berhasil Menonaktifkan Member";
	}
	
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_member` SET `status`='1' WHERE kode_member='$_GET[kode_member]'";
}
?>