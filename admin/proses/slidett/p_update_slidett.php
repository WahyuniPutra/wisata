<?php
session_start();
include '../../../config/connection.php';
include '../../../config/function.php';
$img_name	= addslashes($_FILES['img']['name']);
$img = $_FILES['img'];

$uploadGambar = uploadGambar($img,"../../../uploads/images/slidett",5);
if ($uploadGambar == "overSize") {
    $_SESSION['msg']="Ukuran foto terlalu besar. Maksimal 5MB";
    $_SESSION['alert']="warning";
    header("location:".$_SERVER['HTTP_REFERER']);
}elseif ($uploadGambar == "notExt") {
    $_SESSION['msg']="Extensi yang diperbolehkan adalah PNG,JPG,JPEG";
    $_SESSION['alert']="warning";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    $sql = mysqli_query($conn,
        "UPDATE `tb_slide_tt` 
        SET 
            `img`='$img_name'
        WHERE `id_slide_tt`='$_POST[id_slide_tt]'
    ");
    if ($sql) {
        $_SESSION['msg']="Berhasil Meng-Update Data Slide";
        $_SESSION['alert']="success";
        header("location:".$_SERVER['HTTP_REFERER']);
    }else{
        echo "UPDATE `tb_slide_tt` 
        SET 
            `img`='$img_name'
        WHERE `id_slide_tt`='$_POST[id_slide_tt]'";
    }
}


?>