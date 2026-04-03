<?php
require 'db.php';
if (!empty($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO tasks (title, created_at) VALUES (?, NOW())");
    $stmt->execute([trim($_POST['title'])]);
}
header('Location: index.php');
exit;
?>
