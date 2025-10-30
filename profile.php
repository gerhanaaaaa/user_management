<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $pdo->prepare("UPDATE users SET fullname = ? WHERE id = ?")->execute([$fullname, $userId]);
    $_SESSION['fullname'] = $fullname;
    header('Location: profile.php');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Profil</title></head><body>
<h2>Profil</h2>
<form method="post">
    Email (username): <strong><?php echo htmlspecialchars($user['email']); ?></strong><br><br>
    Nama Lengkap: <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>"><br><br>
    <button type="submit">Simpan</button>
</form>
<p><a href="dashboard.php">Kembali</a></p>
</body></html>
