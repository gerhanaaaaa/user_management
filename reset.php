<?php
require 'db.php';
if (!isset($_GET['token'])) { echo "Token tidak ditemukan."; exit; }
$token = $_GET['token'];

$stmt = $pdo->prepare("SELECT id, reset_expires FROM users WHERE reset_token = ?");
$stmt->execute([$token]);
$user = $stmt->fetch();
if (!$user || strtotime($user['reset_expires']) < time()) {
    echo "Token tidak valid atau sudah kadaluarsa."; exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new = $_POST['password'];
    $confirm = $_POST['confirm'];
    if ($new !== $confirm) {
        $err = "Konfirmasi password tidak cocok.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?")
            ->execute([$hash, $user['id']]);
        echo "Password berhasil direset. <a href='login.php'>Login</a>";
        exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reset Password</title></head><body>
<h2>Reset Password</h2>
<?php if(!empty($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
    Password baru: <input type="password" name="password" required><br><br>
    Konfirmasi: <input type="password" name="confirm" required><br><br>
    <button type="submit">Reset</button>
</form>
</body></html>
