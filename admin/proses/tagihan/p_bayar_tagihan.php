<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$token = "";
$codeAlphabet= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$codeAlphabet.= "0123456789";
$alp = strlen($codeAlphabet) - 1;
for ($i=0; $i < 4; $i++) {
	$token .= $codeAlphabet[mt_rand(0, $alp)];
}
$kode_tagihan = date("Ymd").$token;
$tgl_bayar = newDateBack($_POST['tgl_bayar']);
$referensi = json_encode($_POST['ck'],true);

$sql = mysqli_query($conn,
    "INSERT INTO `tb_tagihan`(`kode_tagihan`, `kode_member`,`tgl_bayar`, `referensi`, `total_bayar`, `status`, `created_at`, `created_by`, `is_deleted`) 
    VALUES ('$kode_tagihan','$_POST[kode_member]','$tgl_bayar','$referensi','$_POST[total]',1,NOW(),'$kode_admin',0)");
if ($sql) {
    foreach($_POST['ck'] as $ck){
        $kode_transaksi = explode (",",$ck)[0];
        mysqli_query($conn,"UPDATE `tb_transaksi` SET `paid_off`='1' WHERE kode_transaksi='$kode_transaksi'");
    }
    $_SESSION['msg']="Berhasil Membayar Tagihan";
	$_SESSION['alert']="success";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "INSERT INTO `tb_tagihan`(`kode_tagihan`, `kode_member`,`tgl_bayar`, `referensi`, `total_bayar`, `status`, `created_at`, `created_by`, `is_deleted`) 
    VALUES ('$kode_tagihan','$_POST[kode_member]','$tgl_bayar','$referensi','$_POST[total]',1,NOW(),'$kode_admin',0)";
}
?>