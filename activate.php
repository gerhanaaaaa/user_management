<?php
require 'db.php';
require 'functions.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $pdo->prepare("SELECT id FROM users WHERE activation_token = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) {
        $pdo->prepare("UPDATE users SET is_active = 1, activation_token = NULL WHERE id = ?")->execute([$user['id']]);
        $message = "Akun berhasil diaktifkan. Silakan login.";
    } else {
        $message = "Token aktivasi tidak valid.";
    }
} else $message = "Token tidak ditemukan.";
?>
<!doctype html><html><head><meta charset="utf-8"><title>Aktivasi</title></head><body>
<p><?php echo htmlspecialchars($message); ?></p>
<p><a href="login.php">Ke halaman login</a></p>
</body></html>
