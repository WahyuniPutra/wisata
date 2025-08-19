<?php
function newDate($date){
	return explode('-', $date)[2]."/".explode('-', $date)[1]."/".explode('-', $date)[0];
}
function newDateBack($date){
	return explode('/', $date)[2]."-".explode('/', $date)[1]."-".explode('/', $date)[0];
}
function newDateTime($dateTime){
	$date = explode(' ', $dateTime)[0];
	return explode('-', $date)[2]."/".explode('-', $date)[1]."/".explode('-', $date)[0]." ".explode(' ', $dateTime)[1];
}
function newDateFormat($date){
  $bulan = explode(" ", $date)[1];
  $tanggal = explode(" ", $date)[0];
  $tahun = explode(" ", $date)[2];
  // return $bulan;
  if ($bulan=="Januari") {
    return $tahun."-01-".$tanggal;
  }elseif ($bulan=="Februari") {
    return $tahun."-02-".$tanggal;
  }elseif ($bulan=="Maret") {
    return $tahun."-03-".$tanggal;
  }elseif ($bulan=="April") {
    return $tahun."-04-".$tanggal;
  }elseif ($bulan=="Mei") {
    return $tahun."-05-".$tanggal;
  }elseif ($bulan=="Juni") {
    return $tahun."-06-".$tanggal;
  }elseif ($bulan=="Juli") {
    return $tahun."-07-".$tanggal;
  }elseif ($bulan=="Agustus") {
    return $tahun."-08-".$tanggal;
  }elseif ($bulan=="September") {
    return $tahun."-09-".$tanggal;
  }elseif ($bulan=="Oktober") {
    return $tahun."-10-".$tanggal;
  }elseif ($bulan=="November") {
    return $tahun."-11-".$tanggal;
  }elseif ($bulan=="Desember") {
    return $tahun."-12-".$tanggal;
  }
}
function newDateFormatback($date){
  $bulan = explode("-", $date)[1];
  $tanggal = explode("-", $date)[2];
  $tahun = explode("-", $date)[0];
  if ($bulan=="01") {
    return $tanggal." Januari ".$tahun;
  }elseif ($bulan=="02") {
    return $tanggal." Februari ".$tahun;
  }elseif ($bulan=="03") {
    return $tanggal." Maret ".$tahun;
  }elseif ($bulan=="04") {
    return $tanggal." April ".$tahun;
  }elseif ($bulan=="05") {
    return $tanggal." Mei ".$tahun;
  }elseif ($bulan=="06") {
    return $tanggal." Juni ".$tahun;
  }elseif ($bulan=="07") {
    return $tanggal." Juli ".$tahun;
  }elseif ($bulan=="08") {
    return $tanggal." Agustus ".$tahun;
  }elseif ($bulan=="09") {
    return $tanggal." September ".$tahun;
  }elseif ($bulan=="10") {
    return $tanggal." Oktober ".$tahun;
  }elseif ($bulan=="11") {
    return $tanggal." November ".$tahun;
  }elseif ($bulan=="12") {
    return $tanggal." Desember ".$tahun;
  }else{
    return "Tanggal Error";
  }
}
function newDateFormatback2($date){
  $bulan = explode("-", $date)[1];
  $tanggal = explode("-", $date)[2];
  $tahun = explode("-", $date)[0];
  if ($bulan=="01") {
    return (int)$tanggal." Januari ".$tahun;
  }elseif ($bulan=="02") {
    return (int)$tanggal." Februari ".$tahun;
  }elseif ($bulan=="03") {
    return (int)$tanggal." Maret ".$tahun;
  }elseif ($bulan=="04") {
    return (int)$tanggal." April ".$tahun;
  }elseif ($bulan=="05") {
    return (int)$tanggal." Mei ".$tahun;
  }elseif ($bulan=="06") {
    return (int)$tanggal." Juni ".$tahun;
  }elseif ($bulan=="07") {
    return (int)$tanggal." Juli ".$tahun;
  }elseif ($bulan=="08") {
    return (int)$tanggal." Agustus ".$tahun;
  }elseif ($bulan=="09") {
    return (int)$tanggal." September ".$tahun;
  }elseif ($bulan=="10") {
    return (int)$tanggal." Oktober ".$tahun;
  }elseif ($bulan=="11") {
    return (int)$tanggal." November ".$tahun;
  }elseif ($bulan=="12") {
    return (int)$tanggal." Desember ".$tahun;
  }else{
    return "Tanggal Error";
  }
}
function uploadGambar($file,$root,$size){
	$s = $size*1000000;
	$ekstensi_diperbolehkan	= array('png','jpg','jpeg');
	$nama = $file['name'];
	$x = explode('.', $nama);
	$ekstensi = strtolower(end($x));
	$ukuran	= $file['size'];
	$file_tmp = $file['tmp_name'];	
		if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
		    if($ukuran < $s){			
			     $upload = move_uploaded_file($file_tmp, $root."/".$nama);
			// $query = mysql_query("INSERT INTO upload VALUES(NULL, '$nama')");
			// if($query){
			// 	echo 'FILE BERHASIL DI UPLOAD';
			// }else{
			// 	echo 'GAGAL MENGUPLOAD GAMBAR';
			// }
           if ($upload) {
             return "success";
           }else{
             return "gagale";
           }

			     return "success";
		    }else{
		      return "overSize";		    
        }
	  }else{
			return "notExt";
	  }
}

function kodeAcak($panjang){
  $kode = "";
  $codeAlphabet = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
  $codeAlphabet.= "0123456789";

  $alp = strlen($codeAlphabet) - 1;
  for ($i=0; $i < $panjang; $i++) {
    $kode .= $codeAlphabet[mt_rand(0, $alp)];
  }
  return $kode;
}
function url(){
  return sprintf(
    "%s://%s%s",
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
    $_SERVER['SERVER_NAME'],
    $_SERVER['REQUEST_URI']
  );
}
function kategori($cat){
  if($cat=='0'){
    return "Wisata Alam";
  }elseif($cat=='1'){
    return "Wisata Kuliner";
  }elseif($cat=='2'){
    return "Wisata Sejarah";
  }
}
function get_client_ip() {
  $ipaddress = '';
  if (getenv('HTTP_CLIENT_IP'))
      $ipaddress = getenv('HTTP_CLIENT_IP');
  else if(getenv('HTTP_X_FORWARDED_FOR'))
      $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
  else if(getenv('HTTP_X_FORWARDED'))
      $ipaddress = getenv('HTTP_X_FORWARDED');
  else if(getenv('HTTP_FORWARDED_FOR'))
      $ipaddress = getenv('HTTP_FORWARDED_FOR');
  else if(getenv('HTTP_FORWARDED'))
     $ipaddress = getenv('HTTP_FORWARDED');
  else if(getenv('REMOTE_ADDR'))
      $ipaddress = getenv('REMOTE_ADDR');
  else
      $ipaddress = 'UNKNOWN';
  return $ipaddress;
}
?>