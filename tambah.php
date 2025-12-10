<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Tambah Data Mahasiswa</h2>
    <form method="post" action="">
      <input type="text" name="nama" placeholder="Nama" required><br>
      <input type="text" name="npm" placeholder="NPM" required><br>
      <input type="text" name="jurusan" placeholder="Jurusan" required><br>
      <button type="submit" name="submit">Simpan</button>
      <a href="index.php" class="btn-kembali">Kembali</a>
    </form>

    <?php
    if(isset($_POST['submit'])){
      $nama = $_POST['nama'];
      $npm = $_POST['npm'];
      $jurusan = $_POST['jurusan'];

      $query = mysqli_query($koneksi, "INSERT INTO mahasiswa (nama, npm, jurusan) VALUES ('$nama','$npm','$jurusan')");

      if($query){
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
      } else {
        echo "<p style='color:red;'>Gagal menambahkan data.</p>";
      }
    }
    ?>
  </div>
</body>
</html>
