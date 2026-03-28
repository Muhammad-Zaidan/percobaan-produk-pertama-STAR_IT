<html>
<head>
  <title>edit your history</title>
  <style type="text/css">
    body{font-family: consolas; background-image: url(../abu.png);}
    .button{background-color: #efff16; color:#000000; border: 3px #000000 solid;}
    .batal{background-color: #efff16; color:#000000; border: 3px #000000 solid;}
    .button:hover{background-color: #000000; color:#efff16; border: 3px #efff16 solid;}
    .batal:hover{background-color: #000000; color:#efff16; border: 3px #efff16 solid;}
    input{border: 2px #000000 solid;}
    textarea{border: 2px #000000 solid;}
    td{text-decoration: underline; text-decoration-color: #efff16;}
  </style>
</head>
<body>
  <h1>History editing</h1>
  <?php
  // Load file koneksi.php
  include "koneksi.php";
  // Ambil data ID yang dikirim oleh index.php melalui URL
  $id = $_GET['id'];
  // Query untuk menampilkan data siswa berdasarkan ID yang dikirim
  $sql = $pdo->prepare("SELECT * FROM siswa WHERE id=:id");
  $sql->bindParam(':id', $id);
  $sql->execute();
  $data = $sql->fetch();
  ?>
  <form method="post" action="proses_ubah.php?id=<?php echo $id; ?>">
    <table cellpadding="8">
      <tr>
        <td>Judul</td>
        <td><input type="text" name="nis" value="<?php echo $data['nis']; ?>"></td>
      </tr>
      <tr>
        <td>Kelebihan / kekurangan</td>
        <td><input type="text" name="nama" value="<?php echo $data['nama']; ?>"></td>
      </tr>
      <tr>
        <td>Suka / Tidak suka</td>
        <td>
        <?php
        if($data['jenis_kelamin'] == "Laki-laki"){
          echo "<input type='radio' name='jenis_kelamin' value='Suka' checked='checked'> Suka";
          echo "<input type='radio' name='jenis_kelamin' value='Tidak suka'> Tidak suka";
        }else{
          echo "<input type='radio' name='jenis_kelamin' value='Suka'> Suka";
          echo "<input type='radio' name='jenis_kelamin' value='Tidak suka' checked='checked'> Tidak suka";
        }
        ?>
        </td>
      </tr>
      <tr>
        <td>Nilai(.../100)</td>
        <td><input type="text" name="telp" value="<?php echo $data['telp']; ?>"></td>
      </tr>
      <tr>
        <td>Deskripsi / Ulasan</td>
        <td><textarea name="alamat"><?php echo $data['alamat']; ?></textarea></td>
      </tr>
    </table>
    <hr>
    <input class="button" type="submit" value="Ubah">
    <a href="index.php"><input class="batal" type="button" value="Batal"></a>
  </form>
</body>
</html>