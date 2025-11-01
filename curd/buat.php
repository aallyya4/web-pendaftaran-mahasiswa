<?php 
require "./koneksi.php";

$nama = $_POST["nama"];
$email = $_POST["email"];
$nohp = $_POST["no_hp"];
$pass = $_POST["password"];
switch($_POST["jurusan"]){
    case "1" :
        $prodi = "Informatika";
        break;
    case "2" :
        $prodi = "Teknik Kimia";
        break;
    case "3" :
        $prodi = "Teknik Industri";
        break;
    case "4" :
        $prodi = "Sistem Informasi";
        break;
}

$minat_arr = [];
if(isset($_POST["minat_topik"])){
    foreach($_POST["minat_topik"] as $value){   
        switch($value){
            case "1" :
                $minat_arr[] = "Event Kampus";
                break;
            case "2" :
                $minat_arr[] = "Teknologi";
                break;
            case "3" :
                $minat_arr[] = "Politik";
                break;
            case "4" :
                $minat_arr[] = "Musik";
                break;    
        }
    }
}
$minat = !empty($minat_arr) ? implode(", ",$minat_arr) . "." : "-";

switch($_POST["gender"]){
    case "L" :
        $gender = "Laki-laki";
        break;
    case "P" :
        $gender = "Perempuan";
        break;
    case "LL" :
        $gender = "Lainnya";
        break;    
}
$alasan = $_POST["alsan"];

$query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alsan) VALUES ('$nama','$email','$nohp','$pass','$prodi','$minat','$gender','$alasan')";

if(mysqli_query($koneksi,$query)){
    header("location:../index.php");
} else {
    echo "ERROR!! Pesan Error:".mysqli_error($koneksi);
}
?>