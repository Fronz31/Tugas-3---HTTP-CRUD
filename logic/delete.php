<?php 
// Manggil koneksi
include "../config/koneksi.php";

// Ambil data
$id = $_GET['id'];

// Query
$sql = "DELETE from mahasiswa where id='$id'";
$result = mysqli_query($koneksi, $sql);
if($result){
    header("location: ../index.php");
}
else{
    echo("Error: Gagal Hapus");
    die();
}


?>