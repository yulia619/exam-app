<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'user') {
    header('Location: login.php');
    exit;
}

$db = new PDO('mysql:host=localhost;dbname=exam_app;charset=utf8mb4', 'root', '');
$items = $db->query('SELECT name, description FROM items ORDER BY id');
?>
<!doctype html>
<html lang="ru">
<meta charset="UTF-8">
<title>Пользователь</title>
<h1>Пользователь</h1>
<form method="post" action="login.php">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <button name="logout" value="1">Выйти</button>
</form>
<h2>Записи</h2>
<table border="1">
    <tr><th>Название</th><th>Описание</th></tr>
    <?php foreach ($items as $item): ?>
        <tr><td><?= htmlspecialchars($item['name']) ?></td><td><?= htmlspecialchars($item['description']) ?></td></tr>
    <?php endforeach; ?>
</table>
</html>
