<?php
session_start();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if ($username === '' || $password === '' || $email === '') {
        $error = 'Заполните все поля.';
    } elseif (mb_strlen($username) < 3 || mb_strlen($username) > 30) {
        $error = 'Имя пользователя должно содержать от 3 до 30 символов.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен содержать не менее 6 символов.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный адрес электронной почты.';
    } else {
        $usersFile = __DIR__ . '/users.txt';
        $users = [];

        if (is_file($usersFile)) {
            foreach (file($usersFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                parse_str($line, $user);
                if (isset($user['username'])) {
                    $users[] = $user['username'];
                }
            }
        }

        if (in_array($username, $users, true)) {
            $error = 'Пользователь с таким именем уже существует.';
        } else {
            $record = http_build_query([
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'email' => $email
            ]) . PHP_EOL;

            if (file_put_contents($usersFile, $record, FILE_APPEND | LOCK_EX) !== false) {
                $success = 'Регистрация прошла успешно. Теперь вы можете войти.';
            } else {
                $error = 'Не удалось сохранить данные. Проверьте права на запись в папку.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>
<div class="container narrow">
    <a href="index.php">← На главную</a>
    <section class="panel">
        <h1>Регистрация</h1>
        <?php if ($error !== ''): ?><p class="notice error"><?= h($error) ?></p><?php endif; ?>
        <?php if ($success !== ''): ?><p class="notice success"><?= h($success) ?></p><?php endif; ?>
        <form method="POST">
            <label>Имя пользователя
                <input type="text" name="username" minlength="3" maxlength="30" required>
            </label>
            <label>Пароль
                <input type="password" name="password" minlength="6" required>
            </label>
            <label>Email
                <input type="email" name="email" required>
            </label>
            <button type="submit">Зарегистрироваться</button>
        </form>
    </section>
</div>
</body>
</html>
