<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$number 		= addslashes($_POST['number']);
$rules 	= addslashes($_POST['rules']);

$sql = mysqli_query($conn,
    "UPDATE `tb_rules` 
    SET 
        `number`='$number',
        `rules`='$rules'
    WHERE `id_rules`='$_POST[id_rules]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Meng-Update Data Rules Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "UPDATE `tb_rules` 
    SET 
        `number`='$number',
        `rules`='$rules'
    WHERE `id_rules`='$_POST[id_rules]'";
}
?>