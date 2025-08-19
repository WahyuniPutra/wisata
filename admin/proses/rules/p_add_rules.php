<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$number 		= addslashes($_POST['number']);
$rules 	= addslashes($_POST['rules']);

$sql = mysqli_query($conn,
		"INSERT INTO `tb_rules`
			(`number`, `rules`, `created_at`)
		VALUES 
			('$number','$rules',NOW())
	");

	if ($sql) {
		$_SESSION['msg']="Berhasil Menambah Data Rules";
		$_SESSION['alert']="success";
		header("location:".$_SERVER['HTTP_REFERER']);
	}else{
		echo "INSERT INTO `tb_rules`
			(`number`, `rules`, `created_at`)
		VALUES 
			('$number','$rules',NOW())
		";
	}
?>