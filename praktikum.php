<?php
// simple form page
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Form Praktikum</title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;padding:20px}
    label{display:block;margin:10px 0}
    input[type="text"], input[type="date"], select, textarea{display:block;width:320px;padding:6px}
    textarea{height:80px}
    .hobi label{display:block;margin-left:18px}
    fieldset{border:0;padding:0;margin:10px 0}
    button{margin-top:12px;padding:6px 10px}
  </style>
</head>
<body>
  <h2>Form Pendaftaran</h2>
  <form action="process.php" method="post" enctype="multipart/form-data">
    <label>Nama : <input type="text" name="nama" required></label>

    <label>tempat lahir : <input type="text" name="tempat_lahir"></label>

    <label>tanggal lahir : <input type="date" name="tanggal_lahir"></label>

    <label>jenis kelamin :</label>
    <label><input type="radio" name="jk" value="Laki-laki"> Laki-laki</label>
    <label><input type="radio" name="jk" value="Perempuan"> Perempuan</label>

    <label>agama :
      <select name="agama">
        <option>Islam</option>
        <option>Kristen</option>
        <option>Katolik</option>
        <option>Hindu</option>
        <option>Budha</option>
        <option>lainnya</option>
      </select>
    </label>

    <label>alamat : <textarea name="alamat"></textarea></label>

    <fieldset class="hobi">
      <legend>Hobi :</legend>
      <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
      <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
      <label><input type="checkbox" name="hobi[]" value="Berenang"> Berenang</label>
      <label><input type="checkbox" name="hobi[]" value="lainnya"> lainnya</label>
    </fieldset>

    <label>masukkan foto : <input type="file" name="foto" accept="image/*"></label>

    <button type="submit">kirim</button>
  </form>
</body>
</html>
