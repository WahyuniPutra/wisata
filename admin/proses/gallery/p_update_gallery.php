<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$gallery 		= addslashes($_POST['gallery']);
$desk_gallery 	= addslashes($_POST['desk_gallery']);
$img_name	= addslashes($_FILES['img']['name']);
$img = $_FILES['img'];

echo $_FILES['img']['name'];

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
        "UPDATE `tb_gallery_wisata` 
        SET 
            `img`='$img_name'
        WHERE `id_gallery_wisata`='$_POST[id_gallery_wisata]'
    ");

    if ($sql) {
        $_SESSION['msg']="Berhasil Meng-Update Data Gallery";
        $_SESSION['alert']="success";
        header("location:".$_SERVER['HTTP_REFERER']);
    }else{
        echo "UPDATE `tb_gallery_wisata` 
        SET
            `img`='$img_name'
        WHERE `id_gallery_wisata`='$_POST[id_gallery_wisata]'";
    }
}



?>