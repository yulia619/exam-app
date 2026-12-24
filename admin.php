<?php
session_start();
if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

$db = new PDO('mysql:host=localhost;dbname=exam_app;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Откройте страницу заново.');
    }

    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $description = trim((string) filter_input(INPUT_POST, 'description'));
    if (preg_match('/^.{1,100}$/uD', $name) && preg_match('/^.{1,500}$/usD', $description)) {
        $query = $db->prepare('INSERT INTO items (name, description, author_id) VALUES (?, ?, ?)');
        $query->execute([$name, $description, $_SESSION['id']]);
        header('Location: admin.php');
        exit;
    }

    $error = 'Заполните название и описание.';
}

$items = $db->query('SELECT name, description FROM items ORDER BY id');
?>
<!doctype html>
<html lang="ru">
<meta charset="UTF-8">
<title>Администратор</title>
<h1>Администратор</h1>
<form method="post" action="login.php">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <button name="logout" value="1">Выйти</button>
</form>

<h2>Добавить запись</h2>
<?php if ($error): ?><p><?= $error ?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p><label>Название <input name="name" maxlength="100" required></label></p>
    <p><label>Описание <textarea name="description" maxlength="500" required></textarea></label></p>
    <button>Добавить</button>
</form>

<h2>Записи</h2>
<table border="1">
    <tr><th>Название</th><th>Описание</th></tr>
    <?php foreach ($items as $item): ?>
        <tr><td><?= htmlspecialchars($item['name']) ?></td><td><?= htmlspecialchars($item['description']) ?></td></tr>
    <?php endforeach; ?>
</table>
</html>
