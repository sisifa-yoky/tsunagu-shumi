
<?php
require_once 'functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = db_conn();

    $stmt = $pdo->prepare(
        'SELECT id, username, email, password_hash
         FROM users WHERE email = ?'
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['id'];

        redirect('index.php');
    }

    $error = 'Incorrect email or password.';
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links"><a href="index.php">見る</a><a class="nav-post" href="register.php">参加する</a></div>
</nav>

<main class="auth-container">
    <span class="eyebrow">おかえりなさい</span>
    <h1>ログイン</h1>
    <p>ログインして、お気に入りを共有しましょう。</p>

    <?php if ($error): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

        <label>メールアドレス</label>
        <input type="email" name="email" required>

        <label>パスワード</label>
        <input type="password" name="password" required>

        <button class="button" type="submit">ログイン →</button>
    </form>

    <p class="auth-note">はじめての方はこちら： <a href="register.php">アカウントを作成</a></p>
</main>

</body>
</html>
