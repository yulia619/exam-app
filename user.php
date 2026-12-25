<?php
require 'db.php';
require 'auth.php';
checkRole('user');
$items = $pdo->query("SELECT * FROM items");
?>
<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Пользователь</title>
<h2>Пользователь</h2>
<form method="post" action="login.php">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <button name="logout" value="1">Выйти</button>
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
