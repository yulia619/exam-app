<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Откройте страницу заново.');
    }

    $login = (string) filter_input(INPUT_POST, 'login');
    $password = (string) filter_input(INPUT_POST, 'password');

    $db = new PDO('mysql:host=localhost;dbname=exam_app;charset=utf8mb4', 'root', '');
    $query = $db->prepare('INSERT INTO users (login, password_hash) VALUES (?, ?)');

    try {
        $query->execute([$login, password_hash($password, PASSWORD_DEFAULT)]);
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        if ((int) ($e->errorInfo[1] ?? 0) !== 1062) {
            throw $e;
        }
        $error = 'Логин уже занят.';
    }
}
?>
<!doctype html>
<html lang="ru">
<meta charset="UTF-8">
<title>Регистрация</title>
<h1>Регистрация</h1>
<?php if ($error): ?><p><?= $error ?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p><label>Логин <input name="login"></label></p>
    <p><label>Пароль <input name="password" type="password"></label></p>
    <button>Зарегистрироваться</button>
</form>
<p><a href="login.php">Вернуться ко входу</a></p>
</html>
