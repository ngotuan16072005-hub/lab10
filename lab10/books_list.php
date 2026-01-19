<?php require 'db.php';

$kw = $_GET['kw'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM books 
     WHERE title LIKE ? OR author LIKE ?"
);
$stmt->execute(["%$kw%", "%$kw%"]);
$books = $stmt->fetchAll();
?>

<h2>DANH SÁCH SÁCH</h2>

<form method="get">
    <input name="kw" placeholder="Tìm theo tên/tác giả">
    <button>Tìm</button>
</form>

<br>
<a href="books_add.php">➕ Thêm sách</a>

<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Tên</th><th>Tác giả</th>
    <th>Giá</th><th>SL</th><th>Hành động</th>
</tr>

<?php foreach ($books as $b): ?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= $b['title'] ?></td>
    <td><?= $b['author'] ?></td>
    <td><?= $b['price'] ?></td>
    <td><?= $b['qty'] ?></td>
    <td>
        <a href="books_edit.php?id=<?= $b['id'] ?>">Sửa</a> |
        <a href="books_delete.php?id=<?= $b['id'] ?>"
           onclick="return confirm('Xóa?')">Xóa</a>
    </td>
</tr>
<?php endforeach ?>
</table>
