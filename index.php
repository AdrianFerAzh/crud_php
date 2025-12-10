<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js"></script>
</head>
<body>
  <div class="container">
    <h1>📘 Data Mahasiswa</h1>
    <a href="tambah.php" class="btn">+ Tambah Data</a>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>NPM</th>
          <th>Jurusan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($d['nama']); ?></td>
          <td><?= htmlspecialchars($d['npm']); ?></td>
          <td><?= htmlspecialchars($d['jurusan']); ?></td>
          <td>
            <a href="edit.php?id=<?= $d['id']; ?>" class="edit">Edit</a>
            <a href="hapus.php?id=<?= $d['id']; ?>" class="hapus" onclick="return confirmDelete()">Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</body>
</html>
