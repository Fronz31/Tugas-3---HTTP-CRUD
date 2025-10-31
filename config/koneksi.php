<?php 

//Variabel
$host = "localhost";
$port = 3307;
$username = "root";
$password = "";
$database = "tabel_mahasiswa";

//MYsqli handshake
$koneksi = new mysqli($host, $username, $password, $database, $port);

//Control Handler
if($koneksi){
    echo("Koneksi tersambung");
}
else{
    echo("Koneksi tidak tersambung");
    die;
}

?>