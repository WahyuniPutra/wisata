<?php
$servername = "localhost:3307";
// $servername = "localhost:3307";
$username 	= "root";
$password 	= "";
$database 	= "db_wisata";
// $servername = "localhost";
// $username 	= "itedomyi_user";
// $password 	= "y1L@P8*i*$#s";
// $database 	= "itedomyi_ppob";

// untuk tulisan bercetak tebal silakan sesuaikan dengan detail database Anda
// membuat koneksi
$conn = mysqli_connect($servername, $username, $password, $database);
// mengecek koneksi
if ($conn) {
	// echo "Koneksi berhasil";
}else{
	"Koneksi gagal: " . mysqli_connect_error();
}
?>