<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$userId = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current'];
    $new = $_POST['new'];
    $confirm = $_POST['confirm'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($current, $row['password'])) {
        $err = "Password saat ini salah.";
    } elseif ($new !== $confirm) {
        $err = "Konfirmasi password baru tidak cocok.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $userId]);
        $success = "Password berhasil diubah.";
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Ubah Password</title></head><body>
<h2>Ubah Password</h2>
<?php if(!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<?php if(!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
<form method="post">
    Password saat ini: <input type="password" name="current" required><br><br>
    Password baru: <input type="password" name="new" required><br><br>
    Konfirmasi password baru: <input type="password" name="confirm" required><br><br>
    <button type="submit">Ubah</button>
</form>
<p><a href="dashboard.php">Kembali</a></p>
</body></html>
