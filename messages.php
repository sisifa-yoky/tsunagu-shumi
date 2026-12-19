
<?php
require_once 'functions.php';
require_login();

$pdo = db_conn();
$user = current_user();

$stmt = $pdo->prepare(
    "SELECT
        c.id,
        other_user.id AS other_id,
        other_user.username AS other_username,
        (SELECT m.message
         FROM messages m
         WHERE m.conversation_id = c.id
         ORDER BY m.created_at DESC, m.id DESC
         LIMIT 1) AS latest_message,
        (SELECT m.created_at
         FROM messages m
         WHERE m.conversation_id = c.id
         ORDER BY m.created_at DESC, m.id DESC
         LIMIT 1) AS latest_time
     FROM conversations c
     JOIN users other_user
       ON other_user.id = CASE
           WHEN c.user_one_id = ? THEN c.user_two_id
           ELSE c.user_one_id
       END
     WHERE c.user_one_id = ? OR c.user_two_id = ?
     ORDER BY COALESCE(latest_time, c.created_at) DESC"
);

$stmt->execute([$user['id'], $user['id'], $user['id']]);
$conversations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Messages — 繋ぐシュミ</title>
    <link rel="stylesheet" href="css/style.css?v=20261218-layout08">
</head>
<body>

<nav class="navbar">
    <a class="logo" href="index.php">繋ぐシュミ</a>
    <div class="nav-links">
        <a href="index.php">見る</a>
        <a class="nav-post" href="submit.php">＋ 投稿</a>
        <details class="account-menu">
            <summary>アカウント <span class="menu-chevron">⌄</span></summary>
            <div class="account-dropdown">
                <a class="nav-active" href="messages.php">メッセージ</a>
                <a href="profile.php?id=<?= (int)$user['id'] ?>">プロフィール</a>
                <a href="logout.php">ログアウト</a>
            </div>
        </details>
    </div>
</nav>

<main class="page-container">
    <span class="eyebrow">プライベートメッセージ</span>
    <h1>メッセージ</h1>
    <p>メンバーとの会話。</p>

    <?php if ($conversations): ?>
        <div class="conversation-list">
            <?php foreach ($conversations as $conversation): ?>
                <a class="conversation-item"
                   href="conversation.php?id=<?= (int)$conversation['id'] ?>">
                    <strong><?= h($conversation['other_username']) ?></strong>
                    <span>
                        <?= h($conversation['latest_message'] ?: 'Start your conversation.') ?>
                    </span>
                    <span class="post-author">
                        <?= h($conversation['latest_time'] ?: '') ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">まだメッセージはありません。気になる人のプロフィールから話しかけてみましょう。</p>
    <?php endif; ?>
</main>

</body>
</html>
