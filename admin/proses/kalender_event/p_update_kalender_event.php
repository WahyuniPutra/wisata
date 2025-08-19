<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$judul 		= addslashes($_POST['judul']);
$deskripsi 	= addslashes($_POST['deskripsi']);
$maps 	= addslashes($_POST['maps']);
$img_name	= addslashes($_FILES['img']['name']);
$dari 	= newDateFormat($_POST['dari']);
$sampai 	= newDateFormat($_POST['sampai']);
$img = $_FILES['img'];

echo $_FILES['img']['name'];
if($_FILES['img']['name']==""){
    $sql = mysqli_query($conn,
    		"UPDATE `tb_kalender_event` 
            SET 
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `dari`='$dari',
                `sampai`='$sampai',
                `maps`='$maps'
            WHERE `id_kalender_event`='$_POST[id_kalender_event]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Wisata";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_kalender_event` 
            SET 
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `dari`='$dari',
                `sampai`='$sampai',
                `maps`='$maps'
            WHERE `id_kalender_event`='$_POST[id_kalender_event]'";
    	}
}else{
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
    		"UPDATE `tb_kalender_event` 
            SET 
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `dari`='$dari',
                `sampai`='$sampai',
                `img`='$img_name',
                `maps`='$maps'
            WHERE `id_kalender_event`='$_POST[id_kalender_event]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Wisata";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_kalender_event` 
            SET 
                `judul`='$judul',
                `deskripsi`='$deskripsi',
                `dari`='$dari',
                `sampai`='$sampai',
                `img`='$img_name',
                `maps`='$maps'
            WHERE `id_kalender_event`='$_POST[id_kalender_event]'";
    	}
    }
}


?>