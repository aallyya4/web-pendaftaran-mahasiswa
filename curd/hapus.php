<?php 
require "./koneksi.php";

$id = $_GET['id'];

$query = "DELETE FROM pendaftar WHERE id = $id";
$result = mysqli_query($koneksi, $query);

// Eksekusi query
if ($result) {
    header("location:../index.php");
} else {
    echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
}
?>