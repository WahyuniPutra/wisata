<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$img_name	= addslashes($_FILES['img']['name']);

$img = $_FILES['img'];

// print_r($_FILES);
// 	echo "<hr>";
// 	print_r($_POST);

// $kode_user = $_SESSION['data']['kode_user'];

$uploadGambar = uploadGambar($img,"../../../uploads/images/gallery",2);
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
		"INSERT INTO `tb_gallery_wisata`
			(`id_wisata`, `img`, `created_at`)
		VALUES 
			('$_POST[id_wisata]','$img_name',NOW())
	");

	if ($sql) {
		$_SESSION['msg']="Berhasil Menambah Data Gallery";
		$_SESSION['alert']="success";
		header("location:".$_SERVER['HTTP_REFERER']);
	}else{
		echo "INSERT INTO `tb_gallery_wisata`
			(`id_wisata`, `img`, `created_at`)
		VALUES 
			('$_POST[id_wisata]','$img_name',NOW())";
	}
}
?>