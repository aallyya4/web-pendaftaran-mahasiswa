<?php 
require "./curd/koneksi.php";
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
    <title>Update Data</title>
        <style>
        .kotak{
            width: 700px;
            min-height: 500px;
            background: rgb(244, 241, 245);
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
            <a class="btn btn-danger" href="index.php">Kembali</a>
            </form>
        </div>
    </nav>

    <div class="d-flex justify-content-center" style="padding: 40px;">
        <div class="kotak" style="padding: 30px 45px 45px 45px;">
            <div style="text-align: center;">
                <h1>Edit Data</h1>
                <hr />
            </div>
            <form action="./curd/edit.php" id="formp" class="need-validation" method="POST" novalidate>
                <input type="text" name="id" value="<?= $data['id'] ?>" hidden>

                <div action="" class="d-flex gap-4">
                    <div class="form-group w-50">
                        <label for="exampleInputName1">Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan Nama Anda" class="form-control" name="nama" value="<?= $data['nama']?>">
                    </div>
                    <div class="form-group w-50">
                        <label for="exampleInputEmail1">Alamat Email</label>
                        <input type="email" placeholder="contoh@email.com" class="form-control" name="email" value="<?= $data['email']?>" required>
                    </div>
                </div>
                
                <div action="" class="d-flex gap-4 mt-3">
                    <div class="form-group w-50">
                        <label for="exampleInputName1">Nomor Telepon</label>
                        <input type="number" placeholder="08XXXXXXXXX" class="form-control" name="no_hp" value="<?= $data['no_hp']?>">
                    </div>
                    <div class="form-group w-50">
                        <label for="exampleInputEmail1">Password Akun</label>
                        <input type="password" class="form-control" name="password" value="<?= $data['password']?>" required>
                    </div>
                </div>
                <div class="mt-3">Jurusan
                    <select class="form-select mt-2" aria-label="Default select example" name="jurusan">
                        <option selected>Pilih Jurusan....</option>
                        <option value="1" <?= $data['jurusan'] == "informatika" ? "selected" : "" ?>>Informatika</option>
                        <option value="2" <?= $data['jurusan'] == "Teknik Kimia" ? "selected" : "" ?>>Teknik Kimia</option>
                        <option value="3" <?= $data['jurusan'] == "Teknik Industri" ? "selected" : "" ?>>Teknik Industri</option>
                        <option value="4" <?= $data['jurusan'] == "Sistem Informasi" ? "selected" : "" ?>>Sistem Informasi</option>
                    </select>
                </div>

                <div class="mt-3" name="minat_topik"> Minat Topik (Bisa Pilih Lebih Dari Satu)
                    <div class="form-check mt-1"> 
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="1" <?= $data['minat_topik'] == "Event Kampus" ? "checked" : "" ?> id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Event Kampus
                        </label>
                    </div>
                    <div class="form-check mt-1"> 
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="2" <?= $data['minat_topik'] == "Teknologi" ? "checked" : "" ?> id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Teknologi
                        </label>
                    </div>
                    <div class="form-check mt-1"> 
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="3" <?= $data['minat_topik'] == "Politik" ? "checked" : "" ?> id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Politik
                        </label>
                    </div>
                    <div class="form-check mt-1"> 
                        <input class="form-check-input" type="checkbox" name="minat_topik[]" value="4" <?= $data['minat_topik'] == "Musik" ? "checked" : "" ?> id="checkDefault">
                        <label class="form-check-label" for="checkDefault">
                            Musik
                        </label>
                    </div>    
                </div>

                <div class="mt-3">Gender
                    <div class="form-check"> 
                        <input class="form-check-input" type="radio" name="gender" id="radioDefault1" value="L" <?= $data['gender'] == "Laki-laki" ? "checked" : "" ?>>
                        <label class="form-check-label" for="radioDefault1">
                            Laki-laki
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="radioDefault2" value="P" <?= $data['gender'] == "Perempuan" ? "checked" : "" ?>>
                        <label class="form-check-label" for="radioDefault2">
                            Perempuan
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="radioDefault3" value="LL" <?= $data['gender'] == "Lainnya" ? "checked" : "" ?>>
                        <label class="form-check-label" for="radioDefault3">
                            Lainnya
                        </label>
                    </div>
                </div>

                <div class="mt-3 mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Alasan Bergabung</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" name="alsan" rows="3"><?= $data['alsan']?></textarea>
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <button type="submit" class="btn btn-primary mt-3" style="width: 75%;">Update Data</button>
                    <button type="reset" class="btn btn-danger mt-3" style="width: 25%;">Reset</button>
                </div>
                
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>