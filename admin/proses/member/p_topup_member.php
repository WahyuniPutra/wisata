<?php
session_start();
include '../../../config/connection.php';
$kode_admin = $_SESSION['data_admin']['kode_admin'];
$token = "";
$codeAlphabet= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
$codeAlphabet.= "0123456789";
$alp = strlen($codeAlphabet) - 1;
for ($i=0; $i < 4; $i++) {
	$token .= $codeAlphabet[mt_rand(0, $alp)];
}
$kode_cash_flow = date("Ymd").$token;
$sql = mysqli_query($conn,
    "INSERT INTO `tb_cash_flow`
        (`kode_cash_flow`,`kode_member`, `type_case_flow`, `debit_kredit`, `nominal`, `kode_transaksi`, `created_at`, `created_by`, `is_deleted`) 
    VALUES 
        ('$kode_cash_flow','$_POST[kode_member]','0','1','$_POST[nominal]','',NOW(),'$kode_admin',0)
");
if ($sql) {
    $newSaldo = $_POST['saldo_limit']+$_POST['nominal'];
    $sql2=mysqli_query($conn,
        "UPDATE tb_member SET `saldo_limit`='$newSaldo' WHERE kode_member = '$_POST[kode_member]'
    ");
    if($sql2){
        $_SESSION['msg']="Berhasil melakukan topup saldo";
        $_SESSION['alert']="success";
        header("location:".$_SERVER['HTTP_REFERER']);
    }else{
        echo "UPDATE tb_member SET `saldo_limit`='$newSaldo' WHERE kode_member = '$_POST[kode_member]'
        ";
    }
	
}else{
	echo "INSERT INTO `tb_cash_flow`
    (`kode_cash_flow`,`kode_member`, `type_case_flow`, `debit_kredit`, `nominal`, `kode_transaksi`, `created_at`, `created_by`, `is_deleted`) 
VALUES 
    ('$kode_cash_flow','$_POST[kode_member]','0','1','$_POST[nominal]','',NOW(),'$kode_admin',0)";
}
?>