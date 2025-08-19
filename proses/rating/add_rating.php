<?php
session_start();
include '../../config/connection.php';
include '../../config/function.php';
$email      = addslashes($_POST['email']);
$ulasan  = addslashes($_POST['ulasan']);
$ip=get_client_ip();
if(empty($_POST['rating'])){
    $_SESSION['msg']="Rating belum dipilih";
    $_SESSION['alert']="warning";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    $sql = mysqli_query($conn,
        "INSERT INTO `tb_rating`(`ip`, `id_wisata`,`email`, `ulasan`, `rating`, `created_at`) 
        VALUES ('$ip','$_GET[id_wisata]','$email','$ulasan','$_POST[rating]',NOW())
    ");
    if ($sql) {
        $_SESSION['msg']="Berhasil Memberi Rating & Ulasan";
        $_SESSION['alert']="success";
        header("location:".$_SERVER['HTTP_REFERER']);
    }else{
        // header("location:../../index.php?menu=desa&content=data_desa");
        echo "INSERT INTO `tb_rating`(`ip`, `id_wisata`, `rating`, `created_at`) 
        VALUES ('$ip','$_GET[id_wisata]','$_GET[rating]',NOW())
        ";
    }
}


?>