<?php
require 'db.php';
require 'auth.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $stmt = $pdo->prepare("INSERT INTO items (name, description, author_id) VALUES (?, ?, ?)");
    $stmt->execute([post('name'), post('description'), $_SESSION['id']]);
    go('admin.php');
}

$items = $pdo->query("SELECT * FROM items");
?>
<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Администратор</title>
<h2>Администратор</h2>
<form method="post" action="login.php">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <button name="logout" value="1">Выйти</button>
</form>
<h3>Добавить запись</h3>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p>Название: <input name="name"></p>
    <p>Описание: <input name="description"></p>
    <button>Добавить</button>
</form>
<h3>Список записей</h3>
<table border="1">
    <tr><th>Название</th><th>Описание</th></tr>
    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['description']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</html>
