
<?php
require_once 'functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($username) < 3 || strlen($username) > 50) {
        $error = 'Username must be between 3 and 50 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo = db_conn();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash)
                 VALUES (?, ?, ?)'
            );

            $stmt->execute([
                $username,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$pdo->lastInsertId();

            redirect('index.php');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'That username or email is already registered.';
            } else {
                $error = 'Something went wrong. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Join — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links"><a href="index.php">見る</a><a href="login.php">ログイン</a></div>
</nav>

<main class="auth-container">
    <span class="eyebrow">コミュニティに参加する</span>
    <h1>アカウント作成</h1>
    <p>好きなものを集めて、誰かと共有しましょう。</p>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

        <label>ユーザー名</label>
        <input type="text" name="username" maxlength="50" required
               value="<?= h($_POST['username'] ?? '') ?>">

        <label>メールアドレス</label>
        <input type="email" name="email" required
               value="<?= h($_POST['email'] ?? '') ?>">

        <label>パスワード</label>
        <input type="password" name="password" minlength="8" required>

        <label>パスワード（確認）</label>
        <input type="password" name="confirm_password" minlength="8" required>

        <button class="button" type="submit">アカウントを作成する →</button>
    </form>

    <p class="auth-note">アカウントをお持ちですか？ <a href="login.php">ログイン</a></p>
</main>

</body>
</html>
