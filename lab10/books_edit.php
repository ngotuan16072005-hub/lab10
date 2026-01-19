<?php require 'db.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        "UPDATE books
         SET title=?, author=?, price=?, qty=?
         WHERE id=?"
    );
    $stmt->execute([
        $_POST['title'],
        $_POST['author'],
        $_POST['price'],
        $_POST['qty'],
        $id
    ]);
    header("Location: books_list.php");
}
?>

<h2>SỬA SÁCH</h2>
<form method="post">
    Tên: <input name="title" value="<?= $book['title'] ?>"><br>
    Tác giả: <input name="author" value="<?= $book['author'] ?>"><br>
    Giá: <input name="price" value="<?= $book['price'] ?>"><br>
    SL: <input name="qty" value="<?= $book['qty'] ?>"><br>
    <button>Cập nhật</button>
</form>
