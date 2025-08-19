<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$fasilitas 		= addslashes($_POST['fasilitas']);
$desk_fasilitas 	= addslashes($_POST['desk_fasilitas']);
$img_name	= addslashes($_FILES['img']['name']);

$img = $_FILES['img'];

// print_r($_FILES);
// 	echo "<hr>";
// 	print_r($_POST);

// $kode_user = $_SESSION['data']['kode_user'];

$uploadGambar = uploadGambar($img,"../../../uploads/images/fasilitas",2);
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
		"INSERT INTO `tb_fasilitas_wisata`
			(`id_wisata`,`fasilitas`, `desk_fasilitas`, `img`, `created_at`)
		VALUES 
			('$_POST[id_wisata]','$fasilitas','$desk_fasilitas','$img_name',NOW())
	");

	if ($sql) {
		$_SESSION['msg']="Berhasil Menambah Data Fasilitas";
		$_SESSION['alert']="success";
		header("location:".$_SERVER['HTTP_REFERER']);
	}else{
// 		// die($sql);

		echo "INSERT INTO `tb_fasilitas_wisata`
			(`fasilitas`, `desk_fasilitas`, `img`, `created_at`)
		VALUES 
			('$fasilitas','$desk_fasilitas','$img_name',NOW())";
	}
}
?>