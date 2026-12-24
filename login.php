<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], (string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Откройте страницу заново.');
    }

    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }

    $db = new PDO('mysql:host=localhost;dbname=exam_app;charset=utf8mb4', 'root', '');
    $query = $db->prepare('SELECT id, password_hash, role FROM users WHERE login = ?');
    $query->execute([trim((string) filter_input(INPUT_POST, 'login'))]);
    $user = $query->fetch();

    if ($user && password_verify((string) filter_input(INPUT_POST, 'password'), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['token'] = bin2hex(random_bytes(16));
    } else {
        $error = 'Неверный логин или пароль.';
    }
}

if (isset($_SESSION['role'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin.php' : 'user.php'));
    exit;
}
?>
<!doctype html>
<html lang="ru">
<meta charset="UTF-8">
<title>Вход</title>
<h1>Вход</h1>
<?php if ($error): ?><p><?= $error ?></p><?php endif; ?>
<form method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p><label>Логин <input name="login" maxlength="50" required></label></p>
    <p><label>Пароль <input name="password" type="password" required></label></p>
    <button>Войти</button>
</form>
<p><a href="register.php">Регистрация</a></p>
</html>
