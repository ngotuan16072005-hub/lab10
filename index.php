<?php
// ================= KẾT NỐI MYSQL (phpMyAdmin) =================
$pdo = new PDO(
    "mysql:host=localhost;dbname=lab10_library;charset=utf8mb4",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

$action = $_GET['action'] ?? 'list';

// ================= THÊM =================
if ($action == 'add' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare(
        "INSERT INTO books(title,author,price,qty)
         VALUES (?,?,?,?)"
    );
    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['price'],
        $_POST['qty']
    ]);
    header("Location: index.php");
    exit;
}

// ================= SỬA =================
if ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE books SET title=?, author=?, price=?, qty=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['price'],
        $_POST['qty'],
        (int)$_POST['id']
    ]);
    header("Location: index.php");
    exit;
}

// ================= XÓA =================
if ($action == 'delete') {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
    $stmt->execute([(int)$_GET['id']]);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Lab 10 - 1 File Index</title>
</head>
<body>

<h2>📘 QUẢN LÝ SÁCH </h2>

<?php
// ================= FORM THÊM =================
if ($action == 'add'):
?>
<form method="post">
    Tên sách: <input name="title" required><br>
    Tác giả: <input name="author" required><br>
    Giá: <input name="price" type="number"><br>
    Số lượng: <input name="qty" type="number"><br>
    <button>Thêm</button>
</form>
<a href="index.php">⬅ Quay lại</a>

<?php
// ================= FORM SỬA =================
elseif ($action == 'edit'):
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
    $stmt->execute([(int)$_GET['id']]);
    $b = $stmt->fetch();
?>
<form method="post">
    <input type="hidden" name="id" value="<?= $b['id'] ?>">
    Tên sách: <input name="title" value="<?= $b['title'] ?>"><br>
    Tác giả: <input name="author" value="<?= $b['author'] ?>"><br>
    Giá: <input name="price" value="<?= $b['price'] ?>"><br>
    Số lượng: <input name="qty" value="<?= $b['qty'] ?>"><br>
    <button>Cập nhật</button>
</form>
<a href="index.php">⬅ Quay lại</a>

<?php
// ================= DANH SÁCH =================
else:
    $stmt = $pdo->query("SELECT * FROM books");
?>
<a href="index.php?action=add">➕ Thêm sách</a>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Tên</th><th>Tác giả</th><th>Giá</th><th>SL</th><th>Xử lý</th>
</tr>
<?php foreach ($stmt as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= $b['title'] ?></td>
    <td><?= $b['author'] ?></td>
    <td><?= $b['price'] ?></td>
    <td><?= $b['qty'] ?></td>
    <td>
        <a href="index.php?action=edit&id=<?= $b['id'] ?>">Sửa</a> |
        <a href="index.php?action=delete&id=<?= $b['id'] ?>"
           onclick="return confirm('Xóa?')">Xóa</a>
    </td>
</tr>
<?php endforeach ?>
</table>
<?php endif; ?>

</body>
</html>
