<?php

$host	= "localhost";
$user	= "root";
$pass	= "";
$db	= "sultasch_eraporku";

//Menggunakan objek mysqli untuk membuat koneksi dan menyimpanya dalam variabel $mysqli	
$mysqli = new mysqli($host, $user, $pass, $db);

//Membuat variabel yang menyimpan url website dan folder website
$url_website = "http://localhost/arac";
$folder_website = "/arac";

date_default_timezone_set('Asia/Jakarta');
