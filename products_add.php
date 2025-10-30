<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock) VALUES (?,?,?,?)");
    $stmt->execute([$name, $desc, $price, $stock]);
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tambah Produk</title></head><body>
<h2>Tambah Produk</h2>
<form method="post">
    Nama: <input type="text" name="name" required><br><br>
    Deskripsi: <textarea name="description"></textarea><br><br>
    Harga: <input type="number" step="0.01" name="price" required><br><br>
    Stok: <input type="number" name="stock" required><br><br>
    <button type="submit">Simpan</button>
</form>
<p><a href="dashboard.php">Kembali</a></p>
</body></html>
