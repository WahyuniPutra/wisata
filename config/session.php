<?php 
session_start();
if(isset($_SESSION['member']['kode_member'])){
    $member = $_SESSION['member'];
}else{
    $member = $_COOKIE['member'];
}
?>