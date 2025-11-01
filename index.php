<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        .kotak {
            width: 100%;
            height: 100%;
            background: rgb(255, 255, 255); 
            padding: 10px 100px 20px 100px;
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
            <a href="form.php" class="btn btn-success">Form Registrasi</a>
            </form>
        </div>
    </nav>
    <div class="kotak">
        <h1>Dashboard Pendaftaran</h1>
        <table class="table">
            <thead>
                <tr>
                <th >ID</th>
                <th >Nama</th>
                <th >Jurusan</th>
                <th >Gender</th>
                <th >Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    require "./curd/koneksi.php";
                    
                    $query = "SELECT * FROM pendaftar";
                    $result = mysqli_query($koneksi, $query);
                    $no=1;
    
                    if(mysqli_num_rows($result) > 0){
                        while($data = mysqli_fetch_assoc($result)){;
                ?>
                <!-- bagian yg bakal ke loop -->
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $data["nama"] ?></td>
                    <td><?= $data["jurusan"] ?></td>
                    <td><?= $data["gender"] ?></td>
                    <td>
                        <a href="./curd/detail.php?id=<?= $data["id"] ?>" class="btn btn-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="update.php?id=<?= $data["id"] ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="./curd/hapus.php?id=<?= $data["id"] ?>" class="btn btn-danger">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php
                        } 
                    } else {?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="script.js"></script>
</body>
</html>