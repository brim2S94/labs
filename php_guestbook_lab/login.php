<?php
session_start();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $usersFile = __DIR__ . '/users.txt';
    $authenticated = false;

    if (is_file($usersFile)) {
        foreach (file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            parse_str($line, $user);
            if (
                isset($user['username'], $user['password']) &&
                $user['username'] === $username &&
                password_verify($password, $user['password'])
            ) {
                $authenticated = true;
                break;
            }
        }
    }

    if ($authenticated) {
        session_regenerate_id(true);
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Неверное имя пользователя или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>
<div class="container narrow">
    <a href="index.php">← На главную</a>
    <section class="panel">
        <h1>Вход</h1>
        <?php if ($error !== ''): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?>
        <form method="POST">
            <label>Имя пользователя
                <input type="text" name="username" required>
            </label>
            <label>Пароль
                <input type="password" name="password" required>
            </label>
            <button type="submit">Войти</button>
        </form>
    </section>
</div>
</body>
</html>
