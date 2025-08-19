<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$judul 		= addslashes($_POST['judul']);
$deskripsi 	= addslashes($_POST['deskripsi']);
$img_name	= addslashes($_FILES['img']['name']);
$img = $_FILES['img'];

echo $_FILES['img']['name'];
if($_FILES['img']['name']==""){
    $sql = mysqli_query($conn,
    		"UPDATE `tb_wisata` 
            SET 
                `kategori_wisata`='$_POST[kategori_wisata]',
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `maps`='$_POST[maps]'
            WHERE `id_wisata`='$_POST[id_wisata]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Wisata";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_wisata` 
            SET 
                `kategori_wisata`='$_POST[kategori_wisata]',
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `maps`='$_POST[maps]'
            WHERE `id_wisata`='$_POST[id_wisata]'";
    	}
}else{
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
    		"UPDATE `tb_wisata` 
            SET 
                `kategori_wisata`='$_POST[kategori_wisata]',
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `img`='$img_name',
                `maps`='$_POST[maps]'
            WHERE `id_wisata`='$_POST[id_wisata]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Wisata";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_wisata` 
            SET 
                `kategori_wisata`='$_POST[kategori_wisata]',
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `img`='$img_name',
                `maps`='$_POST[maps]'
            WHERE `id_wisata`='$_POST[id_wisata]'";
    	}
    }
}


?>