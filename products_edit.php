<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { echo "Produk tidak ditemukan"; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);

    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $stock, $id]);
    header('Location: dashboard.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Edit Produk</title></head><body>
<h2>Edit Produk</h2>
<form method="post">
    Nama: <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required><br><br>
    Deskripsi: <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea><br><br>
    Harga: <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required><br><br>
    Stok: <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required><br><br>
    <button type="submit">Update</button>
</form>
<p><a href="dashboard.php">Kembali</a></p>
</body></html>
