<?php include 'koneksi.php'; ?>

<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Edit Data Mahasiswa</h2>
    <form method="post" action="">
      <input type="text" name="nama" value="<?= $d['nama']; ?>" required><br>
      <input type="text" name="npm" value="<?= $d['npm']; ?>" required><br>
      <input type="text" name="jurusan" value="<?= $d['jurusan']; ?>" required><br>
      <button type="submit" name="update">Update</button>
      <a href="index.php" class="btn-kembali">Kembali</a>
    </form>

    <?php
    if(isset($_POST['update'])){
      $nama = $_POST['nama'];
      $npm = $_POST['npm'];
      $jurusan = $_POST['jurusan'];

      mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', npm='$npm', jurusan='$jurusan' WHERE id='$id'");
      echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
    }
    ?>
  </div>
</body>
</html>
