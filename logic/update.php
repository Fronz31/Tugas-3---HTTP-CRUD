<?php 
// Manggil koneksi.php
include "../config/koneksi.php";

// Nangkap Datanya
$id = $_POST['id'];
$nama = $_POST['nama']; 
$nim = $_POST['nim'];
$kelamin = $_POST['kelamin'];

// Query Cara 2
$sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim' , jenis_kelamin='$kelamin' WHERE id='$id'";
$result = mysqli_query($koneksi, $sql);
if ($result) {
    header("Location: ../index.php");
}else{
    echo "Error : Gagal";
}

?>