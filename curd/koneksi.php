<?php 
$hostname = "localhost";
$username = "root";
$password = "";
$database = "daftar_mhs";

//var inti
$koneksi = new mysqli($hostname,$username,$password,$database);

//error handling kl misal gabisa nyambung ke database
if($koneksi->connect_error){
    die("Maaf Koneksi Gagal: ".$koneksi->connect_error);
}
?>