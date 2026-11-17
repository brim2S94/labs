<?php
session_start();

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    if (empty($_SESSION['username'])) {
        $error = 'Чтобы оставлять комментарии, необходимо войти в аккаунт.';
    } else {
        $theme = trim($_POST['theme'] ?? '');
        $text = trim($_POST['text'] ?? '');

        if ($theme === '' || $text === '') {
            $error = 'Заполните тему и текст сообщения.';
        } else {
            $record = http_build_query([
                'username' => $_SESSION['username'],
                'theme' => $theme,
                'text' => $text
            ]) . PHP_EOL;

            $saved = file_put_contents(__DIR__ . '/guestbook.txt', $record, FILE_APPEND | LOCK_EX);
            if ($saved !== false) {
                $message = 'Комментарий успешно добавлен.';
            } else {
                $error = 'Не удалось записать комментарий в файл.';
            }
        }
    }
}

$comments = [];
$file = __DIR__ . '/guestbook.txt';

if (is_file($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        parse_str($line, $comment);
        if (isset($comment['username'], $comment['theme'], $comment['text'])) {
            $comments[] = $comment;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>
<div class="container">
    <header class="top">
        <h1>Гостевая книга</h1>
        <div class="account">
            <?php if (isset($_SESSION['username'])): ?>
                <span>Привет, <strong><?= h($_SESSION['username']) ?></strong>!</span>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="registration.php">Регистрация</a>
                <a href="login.php">Войти</a>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <?php if ($message !== ''): ?>
            <p class="notice success"><?= h($message) ?></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="notice error"><?= h($error) ?></p>
        <?php endif; ?>

        <section class="panel">
            <h2>Добавить комментарий</h2>
            <?php if (isset($_SESSION['username'])): ?>
                <form method="POST" action="index.php">
                    <label>Тема поста
                        <input type="text" name="theme" maxlength="150" required>
                    </label>
                    <label>Текст поста
                        <textarea name="text" rows="5" maxlength="5000" required></textarea>
                    </label>
                    <button type="submit" name="add_comment">Опубликовать</button>
                </form>
            <?php else: ?>
                <p>Чтобы оставлять комментарии, необходимо <a href="registration.php">зарегистрироваться</a> или <a href="login.php">войти</a>.</p>
            <?php endif; ?>
        </section>

        <section class="comments">
            <h2>Комментарии</h2>
            <?php if (count($comments) === 0): ?>
                <p class="empty">Пока комментариев нет.</p>
            <?php else: ?>
                <?php foreach (array_reverse($comments) as $comment): ?>
                    <article class="comment">
                        <div class="comment-heading">
                            <strong><?= h($comment['username']) ?></strong>
                            <span><?= h($comment['theme']) ?></span>
                        </div>
                        <p><?= nl2br(h($comment['text'])) ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
