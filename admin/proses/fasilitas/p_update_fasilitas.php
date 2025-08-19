<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$fasilitas 		= addslashes($_POST['fasilitas']);
$desk_fasilitas 	= addslashes($_POST['desk_fasilitas']);
$img_name	= addslashes($_FILES['img']['name']);
$img = $_FILES['img'];

echo $_FILES['img']['name'];
if($_FILES['img']['name']==""){
    $sql = mysqli_query($conn,
    		"UPDATE `tb_fasilitas_wisata` 
            SET 
                `fasilitas`='$fasilitas',
                `desk_fasilitas`='$desk_fasilitas'
            WHERE `id_fasilitas_wisata`='$_POST[id_fasilitas_wisata]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Wisata";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_fasilitas_wisata` 
            SET 
                `kategori_fasilitas_wisata`='$_POST[kategori_fasilitas_wisata]',
                `fasilitas`='$fasilitas',
                `desk_fasilitas`='$desk_fasilitas'
            WHERE `id_fasilitas_wisata`='$_POST[id_fasilitas_wisata]'";
    	}
}else{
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
    		"UPDATE `tb_fasilitas_wisata` 
            SET 
                `fasilitas`='$fasilitas',
                `desk_fasilitas`='$desk_fasilitas',
                `img`='$img_name'
            WHERE `id_fasilitas_wisata`='$_POST[id_fasilitas_wisata]'
    	");
    
    	if ($sql) {
    		$_SESSION['msg']="Berhasil Meng-Update Data Fasilitas";
    		$_SESSION['alert']="success";
    		header("location:".$_SERVER['HTTP_REFERER']);
    	}else{
    		echo "UPDATE `tb_fasilitas_wisata` 
            SET
                `fasilitas`='$fasilitas',
                `desk_fasilitas`='$desk_fasilitas',
                `img`='$img_name'
            WHERE `id_fasilitas_wisata`='$_POST[id_fasilitas_wisata]'";
    	}
    }
}


?>