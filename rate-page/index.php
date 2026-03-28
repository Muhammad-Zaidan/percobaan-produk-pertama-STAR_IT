<html>
<head>
  <title>RATE-FILM</title>
  <style type="text/css">
    body{ font-family: consolas; background-image: url(../abu.png); color: #efff16; }
    body a { color: inherit; }
    table{ background-color: #000000; border-color: #efff16; }
    .tambah{
      padding: 5px;
      color: #000000;
      background-color: #efff16;
      text-decoration: none;
      border: 3px solid #000000;
    }
    .tambah:hover{
      padding: 5px;
      color: #efff16;
      background-color: #000000;
      text-decoration: none;
      border: 3px solid #efff16;
    }
    .back{
      padding: 5px;
      color: #000000;
      background-color: #efff16;
      text-decoration: none;
      border: 3px solid #000000;
    }
    .back:hover{
      padding: 5px;
      color: #efff16;
      background-color: #000000;
      text-decoration: none;
      border: 3px solid #efff16;
    }
  </style>
</head>
<body>
  <h1 style="color: #000000; text-decoration: underline; text-decoration-color: #efff16;">Watched film</h1>
  <br><br>
  <form action="" method="post">
    <input type="text" name="keyword" size="45" autofocus
      placeholder="masukan keyword terkait..."
      autocomplete="off">
    <button type="submit" name="cari">CARI!</button>
  </form>
  <br><br>
  <a href="form_simpan.php" class="tambah">*Tambah Data</a><br><br>
  <a href="../home-page.html" class="back">*BACK</a><br><br>
  <table border="3" width="100%" cellpadding="15" cellspacing="4">
  <tr>
    <th>JUDUL</th>
    <th>SUKA/TIDAK SUKA</th>
    <th>DESKRIPSI</th>
    <th>KEKURANGAN & KELEBIHAN</th>
    <th>NILAI</th>
    <th colspan="2">MORE</th>
  </tr>
  <?php
   // Include / load file koneksi.php
  include "koneksi.php";
  // Buat query untuk menampilkan semua data siswa
  $sql = $pdo->prepare("SELECT * FROM siswa ORDER BY id DESC");
  $sql->execute(); // Eksekusi querynya
  while($data = $sql->fetch()){ // Ambil semua data dari hasil eksekusi $sql
    echo "<tr>";
    echo "<td>".$data['nis']."</td>";
    echo "<td>".$data['jenis_kelamin']."</td>";
    echo "<td>".$data['alamat']."</td>";
    echo "<td>".$data['nama']."</td>";
    echo "<td>".$data['telp']." /100</td>";
    echo "<td><a href='form_ubah.php?id=".$data['id']."'>EDIT</a></td>";
    echo "<td><a href='proses_hapus.php?id=".$data['id']."' onclick='return confirm('Mau hapus data?')>HAPUS</a></td>";
    echo "</tr>";
  }
  ?>
  </table>
</body>
</html>
