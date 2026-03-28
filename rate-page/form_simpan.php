<html>
<head>
  <title>add your new history</title>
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
  <h1>add a new film</h1>
  <form method="post" action="proses_simpan.php">
    <table cellpadding="8">
      <tr>
        <td>Judul</td>
        <td><input type="text" name="nis" required></td>
      </tr>
      <tr>
        <td>Kelebihan / kekurangan</td>
        <td><input type="text" name="nama" required></td>
      </tr>
      <tr>
        <td>Suka / Tidak suka</td>
        <td>
        <input type="radio" name="jenis_kelamin" value="Suka"> Suka
        <input type="radio" name="jenis_kelamin" value="Tidak suka"> Tidak suka
        </td>
      </tr>
      <tr>
        <td>Nilai(.../100)</td>
        <td><input type="text" name="telp" required></td>
      </tr>
      <tr>
        <td>Deskripsi / Ulasan</td>
        <td><textarea name="alamat" required></textarea></td>
      </tr>
    </table>
    <hr>
    <input class="button" type="submit" value="Simpan">
    <a href="index.php"><input class="batal" type="button" value="Batal"></a>
  </form>
</body>
</html>