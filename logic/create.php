<?php 
// manggil koneksi.php
include "../config/koneksi.php";

// nangkap datanya
$nama = $_POST['nama'];
$nim = $_POST['nim'];
$kelamin = $_POST['kelamin'];

//query cara 1
$sql = "INSERT INTO mahasiswa(nim, nama, jenis_kelamin) values (?, ?, ?)";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("sss", $nim, $nama, $kelamin);

// Error Handling
if($stmt->execute()){
    header("location: ../index.php");
}
else{
    echo("Error: $stmt->error");
}
$stmt->close();
$koneksi->close();

?>