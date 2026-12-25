<?php
require 'db.php';
require 'auth.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkPost();

    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();
        go('login.php');
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([post('login')]);
    $user = $stmt->fetch();

    if ($user && password_verify(post('password'), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['token'] = bin2hex(random_bytes(16));
    } else {
        $error = 'Неверный логин или пароль';
    }
}

if (isset($_SESSION['role'])) {
    go($_SESSION['role'] === 'admin' ? 'admin.php' : 'user.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<meta charset="UTF-8">
<title>Авторизация</title>
<h2>Вход в систему</h2>
<p><?= $error ?></p>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p>Логин: <input name="login"></p>
    <p>Пароль: <input type="password" name="password"></p>
    <button>Войти</button>
</form>
<p><a href="register.php">Регистрация</a></p>
</html>
