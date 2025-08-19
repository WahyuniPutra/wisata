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
$sql = mysqli_query($conn,
	"INSERT INTO `tb_produk`(`kode_produk`, `buyer_sku_code`, `clasic`, `silver`, `gold`, `platinum`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$kode_produk','$_POST[buyer_sku_code]','$_POST[clasic]','$_POST[silver]','$_POST[gold]','$_POST[platinum]',0,NOW(),'$kode_admin','0000-000-00 00:00:00','','0')
");
if ($sql) {
	$_SESSION['msg']="Berhasil Menambah Data Desa/Kelurahan";
    $_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	// header("location:../../index.php?menu=desa&content=data_desa");
	echo "INSERT INTO `tb_produk`(`kode_produk`, `buyer_sku_code`, `clasic`, `silver`, `gold`, `platinum`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`, `is_deleted`)
	VALUES ('$kode_produk','$_POST[buyer_sku_code]','$_POST[clasic]','$_POST[silver]','$_POST[gold]','$_POST[platinum]',0,NOW(),'$kode_admin','0000-000-00 00:00:00','','0')";
}
?>