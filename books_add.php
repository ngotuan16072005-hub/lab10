<?php require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    header("Location: books_list.php");
}
?>

<h2>THÊM SÁCH</h2>
<form method="post">
    Tên sách: <input name="title" required><br>
    Tác giả: <input name="author" required><br>
    Giá: <input name="price" type="number"><br>
    Số lượng: <input name="qty" type="number"><br>
    <button>Lưu</button>
</form>
