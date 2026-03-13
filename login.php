<?php
require_once 'functions.php';

if (getCurrentUser()) {
    header('Location: index.php');
    exit;
}

$error = '';
if (!empty($_POST)) {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $birthday = $_POST['birthday'] ?? '';

    if (checkPassword($login, $password)) {
        $_SESSION['user'] = $login;
        $_SESSION['login_time'] = time();
        if ($birthday) {
            setcookie('birthday', $birthday, time() + 3600 * 24 * 30);
        }
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Вход в SPA-салон</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #fdf2f2; }
        form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input { display: block; margin-bottom: 10px; width: 250px; padding: 8px; }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Авторизация</h2>
        <?php if ($error): ?><p class="error"><?=$error?></p><?php endif; ?>
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <label>Дата рождения:</label>
        <input type="date" name="birthday">
        <button type="submit">Войти</button>
    </form>
</body>
</html>