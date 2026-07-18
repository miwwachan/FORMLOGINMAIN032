<?php
session_start();

$error = '';

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
		session_unset();
		session_destroy();
		header('Location: TUGAS1.PHP');
		exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
		$username = $_POST['username'] ?? '';
		$password = $_POST['password'] ?? '';

		$validUsers = ['admin' => 'admin123', 'user' => 'user123'];
		$ok = false;
		// Determine specific error messages per user request:
		// - username exists but password wrong -> 'pasword andansalah'
		// - username not found but password matches none -> 'username dan pasword salah'
		// - username not found but password matches some user's password -> 'username anda salah'
		if (array_key_exists($username, $validUsers)) {
			if ($password === $validUsers[$username]) {
				$ok = true;
			} else {
				$error = 'pasword anda salah';
			}
		} else {
			// username not found
			if (in_array($password, $validUsers, true)) {
				$error = 'username anda salah';
			} else {
				$error = 'username dan pasword salah';
			}
		}

		if ($ok) {
			$_SESSION['user'] = $username;
			header('Location: TUGAS1.PHP');
			exit;
		}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title>Form Login - TUGAS1</title>
	<style>
		:root{--bg:#e9f2f8;--card:#ffffff;--accent:#002bff;--danger:#e53935}
		*{box-sizing:border-box}
		body{margin:0;background:var(--bg);font-family:Inter,Arial,Helvetica,sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center}
		.card{background:var(--card);width:360px;border-radius:12px;padding:28px 30px;box-shadow:0 10px 25px rgba(17,24,39,0.12);}
		h2{margin:0 0 18px;text-align:center;font-size:22px}
		label{display:block;font-size:14px;color:#333;margin-bottom:6px}
		.field{margin-bottom:14px}
		input[type="text"], input[type="password"]{width:100%;padding:14px;border:1px solid #d1d5db;border-radius:8px;background:#f8fbff}
		input:focus{outline:none;box-shadow:0 0 0 3px rgba(0,43,255,0.08);border-color:var(--accent)}
		.btn{display:block;width:100%;padding:12px;border-radius:8px;background:var(--accent);color:#fff;border:none;font-weight:600;cursor:pointer;margin-top:8px}
		.info{font-size:13px;color:#666;text-align:center;margin-top:12px}
		.error{color:var(--danger);text-align:center;margin-top:10px;font-weight:600}
		.links{margin-top:12px;text-align:center}
		.links a{color:var(--accent);text-decoration:none}
	</style>
</head>
<body>
	<div class="card">
<?php if (!empty($_SESSION['user'])): ?>
		<h2>Selamat datang, <?= htmlspecialchars($_SESSION['user']) ?></h2>
		<div class="links">
			<p><a href="praktikum.php">Buka Form Praktikum</a></p>
			<p><a href="TUGAS1.PHP?action=logout">Logout</a></p>
		</div>
<?php else: ?>
		<h2>Form Login</h2>
		<form method="post" action="TUGAS1.PHP">
			<div class="field">
				<label for="username">Username :</label>
				<input id="username" type="text" name="username" required placeholder="">
			</div>
			<div class="field">
				<label for="password">Password :</label>
				<input id="password" type="password" name="password" required placeholder="">
			</div>
			<button class="btn" type="submit" name="login">Login</button>
		</form>
		<?php if ($error): ?>
			<div class="error"><?= htmlspecialchars($error) ?></div>
		<?php endif; ?>
    
<?php endif; ?>
	</div>
</body>
</html>
