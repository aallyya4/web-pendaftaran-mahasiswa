<?php 
require "./koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$nohp = $_POST['no_hp'];
$password = $_POST['password'];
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
$minat = !empty($minat_arr) ? implode(", ", $minat_arr) . "." : "-";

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

$query = "UPDATE pendaftar SET nama='$nama', email='$email', no_hp='$nohp',password='$password', jurusan='$prodi', minat_topik='$minat', gender='$gender' ,alsan='$alasan' WHERE id = $id";
$result = mysqli_query($koneksi,$query);

if($result){
    header("location:../index.php");
} else {
    echo "Error ".$query."<br>".mysqli_error($koneksi);
}
?>