<?php
session_start();
include '../../../config/connection.php';
$token = "";
$codeAlphabet= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$codeAlphabet.= "0123456789";
$alp = strlen($codeAlphabet) - 1;
for ($i=0; $i < 10; $i++) {
	$token .= $codeAlphabet[mt_rand(0, $alp)];
}
$kode_produk = "PR".$token;
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$password = md5($_POST['password']);
$sql = mysqli_query($conn,
    "INSERT INTO `tb_member`(`kode_member`, `type_member`, `kode_class`, `nama`,`jk`, `hp`,`username`, `password`, `status`, `saldo_limit`, `photo`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$_POST[kode_member]','$_POST[type_member]','$_POST[kode_class]','$_POST[nama]','$_POST[jk]','$_POST[hp]','$_POST[username]','$password',0,'$_POST[saldo_limit]','',NOW(),'$kode_admin','0000-000-00 00:00:00','','0')
");
if ($sql) {
	$_SESSION['msg']="Berhasil Menambah Data Member";
    $_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	// header("location:../../index.php?menu=desa&content=data_desa");
	echo "INSERT INTO `tb_member`(`kode_member`, `type_member`, `kode_class`, `nama`,`jk`, `hp`,`username`, `password`, `status`, `saldo_limit`, `photo`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$_POST[kode_member]','$_POST[type_member]','$_POST[kode_class]','$_POST[nama]','$_POST[jk]','$_POST[hp]','$_POST[username]','$password',0,'$_POST[saldo_limit]','',NOW(),'$kode_admin','0000-000-00 00:00:00','','0')
";
}
?>