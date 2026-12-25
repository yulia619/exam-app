<?php
require 'db.php';
require 'auth.php';
checkRole('user');
$equipment = $pdo->query("SELECT * FROM equipment");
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
<h3>Материальный учёт оргтехники</h3>
<table border="1">
    <tr><th>Инвентарный номер</th><th>Название</th><th>Описание</th><th>Стоимость, ₽</th></tr>
    <?php foreach ($equipment as $unit): ?>
        <tr>
            <td><?= htmlspecialchars($unit['inventory_number']) ?></td>
            <td><?= htmlspecialchars($unit['name']) ?></td>
            <td><?= htmlspecialchars($unit['description']) ?></td>
            <td><?= htmlspecialchars((string) $unit['price']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</html>
