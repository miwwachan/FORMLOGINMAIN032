<?php
function e($s){return htmlspecialchars($s,ENT_QUOTES,'UTF-8');}
$nama = $_POST['nama'] ?? '';
$tempat = $_POST['tempat_lahir'] ?? '';
$tgl = $_POST['tanggal_lahir'] ?? '';
$jk = $_POST['jk'] ?? '';
$agama = $_POST['agama'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$hobi = $_POST['hobi'] ?? [];
$fotoPath = '';
$uploadMsg = '';
if(isset($_FILES['foto']) && $_FILES['foto']['error']===UPLOAD_ERR_OK){
    $tmp = $_FILES['foto']['tmp_name'];
    $name = basename($_FILES['foto']['name']);
    $destDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
    if(!is_dir($destDir)) mkdir($destDir,0755,true);
    $dest = $destDir . DIRECTORY_SEPARATOR . time() . '_' . $name;
    if(move_uploaded_file($tmp,$dest)){
        $fotoPath = 'uploads/' . basename($dest);
    } else {
        $uploadMsg = 'Gagal mengunggah foto.';
    }
} elseif(isset($_FILES['foto'])) {
    if($_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) $uploadMsg = 'Terjadi error upload.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Hasil Form</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}</style>
</head>
<body>
  <h2>Data yang dikirim</h2>
  <p><strong>Nama:</strong> <?= e($nama) ?></p>
  <p><strong>Tempat Lahir:</strong> <?= e($tempat) ?></p>
  <p><strong>Tanggal Lahir:</strong> <?= e($tgl) ?></p>
  <p><strong>Jenis Kelamin:</strong> <?= e($jk) ?></p>
  <p><strong>Agama:</strong> <?= e($agama) ?></p>
  <p><strong>Alamat:</strong><br><?= nl2br(e($alamat)) ?></p>
  <p><strong>Hobi:</strong> <?= e(implode(', ',$hobi)) ?></p>
  <?php if($fotoPath): ?>
    <p><strong>Foto:</strong><br><img src="<?= e($fotoPath) ?>" alt="foto" style="max-width:240px;border:1px solid #ccc;padding:4px"></p>
  <?php else: ?>
    <p><em><?= e($uploadMsg ?: 'Tidak ada foto diunggah.') ?></em></p>
  <?php endif; ?>

  <p><a href="praktikum.php">Kembali ke form</a></p>
</body>
</html>
