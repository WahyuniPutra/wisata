<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$judul 		= addslashes($_POST['judul']);
$deskripsi 	= addslashes($_POST['deskripsi']);
$maps 	= addslashes($_POST['maps']);
$dari 	= newDateFormat($_POST['dari']);
$sampai 	= newDateFormat($_POST['sampai']);
$img_name	= addslashes($_FILES['img']['name']);

$img = $_FILES['img'];


$uploadGambar = uploadGambar($img,"../../../uploads/images/kalender_event",2);
if ($uploadGambar == "overSize") {
    $_SESSION['msg']="Ukuran foto terlalu besar. Minimal 2MB";
	$_SESSION['alert']="warning";
	header("location:".$_SERVER['HTTP_REFERER']);
}elseif ($uploadGambar == "notExt") {
    $_SESSION['msg']="Extensi yang diperbolehkan adalah PNG,JPG,JPEG";
	$_SESSION['alert']="warning";
	header("location:".$_SERVER['HTTP_REFERER']);
}else{
	$sql = mysqli_query($conn,
		"INSERT INTO `tb_kalender_event`
			(`judul`, `deskripsi`, `img`,`dari`,`sampai`,`maps`,`created_at`)
		VALUES 
			('$judul','$deskripsi','$img_name','$dari','$sampai','$maps',NOW())
	");

	if ($sql) {
		$_SESSION['msg']="Berhasil Menambah Data Kalender Event";
		$_SESSION['alert']="success";
		header("location:".$_SERVER['HTTP_REFERER']);
	}else{
		echo "INSERT INTO `tb_kalender_event`
			(`judul`, `deskripsi`, `img`,`dari`,`sampai`,`maps`,`created_at`)
		VALUES 
			('$judul','$deskripsi','$img_name','$dari','$sampai','$maps',NOW())";
	}
}
?>