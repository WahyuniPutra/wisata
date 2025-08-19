<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
if($_POST['password']!=""){
    $password = md5($_POST['password']);
    $psw = "`password`='$password',";
}else{
    $psw = "";
}
$sql = mysqli_query($conn,"UPDATE `tb_member` SET 
    `nama`='$_POST[nama]',
    `jk`='$_POST[jk]',
    `hp`='$_POST[hp]',
    `type_member`='$_POST[type_member]',
    `kode_class`='$_POST[kode_class]',
    `username`='$_POST[username]',
    $psw
    `saldo_limit`='$_POST[saldo_limit]',
    `updated_at`=NOW(),
    `updated_by`='$kode_admin' 
WHERE `kode_member`='$_POST[kode_member]'
");
if ($sql) {
	$_SESSION['msg']="Berhasil Meng-update Data Member";
    $_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_member` SET 
    `nama`='$_POST[nama]',
    `jk`='$_POST[jk]',
    `hp`='$_POST[hp]',
    `type_member`='$_POST[type_member]',
    `kode_class`='$_POST[kode_class]',
    `username`='$_POST[username]',
    $psw
    `saldo_limit`='$_POST[saldo_limit]',
    `updated_at`=NOW(),
    `updated_by`='$kode_admin' 
WHERE `kode_member`='$_POST[kode_member]'";
}
?>