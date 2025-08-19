<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$judul 		= addslashes($_POST['judul']);
$kegiatan 	= addslashes($_POST['kegiatan']);
$img_name	= addslashes($_FILES['img']['name']);
$img = $_FILES['img'];

echo $_FILES['img']['name'];
if($_FILES['img']['name']==""){
    $sql = mysqli_query($conn,
    		"UPDATE `tb_rekomen_kegiatan_wisata` 
            SET 
                `judul`='$judul',
                `kegiatan`='$kegiatan'
            WHERE `id_rkw`='$_POST[id_rkw]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Rekomendasi Kegiatan";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_rekomen_kegiatan_wisata` 
            SET 
                `judul`='$judul',
                `kegiatan`='$kegiatan'
            WHERE `id_rkw`='$_POST[id_rkw]'";
    	}
}else{
    $uploadGambar = uploadGambar($img,"../../../uploads/images/rekomendasi_kegiatan",2);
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
    		"UPDATE `tb_rekomen_kegiatan_wisata` 
            SET 
                `judul`='$judul',
                `kegiatan`='$kegiatan',
                `img`='$img_name'
            WHERE `id_rkw`='$_POST[id_rkw]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Rekomendasi Kegiatan";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_rekomen_kegiatan_wisata` 
            SET 
                `judul`='$judul',
                `kegiatan`='$kegiatan',
                `img`='$img_name'
            WHERE `id_rkw`='$_POST[id_rkw]'";
    	}
    }
}


?>