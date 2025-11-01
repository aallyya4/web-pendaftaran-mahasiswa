<?php 
    require "./koneksi.php";
    $id = $_GET['id'];
    $query = "SELECT * FROM pendaftar WHERE id = $id";
    $result = mysqli_query($koneksi, $query); 
    $data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Detail Data</title>
    <style>
        .kotak{
            width: 1050px;
            height: fit-content;
            background: rgba(203, 198, 204, 1);
            border-radius: 10px;
            border: 1px solid rgba(132, 132, 132, 1);
        }
        
    </style>
</head>
<body>
    <nav class="navbar" style="padding: 10px 60px; margin-bottom: 10px; background-color: rgb(233, 231, 231);">
        <div class="container-fluid">
            <div style="font-size: 23px;">
                <a id="home" href="index.php" style="cursor:pointer; color: black;" class="font-weight-bold text-decoration-none">Kabar Kampus</a>
            </div>
            <form class="d-flex" role="search">
            <a href="../form.php" class="btn btn-success">Form Registrasi</a>
            </form>
            </form>
        </div>
    </nav>

    <div class="d-flex justify-content-center" style="padding: 40px;">
        <div class="kotak" style="padding: 20px 45px 20px 45px;">
            <h1 style="font-size: larger;">Data Pendaftar</h1>
            <label style="margin-bottom: 5px;">ID : <?= $data['id']?></label> <br>
            <label style="margin-bottom: 5px;">Nama : <?= $data['nama']?></label> <br>
            <label style="margin-bottom: 5px;">Email : <?= $data['email']?></label> <br>
            <label style="margin-bottom: 5px;">Nomor Telepon : <?= $data['no_hp']?></label> <br>
            <label style="margin-bottom: 5px;">password : <?= $data['password']?></label> <br>
            <label style="margin-bottom: 5px;">Jurusan : <?= $data['jurusan']?></label> <br>
            <label style="margin-bottom: 5px;">Minat Topik : <?= $data['minat_topik']?></label> <br>
            <label style="margin-bottom: 5px;">Gender : <?= $data['gender']?></label> <br>
            <label style="margin-bottom: 5px;">Alasan : <?= $data['alsan']?></label> <br>
        </div>
    </div>
    <a style="margin-left: 120px;" class="btn btn-dark" href="../index.php">Kembali ke Dashboard</a>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>