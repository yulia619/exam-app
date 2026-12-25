<?php
require 'db.php';
require 'auth.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $stmt = $pdo->prepare("INSERT INTO equipment (inventory_number, name, description, price, author_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([post('inventory_number'), post('name'), post('description'), post('price') ?: 0, $_SESSION['id']]);
    go('admin.php');
}

$equipment = $pdo->query("SELECT * FROM equipment");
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
<h3>Добавить оргтехнику</h3>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p>Инвентарный номер: <input name="inventory_number"></p>
    <p>Название: <input name="name"></p>
    <p>Описание: <input name="description"></p>
    <p>Стоимость: <input name="price"></p>
    <button>Добавить</button>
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
