<?php
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(16));

function go($page) {
    header("Location: $page");
    exit;
}

function checkRole($role) {
    if (($_SESSION['role'] ?? '') !== $role) {
        go('login.php');
    }
}

function checkPost() {
    if (!hash_equals($_SESSION['token'], post('token'))) {
        http_response_code(403);
        exit('Откройте страницу заново.');
    }
}

function post($name) {
    return (string) filter_input(INPUT_POST, $name);
}
