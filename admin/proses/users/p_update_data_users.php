<?php
session_start();
include '../../../config/koneksi.php';
$kode_user = $_SESSION['data_users']['kode_user'];
if (empty($_POST['password'])) {
	$password = "";
}else{
	$password = ",`password`='$_POST[password]'";
}
$sql = mysqli_query($conn,"
	UPDATE `tb_users` SET `sebagai`='$_POST[sebagai]',`username`='$_POST[username]' $password,`updated_at`=NOW(),`updated_by`='$kode_users' WHERE `kode_user`='$_POST[kode_user]'
");
if ($sql) {
	$_SESSION['msg']="Berhasil Meng-update Data Users";
    $_SESSION['alert']="success";
	header("location:../../index.php?menu=users&content=data_users");
}else{
	echo "UPDATE `tb_users` SET `sebagai`='$_POST[sebagai]',`username`='$_POST[username]' $password,`updated_at`=NOW(),`updated_by`='$kode_users' WHERE `kode_users`='$_POST[kode_user]'
";
}
?>