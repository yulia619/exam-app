<?php
require 'db.php';
require 'auth.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();
    $stmt = $pdo->prepare("INSERT INTO users (login, password_hash) VALUES (?, ?)");

    try {
        $stmt->execute([post('login'), password_hash(post('password'), PASSWORD_DEFAULT)]);
        go('login.php');
    } catch (PDOException $e) {
        if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
            throw $e;
        }
        $error = 'Логин уже занят';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Регистрация</title>
<h2>Регистрация</h2>
<p><?= $error ?></p>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p>Логин: <input name="login"></p>
    <p>Пароль: <input type="password" name="password"></p>
    <button>Зарегистрироваться</button>
</form>
<p><a href="login.php">Назад</a></p>
</html>
