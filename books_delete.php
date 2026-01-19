<?php
require 'db.php';

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
$stmt->execute([$id]);

header("Location: books_list.php");
