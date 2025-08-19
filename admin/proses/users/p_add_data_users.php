<?php
session_start();
include '../../../config/koneksi.php';
// $token = "";
// $codeAlphabet= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
// $codeAlphabet.= "0123456789";
// $alp = strlen($codeAlphabet) - 1;
// for ($i=0; $i < 8; $i++) {
// 	$token .= $codeAlphabet[mt_rand(0, $alp)];
// }
// $token = $_POST['kode_user'];
$kode_users = $_SESSION['data_users']['kode_users'];
$sql = mysqli_query($conn,"
	INSERT INTO `tb_users`(`kode_user`, `sebagai`,`username`, `password`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$_POST[kode_user]','$_POST[sebagai]','$_POST[username]','$_POST[password]',NOW(),'$kode_users','0000-000-00 00:00:00','','0')
");
if ($sql) {
	$_SESSION['msg']="Berhasil Menambah Data Users";
    $_SESSION['alert']="success";
	header("location:../../index.php?menu=users&content=data_users");
}else{
	// header("location:../../index.php?menu=users&content=data_users");
	echo "INSERT INTO `tb_users`(`kode_users`, `sebagai`,`username`, `password`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$_POST[kode_users]','$_POST[sebagai]','$_POST[username]','$_POST[password]',NOW(),'$kode_users','0000-000-00 00:00:00','','0')";
}
?>