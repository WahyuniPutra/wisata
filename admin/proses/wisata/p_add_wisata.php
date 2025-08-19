<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$judul 		= addslashes($_POST['judul']);
$deskripsi 	= addslashes($_POST['deskripsi']);
// $desk_barang 	= $_POST['desk_barang'];
// $kode_kategori 	= $_POST['kode_kategori'];
// $stok 	= $_POST['stok'];
// $berat 	= $_POST['berat'];
// $harga 			= preg_replace("/[^0-9]/", "", $_POST['harga']);
$img_name	= addslashes($_FILES['img']['name']);

$img = $_FILES['img'];

print_r($_FILES);
	echo "<hr>";
	print_r($_POST);

// $kode_user = $_SESSION['data']['kode_user'];

$uploadGambar = uploadGambar($img,"../../../uploads/images/wisata",2);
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
		"INSERT INTO `tb_wisata`
			(`kategori_wisata`, `judul`, `deskripsi`, `img`, `maps`, `created_at`)
		VALUES 
			('$_POST[kategori_wisata]','$judul','$deskripsi','$img_name','$_POST[maps]',NOW())
	");

	if ($sql) {
		$_SESSION['msg']="Berhasil Menambah Data Wisata";
		$_SESSION['alert']="success";
		header("location:".$_SERVER['HTTP_REFERER']);
	}else{
// 		// die($sql);

		echo "INSERT INTO `tb_wisata`
			(`kategori_wisata`, `judul`, `deskripsi`, `img`, `maps`, `created_at`)
		VALUES 
			('$_POST[kategori_wisata]','$judul','$deskripsi','$img_name','$_POST[maps]',NOW())";
	}
}
?>