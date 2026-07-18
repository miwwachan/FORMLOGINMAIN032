<?php
// TUGAS2.php - Form Biodata with display on submit
function esc($s){return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');}
$data = ['nama'=>'','umur'=>'','jk'=>'Laki-laki','alamat'=>'','email'=>''];
$show = false;
$nameError = '';
$emailError = '';
$submitted = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data['nama'] = trim($_POST['nama'] ?? '');
  $data['umur'] = trim($_POST['umur'] ?? '');
  $data['jk'] = $_POST['jk'] ?? 'Laki-laki';
  $data['alamat'] = trim($_POST['alamat'] ?? '');
  $data['email'] = trim($_POST['email'] ?? '');

  // Validation: name and email required; email must contain @ and .
  if ($data['nama'] === '') {
    $nameError = 'Nama wajib diisi.';
  }

  if ($data['email'] === '') {
    $emailError = 'Email wajib diisi.';
  } elseif (strpos($data['email'], '@') === false || strpos($data['email'], '.') === false) {
    $emailError = 'Email harus mengandung @ dan .';
  }

  if ($nameError === '' && $emailError === '') {
    // valid
    $show = true;
    $submitted = $data;
    // clear form fields after successful add
    $data = ['nama'=>'','umur'=>'','jk'=>'Laki-laki','alamat'=>'','email'=>''];
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Form Biodata - TUGAS2</title>
  <style>
    :root{--bg:#f1f5f9;--card:#fff;--accent:#0b6623}
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--bg);font-family:Arial,Helvetica,sans-serif}
    .card{width:420px;background:var(--card);border-radius:10px;padding:26px 28px;box-shadow:0 8px 20px rgba(0,0,0,0.08)}
    h2{text-align:center;margin:0 0 18px}
    .field{margin-bottom:14px}
    label{display:block;margin-bottom:6px;color:#111}
    input[type="text"], input[type="number"], select, textarea{width:100%;padding:12px;border:1px solid #e6e6e6;border-radius:6px;background:#fff}
    textarea{min-height:90px;resize:vertical}
    .btn{display:block;width:100%;padding:12px;background:var(--accent);color:#fff;border-radius:6px;border:none;font-weight:600;cursor:pointer;margin-top:6px}
    .result{margin-top:18px;background:#f8faf8;padding:12px;border-radius:6px;border:1px solid #e6f1e6}
    .error{color:#d32f2f;text-align:center;margin-top:10px;font-weight:600}
    .field-error{color:#d32f2f;font-size:12px;margin-top:6px}
    .row{display:flex;gap:10px}
    .small{width:120px}
  </style>
</head>
<body>
  <div class="card">
    <h2>Form Biodata</h2>
    <form method="post" action="TUGAS2.php">
      <div class="field">
        <label for="nama">Nama :</label>
        <input id="nama" type="text" name="nama" value="<?= esc($data['nama']) ?>">
        <?php if ($nameError): ?>
          <div class="field-error"><?= esc($nameError) ?></div>
        <?php endif; ?>
      </div>
      <div class="field">
        <label for="umur">Umur :</label>
        <input id="umur" type="number" name="umur" value="<?= esc($data['umur']) ?>">
      </div>
      <div class="field">
        <label for="jk">Jenis Kelamin :</label>
        <select id="jk" name="jk">
          <option value="Laki-laki" <?= $data['jk']==='Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
          <option value="Perempuan" <?= $data['jk']==='Perempuan' ? 'selected' : '' ?>>Perempuan</option>
        </select>
      </div>
      <div class="field">
        <label for="alamat">Alamat :</label>
        <textarea id="alamat" name="alamat"><?= esc($data['alamat']) ?></textarea>
      </div>
      <div class="field">
        <label for="email">Email :</label>
        <input id="email" type="text" name="email" value="<?= esc($data['email']) ?>">
        <?php if ($emailError): ?>
          <div class="field-error"><?= esc($emailError) ?></div>
        <?php endif; ?>
      </div>
      <button class="btn" type="submit">Tampilkan Biodata</button>
    </form>

    

    <?php if ($show && $submitted !== null): ?>
      <div class="result">
        <h3>Hasil Biodata</h3>
        <p><strong>Nama:</strong> <?= esc($submitted['nama']) ?></p>
        <p class="row"><span class="small"><strong>Umur:</strong></span> <span><?= esc($submitted['umur']) ?></span></p>
        <p><strong>Jenis Kelamin:</strong> <?= esc($submitted['jk']) ?></p>
        <p><strong>Alamat:</strong><br><?= nl2br(esc($submitted['alamat'])) ?></p>
        <p><strong>Email:</strong> <?= esc($submitted['email']) ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
