<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$sql = mysqli_query($conn,"UPDATE `tb_produk` SET 
    `desk`='$_POST[desk]',
    `clasic`='$_POST[clasic]',
    `silver`='$_POST[silver]',
    `gold`='$_POST[gold]',
    `platinum`='$_POST[platinum]',
    `updated_at`=NOW(),
    `updated_by`='$kode_admin' 
WHERE `kode_produk`='$_POST[kode_produk]'
");
if ($sql) {
	$_SESSION['msg']="Berhasil Meng-update Data Produk";
    $_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	echo "UPDATE `tb_produk` SET 
	`desk`='$_POST[desk]',
    `clasic`='$_POST[clasic]',
    `silver`='$_POST[silver]',
    `gold`='$_POST[gold]',
    `platinum`='$_POST[platinum]',
    `updated_at`=NOW(),
    `updated_by`='$kode_admin'  
WHERE `kode_produk`='$_POST[kode_produk]'";
}
?>